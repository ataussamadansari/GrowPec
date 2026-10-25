<?php

use App\Models\City;
use App\Models\College;
use App\Models\State;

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
