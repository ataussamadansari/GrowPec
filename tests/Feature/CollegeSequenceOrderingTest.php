<?php

use App\Filament\Resources\Colleges\Pages\EditCollege;
use App\Filament\Resources\Colleges\Pages\ListColleges;
use App\Models\City;
use App\Models\College;
use App\Models\State;
use App\Models\User;
use Illuminate\Support\Facades\Schema;
use Livewire\Livewire;

beforeEach(function () {
    $this->admin = User::factory()->create([
        'role' => 'super_admin',
    ]);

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

test('colleges table has sort_order column with an active database index', function () {
    expect(Schema::hasColumn('colleges', 'sort_order'))->toBeTrue();

    $indexes = collect(Schema::getIndexes('colleges'));
    $sortOrderIndex = $indexes->first(function ($index) {
        return in_array('sort_order', $index['columns'] ?? []);
    });

    expect($sortOrderIndex)->not->toBeNull();
});

test('college model supports sort_order in fillable and casts to integer', function () {
    $college = College::create([
        'name' => 'Priority College',
        'slug' => 'priority-college-'.uniqid(),
        'college_mode' => 'regular',
        'state_id' => $this->state->id,
        'city_id' => $this->city->id,
        'sort_order' => 5,
        'status' => true,
    ]);

    expect($college->sort_order)->toBe(5)
        ->and(is_int($college->sort_order))->toBeTrue()
        ->and($college->getCasts()['sort_order'] ?? null)->toBe('integer');
});

test('colleges listing displays records sequenced by custom sort_order', function () {
    $collegeThird = College::create([
        'name' => 'Third Rank College',
        'slug' => 'third-rank-college-'.uniqid(),
        'college_mode' => 'regular',
        'state_id' => $this->state->id,
        'city_id' => $this->city->id,
        'sort_order' => 30,
        'status' => true,
    ]);

    $collegeFirst = College::create([
        'name' => 'First Rank College',
        'slug' => 'first-rank-college-'.uniqid(),
        'college_mode' => 'regular',
        'state_id' => $this->state->id,
        'city_id' => $this->city->id,
        'sort_order' => 10,
        'status' => true,
    ]);

    $collegeSecond = College::create([
        'name' => 'Second Rank College',
        'slug' => 'second-rank-college-'.uniqid(),
        'college_mode' => 'regular',
        'state_id' => $this->state->id,
        'city_id' => $this->city->id,
        'sort_order' => 20,
        'status' => true,
    ]);

    $response = $this->get(route('colleges.regular'));
    $response->assertOk();

    $content = $response->getContent();
    $posFirst = strpos($content, $collegeFirst->name);
    $posSecond = strpos($content, $collegeSecond->name);
    $posThird = strpos($content, $collegeThird->name);

    expect($posFirst)->not->toBeFalse()
        ->and($posSecond)->not->toBeFalse()
        ->and($posThird)->not->toBeFalse()
        ->and($posFirst)->toBeLessThan($posSecond)
        ->and($posSecond)->toBeLessThan($posThird);
});

test('admin can view and update college sort_order via filament resource', function () {
    $this->actingAs($this->admin);

    $college = College::create([
        'name' => 'Custom Sequence Institute',
        'slug' => 'custom-seq-inst-'.uniqid(),
        'college_mode' => 'regular',
        'state_id' => $this->state->id,
        'city_id' => $this->city->id,
        'sort_order' => 99,
        'status' => true,
    ]);

    // 1. Can view in ListColleges table
    Livewire::test(ListColleges::class)
        ->assertSuccessful()
        ->assertSee('Custom Sequence Institute');

    // 2. Can edit sort_order in EditCollege form
    Livewire::test(EditCollege::class, [
        'record' => $college->getKey(),
    ])
        ->assertSuccessful()
        ->assertSchemaStateSet([
            'sort_order' => 99,
        ])
        ->fillForm([
            'sort_order' => 1,
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($college->fresh()->sort_order)->toBe(1);
});
