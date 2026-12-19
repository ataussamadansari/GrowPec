<?php

use App\Models\College;
use Database\Seeders\NcrMeerutCollegesSeeder;
use Database\Seeders\StreamCourseSpecializationSeeder;
use Illuminate\Support\Facades\DB;

beforeEach(function () {
    if (DB::table('courses')->count() === 0) {
        $this->seed(StreamCourseSpecializationSeeder::class);
    }
    $this->seed(NcrMeerutCollegesSeeder::class);
});

test('ncr and meerut colleges seeder inserts all 27 authentic entries with courses and renders 200 OK on profile pages', function (
    string $slug,
    string $name,
    string $city,
    string $mode,
    string $category,
    string $expectedCourseSpec
) {
    $college = College::where('slug', $slug)->first();

    expect($college)->not->toBeNull();
    expect($college->name)->toBe($name);
    expect($college->college_mode)->toBe($mode);
    expect($college->institution_category)->toBe($category);
    expect($college->city->name)->toBe($city);
    expect($college->state->name)->toBe('Uttar Pradesh');
    expect($college->collegeCourses()->count())->toBeGreaterThan(0);
    expect($college->collegeHighlights()->count())->toBeGreaterThan(0);

    $response = $this->get(route('college.show', $college->slug));
    $response->assertStatus(200);
    $response->assertSee($name);
    $response->assertSee($expectedCourseSpec);
})->with([
    ['noida-institute-of-engineering-and-technology-niet-greater-noida', 'Noida Institute of Engineering and Technology (NIET)', 'Greater Noida', 'regular', 'College', 'Computer Science & Engineering'],
    ['greater-noida-institute-of-technology-gniot-greater-noida', 'Greater Noida Institute of Technology (GNIOT)', 'Greater Noida', 'regular', 'College', 'Computer Science & Engineering'],
    ['gl-bajaj-institute-of-technology-and-management-greater-noida', 'GL Bajaj Institute of Technology and Management (GLBITM)', 'Greater Noida', 'regular', 'College', 'Computer Science & Engineering'],
    ['its-engineering-college-greater-noida', 'I.T.S Engineering College', 'Greater Noida', 'regular', 'College', 'Computer Science & Engineering'],
    ['jss-academy-of-technical-education-noida', 'JSS Academy of Technical Education (JSSATEN)', 'Noida', 'regular', 'College', 'Computer Science & Engineering'],
    ['iimt-college-of-pharmacy-greater-noida', 'IIMT College of Pharmacy', 'Greater Noida', 'regular', 'College', 'Pharmaceutical Sciences'],
    ['accurate-college-of-pharmacy-greater-noida', 'Accurate College of Pharmacy', 'Greater Noida', 'regular', 'College', 'Pharmaceutical Sciences'],
    ['ram-eesh-institute-of-vocational-and-technical-education-greater-noida', 'Ram-Eesh Institute of Vocational and Technical Education', 'Greater Noida', 'regular', 'College', 'Pharmaceutical Sciences (NBA Accredited)'],
    ['jaypee-institute-of-information-technology-jiit-noida', 'Jaypee Institute of Information Technology (JIIT)', 'Noida', 'regular', 'Institute', 'Computer Science & Engineering'],
    ['jaypee-institute-of-information-technology-online-noida', 'Jaypee Institute of Information Technology (JIIT Online - CDOE)', 'Noida', 'online', 'Institute', 'Business Administration (Online)'],
    ['abes-engineering-college-ghaziabad', 'ABES Engineering College', 'Ghaziabad', 'regular', 'College', 'Computer Science & Engineering'],
    ['ims-ghaziabad', 'Institute of Management Studies (IMS Ghaziabad)', 'Ghaziabad', 'regular', 'Institute', 'Marketing, Finance, HR & Business Analytics'],
    ['ajay-kumar-garg-engineering-college-akgec-ghaziabad', 'Ajay Kumar Garg Engineering College (AKGEC)', 'Ghaziabad', 'regular', 'College', 'Computer Science & Engineering'],
    ['meerut-institute-of-technology-mit-meerut', 'Meerut Institute of Technology (MIT)', 'Meerut', 'regular', 'College', 'Computer Science & Engineering'],
    ['kite-group-of-institutions-meerut', 'KITE Group of Institutions', 'Meerut', 'regular', 'College', 'Computer Science & Engineering'],
    ['krishna-group-of-institutions-meerut', 'Krishna Group of Institutions', 'Meerut', 'regular', 'College', 'Marketing & Human Resource Management'],
    ['bhagwati-institute-of-management-and-technology-bimt-meerut', 'Bhagwati Institute of Management and Technology (BIMT)', 'Meerut', 'regular', 'College', 'Business Administration'],
    ['pt-deen-dayal-upadhyay-management-college-ddumc-meerut', 'Pt. Deen Dayal Upadhyay Management College (DDUMC)', 'Meerut', 'regular', 'College', 'Business Administration (Digital Marketing & Management)'],
    ['college-of-engineering-and-rural-technology-cert-meerut', 'College of Engineering and Rural Technology (CERT)', 'Meerut', 'regular', 'College', 'Computer Science & Engineering'],
    ['manthan-college-of-law-meerut', 'Manthan College of Law', 'Meerut', 'regular', 'College', 'Bachelor of Laws (3-Year LL.B)'],
    ['panchwati-institute-of-engineering-and-technology-meerut', 'Panchwati Institute of Engineering and Technology', 'Meerut', 'regular', 'College', 'Computer Science & Engineering'],
    ['forte-institute-of-technology-meerut', 'FIT Group of Institutions - Meerut', 'Meerut', 'regular', 'College', 'Computer Applications & Web Development'],
    ['abss-institute-of-technology-meerut', 'ABSS Institute of Technology', 'Meerut', 'regular', 'College', 'Computer Science & Engineering'],
    ['dewan-vs-group-of-institutions-meerut', 'Dewan V.S. Group of Institutions', 'Meerut', 'regular', 'College', 'Computer Science & Engineering'],
    ['meerut-institute-of-engineering-and-technology-miet', 'Meerut Institute of Engineering and Technology', 'Meerut', 'regular', 'College', 'Computer Science & Engineering'],
    ['bharat-institute-of-technology-bit-meerut', 'Bharat Institute of Technology', 'Meerut', 'regular', 'College', 'Computer Science & Engineering'],
    ['translam-institute-of-technology-and-management-meerut', 'Translam Institute of Technology and Management', 'Meerut', 'regular', 'College', 'Computer Science & Engineering'],
]);

