@extends('layouts.app')

@section('content')
    <section class="hero" style="padding-top: 140px; padding-bottom: 80px;">
        <div class="container">
            <span style="color: var(--accent-color); font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em; display: block; margin-bottom: 20px;">Güvenilir Tecrübe</span>
            <h1>Hakkımızda</h1>
            <p>Uzman Oto Yardım: Yollarda Güvenin ve Profesyonelliğin Adresi.</p>
        </div>
    </section>

    <section style="padding: 80px 0;">
        <div class="container">
            <div class="responsive-grid grid-2" style="align-items: center;">
                <div style="position: relative;">
                    <img src="{{ asset('img/ec55f23a-b059-480d-a585-e0450973d8a5.jpg') }}" alt="Hizmetlerimiz" style="width: 100%; border-radius: 32px; box-shadow: var(--shadow-lg);">
                    <div class="about-badge" style="position: absolute; bottom: -30px; right: -30px; background: var(--accent-color); color: white; padding: 40px; border-radius: 24px; box-shadow: var(--shadow-lg);">
                        <h4 style="font-size: 3rem; color: white;">10+</h4>
                        <p style="font-size: 1rem; opacity: 0.9;">Yıllık Deneyim</p>
                    </div>
                </div>
                <div>
                    <h2 style="font-size: 2.5rem; color: var(--primary-color); margin-bottom: 32px;">Biz Kimiz?</h2>
                    <p style="margin-bottom: 24px; font-size: 1.15rem; color: var(--text-color); opacity: 0.8;">Uzman Oto Yardım, Fatih Mehmet Kaplankıran liderliğinde, yollarda mahsur kalan her sürücüye en hızlı ve en güvenli desteği ulaştırmak amacıyla kurulmuştur.</p>
                    <p style="margin-bottom: 32px; font-size: 1.1rem; color: var(--text-light);">Yılların getirdiği birikim, modern çekici filomuz ve alanında uzman çalışma arkadaşlarımızla, her türlü zorlu şartta yanınızdayız.</p>
                    
                    <div class="responsive-grid grid-2">
                        <div style="background: white; padding: 32px; border-radius: 20px; box-shadow: var(--shadow-sm); border: 1px solid #f1f5f9;">
                            <h4 style="font-size: 1.4rem; color: var(--accent-color); margin-bottom: 8px;">Misyon</h4>
                            <p style="font-size: 0.95rem; color: var(--text-light);">En zor anlarınızda profesyonel ve hızlı çözümler.</p>
                        </div>
                        <div style="background: white; padding: 32px; border-radius: 20px; box-shadow: var(--shadow-sm); border: 1px solid #f1f5f9;">
                            <h4 style="font-size: 1.4rem; color: var(--accent-color); margin-bottom: 8px;">Vizyon</h4>
                            <p style="font-size: 0.95rem; color: var(--text-light);">Türkiye'nin en güvenilir yol yardım markası olmak.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
