<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>CV Terverifikasi - {{ $profile->user->name }}</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            color: #333;
            line-height: 1.5;
            font-size: 14px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #1e255e;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .header h1 {
            color: #1e255e;
            margin: 0;
            font-size: 28px;
            text-transform: uppercase;
        }
        .header p {
            margin: 5px 0 0 0;
            color: #666;
            font-size: 14px;
        }
        .badge-verified {
            display: inline-block;
            background-color: #10b981;
            color: #fff;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            margin-top: 10px;
        }
        .section-title {
            color: #1e255e;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 8px;
            margin-bottom: 15px;
            font-size: 18px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .content-box {
            margin-bottom: 25px;
        }
        .skills-container {
            margin-bottom: 25px;
        }
        .skill-item {
            display: inline-block;
            background-color: #f1f5f9;
            color: #1e255e;
            padding: 5px 15px;
            margin: 5px 5px 5px 0;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }
        .portfolio-item {
            margin-bottom: 15px;
            padding: 15px;
            background-color: #f8fafc;
            border-left: 4px solid #4f46e5;
        }
        .portfolio-title {
            font-weight: bold;
            color: #1e255e;
            font-size: 16px;
            margin: 0 0 5px 0;
        }
        .portfolio-type {
            font-size: 12px;
            color: #64748b;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 5px;
        }
        .portfolio-desc {
            font-size: 13px;
            margin: 0;
            color: #475569;
        }
        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 10px;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
            padding-top: 20px;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>{{ $profile->user->name }}</h1>
        <p>{{ $profile->department }} | NIM: {{ $profile->nim }} | {{ $profile->user->email }}</p>
        <div class="badge-verified">✓ TERVERIFIKASI OLEH KAMPUS</div>
    </div>

    @if($profile->bio)
    <div class="content-box">
        <div class="section-title">Ringkasan Profil</div>
        <p>{{ $profile->bio }}</p>
    </div>
    @endif

    <div class="content-box">
        <div class="section-title">Keahlian (Skills)</div>
        @if($approvedSkills->isEmpty())
            <p style="color: #64748b; font-style: italic;">Belum ada keahlian yang ditambahkan.</p>
        @else
            <div class="skills-container">
                @foreach($approvedSkills as $skill)
                    <div class="skill-item">{{ $skill->name }}</div>
                @endforeach
            </div>
        @endif
    </div>

    <div class="content-box">
        <div class="section-title">Portofolio & Pencapaian Resmi</div>
        @if($approvedSubmissions->isEmpty())
            <p style="color: #64748b; font-style: italic;">Belum ada portofolio yang diverifikasi.</p>
        @else
            @foreach($approvedSubmissions as $sub)
                <div class="portfolio-item">
                    <div class="portfolio-type">{{ App\Models\Submission::getReadableType($sub->type) }}</div>
                    <div class="portfolio-title">{{ $sub->title }}</div>
                    <div class="portfolio-desc">{{ $sub->description }}</div>
                </div>
            @endforeach
        @endif
    </div>

    <div class="footer">
        Dokumen ini digenerate secara otomatis oleh sistem University Talent Hub.<br>
        Seluruh pencapaian yang tercantum di atas telah melalui proses validasi dan verifikasi resmi oleh pihak kampus.
    </div>

</body>
</html>