test('jiit online campus is linked to parent jiit regular campus and seeder preserves existing images and child records on rerun', function () {
    $jiitRegular = College::where('slug', 'jaypee-institute-of-information-technology-jiit-noida')->first();
    $jiitOnline = College::where('slug', 'jaypee-institute-of-information-technology-online-noida')->first();

    expect($jiitOnline->parent_college_id)->toBe($jiitRegular->id);

    $fit = College::where('slug', 'forte-institute-of-technology-meerut')->first();
    DB::table('colleges')->where('id', $fit->id)->update([
        'name' => 'Forte Institute of Technology',
        'logo' => 'colleges/logos/existing-fit-logo.png',
        'banner_image' => 'colleges/banners/existing-fit-banner.jpg',
        'sample_certificate_image' => 'colleges/certs/existing-cert.png',
        'brochure_pdf' => 'colleges/brochures/existing-brochure.pdf',
    ]);
    $firstRecruiterId = DB::table('college_recruiters')->where('college_id', $fit->id)->value('id');
    DB::table('college_recruiters')->where('id', $firstRecruiterId)->update(['logo' => 'recruiters/existing-recruiter.png']);

    $countBefore = College::count();
    $this->seed(NcrMeerutCollegesSeeder::class);
    expect(College::count())->toBe($countBefore);

    $fit->refresh();
    expect($fit->name)->toBe('FIT Group of Institutions - Meerut');
    expect($fit->logo)->toBe('colleges/logos/existing-fit-logo.png');
    expect($fit->banner_image)->toBe('colleges/banners/existing-fit-banner.jpg');
    expect($fit->sample_certificate_image)->toBe('colleges/certs/existing-cert.png');
    expect($fit->brochure_pdf)->toBe('colleges/brochures/existing-brochure.pdf');
    expect(DB::table('college_recruiters')->where('id', $firstRecruiterId)->value('logo'))
        ->toBe('recruiters/existing-recruiter.png');
});
