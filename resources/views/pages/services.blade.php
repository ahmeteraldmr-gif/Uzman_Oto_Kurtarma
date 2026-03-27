@extends('layouts.app')

@section('content')
    <section class="hero" style="padding-top: 140px; padding-bottom: 80px;">
        <div class="container">
            <span style="color: var(--accent-color); font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em; display: block; margin-bottom: 20px;">Kapsamlı Yol Çözümleri</span>
            <h1>Hizmetler</h1>
            <p>Hangi durumda olursanız olun, uzman kadromuz ve modern ekipmanlarımızla yanınızdayız.</p>
        </div>
    </section>

    <section style="padding: 80px 0; background: #fafafa;">
        <div class="container">
            <div class="responsive-grid grid-2">
                @php
                    $hizmetler = \App\Models\Service::latest()->get();
                @endphp

                @forelse($hizmetler as $hizmet)
                    <div class="service-card">
                        <div style="width: 72px; height: 72px; background: rgba(37, 99, 235, 0.08); border-radius: 20px; display: flex; align-items: center; justify-content: center; font-size: 2.5rem; margin-bottom: 32px; color: var(--accent-color);">
                            {{ $hizmet->icon ?: '🛻' }}
                        </div>
                        <h3>{{ $hizmet->title }}</h3>
                        <p>{{ $hizmet->description }}</p>
                    </div>
                @empty
                    <!-- Default fallback if no services added -->
                    <div class="service-card">
                        <div style="width: 72px; height: 72px; background: rgba(37, 99, 235, 0.08); border-radius: 20px; display: flex; align-items: center; justify-content: center; font-size: 2.5rem; margin-bottom: 32px; color: var(--accent-color);">🛻</div>
                        <h3>Oto Çekici</h3>
                        <p>Her türlü binek ve ticari aracınız için profesyonel çekici hizmeti sunuyoruz. Aracınızın güvenliği bizim önceliğimizdir.</p>
                    </div>
                    
                    <div class="service-card">
                        <div style="width: 72px; height: 72px; background: rgba(37, 99, 235, 0.08); border-radius: 20px; display: flex; align-items: center; justify-content: center; font-size: 2.5rem; margin-bottom: 32px; color: var(--accent-color);">🛻</div>
                        <h3>Yol Yardım</h3>
                        <p>Mekanik ve elektriksel sorunlar için mobil ekiplerimiz anında müdahale eder. Sizi yolda bırakmıyoruz.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Urgent Help Ribbon -->
    <section style="padding: 80px 0; background: var(--primary-color); color: white; text-align: center;">
        <div class="container">
            <h2 style="color: white; font-size: 2.5rem; margin-bottom: 24px;">Yardıma Mı İhtiyacınız Var?</h2>
            <p style="font-size: 1.25rem; opacity: 0.8; margin-bottom: 40px; max-width: 800px; margin-left: auto; margin-right: auto;">Türkiye'nin neresinde olursanız olun, Uzman Oto Yardım güvencesiyle 15 dakika içerisinde yanınızda olabiliriz.</p>
            <a href="tel:+905426799611" class="btn btn-primary" style="font-size: 1.5rem;">0542 679 96 11'i Arayın</a>
        </div>
    </section>
@endsection
