<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): void
    {
        $stats = [
            'requested' => '00',
            'approved' => '38',
            'completed' => '34',
        ];

        $trainings = [
            [
                'date' => '2026-03-05',
                'status' => 'Approved',
                'title' => 'DIGITAL FLUENCY & CREATIVE EMPOWERMENT: A TRAINING SERIES ON CYBERSECURITY, DATA PRIVACY, AND CANVA MASTERY FOR SDO PERSONNEL',
                'author' => 'CHERRIE ANNE M. GALANTO',
                'participants' => 70,
                'statusColor' => 'approved',
            ],
            [
                'date' => '2026-03-05',
                'status' => 'Approved',
                'title' => 'DIGITAL FLUENCY & CREATIVE EMPOWERMENT: A TRAINING SERIES ON CYBERSECURITY, DATA PRIVACY, AND CANVA MASTERY FOR SDO PERSONNEL',
                'author' => 'CHERRIE ANNE M. GALANTO',
                'participants' => 70,
                'statusColor' => 'approved',
            ],
            [
                'date' => '2026-03-03',
                'status' => 'Approved',
                'title' => 'ORIENTATION AND IN-PERSON CAMPAIGN FOR SELG AND SSLG DIVISION FEDERATION CANDIDATES',
                'author' => 'DYESSA GABRIELLE B. PLAZA',
                'participants' => 94,
                'statusColor' => 'approved',
            ],
            [
                'date' => '2026-02-27',
                'status' => 'Approved',
                'title' => 'PROGRAM IMPLEMENTATION REVIEW ON SCHOOL-BASED FEEDING PROGRAM (SBFP) AND OTHER OKD PROGRAMS AND CAPACITY BUILDING FOR TECHNICAL WORKING GROUPS (TWG)',
                'author' => 'ALMARIE RAMO-FLORES RN',
                'participants' => 50,
                'statusColor' => 'approved',
            ],
            [
                'date' => '2026-02-26',
                'status' => 'Rejected',
                'title' => 'PROVISION OF TECHNICAL ASSISTANCE IN THE LEARNER INFORMATION SYSTEM (LIS)- RELATED ISSUES AND CONCERNS FOR SY 2025-2026',
                'author' => 'NAIMA A. ABRAZADO',
                'participants' => 15,
                'statusColor' => 'rejected',
            ],
        ];

        $this->view('dashboard', compact('stats', 'trainings'));
    }
}
