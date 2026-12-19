<?php

use App\Models\College;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Database\Seeders\OnlineUniversitySeeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

test('admin seeder creates super admin from configured env email and password and preserves existing password on rerun', function () {
    config([
        'app.admin_seed_email' => 'owner@example.com',
        'app.admin_seed_password' => 'StrongPass#123',
    ]);

    $this->seed(AdminSeeder::class);

    $admin = User::where('email', 'owner@example.com')->first();
    expect($admin)->not->toBeNull();
    expect($admin->role)->toBe('super_admin');
    expect(Hash::check('StrongPass#123', $admin->password))->toBeTrue();

    config(['app.admin_seed_password' => 'DifferentPass#456']);
    $this->seed(AdminSeeder::class);

    $admin->refresh();
    expect(Hash::check('StrongPass#123', $admin->password))->toBeTrue();
});

test('admin seeder throws when admin seed email is missing', function () {
    config([
        'app.admin_seed_email' => null,
        'app.admin_seed_password' => 'StrongPass#123',
    ]);

    $this->seed(AdminSeeder::class);
})->throws(RuntimeException::class, 'Set ADMIN_SEED_EMAIL to seed the admin account.');

test('admin seeder throws when admin seed password is missing for new admin', function () {
    config([
        'app.admin_seed_email' => 'new-admin@example.com',
        'app.admin_seed_password' => null,
    ]);

    $this->seed(AdminSeeder::class);
})->throws(RuntimeException::class, 'Set ADMIN_SEED_PASSWORD to create the initial admin account.');

test('online university seeder preserves existing images and child records on rerun', function () {
    $this->seed(OnlineUniversitySeeder::class);

    $university = College::where('college_mode', 'online')->first();
    expect($university)->not->toBeNull();

    DB::table('colleges')->where('id', $university->id)->update([
        'logo' => 'colleges/logos/existing-uni-logo.png',
        'banner_image' => 'colleges/banners/existing-uni-banner.jpg',
        'sample_certificate_image' => 'colleges/certs/existing-uni-cert.png',
        'brochure_pdf' => 'colleges/brochures/existing-uni-brochure.pdf',
    ]);

    $recruiterId = DB::table('college_recruiters')->where('college_id', $university->id)->value('id');
    expect($recruiterId)->not->toBeNull();
    DB::table('college_recruiters')->where('id', $recruiterId)->update(['logo' => 'recruiters/existing-uni-recruiter.png']);

    $countBefore = College::count();
    $this->seed(OnlineUniversitySeeder::class);
    expect(College::count())->toBe($countBefore);

    $university->refresh();
    expect($university->logo)->toBe('colleges/logos/existing-uni-logo.png');
    expect($university->banner_image)->toBe('colleges/banners/existing-uni-banner.jpg');
    expect($university->sample_certificate_image)->toBe('colleges/certs/existing-uni-cert.png');
    expect($university->brochure_pdf)->toBe('colleges/brochures/existing-uni-brochure.pdf');
    expect(DB::table('college_recruiters')->where('id', $recruiterId)->value('logo'))
        ->toBe('recruiters/existing-uni-recruiter.png');
});
