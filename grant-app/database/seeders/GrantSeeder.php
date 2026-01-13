<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Grant;

class GrantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $grants = [
            [
                'title' => 'Technology Innovation Grant',
                'description' => 'Funding for businesses developing innovative technology solutions.',
                'type' => 'research',
                'amount' => 100000.00,
                'requirements' => 'Product demo, market analysis, technical documentation, team qualifications',
                'deadline' => '2026-09-30',
                'is_active' => true,
            ],
            [
                'title' => 'Student Excellence Scholarship',
                'description' => 'Merit-based scholarship for outstanding students pursuing higher education.',
                'type' => 'education',
                'amount' => 10000.00,
                'requirements' => 'Academic transcripts, recommendation letters, personal statement, proof of enrollment',
                'deadline' => '2026-03-31',
                'is_active' => true,
            ],
            [
                'title' => 'Community Leadership Scholarship',
                'description' => 'Scholarship for students demonstrating strong community leadership and service.',
                'type' => 'education',
                'amount' => 7500.00,
                'requirements' => 'Service documentation, leadership references, essay on community impact, transcripts',
                'deadline' => '2026-04-15',
                'is_active' => true,
            ],
            [
                'title' => 'Community Development Grant',
                'description' => 'Financial support for community projects and initiatives.',
                'type' => 'community',
                'amount' => 25000.00,
                'requirements' => 'Project proposal, budget, community impact assessment, timeline',
                'deadline' => '2026-06-30',
                'is_active' => true,
            ],
            [
                'title' => 'Housing Assistance Program',
                'description' => 'Financial support for individuals and families facing housing insecurity.',
                'type' => 'community',
                'amount' => 5000.00,
                'requirements' => 'Income documentation, housing status verification, personal budget, references',
                'deadline' => '2026-11-30',
                'is_active' => true,
            ],
            [
                'title' => 'Medical Research Grant',
                'description' => 'Funding for innovative medical research projects.',
                'type' => 'research',
                'amount' => 50000.00,
                'requirements' => 'Research proposal, methodology, ethical approval, team qualifications',
                'deadline' => '2026-08-31',
                'is_active' => true,
            ],
        ];

        foreach ($grants as $grant) {
            Grant::create($grant);
        }
    }
}
