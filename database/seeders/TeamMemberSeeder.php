<?php

namespace Database\Seeders;

use App\Models\TeamMember;
use Illuminate\Database\Seeder;

class TeamMemberSeeder extends Seeder
{
    public function run(): void
    {
        $team = [
            [
                'name' => 'Sara Khan',
                'role' => 'Lead Bridal Makeup Specialist',
                'bio' => 'With over 8 years of luxury bridal experience, Sara specializes in creating timeless, high-definition makeup transformations.',
            ],
            [
                'name' => 'Dr. Amna Bilal',
                'role' => 'Senior Aesthetic Consultant',
                'bio' => 'A registered clinical expert dedicated to safe, advanced, non-invasive skincare and advanced clinic therapies.',
            ],
            [
                'name' => 'Zainab Ahmed',
                'role' => 'Master Hair & Color Stylist',
                'bio' => 'Expert in premium hair transformations, customized balayage extensions, and intensive structural hair repair treatments.',
            ],
        ];

        foreach ($team as $member) {
            TeamMember::create($member);
        }
    }
}
