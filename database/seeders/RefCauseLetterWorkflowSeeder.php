<?php

namespace Database\Seeders;

use App\Models\SupportDocument\RefCauseLetterWorkflow;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

class RefCauseLetterWorkflowSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $baseSteps = [
            ['step_order' => 1, 'role' => 'pemilik_vessel'],
            ['step_order' => 2, 'role' => 'fa_d'],
            ['step_order' => 3, 'role' => 'kdp'],
            ['step_order' => 4, 'role' => 'fa_n'],
            ['step_order' => 5, 'role' => 'kcs_ptn'],
            ['step_order' => 6, 'role' => 'ppn'],
            ['step_order' => 7, 'role' => 'ppn_pls'],
            ['step_order' => 8, 'role' => 'bkoopp'],
            ['step_order' => 9, 'role' => 'pkspt'],
        ];

        foreach ($baseSteps as $step) {
            RefCauseLetterWorkflow::updateOrCreate(
                [
                    'name' => 'Base Workflow',
                    'role' => $step['role']
                ],
                [
                    'step_order' => $step['step_order']
                ]
            );
        }

        array_push($baseSteps, ['step_order' => 3.1, 'role' => 'ppw']);


        foreach ($baseSteps as $step) {
            RefCauseLetterWorkflow::updateOrCreate(
                [
                    'name' => 'Sarawak Base Workflow',
                    'role' => $step['role']
                ],
                [
                    'step_order' => $step['step_order']
                ]
            );
        }
    }
}
