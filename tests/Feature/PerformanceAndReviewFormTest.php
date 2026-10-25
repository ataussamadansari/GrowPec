<?php

use App\Models\College;
use App\Models\Course;
use App\Models\Stream;
use Illuminate\Support\Facades\Cache;

test('public views receive shared view composer data', function () {
    $response = $this->get(route('home'));

    $response->assertOk();
    $response->assertViewHas([
        'siteSettings',
        'activeCenterLogins',
        'contactPhones',
        'contactEmails',
        'contactAddresses',
        'globalCourses',
        'globalColleges',
    ]);
});

test('saving or deleting college invalidates global colleges list cache', function () {
    Cache::put('global_colleges_list', collect(['cached_item']), 3600);
    expect(Cache::has('global_colleges_list'))->toBeTrue();

    $college = College::create([
        'name' => 'Performance Test University',
        'slug' => 'performance-test-university',
        'college_mode' => 'regular',
        'college_type' => 'Private',
        'institution_category' => 'University',
        'status' => true,
    ]);

    expect(Cache::has('global_colleges_list'))->toBeFalse();

    Cache::put('global_colleges_list', collect(['cached_item']), 3600);
    expect(Cache::has('global_colleges_list'))->toBeTrue();

    $college->update(['name' => 'Updated Performance Test University']);
    expect(Cache::has('global_colleges_list'))->toBeFalse();

    Cache::put('global_colleges_list', collect(['cached_item']), 3600);
    expect(Cache::has('global_colleges_list'))->toBeTrue();

    $college->delete();
    expect(Cache::has('global_colleges_list'))->toBeFalse();
});

test('saving or deleting course invalidates global courses list cache', function () {
    $stream = Stream::create([
        'name' => 'Engineering',
        'slug' => 'engineering-'.uniqid(),
        'status' => true,
    ]);

    Cache::put('global_courses_list', collect(['cached_item']), 3600);
    expect(Cache::has('global_courses_list'))->toBeTrue();

    $course = Course::create([
        'stream_id' => $stream->id,
        'name' => 'B.Tech Performance',
        'slug' => 'btech-performance',
        'level' => 'UG',
        'degree_type' => 'Degree',
    ]);

    expect(Cache::has('global_courses_list'))->toBeFalse();

    Cache::put('global_courses_list', collect(['cached_item']), 3600);
    expect(Cache::has('global_courses_list'))->toBeTrue();

    $course->update(['name' => 'B.Tech Advanced Performance']);
    expect(Cache::has('global_courses_list'))->toBeFalse();

    Cache::put('global_courses_list', collect(['cached_item']), 3600);
    expect(Cache::has('global_courses_list'))->toBeTrue();

    $course->delete();
    expect(Cache::has('global_courses_list'))->toBeFalse();
});

test('home view renders website review form with bootstrap 5 classes without tailwind grid classes', function () {
    $response = $this->get(route('home'));

    $response->assertOk();
    $content = $response->getContent();

    expect($content)->toContain('id="websiteReviewForm"')
        ->and($content)->toContain('row g-3')
        ->and($content)->toContain('col-12 col-sm-6')
        ->and($content)->toContain('form-label')
        ->and($content)->toContain('form-control')
        ->and($content)->not->toContain('space-y-5 px-5 py-6')
        ->and($content)->not->toContain('grid grid-cols-1 gap-4 sm:grid-cols-2');
});
