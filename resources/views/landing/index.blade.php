<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>ELITE BALI FOOTBALL | Football Academy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="{{ asset('css/elite.css') }}" rel="stylesheet">
    <style>
    :root {
        --navy: #20345F;
        --deep: #142344;
        --cyan: #22B8D2
    }

    .landing-nav {
        background: #10203e
    }

    .landing-hero {
        min-height: 590px;
        background: linear-gradient(90deg, rgba(9, 26, 57, .98) 0%, rgba(12, 36, 75, .88) 45%, rgba(12, 36, 75, .15) 100%), url('https://images.unsplash.com/photo-1526232761682-d26e03ac148e?auto=format&fit=crop&w=1900&q=85') center/cover;
        display: flex;
        align-items: center;
        color: #fff
    }

    .landing-hero h1 {
        font-size: clamp(2.6rem, 6vw, 5.2rem);
        font-weight: 950;
        line-height: .98;
        letter-spacing: -2px
    }

    .eyebrow {
        color: #55d9ef;
        font-weight: 850;
        letter-spacing: 2px
    }

    .landing-btn {
        background: var(--cyan);
        color: var(--deep);
        font-weight: 800;
        border: 0;
        padding: 13px 22px;
        border-radius: 40px
    }

    .feature-card {
        height: 100%;
        border: 1px solid #e5ebf3;
        border-radius: 16px;
        padding: 25px;
        background: #fff;
        box-shadow: 0 8px 28px #1023440a
    }

    .feature-icon {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        background: #dff7fc;
        color: #087f9a;
        display: grid;
        place-items: center;
        font-size: 22px;
        margin-bottom: 15px
    }

    .section-title {
        font-weight: 900;
        color: var(--navy)
    }

    .stat-band {
        background: var(--deep);
        color: #fff;
        border-radius: 18px
    }

    .tournament-card {
        border: 1px solid #e5ebf3;
        border-radius: 16px;
        overflow: hidden;
        height: 100%;
        background: white
    }

    .tournament-card img {
        height: 190px;
        width: 100%;
        object-fit: cover
    }

    .landing-footer {
        background: #101f3c;
        color: #c7d2e5
    }

    .logo-img {
        width: 58px;
        height: 58px;
        object-fit: contain
    }

    @media(max-width:767px) {
        .landing-hero {
            min-height: 520px;
            background-position: 60% center
        }

        .landing-hero h1 {
            font-size: 3rem
        }
    }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark landing-nav py-2">
        <div class="container"><a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}"><img
                    class="logo-img" src="{{ asset('images/elite-logo.webp') }}"><span class="fw-bold lh-sm">ELITE BALI
                    FOOTBALL<small class="d-block text-info" style="font-size:9px;letter-spacing:2px">FOOTBALL
                        ACADEMY</small></span></a><button class="navbar-toggler" data-bs-toggle="collapse"
                data-bs-target="#mainNav"><span class="navbar-toggler-icon"></span></button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">Tentang Kami</a></li>
                    <li class="nav-item"><a class="nav-link" href="#features">Fasilitas</a></li>
                    <li class="nav-item"><a class="nav-link" href="#tournaments">Turnamen</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Kontak</a></li>
                </ul>
                <div class="d-flex gap-2"><a href="{{ route('parent.login') }}"
                        class="btn btn-outline-light btn-sm rounded-pill px-3">Login Orang Tua</a><a
                        href="{{ route('login') }}" class="btn btn-info btn-sm rounded-pill px-3 fw-bold">Login
                        Admin</a></div>
            </div>
        </div>
    </nav>
    <header class="landing-hero" id="home">
        <div class="container">
            <div class="row">
                <div class="col-lg-7">
                    <div class="eyebrow mb-3">ELITE BALI FOOTBALL</div>
                    <h1>BUILD SKILLS.<br>BUILD CHARACTER.<br><span style="color:#45d3ed">BUILD THE FUTURE.</span></h1>
                    <p class="lead mt-4 mb-4" style="max-width:560px;color:#e3eaf6">Akademi sepak bola untuk membentuk
                        generasi muda yang disiplin, percaya diri, dan berprestasi melalui latihan berkualitas.</p><a
                        href="#about" class="landing-btn text-decoration-none">KENALI AKADEMI KAMI <i
                            class="fa-solid fa-arrow-right ms-2"></i></a>
                </div>
            </div>
        </div>
    </header>
    <section class="py-5">
        <div class="container">
            <div class="row g-3">@foreach([['fa-users','Pendataan Siswa','Profil pemain dan kelompok latihan
                terorganisir.'],['fa-wallet','Pembayaran SPP','Orang tua dapat melihat tagihan dan mengirim bukti
                pembayaran.'],['fa-clipboard-check','Absensi Digital','Pantau kehadiran latihan siswa secara
                berkala.'],['fa-trophy','Informasi Turnamen','Informasi jadwal, lokasi, dan jenjang turnamen akademi.']]
                as $f)<div class="col-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="fa-solid {{ $f[0] }}"></i></div>
                        <h6 class="fw-bold" style="color:#20345f">{{ $f[1] }}</h6>
                        <p class="text-secondary small mb-0">{{ $f[2] }}</p>
                    </div>
                </div>@endforeach</div>
        </div>
    </section>
    <section class="py-5" style="background:#f3f6fa" id="about">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6"><img class="img-fluid rounded-4 shadow"
                        src="https://images.unsplash.com/photo-1517466787929-bc90951d0974?auto=format&fit=crop&w=1100&q=85"
                        alt="Latihan sepak bola"></div>
                <div class="col-lg-6">
                    <div class="eyebrow">TENTANG KAMI</div>
                    <h2 class="section-title display-6 mt-2">ELITE BALI FOOTBALL</h2>
                    <p class="text-secondary">Kami percaya sepak bola bukan hanya tentang permainan, tetapi juga tentang
                        disiplin, kerja sama, sportivitas, dan pembentukan karakter. ELITE BALI FOOTBALL mendukung
                        perkembangan potensi setiap pemain muda melalui lingkungan latihan yang positif.</p><a
                        href="{{ route('parent.login') }}" class="btn btn-primary rounded-pill px-4"
                        style="background:#20345f">Portal Orang Tua <i class="fa fa-arrow-right ms-2"></i></a>
                </div>
            </div>
        </div>
    </section>
    <section class="py-5" id="features">
        <div class="container">
            <div class="text-center mb-4">
                <div class="eyebrow">ACADEMY SUPPORT</div>
                <h2 class="section-title">Satu Portal untuk Informasi Akademi</h2>
            </div>
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="feature-card text-center"><i class="fa-solid fa-id-card fa-2x text-info mb-3"></i>
                        <h5 class="fw-bold">Profil Siswa</h5>
                        <p class="text-secondary small">Informasi identitas dan data siswa tersimpan rapi.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card text-center"><i
                            class="fa-solid fa-calendar-check fa-2x text-info mb-3"></i>
                        <h5 class="fw-bold">Monitoring Absensi</h5>
                        <p class="text-secondary small">Orang tua dapat memantau catatan kehadiran latihan.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card text-center"><i
                            class="fa-solid fa-file-invoice-dollar fa-2x text-info mb-3"></i>
                        <h5 class="fw-bold">Administrasi SPP</h5>
                        <p class="text-secondary small">Tagihan bulanan dan upload bukti pembayaran dalam satu portal.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="py-5" id="tournaments" style="background:#f3f6fa">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-end mb-4">
                <div>
                    <div class="eyebrow">UPCOMING EVENTS</div>
                    <h2 class="section-title mb-0">Turnamen & Kegiatan</h2>
                </div><a href="{{ route('parent.login') }}" class="btn btn-outline-primary rounded-pill">Portal Orang
                    Tua</a>
            </div>
            <div class="row g-4">@forelse($tournaments as $t)<div class="col-md-6 col-lg-4">
                    <div class="tournament-card">@if($t->banner_path)<img src="{{ asset('storage/'.$t->banner_path) }}"
                            alt="{{ $t->title }}">@else<img
                            src="https://images.unsplash.com/photo-1522778119026-d647f0596c20?auto=format&fit=crop&w=900&q=80"
                            alt="Turnamen sepak bola">@endif<div class="p-3"><span
                                class="badge text-bg-info mb-2">{{ $t->age_level }}</span>
                            <h5 class="fw-bold" style="color:#20345f">{{ $t->title }}</h5>
                            <div class="small text-secondary mb-1"><i
                                    class="fa-regular fa-calendar me-2"></i>{{ $t->event_at->translatedFormat('d F Y, H:i') }}
                            </div>
                            <div class="small text-secondary"><i
                                    class="fa-solid fa-location-dot me-2"></i>{{ $t->location }}</div>
                            <p class="small text-secondary mt-3 mb-0">
                                {{ \Illuminate\Support\Str::limit($t->description,120) }}</p>
                        </div>
                    </div>
                </div>@empty<div class="col-12">
                    <div class="feature-card text-center text-secondary">Informasi turnamen akan ditampilkan di sini.
                    </div>
                </div>@endforelse</div>
        </div>
    </section>
    <section class="py-5" id="contact">
        <div class="container">
            <div class="stat-band p-4 p-lg-5 d-lg-flex justify-content-between align-items-center">
                <div>
                    <div class="eyebrow">PLAY • LEARN • GROW</div>
                    <h2 class="fw-bold mt-2">Bersama Membangun Generasi Sepak Bola</h2>
                    <p class="mb-0 text-white-50">Masuk ke portal untuk mengikuti informasi akademi.</p>
                </div>
                <div class="mt-4 mt-lg-0 d-flex flex-wrap gap-2"><a href="{{ route('parent.login') }}"
                        class="landing-btn text-decoration-none">LOGIN ORANG TUA</a><a href="{{ route('login') }}"
                        class="btn btn-outline-light rounded-pill px-4">LOGIN ADMIN</a></div>
            </div>
        </div>
    </section>
    <footer class="landing-footer py-4">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div class="d-flex align-items-center gap-2"><img src="{{ asset('images/elite-logo.webp') }}"
                    width="45"><b>ELITE BALI FOOTBALL</b></div><small>© {{ date('Y') }} ELITE BALI FOOTBALL. All rights
                reserved.</small>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>