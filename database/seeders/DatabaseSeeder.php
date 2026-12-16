<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $adminPassword = config('portfolio.admin_password');

        if ($adminPassword) {
            User::firstOrCreate(
                ['email' => config('portfolio.admin_email')],
                ['name' => 'MANYI-JI BIH FRU', 'password' => Hash::make($adminPassword)]
            );
        }

        $settings = [
            'brand' => 'MaryDev',
            'full_name' => 'MANYI-JI BIH FRU',
            'headline' => 'Computer Software Engineer | Full-Stack Web Developer | Customer Support Specialist | Copywriter',
            'location' => 'Bamenda, Cameroon',
            'email' => 'bihmary966@gmail.com',
            'phone' => '+237 670 791 391',
            'whatsapp' => '+237670791391',
            'linkedin' => 'https://linkedin.com/in/mary-bih',
            'github' => '',
            'availability' => '1',
            'hero_title' => 'Building Digital Solutions. Creating Better Experiences.',
            'hero_intro' => 'I’m a Computer Software Engineering graduate with a Bachelor’s degree, awarded Second Class Upper Division in 2026. I bring 3 years of reported web development experience, 2 years of reported e-commerce development experience and 2 years of reported copywriting experience. As a full-stack web developer, customer support specialist and copywriter, I build practical digital solutions, solve technical problems and help businesses grow through reliable technology and clear communication.',
            'about' => "My name is MANYI-JI BIH FRU, and I am a Computer Software Engineering graduate of the National Polytechnic Institute, Bamenda, Cameroon. I earned a Bachelor’s degree in Computer Software Engineering in 2026, graduating with Second Class Upper Division.\n\nI am a technology-driven professional with practical experience in frontend and backend development, e-commerce website development, customer support, copywriting, IT support and digital administration. My technical background includes full-stack web development, database fundamentals, web application development and software project work.\n\nI build digital solutions, solve technical problems, communicate effectively and contribute to business growth. I am interested in opportunities where I can combine technology, communication, creativity and problem-solving to create useful, reliable experiences for users and organisations.",
            'profile_photo' => file_exists(storage_path('app/public/profile/profile-photo.jpeg')) ? 'profile/profile-photo.jpeg' : '',
            'cv_path' => file_exists(storage_path('app/public/cv/marydev-cv.pdf')) ? 'cv/marydev-cv.pdf' : '',
        ];
        foreach ($settings as $key => $value) {
            Setting::put($key, $value);
        }

        $skills = [
            'Web Development' => ['HTML', 'CSS', 'JavaScript', 'React', 'PHP', 'Laravel', 'Node.js', 'Responsive Web Design', 'Frontend Development', 'Backend Development', 'Web Applications', 'E-commerce Development'],
            'Databases and Development Tools' => ['MySQL', 'SQLite fundamentals', 'Git', 'GitHub', 'Postman', 'Figma', 'Cloud Hosting Platforms'],
            'Customer Support and Administration' => ['Customer Communication', 'User Assistance', 'Email and Chat Support Fundamentals', 'Customer Enquiry Handling', 'Issue Clarification', 'Data Entry', 'Digital Filing', 'Record Organisation', 'Website Administration', 'E-commerce Order Management', 'Microsoft Office', 'Basic Hardware and Software Troubleshooting'],
            'Writing and Communication' => ['Copywriting', 'Content Creation', 'Proofreading', 'Editing', 'Professional Written Communication', 'Customer-Facing Content', 'Technical Communication'],
            'Professional Strengths' => ['Problem-Solving', 'Time Management', 'Attention to Detail', 'Adaptability', 'Communication', 'User-Focused Thinking'],
        ];
        foreach ($skills as $category => $names) {
            foreach ($names as $i => $name) {
                Skill::firstOrCreate(['category' => $category, 'name' => $name], ['sort_order' => $i]);
            }
        }

        $experiences = [
            ['COPYWRITING', 'Independent Projects', '2 years of reported experience', "Create and refine written content for digital platforms.\nAdapt writing styles for different audiences and purposes.\nPrepare informational, promotional and customer-facing content.\nEdit and proofread content for grammar, clarity and consistency."],
            ['INTERN, CUSTOMER SUPPORT AND SOFTWARE DEVELOPMENT', 'SEED (Skill Empowerment and Enhancement through Digitalization)', '2025', "Supported user-assistance activities.\nContributed to software project work.\nParticipated in work involving a bus booking system and an offline system concept for small businesses.\nGained practical exposure to software workflows and user-focused problem-solving."],
            ['IT SUPPORT AND ADMINISTRATION INTERN', 'Zenara Technology Arts and Design (ZTAD), Bamenda', 'July 2024 – September 2024', "Assisted users with hardware and software issues.\nHelped users with office applications.\nAssisted with database records and digital filing.\nOrganised documentation and supported day-to-day IT activities."],
        ];
        foreach ($experiences as $i => [$title,$organization,$period,$responsibilities]) {
            Experience::firstOrCreate(compact('title', 'organization', 'period'), compact('responsibilities') + ['sort_order' => $i]);
        }

        $projects = [
            ['TrustVerifySMS', 'Digital Services and SMS Verification Platform', 'A digital services platform focused on SMS verification and related online services.', '', '', '', '', 1],
            ['E-commerce Website Projects', 'Web Development', 'Practical e-commerce website development experience involving product listings, shopping cart functionality, customer accounts, order management and administrative dashboards.', '', 'React, Laravel', '', '', 2],
            ['Bus Booking System', 'Software Development', 'A software project I contributed to during my 2025 SEED internship, designed to support bus-booking activities.', '', '', '', '', 3],
            ['Offline System for Small Businesses', 'Software Development', 'An offline software concept intended to help small businesses manage their daily operations.', '', '', '', '', 4],
            ['Web-Based Event Management System', 'Academic Project | 2024', 'An academic web application concept featuring authentication, event registration and notifications.', '', 'HTML, CSS, JavaScript', '', '', 5],
        ];
        foreach ($projects as [$title,$category,$description,$contribution,$technologies,$live,$github,$order]) {
            Project::firstOrCreate(['title' => $title], compact('category', 'description', 'contribution', 'technologies') + ['live_url' => $live, 'github_url' => $github, 'visible' => true, 'sort_order' => $order]);
        }

        $education = [
            ['BACHELOR’S DEGREE IN COMPUTER SOFTWARE ENGINEERING', 'National Polytechnic Institute, Bamenda, Cameroon', '2026', 'Classification: Second Class Upper Division. Status: Graduated.'],
            ['ADVANCED LEVEL CERTIFICATE, SCIENCE', 'Progressive Comprehensive High School', '2020 – 2023', ''],
        ];
        foreach ($education as $i => [$title,$institution,$period,$details]) {
            Education::firstOrCreate(compact('title', 'institution', 'period'), compact('details') + ['sort_order' => $i]);
        }

        $services = [
            ['Web Development', 'Business Website Development', 'Professional responsive websites for businesses and personal brands.'],
            ['Web Development', 'E-commerce Website Development', 'Online stores with product, customer and order-management workflows.'],
            ['Web Development', 'Frontend Development', 'Clean, responsive user interfaces using modern web technologies.'],
            ['Web Development', 'Backend Development', 'Application logic, databases and secure web application features.'],
            ['Web Development', 'Web Application Development', 'Practical web applications designed around real business needs.'],
            ['Web Development', 'Website Maintenance', 'Content updates, technical improvements and ongoing website care.'],
            ['Writing Services', 'Copywriting', 'Clear and persuasive content for digital platforms and businesses.'],
            ['Writing Services', 'Website Content Writing', 'Readable, professional website copy tailored to your audience.'],
            ['Writing Services', 'Content Editing and Proofreading', 'Editing for grammar, clarity, consistency and professional presentation.'],
            ['Writing Services', 'Promotional Content', 'Customer-facing content for campaigns, products and services.'],
            ['Digital Support Services', 'Customer Support', 'Patient, clear assistance for customer enquiries and issues.'],
            ['Digital Support Services', 'Virtual Assistance', 'Reliable remote support for digital and administrative tasks.'],
            ['Digital Support Services', 'E-commerce Support', 'Order, product and customer-support assistance for online stores.'],
            ['Digital Support Services', 'Data Entry and Digital Administration', 'Accurate data entry, filing, records and digital organisation.'],
            ['Digital Support Services', 'Basic Technical Support', 'Help with everyday hardware, software and office-application issues.'],
        ];
        foreach ($services as $i => [$category,$title,$description]) {
            Service::firstOrCreate(compact('category', 'title'), compact('description') + ['sort_order' => $i]);
        }

        Activity::firstOrCreate(['type' => 'volunteer', 'title' => 'VOLUNTEER COMPUTER LITERACY TUTOR'], [
            'period' => '2023 – Present',
            'description' => "Teach secondary school students basic computer skills.\nExplain internet safety.\nIntroduce students to computer concepts.\nGuide learners through practical computer exercises.",
            'sort_order' => 1,
        ]);
        Activity::firstOrCreate(['type' => 'achievement', 'title' => 'Best Group Presentation'], [
            'period' => '2024–2026',
            'description' => '',
            'sort_order' => 1,
        ]);
    }
}
