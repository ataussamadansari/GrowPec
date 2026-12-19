<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class NcrMeerutCollegesSeeder extends Seeder
{
    /** @var array<string, int> */
    private array $courseIds = [];

    /** @var array<string, int> */
    private array $specializationIds = [];

    public function run(): void
    {
        $this->loadAcademicMappings();

        DB::transaction(function (): void {
            $this->seedCollegesInSequence();
        });

        Cache::forget('global_colleges_list');
    }

    /**
     * Load Course and Specialization IDs from the database.
     */
    private function loadAcademicMappings(): void
    {
        $this->courseIds = DB::table('courses')
            ->pluck('id', 'slug')
            ->map(fn ($id): int => (int) $id)
            ->toArray();

        $specs = DB::table('specializations')
            ->join('courses', 'specializations.course_id', '=', 'courses.id')
            ->select('specializations.id', 'specializations.name', 'courses.slug as course_slug')
            ->get();

        foreach ($specs as $sp) {
            $this->specializationIds[$sp->course_slug.'|'.$sp->name] = (int) $sp->id;
        }
    }

    /**
     * Seed NCR & Meerut colleges strictly in sequence.
     */
    private function seedCollegesInSequence(): void
    {
        $colleges = [
            $this->nietGreaterNoida(),
            $this->gniotGreaterNoida(),
            $this->glBajajGreaterNoida(),
            $this->itsEngineeringGreaterNoida(),
            $this->jssateNoida(),
            $this->iimtPharmacyGreaterNoida(),
            $this->accuratePharmacyGreaterNoida(),
            $this->ramEeshGreaterNoida(),
            $this->jiitNoidaRegular(),
            $this->jiitNoidaOnline(),
            $this->abesEngineeringGhaziabad(),
            $this->imsGhaziabad(),
            $this->akgecGhaziabad(),
            $this->mitMeerut(),
            $this->kiteGroupMeerut(),
            $this->krishnaGroupMeerut(),
            $this->bimtMeerut(),
            $this->ddumcMeerut(),
            $this->certMeerut(),
            $this->manthanLawMeerut(),
            $this->panchwatiMeerut(),
            $this->fitGroupOfInstitutionsMeerut(),
            $this->abssitCollegeMeerut(),
            $this->dewanCollegeMeerut(),
            $this->mietCollegeMeerut(),
            $this->bitCollegeMeerut(),
            $this->translamInstituteMeerut(),
        ];

        foreach ($colleges as $def) {
            $this->seedSingleCollege($def);
        }
    }

    /* ══════════════════════════════════════════════════════════════════════════
     * 1. Noida Institute of Engineering and Technology (NIET), Greater Noida
     * ══════════════════════════════════════════════════════════════════════════ */
    private function nietGreaterNoida(): array
    {
        return [
            'name' => 'Noida Institute of Engineering and Technology (NIET)',
            'short_name' => 'NIET Greater Noida',
            'slug' => 'noida-institute-of-engineering-and-technology-niet-greater-noida',
            'college_mode' => 'regular',
            'type' => 'Autonomous',
            'institution_category' => 'College',
            'university' => 'Dr. A.P.J. Abdul Kalam Technical University (AKTU), Lucknow (UGC Autonomous)',
            'website' => 'https://www.niet.co.in',
            'state' => 'Uttar Pradesh',
            'city' => 'Greater Noida',
            'address' => '19, Institutional Area, Knowledge Park-II, Greater Noida, Uttar Pradesh - 201306',
            'year' => '2001',
            'campus' => '14+ Acres Wi-Fi Enabled Campus in Knowledge Park-II',
            'approvals' => 'UGC Autonomous, AICTE, PCI, NAAC A (3.23 CGPA), NBA Accredited',
            'naac_grade' => 'A',
            'ugc_approved' => true,
            'nirf_rank' => '101-150',
            'nirf_year' => '2024',
            'entrance_exams' => 'JEE Main, CUET-UG, CUET-PG, GATE, GPAT, CAT, MAT',
            'rating' => 4.5,
            'reviews_count' => 1450,
            'highest' => '₹44.00 LPA',
            'average' => '₹6.00 LPA',
            'is_featured' => true,
            'overview' => 'Noida Institute of Engineering and Technology (NIET), established in 2001 in Knowledge Park-II, Greater Noida, is the first private engineering institute in Uttar Pradesh to be granted Autonomous status by the UGC. Affiliated to AKTU Lucknow and accredited with NAAC Grade A (3.23 CGPA) along with NBA accreditation across flagship B.Tech, B.Pharm, MBA, and MCA programs, NIET is ranked in the NIRF 101–150 band in Engineering and among India\'s top 45 Pharmacy institutions.',
            'scholarship_info' => 'UP Government Post-Matric Scholarships, merit-based tuition waivers for high JEE Main / CUET rankers, and special fee concessions for meritorious girl students.',
            'courses' => [
                ['slug' => 'btech', 'spec' => 'Computer Science & Engineering', 'fee' => 175000.00, 'duration' => '4 Years', 'seats' => 300, 'exam' => 'JEE Main / UPTAC', 'eligibility' => '10+2 with Physics, Mathematics & Chemistry/CS with min 45% marks'],
                ['slug' => 'btech', 'spec' => 'Artificial Intelligence & Machine Learning', 'fee' => 175000.00, 'duration' => '4 Years', 'seats' => 180, 'exam' => 'JEE Main / UPTAC', 'eligibility' => '10+2 PCM with min 45% marks'],
                ['slug' => 'btech', 'spec' => 'Data Science & Analytics', 'fee' => 175000.00, 'duration' => '4 Years', 'seats' => 120, 'exam' => 'JEE Main / UPTAC', 'eligibility' => '10+2 PCM with min 45% marks'],
                ['slug' => 'btech', 'spec' => 'Information Technology', 'fee' => 175000.00, 'duration' => '4 Years', 'seats' => 180, 'exam' => 'JEE Main / UPTAC', 'eligibility' => '10+2 PCM with min 45% marks'],
                ['slug' => 'btech', 'spec' => 'Electronics & Communication Engineering', 'fee' => 165000.00, 'duration' => '4 Years', 'seats' => 120, 'exam' => 'JEE Main / UPTAC', 'eligibility' => '10+2 PCM with min 45% marks'],
                ['slug' => 'btech', 'spec' => 'Biotechnology Engineering', 'fee' => 165000.00, 'duration' => '4 Years', 'seats' => 60, 'exam' => 'JEE Main / CUET-UG', 'eligibility' => '10+2 with Physics, Chemistry & Maths/Biology with min 45% marks'],
                ['slug' => 'bpharma', 'spec' => 'Pharmaceutical Sciences', 'fee' => 155000.00, 'duration' => '4 Years', 'seats' => 100, 'exam' => 'CUET-UG / 10+2 Merit', 'eligibility' => '10+2 with Physics, Chemistry & Maths/Biology with min 50% marks'],
                ['slug' => 'mba', 'spec' => 'Marketing & Finance', 'fee' => 165000.00, 'duration' => '2 Years', 'seats' => 180, 'exam' => 'CUET-PG / CAT / MAT', 'eligibility' => 'Graduation in any stream with min 50% aggregate marks'],
                ['slug' => 'pgdm', 'spec' => 'General Management & Business Analytics', 'fee' => 195000.00, 'duration' => '2 Years', 'seats' => 120, 'exam' => 'CAT / MAT / CMAT / XAT', 'eligibility' => 'Bachelor degree with min 50% marks'],
                ['slug' => 'mca', 'spec' => 'Computer Applications', 'fee' => 155000.00, 'duration' => '2 Years', 'seats' => 180, 'exam' => 'CUET-PG', 'eligibility' => 'BCA / B.Sc (CS/IT) or Graduation with Mathematics with min 50% marks'],
                ['slug' => 'bba', 'spec' => 'Business Administration', 'fee' => 125000.00, 'duration' => '3 Years', 'seats' => 120, 'exam' => '10+2 Merit / CUET-UG', 'eligibility' => '10+2 in any discipline with min 45% marks'],
                ['slug' => 'bca', 'spec' => 'Computer Applications', 'fee' => 125000.00, 'duration' => '3 Years', 'seats' => 120, 'exam' => '10+2 Merit / CUET-UG', 'eligibility' => '10+2 with Mathematics / Computer Science with min 45% marks'],
            ],
            'highlights' => [
                ['title' => 'First UGC Autonomous Institute in UP', 'value' => 'Industry-updated autonomous curriculum and evaluation system', 'icon' => 'bi-patch-check-fill'],
                ['title' => 'NIRF & NAAC Accredited', 'value' => 'NAAC Grade A (3.23), NBA programs, NIRF Engineering 101–150 & Pharmacy Top 45', 'icon' => 'bi-award-fill'],
                ['title' => '3,100+ Placement Offers', 'value' => 'Highest package ₹44 LPA with 500+ global recruiting partners', 'icon' => 'bi-briefcase-fill'],
            ],
            'accreditations' => [
                ['authority' => 'UGC', 'accreditation' => 'Autonomous Institution Status', 'grade' => 'Autonomous', 'year' => '2020', 'description' => 'First private engineering institute in Uttar Pradesh conferred Autonomous status by UGC.'],
                ['authority' => 'NAAC', 'accreditation' => 'Institutional Accreditation', 'grade' => 'A (3.23 CGPA)', 'year' => '2023', 'description' => 'Accredited by National Assessment and Accreditation Council with Grade A.'],
                ['authority' => 'NIRF', 'accreditation' => 'NIRF India Rankings', 'rank' => '101-150 (Engg) / Top 45 (Pharm)', 'year' => '2024', 'description' => 'Ranked among top Engineering and Pharmacy institutions in India.'],
                ['authority' => 'NBA', 'accreditation' => 'Program Accreditation', 'grade' => 'Accredited', 'year' => '2024', 'description' => 'Flagship B.Tech, B.Pharm, MBA & MCA programs accredited by NBA.'],
            ],
            'facilities' => [
                ['name' => 'Mercedes-Benz & Capgemini Innovation Labs', 'icon' => 'bi-cpu'],
                ['name' => 'Central Digital Library & DELNET Access', 'icon' => 'bi-book'],
                ['name' => 'Separate Boys & Girls Hostels with Wi-Fi', 'icon' => 'bi-house-door'],
                ['name' => '24x7 Medical Dispensary & Cafeterias', 'icon' => 'bi-hospital'],
                ['name' => 'Indoor Sports Complex & Gymnasium', 'icon' => 'bi-trophy'],
            ],
            'placement_stats' => [
                ['label' => 'Highest Package', 'value' => '₹44.00 LPA', 'year' => '2024'],
                ['label' => 'Average Package', 'value' => '₹6.00 LPA', 'year' => '2024'],
                ['label' => 'Total Offers', 'value' => '3,100+', 'year' => '2024'],
            ],
            'recruiters' => ['Microsoft', 'Amazon', 'Autodesk', 'AMD', 'Capgemini', 'TCS', 'Accenture', 'Cognizant', 'Wipro', 'HCL', 'JP Morgan'],
            'scholarships' => [
                ['name' => 'UP Government Post-Matric Scholarship', 'eligibility' => 'Domicile of Uttar Pradesh meeting family income norms', 'amount' => 'As per UP Govt norms'],
                ['name' => 'NIET Academic Merit Scholarship', 'eligibility' => 'Top rankers in JEE Main / AKTU semester toppers', 'amount' => 'Up to 100% Tuition Waiver'],
            ],
            'admission_sections' => [
                ['section_key' => 'process', 'title' => 'NIET Admission Process', 'content' => 'Admissions are conducted via UPTAC counselling based on JEE Main / CUET scores, alongside direct merit admission for eligible seats.', 'items' => ['Register online at niet.co.in or UPTAC counselling portal', 'Submit JEE Main / CUET-UG / CUET-PG scorecard', 'Attend counselling & verify original academic certificates', 'Confirm seat by paying academic registration fee']],
            ],
            'faqs' => [
                ['q' => 'Is NIET Greater Noida an autonomous college?', 'a' => 'Yes, NIET is the first private engineering institute in Uttar Pradesh to receive UGC Autonomous status while remaining affiliated to AKTU Lucknow.'],
                ['q' => 'What is the highest package at NIET Greater Noida?', 'a' => 'NIET has recorded top packages reaching ₹44 LPA to ₹51 LPA with major product and IT recruiters like Microsoft, Amazon, and Autodesk.'],
            ],
        ];
    }

    /* ══════════════════════════════════════════════════════════════════════════
     * 2. Greater Noida Institute of Technology (GNIOT), Greater Noida
     * ══════════════════════════════════════════════════════════════════════════ */
    private function gniotGreaterNoida(): array
    {
        return [
            'name' => 'Greater Noida Institute of Technology (GNIOT)',
            'short_name' => 'GNIOT Greater Noida',
            'slug' => 'greater-noida-institute-of-technology-gniot-greater-noida',
            'college_mode' => 'regular',
            'type' => 'Private',
            'institution_category' => 'College',
            'university' => 'Dr. A.P.J. Abdul Kalam Technical University (AKTU) & CCS University',
            'website' => 'https://www.gniotgroup.edu.in',
            'state' => 'Uttar Pradesh',
            'city' => 'Greater Noida',
            'address' => 'Plot No. 7, Knowledge Park-II, Greater Noida, Gautam Buddh Nagar, Uttar Pradesh - 201306',
            'year' => '2001',
            'campus' => '17+ Acres Campus near Knowledge Park-II Metro Station',
            'approvals' => 'AICTE, NAAC A+, NBA (CSE), AKTU & CCSU Affiliated',
            'naac_grade' => 'A+',
            'ugc_approved' => true,
            'nirf_rank' => null,
            'nirf_year' => null,
            'entrance_exams' => 'JEE Main, CUET-UG, CUET-PG, CAT, MAT, CMAT',
            'rating' => 4.3,
            'reviews_count' => 1120,
            'highest' => '₹28.00 LPA (Domestic) / ₹70.00 LPA (International)',
            'average' => '₹5.25 LPA',
            'is_featured' => true,
            'overview' => 'Greater Noida Institute of Technology (GNIOT), established in 2001 by the Shri Ram Educational Trust, is a premier NAAC A+ accredited institution situated at Knowledge Park-II, Greater Noida—walking distance from the Metro station. Offering AICTE-approved Engineering, Management (MBA/PGDM), Computer Applications (MCA/BCA), and Commerce/Management UG programs affiliated to AKTU and CCSU, GNIOT focuses heavily on practical engineering labs and corporate readiness.',
            'scholarship_info' => 'Merit scholarships based on 10+2 percentage and JEE Main / CAT scores, plus UP State Post-Matric fee reimbursement schemes.',
            'courses' => [
                ['slug' => 'btech', 'spec' => 'Computer Science & Engineering', 'fee' => 135000.00, 'duration' => '4 Years', 'seats' => 240, 'exam' => 'JEE Main / UPTAC', 'eligibility' => '10+2 with Physics, Mathematics & Chemistry/CS with min 45% marks'],
                ['slug' => 'btech', 'spec' => 'Artificial Intelligence & Machine Learning', 'fee' => 135000.00, 'duration' => '4 Years', 'seats' => 120, 'exam' => 'JEE Main / UPTAC', 'eligibility' => '10+2 PCM with min 45% marks'],
                ['slug' => 'btech', 'spec' => 'Information Technology', 'fee' => 135000.00, 'duration' => '4 Years', 'seats' => 120, 'exam' => 'JEE Main / UPTAC', 'eligibility' => '10+2 PCM with min 45% marks'],
                ['slug' => 'btech', 'spec' => 'Electronics & Communication Engineering', 'fee' => 125000.00, 'duration' => '4 Years', 'seats' => 60, 'exam' => 'JEE Main / UPTAC', 'eligibility' => '10+2 PCM with min 45% marks'],
                ['slug' => 'btech', 'spec' => 'Mechanical Engineering', 'fee' => 125000.00, 'duration' => '4 Years', 'seats' => 60, 'exam' => 'JEE Main / UPTAC', 'eligibility' => '10+2 PCM with min 45% marks'],
                ['slug' => 'mba', 'spec' => 'Marketing & Human Resource Management', 'fee' => 135000.00, 'duration' => '2 Years', 'seats' => 180, 'exam' => 'CUET-PG / CAT / MAT', 'eligibility' => 'Graduation with min 50% marks'],
                ['slug' => 'pgdm', 'spec' => 'Finance & Business Analytics', 'fee' => 245000.00, 'duration' => '2 Years', 'seats' => 180, 'exam' => 'CAT / MAT / CMAT / XAT', 'eligibility' => 'Bachelor degree with min 50% marks'],
                ['slug' => 'mca', 'spec' => 'Computer Applications', 'fee' => 125000.00, 'duration' => '2 Years', 'seats' => 120, 'exam' => 'CUET-PG', 'eligibility' => 'BCA / Graduation with Mathematics at 10+2 or UG with min 50% marks'],
                ['slug' => 'bba', 'spec' => 'Business Administration', 'fee' => 92000.00, 'duration' => '3 Years', 'seats' => 180, 'exam' => '10+2 Merit / CUET-UG', 'eligibility' => '10+2 in any stream with min 45% marks'],
                ['slug' => 'bca', 'spec' => 'Computer Applications', 'fee' => 95000.00, 'duration' => '3 Years', 'seats' => 180, 'exam' => '10+2 Merit / CUET-UG', 'eligibility' => '10+2 with Mathematics / Computer Science with min 45% marks'],
                ['slug' => 'bcom', 'spec' => 'Financial Accounting & Commerce', 'fee' => 68000.00, 'duration' => '3 Years', 'seats' => 120, 'exam' => '10+2 Merit', 'eligibility' => '10+2 in Commerce/Science with min 45% marks'],
            ],
            'highlights' => [
                ['title' => 'NAAC A+ Accredited Campus', 'value' => 'Awarded NAAC Grade A+ with NBA accredited CSE department', 'icon' => 'bi-patch-check-fill'],
                ['title' => 'Metro-Connected Knowledge Park-II', 'value' => 'Walking distance from Knowledge Park-II Aqua Line Metro Station', 'icon' => 'bi-geo-alt-fill'],
                ['title' => 'Strong Corporate Resource Centre', 'value' => '200+ recruiters with domestic packages up to ₹28 LPA', 'icon' => 'bi-briefcase-fill'],
            ],
            'accreditations' => [
                ['authority' => 'NAAC', 'accreditation' => 'Institutional Accreditation', 'grade' => 'A+', 'year' => '2024', 'description' => 'Accredited with NAAC Grade A+ in its accreditation cycle.'],
                ['authority' => 'NBA', 'accreditation' => 'Program Accreditation', 'grade' => 'Accredited (CSE)', 'year' => '2024', 'description' => 'B.Tech Computer Science & Engineering accredited by NBA.'],
                ['authority' => 'AICTE', 'accreditation' => 'Statutory Approval', 'grade' => 'Approved', 'year' => '2024', 'description' => 'All technical and management programs approved by AICTE, New Delhi.'],
            ],
            'facilities' => [
                ['name' => 'Apple iOS & Microsoft Innovation Labs', 'icon' => 'bi-laptop'],
                ['name' => 'Central Library & Digital E-Journals', 'icon' => 'bi-book'],
                ['name' => 'AC & Non-AC Boys and Girls Hostels', 'icon' => 'bi-house-door'],
                ['name' => 'Auditorium & Seminar Complex', 'icon' => 'bi-building'],
                ['name' => 'Sports Ground & Indoor Fitness Centre', 'icon' => 'bi-trophy'],
            ],
            'placement_stats' => [
                ['label' => 'Highest Package', 'value' => '₹28.00 LPA', 'year' => '2024'],
                ['label' => 'Average Package', 'value' => '₹5.25 LPA', 'year' => '2024'],
                ['label' => 'Recruiting Partners', 'value' => '200+', 'year' => '2024'],
            ],
            'recruiters' => ['TCS', 'Infosys', 'Wipro', 'Deloitte', 'Cognizant', 'HDFC Bank', 'ICICI Bank', 'Vivo', 'Reliance', 'Capgemini'],
            'scholarships' => [
                ['name' => 'GNIOT Merit Scholarship', 'eligibility' => '80%+ in Class 12 or high JEE Main / CAT percentile', 'amount' => '₹15,000 - ₹50,000 Waiver'],
                ['name' => 'UP State Post-Matric Scholarship', 'eligibility' => 'Eligible UP domicile students as per Samaj Kalyan norms', 'amount' => 'As per UP Govt norms'],
            ],
            'admission_sections' => [
                ['section_key' => 'process', 'title' => 'GNIOT Admission Procedure', 'content' => 'Candidates can apply through UPTAC counselling (JEE Main / CUET) or via the GNIOT direct admission portal.', 'items' => ['Fill online application at gniotgroup.edu.in', 'Appear for UPTAC counselling or GNIOT merit screening', 'Complete document verification at Knowledge Park-II campus', 'Deposit academic fee to confirm seat allotment']],
            ],
            'faqs' => [
                ['q' => 'What is the NAAC grade of GNIOT Greater Noida?', 'a' => 'GNIOT Greater Noida is accredited with NAAC Grade A+ and holds NBA accreditation for its B.Tech CSE program.'],
                ['q' => 'Which courses are offered at GNIOT?', 'a' => 'GNIOT offers B.Tech, M.Tech, MBA, PGDM, MCA, BBA, BCA, and B.Com programs.'],
            ],
        ];
    }

    /* ══════════════════════════════════════════════════════════════════════════
     * 3. GL Bajaj Institute of Technology and Management (GLBITM), Greater Noida
     * ══════════════════════════════════════════════════════════════════════════ */
    private function glBajajGreaterNoida(): array
    {
        return [
            'name' => 'GL Bajaj Institute of Technology and Management (GLBITM)',
            'short_name' => 'GL Bajaj (GLBITM)',
            'slug' => 'gl-bajaj-institute-of-technology-and-management-greater-noida',
            'college_mode' => 'regular',
            'type' => 'Private',
            'institution_category' => 'College',
            'university' => 'Dr. A.P.J. Abdul Kalam Technical University (AKTU), Lucknow',
            'website' => 'https://www.glbitm.org',
            'state' => 'Uttar Pradesh',
            'city' => 'Greater Noida',
            'address' => 'Plot No. 2, APJ Abdul Kalam Road, Knowledge Park-III, Greater Noida, Gautam Buddh Nagar, Uttar Pradesh - 201306',
            'year' => '2007',
            'campus' => '15 Acres Modern Campus in Knowledge Park-III',
            'approvals' => 'AICTE, NAAC A+, NBA Accredited, QS I-Gauge Diamond Rating',
            'naac_grade' => 'A+',
            'ugc_approved' => true,
            'nirf_rank' => '151-200',
            'nirf_year' => '2024',
            'entrance_exams' => 'JEE Main, CUET-PG, GATE, CAT, MAT',
            'rating' => 4.6,
            'reviews_count' => 1680,
            'highest' => '₹58.00 LPA',
            'average' => '₹7.35 LPA',
            'is_featured' => true,
            'overview' => 'GL Bajaj Institute of Technology and Management (GLBITM), established under the Rajiv Memorial Academic Welfare Society in Knowledge Park-III, Greater Noida, is among North India\'s highest-ranked private engineering colleges. Accredited with NAAC Grade A+ and NBA across core B.Tech branches, and ranked in the NIRF Engineering 151–200 band, GLBITM is widely recognized for exceptional tech placements with top packages reaching ₹58 LPA.',
            'scholarship_info' => 'UP Government Post-Matric scholarship schemes and institutional merit awards for AKTU university rank holders.',
            'courses' => [
                ['slug' => 'btech', 'spec' => 'Computer Science & Engineering', 'fee' => 130000.00, 'duration' => '4 Years', 'seats' => 300, 'exam' => 'JEE Main / UPTAC', 'eligibility' => '10+2 with Physics, Mathematics & Chemistry/CS with min 45% marks'],
                ['slug' => 'btech', 'spec' => 'Artificial Intelligence & Machine Learning', 'fee' => 130000.00, 'duration' => '4 Years', 'seats' => 180, 'exam' => 'JEE Main / UPTAC', 'eligibility' => '10+2 PCM with min 45% marks'],
                ['slug' => 'btech', 'spec' => 'Data Science & Analytics', 'fee' => 130000.00, 'duration' => '4 Years', 'seats' => 120, 'exam' => 'JEE Main / UPTAC', 'eligibility' => '10+2 PCM with min 45% marks'],
                ['slug' => 'btech', 'spec' => 'Information Technology', 'fee' => 130000.00, 'duration' => '4 Years', 'seats' => 180, 'exam' => 'JEE Main / UPTAC', 'eligibility' => '10+2 PCM with min 45% marks'],
                ['slug' => 'btech', 'spec' => 'Electronics & Communication Engineering', 'fee' => 125000.00, 'duration' => '4 Years', 'seats' => 180, 'exam' => 'JEE Main / UPTAC', 'eligibility' => '10+2 PCM with min 45% marks'],
                ['slug' => 'btech', 'spec' => 'Mechanical Engineering', 'fee' => 120000.00, 'duration' => '4 Years', 'seats' => 60, 'exam' => 'JEE Main / UPTAC', 'eligibility' => '10+2 PCM with min 45% marks'],
                ['slug' => 'mtech', 'spec' => 'Computer Science & Engineering', 'fee' => 115000.00, 'duration' => '2 Years', 'seats' => 18, 'exam' => 'GATE / CUET-PG', 'eligibility' => 'B.Tech / B.E. in CSE/IT with min 60% marks'],
                ['slug' => 'mba', 'spec' => 'Marketing & Finance', 'fee' => 125000.00, 'duration' => '2 Years', 'seats' => 120, 'exam' => 'CUET-PG / CAT / MAT', 'eligibility' => 'Bachelor degree with min 50% aggregate marks'],
                ['slug' => 'mca', 'spec' => 'Computer Applications', 'fee' => 120000.00, 'duration' => '2 Years', 'seats' => 120, 'exam' => 'CUET-PG', 'eligibility' => 'BCA or Graduation with Maths at 10+2/UG with min 50% marks'],
            ],
            'highlights' => [
                ['title' => 'NAAC A+ & NIRF Ranked 151–200', 'value' => 'Consistently ranked among top engineering institutes in India', 'icon' => 'bi-trophy-fill'],
                ['title' => '₹58 LPA Highest Package', 'value' => 'Average package of ₹7.35 LPA with Palo Alto, ServiceNow & Meesho offers', 'icon' => 'bi-briefcase-fill'],
                ['title' => 'QS I-Gauge Diamond Rated', 'value' => 'NBA accredited engineering branches and high-impact coding ecosystem', 'icon' => 'bi-patch-check-fill'],
            ],
            'accreditations' => [
                ['authority' => 'NAAC', 'accreditation' => 'Institutional Accreditation', 'grade' => 'A+', 'year' => '2023', 'description' => 'Accredited with NAAC Grade A+ for academic quality and placement outcomes.'],
                ['authority' => 'NIRF', 'accreditation' => 'NIRF Engineering Ranking', 'rank' => '151-200 Band', 'year' => '2024', 'description' => 'Featured in the NIRF top 200 Engineering institutions nationally.'],
                ['authority' => 'NBA', 'accreditation' => 'Program Accreditation', 'grade' => 'Accredited', 'year' => '2024', 'description' => 'Core B.Tech programs hold National Board of Accreditation (NBA).'],
            ],
            'facilities' => [
                ['name' => 'NVIDIA AI & High-Performance Computing Lab', 'icon' => 'bi-cpu'],
                ['name' => 'Central Library & Digital Knowledge Hub', 'icon' => 'bi-book'],
                ['name' => 'Boys & Girls Campus Hostels', 'icon' => 'bi-house-door'],
                ['name' => 'Auditorium & Innovation Incubation Centre', 'icon' => 'bi-building'],
                ['name' => 'Sports Arena & Cafeteria', 'icon' => 'bi-trophy'],
            ],
            'placement_stats' => [
                ['label' => 'Highest Package', 'value' => '₹58.00 LPA', 'year' => '2024'],
                ['label' => 'Average Package', 'value' => '₹7.35 LPA', 'year' => '2024'],
                ['label' => 'Placement Rate', 'value' => '90%+', 'year' => '2024'],
            ],
            'recruiters' => ['Amazon', 'Microsoft', 'Palo Alto Networks', 'ServiceNow', 'Meesho', 'Autodesk', 'TCS', 'Infosys', 'Cognizant', 'Capgemini'],
            'scholarships' => [
                ['name' => 'UP Government Post-Matric Scholarship', 'eligibility' => 'UP domicile students satisfying annual family income limits', 'amount' => 'As per UP Govt norms'],
                ['name' => 'AKTU Rank Holder Excellence Award', 'eligibility' => 'University Top-10 merit list students across semesters', 'amount' => 'Cash Prize & Tuition Waiver'],
            ],
            'admission_sections' => [
                ['section_key' => 'process', 'title' => 'GL Bajaj Admission Process', 'content' => '85% of B.Tech seats are filled through UPTAC (JEE Main) counselling and 15% via merit-based management quota.', 'items' => ['Qualify JEE Main / CUET-PG entrance examination', 'Participate in UPTAC centralized counselling choosing GLBITM', 'Report to Knowledge Park-III campus with allotment letter', 'Complete verification and fee submission']],
            ],
            'faqs' => [
                ['q' => 'What is the average and highest package at GL Bajaj Greater Noida?', 'a' => 'GL Bajaj records an average package of around ₹7.35 LPA, with top product-company offers reaching ₹57–58 LPA.'],
                ['q' => 'Is GL Bajaj NAAC and NBA accredited?', 'a' => 'Yes, GLBITM holds NAAC Grade A+ accreditation, NBA accreditation for core B.Tech branches, and a 151–200 NIRF Engineering ranking.'],
            ],
        ];
    }

    /* ══════════════════════════════════════════════════════════════════════════
     * 4. I.T.S Engineering College, Greater Noida
     * ══════════════════════════════════════════════════════════════════════════ */
    private function itsEngineeringGreaterNoida(): array
    {
        return [
            'name' => 'I.T.S Engineering College',
            'short_name' => 'I.T.S Engineering College',
            'slug' => 'its-engineering-college-greater-noida',
            'college_mode' => 'regular',
            'type' => 'Private',
            'institution_category' => 'College',
            'university' => 'Dr. A.P.J. Abdul Kalam Technical University (AKTU), Lucknow',
            'website' => 'https://itsengg.edu.in',
            'state' => 'Uttar Pradesh',
            'city' => 'Greater Noida',
            'address' => 'Plot No. 46, Knowledge Park-III, Greater Noida, Uttar Pradesh - 201310',
            'year' => '2006',
            'campus' => '13 Acres Wi-Fi Enabled Campus in Knowledge Park-III',
            'approvals' => 'AICTE, NAAC A, NBA Accredited Programs, AKTU Affiliated',
            'naac_grade' => 'A',
            'ugc_approved' => true,
            'nirf_rank' => null,
            'nirf_year' => null,
            'entrance_exams' => 'JEE Main, CUET-UG, CUET-PG, CAT, MAT',
            'rating' => 4.2,
            'reviews_count' => 640,
            'highest' => '₹49.00 LPA',
            'average' => '₹4.80 LPA',
            'is_featured' => false,
            'overview' => 'I.T.S Engineering College, established in 2006 under the I.T.S Education Group in Knowledge Park-III, Greater Noida, is a NAAC Grade A and NBA-accredited technical and management institution affiliated to AKTU Lucknow. Known for its Centres of Excellence (Apple iOS Lab, Rockwell Automation, National Instruments LabVIEW), the college delivers strong engineering and MBA education with focused corporate training.',
            'scholarship_info' => 'Merit scholarships for high JEE Main and 10+2 PCM scores alongside UP State Government Post-Matric scholarship support.',
            'courses' => [
                ['slug' => 'btech', 'spec' => 'Computer Science & Engineering', 'fee' => 132000.00, 'duration' => '4 Years', 'seats' => 180, 'exam' => 'JEE Main / UPTAC', 'eligibility' => '10+2 with Physics, Mathematics & Chemistry/CS with min 45% marks'],
                ['slug' => 'btech', 'spec' => 'Artificial Intelligence & Machine Learning', 'fee' => 132000.00, 'duration' => '4 Years', 'seats' => 60, 'exam' => 'JEE Main / UPTAC', 'eligibility' => '10+2 PCM with min 45% marks'],
                ['slug' => 'btech', 'spec' => 'Data Science & Analytics', 'fee' => 132000.00, 'duration' => '4 Years', 'seats' => 60, 'exam' => 'JEE Main / UPTAC', 'eligibility' => '10+2 PCM with min 45% marks'],
                ['slug' => 'btech', 'spec' => 'Electronics & Communication Engineering', 'fee' => 122000.00, 'duration' => '4 Years', 'seats' => 60, 'exam' => 'JEE Main / UPTAC', 'eligibility' => '10+2 PCM with min 45% marks'],
                ['slug' => 'btech', 'spec' => 'Mechanical Engineering', 'fee' => 122000.00, 'duration' => '4 Years', 'seats' => 60, 'exam' => 'JEE Main / UPTAC', 'eligibility' => '10+2 PCM with min 45% marks'],
                ['slug' => 'btech', 'spec' => 'Civil Engineering', 'fee' => 122000.00, 'duration' => '4 Years', 'seats' => 60, 'exam' => 'JEE Main / UPTAC', 'eligibility' => '10+2 PCM with min 45% marks'],
                ['slug' => 'mba', 'spec' => 'Marketing & Finance', 'fee' => 125000.00, 'duration' => '2 Years', 'seats' => 60, 'exam' => 'CUET-PG / CAT / MAT', 'eligibility' => 'Bachelor degree in any discipline with min 50% marks'],
            ],
            'highlights' => [
                ['title' => 'NAAC A & NBA Accredited', 'value' => 'Accredited by NAAC with Grade A and NBA for eligible B.Tech programs', 'icon' => 'bi-patch-check-fill'],
                ['title' => 'Industry Centres of Excellence', 'value' => 'Dedicated Apple iOS, Rockwell Automation, and NI LabVIEW labs', 'icon' => 'bi-cpu-fill'],
                ['title' => 'Highest Package ₹49 LPA', 'value' => '80%+ placement track record with Microsoft, TCS & Infosys', 'icon' => 'bi-briefcase-fill'],
            ],
            'accreditations' => [
                ['authority' => 'NAAC', 'accreditation' => 'Institutional Accreditation', 'grade' => 'A', 'year' => '2023', 'description' => 'Accredited with NAAC Grade A by the National Assessment and Accreditation Council.'],
                ['authority' => 'NBA', 'accreditation' => 'Program Accreditation', 'grade' => 'Accredited', 'year' => '2024', 'description' => 'Eligible undergraduate engineering programs accredited by NBA.'],
            ],
            'facilities' => [
                ['name' => 'Apple iOS & Rockwell Automation Labs', 'icon' => 'bi-cpu'],
                ['name' => 'Central Library & Digital Resource Centre', 'icon' => 'bi-book'],
                ['name' => 'Separate Boys & Girls Hostels', 'icon' => 'bi-house-door'],
                ['name' => 'Medical Facility & Multi-Cuisine Cafeteria', 'icon' => 'bi-hospital'],
                ['name' => 'Indoor & Outdoor Sports Complex', 'icon' => 'bi-trophy'],
            ],
            'placement_stats' => [
                ['label' => 'Highest Package', 'value' => '₹49.00 LPA', 'year' => '2024'],
                ['label' => 'Average Package', 'value' => '₹4.80 LPA', 'year' => '2024'],
                ['label' => 'Placement Rate', 'value' => '80%+', 'year' => '2024'],
            ],
            'recruiters' => ['Microsoft', 'TCS', 'Infosys', 'Wipro', 'Cognizant', 'Capgemini', 'HCL', 'Accenture', 'Tech Mahindra'],
            'scholarships' => [
                ['name' => 'I.T.S Academic Merit Scholarship', 'eligibility' => '85%+ in 10+2 PCM or top JEE Main percentiles', 'amount' => '₹15,000 - ₹40,000'],
                ['name' => 'UP Post-Matric Scholarship', 'eligibility' => 'UP domicile students fulfilling state income criteria', 'amount' => 'As per UP Govt norms'],
            ],
            'admission_sections' => [
                ['section_key' => 'process', 'title' => 'I.T.S Engineering Admission Process', 'content' => 'Admissions are conducted via UPTAC counselling (JEE Main / CUET) and direct merit screening.', 'items' => ['Apply online at itsengg.edu.in or via UPTAC counselling', 'Submit 10+2 marksheet and JEE Main / CUET scores', 'Verify documents at Plot No. 46, Knowledge Park-III', 'Pay academic fee to confirm seat']],
            ],
            'faqs' => [
                ['q' => 'What is the address of I.T.S Engineering College?', 'a' => 'I.T.S Engineering College is located at Plot No. 46, Knowledge Park-III, Greater Noida, Uttar Pradesh - 201310.'],
                ['q' => 'Which university is I.T.S Engineering College affiliated to?', 'a' => 'It is affiliated with Dr. A.P.J. Abdul Kalam Technical University (AKTU), Lucknow, and approved by AICTE.'],
            ],
        ];
    }

    /* ══════════════════════════════════════════════════════════════════════════
     * 5. JSS Academy of Technical Education (JSSATEN), Sector 62, Noida
     * ══════════════════════════════════════════════════════════════════════════ */
    private function jssateNoida(): array
    {
        return [
            'name' => 'JSS Academy of Technical Education (JSSATEN)',
            'short_name' => 'JSSATEN Noida',
            'slug' => 'jss-academy-of-technical-education-noida',
            'college_mode' => 'regular',
            'type' => 'Private',
            'institution_category' => 'College',
            'university' => 'Dr. A.P.J. Abdul Kalam Technical University (AKTU), Lucknow',
            'website' => 'https://jssaten.ac.in',
            'state' => 'Uttar Pradesh',
            'city' => 'Noida',
            'address' => 'C-20/1, Sector-62, Noida, Gautam Buddh Nagar, Uttar Pradesh - 201301',
            'year' => '1998',
            'campus' => '28 Acres Lush Green Campus in Sector-62 IT Hub',
            'approvals' => 'AICTE, NAAC A, NBA Accredited B.Tech Programs, AKTU Affiliated',
            'naac_grade' => 'A',
            'ugc_approved' => true,
            'nirf_rank' => null,
            'nirf_year' => null,
            'entrance_exams' => 'JEE Main, CUET-PG, GATE',
            'rating' => 4.5,
            'reviews_count' => 1380,
            'highest' => '₹50.00 LPA',
            'average' => '₹6.00 LPA',
            'is_featured' => true,
            'overview' => 'JSS Academy of Technical Education (JSSATEN), Noida, established in 1998 by JSS Mahavidyapeetha, Mysuru, is one of the most sought-after AKTU engineering colleges in Delhi-NCR. Situated on a sprawling 28-acre campus in the IT hub of Sector-62, Noida, JSSATEN is NAAC Grade A accredited with NBA accreditation across core engineering departments, delivering strong academic rigour and top-tier tech placements.',
            'scholarship_info' => 'UP Government Post-Matric scholarship schemes and institutional fee waivers for economically meritorious students.',
            'courses' => [
                ['slug' => 'btech', 'spec' => 'Computer Science & Engineering', 'fee' => 145000.00, 'duration' => '4 Years', 'seats' => 180, 'exam' => 'JEE Main / UPTAC', 'eligibility' => '10+2 with Physics, Mathematics & Chemistry/CS with min 45% marks'],
                ['slug' => 'btech', 'spec' => 'Artificial Intelligence & Machine Learning', 'fee' => 145000.00, 'duration' => '4 Years', 'seats' => 60, 'exam' => 'JEE Main / UPTAC', 'eligibility' => '10+2 PCM with min 45% marks'],
                ['slug' => 'btech', 'spec' => 'Data Science & Analytics', 'fee' => 145000.00, 'duration' => '4 Years', 'seats' => 60, 'exam' => 'JEE Main / UPTAC', 'eligibility' => '10+2 PCM with min 45% marks'],
                ['slug' => 'btech', 'spec' => 'Information Technology', 'fee' => 145000.00, 'duration' => '4 Years', 'seats' => 120, 'exam' => 'JEE Main / UPTAC', 'eligibility' => '10+2 PCM with min 45% marks'],
                ['slug' => 'btech', 'spec' => 'Electronics & Communication Engineering', 'fee' => 140000.00, 'duration' => '4 Years', 'seats' => 180, 'exam' => 'JEE Main / UPTAC', 'eligibility' => '10+2 PCM with min 45% marks'],
                ['slug' => 'btech', 'spec' => 'Electrical Engineering', 'fee' => 140000.00, 'duration' => '4 Years', 'seats' => 120, 'exam' => 'JEE Main / UPTAC', 'eligibility' => '10+2 PCM with min 45% marks'],
                ['slug' => 'btech', 'spec' => 'Mechanical Engineering', 'fee' => 140000.00, 'duration' => '4 Years', 'seats' => 120, 'exam' => 'JEE Main / UPTAC', 'eligibility' => '10+2 PCM with min 45% marks'],
                ['slug' => 'mtech', 'spec' => 'Computer Science & Engineering', 'fee' => 125000.00, 'duration' => '2 Years', 'seats' => 18, 'exam' => 'GATE / CUET-PG', 'eligibility' => 'B.Tech / B.E. with min 60% marks'],
                ['slug' => 'mba', 'spec' => 'Marketing & Finance', 'fee' => 135000.00, 'duration' => '2 Years', 'seats' => 60, 'exam' => 'CUET-PG', 'eligibility' => 'Graduation with min 50% marks'],
                ['slug' => 'mca', 'spec' => 'Computer Applications', 'fee' => 135000.00, 'duration' => '2 Years', 'seats' => 60, 'exam' => 'CUET-PG', 'eligibility' => 'BCA or Graduation with Maths at 10+2/UG with min 50% marks'],
            ],
            'highlights' => [
                ['title' => 'Prime Sector-62 Noida Location', 'value' => '28-acre green campus surrounded by major IT & MNC parks', 'icon' => 'bi-geo-alt-fill'],
                ['title' => 'NAAC A & NBA Accredited', 'value' => 'Core B.Tech programs accredited by NBA with 26+ years legacy', 'icon' => 'bi-patch-check-fill'],
                ['title' => 'Strong Coding & Placement Culture', 'value' => 'Packages up to ₹50 LPA with Amazon, Adobe, Samsung & TCS', 'icon' => 'bi-briefcase-fill'],
            ],
            'accreditations' => [
                ['authority' => 'NAAC', 'accreditation' => 'Institutional Accreditation', 'grade' => 'A', 'year' => '2023', 'description' => 'Accredited with NAAC Grade A for academic quality and campus infrastructure.'],
                ['authority' => 'NBA', 'accreditation' => 'Program Accreditation', 'grade' => 'Accredited', 'year' => '2024', 'description' => 'Core undergraduate B.Tech departments accredited by NBA.'],
            ],
            'facilities' => [
                ['name' => 'Science & Technology Entrepreneurs Park (STEP)', 'icon' => 'bi-lightbulb'],
                ['name' => 'Central Library & IEEE Digital Access', 'icon' => 'bi-book'],
                ['name' => 'On-Campus Boys & Girls Hostels', 'icon' => 'bi-house-door'],
                ['name' => 'Auditorium & Seminar Complex', 'icon' => 'bi-building'],
                ['name' => 'Sports Fields & Gymnasium', 'icon' => 'bi-trophy'],
            ],
            'placement_stats' => [
                ['label' => 'Highest Package', 'value' => '₹50.00 LPA', 'year' => '2024'],
                ['label' => 'Average Package', 'value' => '₹6.00 LPA', 'year' => '2024'],
                ['label' => 'Campus Area', 'value' => '28 Acres', 'year' => '2024'],
            ],
            'recruiters' => ['Amazon', 'Adobe', 'Samsung', 'IBM', 'TCS', 'Infosys', 'Accenture', 'Wipro', 'Cognizant', 'Capgemini'],
            'scholarships' => [
                ['name' => 'UP Government Post-Matric Scholarship', 'eligibility' => 'UP domicile students fulfilling Samaj Kalyan norms', 'amount' => 'As per UP Govt norms'],
                ['name' => 'JSS Mahavidyapeetha Merit Aid', 'eligibility' => 'High JEE Main rankers and economically deserving students', 'amount' => 'Partial Tuition Concession'],
            ],
            'admission_sections' => [
                ['section_key' => 'process', 'title' => 'JSSATEN Admission Process', 'content' => 'Admissions to B.Tech, MBA, and MCA programs are primarily conducted through UPTAC counselling based on JEE Main and CUET-PG ranks.', 'items' => ['Appear in JEE Main / CUET-PG / GATE', 'Select JSSATEN Noida in UPTAC counselling choices', 'Report to C-20/1 Sector-62 campus after seat allotment', 'Verify documents and deposit annual fees']],
            ],
            'faqs' => [
                ['q' => 'Where is JSSATE Noida located?', 'a' => 'JSS Academy of Technical Education is located at C-20/1, Sector-62, Noida, Uttar Pradesh - 201301.'],
                ['q' => 'What is the annual B.Tech fee at JSSATE Noida?', 'a' => 'The annual tuition and academic fee for B.Tech at JSSATEN is approximately ₹1.40 Lakh to ₹1.45 Lakh per year.'],
            ],
        ];
    }

    /* ══════════════════════════════════════════════════════════════════════════
     * 6. IIMT College of Pharmacy, Greater Noida
     * ══════════════════════════════════════════════════════════════════════════ */
    private function iimtPharmacyGreaterNoida(): array
    {
        return [
            'name' => 'IIMT College of Pharmacy',
            'short_name' => 'IIMT Pharmacy Greater Noida',
            'slug' => 'iimt-college-of-pharmacy-greater-noida',
            'college_mode' => 'regular',
            'type' => 'Private',
            'institution_category' => 'College',
            'university' => 'Dr. A.P.J. Abdul Kalam Technical University (AKTU) & BTEUP Lucknow',
            'website' => 'https://www.iimtindia.net',
            'state' => 'Uttar Pradesh',
            'city' => 'Greater Noida',
            'address' => 'Plot No. 19 & 20, Knowledge Park-III, Greater Noida, Uttar Pradesh - 201310',
            'year' => '2006',
            'campus' => 'Dedicated Pharmaceutical Campus in Knowledge Park-III',
            'approvals' => 'PCI (Pharmacy Council of India), AICTE, AKTU & BTEUP Affiliated',
            'naac_grade' => 'B+',
            'ugc_approved' => true,
            'nirf_rank' => null,
            'nirf_year' => null,
            'entrance_exams' => 'CUET-UG, GPAT, JEECUP, 10+2 PCB/PCM Merit',
            'rating' => 4.2,
            'reviews_count' => 310,
            'highest' => '₹6.50 LPA',
            'average' => '₹3.40 LPA',
            'is_featured' => false,
            'overview' => 'IIMT College of Pharmacy, established in 2006 at Knowledge Park-III, Greater Noida, is a dedicated pharmaceutical sciences college approved by the Pharmacy Council of India (PCI) and AICTE. Affiliated with AKTU Lucknow for B.Pharm and M.Pharm and BTEUP for D.Pharm, the college features modern pharmacology, pharmaceutics, medicinal chemistry, and machine rooms preparing graduates for top pharma and clinical research careers.',
            'scholarship_info' => 'Merit scholarships for GPAT qualifiers and 10+2 high scorers, plus UP Government Post-Matric scholarship support.',
            'courses' => [
                ['slug' => 'bpharma', 'spec' => 'Pharmaceutical Sciences', 'fee' => 145000.00, 'duration' => '4 Years', 'seats' => 100, 'exam' => 'CUET-UG / 10+2 Merit', 'eligibility' => '10+2 with Physics, Chemistry & Biology/Mathematics with min 50% marks'],
                ['slug' => 'dpharma', 'spec' => 'Pharmacy Practice & Dispensing', 'fee' => 78000.00, 'duration' => '2 Years', 'seats' => 60, 'exam' => 'JEECUP / 10+2 Merit', 'eligibility' => '10+2 Science (PCB/PCM) from a recognized board'],
                ['slug' => 'mpharma', 'spec' => 'Pharmaceutics', 'fee' => 99990.00, 'duration' => '2 Years', 'seats' => 15, 'exam' => 'GPAT / CUET-PG', 'eligibility' => 'B.Pharm degree from a PCI-approved institute with min 55% marks'],
            ],
            'highlights' => [
                ['title' => 'PCI Approved Pharmacy Institute', 'value' => 'Offers D.Pharm, B.Pharm, and M.Pharm under PCI & AKTU guidelines', 'icon' => 'bi-capsule-pill'],
                ['title' => 'Modern Formulation & Machine Labs', 'value' => 'Dedicated Pharmaceutics, Pharmacology, and Herbal Drug labs', 'icon' => 'bi-eyedropper'],
                ['title' => 'Pharma Industry Placements', 'value' => 'Recruiters include Cipla, Sun Pharma, Mankind & Aimil Pharmaceuticals', 'icon' => 'bi-briefcase-fill'],
            ],
            'accreditations' => [
                ['authority' => 'PCI', 'accreditation' => 'Pharmacy Council of India Approval', 'grade' => 'Approved', 'year' => '2024', 'description' => 'Approved by Pharmacy Council of India (PCI), New Delhi for D.Pharm, B.Pharm & M.Pharm.'],
                ['authority' => 'AKTU & BTEUP', 'accreditation' => 'University & Board Affiliation', 'grade' => 'Affiliated', 'year' => '2024', 'description' => 'Affiliated to AKTU Lucknow for degree courses and BTEUP for D.Pharm.'],
            ],
            'facilities' => [
                ['name' => 'Pharmaceutics & Machine Room Lab', 'icon' => 'bi-capsule'],
                ['name' => 'Central Medicinal Plant Garden', 'icon' => 'bi-tree'],
                ['name' => 'Pharmacy Reference Library & E-Journals', 'icon' => 'bi-book'],
                ['name' => 'Separate Boys & Girls Hostels', 'icon' => 'bi-house-door'],
            ],
            'placement_stats' => [
                ['label' => 'Highest Package', 'value' => '₹6.50 LPA', 'year' => '2024'],
                ['label' => 'Average Package', 'value' => '₹3.40 LPA', 'year' => '2024'],
                ['label' => 'Established', 'value' => '2006', 'year' => '2024'],
            ],
            'recruiters' => ['Cipla', 'Sun Pharma', 'Mankind Pharma', 'Aimil Pharmaceuticals', 'HexaHealth', 'Apollo Pharmacy'],
            'scholarships' => [
                ['name' => 'UP Government Post-Matric Scholarship', 'eligibility' => 'UP domicile students fulfilling state income limits', 'amount' => 'As per UP Govt norms'],
                ['name' => 'IIMT Merit & GPAT Scholarship', 'eligibility' => 'High 10+2 PCB/PCM marks or valid GPAT score', 'amount' => 'Up to 25% Tuition Concession'],
            ],
            'admission_sections' => [
                ['section_key' => 'process', 'title' => 'Pharmacy Admission Process', 'content' => 'Admissions follow UPTAC / JEECUP counselling and direct institutional merit criteria as per PCI norms.', 'items' => ['Apply online at iimtindia.net or through UPTAC/JEECUP', 'Submit 10+2 PCB/PCM or B.Pharm marksheets', 'Complete document verification at Knowledge Park-III', 'Pay annual fee to confirm admission']],
            ],
            'faqs' => [
                ['q' => 'What is the B.Pharm annual fee at IIMT College of Pharmacy?', 'a' => 'The annual fee is approximately ₹1,45,000 for B.Pharm, ₹78,000 for D.Pharm, and ₹99,990 for M.Pharm.'],
                ['q' => 'Is IIMT College of Pharmacy approved by PCI?', 'a' => 'Yes, it is approved by the Pharmacy Council of India (PCI) and affiliated to AKTU Lucknow and BTEUP.'],
            ],
        ];
    }

    /* ══════════════════════════════════════════════════════════════════════════
     * 7. Accurate College of Pharmacy, Greater Noida
     * ══════════════════════════════════════════════════════════════════════════ */
    private function accuratePharmacyGreaterNoida(): array
    {
        return [
            'name' => 'Accurate College of Pharmacy',
            'short_name' => 'Accurate Pharmacy Greater Noida',
            'slug' => 'accurate-college-of-pharmacy-greater-noida',
            'college_mode' => 'regular',
            'type' => 'Private',
            'institution_category' => 'College',
            'university' => 'Dr. A.P.J. Abdul Kalam Technical University (AKTU) & BTEUP Lucknow',
            'website' => 'https://pharmacy.accurate.in',
            'state' => 'Uttar Pradesh',
            'city' => 'Greater Noida',
            'address' => '49, Knowledge Park-III, Greater Noida, Uttar Pradesh - 201306',
            'year' => '2019',
            'campus' => '16 Acres Composite Accurate Campus in Knowledge Park-III',
            'approvals' => 'PCI Approved (Code 4121), AKTU (Code 986) & BTEUP (Code 1020) Affiliated',
            'naac_grade' => null,
            'ugc_approved' => true,
            'nirf_rank' => null,
            'nirf_year' => null,
            'entrance_exams' => 'CUET-UG, JEECUP, GPAT, 10+2 Merit',
            'rating' => 4.1,
            'reviews_count' => 195,
            'highest' => '₹6.00 LPA',
            'average' => '₹3.20 LPA',
            'is_featured' => false,
            'overview' => 'Accurate College of Pharmacy, part of the Accurate Group of Institutions (established 2006) at Knowledge Park-III, Greater Noida, was established in 2019 with PCI approval (Code 4121). Affiliated to AKTU Lucknow (Code 986) and BTEUP (Code 1020), the college offers D.Pharm, B.Pharm, and M.Pharm programs supported by analytical chemistry, pharmacology, and formulation laboratories across a 16-acre green campus.',
            'scholarship_info' => 'Merit-based fee waivers for qualifying examination toppers and UP Government Post-Matric scholarships.',
            'courses' => [
                ['slug' => 'bpharma', 'spec' => 'Pharmaceutical Sciences', 'fee' => 140000.00, 'duration' => '4 Years', 'seats' => 100, 'exam' => 'CUET-UG / UPTAC', 'eligibility' => '10+2 with Physics, Chemistry & Biology/Mathematics with min 50% marks'],
                ['slug' => 'dpharma', 'spec' => 'Pharmacy Practice & Dispensing', 'fee' => 85000.00, 'duration' => '2 Years', 'seats' => 60, 'exam' => 'JEECUP / 10+2 Merit', 'eligibility' => '10+2 Science (PCB/PCM) from a recognized board'],
                ['slug' => 'mpharma', 'spec' => 'Pharmaceutics', 'fee' => 110000.00, 'duration' => '2 Years', 'seats' => 15, 'exam' => 'GPAT / CUET-PG', 'eligibility' => 'B.Pharm degree with min 55% aggregate marks'],
            ],
            'highlights' => [
                ['title' => 'PCI Code 4121 Approved', 'value' => 'Fully approved by Pharmacy Council of India, AKTU & BTEUP', 'icon' => 'bi-patch-check-fill'],
                ['title' => '16-Acre Composite Campus', 'value' => 'Modern pharmacy labs, hostel blocks, and sports facilities in Knowledge Park-III', 'icon' => 'bi-building'],
                ['title' => 'Strong Pharma Placement Cell', 'value' => 'Recruiters include Cipla, Dr. Reddy\'s, GSK, Mankind & Apollo Hospitals', 'icon' => 'bi-briefcase-fill'],
            ],
            'accreditations' => [
                ['authority' => 'PCI', 'accreditation' => 'Pharmacy Council of India', 'grade' => 'Approved (Code 4121)', 'year' => '2024', 'description' => 'Approved by Pharmacy Council of India for B.Pharm, M.Pharm, and D.Pharm.'],
                ['authority' => 'AKTU / BTEUP', 'accreditation' => 'State University & Board Affiliation', 'grade' => 'Code 986 / 1020', 'year' => '2024', 'description' => 'Affiliated to AKTU Lucknow and Board of Technical Education UP.'],
            ],
            'facilities' => [
                ['name' => 'Pharmaceutical Analysis & Machine Room Labs', 'icon' => 'bi-capsule'],
                ['name' => 'Central Library & Digital Pharmacy Database', 'icon' => 'bi-book'],
                ['name' => 'Triple, Double & Single Occupancy Hostels', 'icon' => 'bi-house-door'],
                ['name' => 'Cafeteria & Wi-Fi Enabled Academic Block', 'icon' => 'bi-cup-hot'],
            ],
            'placement_stats' => [
                ['label' => 'Highest Package', 'value' => '₹6.00 LPA', 'year' => '2024'],
                ['label' => 'Average Package', 'value' => '₹3.20 LPA', 'year' => '2024'],
                ['label' => 'Campus Size', 'value' => '16 Acres', 'year' => '2024'],
            ],
            'recruiters' => ['Cipla', 'Dr. Reddy\'s Laboratories', 'GlaxoSmithKline (GSK)', 'Mankind Pharma', 'Aristo Pharmaceuticals', 'Apollo Hospitals'],
            'scholarships' => [
                ['name' => 'Accurate Merit Scholarship', 'eligibility' => 'High 10+2 PCB/PCM aggregate percentage', 'amount' => 'Up to ₹25,000 Concession'],
                ['name' => 'UP Government Post-Matric Scholarship', 'eligibility' => 'Eligible UP domicile candidates', 'amount' => 'As per UP Govt norms'],
            ],
            'admission_sections' => [
                ['section_key' => 'process', 'title' => 'Accurate Pharmacy Admission Process', 'content' => 'Candidates can apply directly through pharmacy.accurate.in or via UPTAC / JEECUP counselling.', 'items' => ['Submit online application at pharmacy.accurate.in', 'Verify 10+2 (PCB/PCM) or B.Pharm credentials', 'Attend counselling / personal interaction', 'Deposit fee to confirm seat']],
            ],
            'faqs' => [
                ['q' => 'What is the total fee for B.Pharm at Accurate College of Pharmacy?', 'a' => 'The B.Pharm total 4-year course fee is approximately ₹5,65,000 (~₹1,45,000 in 1st year and ₹1,40,000/year thereafter).'],
                ['q' => 'Is hostel available at Accurate College of Pharmacy?', 'a' => 'Yes, separate hostels for boys and girls are available on campus with fees ranging between ₹65,000 and ₹85,000 per year depending on room sharing.'],
            ],
        ];
    }

    /* ══════════════════════════════════════════════════════════════════════════
     * 8. Ram-Eesh Institute of Vocational and Technical Education, Greater Noida
     * ══════════════════════════════════════════════════════════════════════════ */
    private function ramEeshGreaterNoida(): array
    {
        return [
            'name' => 'Ram-Eesh Institute of Vocational and Technical Education',
            'short_name' => 'Ram-Eesh Greater Noida',
            'slug' => 'ram-eesh-institute-of-vocational-and-technical-education-greater-noida',
            'college_mode' => 'regular',
            'type' => 'Private',
            'institution_category' => 'College',
            'university' => 'Dr. A.P.J. Abdul Kalam Technical University (AKTU) & BTEUP Lucknow',
            'website' => 'https://www.rameeshinstitutions.org',
            'state' => 'Uttar Pradesh',
            'city' => 'Greater Noida',
            'address' => '3, Knowledge Park-I, Kasna Road, Greater Noida, Gautam Buddh Nagar, Uttar Pradesh - 201310',
            'year' => '1999',
            'campus' => '14 Acres Green Campus in Knowledge Park-I',
            'approvals' => 'PCI, AICTE, NBA (B.Pharm), AKTU & BTEUP Affiliated',
            'naac_grade' => null,
            'ugc_approved' => true,
            'nirf_rank' => null,
            'nirf_year' => null,
            'entrance_exams' => 'CUET-UG, JEECUP, GPAT, 10+2 Merit',
            'rating' => 4.2,
            'reviews_count' => 275,
            'highest' => '₹7.00 LPA',
            'average' => '₹3.50 LPA',
            'is_featured' => false,
            'overview' => 'Ram-Eesh Institute of Vocational and Technical Education, established in 1999 in Knowledge Park-I, Greater Noida, is one of the oldest and NBA-accredited pharmacy institutions in Delhi-NCR. Approved by PCI and AICTE, and affiliated with AKTU Lucknow and BTEUP, Ram-Eesh spans 14 green acres and offers D.Pharm, B.Pharm (NBA accredited), and M.Pharm programs with strong research and industry placement linkages.',
            'scholarship_info' => 'UP Government Post-Matric scholarship support and merit awards for GPAT and university rank holders.',
            'courses' => [
                ['slug' => 'bpharma', 'spec' => 'Pharmaceutical Sciences (NBA Accredited)', 'fee' => 98000.00, 'duration' => '4 Years', 'seats' => 100, 'exam' => 'CUET-UG / UPTAC', 'eligibility' => '10+2 with Physics, Chemistry & Maths/Biology with min 50% marks'],
                ['slug' => 'dpharma', 'spec' => 'Pharmacy Practice & Dispensing', 'fee' => 75000.00, 'duration' => '2 Years', 'seats' => 60, 'exam' => 'JEECUP / 10+2 Merit', 'eligibility' => '10+2 Science (PCB/PCM) from a recognized board'],
                ['slug' => 'mpharma', 'spec' => 'Pharmacology & Pharmaceutical Chemistry', 'fee' => 85000.00, 'duration' => '2 Years', 'seats' => 30, 'exam' => 'GPAT / CUET-PG', 'eligibility' => 'B.Pharm degree from a PCI-approved university with min 55% marks'],
            ],
            'highlights' => [
                ['title' => 'NBA Accredited B.Pharm Program', 'value' => '25+ years legacy in pharmacy education since 1999', 'icon' => 'bi-patch-check-fill'],
                ['title' => '14-Acre Green Campus', 'value' => 'Located in Knowledge Park-I with herbal medicinal garden and CPCSEA animal house', 'icon' => 'bi-tree-fill'],
                ['title' => 'PCI, AICTE & AKTU Approved', 'value' => 'Recognized research environment for B.Pharm and M.Pharm scholars', 'icon' => 'bi-award-fill'],
            ],
            'accreditations' => [
                ['authority' => 'NBA', 'accreditation' => 'B.Pharm Program Accreditation', 'grade' => 'Accredited', 'year' => '2024', 'description' => 'Undergraduate Bachelor of Pharmacy program accredited by National Board of Accreditation.'],
                ['authority' => 'PCI & AICTE', 'accreditation' => 'Statutory Approvals', 'grade' => 'Approved', 'year' => '2024', 'description' => 'Approved by Pharmacy Council of India and AICTE.'],
            ],
            'facilities' => [
                ['name' => 'HPLC & Analytical Instrumentation Lab', 'icon' => 'bi-capsule'],
                ['name' => 'Medicinal Plant Garden & Animal House', 'icon' => 'bi-tree'],
                ['name' => 'Central Pharmacy Library & Reading Hall', 'icon' => 'bi-book'],
                ['name' => 'Hostel & Transport Facilities', 'icon' => 'bi-house-door'],
            ],
            'placement_stats' => [
                ['label' => 'Highest Package', 'value' => '₹7.00 LPA', 'year' => '2024'],
                ['label' => 'Average Package', 'value' => '₹3.50 LPA', 'year' => '2024'],
                ['label' => 'Established', 'value' => '1999', 'year' => '2024'],
            ],
            'recruiters' => ['Sun Pharma', 'Cipla', 'Dabur', 'Jubilant Pharmova', 'Ranbaxy/Sun', 'Mankind Pharma', 'Apollo Pharmacy'],
            'scholarships' => [
                ['name' => 'UP Government Post-Matric Scholarship', 'eligibility' => 'UP domicile students fulfilling state income guidelines', 'amount' => 'As per UP Govt norms'],
                ['name' => 'GPAT Stipend Support', 'eligibility' => 'GPAT qualified M.Pharm students as per AICTE/PCI norms', 'amount' => 'Monthly Stipend Eligible'],
            ],
            'admission_sections' => [
                ['section_key' => 'process', 'title' => 'Ram-Eesh Admission Process', 'content' => 'Admissions are conducted via UPTAC / JEECUP counselling and direct institutional merit seats.', 'items' => ['Apply online at rameeshinstitutions.org or UPTAC/JEECUP portal', 'Submit 10+2 PCB/PCM or B.Pharm academic records', 'Complete document verification at Knowledge Park-I campus', 'Confirm enrollment via fee payment']],
            ],
            'faqs' => [
                ['q' => 'Is Ram-Eesh Institute B.Pharm NBA accredited?', 'a' => 'Yes, the B.Pharm program at Ram-Eesh Institute of Vocational and Technical Education is NBA accredited and PCI approved.'],
                ['q' => 'What is the approximate B.Pharm fee at Ram-Eesh Greater Noida?', 'a' => 'The total 4-year B.Pharm program fee is approximately ₹3.80 Lakh to ₹3.92 Lakh (~₹98,000 per year).'],
            ],
        ];
    }

    /* ══════════════════════════════════════════════════════════════════════════
     * 9a. Jaypee Institute of Information Technology (JIIT), Noida — Regular
     * ══════════════════════════════════════════════════════════════════════════ */
    private function jiitNoidaRegular(): array
    {
        return [
            'name' => 'Jaypee Institute of Information Technology (JIIT)',
            'short_name' => 'JIIT Noida',
            'slug' => 'jaypee-institute-of-information-technology-jiit-noida',
            'college_mode' => 'regular',
            'type' => 'Deemed',
            'institution_category' => 'Institute',
            'university' => 'Jaypee Institute of Information Technology (Deemed to be University)',
            'website' => 'https://www.jiit.ac.in',
            'state' => 'Uttar Pradesh',
            'city' => 'Noida',
            'address' => 'A-10, Sector-62, Noida, Gautam Buddh Nagar, Uttar Pradesh - 201309',
            'year' => '2001',
            'campus' => '15.5 Acres Sector-62 & Sector-128 Modern Campuses',
            'approvals' => 'UGC Deemed University, AICTE, NAAC A, NBA Accredited, NIRF Ranked',
            'naac_grade' => 'A',
            'ugc_approved' => true,
            'nirf_rank' => '101-150',
            'nirf_year' => '2024',
            'entrance_exams' => 'JEE Main, 10+2 Merit, GATE, CAT, MAT, CUET-PG',
            'rating' => 4.6,
            'reviews_count' => 1520,
            'highest' => '₹94.00 LPA',
            'average' => '₹10.50 LPA',
            'is_featured' => true,
            'overview' => 'Jaypee Institute of Information Technology (JIIT), Noida, established in 2001 and conferred Deemed-to-be-University status by the UGC in 2004, is one of India\'s premier engineering, IT, and management institutions. Operating across two high-tech campuses in Sector-62 and Sector-128, Noida, JIIT is accredited with NAAC Grade A, holds NBA accreditation for core B.Tech branches, and is ranked in the NIRF 101–150 Engineering band with stellar global tech placements up to ₹94 LPA.',
            'scholarship_info' => 'William Webster Merit-cum-Means Scholarship and tuition fee concessions for meritorious students fulfilling academic and income criteria.',
            'courses' => [
                ['slug' => 'btech', 'spec' => 'Computer Science & Engineering', 'fee' => 380000.00, 'duration' => '4 Years', 'seats' => 480, 'exam' => 'JEE Main / 10+2 Merit', 'eligibility' => '10+2 with Physics, Mathematics & one optional science subject with min 60% marks'],
                ['slug' => 'btech', 'spec' => 'Information Technology', 'fee' => 380000.00, 'duration' => '4 Years', 'seats' => 120, 'exam' => 'JEE Main / 10+2 Merit', 'eligibility' => '10+2 PCM with min 60% marks'],
                ['slug' => 'btech', 'spec' => 'Electronics & Communication Engineering', 'fee' => 380000.00, 'duration' => '4 Years', 'seats' => 240, 'exam' => 'JEE Main / 10+2 Merit', 'eligibility' => '10+2 PCM with min 60% marks'],
                ['slug' => 'btech', 'spec' => 'Biotechnology Engineering', 'fee' => 340000.00, 'duration' => '4 Years', 'seats' => 60, 'exam' => 'JEE Main / 10+2 Merit', 'eligibility' => '10+2 with Physics, Chemistry & Biology/Maths/Biotech with min 60% marks'],
                ['slug' => 'mtech', 'spec' => 'Computer Science & Engineering', 'fee' => 195000.00, 'duration' => '2 Years', 'seats' => 30, 'exam' => 'GATE / JIIT PGET', 'eligibility' => 'B.Tech / M.Sc in relevant branch with min 60% marks'],
                ['slug' => 'mba', 'spec' => 'Marketing & Business Analytics', 'fee' => 540000.00, 'duration' => '2 Years', 'seats' => 120, 'exam' => 'CAT / MAT / CMAT / XAT / GMAT', 'eligibility' => 'Bachelor degree with min 50% aggregate marks'],
                ['slug' => 'mca', 'spec' => 'Computer Applications', 'fee' => 195000.00, 'duration' => '2 Years', 'seats' => 60, 'exam' => 'CUET-PG / JIIT Entrance', 'eligibility' => 'BCA / Graduation with Mathematics with min 50% marks'],
                ['slug' => 'bba', 'spec' => 'Business Administration', 'fee' => 210000.00, 'duration' => '3 Years', 'seats' => 120, 'exam' => 'CUET-UG / 10+2 Merit', 'eligibility' => '10+2 in any stream with min 55% aggregate marks'],
                ['slug' => 'bca', 'spec' => 'Computer Applications', 'fee' => 190000.00, 'duration' => '3 Years', 'seats' => 120, 'exam' => 'CUET-UG / 10+2 Merit', 'eligibility' => '10+2 with Mathematics/Computer Science with min 55% marks'],
                ['slug' => 'phd', 'spec' => 'Engineering & Technology Research', 'fee' => 60000.00, 'duration' => '3 Years', 'seats' => 40, 'exam' => 'GATE / NET / JIIT PhD Entrance', 'eligibility' => 'M.Tech / Master degree with min 60% marks'],
            ],
            'highlights' => [
                ['title' => 'UGC Deemed University & NAAC A', 'value' => 'Consistently ranked in NIRF Engineering 101–150 band', 'icon' => 'bi-award-fill'],
                ['title' => 'Top Product Company Placements', 'value' => 'Highest offer up to ₹94 LPA with ₹10.5 LPA average across tech roles', 'icon' => 'bi-briefcase-fill'],
                ['title' => 'Both Regular & Online Wings', 'value' => 'Offers full-time Noida campus degrees and UGC-entitled JIIT Online (CDOE) programs', 'icon' => 'bi-laptop'],
            ],
            'accreditations' => [
                ['authority' => 'UGC', 'accreditation' => 'Deemed-to-be-University', 'grade' => 'Section 3 UGC Act', 'year' => '2004', 'description' => 'Conferred Deemed-to-be-University status by MHRD / UGC.'],
                ['authority' => 'NAAC', 'accreditation' => 'Institutional Accreditation', 'grade' => 'A', 'year' => '2023', 'description' => 'Accredited with NAAC Grade A.'],
                ['authority' => 'NIRF', 'accreditation' => 'NIRF Engineering Ranking', 'rank' => '101-150 Band', 'year' => '2024', 'description' => 'Ranked in the 101–150 band under Engineering category by NIRF.'],
            ],
            'facilities' => [
                ['name' => 'High-Performance Computing & Robotics Labs', 'icon' => 'bi-cpu'],
                ['name' => 'Learning Resource Centre (Central Digital Library)', 'icon' => 'bi-book'],
                ['name' => 'AC Boys & Girls Hostels (Annapurna Mess)', 'icon' => 'bi-house-door'],
                ['name' => 'Indoor Swimming Pool, Squash & Sports Arena', 'icon' => 'bi-trophy'],
            ],
            'placement_stats' => [
                ['label' => 'Highest Package', 'value' => '₹94.00 LPA', 'year' => '2024'],
                ['label' => 'Average Package', 'value' => '₹10.50 LPA', 'year' => '2024'],
                ['label' => 'NIRF Engineering', 'value' => '101-150 Band', 'year' => '2024'],
            ],
            'recruiters' => ['Microsoft', 'Google', 'Amazon', 'Atlassian', 'Adobe', 'LinkedIn', 'Cisco', 'Morgan Stanley', 'Deloitte', 'TCS'],
            'scholarships' => [
                ['name' => 'William Webster Merit-cum-Means Scholarship', 'eligibility' => 'Meritorious students meeting academic & family income criteria', 'amount' => 'Tuition Fee Waiver'],
                ['name' => 'Merit Scholarship for Top Rankers', 'eligibility' => 'Top semester performers across B.Tech and PG programs', 'amount' => 'Partial Tuition Concession'],
            ],
            'admission_sections' => [
                ['section_key' => 'process', 'title' => 'JIIT Noida Admission Process', 'content' => 'B.Tech admissions are based on JEE Main CRL rank and 10+2 PCM merit via JIIT centralized counselling.', 'items' => ['Apply online at jiit.ac.in for JEE Main or 10+2 merit channel', 'Check shortlisting merit cutoff published on JIIT portal', 'Attend online/offline counselling & seat allocation', 'Verify original certificates at Sector-62 campus']],
            ],
            'faqs' => [
                ['q' => 'How is admission done at JIIT Noida for B.Tech?', 'a' => 'JIIT admits B.Tech students based on JEE Main All India Rank (CRL) as well as a dedicated 10+2 PCM merit pathway.'],
                ['q' => 'Does JIIT Noida also offer Online degrees?', 'a' => 'Yes, JIIT offers UGC-entitled Online BBA, BCA, MBA, and MCA degrees through its Centre for Distance and Online Education (jiitonline.com).'],
            ],
        ];
    }

    /* ══════════════════════════════════════════════════════════════════════════
     * 9b. JIIT Online (Centre for Distance and Online Education), Noida — Online
     * ══════════════════════════════════════════════════════════════════════════ */
    private function jiitNoidaOnline(): array
    {
        return [
            'name' => 'Jaypee Institute of Information Technology (JIIT Online - CDOE)',
            'short_name' => 'JIIT Online (CDOE)',
            'slug' => 'jaypee-institute-of-information-technology-online-noida',
            'parent_college_slug' => 'jaypee-institute-of-information-technology-jiit-noida',
            'college_mode' => 'online',
            'type' => 'Deemed',
            'institution_category' => 'Institute',
            'university' => 'Jaypee Institute of Information Technology (Deemed to be University)',
            'website' => 'https://www.jiitonline.com',
            'state' => 'Uttar Pradesh',
            'city' => 'Noida',
            'address' => 'Centre for Distance and Online Education (CDOE), A-10, Sector-62, Noida, Uttar Pradesh - 201309',
            'year' => '2001',
            'campus' => '100% Online Digital Learning Portal (CDOE)',
            'approvals' => 'UGC-DEB Entitled Online Degrees, NAAC A, AICTE',
            'naac_grade' => 'A',
            'ugc_approved' => true,
            'nirf_rank' => '101-150',
            'nirf_year' => '2024',
            'entrance_exams' => 'Direct Admission / 10+2 & Graduation Merit',
            'rating' => 4.4,
            'reviews_count' => 240,
            'highest' => '₹18.00 LPA',
            'average' => '₹6.50 LPA',
            'is_featured' => true,
            'overview' => 'JIIT Online, operated by the Centre for Distance and Online Education (CDOE) at Jaypee Institute of Information Technology (Deemed-to-be-University), Noida, delivers UGC-entitled online undergraduate and postgraduate degree programs (BBA, BCA, MBA, MCA). Backed by JIIT\'s NAAC Grade A accreditation and NIRF ranking, JIIT Online provides live interactive lectures, self-paced LMS modules, proctored online exams, and career placement support.',
            'scholarship_info' => 'Zero-cost EMI payment plans and merit/corporate group fee concessions available through JIIT CDOE.',
            'courses' => [
                ['slug' => 'bba', 'spec' => 'Business Administration (Online)', 'fee' => 24000.00, 'duration' => '3 Years', 'seats' => 300, 'exam' => 'Direct Merit Admission', 'eligibility' => '10+2 or equivalent from a recognized board with min 50% marks'],
                ['slug' => 'bca', 'spec' => 'Computer Applications (Online)', 'fee' => 26000.00, 'duration' => '3 Years', 'seats' => 300, 'exam' => 'Direct Merit Admission', 'eligibility' => '10+2 or equivalent from a recognized board with min 50% marks'],
                ['slug' => 'mba', 'spec' => 'Marketing, Finance & Analytics (Online)', 'fee' => 42000.00, 'duration' => '2 Years', 'seats' => 300, 'exam' => 'Direct Merit / CAT / MAT / CUET-PG', 'eligibility' => 'Bachelor degree in any discipline from a recognized university'],
                ['slug' => 'mca', 'spec' => 'Computer Applications (Online)', 'fee' => 40000.00, 'duration' => '2 Years', 'seats' => 240, 'exam' => 'Direct Merit Admission', 'eligibility' => 'BCA / Bachelor degree in CS/IT or Graduation with Mathematics'],
            ],
            'highlights' => [
                ['title' => 'UGC-DEB Entitled Online Degrees', 'value' => 'Equated to regular campus degrees under UGC (ODL & Online) Regulations', 'icon' => 'bi-patch-check-fill'],
                ['title' => 'Affordable Fee & No-Cost EMI', 'value' => 'Flexible semester fee plans starting ₹24,000/year with EMI options', 'icon' => 'bi-credit-card-2-front'],
                ['title' => 'NAAC A & NIRF Backed University', 'value' => 'Taught by JIIT Noida regular university faculty via interactive LMS', 'icon' => 'bi-laptop'],
            ],
            'accreditations' => [
                ['authority' => 'UGC-DEB', 'accreditation' => 'Online Degree Entitlement', 'grade' => 'UGC Entitled', 'year' => '2024', 'description' => 'Entitled by UGC Distance Education Bureau to offer Online BBA, BCA, MBA, and MCA programs.'],
                ['authority' => 'NAAC', 'accreditation' => 'Institutional Accreditation', 'grade' => 'A', 'year' => '2023', 'description' => 'Parent Deemed University accredited with NAAC Grade A.'],
            ],
            'facilities' => [
                ['name' => '24x7 Cloud LMS with Recorded & Live Sessions', 'icon' => 'bi-laptop'],
                ['name' => 'Online Proctored Remote Semester Exams', 'icon' => 'bi-display'],
                ['name' => 'Virtual Coding & Business Analytics Sandboxes', 'icon' => 'bi-cpu'],
                ['name' => 'Dedicated Academic Mentors & Placement Cell', 'icon' => 'bi-people'],
            ],
            'placement_stats' => [
                ['label' => 'Highest Package', 'value' => '₹18.00 LPA', 'year' => '2024'],
                ['label' => 'Average Package', 'value' => '₹6.50 LPA', 'year' => '2024'],
                ['label' => 'Learning Mode', 'value' => '100% Online', 'year' => '2024'],
            ],
            'recruiters' => ['TCS', 'Infosys', 'Wipro', 'Cognizant', 'Accenture', 'Deloitte', 'HCL', 'ICICI Bank'],
            'scholarships' => [
                ['name' => 'Zero-Cost EMI & Early Bird Waiver', 'eligibility' => 'Available to all admitted online learners via partner banks', 'amount' => '0% Interest EMI'],
            ],
            'admission_sections' => [
                ['section_key' => 'process', 'title' => 'JIIT Online Admission Process', 'content' => '100% digital admission process with instant online document upload and fee payment via jiitonline.com.', 'items' => ['Register on jiitonline.com and select UG/PG program', 'Upload 10th, 12th, or Graduation marksheets & Aadhaar ID', 'Verify eligibility via CDOE admissions team', 'Pay semester fee online to receive LMS credentials']],
            ],
            'faqs' => [
                ['q' => 'Are JIIT Online degrees valid for government jobs and higher studies?', 'a' => 'Yes, JIIT Online degrees are UGC-entitled and treated at par with conventional degrees under UGC Regulations.'],
                ['q' => 'What programs are offered under JIIT Online?', 'a' => 'JIIT CDOE offers 100% online BBA, BCA, MBA, and MCA programs.'],
            ],
        ];
    }

    /* ══════════════════════════════════════════════════════════════════════════
     * 10. ABES Engineering College, Ghaziabad
     * ══════════════════════════════════════════════════════════════════════════ */
    private function abesEngineeringGhaziabad(): array
    {
        return [
            'name' => 'ABES Engineering College',
            'short_name' => 'ABES Ghaziabad',
            'slug' => 'abes-engineering-college-ghaziabad',
            'college_mode' => 'regular',
            'type' => 'Private',
            'institution_category' => 'College',
            'university' => 'Dr. A.P.J. Abdul Kalam Technical University (AKTU), Lucknow',
            'website' => 'https://www.abes.ac.in',
            'state' => 'Uttar Pradesh',
            'city' => 'Ghaziabad',
            'address' => '19th KM Stone, NH-09 (Delhi-Meerut Expressway), Ghaziabad, Uttar Pradesh - 201009',
            'year' => '2000',
            'campus' => '15+ Acres High-Tech Campus on NH-09',
            'approvals' => 'AICTE, NAAC A, NBA Accredited B.Tech Programs, AKTU Affiliated',
            'naac_grade' => 'A',
            'ugc_approved' => true,
            'nirf_rank' => '201-300',
            'nirf_year' => '2024',
            'entrance_exams' => 'JEE Main, CUET-UG, CUET-PG, GATE',
            'rating' => 4.5,
            'reviews_count' => 1410,
            'highest' => '₹45.00 LPA',
            'average' => '₹5.40 LPA',
            'is_featured' => true,
            'overview' => 'ABES Engineering College, established in 2000 on NH-09 in Ghaziabad, is one of Delhi-NCR\'s leading technical institutions affiliated with AKTU Lucknow. Accredited with NAAC Grade A, NBA accreditation across flagship engineering departments, and featured in the NIRF 201–300 Engineering band, ABES delivers 1,200+ job offers annually with top tech recruiters like Microsoft, Amazon, Adobe, and Goldman Sachs.',
            'scholarship_info' => 'UP Government Post-Matric scholarship support and institutional academic excellence awards for AKTU rank holders.',
            'courses' => [
                ['slug' => 'btech', 'spec' => 'Computer Science & Engineering', 'fee' => 140000.00, 'duration' => '4 Years', 'seats' => 300, 'exam' => 'JEE Main / UPTAC', 'eligibility' => '10+2 with Physics, Mathematics & Chemistry/CS with min 45% marks'],
                ['slug' => 'btech', 'spec' => 'Artificial Intelligence & Machine Learning', 'fee' => 140000.00, 'duration' => '4 Years', 'seats' => 120, 'exam' => 'JEE Main / UPTAC', 'eligibility' => '10+2 PCM with min 45% marks'],
                ['slug' => 'btech', 'spec' => 'Data Science & Analytics', 'fee' => 140000.00, 'duration' => '4 Years', 'seats' => 120, 'exam' => 'JEE Main / UPTAC', 'eligibility' => '10+2 PCM with min 45% marks'],
                ['slug' => 'btech', 'spec' => 'Information Technology', 'fee' => 140000.00, 'duration' => '4 Years', 'seats' => 180, 'exam' => 'JEE Main / UPTAC', 'eligibility' => '10+2 PCM with min 45% marks'],
                ['slug' => 'btech', 'spec' => 'Electronics & Communication Engineering', 'fee' => 135000.00, 'duration' => '4 Years', 'seats' => 180, 'exam' => 'JEE Main / UPTAC', 'eligibility' => '10+2 PCM with min 45% marks'],
                ['slug' => 'btech', 'spec' => 'Mechanical Engineering', 'fee' => 135000.00, 'duration' => '4 Years', 'seats' => 60, 'exam' => 'JEE Main / UPTAC', 'eligibility' => '10+2 PCM with min 45% marks'],
                ['slug' => 'mtech', 'spec' => 'Computer Science & Engineering', 'fee' => 115000.00, 'duration' => '2 Years', 'seats' => 18, 'exam' => 'GATE / CUET-PG', 'eligibility' => 'B.Tech / B.E. with min 60% marks'],
                ['slug' => 'mca', 'spec' => 'Computer Applications', 'fee' => 130000.00, 'duration' => '2 Years', 'seats' => 180, 'exam' => 'CUET-PG', 'eligibility' => 'BCA / Graduation with Mathematics at 10+2 or UG with min 50% marks'],
                ['slug' => 'bca', 'spec' => 'Computer Applications', 'fee' => 110000.00, 'duration' => '3 Years', 'seats' => 120, 'exam' => '10+2 Merit / CUET-UG', 'eligibility' => '10+2 with Mathematics / Computer Science with min 45% marks'],
            ],
            'highlights' => [
                ['title' => 'NAAC A, NBA & NIRF Ranked', 'value' => 'Featured in NIRF 201–300 Engineering band with NBA accredited branches', 'icon' => 'bi-award-fill'],
                ['title' => '1,200+ Annual Offers', 'value' => 'Highest packages scaling ₹45–60 LPA across product and MNC drives', 'icon' => 'bi-briefcase-fill'],
                ['title' => 'Strategic NH-09 Connectivity', 'value' => 'Located on Delhi-Meerut Expressway near Crossing Republik, Ghaziabad', 'icon' => 'bi-geo-alt-fill'],
            ],
            'accreditations' => [
                ['authority' => 'NAAC', 'accreditation' => 'Institutional Accreditation', 'grade' => 'A', 'year' => '2023', 'description' => 'Accredited with NAAC Grade A.'],
                ['authority' => 'NIRF', 'accreditation' => 'NIRF Engineering Ranking', 'rank' => '201-300 Band', 'year' => '2024', 'description' => 'Ranked in the 201–300 Engineering band by NIRF.'],
                ['authority' => 'NBA', 'accreditation' => 'Program Accreditation', 'grade' => 'Accredited', 'year' => '2024', 'description' => 'B.Tech CSE, IT, ECE, EN & ME accredited by NBA.'],
            ],
            'facilities' => [
                ['name' => 'Centre for Innovation & Entrepreneurship', 'icon' => 'bi-cpu'],
                ['name' => 'Central Digital Library & IEEE Portal', 'icon' => 'bi-book'],
                ['name' => 'AC & Non-AC Boys and Girls Hostels', 'icon' => 'bi-house-door'],
                ['name' => 'Swimming Pool, Stadium & Gym', 'icon' => 'bi-trophy'],
            ],
            'placement_stats' => [
                ['label' => 'Highest Package', 'value' => '₹45.00 LPA', 'year' => '2024'],
                ['label' => 'Average Package', 'value' => '₹5.40 LPA', 'year' => '2024'],
                ['label' => 'Annual Offers', 'value' => '1,200+', 'year' => '2024'],
            ],
            'recruiters' => ['Microsoft', 'Amazon', 'Adobe', 'Atlassian', 'Goldman Sachs', 'Google', 'TCS', 'Infosys', 'Cognizant', 'Accenture'],
            'scholarships' => [
                ['name' => 'UP Government Post-Matric Scholarship', 'eligibility' => 'UP domicile students fulfilling Samaj Kalyan criteria', 'amount' => 'As per UP Govt norms'],
                ['name' => 'ABES Academic Merit Grant', 'eligibility' => 'University merit rankers & top JEE Main qualifiers', 'amount' => 'Cash Award & Fee Waiver'],
            ],
            'admission_sections' => [
                ['section_key' => 'process', 'title' => 'ABES Engineering College Admission', 'content' => 'Admissions follow UPTAC counselling via JEE Main / CUET ranks alongside direct merit admissions for vacant seats.', 'items' => ['Qualify JEE Main or CUET-PG', 'Participate in UPTAC counselling choosing ABES Ghaziabad', 'Report to 19th KM Stone NH-09 campus with allotment letter', 'Verify documents and deposit fees']],
            ],
            'faqs' => [
                ['q' => 'What is the annual B.Tech fee at ABES Engineering College Ghaziabad?', 'a' => 'The first-year academic fee is approximately ₹1,30,000 to ₹1,45,000 per year excluding hostel charges.'],
                ['q' => 'Is ABES Engineering College accredited by NAAC and NBA?', 'a' => 'Yes, ABES Engineering College holds NAAC Grade A, NBA accreditation for core engineering branches, and a NIRF 201–300 ranking.'],
            ],
        ];
    }

    /* ══════════════════════════════════════════════════════════════════════════
     * 11. Institute of Management Studies (IMS Ghaziabad)
     * ══════════════════════════════════════════════════════════════════════════ */
    private function imsGhaziabad(): array
    {
        return [
            'name' => 'Institute of Management Studies (IMS Ghaziabad)',
            'short_name' => 'IMS Ghaziabad',
            'slug' => 'ims-ghaziabad',
            'college_mode' => 'regular',
            'type' => 'Autonomous',
            'institution_category' => 'Institute',
            'university' => 'AICTE Approved Autonomous B-School (AIU MBA Equivalent)',
            'website' => 'https://www.ims-ghaziabad.ac.in',
            'state' => 'Uttar Pradesh',
            'city' => 'Ghaziabad',
            'address' => 'G.T. Road, Lal Quan, Ghaziabad, Uttar Pradesh - 201009',
            'year' => '1990',
            'campus' => '4.7 Acres Dedicated Management Campus on GT Road',
            'approvals' => 'AICTE, NBA Accredited (PGDM), AIU MBA Equivalent, NAAC A, ASIC (UK), AACSB Member',
            'naac_grade' => 'A',
            'ugc_approved' => true,
            'nirf_rank' => null,
            'nirf_year' => null,
            'entrance_exams' => 'CAT, XAT, CMAT, MAT, ATMA, GMAT',
            'rating' => 4.5,
            'reviews_count' => 780,
            'highest' => '₹35.00 LPA',
            'average' => '₹9.30 LPA',
            'is_featured' => true,
            'overview' => 'Institute of Management Studies (IMS Ghaziabad), established in 1990 at Lal Quan, G.T. Road, Ghaziabad, is one of North India\'s oldest and most respected autonomous business schools. Its flagship 2-year PGDM program is AICTE approved, NBA accredited, recognized as equivalent to an MBA by the Association of Indian Universities (AIU), and internationally accredited by ASIC (UK). With a 98%+ placement track record and ₹9.30 LPA average package, IMS Ghaziabad trains future corporate leaders.',
            'scholarship_info' => 'Merit scholarships up to ₹1.50 Lakh based on CAT, XAT, CMAT, and MAT percentiles alongside alumni and sibling concessions.',
            'courses' => [
                ['slug' => 'pgdm', 'spec' => 'Marketing, Finance, HR & Business Analytics', 'fee' => 475000.00, 'duration' => '2 Years', 'seats' => 360, 'exam' => 'CAT / XAT / CMAT / MAT', 'eligibility' => 'Bachelor degree in any stream with min 50% marks and valid management test score'],
                ['slug' => 'phd', 'spec' => 'Fellow Programme in Management (FPM)', 'fee' => 110000.00, 'duration' => '3 Years', 'seats' => 20, 'exam' => 'CAT / NET / IMS Research Test', 'eligibility' => 'Master degree or equivalent with min 55% aggregate marks'],
            ],
            'highlights' => [
                ['title' => '35+ Years of Management Legacy', 'value' => 'Established in 1990 with NBA, AIU MBA equivalence & ASIC (UK) accreditation', 'icon' => 'bi-award-fill'],
                ['title' => '₹9.30 LPA Average Package', 'value' => '98%+ placement record with highest package reaching ₹35–41 LPA', 'icon' => 'bi-briefcase-fill'],
                ['title' => 'Global AACSB Alliance Member', 'value' => 'Dual specializations including Applied AI & Business Analytics', 'icon' => 'bi-globe'],
            ],
            'accreditations' => [
                ['authority' => 'NBA & AIU', 'accreditation' => 'PGDM Accreditation & MBA Equivalence', 'grade' => 'Accredited / MBA Equivalent', 'year' => '2024', 'description' => 'PGDM accredited by NBA and recognized equivalent to MBA by AIU.'],
                ['authority' => 'ASIC (UK) & AACSB', 'accreditation' => 'International Recognition', 'grade' => 'Premier Institution', 'year' => '2024', 'description' => 'Globally accredited by ASIC (UK) and member of AACSB Business Education Alliance.'],
            ],
            'facilities' => [
                ['name' => 'Bloomberg & Business Analytics Lab', 'icon' => 'bi-graph-up'],
                ['name' => '24x7 Management Library & EBSCO/Emerald Databases', 'icon' => 'bi-book'],
                ['name' => 'AC Hostel Complex (Boys & Girls)', 'icon' => 'bi-house-door'],
                ['name' => 'Corporate Auditorium & Executive Lounge', 'icon' => 'bi-building'],
            ],
            'placement_stats' => [
                ['label' => 'Highest Package', 'value' => '₹35.00 LPA', 'year' => '2024'],
                ['label' => 'Average Package', 'value' => '₹9.30 LPA', 'year' => '2024'],
                ['label' => 'Placement Rate', 'value' => '98%+', 'year' => '2024'],
            ],
            'recruiters' => ['Deloitte', 'KPMG', 'EY', 'ITC', 'Berger Paints', 'Amazon', 'ICICI Bank', 'Dabur', 'Wipro'],
            'scholarships' => [
                ['name' => 'CAT / XAT / CMAT Merit Scholarship', 'eligibility' => '80+ percentile in CAT/XAT or 90+ in CMAT/MAT', 'amount' => '₹50,000 - ₹1,50,000'],
                ['name' => 'Academic Excellence Waiver', 'eligibility' => 'Consistent 80%+ record across 10th, 12th & Graduation', 'amount' => '₹40,000 Tuition Concession'],
            ],
            'admission_sections' => [
                ['section_key' => 'process', 'title' => 'IMS Ghaziabad PGDM Admission', 'content' => 'Selection is based on valid CAT/XAT/CMAT/MAT scores, academic profile, written aptitude, and personal interview.', 'items' => ['Apply online at ims-ghaziabad.ac.in', 'Submit valid CAT/XAT/CMAT/MAT/ATMA scorecard', 'Appear for Group Discussion & Personal Interview (GD-PI)', 'Receive offer letter and confirm admission']],
            ],
            'faqs' => [
                ['q' => 'Is the PGDM at IMS Ghaziabad equivalent to an MBA?', 'a' => 'Yes, the PGDM program at IMS Ghaziabad is recognized as equivalent to an MBA by the Association of Indian Universities (AIU) and is accredited by the NBA.'],
                ['q' => 'What is the total fee and average package for PGDM at IMS Ghaziabad?', 'a' => 'The 2-year PGDM total tuition fee is approximately ₹9.50 Lakh, and the average placement package is around ₹9.30 LPA.'],
            ],
        ];
    }

    /* ══════════════════════════════════════════════════════════════════════════
     * 12. Ajay Kumar Garg Engineering College (AKGEC), Ghaziabad
     * ══════════════════════════════════════════════════════════════════════════ */
    private function akgecGhaziabad(): array
    {
        return [
            'name' => 'Ajay Kumar Garg Engineering College (AKGEC)',
            'short_name' => 'AKGEC Ghaziabad',
            'slug' => 'ajay-kumar-garg-engineering-college-akgec-ghaziabad',
            'college_mode' => 'regular',
            'type' => 'Private',
            'institution_category' => 'College',
            'university' => 'Dr. A.P.J. Abdul Kalam Technical University (AKTU), Lucknow',
            'website' => 'https://www.akgec.ac.in',
            'state' => 'Uttar Pradesh',
            'city' => 'Ghaziabad',
            'address' => '27th Km Stone, Delhi-Meerut Expressway (NH-09), P.O. Adhyatmik Nagar, Ghaziabad, Uttar Pradesh - 201015',
            'year' => '1998',
            'campus' => '40 Acres Lush Green Campus on Delhi-Meerut Expressway',
            'approvals' => 'AICTE, NAAC A++, NBA Accredited (CSE, IT, ECE, EN, ME), AKTU Affiliated',
            'naac_grade' => 'A++',
            'ugc_approved' => true,
            'nirf_rank' => null,
            'nirf_year' => null,
            'entrance_exams' => 'JEE Main, GATE, CUET-PG',
            'rating' => 4.7,
            'reviews_count' => 1820,
            'highest' => '₹30.00 LPA',
            'average' => '₹5.41 LPA',
            'is_featured' => true,
            'overview' => 'Ajay Kumar Garg Engineering College (AKGEC), established in 1998 on a sprawling 40-acre campus along the Delhi-Meerut Expressway in Ghaziabad, is one of the highest-accredited private engineering institutions in Uttar Pradesh with a prestigious NAAC A++ Grade. Affiliated to AKTU Lucknow with NBA accreditation across five core B.Tech branches, AKGEC is renowned for India\'s first KUKA Industrial Robotics Training Centre and excellence centers with Bosch, Siemens, and Mitsubishi.',
            'scholarship_info' => 'UP Government Post-Matric scholarship support and institutional academic toppers awards across all B.Tech branches.',
            'courses' => [
                ['slug' => 'btech', 'spec' => 'Computer Science & Engineering', 'fee' => 142156.00, 'duration' => '4 Years', 'seats' => 240, 'exam' => 'JEE Main / UPTAC', 'eligibility' => '10+2 with Physics, Mathematics & Chemistry/CS with min 45% marks'],
                ['slug' => 'btech', 'spec' => 'Artificial Intelligence & Machine Learning', 'fee' => 142156.00, 'duration' => '4 Years', 'seats' => 120, 'exam' => 'JEE Main / UPTAC', 'eligibility' => '10+2 PCM with min 45% marks'],
                ['slug' => 'btech', 'spec' => 'Data Science & Analytics', 'fee' => 142156.00, 'duration' => '4 Years', 'seats' => 120, 'exam' => 'JEE Main / UPTAC', 'eligibility' => '10+2 PCM with min 45% marks'],
                ['slug' => 'btech', 'spec' => 'Information Technology', 'fee' => 142156.00, 'duration' => '4 Years', 'seats' => 180, 'exam' => 'JEE Main / UPTAC', 'eligibility' => '10+2 PCM with min 45% marks'],
                ['slug' => 'btech', 'spec' => 'Electronics & Communication Engineering', 'fee' => 142156.00, 'duration' => '4 Years', 'seats' => 180, 'exam' => 'JEE Main / UPTAC', 'eligibility' => '10+2 PCM with min 45% marks'],
                ['slug' => 'btech', 'spec' => 'Electrical & Electronics Engineering', 'fee' => 142156.00, 'duration' => '4 Years', 'seats' => 120, 'exam' => 'JEE Main / UPTAC', 'eligibility' => '10+2 PCM with min 45% marks'],
                ['slug' => 'btech', 'spec' => 'Mechanical Engineering', 'fee' => 142156.00, 'duration' => '4 Years', 'seats' => 120, 'exam' => 'JEE Main / UPTAC', 'eligibility' => '10+2 PCM with min 45% marks'],
                ['slug' => 'btech', 'spec' => 'Civil Engineering', 'fee' => 142156.00, 'duration' => '4 Years', 'seats' => 60, 'exam' => 'JEE Main / UPTAC', 'eligibility' => '10+2 PCM with min 45% marks'],
                ['slug' => 'mtech', 'spec' => 'Computer Science & Engineering', 'fee' => 120000.00, 'duration' => '2 Years', 'seats' => 18, 'exam' => 'GATE / CUET-PG', 'eligibility' => 'B.Tech / B.E. with min 60% marks'],
                ['slug' => 'mca', 'spec' => 'Computer Applications', 'fee' => 125000.00, 'duration' => '2 Years', 'seats' => 120, 'exam' => 'CUET-PG', 'eligibility' => 'BCA or Graduation with Maths at 10+2/UG with min 50% marks'],
            ],
            'highlights' => [
                ['title' => 'NAAC Grade A++ Accredited', 'value' => 'Highest NAAC accreditation tier along with 5 NBA accredited B.Tech branches', 'icon' => 'bi-award-fill'],
                ['title' => '40-Acre Campus & KUKA Robotics', 'value' => 'Home to KUKA Robotics, Bosch Rexroth, Siemens & Mitsubishi Centres of Excellence', 'icon' => 'bi-cpu-fill'],
                ['title' => 'Strong Core & IT Placements', 'value' => 'Highest package ₹30 LPA with ₹5.41 LPA average across Microsoft, Amazon & TCS', 'icon' => 'bi-briefcase-fill'],
            ],
            'accreditations' => [
                ['authority' => 'NAAC', 'accreditation' => 'Institutional Accreditation', 'grade' => 'A++', 'year' => '2024', 'description' => 'Accredited with NAAC Grade A++, placing AKGEC among the elite technical colleges of UP.'],
                ['authority' => 'NBA', 'accreditation' => 'Program Accreditation', 'grade' => '5 B.Tech Branches', 'year' => '2024', 'description' => 'CSE, IT, ECE, EEE, and Mechanical Engineering programs accredited by NBA.'],
            ],
            'facilities' => [
                ['name' => 'KUKA Robotics & Bosch Rexroth Automation Labs', 'icon' => 'bi-robot'],
                ['name' => 'Central Library & Digital Research Hub', 'icon' => 'bi-book'],
                ['name' => 'Boys & Girls Campus Hostels (6 Blocks)', 'icon' => 'bi-house-door'],
                ['name' => 'Cricket Stadium, Football Ground & Gym', 'icon' => 'bi-trophy'],
            ],
            'placement_stats' => [
                ['label' => 'Highest Package', 'value' => '₹30.00 LPA', 'year' => '2024'],
                ['label' => 'Average Package', 'value' => '₹5.41 LPA', 'year' => '2024'],
                ['label' => 'Campus Area', 'value' => '40 Acres', 'year' => '2024'],
            ],
            'recruiters' => ['Microsoft', 'Amazon', 'TCS', 'Infosys', 'Wipro', 'Cognizant', 'HCL', 'Accenture', 'Bosch', 'Siemens'],
            'scholarships' => [
                ['name' => 'UP Government Post-Matric Scholarship', 'eligibility' => 'UP domicile students fulfilling Samaj Kalyan norms', 'amount' => 'As per UP Govt norms'],
                ['name' => 'AKGEC Academic Toppers Award', 'eligibility' => 'Branch toppers in AKTU semester examinations', 'amount' => 'Merit Scholarship & Medals'],
            ],
            'admission_sections' => [
                ['section_key' => 'process', 'title' => 'AKGEC Ghaziabad Admission Process', 'content' => 'B.Tech admissions are strictly governed by UPTAC counselling using JEE Main All India Ranks.', 'items' => ['Qualify JEE Main / CUET-PG / GATE', 'Participate in UPTAC counselling and lock AKGEC', 'Report to Adhyatmik Nagar NH-09 campus on seat allotment', 'Complete document verification and fee payment']],
            ],
            'faqs' => [
                ['q' => 'What is the NAAC grade of AKGEC Ghaziabad?', 'a' => 'Ajay Kumar Garg Engineering College (AKGEC) holds the top NAAC A++ Grade along with NBA accreditation for 5 engineering branches.'],
                ['q' => 'What is the first-year B.Tech fee at AKGEC?', 'a' => 'The first-year standard academic fee at AKGEC is approximately ₹1,42,156 (excluding hostel and university exam fees).'],
            ],
        ];
    }

    /* ══════════════════════════════════════════════════════════════════════════
     * 14. Meerut Institute of Technology (MIT), Meerut
     * ══════════════════════════════════════════════════════════════════════════ */
    private function mitMeerut(): array
    {
        return [
            'name' => 'Meerut Institute of Technology (MIT)',
            'short_name' => 'MIT Meerut',
            'slug' => 'meerut-institute-of-technology-mit-meerut',
            'college_mode' => 'regular',
            'type' => 'Private',
            'institution_category' => 'College',
            'university' => 'Dr. A.P.J. Abdul Kalam Technical University (AKTU) & CCS University, Meerut',
            'website' => 'https://mitmeerut.ac.in',
            'state' => 'Uttar Pradesh',
            'city' => 'Meerut',
            'address' => 'National Highway 58, Baral, Partapur, Near Meerut South Metro Station, Meerut, Uttar Pradesh - 250103',
            'year' => '2007',
            'campus' => '20+ Acres Multi-Disciplinary Campus on NH-58 Partapur',
            'approvals' => 'AICTE, PCI, NAAC A, AKTU & CCSU Affiliated',
            'naac_grade' => 'A',
            'ugc_approved' => true,
            'nirf_rank' => null,
            'nirf_year' => null,
            'entrance_exams' => 'JEE Main, CUET-UG, CUET-PG, JEECUP, 10+2 Merit',
            'rating' => 4.3,
            'reviews_count' => 740,
            'highest' => '₹11.00 LPA',
            'average' => '₹3.80 LPA',
            'is_featured' => true,
            'overview' => 'Meerut Institute of Technology (MIT), established in 2007 at Baral, Partapur on NH-58 (near Meerut South RRTS/Metro Station), is a NAAC Grade A accredited college offering Engineering, Pharmacy, Management, Computer Applications, Commerce, and Agriculture degrees. Approved by AICTE and PCI and affiliated with AKTU Lucknow and CCS University Meerut, MIT serves as a vibrant academic hub connecting Meerut and Baghpat/Delhi-NCR.',
            'scholarship_info' => 'UP Government Post-Matric scholarship support and merit-based fee waivers for high 10+2 and JEE Main scorers.',
            'courses' => [
                ['slug' => 'btech', 'spec' => 'Computer Science & Engineering', 'fee' => 98000.00, 'duration' => '4 Years', 'seats' => 180, 'exam' => 'JEE Main / UPTAC', 'eligibility' => '10+2 with Physics, Mathematics & Chemistry/CS with min 45% marks'],
                ['slug' => 'btech', 'spec' => 'Artificial Intelligence & Machine Learning', 'fee' => 98000.00, 'duration' => '4 Years', 'seats' => 60, 'exam' => 'JEE Main / UPTAC', 'eligibility' => '10+2 PCM with min 45% marks'],
                ['slug' => 'btech', 'spec' => 'Data Science & Analytics', 'fee' => 98000.00, 'duration' => '4 Years', 'seats' => 60, 'exam' => 'JEE Main / UPTAC', 'eligibility' => '10+2 PCM with min 45% marks'],
                ['slug' => 'btech', 'spec' => 'Electronics & Communication Engineering', 'fee' => 95000.00, 'duration' => '4 Years', 'seats' => 60, 'exam' => 'JEE Main / UPTAC', 'eligibility' => '10+2 PCM with min 45% marks'],
                ['slug' => 'btech', 'spec' => 'Mechanical Engineering', 'fee' => 95000.00, 'duration' => '4 Years', 'seats' => 60, 'exam' => 'JEE Main / UPTAC', 'eligibility' => '10+2 PCM with min 45% marks'],
                ['slug' => 'bpharma', 'spec' => 'Pharmaceutical Sciences', 'fee' => 95000.00, 'duration' => '4 Years', 'seats' => 100, 'exam' => 'CUET-UG / 10+2 Merit', 'eligibility' => '10+2 PCB/PCM with min 50% marks'],
                ['slug' => 'dpharma', 'spec' => 'Pharmacy Practice & Dispensing', 'fee' => 75000.00, 'duration' => '2 Years', 'seats' => 60, 'exam' => 'JEECUP / 10+2 Merit', 'eligibility' => '10+2 Science (PCB/PCM)'],
                ['slug' => 'mba', 'spec' => 'Marketing & Finance', 'fee' => 88000.00, 'duration' => '2 Years', 'seats' => 60, 'exam' => 'CUET-PG / CAT / MAT', 'eligibility' => 'Graduation with min 50% marks'],
                ['slug' => 'mca', 'spec' => 'Computer Applications', 'fee' => 85000.00, 'duration' => '2 Years', 'seats' => 60, 'exam' => 'CUET-PG', 'eligibility' => 'BCA / Graduation with Maths at 10+2 or UG with min 50% marks'],
                ['slug' => 'bba', 'spec' => 'Business Administration', 'fee' => 58000.00, 'duration' => '3 Years', 'seats' => 120, 'exam' => '10+2 Merit / CUET-UG', 'eligibility' => '10+2 in any stream with min 45% marks'],
                ['slug' => 'bca', 'spec' => 'Computer Applications', 'fee' => 58000.00, 'duration' => '3 Years', 'seats' => 120, 'exam' => '10+2 Merit / CUET-UG', 'eligibility' => '10+2 with Maths/Computer with min 45% marks'],
                ['slug' => 'bcom-hons', 'spec' => 'Commerce & Accounting', 'fee' => 45000.00, 'duration' => '3 Years', 'seats' => 60, 'exam' => '10+2 Merit', 'eligibility' => '10+2 Commerce/Science with min 45% marks'],
                ['slug' => 'bsc-agri', 'spec' => 'Agriculture Science', 'fee' => 55000.00, 'duration' => '4 Years', 'seats' => 120, 'exam' => '10+2 Science/Agri Merit', 'eligibility' => '10+2 with Agriculture / PCB / PCM'],
            ],
            'highlights' => [
                ['title' => 'NAAC Grade A Accredited', 'value' => 'Recognized for quality engineering, pharmacy, and CCSU UG programs', 'icon' => 'bi-patch-check-fill'],
                ['title' => 'RRTS / Metro Connected Campus', 'value' => 'Located on NH-58 Partapur right near Meerut South Metro Station', 'icon' => 'bi-geo-alt-fill'],
                ['title' => '100+ Visiting Recruiters', 'value' => 'Active Training & Placement Cell with highest packages up to ₹11 LPA', 'icon' => 'bi-briefcase-fill'],
            ],
            'accreditations' => [
                ['authority' => 'NAAC', 'accreditation' => 'Institutional Accreditation', 'grade' => 'A', 'year' => '2024', 'description' => 'Accredited with NAAC Grade A.'],
                ['authority' => 'AICTE & PCI', 'accreditation' => 'Statutory Approvals', 'grade' => 'Approved', 'year' => '2024', 'description' => 'Approved by AICTE and Pharmacy Council of India (PCI).'],
            ],
            'facilities' => [
                ['name' => 'Coding, AI & Pharmacy Formulation Labs', 'icon' => 'bi-laptop'],
                ['name' => 'Central Library & Digital E-Journal Portal', 'icon' => 'bi-book'],
                ['name' => 'Separate Boys & Girls Hostels', 'icon' => 'bi-house-door'],
                ['name' => 'Agricultural Research Farm & Sports Ground', 'icon' => 'bi-tree'],
            ],
            'placement_stats' => [
                ['label' => 'Highest Package', 'value' => '₹11.00 LPA', 'year' => '2024'],
                ['label' => 'Average Package', 'value' => '₹3.80 LPA', 'year' => '2024'],
                ['label' => 'Visiting Companies', 'value' => '100+', 'year' => '2024'],
            ],
            'recruiters' => ['TCS', 'Infosys', 'Wipro', 'HCL', 'Cognizant', 'Tech Mahindra', 'Cipla', 'Sun Pharma', 'HDFC Bank'],
            'scholarships' => [
                ['name' => 'UP Government Post-Matric Scholarship', 'eligibility' => 'UP domicile students fulfilling state income guidelines', 'amount' => 'As per UP Govt norms'],
                ['name' => 'MIT Academic Merit Concession', 'eligibility' => '80%+ marks in 10+2 or top JEE Main rankers', 'amount' => 'Up to 30% Tuition Concession'],
            ],
            'admission_sections' => [
                ['section_key' => 'process', 'title' => 'MIT Meerut Admission Process', 'content' => 'Admissions are done through UPTAC counselling for AKTU programs and CCSU merit portal for UG/Agriculture programs.', 'items' => ['Apply online at mitmeerut.ac.in or UPTAC/CCSU portal', 'Submit 10+2 / Graduation marksheets and entrance scores', 'Complete document verification at Baral Partapur campus', 'Deposit registration & tuition fees']],
            ],
            'faqs' => [
                ['q' => 'What is the NAAC grade of MIT Meerut?', 'a' => 'Meerut Institute of Technology (MIT), Partapur, is accredited with NAAC Grade A.'],
                ['q' => 'Is MIT Meerut different from MIET Meerut?', 'a' => 'Yes, MIT (mitmeerut.ac.in) is located at Baral, Partapur on NH-58 near Meerut South Metro Station, whereas MIET is on NH-58 Baghpat Road Bypass.'],
            ],
        ];
    }

    /* ══════════════════════════════════════════════════════════════════════════
     * 17. KITE Group of Institutions, Meerut
     * ══════════════════════════════════════════════════════════════════════════ */
    private function kiteGroupMeerut(): array
    {
        return [
            'name' => 'KITE Group of Institutions',
            'short_name' => 'KITE Meerut',
            'slug' => 'kite-group-of-institutions-meerut',
            'college_mode' => 'regular',
            'type' => 'Private',
            'institution_category' => 'College',
            'university' => 'Dr. A.P.J. Abdul Kalam Technical University (AKTU) & CCS University, Meerut',
            'website' => 'https://kitegroup.edu.in',
            'state' => 'Uttar Pradesh',
            'city' => 'Meerut',
            'address' => 'NH-58, Delhi Road, Near Hapur Railway Crossing, Partapur Bypass, Meerut, Uttar Pradesh - 250002',
            'year' => '2001',
            'campus' => '12+ Acres Campus on Partapur Bypass Road',
            'approvals' => 'AICTE, NCTE, UGC Recognized, AKTU & CCSU Affiliated',
            'naac_grade' => null,
            'ugc_approved' => true,
            'nirf_rank' => null,
            'nirf_year' => null,
            'entrance_exams' => 'JEE Main, CUET-UG, UP B.Ed JEE, JEECUP, 10+2 Merit',
            'rating' => 4.0,
            'reviews_count' => 230,
            'highest' => '₹8.50 LPA',
            'average' => '₹3.20 LPA',
            'is_featured' => false,
            'overview' => 'KITE Group of Institutions (Kishan Institute of Teacher\'s Education & KITE Group of Colleges), established in 2001 in Meerut, offers multi-stream higher education spanning Engineering, Management, Computer Applications, Pharmacy, Law, Polytechnic, and Teacher Education. Affiliated to AKTU Lucknow, CCS University Meerut, and BTEUP, KITE delivers career-focused education with NCTE and AICTE approvals.',
            'scholarship_info' => 'UP State Post-Matric scholarship support and merit fee concessions for qualifying students.',
            'courses' => [
                ['slug' => 'btech', 'spec' => 'Computer Science & Engineering', 'fee' => 72000.00, 'duration' => '4 Years', 'seats' => 60, 'exam' => 'JEE Main / 10+2 Merit', 'eligibility' => '10+2 PCM with min 45% marks'],
                ['slug' => 'btech', 'spec' => 'Electrical Engineering', 'fee' => 68000.00, 'duration' => '4 Years', 'seats' => 60, 'exam' => 'JEE Main / 10+2 Merit', 'eligibility' => '10+2 PCM with min 45% marks'],
                ['slug' => 'mba', 'spec' => 'Marketing & Human Resource Management', 'fee' => 68000.00, 'duration' => '2 Years', 'seats' => 60, 'exam' => 'CUET-PG / Graduation Merit', 'eligibility' => 'Graduation with min 50% marks'],
                ['slug' => 'pgdm', 'spec' => 'General Management', 'fee' => 75000.00, 'duration' => '2 Years', 'seats' => 60, 'exam' => 'MAT / CMAT / Graduation Merit', 'eligibility' => 'Bachelor degree with min 50% marks'],
                ['slug' => 'mca', 'spec' => 'Computer Applications', 'fee' => 65000.00, 'duration' => '2 Years', 'seats' => 60, 'exam' => 'CUET-PG / Merit', 'eligibility' => 'BCA or Graduation with Maths at 10+2/UG'],
                ['slug' => 'bba', 'spec' => 'Business Administration', 'fee' => 40000.00, 'duration' => '3 Years', 'seats' => 60, 'exam' => '10+2 Merit', 'eligibility' => '10+2 in any stream with min 45% marks'],
                ['slug' => 'bca', 'spec' => 'Computer Applications', 'fee' => 42000.00, 'duration' => '3 Years', 'seats' => 60, 'exam' => '10+2 Merit', 'eligibility' => '10+2 with Maths/Computer with min 45% marks'],
                ['slug' => 'bed', 'spec' => 'Teacher Education & Pedagogy', 'fee' => 51250.00, 'duration' => '2 Years', 'seats' => 100, 'exam' => 'UP B.Ed JEE', 'eligibility' => 'Graduation with min 50% marks (NCTE norms)'],
                ['slug' => 'llb', 'spec' => 'Legal Studies (3-Year LL.B)', 'fee' => 38000.00, 'duration' => '3 Years', 'seats' => 60, 'exam' => 'CCSU Merit / Entrance', 'eligibility' => 'Bachelor degree in any discipline with min 45% marks'],
                ['slug' => 'polytechnic', 'spec' => 'Mechanical & Civil Engineering', 'fee' => 35000.00, 'duration' => '3 Years', 'seats' => 120, 'exam' => 'JEECUP / 10th Merit', 'eligibility' => '10th pass with min 35% aggregate marks'],
                ['slug' => 'dpharma', 'spec' => 'Pharmacy Practice', 'fee' => 72000.00, 'duration' => '2 Years', 'seats' => 60, 'exam' => 'JEECUP / 10+2 Merit', 'eligibility' => '10+2 Science (PCB/PCM)'],
            ],
            'highlights' => [
                ['title' => 'Multi-Disciplinary Group Since 2001', 'value' => 'Engineering, Management, Education, Law, Pharmacy & Polytechnic under one roof', 'icon' => 'bi-mortarboard-fill'],
                ['title' => 'AICTE, NCTE & UGC Approved', 'value' => 'Programs affiliated to AKTU, CCS University & BTEUP', 'icon' => 'bi-patch-check-fill'],
                ['title' => 'Dedicated Placement Weeks', 'value' => 'Regular campus job fairs and soft-skills workshops for graduates', 'icon' => 'bi-briefcase-fill'],
            ],
            'accreditations' => [
                ['authority' => 'AICTE & NCTE', 'accreditation' => 'Statutory Approvals', 'grade' => 'Approved', 'year' => '2024', 'description' => 'Technical, Management, and B.Ed programs approved by AICTE and NCTE.'],
            ],
            'facilities' => [
                ['name' => 'Computer & Engineering Workshop Labs', 'icon' => 'bi-laptop'],
                ['name' => 'Central Library & Reading Room', 'icon' => 'bi-book'],
                ['name' => 'Hostel & College Transport Fleet', 'icon' => 'bi-bus-front'],
                ['name' => 'Outdoor Sports Grounds', 'icon' => 'bi-trophy'],
            ],
            'placement_stats' => [
                ['label' => 'Highest Package', 'value' => '₹8.50 LPA', 'year' => '2024'],
                ['label' => 'Average Package', 'value' => '₹3.20 LPA', 'year' => '2024'],
            ],
            'recruiters' => ['TCS', 'Wipro', 'HCL', 'ICICI Bank', 'HDFC Bank', 'Genpact', 'Tech Mahindra'],
            'scholarships' => [
                ['name' => 'UP Government Post-Matric Scholarship', 'eligibility' => 'UP domicile students fulfilling Samaj Kalyan norms', 'amount' => 'As per UP Govt norms'],
            ],
            'admission_sections' => [
                ['section_key' => 'process', 'title' => 'KITE Group Admission Process', 'content' => 'Admissions follow UPTAC / UP B.Ed JEE / JEECUP counselling and CCSU university merit registration.', 'items' => ['Apply on kitegroup.edu.in or respective university counselling portal', 'Submit academic & entrance records for verification', 'Complete admission formalities at Meerut campus']],
            ],
            'faqs' => [
                ['q' => 'Which universities is KITE Group of Institutions Meerut affiliated with?', 'a' => 'KITE Group programs are affiliated with AKTU Lucknow, CCS University Meerut, and BTEUP depending on the course.'],
            ],
        ];
    }

    /* ══════════════════════════════════════════════════════════════════════════
     * 18. Krishna Group of Institutions, Mawana Road, Meerut
     * ══════════════════════════════════════════════════════════════════════════ */
    private function krishnaGroupMeerut(): array
    {
        return [
            'name' => 'Krishna Group of Institutions',
            'short_name' => 'KGI Mawana Road Meerut',
            'slug' => 'krishna-group-of-institutions-meerut',
            'college_mode' => 'regular',
            'type' => 'Private',
            'institution_category' => 'College',
            'university' => 'Chaudhary Charan Singh University (CCSU), AKTU & BTEUP',
            'website' => 'https://kgimeerut.com',
            'state' => 'Uttar Pradesh',
            'city' => 'Meerut',
            'address' => '15th KM Milestone, Bana, Mawana Road (NH-119), Meerut, Uttar Pradesh - 250001',
            'year' => '2009',
            'campus' => '15+ Acres Green Campus on Mawana Road (NH-119)',
            'approvals' => 'AICTE, PCI, NCTE, CCSU, AKTU & BTEUP Affiliated',
            'naac_grade' => null,
            'ugc_approved' => true,
            'nirf_rank' => null,
            'nirf_year' => null,
            'entrance_exams' => 'CUET-UG, CUET-PG, UP B.Ed JEE, JEECUP, 10+2 Merit',
            'rating' => 4.1,
            'reviews_count' => 210,
            'highest' => '₹7.50 LPA',
            'average' => '₹3.00 LPA',
            'is_featured' => false,
            'overview' => 'Krishna Group of Institutions (KGI), situated at the 15th KM Milestone on Mawana Road (NH-119), Meerut, comprises specialized institutes for Management (KIM), Education (KIE), Pharmacy (KIOP), and Sciences. Established in 2009, KGI is approved by AICTE, PCI, and NCTE, and affiliated with CCS University Meerut, AKTU, and BTEUP, providing accessible professional education in Management, IT, Pharmacy, Agriculture, and Teaching.',
            'scholarship_info' => 'UP Government Post-Matric fee reimbursement schemes and merit concessions for deserving students.',
            'courses' => [
                ['slug' => 'mba', 'spec' => 'Marketing & Human Resource Management', 'fee' => 68000.00, 'duration' => '2 Years', 'seats' => 60, 'exam' => 'CUET-PG / Merit', 'eligibility' => 'Bachelor degree with min 50% marks'],
                ['slug' => 'bba', 'spec' => 'Business Administration', 'fee' => 45000.00, 'duration' => '3 Years', 'seats' => 120, 'exam' => '10+2 Merit / CCSU', 'eligibility' => '10+2 in any discipline with min 45% marks'],
                ['slug' => 'bca', 'spec' => 'Computer Applications', 'fee' => 48000.00, 'duration' => '3 Years', 'seats' => 120, 'exam' => '10+2 Merit / CCSU', 'eligibility' => '10+2 with Maths/Computer with min 45% marks'],
                ['slug' => 'dpharma', 'spec' => 'Pharmacy Practice & Dispensing', 'fee' => 75000.00, 'duration' => '2 Years', 'seats' => 60, 'exam' => 'JEECUP / 10+2 Merit', 'eligibility' => '10+2 Science (PCB/PCM)'],
                ['slug' => 'bed', 'spec' => 'Teacher Education & Pedagogy', 'fee' => 51250.00, 'duration' => '2 Years', 'seats' => 100, 'exam' => 'UP B.Ed JEE', 'eligibility' => 'Graduation with min 50% marks'],
                ['slug' => 'deled', 'spec' => 'Elementary Education (BTC)', 'fee' => 41000.00, 'duration' => '2 Years', 'seats' => 50, 'exam' => 'SCERT UP Merit', 'eligibility' => 'Graduation from a recognized university'],
                ['slug' => 'bsc-agri', 'spec' => 'Agriculture Science', 'fee' => 52000.00, 'duration' => '4 Years', 'seats' => 120, 'exam' => '10+2 Merit', 'eligibility' => '10+2 with Agriculture / PCB / PCM'],
                ['slug' => 'bcom', 'spec' => 'Commerce & Accounting', 'fee' => 25000.00, 'duration' => '3 Years', 'seats' => 120, 'exam' => '10+2 Merit', 'eligibility' => '10+2 Commerce or Science'],
                ['slug' => 'ba', 'spec' => 'Arts & Humanities', 'fee' => 20000.00, 'duration' => '3 Years', 'seats' => 120, 'exam' => '10+2 Merit', 'eligibility' => '10+2 from a recognized board'],
            ],
            'highlights' => [
                ['title' => 'Multi-Faculty Mawana Road Campus', 'value' => 'Separate colleges for Management, Pharmacy, Education & Agriculture', 'icon' => 'bi-building'],
                ['title' => 'PCI, NCTE & AICTE Approved', 'value' => 'Programs affiliated to CCSU Meerut, AKTU & BTEUP', 'icon' => 'bi-patch-check-fill'],
                ['title' => 'Corporate & PSU Preparation', 'value' => 'Career training for MNC placements as well as government/banking exams', 'icon' => 'bi-briefcase-fill'],
            ],
            'accreditations' => [
                ['authority' => 'PCI, NCTE & AICTE', 'accreditation' => 'Regulatory Approvals', 'grade' => 'Approved', 'year' => '2024', 'description' => 'Approved by PCI, NCTE, and AICTE across respective constituent colleges.'],
            ],
            'facilities' => [
                ['name' => 'Pharmacy & Computer Science Labs', 'icon' => 'bi-capsule'],
                ['name' => 'Agriculture Research Fields', 'icon' => 'bi-tree'],
                ['name' => 'Central Library & Reading Room', 'icon' => 'bi-book'],
                ['name' => 'College Transport Fleet Across Meerut', 'icon' => 'bi-bus-front'],
            ],
            'placement_stats' => [
                ['label' => 'Highest Package', 'value' => '₹7.50 LPA', 'year' => '2024'],
                ['label' => 'Average Package', 'value' => '₹3.00 LPA', 'year' => '2024'],
            ],
            'recruiters' => ['Tata Motors', 'Voltas', 'Haier', 'Maruti Group', 'ICICI Bank', 'HDFC Bank'],
            'scholarships' => [
                ['name' => 'UP Government Post-Matric Scholarship', 'eligibility' => 'UP domicile students fulfilling Samaj Kalyan norms', 'amount' => 'As per UP Govt norms'],
            ],
            'admission_sections' => [
                ['section_key' => 'process', 'title' => 'KGI Meerut Admission Process', 'content' => 'Admissions are conducted via CCSU registration, UP B.Ed JEE, JEECUP, and direct campus counselling.', 'items' => ['Register via kgimeerut.com or CCSU admission portal', 'Submit qualifying academic documents', 'Confirm seat allotment at Mawana Road campus']],
            ],
            'faqs' => [
                ['q' => 'Where is Krishna Group of Institutions located in Meerut?', 'a' => 'It is located at 15th KM Milestone, Bana, Mawana Road (NH-119), Meerut, Uttar Pradesh.'],
            ],
        ];
    }

    /* ══════════════════════════════════════════════════════════════════════════
     * 19. Bhagwati Institute of Management and Technology (BIMT), Garh Road
     * ══════════════════════════════════════════════════════════════════════════ */
    private function bimtMeerut(): array
    {
        return [
            'name' => 'Bhagwati Institute of Management and Technology (BIMT)',
            'short_name' => 'BIMT Garh Road Meerut',
            'slug' => 'bhagwati-institute-of-management-and-technology-bimt-meerut',
            'college_mode' => 'regular',
            'type' => 'Private',
            'institution_category' => 'College',
            'university' => 'Dr. A.P.J. Abdul Kalam Technical University (AKTU) & CCS University, Meerut',
            'website' => 'https://www.bimtcollege.com',
            'state' => 'Uttar Pradesh',
            'city' => 'Meerut',
            'address' => 'Kamalpur, Garh Road, Meerut, Uttar Pradesh - 250004',
            'year' => '1995',
            'campus' => '10+ Acres Academic Campus on Garh Road',
            'approvals' => 'AICTE, NCTE, AKTU & CCSU Affiliated',
            'naac_grade' => null,
            'ugc_approved' => true,
            'nirf_rank' => null,
            'nirf_year' => null,
            'entrance_exams' => 'CUET-UG, CUET-PG, UP B.Ed JEE, 10+2 Merit',
            'rating' => 4.1,
            'reviews_count' => 260,
            'highest' => '₹8.50 LPA',
            'average' => '₹3.25 LPA',
            'is_featured' => false,
            'overview' => 'Bhagwati Institute of Management and Technology (BIMT), established in 1995 at Kamalpur on Garh Road, Meerut, is a well-known institution for Management, Computer Applications, Commerce, and Teacher Education. Approved by AICTE and NCTE, and affiliated with AKTU Lucknow and CCS University Meerut, BIMT focuses on industry-oriented BBA, BCA, MBA, B.Com, B.Ed, and M.Ed programs with strong corporate placement linkages.',
            'scholarship_info' => 'UP Government Post-Matric fee reimbursement schemes and merit awards for high-performing students.',
            'courses' => [
                ['slug' => 'mba', 'spec' => 'Marketing, Finance & HR', 'fee' => 65000.00, 'duration' => '2 Years', 'seats' => 60, 'exam' => 'CUET-PG / Graduation Merit', 'eligibility' => 'Graduation in any discipline with min 50% marks'],
                ['slug' => 'bba', 'spec' => 'Business Administration', 'fee' => 42000.00, 'duration' => '3 Years', 'seats' => 120, 'exam' => '10+2 Merit / CCSU', 'eligibility' => '10+2 in any stream with min 45% marks'],
                ['slug' => 'bca', 'spec' => 'Computer Applications', 'fee' => 44000.00, 'duration' => '3 Years', 'seats' => 120, 'exam' => '10+2 Merit / CCSU', 'eligibility' => '10+2 with Maths/Computer with min 45% marks'],
                ['slug' => 'bcom', 'spec' => 'Commerce & Accounting', 'fee' => 24000.00, 'duration' => '3 Years', 'seats' => 120, 'exam' => '10+2 Merit', 'eligibility' => '10+2 Commerce or Science'],
                ['slug' => 'bed', 'spec' => 'Teacher Education & Pedagogy', 'fee' => 51250.00, 'duration' => '2 Years', 'seats' => 100, 'exam' => 'UP B.Ed JEE', 'eligibility' => 'Graduation with min 50% marks (NCTE norms)'],
                ['slug' => 'med', 'spec' => 'Master of Education', 'fee' => 55000.00, 'duration' => '2 Years', 'seats' => 50, 'exam' => 'CCSU M.Ed Entrance', 'eligibility' => 'B.Ed degree with min 50% marks'],
            ],
            'highlights' => [
                ['title' => '30+ Years Educational Legacy', 'value' => 'Established in 1995 on Garh Road, Meerut with AICTE & NCTE approvals', 'icon' => 'bi-award-fill'],
                ['title' => 'Dual University Affiliation', 'value' => 'Programs affiliated with AKTU Lucknow and CCS University Meerut', 'icon' => 'bi-patch-check-fill'],
                ['title' => '75–80% Placement Record', 'value' => 'Top corporate recruiters across IT, banking, and FMCG sectors', 'icon' => 'bi-briefcase-fill'],
            ],
            'accreditations' => [
                ['authority' => 'AICTE & NCTE', 'accreditation' => 'Statutory Approvals', 'grade' => 'Approved', 'year' => '2024', 'description' => 'Approved by AICTE for MBA and NCTE for B.Ed & M.Ed programs.'],
            ],
            'facilities' => [
                ['name' => 'Computer & IT Training Labs', 'icon' => 'bi-laptop'],
                ['name' => 'Central Library & Seminar Hall', 'icon' => 'bi-book'],
                ['name' => 'Student Cafeteria & Wi-Fi Campus', 'icon' => 'bi-cup-hot'],
                ['name' => 'Transport Connectivity Across Meerut', 'icon' => 'bi-bus-front'],
            ],
            'placement_stats' => [
                ['label' => 'Highest Package', 'value' => '₹8.50 LPA', 'year' => '2024'],
                ['label' => 'Average Package', 'value' => '₹3.25 LPA', 'year' => '2024'],
                ['label' => 'Placement Rate', 'value' => '78%', 'year' => '2024'],
            ],
            'recruiters' => ['Wipro', 'Infosys', 'TCS', 'HCL', 'Tech Mahindra', 'ICICI Bank', 'HDFC Bank', 'Dabur', 'HUL'],
            'scholarships' => [
                ['name' => 'UP Government Post-Matric Scholarship', 'eligibility' => 'Eligible UP domicile students', 'amount' => 'As per UP Govt norms'],
            ],
            'admission_sections' => [
                ['section_key' => 'process', 'title' => 'BIMT Admission Process', 'content' => 'Admissions follow CCSU merit portal, UPTAC, and UP B.Ed JEE counselling guidelines.', 'items' => ['Register at bimtcollege.com or CCSU/UPTAC portal', 'Submit academic marksheets and entrance scorecards', 'Complete document verification at Garh Road campus']],
            ],
            'faqs' => [
                ['q' => 'Where is BIMT College located in Meerut?', 'a' => 'Bhagwati Institute of Management and Technology (BIMT) is located at Kamalpur, Garh Road, Meerut, Uttar Pradesh - 250004.'],
            ],
        ];
    }

    /* ══════════════════════════════════════════════════════════════════════════
     * 20. Pt. Deen Dayal Upadhyay Management College (DDUMC), Meerut Cantt
     * ══════════════════════════════════════════════════════════════════════════ */
    private function ddumcMeerut(): array
    {
        return [
            'name' => 'Pt. Deen Dayal Upadhyay Management College (DDUMC)',
            'short_name' => 'DDUMC Meerut Cantt',
            'slug' => 'pt-deen-dayal-upadhyay-management-college-ddumc-meerut',
            'college_mode' => 'regular',
            'type' => 'Private',
            'institution_category' => 'College',
            'university' => 'Chaudhary Charan Singh University (CCSU), Meerut',
            'website' => 'https://www.ddumc.in',
            'state' => 'Uttar Pradesh',
            'city' => 'Meerut',
            'address' => '17, Mall Road, Meerut Cantt, Uttar Pradesh - 250001',
            'year' => '2001',
            'campus' => 'Prime Urban Campus at Mall Road, Meerut Cantt',
            'approvals' => 'NCTE Approved, CCS University Meerut Affiliated',
            'naac_grade' => null,
            'ugc_approved' => true,
            'nirf_rank' => null,
            'nirf_year' => null,
            'entrance_exams' => 'CUET-UG, UP B.Ed JEE, 10+2 Merit',
            'rating' => 4.4,
            'reviews_count' => 420,
            'highest' => '₹20.00 LPA',
            'average' => '₹5.50 LPA',
            'is_featured' => true,
            'overview' => 'Pt. Deen Dayal Upadhyay Management College (DDUMC), established in 2001 at 17 Mall Road, Meerut Cantt, is one of Meerut\'s premier colleges for BBA, BCA, B.Ed, and M.Ed programs. Affiliated with Chaudhary Charan Singh University (CCSU), Meerut and approved by NCTE, DDUMC is widely recognized for disciplined academics, prime Cantt connectivity, modern IT labs, and strong placement outcomes reaching ₹20 LPA.',
            'scholarship_info' => 'Merit scholarships for university toppers and UP State Post-Matric scholarship support.',
            'courses' => [
                ['slug' => 'bba', 'spec' => 'Business Administration (Digital Marketing & Management)', 'fee' => 55000.00, 'duration' => '3 Years', 'seats' => 180, 'exam' => '10+2 Merit / CCSU', 'eligibility' => '10+2 in any discipline with min 45% aggregate marks'],
                ['slug' => 'bca', 'spec' => 'Computer Applications (AI, Cyber Security & Cloud)', 'fee' => 58000.00, 'duration' => '3 Years', 'seats' => 180, 'exam' => '10+2 Merit / CCSU', 'eligibility' => '10+2 with Mathematics / Computer Science with min 45% marks'],
                ['slug' => 'bed', 'spec' => 'Teacher Education & Pedagogy', 'fee' => 51250.00, 'duration' => '2 Years', 'seats' => 100, 'exam' => 'UP B.Ed JEE', 'eligibility' => 'Graduation or Post-Graduation with min 50% marks'],
                ['slug' => 'med', 'spec' => 'Master of Education', 'fee' => 55000.00, 'duration' => '2 Years', 'seats' => 50, 'exam' => 'CCSU M.Ed Entrance', 'eligibility' => 'B.Ed degree with min 50% marks'],
            ],
            'highlights' => [
                ['title' => 'Top BBA & BCA College in Meerut Cantt', 'value' => 'Prime Mall Road location with industry-integrated IT & management training', 'icon' => 'bi-award-fill'],
                ['title' => 'Strong Campus Placements', 'value' => 'Average packages ₹5–7 LPA with peak offers reaching ₹20 LPA', 'icon' => 'bi-briefcase-fill'],
                ['title' => 'CCSU & NCTE Recognized', 'value' => 'Established in 2001 with consistent CCSU university merit positions', 'icon' => 'bi-patch-check-fill'],
            ],
            'accreditations' => [
                ['authority' => 'NCTE & CCSU', 'accreditation' => 'University & Statutory Recognition', 'grade' => 'Approved', 'year' => '2024', 'description' => 'Affiliated to CCS University Meerut and approved by NCTE for teacher education.'],
            ],
            'facilities' => [
                ['name' => 'Air-Conditioned Computer & Coding Labs', 'icon' => 'bi-laptop'],
                ['name' => 'Smart Classrooms & Digital Library', 'icon' => 'bi-book'],
                ['name' => 'Auditorium & Personality Development Cell', 'icon' => 'bi-building'],
                ['name' => 'Hostel & Cantt Transport Access', 'icon' => 'bi-house-door'],
            ],
            'placement_stats' => [
                ['label' => 'Highest Package', 'value' => '₹20.00 LPA', 'year' => '2024'],
                ['label' => 'Average Package', 'value' => '₹5.50 LPA', 'year' => '2024'],
            ],
            'recruiters' => ['TCS', 'Wipro', 'Infosys', 'Tech Mahindra', 'Deloitte', 'ICICI Bank', 'HDFC Bank', 'IBM'],
            'scholarships' => [
                ['name' => 'DDUMC Merit Award', 'eligibility' => 'CCSU merit list & 90%+ 10+2 high achievers', 'amount' => 'Merit Fee Waiver'],
                ['name' => 'UP Government Post-Matric Scholarship', 'eligibility' => 'UP domicile students fulfilling state income limits', 'amount' => 'As per UP Govt norms'],
            ],
            'admission_sections' => [
                ['section_key' => 'process', 'title' => 'DDUMC Meerut Cantt Admission', 'content' => 'Admissions to BBA and BCA are based on CCSU merit registration and campus interview, while B.Ed admissions follow UP B.Ed JEE.', 'items' => ['Register at ddumc.in and CCSU Admission Portal', 'Submit 10+2 marksheet and certificates at 17 Mall Road', 'Complete counselling & pay registration fee']],
            ],
            'faqs' => [
                ['q' => 'What courses are famous at DDUMC Meerut Cantt?', 'a' => 'DDUMC is especially renowned in Meerut for its BBA, BCA, B.Ed, and M.Ed programs affiliated to CCS University.'],
                ['q' => 'Where is DDUMC located?', 'a' => 'DDUMC is situated at 17, Mall Road, Meerut Cantt, Uttar Pradesh - 250001.'],
            ],
        ];
    }

    /* ══════════════════════════════════════════════════════════════════════════
     * 21. College of Engineering and Rural Technology (CERT), Meerut
     * ══════════════════════════════════════════════════════════════════════════ */
    private function certMeerut(): array
    {
        return [
            'name' => 'College of Engineering and Rural Technology (CERT)',
            'short_name' => 'CERT Meerut',
            'slug' => 'college-of-engineering-and-rural-technology-cert-meerut',
            'college_mode' => 'regular',
            'type' => 'Private',
            'institution_category' => 'College',
            'university' => 'Dr. A.P.J. Abdul Kalam Technical University (AKTU), BTEUP & CCSU',
            'website' => 'https://cert.ac.in',
            'state' => 'Uttar Pradesh',
            'city' => 'Meerut',
            'address' => 'NH-58, Delhi-Haridwar Bypass Road, Partapur, Meerut, Uttar Pradesh - 250103',
            'year' => '1999',
            'campus' => '15+ Acres Campus on NH-58 Partapur Bypass',
            'approvals' => 'AICTE Approved, AKTU, BTEUP & CCSU Affiliated',
            'naac_grade' => null,
            'ugc_approved' => true,
            'nirf_rank' => null,
            'nirf_year' => null,
            'entrance_exams' => 'JEE Main, CUET-UG, CUET-PG, JEECUP, 10+2 Merit',
            'rating' => 4.0,
            'reviews_count' => 290,
            'highest' => '₹9.00 LPA',
            'average' => '₹3.30 LPA',
            'is_featured' => false,
            'overview' => 'College of Engineering and Rural Technology (CERT), established in 1999 on NH-58 Delhi-Haridwar Bypass Road, Partapur, Meerut, is one of the region\'s early AICTE-approved technical institutions. Affiliated with AKTU Lucknow, BTEUP, and CCS University, CERT offers affordable B.Tech, MBA, BBA, BCA, and Polytechnic programs backed by practical engineering workshops and dedicated placement training.',
            'scholarship_info' => 'Affordable tuition structure plus full UP Government Post-Matric scholarship support.',
            'courses' => [
                ['slug' => 'btech', 'spec' => 'Computer Science & Engineering', 'fee' => 55000.00, 'duration' => '4 Years', 'seats' => 120, 'exam' => 'JEE Main / UPTAC', 'eligibility' => '10+2 PCM with min 45% marks'],
                ['slug' => 'btech', 'spec' => 'Information Technology', 'fee' => 55000.00, 'duration' => '4 Years', 'seats' => 60, 'exam' => 'JEE Main / UPTAC', 'eligibility' => '10+2 PCM with min 45% marks'],
                ['slug' => 'btech', 'spec' => 'Electronics & Communication Engineering', 'fee' => 55000.00, 'duration' => '4 Years', 'seats' => 60, 'exam' => 'JEE Main / UPTAC', 'eligibility' => '10+2 PCM with min 45% marks'],
                ['slug' => 'btech', 'spec' => 'Mechanical Engineering', 'fee' => 55000.00, 'duration' => '4 Years', 'seats' => 60, 'exam' => 'JEE Main / UPTAC', 'eligibility' => '10+2 PCM with min 45% marks'],
                ['slug' => 'btech', 'spec' => 'Civil Engineering', 'fee' => 55000.00, 'duration' => '4 Years', 'seats' => 60, 'exam' => 'JEE Main / UPTAC', 'eligibility' => '10+2 PCM with min 45% marks'],
                ['slug' => 'mba', 'spec' => 'Marketing, Finance & HR', 'fee' => 59700.00, 'duration' => '2 Years', 'seats' => 60, 'exam' => 'CUET-PG / Merit', 'eligibility' => 'Bachelor degree with min 50% marks'],
                ['slug' => 'bba', 'spec' => 'Business Administration', 'fee' => 54100.00, 'duration' => '3 Years', 'seats' => 60, 'exam' => '10+2 Merit', 'eligibility' => '10+2 in any stream with min 45% marks'],
                ['slug' => 'bca', 'spec' => 'Computer Applications', 'fee' => 54100.00, 'duration' => '3 Years', 'seats' => 60, 'exam' => '10+2 Merit', 'eligibility' => '10+2 with Maths/Computer with min 45% marks'],
                ['slug' => 'polytechnic', 'spec' => 'Mechanical & Civil Engineering', 'fee' => 35000.00, 'duration' => '3 Years', 'seats' => 120, 'exam' => 'JEECUP / 10th Merit', 'eligibility' => '10th pass with min 35% marks'],
            ],
            'highlights' => [
                ['title' => 'Established 1999 on NH-58', 'value' => '25+ years of affordable technical education in Partapur, Meerut', 'icon' => 'bi-award-fill'],
                ['title' => 'Student-Friendly Fee Structure', 'value' => 'B.Tech tuition ~₹55,000/yr and MBA ~₹59,700/yr under AKTU guidelines', 'icon' => 'bi-cash-coin'],
                ['title' => 'Active T&P & PDP Training', 'value' => 'Regular campus recruitment by TCS, Infosys, Wipro, Accenture & HCL', 'icon' => 'bi-briefcase-fill'],
            ],
            'accreditations' => [
                ['authority' => 'AICTE', 'accreditation' => 'Statutory Approval', 'grade' => 'Approved', 'year' => '2024', 'description' => 'Approved by AICTE and affiliated with AKTU Lucknow and BTEUP.'],
            ],
            'facilities' => [
                ['name' => 'Computer Labs & Mechanical Workshops', 'icon' => 'bi-tools'],
                ['name' => 'Central Library & Reading Room', 'icon' => 'bi-book'],
                ['name' => 'Boys & Girls Hostel Accommodation', 'icon' => 'bi-house-door'],
                ['name' => 'Sports Fields & College Transport', 'icon' => 'bi-bus-front'],
            ],
            'placement_stats' => [
                ['label' => 'Highest Package', 'value' => '₹9.00 LPA', 'year' => '2024'],
                ['label' => 'Average Package', 'value' => '₹3.30 LPA', 'year' => '2024'],
            ],
            'recruiters' => ['TCS', 'Infosys', 'Wipro', 'Accenture', 'Cognizant', 'HCL', 'Tech Mahindra'],
            'scholarships' => [
                ['name' => 'UP Government Post-Matric Scholarship', 'eligibility' => 'UP domicile students fulfilling Samaj Kalyan norms', 'amount' => 'As per UP Govt norms'],
            ],
            'admission_sections' => [
                ['section_key' => 'process', 'title' => 'CERT Meerut Admission Process', 'content' => 'Admissions follow UPTAC / JEECUP counselling and direct institutional merit routes.', 'items' => ['Apply via cert.ac.in or UPTAC / JEECUP portal', 'Verify 10th / 10+2 / Graduation documents at NH-58 campus', 'Submit admission & registration fee']],
            ],
            'faqs' => [
                ['q' => 'What is the annual tuition fee at CERT Meerut?', 'a' => 'Tuition fee at CERT Meerut is approximately ₹55,000/year for B.Tech, ₹59,700/year for MBA, and ₹54,100/year for BBA/BCA.'],
            ],
        ];
    }

    /* ══════════════════════════════════════════════════════════════════════════
     * 22. Manthan College of Law (Manthan Law College), Meerut
     * ══════════════════════════════════════════════════════════════════════════ */
    private function manthanLawMeerut(): array
    {
        return [
            'name' => 'Manthan College of Law',
            'short_name' => 'Manthan Law College Meerut',
            'slug' => 'manthan-college-of-law-meerut',
            'college_mode' => 'regular',
            'type' => 'Private',
            'institution_category' => 'College',
            'university' => 'Chaudhary Charan Singh University (CCSU), Meerut',
            'website' => null,
            'state' => 'Uttar Pradesh',
            'city' => 'Meerut',
            'address' => 'Village Pohalli, Sardhana Road, Near Railway Track, Meerut, Uttar Pradesh - 250341',
            'year' => '2024',
            'campus' => 'Dedicated Legal Studies Campus on Sardhana Road',
            'approvals' => 'BCI (Bar Council of India) Approved, CCSU Meerut Affiliated',
            'naac_grade' => null,
            'ugc_approved' => true,
            'nirf_rank' => null,
            'nirf_year' => null,
            'entrance_exams' => 'CCSU Merit / 10+2 & Graduation Merit',
            'rating' => 4.0,
            'reviews_count' => 45,
            'highest' => '₹5.50 LPA',
            'average' => '₹3.00 LPA',
            'is_featured' => false,
            'overview' => 'Manthan College of Law (Manthan Law College), located at Village Pohalli on Sardhana Road, Meerut, is a dedicated legal education institute affiliated with Chaudhary Charan Singh University (CCSU), Meerut and approved in accordance with Bar Council of India (BCI) norms. Offering 3-year LL.B. and 5-year integrated B.A. LL.B. programs, the college focuses on courtroom advocacy, moot court practice, and accessible legal education.',
            'scholarship_info' => 'UP Government Post-Matric scholarship support for eligible students under state fee reimbursement schemes.',
            'courses' => [
                ['slug' => 'llb', 'spec' => 'Bachelor of Laws (3-Year LL.B)', 'fee' => 35000.00, 'duration' => '3 Years', 'seats' => 120, 'exam' => 'CCSU Admission Merit', 'eligibility' => 'Bachelor degree in any discipline with min 45% marks (40% for SC/ST)'],
                ['slug' => 'ba-llb', 'spec' => 'Integrated Arts & Law (5-Year B.A. LL.B)', 'fee' => 45000.00, 'duration' => '5 Years', 'seats' => 120, 'exam' => 'CCSU Admission Merit', 'eligibility' => '10+2 in any stream with min 45% marks (40% for SC/ST)'],
            ],
            'highlights' => [
                ['title' => 'BCI Approved & CCSU Affiliated', 'value' => 'Programs compliant with Bar Council of India and CCS University norms', 'icon' => 'bi-patch-check-fill'],
                ['title' => 'Moot Court & Advocacy Focus', 'value' => 'Practical legal drafting, moot court sessions, and court visit training', 'icon' => 'bi-hammer'],
            ],
            'accreditations' => [
                ['authority' => 'BCI & CCSU', 'accreditation' => 'Legal Education Approval', 'grade' => 'Approved', 'year' => '2024', 'description' => 'Approved by Bar Council of India (BCI) and affiliated with CCS University Meerut.'],
            ],
            'facilities' => [
                ['name' => 'Moot Court Hall & Legal Aid Clinic', 'icon' => 'bi-hammer'],
                ['name' => 'Law Library with Bare Acts & Journals', 'icon' => 'bi-book'],
                ['name' => 'Seminar Hall & Student Common Room', 'icon' => 'bi-building'],
            ],
            'placement_stats' => [
                ['label' => 'Highest Package', 'value' => '₹5.50 LPA', 'year' => '2024'],
                ['label' => 'Average Package', 'value' => '₹3.00 LPA', 'year' => '2024'],
            ],
            'recruiters' => ['District & High Court Chambers', 'Corporate Legal Advisories', 'Legal Process Outsourcing Firms'],
            'scholarships' => [
                ['name' => 'UP Government Post-Matric Scholarship', 'eligibility' => 'UP domicile students fulfilling Samaj Kalyan norms', 'amount' => 'As per UP Govt norms'],
            ],
            'admission_sections' => [
                ['section_key' => 'process', 'title' => 'Manthan Law College Admission', 'content' => 'Admissions follow the centralized CCSU Meerut Samarth registration and merit counselling.', 'items' => ['Register on CCSU official admissions portal (ccsuniversityadm.samarth.edu.in)', 'Select Manthan College of Law in college preferences', 'Verify 10+2 / Graduation marksheets at Sardhana Road campus']],
            ],
            'faqs' => [
                ['q' => 'Which courses are offered at Manthan Law College Meerut?', 'a' => 'Manthan College of Law offers 3-year LL.B. and 5-year integrated B.A. LL.B. programs affiliated to CCS University, Meerut.'],
                ['q' => 'Is Manthan Law College approved by BCI?', 'a' => 'Yes, it operates with Bar Council of India (BCI) approval and CCS University affiliation.'],
            ],
        ];
    }

    /* ══════════════════════════════════════════════════════════════════════════
     * 24. Panchwati Institute of Engineering and Technology (Panchwati College)
     * ══════════════════════════════════════════════════════════════════════════ */
    private function panchwatiMeerut(): array
    {
        return [
            'name' => 'Panchwati Institute of Engineering and Technology',
            'short_name' => 'Panchwati College Meerut',
            'slug' => 'panchwati-institute-of-engineering-and-technology-meerut',
            'college_mode' => 'regular',
            'type' => 'Private',
            'institution_category' => 'College',
            'university' => 'Dr. A.P.J. Abdul Kalam Technical University (AKTU) & BTEUP Lucknow',
            'website' => 'https://www.panchwati.edu.in',
            'state' => 'Uttar Pradesh',
            'city' => 'Meerut',
            'address' => 'Ghat Institutional Area, NH-58, Delhi-Haridwar Bypass Road, Meerut, Uttar Pradesh - 250103',
            'year' => '2009',
            'campus' => '12+ Acres Campus on NH-58 Ghat Institutional Area',
            'approvals' => 'AICTE, PCI, AKTU & BTEUP Affiliated',
            'naac_grade' => null,
            'ugc_approved' => true,
            'nirf_rank' => null,
            'nirf_year' => null,
            'entrance_exams' => 'JEE Main, JEECUP, 10+2 Merit',
            'rating' => 4.0,
            'reviews_count' => 185,
            'highest' => '₹7.00 LPA',
            'average' => '₹3.20 LPA',
            'is_featured' => false,
            'overview' => 'Panchwati Institute of Engineering and Technology (Panchwati Group of Institutions), established in 2009 at Ghat Institutional Area on NH-58 Delhi-Haridwar Bypass Road, Meerut, offers Engineering (B.Tech), Polytechnic Diploma, and Pharmacy (D.Pharm) programs. Approved by AICTE and PCI, and affiliated with AKTU Lucknow and BTEUP, the institution provides accessible technical education and campus placement support.',
            'scholarship_info' => 'UP Government Post-Matric scholarship schemes and institutional merit concessions.',
            'courses' => [
                ['slug' => 'btech', 'spec' => 'Computer Science & Engineering', 'fee' => 95000.00, 'duration' => '4 Years', 'seats' => 60, 'exam' => 'JEE Main / UPTAC', 'eligibility' => '10+2 PCM with min 45% marks'],
                ['slug' => 'btech', 'spec' => 'Electronics & Communication Engineering', 'fee' => 90000.00, 'duration' => '4 Years', 'seats' => 60, 'exam' => 'JEE Main / UPTAC', 'eligibility' => '10+2 PCM with min 45% marks'],
                ['slug' => 'btech', 'spec' => 'Mechanical Engineering', 'fee' => 90000.00, 'duration' => '4 Years', 'seats' => 60, 'exam' => 'JEE Main / UPTAC', 'eligibility' => '10+2 PCM with min 45% marks'],
                ['slug' => 'btech', 'spec' => 'Civil Engineering', 'fee' => 90000.00, 'duration' => '4 Years', 'seats' => 60, 'exam' => 'JEE Main / UPTAC', 'eligibility' => '10+2 PCM with min 45% marks'],
                ['slug' => 'polytechnic', 'spec' => 'Mechanical & Civil Engineering', 'fee' => 35000.00, 'duration' => '3 Years', 'seats' => 180, 'exam' => 'JEECUP / 10th Merit', 'eligibility' => '10th pass with min 35% aggregate marks'],
                ['slug' => 'dpharma', 'spec' => 'Pharmacy Practice & Dispensing', 'fee' => 72000.00, 'duration' => '2 Years', 'seats' => 60, 'exam' => 'JEECUP / 10+2 Merit', 'eligibility' => '10+2 Science (PCB/PCM)'],
            ],
            'highlights' => [
                ['title' => 'Engineering, Polytechnic & Pharmacy', 'value' => 'AICTE & PCI approved programs affiliated to AKTU and BTEUP', 'icon' => 'bi-patch-check-fill'],
                ['title' => 'NH-58 Bypass Connectivity', 'value' => 'Located in Ghat Institutional Area near Partapur, Meerut', 'icon' => 'bi-geo-alt-fill'],
            ],
            'accreditations' => [
                ['authority' => 'AICTE & PCI', 'accreditation' => 'Statutory Approvals', 'grade' => 'Approved', 'year' => '2024', 'description' => 'Approved by AICTE and Pharmacy Council of India (PCI) with AKTU & BTEUP affiliations.'],
            ],
            'facilities' => [
                ['name' => 'Engineering Workshops & Computer Labs', 'icon' => 'bi-tools'],
                ['name' => 'Pharmacy Laboratories & Library', 'icon' => 'bi-capsule'],
                ['name' => 'Boys & Girls Hostel & Mess', 'icon' => 'bi-house-door'],
                ['name' => 'Sports Ground & College Buses', 'icon' => 'bi-bus-front'],
            ],
            'placement_stats' => [
                ['label' => 'Highest Package', 'value' => '₹7.00 LPA', 'year' => '2024'],
                ['label' => 'Average Package', 'value' => '₹3.20 LPA', 'year' => '2024'],
            ],
            'recruiters' => ['TCS', 'Wipro', 'HCL', 'Tech Mahindra', 'IBM', 'Godrej', 'Kotak Mahindra Bank', 'IndiaMART'],
            'scholarships' => [
                ['name' => 'UP Government Post-Matric Scholarship', 'eligibility' => 'UP domicile students fulfilling state income guidelines', 'amount' => 'As per UP Govt norms'],
            ],
            'admission_sections' => [
                ['section_key' => 'process', 'title' => 'Panchwati College Admission Process', 'content' => 'Admissions follow UPTAC / JEECUP counselling and direct institutional merit criteria.', 'items' => ['Register via panchwati.edu.in or UPTAC/JEECUP portal', 'Submit 10th / 10+2 marksheets and entrance scorecard', 'Verify documents at NH-58 Ghat campus']],
            ],
            'faqs' => [
                ['q' => 'What courses are offered under Panchwati Group Meerut?', 'a' => 'Panchwati Group offers B.Tech (AKTU), Polytechnic Diploma (BTEUP), and D.Pharm (PCI/BTEUP) programs.'],
            ],
        ];
    }

    /* ══════════════════════════════════════════════════════════════════════════
     * 22. FIT Group of Institutions - Meerut
     * ══════════════════════════════════════════════════════════════════════════ */
    private function fitGroupOfInstitutionsMeerut(): array
    {
        return [
            'name' => 'FIT Group of Institutions - Meerut',
            'short_name' => 'FIT Group Meerut',
            'slug' => 'forte-institute-of-technology-meerut',
            'logo' => null,
            'banner_image' => null,
            'type' => 'Private',
            'institution_category' => 'College',
            'university' => 'Dr. A.P.J. Abdul Kalam Technical University (AKTU) & CCS University',
            'website' => 'https://www.forte.ac.in',
            'state' => 'Uttar Pradesh',
            'city' => 'Meerut',
            'address' => 'Green Park, Kaseru Buxar, Mawana Road, Meerut, Uttar Pradesh - 250001',
            'year' => '1998',
            'campus' => '10+ Acres Green Campus on Mawana Road',
            'approvals' => 'AICTE, NCTE, UGC Recognized',
            'naac_grade' => 'B+',
            'ugc_approved' => true,
            'nirf_rank' => null,
            'nirf_year' => null,
            'entrance_exams' => 'CUET-UG, CUET-PG, UP B.Ed JEE, 10+2 Merit',
            'rating' => 4.2,
            'reviews_count' => 280,
            'highest' => '₹10.00 LPA',
            'average' => '₹3.50 LPA',
            'top_recruiters' => 'Wipro, Infosys, Tech Mahindra, Genpact, ICICI Bank, HDFC Bank, Concentrix, Paytm',
            'is_featured' => true,
            'overview' => 'FIT Group of Institutions - Meerut (formerly Forte Institute of Technology), established in 1998 at Green Park, Mawana Road, Meerut, is a premier institution offering professional education in Management, Information Technology, Commerce, and Teacher Education. Affiliated with Dr. A.P.J. Abdul Kalam Technical University (AKTU) for postgraduate professional programs and Chaudhary Charan Singh University (CCSU) for undergraduate degrees, and approved by AICTE and NCTE, FIT provides state-of-the-art computer labs, comprehensive digital libraries, industry-oriented training modules, and dedicated career placement support.',
            'scholarship_info' => 'Government scholarships under UP State Post-Matric schemes along with merit concessions for qualifying examination toppers and special tuition fee concessions for girl students.',

            'courses' => [
                [
                    'slug' => 'bca',
                    'spec' => 'Computer Applications & Web Development',
                    'fee' => 42000.00,
                    'type' => 'per_year',
                    'duration' => '3 Years',
                    'seats' => 120,
                    'exam' => '10+2 Merit / CUET-UG',
                    'eligibility' => '10+2 in any stream with Mathematics as a compulsory subject with min 45% marks',
                    'sem_fee' => 21000.00,
                ],
                [
                    'slug' => 'bba',
                    'spec' => 'Business Administration & Marketing',
                    'fee' => 38000.00,
                    'type' => 'per_year',
                    'duration' => '3 Years',
                    'seats' => 120,
                    'exam' => '10+2 Merit / CUET-UG',
                    'eligibility' => '10+2 in any discipline from a recognized board with minimum 45% aggregate',
                    'sem_fee' => 19000.00,
                ],
                [
                    'slug' => 'bcom',
                    'spec' => 'Financial Accounting & Banking',
                    'fee' => 22000.00,
                    'type' => 'per_year',
                    'duration' => '3 Years',
                    'seats' => 120,
                    'exam' => '10+2 Merit',
                    'eligibility' => '10+2 Commerce or Science with minimum 40% aggregate marks',
                    'sem_fee' => 11000.00,
                ],
                [
                    'slug' => 'mca',
                    'spec' => 'Cloud Computing & Software Engineering',
                    'fee' => 60000.00,
                    'type' => 'per_year',
                    'duration' => '2 Years',
                    'seats' => 60,
                    'exam' => 'CUET-PG / Graduation Merit',
                    'eligibility' => 'BCA / B.Sc (Computer Science) / B.Sc (IT) or Graduation with Maths at 10+2 with min 50% marks',
                    'sem_fee' => 30000.00,
                ],
                [
                    'slug' => 'mba',
                    'spec' => 'Marketing & Human Resource Management',
                    'fee' => 65000.00,
                    'type' => 'per_year',
                    'duration' => '2 Years',
                    'seats' => 60,
                    'exam' => 'CUET-PG / CAT / MAT / Graduation Merit',
                    'eligibility' => 'Bachelor degree in any stream with minimum 50% marks (45% for SC/ST)',
                    'sem_fee' => 32500.00,
                ],
                [
                    'slug' => 'bed',
                    'spec' => 'Teacher Education & Pedagogy',
                    'fee' => 51250.00,
                    'type' => 'per_year',
                    'duration' => '2 Years',
                    'seats' => 100,
                    'exam' => 'UP B.Ed Joint Entrance Examination (JEE)',
                    'eligibility' => 'Graduation or Post-Graduation with minimum 50% aggregate marks (NCTE Approved)',
                    'sem_fee' => 25625.00,
                ],
            ],

            'highlights' => [
                ['title' => '26+ Years of Excellence', 'value' => 'Pioneering technical and management education in Meerut since 1998', 'icon' => 'bi-award-fill'],
                ['title' => 'Dual University Affiliation', 'value' => 'Affiliated with AKTU Lucknow and CCS University Meerut', 'icon' => 'bi-patch-check-fill'],
                ['title' => 'Active Placement Cell', 'value' => 'Consistent on-campus placement drives with leading MNCs and banks', 'icon' => 'bi-briefcase-fill'],
                ['title' => 'Modern Infrastructure', 'value' => 'High-speed Wi-Fi campus with advanced AC computer labs and library', 'icon' => 'bi-laptop'],
            ],

            'facilities' => [
                ['name' => 'High-Speed Computer & AI Labs', 'icon' => 'bi-laptop'],
                ['name' => 'Central Multi-Volume Digital Library', 'icon' => 'bi-book'],
                ['name' => 'Air-Conditioned Seminar & Conference Halls', 'icon' => 'bi-building'],
                ['name' => 'Cafeteria & Student Recreation Zone', 'icon' => 'bi-cup-hot'],
                ['name' => 'Sports Facilities (Cricket, Volleyball, Badminton)', 'icon' => 'bi-trophy'],
                ['name' => 'Fleet of College Buses Across Meerut NCR', 'icon' => 'bi-bus-front'],
            ],

            'faqs' => [
                ['q' => 'Where is FIT Group of Institutions - Meerut located?', 'a' => 'FIT Group of Institutions - Meerut (formerly Forte Institute of Technology) is situated at Green Park, Kaseru Buxar on Mawana Road, Meerut, Uttar Pradesh - 250001.'],
                ['q' => 'Which universities is FIT Group of Institutions - Meerut affiliated with?', 'a' => 'The institute is affiliated with Dr. A.P.J. Abdul Kalam Technical University (AKTU), Lucknow for MBA and MCA programs, and with Chaudhary Charan Singh University (CCSU), Meerut for BCA, BBA, B.Com, and B.Ed programs.'],
                ['q' => 'What is the fee structure for BCA and BBA at FIT Group of Institutions - Meerut?', 'a' => 'The annual tuition fee is approximately ₹42,000 per year for BCA and ₹38,000 per year for BBA, making it one of the most cost-effective professional education centers in Meerut.'],
                ['q' => 'What is the highest package at FIT Group of Institutions - Meerut?', 'a' => 'The highest salary package offered during recent campus placement drives reached ₹10.00 LPA, with average packages ranging around ₹3.50 LPA.'],
                ['q' => 'Does FIT Group of Institutions - Meerut offer transport facilities?', 'a' => 'Yes, FIT Group of Institutions - Meerut provides dedicated bus and transport services connecting all major nodes of Meerut city, Modinagar, Mawana, and surrounding NCR areas.'],
            ],

            'placement_stats' => [
                ['label' => 'Highest Package', 'value' => '₹10.00 LPA', 'year' => '2024'],
                ['label' => 'Average Package', 'value' => '₹3.50 LPA', 'year' => '2024'],
                ['label' => 'Placement Rate',  'value' => '80%',        'year' => '2024'],
            ],

            'recruiters' => [
                'Wipro', 'Infosys', 'Tech Mahindra', 'Genpact', 'ICICI Bank', 'HDFC Bank', 'Concentrix', 'Paytm',
            ],

            'scholarships' => [
                [
                    'name' => 'UP Government Post-Matric Scholarship',
                    'eligibility' => 'Eligible SC/ST/OBC and General EWS students of Uttar Pradesh',
                    'criteria' => 'Family annual income criteria as prescribed by UP Social Welfare Department',
                    'amount' => null,
                    'amount_label' => 'Full/Partial Tuition Fee Reimbursement',
                    'percentage' => 'Up to 100%',
                    'description' => 'Direct benefit transfer fee reimbursement managed by the Government of Uttar Pradesh.',
                ],
                [
                    'name' => 'Academic Merit Concession',
                    'eligibility' => 'Candidates with 80%+ marks in qualifying 10+2 or Graduation examinations',
                    'criteria' => 'Board/University marks verification',
                    'amount' => null,
                    'amount_label' => '15% - 25% Tuition Fee Waiver',
                    'percentage' => 'Up to 25%',
                    'description' => 'Merit incentive granted by the Forte Educational Trust to encourage academic achievers.',
                ],
            ],

            'admission_sections' => [
                [
                    'section_key' => 'admission_process',
                    'title' => 'Admission Process at FIT Group of Institutions - Meerut',
                    'content' => 'Admissions are conducted through merit in qualifying examinations as well as state entrance test counseling.',
                    'items' => [
                        'Step 1: Obtain the application form from the college campus at Mawana Road or apply online at forte.ac.in.',
                        'Step 2: Submit attested copies of 10th, 12th, or graduation marksheets and entrance exam scorecards.',
                        'Step 3: Verification of documents and personal counseling with faculty advisors.',
                        'Step 4: Deposit the prescribed admission and enrollment fee to confirm seat allocation.',
                    ],
                ],
                [
                    'section_key' => 'documents_required',
                    'title' => 'Required Documents for Admission',
                    'content' => 'Students must present original and self-attested photocopies of the following documents:',
                    'items' => [
                        'Class 10th High School Marksheet and Passing Certificate',
                        'Class 12th Intermediate Marksheet and Passing Certificate',
                        'Graduation Marksheets and Degree Certificate (for MBA, MCA, B.Ed)',
                        'Transfer Certificate (TC) and Migration Certificate (Original)',
                        'Character Certificate issued by the last attended institution',
                        'Aadhaar Card and 5 recent passport-size photographs',
                    ],
                ],
            ],
        ];
    }

    /* ══════════════════════════════════════════════════════════════════════════
     * 2. ABSS Institute of Technology (ABSSIT / ABESIT Meerut), Meerut
     * ══════════════════════════════════════════════════════════════════════════ */
    private function abssitCollegeMeerut(): array
    {
        return [
            'name' => 'ABSS Institute of Technology',
            'short_name' => 'ABSSIT / ABESIT Meerut',
            'slug' => 'abss-institute-of-technology-meerut',
            'logo' => null,
            'banner_image' => null,
            'type' => 'Private',
            'institution_category' => 'College',
            'university' => 'Dr. A.P.J. Abdul Kalam Technical University (AKTU) & BTE Lucknow',
            'website' => 'https://abss.edu.in',
            'state' => 'Uttar Pradesh',
            'city' => 'Meerut',
            'address' => 'Mawana Road, Opposite Idea Technology Centre, Meerut, Uttar Pradesh - 250001',
            'year' => '2007',
            'campus' => '15+ Acres Advanced Technical Campus',
            'approvals' => 'AICTE, PCI, BTE Lucknow, AKTU Affiliated',
            'naac_grade' => 'B',
            'ugc_approved' => true,
            'nirf_rank' => null,
            'nirf_year' => null,
            'entrance_exams' => 'JEE Main, CUET-UG, JEECUP, 10+2 PCM/PCB Merit',
            'rating' => 4.1,
            'reviews_count' => 320,
            'highest' => '₹12.00 LPA',
            'average' => '₹3.80 LPA',
            'top_recruiters' => 'TCS, Infosys, Wipro, Capgemini, HCL Technologies, Paytm, Micromax, Glenmark, Mankind Pharma',
            'is_featured' => true,
            'overview' => 'ABSS Institute of Technology (ABSSIT), established in 2007 on Mawana Road, Meerut, is a renowned multidisciplinary engineering, pharmacy, and management college in Western Uttar Pradesh. Popularly referred to by local students and educational counselors as ABSSIT / ABESIT Meerut, the institute is approved by the All India Council for Technical Education (AICTE) and Pharmacy Council of India (PCI), and affiliated with Dr. A.P.J. Abdul Kalam Technical University (AKTU) and the Board of Technical Education (BTE) Lucknow. Offering industry-aligned programs in B.Tech, B.Pharm, D.Pharm, Polytechnic, MBA, and MCA, ABSSIT features modern laboratories, dynamic robotics workshops, and dedicated career placement training.',
            'scholarship_info' => 'Full scholarship support under UP Government fee reimbursement schemes, plus academic merit waivers for high scorers in JEE Main and UP Board examinations.',

            'courses' => [
                [
                    'slug' => 'btech',
                    'spec' => 'Computer Science & Engineering',
                    'fee' => 75000.00,
                    'type' => 'per_year',
                    'duration' => '4 Years',
                    'seats' => 120,
                    'exam' => 'JEE Main / CUET-UG / 10+2 PCM Merit',
                    'eligibility' => '10+2 with Physics, Mathematics and Chemistry/CS with min 45% aggregate marks',
                    'sem_fee' => 37500.00,
                ],
                [
                    'slug' => 'btech',
                    'spec' => 'Mechanical Engineering',
                    'fee' => 70000.00,
                    'type' => 'per_year',
                    'duration' => '4 Years',
                    'seats' => 60,
                    'exam' => 'JEE Main / 10+2 PCM Merit',
                    'eligibility' => '10+2 with Physics and Mathematics with min 45% marks',
                    'sem_fee' => 35000.00,
                ],
                [
                    'slug' => 'btech',
                    'spec' => 'Civil Engineering',
                    'fee' => 70000.00,
                    'type' => 'per_year',
                    'duration' => '4 Years',
                    'seats' => 60,
                    'exam' => 'JEE Main / 10+2 PCM Merit',
                    'eligibility' => '10+2 with Physics, Mathematics and Chemistry with min 45% marks',
                    'sem_fee' => 35000.00,
                ],
                [
                    'slug' => 'btech',
                    'spec' => 'Electronics & Communication Engineering',
                    'fee' => 70000.00,
                    'type' => 'per_year',
                    'duration' => '4 Years',
                    'seats' => 60,
                    'exam' => 'JEE Main / 10+2 PCM Merit',
                    'eligibility' => '10+2 with Physics and Mathematics with min 45% marks',
                    'sem_fee' => 35000.00,
                ],
                [
                    'slug' => 'bpharma',
                    'spec' => 'Pharmaceutical Sciences & Practice',
                    'fee' => 70000.00,
                    'type' => 'per_year',
                    'duration' => '4 Years',
                    'seats' => 100,
                    'exam' => 'CUET-UG / 10+2 PCB/PCM Merit',
                    'eligibility' => '10+2 with Physics, Chemistry and Biology/Maths with minimum 50% aggregate (PCI Approved)',
                    'sem_fee' => 35000.00,
                ],
                [
                    'slug' => 'dpharma',
                    'spec' => 'Diploma in Pharmacy',
                    'fee' => 50000.00,
                    'type' => 'per_year',
                    'duration' => '2 Years',
                    'seats' => 60,
                    'exam' => 'JEECUP / 10+2 Science Merit',
                    'eligibility' => '10+2 with Physics, Chemistry and Biology/Maths with min 45% aggregate marks',
                    'sem_fee' => 25000.00,
                ],
                [
                    'slug' => 'polytechnic',
                    'spec' => 'Mechanical Engineering (Production)',
                    'fee' => 35000.00,
                    'type' => 'per_year',
                    'duration' => '3 Years',
                    'seats' => 60,
                    'exam' => 'JEECUP / 10th Merit',
                    'eligibility' => 'Class 10th pass with Science and Mathematics with min 35% marks',
                    'sem_fee' => 17500.00,
                ],
                [
                    'slug' => 'mba',
                    'spec' => 'Human Resource, Marketing & Finance',
                    'fee' => 65000.00,
                    'type' => 'per_year',
                    'duration' => '2 Years',
                    'seats' => 60,
                    'exam' => 'CUET-PG / CAT / MAT / Graduation Merit',
                    'eligibility' => 'Graduation in any discipline with minimum 50% aggregate marks',
                    'sem_fee' => 32500.00,
                ],
                [
                    'slug' => 'mca',
                    'spec' => 'Full Stack & Database Applications',
                    'fee' => 60000.00,
                    'type' => 'per_year',
                    'duration' => '2 Years',
                    'seats' => 60,
                    'exam' => 'CUET-PG / Graduation Merit',
                    'eligibility' => 'BCA / B.Sc Computer Science or Graduation with Mathematics with min 50% marks',
                    'sem_fee' => 30000.00,
                ],
            ],

            'highlights' => [
                ['title' => 'AICTE & PCI Approved', 'value' => 'Recognized by apex regulatory councils for Engineering & Pharmacy', 'icon' => 'bi-shield-check'],
                ['title' => 'Integrated Pharmacy & Tech', 'value' => 'Comprehensive research labs for formulation, pharmacology and engineering', 'icon' => 'bi-capsule'],
                ['title' => 'Industrial Partnerships', 'value' => 'Tie-ups with leading manufacturing and IT industries across NCR', 'icon' => 'bi-gear-wide-connected'],
                ['title' => 'Strong Placement Records', 'value' => 'Recruitment drives with top companies offering packages up to ₹12 LPA', 'icon' => 'bi-briefcase-fill'],
            ],

            'facilities' => [
                ['name' => 'PCI-Standard Pharmaceutical Laboratories', 'icon' => 'bi-capsule'],
                ['name' => 'High-Performance Computing & Coding Labs', 'icon' => 'bi-laptop'],
                ['name' => 'Mechanical & Civil Engineering Workshops', 'icon' => 'bi-tools'],
                ['name' => 'Central Air-Cooled Library & Reading Hall', 'icon' => 'bi-book'],
                ['name' => 'Hostel Accommodation for Boys and Girls', 'icon' => 'bi-house-door'],
                ['name' => 'Cricket & Football Grounds, Indoor Sports', 'icon' => 'bi-trophy'],
            ],

            'faqs' => [
                ['q' => 'Where is ABSS Institute of Technology located?', 'a' => 'ABSSIT is located on Mawana Road, Opposite Idea Technology Centre, Meerut, Uttar Pradesh - 250001.'],
                ['q' => 'Why is this college sometimes referred to as ABESIT Meerut?', 'a' => 'Local students and education consultants in Western UP frequently use the acronyms ABSSIT and ABESIT Meerut interchangeably to refer to this premier Mawana Road technical college.'],
                ['q' => 'Is the Pharmacy college at ABSS approved by PCI?', 'a' => 'Yes, both the B.Pharm and D.Pharm courses at ABSS Institute of Technology are approved by the Pharmacy Council of India (PCI) and affiliated with AKTU Lucknow.'],
                ['q' => 'What is the B.Tech fee at ABSS Institute of Technology?', 'a' => 'The tuition fee for B.Tech programs is approximately ₹75,000 per year, which is regulated in accordance with the Uttar Pradesh Fee Fixation Committee.'],
                ['q' => 'What are the top recruiting companies at ABSSIT?', 'a' => 'Prominent recruiters include TCS, Infosys, Wipro, Capgemini, HCL Technologies, Paytm, Micromax, Glenmark, and Mankind Pharma.'],
            ],

            'placement_stats' => [
                ['label' => 'Highest Package', 'value' => '₹12.00 LPA', 'year' => '2024'],
                ['label' => 'Average Package', 'value' => '₹3.80 LPA', 'year' => '2024'],
                ['label' => 'Placement Rate',  'value' => '82%',        'year' => '2024'],
            ],

            'recruiters' => [
                'TCS', 'Infosys', 'Wipro', 'Capgemini', 'HCL Technologies', 'Paytm', 'Micromax', 'Glenmark', 'Mankind Pharma',
            ],

            'scholarships' => [
                [
                    'name' => 'UP Social Welfare Post-Matric Scholarship',
                    'eligibility' => 'SC, ST, OBC and EWS students of Uttar Pradesh',
                    'criteria' => 'Family income less than ₹2.0 - ₹2.5 Lakhs per annum as per government rules',
                    'amount' => null,
                    'amount_label' => 'Full/Partial Tuition Fee Waiver',
                    'percentage' => 'Up to 100%',
                    'description' => 'Government of Uttar Pradesh scholarship program disbursed through direct student bank accounts.',
                ],
                [
                    'name' => 'Merit Entrance Scholarship',
                    'eligibility' => 'Students scoring 80+ percentile in JEE Main or 85%+ in 10+2 Board exams',
                    'criteria' => 'Entrance scorecard / Board verification',
                    'amount' => null,
                    'amount_label' => '20% Tuition Fee Concession',
                    'percentage' => '20%',
                    'description' => 'Institutional merit incentive supporting outstanding technical aspirants.',
                ],
            ],

            'admission_sections' => [
                [
                    'section_key' => 'admission_process',
                    'title' => 'Admission Process at ABSS Institute of Technology',
                    'content' => 'Admissions are made via UPTAC / JEE Main counseling ranks as well as direct institutional quota on merit.',
                    'items' => [
                        'Step 1: Fill out the application form online at abss.edu.in or visit the admissions office on Mawana Road.',
                        'Step 2: Submit 10th and 12th / Diploma / Graduation marksheets and relevant entrance exam scorecards.',
                        'Step 3: Document verification and academic counseling with department heads.',
                        'Step 4: Deposit confirmation fees and complete enrollment formalities.',
                    ],
                ],
                [
                    'section_key' => 'documents_required',
                    'title' => 'Required Documents for Admission',
                    'content' => 'Candidates must bring the following documents at the time of admission:',
                    'items' => [
                        'Class 10th Marksheet and Passing Certificate',
                        'Class 12th Marksheet and Passing Certificate (or Diploma Certificate for Lateral Entry)',
                        'Graduation Marksheets (for MBA and MCA applicants)',
                        'Entrance Exam Scorecard (JEE Main, CUET, JEECUP)',
                        'Transfer Certificate (TC) & Migration Certificate (Original)',
                        'Domicile & Category / Income Certificate (for scholarship applicants)',
                        'Aadhaar Card and 6 recent passport-size photographs',
                    ],
                ],
            ],
        ];
    }

    /* ══════════════════════════════════════════════════════════════════════════
     * 3. Dewan V.S. Group of Institutions (Dewan College Meerut)
     * ══════════════════════════════════════════════════════════════════════════ */
    private function dewanCollegeMeerut(): array
    {
        return [
            'name' => 'Dewan V.S. Group of Institutions',
            'short_name' => 'Dewan College Meerut',
            'slug' => 'dewan-vs-group-of-institutions-meerut',
            'logo' => null,
            'banner_image' => null,
            'type' => 'Private',
            'institution_category' => 'College',
            'university' => 'Dr. A.P.J. Abdul Kalam Technical University (AKTU) & CCS University',
            'website' => 'https://dewaninstitutes.com',
            'state' => 'Uttar Pradesh',
            'city' => 'Meerut',
            'address' => 'NH-58, Delhi-Mussoorie By-Pass Road, Partapur, Meerut, Uttar Pradesh - 250103',
            'year' => '1996',
            'campus' => '25+ Acres Green Campus on Delhi-Dehradun Highway',
            'approvals' => 'AICTE, BCI, NCTE, UGC, AKTU & CCSU Affiliated',
            'naac_grade' => 'B+',
            'ugc_approved' => true,
            'nirf_rank' => null,
            'nirf_year' => null,
            'entrance_exams' => 'JEE Main, CUET-UG, CUET-PG, CAT, MAT, CLAT, 10+2 Merit',
            'rating' => 4.4,
            'reviews_count' => 680,
            'highest' => '₹15.00 LPA',
            'average' => '₹4.20 LPA',
            'top_recruiters' => 'Amazon, TCS, Wipro, Genpact, Tech Mahindra, Radisson, Taj Group, Oberoi Hotels, Tommy Hilfiger, Kotak Mahindra Bank',
            'is_featured' => true,
            'overview' => 'Dewan V.S. Group of Institutions (DVSGI), established in 1996 at Partapur on the NH-58 Delhi-Dehradun bypass road in Meerut, is one of Western Uttar Pradesh\'s premier educational conglomerates. Spanning over 25 lush green acres, the group comprises Dewan V.S. Institute of Engineering & Technology, Dewan Institute of Management Studies, Dewan Law College, and Dewan Institute of Hotel Management. Offering comprehensive programs in B.Tech, BCA, BBA, MBA, PGDM, Hotel Management (BHMCT), Law (BA LLB, LLB), and B.Ed, DVSGI combines rigorous academic curricula with industry-driven corporate certifications.',
            'scholarship_info' => 'Comprehensive scholarships under UP Government schemes plus merit-based fee concessions for top percentiles in CUET, JEE Main, and qualifying board exams.',

            'courses' => [
                [
                    'slug' => 'btech',
                    'spec' => 'Computer Science & Engineering',
                    'fee' => 70000.00,
                    'type' => 'per_year',
                    'duration' => '4 Years',
                    'seats' => 120,
                    'exam' => 'JEE Main / CUET-UG / 10+2 PCM Merit',
                    'eligibility' => '10+2 with Physics, Mathematics & Chemistry/CS with min 45% aggregate marks',
                    'sem_fee' => 35000.00,
                ],
                [
                    'slug' => 'btech',
                    'spec' => 'Artificial Intelligence & Machine Learning',
                    'fee' => 75000.00,
                    'type' => 'per_year',
                    'duration' => '4 Years',
                    'seats' => 60,
                    'exam' => 'JEE Main / CUET-UG / 10+2 PCM Merit',
                    'eligibility' => '10+2 with Physics & Mathematics with min 45% marks',
                    'sem_fee' => 37500.00,
                ],
                [
                    'slug' => 'bca',
                    'spec' => 'Computer Applications & Cloud Technologies',
                    'fee' => 52000.00,
                    'type' => 'per_year',
                    'duration' => '3 Years',
                    'seats' => 120,
                    'exam' => 'CUET-UG / 10+2 Merit',
                    'eligibility' => '10+2 in any stream with Mathematics with min 45% aggregate',
                    'sem_fee' => 26000.00,
                ],
                [
                    'slug' => 'bba',
                    'spec' => 'Business Administration & E-Commerce',
                    'fee' => 50000.00,
                    'type' => 'per_year',
                    'duration' => '3 Years',
                    'seats' => 180,
                    'exam' => 'CUET-UG / 10+2 Merit',
                    'eligibility' => '10+2 in any stream from a recognized board with min 45% marks',
                    'sem_fee' => 25000.00,
                ],
                [
                    'slug' => 'mba',
                    'spec' => 'Marketing, Finance & International Business',
                    'fee' => 90000.00,
                    'type' => 'per_year',
                    'duration' => '2 Years',
                    'seats' => 120,
                    'exam' => 'CAT / MAT / CMAT / CUET-PG / Graduation Merit',
                    'eligibility' => 'Graduation in any stream with minimum 50% marks',
                    'sem_fee' => 45000.00,
                ],
                [
                    'slug' => 'pgdm',
                    'spec' => 'Post Graduate Diploma in Management (Dual Spec)',
                    'fee' => 250000.00,
                    'type' => 'per_year',
                    'duration' => '2 Years',
                    'seats' => 60,
                    'exam' => 'CAT / MAT / XAT / Graduation Merit & Interview',
                    'eligibility' => 'Bachelor degree with min 50% marks; includes corporate international study immersion',
                    'sem_fee' => 125000.00,
                ],
                [
                    'slug' => 'mca',
                    'spec' => 'Software Engineering & Data Science',
                    'fee' => 80000.00,
                    'type' => 'per_year',
                    'duration' => '2 Years',
                    'seats' => 60,
                    'exam' => 'CUET-PG / Graduation Merit',
                    'eligibility' => 'BCA / B.Sc Computer Science or equivalent with min 50% marks',
                    'sem_fee' => 40000.00,
                ],
                [
                    'slug' => 'bhmct',
                    'spec' => 'Hotel Management & Catering Technology',
                    'fee' => 60000.00,
                    'type' => 'per_year',
                    'duration' => '4 Years',
                    'seats' => 60,
                    'exam' => '10+2 Merit / Entrance Test',
                    'eligibility' => '10+2 in any stream with minimum 45% aggregate marks',
                    'sem_fee' => 30000.00,
                ],
                [
                    'slug' => 'ba-llb',
                    'spec' => 'Integrated Corporate & Constitutional Law',
                    'fee' => 45000.00,
                    'type' => 'per_year',
                    'duration' => '5 Years',
                    'seats' => 120,
                    'exam' => 'CLAT / CUET-UG / 10+2 Merit',
                    'eligibility' => '10+2 in any discipline with min 45% marks (40% for SC/ST) (BCI Approved)',
                    'sem_fee' => 22500.00,
                ],
                [
                    'slug' => 'llb',
                    'spec' => 'Bachelor of Laws (3-Year Professional)',
                    'fee' => 35000.00,
                    'type' => 'per_year',
                    'duration' => '3 Years',
                    'seats' => 120,
                    'exam' => 'Graduation Merit',
                    'eligibility' => 'Graduation in any stream with min 45% marks (BCI Approved)',
                    'sem_fee' => 17500.00,
                ],
                [
                    'slug' => 'bed',
                    'spec' => 'Teacher Education & Pedagogy',
                    'fee' => 51250.00,
                    'type' => 'per_year',
                    'duration' => '2 Years',
                    'seats' => 100,
                    'exam' => 'UP B.Ed JEE Entrance Exam',
                    'eligibility' => 'Graduation with min 50% marks (NCTE Approved)',
                    'sem_fee' => 25625.00,
                ],
            ],

            'highlights' => [
                ['title' => '28+ Years Legacy', 'value' => 'Established in 1996 with over 20,000 successful alumni', 'icon' => 'bi-award-fill'],
                ['title' => '25-Acre Smart Campus', 'value' => 'Strategically located on NH-58 Delhi-Dehradun expressway', 'icon' => 'bi-geo-alt-fill'],
                ['title' => 'Multi-Disciplinary Group', 'value' => 'Institutes covering Engineering, Management, Hotel Management & Law', 'icon' => 'bi-book-half'],
                ['title' => 'Global Corporate Connect', 'value' => 'Placements with top MNCs and international 5-star hospitality chains', 'icon' => 'bi-globe'],
            ],

            'facilities' => [
                ['name' => 'High-Performance Computing & AI Labs', 'icon' => 'bi-laptop'],
                ['name' => 'Model Moot Court & Legal Aid Clinic', 'icon' => 'bi-bank'],
                ['name' => 'Commercial Kitchens, Bakery & Training Restaurant', 'icon' => 'bi-cup-hot'],
                ['name' => 'Central Air-Cooled Multi-Tier Library', 'icon' => 'bi-book'],
                ['name' => 'Air-Conditioned Boys & Girls Hostels on Campus', 'icon' => 'bi-house-door'],
                ['name' => 'Expansive Sports Complex & Gymnasium', 'icon' => 'bi-trophy'],
            ],

            'faqs' => [
                ['q' => 'Where is Dewan V.S. Group of Institutions situated?', 'a' => 'DVSGI is located on NH-58, Delhi-Mussoorie By-Pass Road, Partapur, Meerut, Uttar Pradesh - 250103, easily accessible via Delhi-Meerut Expressway and Rapid Rail (RRTS).'],
                ['q' => 'What institutions operate under the Dewan Group?', 'a' => 'The group comprises Dewan V.S. Institute of Engineering & Technology, Dewan Institute of Management Studies, Dewan Law College, and Dewan Institute of Hotel Management.'],
                ['q' => 'Is Dewan Law College approved by the Bar Council of India?', 'a' => 'Yes, Dewan Law College is approved by the Bar Council of India (BCI) and affiliated with Chaudhary Charan Singh University (CCSU), Meerut for BA LLB and LLB.'],
                ['q' => 'What is the highest placement package achieved at Dewan College?', 'a' => 'Students have secured packages reaching up to ₹15.00 LPA in top MNCs, with hotel management students regularly recruited by the Taj Group, Radisson, and Oberoi Hotels.'],
                ['q' => 'Does the campus provide hostel facilities?', 'a' => 'Yes, DVSGI offers safe and fully furnished air-cooled hostel facilities for both boys and girls within the gated campus with 24/7 security and high-speed Wi-Fi.'],
            ],

            'placement_stats' => [
                ['label' => 'Highest Package', 'value' => '₹15.00 LPA', 'year' => '2024'],
                ['label' => 'Average Package', 'value' => '₹4.20 LPA', 'year' => '2024'],
                ['label' => 'Placement Rate',  'value' => '85%',        'year' => '2024'],
            ],

            'recruiters' => [
                'Amazon', 'TCS', 'Wipro', 'Genpact', 'Tech Mahindra', 'Radisson', 'Taj Group', 'Oberoi Hotels', 'Tommy Hilfiger', 'Kotak Mahindra Bank',
            ],

            'scholarships' => [
                [
                    'name' => 'Merit Scholarship on Board Marks',
                    'eligibility' => 'Students securing 85%+ in Class 12th or qualifying degree',
                    'criteria' => 'Academic marksheet verification',
                    'amount' => null,
                    'amount_label' => '20% Tuition Fee Concession',
                    'percentage' => '20%',
                    'description' => 'Tuition scholarship offered to encourage academically talented students.',
                ],
                [
                    'name' => 'UP Post-Matric Fee Reimbursement',
                    'eligibility' => 'Eligible UP domicile reserved category and EWS candidates',
                    'criteria' => 'Income & category certificate as per UP government norms',
                    'amount' => null,
                    'amount_label' => 'Full/Partial Tuition Fee Reimbursement',
                    'percentage' => 'Up to 100%',
                    'description' => 'Direct benefit state scholarship scheme.',
                ],
            ],

            'admission_sections' => [
                [
                    'section_key' => 'admission_process',
                    'title' => 'Admission Process at Dewan V.S. Group of Institutions',
                    'content' => 'Admissions are conducted through national entrance test ranks, state counseling rounds, and direct merit allocation.',
                    'items' => [
                        'Step 1: Apply online through dewaninstitutes.com or collect the form from the Partapur campus admissions cell.',
                        'Step 2: Submit academic records, entrance exam scores (JEE Main, CUET, CLAT, CAT/MAT) and identification documents.',
                        'Step 3: Document verification and counseling session with the faculty admissions board.',
                        'Step 4: Remit the admission fee and complete registration.',
                    ],
                ],
                [
                    'section_key' => 'documents_required',
                    'title' => 'Required Documents for Admission',
                    'content' => 'Please bring the following original documents along with 2 sets of photocopies:',
                    'items' => [
                        'Class 10th Marksheet & Passing Certificate',
                        'Class 12th Marksheet & Passing Certificate',
                        'Graduation Marksheet & Provisional Degree (for PG courses)',
                        'Entrance Exam Scorecard (CUET, JEE Main, CLAT, CAT)',
                        'Transfer Certificate & Migration Certificate (Original)',
                        'Character Certificate from previous institution',
                        'Aadhaar Card and 6 recent passport-size photographs',
                    ],
                ],
            ],
        ];
    }

    /* ══════════════════════════════════════════════════════════════════════════
     * 4. Meerut Institute of Engineering and Technology (MIET), Meerut
     * ══════════════════════════════════════════════════════════════════════════ */
    private function mietCollegeMeerut(): array
    {
        return [
            'name' => 'Meerut Institute of Engineering and Technology',
            'short_name' => 'MIET Meerut',
            'slug' => 'meerut-institute-of-engineering-and-technology-miet',
            'logo' => null,
            'banner_image' => null,
            'type' => 'Private',
            'institution_category' => 'College',
            'university' => 'Dr. A.P.J. Abdul Kalam Technical University (AKTU)',
            'website' => 'https://miet.ac.in',
            'state' => 'Uttar Pradesh',
            'city' => 'Meerut',
            'address' => 'NH-58, Bypass Road, Baghpat Crossing, Meerut, Uttar Pradesh - 250005',
            'year' => '1997',
            'campus' => '25+ Acres State-of-the-Art Technical Campus',
            'approvals' => 'AICTE, NBA Accredited Programs, NAAC B++, PCI Approved',
            'naac_grade' => 'B++',
            'ugc_approved' => true,
            'nirf_rank' => 'Top 250 Engineering',
            'nirf_year' => '2024',
            'entrance_exams' => 'JEE Main, CUET-UG, CUET-PG, GPAT, GATE, 10+2 PCM Merit',
            'rating' => 4.6,
            'reviews_count' => 1420,
            'highest' => '₹33.00 LPA',
            'average' => '₹4.50 LPA',
            'top_recruiters' => 'Amazon, Adobe, TCS, Infosys, Wipro, Cognizant, HCL Technologies, Tech Mahindra, Capgemini, IBM, Zscaler, Torrent Pharma',
            'is_featured' => true,
            'overview' => 'Meerut Institute of Engineering and Technology (MIET), established in 1997, is recognized as the flagship and premier engineering and pharmacy institution of Western Uttar Pradesh. Strategically located on NH-58 at the Baghpat Crossing in Meerut, MIET is approved by AICTE and PCI, affiliated with Dr. A.P.J. Abdul Kalam Technical University (AKTU), and holds NAAC Accreditation along with NBA-accredited core departments. Renowned for its stellar placement track record with packages reaching ₹33 LPA and consistent mass recruitments by IT leaders like TCS, Infosys, and Cognizant, MIET features cutting-edge research centers, an IBM Software Center of Excellence, and vibrant student incubation centers.',
            'scholarship_info' => 'Generous institutional scholarships for high rankers in JEE Main (up to 100% tuition waiver) and full facilitation of UP State Post-Matric scholarships.',

            'courses' => [
                [
                    'slug' => 'btech',
                    'spec' => 'Computer Science & Engineering',
                    'fee' => 123013.00,
                    'type' => 'per_year',
                    'duration' => '4 Years',
                    'seats' => 240,
                    'exam' => 'JEE Main / UPTAC Counseling / 10+2 PCM Merit',
                    'eligibility' => '10+2 with Physics, Mathematics & Chemistry with min 45% marks (NBA Accredited Program)',
                    'sem_fee' => 61506.50,
                ],
                [
                    'slug' => 'btech',
                    'spec' => 'Artificial Intelligence & Data Science',
                    'fee' => 123013.00,
                    'type' => 'per_year',
                    'duration' => '4 Years',
                    'seats' => 120,
                    'exam' => 'JEE Main / UPTAC / 10+2 PCM Merit',
                    'eligibility' => '10+2 with Physics and Mathematics with min 45% aggregate marks',
                    'sem_fee' => 61506.50,
                ],
                [
                    'slug' => 'btech',
                    'spec' => 'Computer Science & Engineering (AIML)',
                    'fee' => 123013.00,
                    'type' => 'per_year',
                    'duration' => '4 Years',
                    'seats' => 120,
                    'exam' => 'JEE Main / 10+2 PCM Merit',
                    'eligibility' => '10+2 with Physics and Mathematics with min 45% marks',
                    'sem_fee' => 61506.50,
                ],
                [
                    'slug' => 'btech',
                    'spec' => 'Information Technology',
                    'fee' => 123013.00,
                    'type' => 'per_year',
                    'duration' => '4 Years',
                    'seats' => 60,
                    'exam' => 'JEE Main / 10+2 PCM Merit',
                    'eligibility' => '10+2 with Physics and Mathematics with min 45% marks',
                    'sem_fee' => 61506.50,
                ],
                [
                    'slug' => 'btech',
                    'spec' => 'Electronics & Communication Engineering',
                    'fee' => 123013.00,
                    'type' => 'per_year',
                    'duration' => '4 Years',
                    'seats' => 60,
                    'exam' => 'JEE Main / 10+2 PCM Merit',
                    'eligibility' => '10+2 with Physics and Mathematics with min 45% marks',
                    'sem_fee' => 61506.50,
                ],
                [
                    'slug' => 'btech',
                    'spec' => 'Biotechnology',
                    'fee' => 123013.00,
                    'type' => 'per_year',
                    'duration' => '4 Years',
                    'seats' => 60,
                    'exam' => 'CUET-UG / 10+2 PCB/PCM Merit',
                    'eligibility' => '10+2 with Physics, Chemistry and Biology/Maths with min 45% marks',
                    'sem_fee' => 61506.50,
                ],
                [
                    'slug' => 'btech',
                    'spec' => 'Mechanical Engineering',
                    'fee' => 123013.00,
                    'type' => 'per_year',
                    'duration' => '4 Years',
                    'seats' => 60,
                    'exam' => 'JEE Main / 10+2 PCM Merit',
                    'eligibility' => '10+2 with Physics and Mathematics with min 45% marks',
                    'sem_fee' => 61506.50,
                ],
                [
                    'slug' => 'bpharma',
                    'spec' => 'Pharmaceutical Chemistry & Pharmaceutics',
                    'fee' => 120000.00,
                    'type' => 'per_year',
                    'duration' => '4 Years',
                    'seats' => 100,
                    'exam' => 'CUET-UG / 10+2 PCB/PCM Merit',
                    'eligibility' => '10+2 with Physics, Chemistry and Biology/Maths with min 50% marks (PCI & NBA Accredited)',
                    'sem_fee' => 60000.00,
                ],
                [
                    'slug' => 'mtech',
                    'spec' => 'Computer Science & Engineering',
                    'fee' => 85000.00,
                    'type' => 'per_year',
                    'duration' => '2 Years',
                    'seats' => 18,
                    'exam' => 'GATE / CUET-PG / B.Tech Merit',
                    'eligibility' => 'B.Tech/B.E in relevant branch with min 50% aggregate marks',
                    'sem_fee' => 42500.00,
                ],
                [
                    'slug' => 'mba',
                    'spec' => 'Marketing, Finance & Operations',
                    'fee' => 115000.00,
                    'type' => 'per_year',
                    'duration' => '2 Years',
                    'seats' => 180,
                    'exam' => 'CAT / MAT / CMAT / CUET-PG / Graduation Merit',
                    'eligibility' => 'Bachelor degree in any stream with minimum 50% marks',
                    'sem_fee' => 57500.00,
                ],
                [
                    'slug' => 'mca',
                    'spec' => 'Cloud Computing & Artificial Intelligence',
                    'fee' => 105000.00,
                    'type' => 'per_year',
                    'duration' => '2 Years',
                    'seats' => 120,
                    'exam' => 'CUET-PG / Graduation Merit',
                    'eligibility' => 'BCA / B.Sc Computer Science or Graduation with Mathematics with min 50% marks',
                    'sem_fee' => 52500.00,
                ],
            ],

            'highlights' => [
                ['title' => 'Top Engineering College in Meerut', 'value' => 'Flagship technical college in NCR with 27+ years history', 'icon' => 'bi-star-fill'],
                ['title' => 'NBA & NAAC B++ Accredited', 'value' => 'Quality certified programs in CSE, IT, ECE, and Pharmacy', 'icon' => 'bi-patch-check-fill'],
                ['title' => 'Highest Package ₹33 LPA', 'value' => 'Record placement packages with tech multinationals and global giants', 'icon' => 'bi-cash-coin'],
                ['title' => 'IBM Center of Excellence', 'value' => 'Dedicated cloud computing, big data and artificial intelligence research labs', 'icon' => 'bi-cpu-fill'],
            ],

            'facilities' => [
                ['name' => 'IBM Software Center of Excellence & AI Hub', 'icon' => 'bi-cpu'],
                ['name' => 'High-Performance Supercomputing Labs', 'icon' => 'bi-laptop'],
                ['name' => 'Central Multi-Floor Digital Library & E-Resource Cell', 'icon' => 'bi-book'],
                ['name' => 'State-of-the-Art Formulation & Biotechnology Labs', 'icon' => 'bi-capsule'],
                ['name' => 'Modern Air-Cooled Hostels with Wi-Fi & Gym', 'icon' => 'bi-house-door'],
                ['name' => 'Full-Fledged Sports Complex & Cricket Ground', 'icon' => 'bi-trophy'],
            ],

            'faqs' => [
                ['q' => 'Where is MIET Meerut located?', 'a' => 'MIET is located on NH-58, Bypass Road at Baghpat Crossing, Meerut, Uttar Pradesh - 250005, right on the Delhi-Dehradun Highway.'],
                ['q' => 'What is the highest package at MIET Meerut?', 'a' => 'MIET students have achieved highest salary packages of up to ₹33.00 LPA in recent campus placement drives, with average packages consistently around ₹4.50 LPA to ₹5.50 LPA.'],
                ['q' => 'Which engineering branches are NBA accredited at MIET?', 'a' => 'Core programs including Computer Science & Engineering, Electronics & Communication Engineering, and B.Pharmacy hold coveted National Board of Accreditation (NBA) accreditation.'],
                ['q' => 'What is the B.Tech fee at MIET Meerut?', 'a' => 'The first-year total B.Tech fee is approximately ₹1,23,013 (including tuition, book bank, student development and activity charges), as approved by AKTU and state authorities.'],
                ['q' => 'How can I get admission to B.Tech at MIET?', 'a' => 'Admissions are conducted primarily through JEE Main ranks via UPTAC (AKTU) counseling, with a portion of seats allocated through direct merit counseling for qualified candidates.'],
            ],

            'placement_stats' => [
                ['label' => 'Highest Package', 'value' => '₹33.00 LPA', 'year' => '2024'],
                ['label' => 'Average Package', 'value' => '₹4.50 LPA',  'year' => '2024'],
                ['label' => 'Placement Rate',  'value' => '90%',        'year' => '2024'],
            ],

            'recruiters' => [
                'Amazon', 'Adobe', 'TCS', 'Infosys', 'Wipro', 'Cognizant', 'HCL Technologies', 'Tech Mahindra', 'Capgemini', 'IBM', 'Zscaler', 'Torrent Pharma',
            ],

            'scholarships' => [
                [
                    'name' => 'Chairman Merit Scholarship for JEE Main',
                    'eligibility' => 'Students securing top ranks in JEE Main or 90%+ in 10+2 PCM',
                    'criteria' => 'Scorecard verification during admission counseling',
                    'amount' => null,
                    'amount_label' => 'Up to 50% Tuition Fee Waiver',
                    'percentage' => 'Up to 50%',
                    'description' => 'Prestige scholarship awarded to meritorious engineering aspirants.',
                ],
                [
                    'name' => 'UP Post-Matric Fee Reimbursement Scheme',
                    'eligibility' => 'Eligible SC/ST/OBC and General EWS students domiciled in Uttar Pradesh',
                    'criteria' => 'Family income verification as per UP Social Welfare Department',
                    'amount' => null,
                    'amount_label' => 'Full/Partial Tuition Fee Reimbursement',
                    'percentage' => 'Up to 100%',
                    'description' => 'State government scholarship deposited directly to student bank accounts.',
                ],
            ],

            'admission_sections' => [
                [
                    'section_key' => 'admission_process',
                    'title' => 'Admission Process at MIET Meerut',
                    'content' => 'Admissions are regulated through UPTAC (Dr. APJ Abdul Kalam Technical University) counseling and institutional merit seats.',
                    'items' => [
                        'Step 1: Register for UPTAC counseling using your JEE Main rank or CUET score.',
                        'Step 2: Choose MIET Meerut (College Code: 068) as your preferred choice in choice filling.',
                        'Step 3: Upon seat allotment, report to the MIET campus on NH-58 Baghpat Crossing for document verification.',
                        'Step 4: Deposit the prescribed semester fees to confirm admission.',
                    ],
                ],
                [
                    'section_key' => 'documents_required',
                    'title' => 'Required Documents for Admission',
                    'content' => 'Submit original and photocopies of the following credentials:',
                    'items' => [
                        'Class 10th Marksheet and Certificate',
                        'Class 12th Marksheet and Certificate',
                        'JEE Main / CUET-UG / CUET-PG / GPAT Allotment Letter & Scorecard',
                        'Transfer Certificate & Migration Certificate (Original)',
                        'Character Certificate and Medical Fitness Certificate',
                        'Category / Income Certificate (for reservation / fee reimbursement)',
                        'Aadhaar Card and 6 colored passport-size photographs',
                    ],
                ],
            ],
        ];
    }

    /* ══════════════════════════════════════════════════════════════════════════
     * 5. Bharat Institute of Technology (BIT), Meerut
     * ══════════════════════════════════════════════════════════════════════════ */
    private function bitCollegeMeerut(): array
    {
        return [
            'name' => 'Bharat Institute of Technology',
            'short_name' => 'BIT Meerut',
            'slug' => 'bharat-institute-of-technology-bit-meerut',
            'logo' => null,
            'banner_image' => null,
            'type' => 'Private',
            'institution_category' => 'College',
            'university' => 'Dr. A.P.J. Abdul Kalam Technical University (AKTU) & CCS University',
            'website' => 'https://bitmeerut.edu.in',
            'state' => 'Uttar Pradesh',
            'city' => 'Meerut',
            'address' => 'NH-58, Bypass Road, Partapur, Meerut, Uttar Pradesh - 250103',
            'year' => '2001',
            'campus' => '18+ Acres Well-Equipped Campus on Delhi-Meerut Highway',
            'approvals' => 'AICTE, PCI, BTE Lucknow, AKTU & CCSU Affiliated',
            'naac_grade' => 'B',
            'ugc_approved' => true,
            'nirf_rank' => null,
            'nirf_year' => null,
            'entrance_exams' => 'JEE Main, CUET-UG, CUET-PG, JEECUP, 10+2 Merit',
            'rating' => 4.3,
            'reviews_count' => 510,
            'highest' => '₹25.00 LPA',
            'average' => '₹3.80 LPA',
            'top_recruiters' => 'TCS, Infosys, Wipro, Capgemini, HCL Technologies, Adobe, HSBC, Dabur, Tech Mahindra, Cipla, Sun Pharma',
            'is_featured' => true,
            'overview' => 'Bharat Institute of Technology (BIT), established in 2001 at Partapur on NH-58 in Meerut, is a renowned multi-disciplinary engineering, pharmacy, and management college in NCR. Operating under the visionary management of prominent educationists, BIT offers AICTE and PCI-approved programs affiliated with Dr. A.P.J. Abdul Kalam Technical University (AKTU) and Chaudhary Charan Singh University (CCSU). The campus features state-of-the-art computer labs, high-tech pharmacy formulation labs, dedicated sports arenas, separate residential hostels, and an active training and placement cell that has placed over 10,000 alumni in top Indian and multinational firms.',
            'scholarship_info' => 'Government scholarship support under UP Post-Matric schemes, special fee waivers under the Beti Bachao Beti Padhao initiative, and PCM merit concessions.',

            'courses' => [
                [
                    'slug' => 'btech',
                    'spec' => 'Computer Science & Engineering',
                    'fee' => 85000.00,
                    'type' => 'per_year',
                    'duration' => '4 Years',
                    'seats' => 120,
                    'exam' => 'JEE Main / CUET-UG / 10+2 PCM Merit',
                    'eligibility' => '10+2 with Physics, Mathematics & Chemistry with min 45% aggregate marks',
                    'sem_fee' => 42500.00,
                ],
                [
                    'slug' => 'btech',
                    'spec' => 'Information Technology',
                    'fee' => 80000.00,
                    'type' => 'per_year',
                    'duration' => '4 Years',
                    'seats' => 60,
                    'exam' => 'JEE Main / 10+2 PCM Merit',
                    'eligibility' => '10+2 with Physics & Mathematics with min 45% marks',
                    'sem_fee' => 40000.00,
                ],
                [
                    'slug' => 'btech',
                    'spec' => 'Electronics & Communication Engineering',
                    'fee' => 80000.00,
                    'type' => 'per_year',
                    'duration' => '4 Years',
                    'seats' => 60,
                    'exam' => 'JEE Main / 10+2 PCM Merit',
                    'eligibility' => '10+2 with Physics & Mathematics with min 45% marks',
                    'sem_fee' => 40000.00,
                ],
                [
                    'slug' => 'btech',
                    'spec' => 'Mechanical Engineering',
                    'fee' => 80000.00,
                    'type' => 'per_year',
                    'duration' => '4 Years',
                    'seats' => 60,
                    'exam' => 'JEE Main / 10+2 PCM Merit',
                    'eligibility' => '10+2 with Physics & Mathematics with min 45% marks',
                    'sem_fee' => 40000.00,
                ],
                [
                    'slug' => 'bpharma',
                    'spec' => 'Pharmaceutics & Pharmaceutical Chemistry',
                    'fee' => 85000.00,
                    'type' => 'per_year',
                    'duration' => '4 Years',
                    'seats' => 100,
                    'exam' => 'CUET-UG / 10+2 PCB/PCM Merit',
                    'eligibility' => '10+2 with Physics, Chemistry and Biology/Maths with min 50% marks (PCI Approved)',
                    'sem_fee' => 42500.00,
                ],
                [
                    'slug' => 'dpharma',
                    'spec' => 'Diploma in Pharmacy Practice',
                    'fee' => 55000.00,
                    'type' => 'per_year',
                    'duration' => '2 Years',
                    'seats' => 60,
                    'exam' => 'JEECUP / 10+2 Science Merit',
                    'eligibility' => '10+2 with PCB/PCM with min 45% marks',
                    'sem_fee' => 27500.00,
                ],
                [
                    'slug' => 'polytechnic',
                    'spec' => 'Mechanical & Civil Engineering',
                    'fee' => 35000.00,
                    'type' => 'per_year',
                    'duration' => '3 Years',
                    'seats' => 120,
                    'exam' => 'JEECUP / 10th Merit',
                    'eligibility' => '10th pass with Science & Maths with min 35% marks',
                    'sem_fee' => 17500.00,
                ],
                [
                    'slug' => 'mba',
                    'spec' => 'Marketing, Finance & Human Resource',
                    'fee' => 80000.00,
                    'type' => 'per_year',
                    'duration' => '2 Years',
                    'seats' => 120,
                    'exam' => 'CAT / MAT / CUET-PG / Graduation Merit',
                    'eligibility' => 'Bachelor degree in any discipline with min 50% marks',
                    'sem_fee' => 40000.00,
                ],
                [
                    'slug' => 'mca',
                    'spec' => 'Advanced Software Architecture',
                    'fee' => 75000.00,
                    'type' => 'per_year',
                    'duration' => '2 Years',
                    'seats' => 60,
                    'exam' => 'CUET-PG / Graduation Merit',
                    'eligibility' => 'BCA / B.Sc CS with min 50% marks',
                    'sem_fee' => 37500.00,
                ],
                [
                    'slug' => 'bba',
                    'spec' => 'Business Administration',
                    'fee' => 40000.00,
                    'type' => 'per_year',
                    'duration' => '3 Years',
                    'seats' => 120,
                    'exam' => '10+2 Merit',
                    'eligibility' => '10+2 in any stream with min 45% marks',
                    'sem_fee' => 20000.00,
                ],
                [
                    'slug' => 'bca',
                    'spec' => 'Computer Applications',
                    'fee' => 42000.00,
                    'type' => 'per_year',
                    'duration' => '3 Years',
                    'seats' => 120,
                    'exam' => '10+2 Merit',
                    'eligibility' => '10+2 with Maths with min 45% marks',
                    'sem_fee' => 21000.00,
                ],
            ],

            'highlights' => [
                ['title' => '23+ Years of Quality Education', 'value' => 'Established in 2001 with modern campus on Delhi-Meerut Highway', 'icon' => 'bi-award-fill'],
                ['title' => 'PCI & AICTE Approved', 'value' => 'Comprehensive Pharmacy and Engineering departments with modern equipment', 'icon' => 'bi-patch-check-fill'],
                ['title' => 'Highest Package ₹25 LPA', 'value' => 'Stellar placement track record with top multinational IT and pharma firms', 'icon' => 'bi-cash-coin'],
                ['title' => 'Dedicated Girls Incentive', 'value' => 'Special tuition scholarships under Beti Bachao Beti Padhao initiative', 'icon' => 'bi-heart-fill'],
            ],

            'facilities' => [
                ['name' => 'High-Speed Computer & AI Labs', 'icon' => 'bi-laptop'],
                ['name' => 'Advanced Pharmacy Formulation & Analysis Labs', 'icon' => 'bi-capsule'],
                ['name' => 'Central Digital Library with DELNET E-Journals', 'icon' => 'bi-book'],
                ['name' => 'Air-Conditioned Conference & Seminar Rooms', 'icon' => 'bi-building'],
                ['name' => 'Separate Boys and Girls Residential Hostels', 'icon' => 'bi-house-door'],
                ['name' => 'Outdoor Sports Complex (Cricket, Basketball, Volleyball)', 'icon' => 'bi-trophy'],
            ],

            'faqs' => [
                ['q' => 'Where is Bharat Institute of Technology (BIT) situated?', 'a' => 'BIT Meerut is situated on NH-58, Bypass Road, Partapur, Meerut, Uttar Pradesh - 250103, very close to the Partapur RRTS and Expressway interchange.'],
                ['q' => 'What is the highest package at BIT Meerut?', 'a' => 'The highest domestic package offered at BIT Meerut has reached ₹25.00 LPA, with previous international records touching ₹36.00 LPA in IT drives.'],
                ['q' => 'Is BIT Meerut approved by PCI for Pharmacy?', 'a' => 'Yes, both B.Pharm and D.Pharm courses at BIT are approved by the Pharmacy Council of India (PCI) and affiliated with AKTU / BTE Lucknow.'],
                ['q' => 'What is the B.Tech fee at BIT Meerut?', 'a' => 'The annual tuition fee for B.Tech is approximately ₹80,000 to ₹85,000 per year, following the official state fee regulatory committee guidelines.'],
                ['q' => 'Does BIT Meerut offer special scholarships for female candidates?', 'a' => 'Yes, BIT Meerut provides dedicated fee concessions under the Beti Bachao Beti Padhao scheme for meritorious female students.'],
            ],

            'placement_stats' => [
                ['label' => 'Highest Package', 'value' => '₹25.00 LPA', 'year' => '2024'],
                ['label' => 'Average Package', 'value' => '₹3.80 LPA', 'year' => '2024'],
                ['label' => 'Placement Rate',  'value' => '84%',        'year' => '2024'],
            ],

            'recruiters' => [
                'TCS', 'Infosys', 'Wipro', 'Capgemini', 'HCL Technologies', 'Adobe', 'HSBC', 'Dabur', 'Tech Mahindra', 'Cipla', 'Sun Pharma',
            ],

            'scholarships' => [
                [
                    'name' => 'Beti Bachao Beti Padhao Concession',
                    'eligibility' => 'All female candidates admitted to degree programs',
                    'criteria' => 'Female applicant verification',
                    'amount' => null,
                    'amount_label' => 'Special Tuition Fee Waiver',
                    'percentage' => '15% - 25%',
                    'description' => 'Dedicated financial incentive to promote technical education among women.',
                ],
                [
                    'name' => 'UP Post-Matric Scholarship Scheme',
                    'eligibility' => 'Eligible SC/ST/OBC and General EWS students of Uttar Pradesh',
                    'criteria' => 'Family income guidelines prescribed by UP government',
                    'amount' => null,
                    'amount_label' => 'Full/Partial Tuition Fee Reimbursement',
                    'percentage' => 'Up to 100%',
                    'description' => 'Government scholarship scheme directly credited to student accounts.',
                ],
            ],

            'admission_sections' => [
                [
                    'section_key' => 'admission_process',
                    'title' => 'Admission Process at Bharat Institute of Technology',
                    'content' => 'Admissions are conducted through state entrance counseling as well as merit-based institutional seats.',
                    'items' => [
                        'Step 1: Fill out the application form online at bitmeerut.edu.in or visit the Partapur campus.',
                        'Step 2: Submit academic records (10th, 12th, or Graduation) and entrance exam scorecards (JEE Main, CUET, JEECUP).',
                        'Step 3: Verification of documents by the admission committee and allotment of branch.',
                        'Step 4: Deposit the semester fee to confirm admission.',
                    ],
                ],
                [
                    'section_key' => 'documents_required',
                    'title' => 'Required Documents for Admission',
                    'content' => 'The following documents must be submitted during admission verification:',
                    'items' => [
                        'Class 10th Marksheet & Passing Certificate',
                        'Class 12th Marksheet & Passing Certificate',
                        'Entrance Exam Scorecard (JEE Main, CUET, JEECUP)',
                        'Transfer Certificate & Migration Certificate (Original)',
                        'Character Certificate issued by previous institution',
                        'Category & Domicile Certificate (if applicable)',
                        'Aadhaar Card and 6 recent passport-size photographs',
                    ],
                ],
            ],
        ];
    }

    /* ══════════════════════════════════════════════════════════════════════════
     * 6. Translam Institute of Technology and Management (TITM), Meerut
     * ══════════════════════════════════════════════════════════════════════════ */
    private function translamInstituteMeerut(): array
    {
        return [
            'name' => 'Translam Institute of Technology and Management',
            'short_name' => 'TITM Meerut',
            'slug' => 'translam-institute-of-technology-and-management-meerut',
            'logo' => null,
            'banner_image' => null,
            'type' => 'Private',
            'institution_category' => 'College',
            'university' => 'Dr. A.P.J. Abdul Kalam Technical University (AKTU) & BTE Lucknow',
            'website' => 'https://translam.com',
            'state' => 'Uttar Pradesh',
            'city' => 'Meerut',
            'address' => 'NH-34, Mawana Road, Meerut, Uttar Pradesh - 250001',
            'year' => '1987',
            'campus' => '26+ Acres Comprehensive Educational Complex on Mawana Road',
            'approvals' => 'AICTE Approved, Affiliated with AKTU & BTE Lucknow',
            'naac_grade' => 'B',
            'ugc_approved' => true,
            'nirf_rank' => null,
            'nirf_year' => null,
            'entrance_exams' => 'JEE Main, CUET-UG, JEECUP, 10+2 PCM Merit',
            'rating' => 4.0,
            'reviews_count' => 210,
            'highest' => '₹8.50 LPA',
            'average' => '₹3.20 LPA',
            'top_recruiters' => 'Genpact, Tech Mahindra, HCL Technologies, Paytm, Micromax, Mahindra & Mahindra, Havells, Mother Dairy',
            'is_featured' => true,
            'overview' => 'Translam Institute of Technology and Management (TITM), located on Mawana Road (NH-34) in Meerut, is part of the esteemed Translam Group which has pioneered education in Western Uttar Pradesh since 1987. Approved by AICTE and affiliated with Dr. A.P.J. Abdul Kalam Technical University (AKTU) and the Board of Technical Education (BTE) Lucknow, TITM provides affordable, industry-focused technical education in Engineering, Management, and Polytechnic Diplomas. The campus boasts modern engineering workshops, computer labs, library resources, and dedicated placement support.',
            'scholarship_info' => 'Full access to UP State Government fee reimbursement scholarships and merit-based concessions for regional students.',

            'courses' => [
                [
                    'slug' => 'btech',
                    'spec' => 'Computer Science & Engineering',
                    'fee' => 65000.00,
                    'type' => 'per_year',
                    'duration' => '4 Years',
                    'seats' => 60,
                    'exam' => 'JEE Main / 10+2 PCM Merit',
                    'eligibility' => '10+2 with Physics, Mathematics & Chemistry with min 45% aggregate marks',
                    'sem_fee' => 32500.00,
                ],
                [
                    'slug' => 'btech',
                    'spec' => 'Mechanical Engineering',
                    'fee' => 60000.00,
                    'type' => 'per_year',
                    'duration' => '4 Years',
                    'seats' => 60,
                    'exam' => 'JEE Main / 10+2 PCM Merit',
                    'eligibility' => '10+2 with Physics & Mathematics with min 45% marks',
                    'sem_fee' => 30000.00,
                ],
                [
                    'slug' => 'btech',
                    'spec' => 'Civil Engineering',
                    'fee' => 60000.00,
                    'type' => 'per_year',
                    'duration' => '4 Years',
                    'seats' => 60,
                    'exam' => 'JEE Main / 10+2 PCM Merit',
                    'eligibility' => '10+2 with Physics & Mathematics with min 45% marks',
                    'sem_fee' => 30000.00,
                ],
                [
                    'slug' => 'polytechnic',
                    'spec' => 'Diploma in Mechanical Engineering',
                    'fee' => 32000.00,
                    'type' => 'per_year',
                    'duration' => '3 Years',
                    'seats' => 60,
                    'exam' => 'JEECUP / 10th Merit',
                    'eligibility' => '10th pass with Science & Maths with min 35% marks',
                    'sem_fee' => 16000.00,
                ],
                [
                    'slug' => 'polytechnic',
                    'spec' => 'Diploma in Civil Engineering',
                    'fee' => 32000.00,
                    'type' => 'per_year',
                    'duration' => '3 Years',
                    'seats' => 60,
                    'exam' => 'JEECUP / 10th Merit',
                    'eligibility' => '10th pass with Science & Maths with min 35% marks',
                    'sem_fee' => 16000.00,
                ],
                [
                    'slug' => 'polytechnic',
                    'spec' => 'Diploma in Electrical Engineering',
                    'fee' => 32000.00,
                    'type' => 'per_year',
                    'duration' => '3 Years',
                    'seats' => 60,
                    'exam' => 'JEECUP / 10th Merit',
                    'eligibility' => '10th pass with Science & Maths with min 35% marks',
                    'sem_fee' => 16000.00,
                ],
                [
                    'slug' => 'mba',
                    'spec' => 'Marketing & Human Resource Management',
                    'fee' => 60000.00,
                    'type' => 'per_year',
                    'duration' => '2 Years',
                    'seats' => 60,
                    'exam' => 'CAT / MAT / CUET-PG / Graduation Merit',
                    'eligibility' => 'Graduation in any discipline with min 50% aggregate marks',
                    'sem_fee' => 30000.00,
                ],
            ],

            'highlights' => [
                ['title' => 'Established Since 1987', 'value' => 'Longstanding academic heritage in Western Uttar Pradesh', 'icon' => 'bi-award-fill'],
                ['title' => 'Affordable Fee Structure', 'value' => 'Cost-effective professional degrees with installment options', 'icon' => 'bi-cash-coin'],
                ['title' => 'AICTE & BTE Approved', 'value' => 'Fully approved engineering degree and polytechnic diploma programs', 'icon' => 'bi-patch-check-fill'],
                ['title' => 'Sprawling 26-Acre Campus', 'value' => 'Expansive lush green campus on Mawana Road Meerut', 'icon' => 'bi-geo-alt-fill'],
            ],

            'facilities' => [
                ['name' => 'Computer Application & Programming Labs', 'icon' => 'bi-laptop'],
                ['name' => 'Mechanical & Civil Engineering Workshops', 'icon' => 'bi-tools'],
                ['name' => 'Central Library with Digital Reference Section', 'icon' => 'bi-book'],
                ['name' => 'Auditorium & Seminar Hall for Events', 'icon' => 'bi-building'],
                ['name' => 'Hostel Facility with Mess Services', 'icon' => 'bi-house-door'],
                ['name' => 'Playgrounds for Outdoor Sports (Cricket, Volleyball)', 'icon' => 'bi-trophy'],
            ],

            'faqs' => [
                ['q' => 'Where is Translam Institute of Technology and Management located?', 'a' => 'TITM is located on NH-34, Mawana Road, Meerut, Uttar Pradesh - 250001.'],
                ['q' => 'Which courses are offered at Translam Institute?', 'a' => 'TITM offers B.Tech (Computer Science, Mechanical, Civil), MBA, and Polytechnic Diplomas in Mechanical, Civil, and Electrical Engineering.'],
                ['q' => 'Is Translam Institute approved by AICTE?', 'a' => 'Yes, Translam Institute of Technology and Management is approved by AICTE New Delhi and affiliated with AKTU Lucknow and BTE Lucknow.'],
                ['q' => 'What is the fee for Polytechnic Diplomas at Translam?', 'a' => 'The tuition fee for Polytechnic Diploma courses is approximately ₹32,000 per year, conforming to the UP Board of Technical Education norms.'],
                ['q' => 'Are hostel facilities available at Translam?', 'a' => 'Yes, Translam provides residential hostel facilities with mess, Wi-Fi, and 24/7 security for outstation students.'],
            ],

            'placement_stats' => [
                ['label' => 'Highest Package', 'value' => '₹8.50 LPA', 'year' => '2024'],
                ['label' => 'Average Package', 'value' => '₹3.20 LPA', 'year' => '2024'],
                ['label' => 'Placement Rate',  'value' => '78%',       'year' => '2024'],
            ],

            'recruiters' => [
                'Genpact', 'Tech Mahindra', 'HCL Technologies', 'Paytm', 'Micromax', 'Mahindra & Mahindra', 'Havells', 'Mother Dairy',
            ],

            'scholarships' => [
                [
                    'name' => 'UP State Social Welfare Fee Reimbursement',
                    'eligibility' => 'Eligible SC/ST/OBC and General EWS students of Uttar Pradesh',
                    'criteria' => 'Family income guidelines as prescribed by the UP Government',
                    'amount' => null,
                    'amount_label' => 'Full/Partial Tuition Fee Waiver',
                    'percentage' => 'Up to 100%',
                    'description' => 'Direct scholarship transfer scheme provided by the state government.',
                ],
                [
                    'name' => 'Merit & Regional Concession',
                    'eligibility' => 'Students scoring 75%+ in 10th or 12th board exams',
                    'criteria' => 'Marksheet verification during admission',
                    'amount' => null,
                    'amount_label' => '10% - 20% Tuition Fee Waiver',
                    'percentage' => 'Up to 20%',
                    'description' => 'Tuition incentive granted by the Translam Educational Trust.',
                ],
            ],

            'admission_sections' => [
                [
                    'section_key' => 'admission_process',
                    'title' => 'Admission Process at Translam Institute of Technology',
                    'content' => 'Admissions are conducted through state entrance exams (JEE Main, JEECUP, CUET) and direct merit allocation.',
                    'items' => [
                        'Step 1: Obtain the admission form from the Mawana Road campus or online via translam.com.',
                        'Step 2: Submit academic records and entrance examination scorecards.',
                        'Step 3: Document verification and counseling with admission officers.',
                        'Step 4: Deposit confirmation fees and complete enrollment.',
                    ],
                ],
                [
                    'section_key' => 'documents_required',
                    'title' => 'Required Documents for Admission',
                    'content' => 'Submit original and photocopies of the following credentials:',
                    'items' => [
                        'Class 10th Marksheet and Passing Certificate',
                        'Class 12th Marksheet and Passing Certificate (for B.Tech / MBA)',
                        'Entrance Exam Scorecard (JEECUP, JEE Main, CUET)',
                        'Transfer Certificate & Migration Certificate',
                        'Character Certificate from previous institution',
                        'Aadhaar Card and 5 recent passport-size photographs',
                    ],
                ],
            ],
        ];
    }

    /* ══════════════════════════════════════════════════════════════════════════
     * DATABASE SEEDING ENGINE & INSERTION HELPERS
     * ══════════════════════════════════════════════════════════════════════════ */

    /**
     * Seed a single college with all relational child tables.
     *
     * @param  array<string, mixed>  $def
     */
    private function seedSingleCollege(array $def): void
    {
        $now = now();

        $stateId = (int) DB::table('states')->where('name', $def['state'])->value('id');
        if (! $stateId) {
            $stateId = (int) DB::table('states')->insertGetId([
                'name' => $def['state'],
                'slug' => Str::slug($def['state']),
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $cityId = (int) DB::table('cities')
            ->where('state_id', $stateId)
            ->where('name', $def['city'])
            ->value('id');
        if (! $cityId) {
            $cityId = (int) DB::table('cities')->insertGetId([
                'state_id' => $stateId,
                'name' => $def['city'],
                'slug' => Str::slug($def['city']),
                'is_popular' => false,
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $parentCollegeId = null;
        if (! empty($def['parent_college_slug'])) {
            $parentCollegeId = DB::table('colleges')
                ->where('slug', $def['parent_college_slug'])
                ->value('id');
        }

        $payload = $this->buildBasePayload($def, $stateId, $cityId, $parentCollegeId ? (int) $parentCollegeId : null);
        $payload['updated_at'] = $now;

        $existing = DB::table('colleges')->where('slug', $def['slug'])->first();
        if ($existing) {
            // Safe rerun: preserve existing college details, IDs, uploaded images and child records.
            // Only fill image fields when the database field is currently empty.
            $updates = [];
            if (empty($existing->logo) && ! empty($def['logo'] ?? null)) {
                $updates['logo'] = $def['logo'];
            }
            if (empty($existing->banner_image) && ! empty($def['banner_image'] ?? null)) {
                $updates['banner_image'] = $def['banner_image'];
            }
            if ($def['slug'] === 'forte-institute-of-technology-meerut' && $existing->name === 'Forte Institute of Technology') {
                $updates['name'] = $def['name'];
                $updates['short_name'] = $def['short_name'];
                $updates['seo_title'] = $payload['seo_title'];
                $updates['seo_description'] = $payload['seo_description'];
            }
            if ($updates !== []) {
                $updates['updated_at'] = $now;
                DB::table('colleges')->where('id', $existing->id)->update($updates);
            }

            return;
        }

        $payload['created_at'] = $now;
        $collegeId = (int) DB::table('colleges')->insertGetId($payload);
        if (Schema::hasColumn('colleges', 'sort_order')) {
            DB::table('colleges')->where('id', $collegeId)->update(['sort_order' => $collegeId]);
        }

        $this->insertCollegeCourses($collegeId, $def['courses']);
        $this->insertCollegeHighlights($collegeId, $def['highlights'] ?? []);
        $this->insertCollegeAccreditations($collegeId, $def['accreditations'] ?? []);
        $this->insertCollegeFacilities($collegeId, $def['facilities'] ?? []);
        $this->insertCollegeFaqs($collegeId, $def['faqs'] ?? []);
        $this->insertCollegePlacementStats($collegeId, $def['placement_stats'] ?? []);
        $this->insertCollegeRecruiters($collegeId, $def['recruiters'] ?? []);
        $this->insertCollegeScholarships($collegeId, $def['scholarships'] ?? []);
        $this->insertCollegeAdmissionSections($collegeId, $def['admission_sections'] ?? []);
        $this->insertCollegeQuickFacts($collegeId, $def);
    }

    /**
     * Insert courses, specializations, and fee details.
     *
     * @param  array<int, array<string, mixed>>  $courses
     */
    private function insertCollegeCourses(int $collegeId, array $courses): void
    {
        $now = now();

        foreach ($courses as $idx => $c) {
            $courseId = $this->courseIds[$c['slug']] ?? null;
            if (! $courseId) {
                $courseId = DB::table('courses')->where('slug', $c['slug'])->value('id');
                if (! $courseId) {
                    continue;
                }
                $this->courseIds[$c['slug']] = (int) $courseId;
            }

            $specKey = $c['slug'].'|'.$c['spec'];
            $specId = $this->specializationIds[$specKey] ?? null;

            if (! $specId && Schema::hasTable('specializations')) {
                $existingSpec = DB::table('specializations')
                    ->where('course_id', $courseId)
                    ->where('name', $c['spec'])
                    ->first();

                if ($existingSpec) {
                    $specId = (int) $existingSpec->id;
                } else {
                    $specId = (int) DB::table('specializations')->insertGetId([
                        'course_id' => $courseId,
                        'name' => $c['spec'],
                        'slug' => Str::slug($c['spec']).'-'.uniqid(),
                        'status' => true,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
                $this->specializationIds[$specKey] = $specId;
            }

            DB::table('college_courses')->insert([
                'college_id' => $collegeId,
                'course_id' => $courseId,
                'specialization' => $c['spec'],
                'specialization_id' => $specId,
                'fee_amount' => $c['fee'],
                'fee_type' => $c['type'] ?? 'per_year',
                'eligibility' => $c['eligibility'],
                'academic_session' => '2025-2026',
                'duration' => $c['duration'] ?? '3 Years',
                'seats' => $c['seats'] ?? 60,
                'entrance_exam' => $c['exam'] ?? 'Merit / Entrance Test',
                'application_url' => null,
                'brochure' => null,
                'sort_order' => $idx + 1,
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    /**
     * Insert highlights.
     *
     * @param  array<int, array<string, mixed>>  $items
     */
    private function insertCollegeHighlights(int $collegeId, array $items): void
    {
        if (! Schema::hasTable('college_highlights')) {
            return;
        }

        $now = now();
        foreach ($items as $i => $h) {
            DB::table('college_highlights')->insert([
                'college_id' => $collegeId,
                'title' => $h['title'],
                'value' => $h['value'],
                'icon' => $h['icon'] ?? 'bi-patch-check-fill',
                'sort_order' => $i + 1,
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    /**
     * Insert accreditations & rankings.
     *
     * @param  array<int, array<string, mixed>>  $items
     */
    private function insertCollegeAccreditations(int $collegeId, array $items): void
    {
        if (! Schema::hasTable('college_accreditations')) {
            return;
        }

        $now = now();
        foreach ($items as $i => $acc) {
            DB::table('college_accreditations')->insert([
                'college_id' => $collegeId,
                'authority' => $acc['authority'],
                'accreditation' => $acc['accreditation'],
                'grade' => $acc['grade'] ?? null,
                'rank' => $acc['rank'] ?? null,
                'year' => $acc['year'] ?? null,
                'description' => $acc['description'] ?? null,
                'certificate_image' => null,
                'sort_order' => $i + 1,
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    /**
     * Insert facilities.
     *
     * @param  array<int, array<string, mixed>>  $items
     */
    private function insertCollegeFacilities(int $collegeId, array $items): void
    {
        if (! Schema::hasTable('college_facilities')) {
            return;
        }

        $now = now();
        foreach ($items as $i => $f) {
            DB::table('college_facilities')->insert([
                'college_id' => $collegeId,
                'name' => $f['name'],
                'icon' => $f['icon'] ?? 'bi-building',
                'sort_order' => $i + 1,
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    /**
     * Insert FAQs.
     *
     * @param  array<int, array<string, mixed>>  $items
     */
    private function insertCollegeFaqs(int $collegeId, array $items): void
    {
        if (! Schema::hasTable('college_faqs')) {
            return;
        }

        $now = now();
        foreach ($items as $i => $f) {
            DB::table('college_faqs')->insert([
                'college_id' => $collegeId,
                'question' => $f['q'],
                'answer' => $f['a'],
                'sort_order' => $i + 1,
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    /**
     * Insert placement stats.
     *
     * @param  array<int, array<string, mixed>>  $items
     */
    private function insertCollegePlacementStats(int $collegeId, array $items): void
    {
        if (! Schema::hasTable('college_placement_stats')) {
            return;
        }

        $now = now();
        foreach ($items as $i => $stat) {
            DB::table('college_placement_stats')->insert([
                'college_id' => $collegeId,
                'label' => $stat['label'],
                'value' => $stat['value'],
                'year' => $stat['year'] ?? '2024',
                'course' => null,
                'description' => null,
                'sort_order' => $i + 1,
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    /**
     * Insert recruiters.
     *
     * @param  array<int, string>  $names
     */
    private function insertCollegeRecruiters(int $collegeId, array $names): void
    {
        if (! Schema::hasTable('college_recruiters')) {
            return;
        }

        $now = now();
        foreach ($names as $i => $name) {
            DB::table('college_recruiters')->insert([
                'college_id' => $collegeId,
                'name' => $name,
                'logo' => null,
                'description' => $name.' recruitment drive.',
                'sort_order' => $i + 1,
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    /**
     * Insert scholarships.
     *
     * @param  array<int, array<string, mixed>>  $items
     */
    private function insertCollegeScholarships(int $collegeId, array $items): void
    {
        if (! Schema::hasTable('college_scholarships')) {
            return;
        }

        $now = now();
        foreach ($items as $i => $s) {
            $rawAmount = $s['amount'] ?? null;
            $numericAmount = is_numeric($rawAmount) ? (float) $rawAmount : null;

            DB::table('college_scholarships')->insert([
                'college_id' => $collegeId,
                'name' => $s['name'],
                'eligibility' => $s['eligibility'] ?? ($s['criteria'] ?? 'Merit / Category criteria'),
                'criteria' => $s['criteria'] ?? null,
                'amount' => $numericAmount,
                'amount_label' => $s['amount_label'] ?? (is_string($rawAmount) ? $rawAmount : null),
                'percentage' => $s['percentage'] ?? null,
                'description' => $s['description'] ?? ($s['criteria'] ?? null),
                'sort_order' => $i + 1,
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    /**
     * Insert admission sections.
     *
     * @param  array<int, array<string, mixed>>  $items
     */
    private function insertCollegeAdmissionSections(int $collegeId, array $items): void
    {
        if (! Schema::hasTable('college_admission_sections')) {
            return;
        }

        $now = now();
        foreach ($items as $i => $sec) {
            DB::table('college_admission_sections')->insert([
                'college_id' => $collegeId,
                'section_key' => $sec['section_key'],
                'title' => $sec['title'],
                'content' => $sec['content'],
                'items' => json_encode($sec['items']),
                'sort_order' => $i + 1,
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    /**
     * Insert quick facts.
     *
     * @param  array<string, mixed>  $def
     */
    private function insertCollegeQuickFacts(int $collegeId, array $def): void
    {
        if (! Schema::hasTable('college_quick_facts')) {
            return;
        }

        $now = now();
        $isOnline = ($def['college_mode'] ?? 'regular') === 'online';
        $facts = [
            ['parameter' => 'Type of Institution', 'value' => ($def['type'] ?? 'Private').' College / Institute', 'icon' => 'building'],
            ['parameter' => 'Year of Establishment', 'value' => (string) $def['year'], 'icon' => 'calendar'],
            ['parameter' => 'Statutory Approvals', 'value' => $def['approvals'], 'icon' => 'shield-check'],
            ['parameter' => 'NAAC Grade', 'value' => 'Grade '.($def['naac_grade'] ?? 'B+'), 'icon' => 'patch-check-fill'],
            ['parameter' => 'Mode of Education', 'value' => $isOnline ? 'Online Degree Program' : 'Regular Full-Time Campus Degree', 'icon' => 'mortarboard'],
            ['parameter' => 'Campus Area', 'value' => $def['campus'], 'icon' => 'geo-alt'],
            ['parameter' => 'Highest Package', 'value' => $def['highest'], 'icon' => 'briefcase'],
            ['parameter' => 'Average Package', 'value' => $def['average'], 'icon' => 'cash-coin'],
            ['parameter' => 'Hostel Facility', 'value' => $isOnline ? 'Not Applicable (Online)' : 'Separate Boys & Girls Hostels Available', 'icon' => 'house'],
            ['parameter' => 'Location', 'value' => $def['city'].', '.$def['state'], 'icon' => 'pin-map'],
        ];

        foreach ($facts as $idx => $fact) {
            DB::table('college_quick_facts')->insert([
                'college_id' => $collegeId,
                'parameter' => $fact['parameter'],
                'value' => $fact['value'],
                'icon' => $fact['icon'],
                'sort_order' => $idx + 1,
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    /**
     * Build base college payload.
     *
     * @param  array<string, mixed>  $d
     * @return array<string, mixed>
     */
    private function buildBasePayload(array $d, int $stateId, int $cityId, ?int $parentCollegeId): array
    {
        $isOnline = ($d['college_mode'] ?? 'regular') === 'online';
        $fees = array_column($d['courses'], 'fee');
        $minFee = ! empty($fees) ? min($fees) : 40000;
        $maxFee = ! empty($fees) ? max($fees) : 150000;

        $payload = [
            'parent_college_id' => $parentCollegeId,
            'name' => $d['name'],
            'short_name' => $d['short_name'],
            'slug' => $d['slug'],
            'logo' => $d['logo'] ?? null,
            'banner_image' => $d['banner_image'] ?? null,
            'college_mode' => $d['college_mode'] ?? 'regular',
            'college_type' => $d['type'] ?? 'Private',
            'institution_category' => $d['institution_category'] ?? 'College',
            'university_name' => $d['university'],
            'website' => $d['website'],
            'state_id' => $stateId ?: null,
            'city_id' => $cityId ?: null,
            'address' => $d['address'],
            'established_year' => $d['year'],
            'campus_size' => $d['campus'],
            'approvals' => $d['approvals'],
            'naac_grade' => $d['naac_grade'],
            'ugc_approved' => $d['ugc_approved'],
            'nirf_rank' => $d['nirf_rank'] ?? null,
            'nirf_year' => $d['nirf_year'] ?? null,
            'entrance_exams' => $d['entrance_exams'] ?? 'JEE Main / CUET / Merit',
            'rating' => $d['rating'],
            'reviews_count' => $d['reviews_count'],
            'highest_package' => $d['highest'],
            'average_package' => $d['average'],
            'has_boys_hostel' => ! $isOnline,
            'has_girls_hostel' => ! $isOnline,
            'overview' => $d['overview'],
            'admission_process' => null,
            'scholarship_info' => $d['scholarship_info'],
            'sample_certificate_image' => null,
            'brochure_pdf' => null,
            'is_featured' => $d['is_featured'] ?? false,
            'status' => true,
            'seo_title' => $d['name'].' — Admission, Courses, Fees, Cutoff & Placements | GrowPec',
            'seo_description' => 'Get authentic admission details, fees, courses, ranking, scholarships, and placements for '.$d['name'].' on GrowPec.',
        ];

        if (Schema::hasColumn('colleges', 'exam_mode')) {
            $payload['exam_mode'] = $isOnline ? 'Online Proctored Remote Semester Examinations' : 'Offline Semester Examinations';
        }
        if (Schema::hasColumn('colleges', 'learning_mode')) {
            $payload['learning_mode'] = $isOnline ? '100% Online + LMS Portal + Live Interactive Classes' : 'Full-Time On-Campus Regular Degree';
        }
        if (Schema::hasColumn('colleges', 'emi_available')) {
            $payload['emi_available'] = true;
        }
        if (Schema::hasColumn('colleges', 'emi_starts_at')) {
            $payload['emi_starts_at'] = 6500.00;
        }
        if (Schema::hasColumn('colleges', 'min_fees')) {
            $payload['min_fees'] = $minFee;
        }
        if (Schema::hasColumn('colleges', 'max_fees')) {
            $payload['max_fees'] = $maxFee;
        }
        if (Schema::hasColumn('colleges', 'facilities')) {
            $payload['facilities'] = json_encode(array_column($d['facilities'] ?? [], 'name'));
        }
        if (Schema::hasColumn('colleges', 'highlights')) {
            $payload['highlights'] = json_encode($d['highlights'] ?? []);
        }

        return $payload;
    }
}
