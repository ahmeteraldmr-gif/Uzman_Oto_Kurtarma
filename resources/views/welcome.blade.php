@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <span style="color: var(--accent-color); font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em; display: block; margin-bottom: 20px;">Hatay Dörtyol'da 7/24 Profesyonel Yol Yardım</span>
            <h1>Uzman Oto Yardım & Çekici</h1>
            <p>Fatih Mehmet Kaplankıran güvencesiyle, Dörtyol ve çevresinde 7/24 profesyonel çekici ve yol yardım hizmetimizle yanınızdayız.</p>
            <div class="hero-btns">
                <a href="tel:+905426799611" class="btn btn-primary">Hemen Bizi Arayın</a>
                <a href="{{ route('services') }}" class="btn" style="background: var(--white); color: var(--primary-color); border: 1px solid #e2e8f0; box-shadow: var(--shadow-sm);">Hizmetlerimizi İnceleyin</a>
            </div>
        </div>
    </section>

    <!-- Trusted By / Stats Section -->
    <section style="background: var(--white); padding: 60px 0; border-bottom: 1px solid #f1f5f9;">
        <div class="container">
            <div class="responsive-grid grid-4">
                <div>
                    <h3 style="color: var(--primary-color); font-size: 2.5rem; margin-bottom: 8px;">15<span style="color: var(--accent-color);">dk</span></h3>
                    <p style="color: var(--text-light); font-weight: 500;">Ortalama Varış</p>
                </div>
                <div>
                    <h3 style="color: var(--primary-color); font-size: 2.5rem; margin-bottom: 8px;">7/<span style="color: var(--accent-color);">24</span></h3>
                    <p style="color: var(--text-light); font-weight: 500;">Kesintisiz Hizmet</p>
                </div>
                <div>
                    <h3 style="color: var(--primary-color); font-size: 2.5rem; margin-bottom: 8px;">5000<span style="color: var(--accent-color);">+</span></h3>
                    <p style="color: var(--text-light); font-weight: 500;">Mutlu Müşteri</p>
                </div>
                <div>
                    <h3 style="color: var(--primary-color); font-size: 2.5rem; margin-bottom: 8px;">%100<span style="color: var(--accent-color);"></span></h3>
                    <p style="color: var(--text-light); font-weight: 500;">Müşteri Memnuniyeti</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Services Section -->
    <section id="services" class="services" style="background: #fafafa;">
        <div class="container">
            <div class="section-title">
                <h2 style="font-size: 3.5rem;">Profesyonel Çözümler</h2>
                <p>Aracınız için her türlü durumda yanınızdayız.</p>
            </div>
            
            <div class="responsive-grid grid-2">
                <div class="service-card" style="position: relative; overflow: hidden;">
                    <div style="width: 64px; height: 64px; background: rgba(37, 99, 235, 0.1); border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 2rem; margin-bottom: 32px; color: var(--accent-color);">🛻</div>
                    <h3>Oto Çekici</h3>
                    <p>En modern ekipmanlarla aracınızı dilediğiniz noktaya hasarsız taşıyoruz.</p>
                    <a href="{{ route('services') }}" style="color: var(--accent-color); text-decoration: none; font-weight: 700; margin-top: 24px; display: inline-block;">Hizmet Detayları →</a>
                </div>
                
                <div class="service-card" style="position: relative; overflow: hidden;">
                    <div style="width: 64px; height: 64px; background: rgba(37, 99, 235, 0.1); border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 2rem; margin-bottom: 32px; color: var(--accent-color);">🛻</div>
                    <h3>Yol Yardım</h3>
                    <p>Anlık arızalar ve küçük onarımlar için mobil ekiplerimiz anında yanınızda.</p>
                    <a href="{{ route('services') }}" style="color: var(--accent-color); text-decoration: none; font-weight: 700; margin-top: 24px; display: inline-block;">Hizmet Detayları →</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery Teaser -->
    <section style="padding: 120px 0; background: var(--white);">
        <div class="container">
            <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 60px;">
                <div style="text-align: left;">
                    <h2 style="font-size: 3rem; margin-bottom: 16px;">Sahadan Kareler</h2>
                    <p style="color: var(--text-light); font-size: 1.1rem;">Uzman ekibimizin başarılı operasyonlarından birkaçı.</p>
                </div>
                <a href="{{ route('gallery') }}" class="btn" style="color: var(--accent-color); border: 2px solid #eef2ff; font-weight: 700;">Tüm Galeriyi Gör</a>
            </div>
            
            <div class="responsive-grid grid-3">
                <div style="border-radius: 24px; overflow: hidden; height: 350px; box-shadow: var(--shadow);">
                    <img src="{{ asset('img/f1d141fc-2e12-4795-9bd6-e4c78e760cda.jpg') }}" alt="Çalışma" style="width: 100%; height: 100%; object-fit: cover; transition: var(--transition);" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                </div>
                <div style="border-radius: 24px; overflow: hidden; height: 350px; box-shadow: var(--shadow);">
                    <img src="{{ asset('img/ea735dc7-9c68-4280-b448-df98a9f1ac78.jpg') }}" alt="Çalışma" style="width: 100%; height: 100%; object-fit: cover; transition: var(--transition);" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                </div>
                <div style="border-radius: 24px; overflow: hidden; height: 350px; box-shadow: var(--shadow);">
                    <img src="{{ asset('img/d3dcaa3c-3a0c-44b9-8eba-21142f6ce4ab.jpg') }}" alt="Çalışma" style="width: 100%; height: 100%; object-fit: cover; transition: var(--transition);" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                </div>
            </div>
        </div>
    </section>

    <!-- Why Us Section -->
    <section style="padding: 80px 0; background: var(--primary-color); color: white; border-radius: 0;">
        <div class="container">
            <div class="responsive-grid grid-2" style="align-items: center;">
                <div>
                     <img src="{{ asset('img/f63883f0-5620-43af-bdec-432461793cd6.jpg') }}" alt="Neden Biz" style="width: 100%; border-radius: 32px; box-shadow: 0 20px 40px rgba(0,0,0,0.3);">
                </div>
                <div style="text-align: left;">
                    <h2 style="font-size: 3.5rem; color: white; margin-bottom: 32px;">Neden Biz?</h2>
                    <p style="font-size: 1.25rem; opacity: 0.8; margin-bottom: 40px;">Zor anlarınızda size en hızlı ve profesyonel desteği sunmak için buradayız.</p>
                    <div style="display: grid; gap: 24px;">
                        <div style="display: flex; gap: 20px;">
                            <div style="flex-shrink: 0; width: 48px; height: 48px; background: rgba(255,255,255,0.1); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: var(--accent-light);">✓</div>
                            <div>
                                <h4 style="color: white; font-size: 1.25rem; margin-bottom: 4px;">7/24 Kesintisiz Hizmet</h4>
                                <p style="opacity: 0.6;">Zaman ve mekan fark etmeksizin yanınızdayız.</p>
                            </div>
                        </div>
                        <div style="display: flex; gap: 20px;">
                            <div style="flex-shrink: 0; width: 48px; height: 48px; background: rgba(255,255,255,0.1); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: var(--accent-light);">✓</div>
                            <div>
                                <h4 style="color: white; font-size: 1.25rem; margin-bottom: 4px;">Modern Teknoloji</h4>
                                <p style="opacity: 0.6;">En yeni çekici ve kurtarma ekipmanlarını kullanıyoruz.</p>
                            </div>
                        </div>
                        <div style="display: flex; gap: 20px;">
                            <div style="flex-shrink: 0; width: 48px; height: 48px; background: rgba(255,255,255,0.1); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: var(--accent-light);">✓</div>
                            <div>
                                <h4 style="color: white; font-size: 1.25rem; margin-bottom: 4px;">Uzman Kadro</h4>
                                <p style="opacity: 0.6;">Alanında deneyimli çalışma arkadaşlarımızla hizmet veriyoruz.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section style="padding: 100px 0; background: white; text-align: center; position: relative; overflow: hidden;">
        <div class="container">
            <h2 style="font-size: 3rem; margin-bottom: 24px;">Yolda Mı Kaldınız?</h2>
            <p style="font-size: 1.25rem; color: var(--text-light); margin-bottom: 48px;">Hiç vakit kaybetmeden bizi arayın.</p>
            <div style="display: flex; justify-content: center;">
                <a href="tel:+905426799611" class="btn btn-primary" style="font-size: 1.5rem; background: #f0f7ff; color: var(--accent-color); border: 2px solid #eef2ff; border-radius: 100px; box-shadow: 0 10px 30px rgba(37, 99, 235, 0.05); transition: var(--transition);">0542 679 96 11</a>
            </div>
        </div>
    </section>
@endsection
