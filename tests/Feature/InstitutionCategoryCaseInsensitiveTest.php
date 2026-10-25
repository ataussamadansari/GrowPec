<?php

use App\Models\City;
use App\Models\College;
use App\Models\CollegeCourse;
use App\Models\Course;
use App\Models\State;
use App\Models\Stream;

beforeEach(function () {
    $this->state = State::create([
        'name' => 'Uttar Pradesh',
        'slug' => 'uttar-pradesh-'.uniqid(),
        'status' => true,
    ]);

    $this->city = City::create([
        'state_id' => $this->state->id,
        'name' => 'Meerut',
        'slug' => 'meerut-'.uniqid(),
        'status' => true,
    ]);
});

test('home page index matches title case university and non-university institutions correctly', function () {
    $regularUniversity = College::create([
        'name' => 'Regular Alpha University',
        'slug' => 'regular-alpha-university-'.uniqid(),
        'college_mode' => 'regular',
        'institution_category' => 'University',
        'state_id' => $this->state->id,
        'city_id' => $this->city->id,
        'status' => true,
    ]);

    $onlineUniversity = College::create([
        'name' => 'Online Beta University',
        'slug' => 'online-beta-university-'.uniqid(),
        'college_mode' => 'online',
        'institution_category' => 'University',
        'state_id' => $this->state->id,
        'city_id' => $this->city->id,
        'status' => true,
    ]);

    $regularInstitute = College::create([
        'name' => 'Meerut Institute of Technology',
        'slug' => 'meerut-institute-'.uniqid(),
        'college_mode' => 'regular',
        'institution_category' => 'Institute',
        'state_id' => $this->state->id,
        'city_id' => $this->city->id,
        'status' => true,
    ]);

    $regularCollege = College::create([
        'name' => 'Generic Meerut College',
        'slug' => 'generic-meerut-college-'.uniqid(),
        'college_mode' => 'regular',
        'institution_category' => 'College',
        'state_id' => $this->state->id,
        'city_id' => $this->city->id,
        'status' => true,
    ]);

    $response = $this->get(route('home'));

    $response->assertOk();

    $regularColleges = $response->viewData('regularColleges');
    $onlineColleges = $response->viewData('onlineColleges');
    $roColleges = $response->viewData('roColleges');

    expect($regularColleges->pluck('id'))->toContain($regularUniversity->id)
        ->and($regularColleges->pluck('id'))->not->toContain($regularInstitute->id)
        ->and($regularColleges->pluck('id'))->not->toContain($regularCollege->id)
        ->and($onlineColleges->pluck('id'))->toContain($onlineUniversity->id)
        ->and($roColleges->pluck('id'))->toContain($regularInstitute->id)
        ->and($roColleges->pluck('id'))->toContain($regularCollege->id)
        ->and($roColleges->pluck('id'))->not->toContain($regularUniversity->id)
        ->and($roColleges->pluck('id'))->not->toContain($onlineUniversity->id);
});

test('college listing getFilteredColleges filters non-universities case-insensitively', function () {
    $uni = College::create([
        'name' => 'TitleCase University',
        'slug' => 'titlecase-uni-'.uniqid(),
        'college_mode' => 'regular',
        'institution_category' => 'University',
        'state_id' => $this->state->id,
        'city_id' => $this->city->id,
        'status' => true,
    ]);

    $college = College::create([
        'name' => 'TitleCase College',
        'slug' => 'titlecase-college-'.uniqid(),
        'college_mode' => 'regular',
        'institution_category' => 'College',
        'state_id' => $this->state->id,
        'city_id' => $this->city->id,
        'status' => true,
    ]);

    $institute = College::create([
        'name' => 'TitleCase Institute',
        'slug' => 'titlecase-institute-'.uniqid(),
        'college_mode' => 'regular',
        'institution_category' => 'Institute',
        'state_id' => $this->state->id,
        'city_id' => $this->city->id,
        'status' => true,
    ]);

    $response = $this->get(route('colleges.onlineregular'));

    $response->assertOk();

    $colleges = $response->viewData('colleges');
    $ids = $colleges->pluck('id');

    expect($ids)->toContain($college->id)
        ->and($ids)->toContain($institute->id)
        ->and($ids)->not->toContain($uni->id);
});

test('college show eager loads city and state relations', function () {
    $college = College::create([
        'name' => 'Sample College with Location',
        'slug' => 'sample-college-location-'.uniqid(),
        'college_mode' => 'regular',
        'institution_category' => 'College',
        'state_id' => $this->state->id,
        'city_id' => $this->city->id,
        'status' => true,
    ]);

    $response = $this->get(route('college.show', $college->slug));

    $response->assertOk();

    $loadedCollege = $response->viewData('college');

    expect($loadedCollege->relationLoaded('city'))->toBeTrue()
        ->and($loadedCollege->relationLoaded('state'))->toBeTrue()
        ->and($loadedCollege->city->name)->toBe('Meerut')
        ->and($loadedCollege->state->name)->toBe('Uttar Pradesh');
});

test('college show renders degree_type and admissionForm scroll in online mode', function () {
    $onlineCollege = College::create([
        'name' => 'Online College with EMI',
        'slug' => 'online-college-emi-'.uniqid(),
        'college_mode' => 'online',
        'institution_category' => 'University',
        'state_id' => $this->state->id,
        'city_id' => $this->city->id,
        'status' => true,
    ]);

    $stream = Stream::firstOrCreate(['name' => 'IT', 'slug' => 'it-show-test']);
    $course = Course::firstOrCreate([
        'stream_id' => $stream->id,
        'name' => 'Online MCA',
        'slug' => 'online-mca-test',
        'degree_type' => 'Diploma',
    ]);

    CollegeCourse::create([
        'college_id' => $onlineCollege->id,
        'course_id' => $course->id,
        'fee_amount' => 120000,
        'fee_type' => 'annually',
        'duration' => '2 Years',
        'status' => true,
    ]);

    $response = $this->get(route('college.show', $onlineCollege->slug));

    $response->assertOk();
    $response->assertSee('Diploma');
    $response->assertSee("document.getElementById('admissionForm')?.scrollIntoView", false);
    $response->assertDontSee("document.getElementById('cEnquiryForm')", false);
});

test('colleges index page renders exact count from collegeCourses', function () {
    $college = College::create([
        'name' => 'College Course Count College',
        'slug' => 'college-course-count-'.uniqid(),
        'college_mode' => 'regular',
        'institution_category' => 'University',
        'state_id' => $this->state->id,
        'city_id' => $this->city->id,
        'status' => true,
    ]);

    $stream = Stream::firstOrCreate(['name' => 'Management', 'slug' => 'management-count-test']);
    $c1 = Course::firstOrCreate(['stream_id' => $stream->id, 'name' => 'BBA', 'slug' => 'bba-test']);
    $c2 = Course::firstOrCreate(['stream_id' => $stream->id, 'name' => 'MBA', 'slug' => 'mba-test']);

    CollegeCourse::create([
        'college_id' => $college->id,
        'course_id' => $c1->id,
        'fee_amount' => 80000,
        'status' => true,
    ]);
    CollegeCourse::create([
        'college_id' => $college->id,
        'course_id' => $c2->id,
        'fee_amount' => 150000,
        'status' => true,
    ]);

    $response = $this->get(route('colleges.regular'));

    $response->assertOk();
    $response->assertSee('Total Course: 2');
    $response->assertDontSee('Total Course: 34');
});
