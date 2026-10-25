<?php

use App\Models\City;
use App\Models\College;
use App\Models\Course;
use App\Models\State;
use App\Models\Stream;

beforeEach(function () {
    $this->state = State::create([
        'name' => 'Karnataka',
        'slug' => 'karnataka-'.uniqid(),
        'status' => true,
    ]);

    $this->city = City::create([
        'state_id' => $this->state->id,
        'name' => 'Bengaluru',
        'slug' => 'bengaluru-'.uniqid(),
        'status' => true,
    ]);

    $this->stream = Stream::create([
        'name' => 'Engineering',
        'slug' => 'engineering-'.uniqid(),
        'status' => true,
    ]);
});

test('live search returns empty arrays when search term is shorter than 2 characters', function () {
    $response = $this->getJson(route('api.liveSearch', ['q' => 'a']));

    $response->assertOk()
        ->assertJson([
            'colleges' => [],
            'courses' => [],
        ]);
});

test('live search finds colleges by name and maps city string correctly', function () {
    $college = College::create([
        'name' => 'Bengaluru Tech Institute',
        'slug' => 'bengaluru-tech-inst-'.uniqid(),
        'college_mode' => 'regular',
        'state_id' => $this->state->id,
        'city_id' => $this->city->id,
        'status' => true,
    ]);

    $response = $this->getJson(route('api.liveSearch', ['q' => 'Tech Institute']));

    $response->assertOk()
        ->assertJsonFragment([
            'id' => $college->id,
            'name' => 'Bengaluru Tech Institute',
            'slug' => $college->slug,
            'city' => 'Bengaluru',
            'college_mode' => 'regular',
        ]);
});

test('live search finds colleges by city name via relationship', function () {
    $college = College::create([
        'name' => 'Apex Institute of Science',
        'slug' => 'apex-inst-sci-'.uniqid(),
        'college_mode' => 'regular',
        'state_id' => $this->state->id,
        'city_id' => $this->city->id,
        'status' => true,
    ]);

    // Query for the city name 'Bengaluru'
    $response = $this->getJson(route('api.liveSearch', ['q' => 'Bengaluru']));

    $response->assertOk()
        ->assertJsonFragment([
            'id' => $college->id,
            'name' => 'Apex Institute of Science',
            'city' => 'Bengaluru',
        ]);
});

test('live search finds colleges by state name via relationship', function () {
    $college = College::create([
        'name' => 'Silicon Valley Academy',
        'slug' => 'silicon-valley-acad-'.uniqid(),
        'college_mode' => 'online',
        'state_id' => $this->state->id,
        'city_id' => $this->city->id,
        'status' => true,
    ]);

    // Query for the state name 'Karnataka'
    $response = $this->getJson(route('api.liveSearch', ['q' => 'Karnataka']));

    $response->assertOk()
        ->assertJsonFragment([
            'id' => $college->id,
            'name' => 'Silicon Valley Academy',
            'city' => 'Bengaluru',
        ]);
});

test('live search provides default India fallback when college has no city', function () {
    $college = College::create([
        'name' => 'National Distance University',
        'slug' => 'national-distance-univ-'.uniqid(),
        'college_mode' => 'online',
        'state_id' => null,
        'city_id' => null,
        'status' => true,
    ]);

    $response = $this->getJson(route('api.liveSearch', ['q' => 'Distance University']));

    $response->assertOk()
        ->assertJsonFragment([
            'id' => $college->id,
            'name' => 'National Distance University',
            'city' => 'India',
        ]);
});

test('live search returns matching courses', function () {
    $course = Course::create([
        'stream_id' => $this->stream->id,
        'name' => 'Computer Science and Cyber Security',
        'slug' => 'cse-cyber-security-'.uniqid(),
        'level' => 'UG',
        'status' => true,
    ]);

    $response = $this->getJson(route('api.liveSearch', ['q' => 'Cyber Security']));

    $response->assertOk()
        ->assertJsonFragment([
            'id' => $course->id,
            'name' => 'Computer Science and Cyber Security',
            'slug' => $course->slug,
            'level' => 'UG',
        ]);
});
