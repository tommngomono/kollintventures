<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Skill;

class SkillsSeeder extends Seeder
{
    /**
     * Run the database seeder.
     */
    public function run(): void
    {
        $skills = [
            // Technical Skills
            ['name' => 'Web Development', 'category' => 'technical', 'description' => 'Building web applications and websites'],
            ['name' => 'Mobile Development', 'category' => 'technical', 'description' => 'Creating mobile applications for iOS and Android'],
            ['name' => 'Data Science', 'category' => 'technical', 'description' => 'Analyzing and interpreting complex data'],
            ['name' => 'Machine Learning', 'category' => 'technical', 'description' => 'Building AI and ML models'],
            ['name' => 'Cloud Computing', 'category' => 'technical', 'description' => 'Working with cloud platforms like AWS, Azure, GCP'],
            ['name' => 'DevOps', 'category' => 'technical', 'description' => 'Managing deployment and infrastructure'],
            ['name' => 'Cybersecurity', 'category' => 'technical', 'description' => 'Protecting systems and data from threats'],
            ['name' => 'Blockchain', 'category' => 'technical', 'description' => 'Developing blockchain and cryptocurrency solutions'],

            // Business Skills
            ['name' => 'Business Strategy', 'category' => 'business', 'description' => 'Developing and executing business strategies'],
            ['name' => 'Financial Planning', 'category' => 'business', 'description' => 'Managing finances and creating financial models'],
            ['name' => 'Project Management', 'category' => 'business', 'description' => 'Leading and managing projects effectively'],
            ['name' => 'Sales', 'category' => 'business', 'description' => 'Selling products and services to customers'],
            ['name' => 'Business Development', 'category' => 'business', 'description' => 'Growing business through partnerships and opportunities'],
            ['name' => 'Operations Management', 'category' => 'business', 'description' => 'Managing day-to-day business operations'],
            ['name' => 'Legal & Compliance', 'category' => 'business', 'description' => 'Understanding legal requirements and compliance'],

            // Design Skills
            ['name' => 'UI/UX Design', 'category' => 'design', 'description' => 'Designing user interfaces and experiences'],
            ['name' => 'Graphic Design', 'category' => 'design', 'description' => 'Creating visual designs and graphics'],
            ['name' => 'Product Design', 'category' => 'design', 'description' => 'Designing physical and digital products'],
            ['name' => 'Brand Design', 'category' => 'design', 'description' => 'Creating brand identity and visual systems'],

            // Marketing Skills
            ['name' => 'Digital Marketing', 'category' => 'marketing', 'description' => 'Marketing through digital channels'],
            ['name' => 'Content Marketing', 'category' => 'marketing', 'description' => 'Creating and distributing valuable content'],
            ['name' => 'Social Media Marketing', 'category' => 'marketing', 'description' => 'Marketing through social media platforms'],
            ['name' => 'SEO/SEM', 'category' => 'marketing', 'description' => 'Search engine optimization and marketing'],
            ['name' => 'Email Marketing', 'category' => 'marketing', 'description' => 'Marketing through email campaigns'],
            ['name' => 'Public Relations', 'category' => 'marketing', 'description' => 'Managing public image and communications'],

            // Other Skills
            ['name' => 'Research & Analysis', 'category' => 'other', 'description' => 'Conducting research and analyzing information'],
            ['name' => 'Writing & Communication', 'category' => 'other', 'description' => 'Effective written and verbal communication'],
            ['name' => 'Customer Service', 'category' => 'other', 'description' => 'Providing excellent customer support'],
            ['name' => 'Human Resources', 'category' => 'other', 'description' => 'Managing people and organizational culture'],
        ];

        foreach ($skills as $skill) {
            Skill::updateOrCreate(
                ['name' => $skill['name']],
                $skill
            );
        }
    }
}
