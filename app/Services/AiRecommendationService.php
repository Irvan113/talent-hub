<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AiRecommendationService
{
    /**
     * Get career and opportunity recommendations using Gemini API.
     */
    public function getRecommendations(array $skills, array $submissions, array $opportunities): string
    {
        $apiKey = env('GEMINI_API_KEY');

        if (empty($apiKey)) {
            return $this->getLocalFallbackRecommendations($skills, $submissions, $opportunities);
        }

        // Format prompt
        $skillsStr = empty($skills) ? 'Belum ada skill yang disetujui.' : implode(', ', $skills);
        $subsStr = empty($submissions) ? 'Belum ada portofolio atau sertifikat.' : implode(', ', $submissions);
        
        $oppsStr = '';
        foreach ($opportunities as $index => $opp) {
            $oppSkills = empty($opp['skills']) ? 'Tidak memerlukan skill khusus' : implode(', ', $opp['skills']);
            $oppsStr .= ($index + 1) . ". " . $opp['title'] . " (Deskripsi: " . $opp['description'] . " | Skill yang dicari: " . $oppSkills . ")\n";
        }
        if (empty($oppsStr)) {
            $oppsStr = 'Belum ada lowongan/peluang proyek dari kampus.';
        }

        $prompt = "Anda adalah 'Talent Hub AI Career Advisor', seorang mentor karir yang bersemangat, cerdas, dan suportif untuk mahasiswa di perguruan tinggi. Berdasarkan data profil mahasiswa berikut:

🎓 **Profil Kompetensi Mahasiswa:**
- Skill Terverifikasi: [{$skillsStr}]
- Riwayat Portofolio & Sertifikat: [{$subsStr}]

🏢 **Peluang Proyek & Lowongan Kampus Saat Ini:**
{$oppsStr}

Tugas Anda adalah menyusun panduan karir mini yang sangat dipersonalisasi dan memotivasi mahasiswa. Panduan harus memuat:
1. 🎯 **Peluang Terbaik:** Pilih 1-2 proyek kampus dari daftar yang Paling Cocok dengan skill mahasiswa. Jelaskan dengan antusias mengapa proyek ini sempurna untuk mengembangkan portofolio mereka. Jika tidak ada yang cocok, semangati mereka.
2. 🚀 **Upskilling (Skill Gap):** Berikan rekomendasi 1-2 skill spesifik yang harus mereka pelajari selanjutnya agar bisa menembus proyek tersebut atau menjadi lebih kompetitif di industri.
3. 💼 **Saran Portofolio Konkret:** Berikan ide spesifik tentang karya, proyek sampingan, atau sertifikasi nyata apa yang sebaiknya mereka kejar dan ajukan ke kampus untuk diverifikasi.

**Aturan Penulisan:** 
- Gunakan gaya bahasa profesional tapi asyik (seperti mentor startup modern).
- Gunakan emoji yang relevan untuk mempermanis tampilan.
- Gunakan format Markdown yang rapi (gunakan **Bold** untuk judul bagian daripada Header # agar ukurannya pas, gunakan bullet points).
- Singkat, padat, dan jelas (maksimal 3-4 paragraf/bagian singkat).";

        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])->post("https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key={$apiKey}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt]
                        ]
                    ]
                ]
            ]);

            if ($response->successful()) {
                $result = $response->json();
                return $result['candidates'][0]['content']['parts'][0]['text'] ?? 'Rekomendasi tidak berhasil digenerate.';
            }

            Log::error('Gemini API Error: ' . $response->body());
            return $this->getLocalFallbackRecommendations($skills, $submissions, $opportunities) . "\n\n*(Catatan: Rekomendasi ini menggunakan algoritma pencocokan lokal karena API Gemini mengalami kendala)*";

        } catch (\Exception $e) {
            Log::error('Gemini Service Exception: ' . $e->getMessage());
            return $this->getLocalFallbackRecommendations($skills, $submissions, $opportunities) . "\n\n*(Catatan: Rekomendasi ini menggunakan algoritma pencocokan lokal karena API Gemini offline)*";
        }
    }

    /**
     * Smart local fallback algorithm in case Gemini API is not configured or fails.
     */
    private function getLocalFallbackRecommendations(array $skills, array $submissions, array $opportunities): string
    {
        if (empty($skills)) {
            return "### 💡 Rekomendasi Karir & Proyek\n\nAnda belum menambahkan skill terverifikasi di profil Anda. \n\n*   **Rekomendasi Peluang:** Tambahkan skill seperti *Programmer*, *UI/UX Designer*, atau *Fotografer* di halaman profil untuk dicocokkan dengan proyek kampus yang aktif.\n*   **Langkah Selanjutnya:** Unggah sertifikat lokal atau portofolio pribadi Anda untuk mendapatkan poin pertama Anda!";
        }

        $matchedOpps = [];
        $suggestedSkills = [];

        foreach ($opportunities as $opp) {
            $oppSkills = $opp['skills'] ?: [];
            if (empty($oppSkills)) continue;

            $matches = array_intersect(
                array_map('strtolower', $skills),
                array_map('strtolower', $oppSkills)
            );

            if (count($matches) > 0) {
                $matchedOpps[] = $opp;
            } else {
                // If not matched, suggest some skills required by this opportunity
                foreach ($oppSkills as $os) {
                    if (!in_array($os, $skills)) {
                        $suggestedSkills[] = $os;
                    }
                }
            }
        }

        $output = "### 💡 Rekomendasi Karir & Proyek (Analisis Sistem)\n\n";

        if (count($matchedOpps) > 0) {
            $output .= "Berdasarkan keahlian terverifikasi Anda (**" . implode(', ', $skills) . "**), berikut peluang proyek kampus yang sangat cocok untuk Anda:\n\n";
            foreach ($matchedOpps as $opp) {
                $output .= "*   **" . $opp['title'] . "**\n";
                $output .= "    *Alasan:* Proyek ini membutuhkan keahlian " . implode(', ', $opp['skills']) . " yang Anda miliki.\n";
            }
        } else {
            $output .= "Saat ini belum ada peluang proyek yang cocok 100% dengan skill Anda. \n\n";
            if (!empty($opportunities)) {
                $output .= "Proyek yang tersedia saat ini membutuhkan skill tambahan. Kami menyarankan Anda untuk melirik:\n";
                foreach (array_slice($opportunities, 0, 2) as $opp) {
                    $output .= "*   **" . $opp['title'] . "** (Membutuhkan: " . implode(', ', $opp['skills'] ?: []) . ")\n";
                }
            }
        }

        $uniqueSuggested = array_unique($suggestedSkills);
        if (count($uniqueSuggested) > 0) {
            $output .= "\n### 📈 Skill yang Perlu Anda Pelajari\n\nUntuk memperluas peluang kolaborasi Anda, cobalah untuk mempelajari:\n";
            foreach (array_slice($uniqueSuggested, 0, 3) as $sk) {
                $output .= "*   **" . $sk . "**: Banyak dicari di beberapa lowongan proyek kampus terbaru.\n";
            }
        }

        $output .= "\n### 🛠️ Portofolio Berikutnya\n\n*   Cobalah membuat proyek **Freelance** atau **Industri** yang sesuai dengan keahlian Anda agar mendapatkan poin reward yang besar (**5-8 poin**) setelah diverifikasi oleh Administrator.";

        return $output;
    }
}
