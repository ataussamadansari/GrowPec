<?php

use App\Filament\Pages\ManageSettings;
use App\Filament\Resources\Colleges\CollegeResource;
use App\Filament\Resources\Colleges\RelationManagers\AdmissionSectionsRelationManager;
use App\Models\College;
use App\Models\CollegeAdmissionSection;
use App\Models\SystemSetting;
use App\Models\User;
use Livewire\Livewire;

beforeEach(function () {
    $this->admin = User::factory()->create([
        'role' => 'super_admin',
    ]);
});

test('admission sections relation manager is registered in college resource', function () {
    $relations = CollegeResource::getRelations();

    expect($relations)->toContain(AdmissionSectionsRelationManager::class);
});

test('admission sections relation manager renders and allows creating sections', function () {
    $this->actingAs($this->admin);

    $college = College::create([
        'name' => 'Admission Test College',
        'slug' => 'admission-test-college-'.uniqid(),
        'college_mode' => 'regular',
        'status' => true,
    ]);

    Livewire::test(AdmissionSectionsRelationManager::class, [
        'ownerRecord' => $college,
        'pageClass' => CollegeResource\Pages\EditCollege::class,
    ])
        ->assertSuccessful()
        ->callTableAction('create', data: [
            'section_key' => 'eligibility',
            'title' => 'General Eligibility Criteria',
            'content' => 'Must have passed 10+2 with minimum 50% aggregate marks.',
            'items' => ['Pass 10+2', 'Valid ID Proof', 'Application Fee Receipt'],
            'sort_order' => 1,
            'status' => true,
        ])
        ->assertHasNoTableActionErrors();

    $this->assertDatabaseHas('college_admission_sections', [
        'college_id' => $college->id,
        'section_key' => 'eligibility',
        'title' => 'General Eligibility Criteria',
        'sort_order' => 1,
        'status' => 1,
    ]);

    $section = CollegeAdmissionSection::where('college_id', $college->id)->first();
    expect($section->items)->toBeArray()
        ->and($section->items)->toContain('Pass 10+2');
});

test('manage settings toggle updates website maintenance mode setting', function () {
    $this->actingAs($this->admin);

    SystemSetting::set('features.maintenance_mode', '0');

    Livewire::test(ManageSettings::class)
        ->assertSuccessful()
        ->set('data.features_maintenance_mode', true)
        ->call('save')
        ->assertHasNoFormErrors();

    expect(SystemSetting::get('features.maintenance_mode'))->toBe('1');

    Livewire::test(ManageSettings::class)
        ->assertSuccessful()
        ->set('data.features_maintenance_mode', false)
        ->call('save')
        ->assertHasNoFormErrors();

    expect(SystemSetting::get('features.maintenance_mode'))->toBe('0');
});
