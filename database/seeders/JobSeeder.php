<?php

namespace Database\Seeders;

use App\Models\Job;
use Illuminate\Database\Seeder;

class JobSeeder extends Seeder
{
    public function run(): void
    {
        $jobs = [
            [
                'title' => 'Senior Product Engineer',
                'department' => 'Engineering',
                'location' => 'Hybrid - Nairobi',
                'employment_type' => 'Full-time',
                'experience_level' => '5+ years',
                'salary_range' => 'KES 450k - 550k',
                'is_remote' => true,
                'application_email' => 'careers@belfortech.dev',
                'summary' => 'Lead cross-functional squads building ERP, POS, and AI platforms for our clients.',
                'responsibilities' => [
                    'Own technical delivery for feature squads.',
                    'Collaborate with designers & PMs to scope solutions.',
                    'Mentor mid-level engineers and drive code reviews.',
                ],
                'requirements' => [
                    'Proficiency in Laravel or Node.js and modern JS frameworks.',
                    'Experience scaling multi-tenant platforms.',
                    'Strong communication and leadership skills.',
                ],
                'benefits' => [
                    'Remote-first culture with equipment stipend.',
                    'Comprehensive medical cover.',
                    'Education budget & conference support.',
                ],
                'status' => 'open',
            ],
            [
                'title' => 'Product Designer',
                'department' => 'Design',
                'location' => 'Remote - GMT +3',
                'employment_type' => 'Contract',
                'experience_level' => '3+ years',
                'summary' => 'Design user-centric experiences for HRTech and fintech products.',
                'application_email' => 'careers@belfortech.dev',
                'responsibilities' => [
                    'Run discovery workshops with clients.',
                    'Deliver research-backed wireframes & prototypes.',
                    'Partner with engineering to ship polished UI.',
                ],
                'requirements' => [
                    'Portfolio showcasing complex SaaS products.',
                    'Fluency with Figma and design systems.',
                    'Experience with user research and testing.',
                ],
                'benefits' => [
                    'Flexible schedule.',
                    'Opportunity to work on global products.',
                ],
                'status' => 'open',
            ],
            [
                'title' => 'Implementation Specialist',
                'department' => 'Delivery',
                'location' => 'Onsite - Client visits across Kenya',
                'employment_type' => 'Full-time',
                'experience_level' => '4+ years',
                'summary' => 'Deploy ERP/POS solutions and guide enterprise clients through go-live.',
                'application_email' => 'careers@belfortech.dev',
                'responsibilities' => [
                    'Configure modules based on client requirements.',
                    'Train client teams and create playbooks.',
                    'Coordinate with support for post-launch success.',
                ],
                'requirements' => [
                    'Hands-on ERP or POS deployment experience.',
                    'Project management certifications are a plus.',
                    'Excellent stakeholder communication.',
                ],
                'benefits' => [
                    'Travel allowance & insurance.',
                    'Growth path into Delivery Lead roles.',
                ],
                'status' => 'open',
            ],
        ];

        foreach ($jobs as $job) {
            Job::updateOrCreate(['title' => $job['title']], $job);
        }
    }
}
