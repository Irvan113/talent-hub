<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Skill;
use App\Models\Reward;
use App\Models\Opportunity;
use App\Models\StudentProfile;
use App\Models\Submission;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Admin
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@talent.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // 2. Create Students & Profiles
        $studentsData = [
            [
                'name' => 'Budi Setiawan',
                'email' => 'budi@talent.com',
                'nim' => '12345678',
                'department' => 'Teknik Informatika',
                'bio' => 'Saya seorang Fullstack Developer yang menyukai pemrograman web dengan PHP/Laravel dan React. Aktif di organisasi pemrograman.',
                'points' => 15,
                'accumulated_points' => 15,
            ],
            [
                'name' => 'Siti Aminah',
                'email' => 'siti@talent.com',
                'nim' => '12345679',
                'department' => 'Sistem Informasi',
                'bio' => 'UI/UX Designer yang berfokus pada pengalaman pengguna yang ramah dan inklusif. Senang membuat riset pengguna dan prototyping.',
                'points' => 5,
                'accumulated_points' => 5,
            ],
            [
                'name' => 'Reza Pratama',
                'email' => 'reza@talent.com',
                'nim' => '12345680',
                'department' => 'Ilmu Komunikasi',
                'bio' => 'Videografer & Content Creator di bawah UKM Multimedia Kampus. Berpengalaman dalam editing video promosi dan event.',
                'points' => 0
            ]
        ];

        $createdProfiles = [];
        foreach ($studentsData as $data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make('password'),
                'role' => 'student',
            ]);

            $profile = StudentProfile::create([
                'user_id' => $user->id,
                'nim' => $data['nim'],
                'department' => $data['department'],
                'bio' => $data['bio'],
                'points' => $data['points']
            ]);

            $createdProfiles[] = $profile;
        }

        // 3. Create Skills
        $skills = [
            'Programmer',
            'UI/UX Designer',
            'Fotografer',
            'Videografer',
            'MC',
            'Content Creator',
            'Translator',
            'Tutor',
            'Event Organizer'
        ];

        $skillModels = [];
        foreach ($skills as $skillName) {
            $skillModels[$skillName] = Skill::create(['name' => $skillName]);
        }

        // Associate some skills with students
        // Budi: Programmer
        $createdProfiles[0]->skills()->attach($skillModels['Programmer']->id, ['status' => 'approved']);
        // Siti: UI/UX Designer
        $createdProfiles[1]->skills()->attach($skillModels['UI/UX Designer']->id, ['status' => 'approved']);
        // Reza: Videografer & Content Creator
        $createdProfiles[2]->skills()->attach($skillModels['Videografer']->id, ['status' => 'pending']);
        $createdProfiles[2]->skills()->attach($skillModels['Content Creator']->id, ['status' => 'pending']);

        // 4. Create Submissions
        // Budi has approved National Cert (+5) and Industrial Portfolio (+8) and Personal Portfolio (+2) = 15 points
        Submission::create([
            'student_profile_id' => $createdProfiles[0]->id,
            'type' => 'sertifikat_nasional',
            'title' => 'Sertifikat BNSP Junior Web Developer',
            'description' => 'Sertifikasi kompetensi nasional yang dikeluarkan oleh BNSP.',
            'proof_file_path' => 'proofs/cert_bnsp_budi.pdf',
            'status' => 'approved',
            'points_awarded' => 5
        ]);
        Submission::create([
            'student_profile_id' => $createdProfiles[0]->id,
            'type' => 'portofolio_industri',
            'title' => 'Website Profil PT Sukses Bersama',
            'description' => 'Mengembangkan CMS website profil perusahaan dengan Laravel.',
            'proof_file_path' => 'proofs/portfolio_sukses_budi.pdf',
            'status' => 'approved',
            'points_awarded' => 8
        ]);
        Submission::create([
            'student_profile_id' => $createdProfiles[0]->id,
            'type' => 'portofolio_personal',
            'title' => 'Aplikasi Personal Task Manager',
            'description' => 'Proyek personal mini untuk mencatat tugas harian.',
            'proof_file_path' => 'proofs/portfolio_personal_budi.pdf',
            'status' => 'approved',
            'points_awarded' => 2
        ]);

        // Siti has approved Freelance Portfolio (+5) = 5 points
        Submission::create([
            'student_profile_id' => $createdProfiles[1]->id,
            'type' => 'portofolio_freelance',
            'title' => 'Desain Aplikasi E-Commerce "BelanjaYuk"',
            'description' => 'Mendesain antarmuka aplikasi dari tahap wireframing hingga high fidelity mockup.',
            'proof_file_path' => 'proofs/portfolio_design_siti.pdf',
            'status' => 'approved',
            'points_awarded' => 5
        ]);

        // Reza has 1 pending Regional Cert
        Submission::create([
            'student_profile_id' => $createdProfiles[2]->id,
            'type' => 'sertifikat_regional',
            'title' => 'Lomba Video Kreatif Dinas Pariwisata Jateng',
            'description' => 'Bukti sertifikat juara harapan lomba video kreatif.',
            'proof_file_path' => 'proofs/video_lomba_reza.pdf',
            'status' => 'pending',
            'points_awarded' => 0
        ]);

        // 5. Create Rewards
        Reward::create([
            'title' => 'Voucher Kantin Rp 10.000',
            'description' => 'Dapat ditukarkan dengan makanan/minuman di seluruh kantin kampus.',
            'points_required' => 10,
            'stock' => 50,
        ]);
        Reward::create([
            'title' => 'Voucher Kantin Rp 25.000',
            'description' => 'Dapat ditukarkan dengan makanan/minuman di seluruh kantin kampus.',
            'points_required' => 20,
            'stock' => 20,
        ]);
        Reward::create([
            'title' => 'E-Sertifikat Penghargaan Rektorat',
            'description' => 'Sertifikat penghargaan resmi yang ditandatangani oleh Rektor.',
            'points_required' => 5,
            'stock' => 100,
        ]);
        Reward::create([
            'title' => 'Kaos Eksklusif University Talent Hub',
            'description' => 'Kaos keren dan premium edisi terbatas.',
            'points_required' => 50,
            'stock' => 5,
        ]);

        // 6. Create Opportunities
        Opportunity::create([
            'title' => 'Fullstack Web Developer - Portal Event Ormawa',
            'description' => 'Dibutuhkan mahasiswa yang bisa membantu merancang dan membangun website portal event Organisasi Mahasiswa. Proyek berdurasi 2 bulan dengan uang saku intensif.',
            'requirements_skills' => ['Programmer', 'UI/UX Designer']
        ]);
        Opportunity::create([
            'title' => 'Fotografer Resmi - Wisuda Periode Juli 2026',
            'description' => 'Dibutuhkan 3 orang fotografer untuk mendokumentasikan kegiatan wisuda mahasiswa selama 2 hari di auditorium kampus.',
            'requirements_skills' => ['Fotografer']
        ]);
        Opportunity::create([
            'title' => 'Video Editor - Akun Media Sosial Universitas',
            'description' => 'Mencari mahasiswa kreatif untuk memproduksi konten video TikTok/Reels tentang kehidupan kampus dan info akademik.',
            'requirements_skills' => ['Videografer', 'Content Creator']
        ]);
    }
}
