<?php

use App\Mail\NewLeadAlertMail;
use App\Models\Lead;
use App\Models\SystemSetting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;

beforeEach(function () {
    SystemSetting::clearCache();
});

test('lead submit route is protected by throttle middleware', function () {
    $routes = collect(Route::getRoutes()->getRoutesByName());
    $route = $routes->get('lead.submit');

    expect($route)->not->toBeNull();
    $middleware = $route->gatherMiddleware();
    expect($middleware)->toContain('throttle:10,60');
});

test('lead submission accepts interest field and prepends it to message', function () {
    Mail::fake();
    SystemSetting::set('features.enable_lead_email_alert', '0');

    $response = $this->postJson(route('lead.submit'), [
        'name' => 'Rahul Sharma',
        'phone' => '9876543210',
        'email' => 'rahul@example.com',
        'interest' => 'Admission Guidance',
        'message' => 'Please provide syllabus details.',
    ]);

    $response->assertOk()
        ->assertJson([
            'status' => 'success',
            'message' => 'Thank you! Your enquiry has been submitted. Our expert counselor will contact you shortly.',
        ]);

    $lead = Lead::latest('id')->first();
    expect($lead)->not->toBeNull()
        ->and($lead->name)->toBe('Rahul Sharma')
        ->and($lead->phone)->toBe('9876543210')
        ->and($lead->message)->toContain("Interest: Admission Guidance\n\nPlease provide syllabus details.");

    Mail::assertNothingSent();
});

test('lead submission sends email alert when enabled to support email setting', function () {
    Mail::fake();
    SystemSetting::set('features.enable_lead_email_alert', '1');
    SystemSetting::set('general.support_email', 'counselor@growpec.com');

    $response = $this->postJson(route('lead.submit'), [
        'name' => 'Priya Verma',
        'phone' => '9123456789',
        'email' => 'priya@example.com',
        'city' => 'Delhi',
        'interest' => 'Fees & Scholarships',
    ]);

    $response->assertOk()
        ->assertJson([
            'status' => 'success',
            'message' => 'Thank you! Your enquiry has been submitted. Our expert counselor will contact you shortly.',
        ]);

    $lead = Lead::latest('id')->first();
    expect($lead->message)->toBe('Interest: Fees & Scholarships');

    Mail::assertSent(NewLeadAlertMail::class, function (NewLeadAlertMail $mail) use ($lead) {
        return $mail->hasTo('counselor@growpec.com') && $mail->lead->id === $lead->id;
    });
});

test('new lead alert mail escapes user fields against xss injection', function () {
    $xssName = '<script>alert("hacked")</script>';
    $xssCity = '<img src=x onerror=alert(1)>';
    $xssMessage = '<b>Bold text</b> & <script>alert("xss")</script>';

    $lead = new Lead([
        'name' => $xssName,
        'phone' => '9876543210',
        'email' => 'test@example.com',
        'city' => $xssCity,
        'message' => $xssMessage,
    ]);

    $mail = new NewLeadAlertMail($lead);
    $built = $mail->build();
    $html = $built->render();

    expect($html)->not->toContain('<script>alert("hacked")</script>')
        ->and($html)->toContain(e($xssName))
        ->and($html)->not->toContain('<img src=x')
        ->and($html)->toContain(e($xssCity))
        ->and($html)->not->toContain('<script>alert("xss")</script>')
        ->and($html)->toContain(e('<b>Bold text</b> & <script>alert("xss")</script>'));
});

test('counseling modal renders separate success box and omits string course fallbacks', function () {
    Cache::forget('global_courses_list');

    $response = $this->get(route('home'));

    $response->assertOk();
    $response->assertSee('id="gpConsultSuccessBox"', false);
    $response->assertSee('class="d-none"', false);
    $response->assertSee('id="gpConsultancyForm"', false);
    $response->assertDontSee('value="MBA"', false);
    $response->assertDontSee('value="B.Tech"', false);
    $response->assertSee('/build/assets/layout-', false);

    $layoutJs = file_get_contents(resource_path('js/layout.js'));
    expect($layoutJs)
        ->toContain("successBox.classList.remove('d-none')")
        ->toContain("form.classList.add('d-none')")
        ->toContain("form.classList.remove('d-none')");
});
