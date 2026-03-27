@extends('layouts.app')

@section('content')
    <section class="hero" style="padding-top: 180px; padding-bottom: 100px;">
        <div class="container">
            <span style="color: var(--accent-color); font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em; display: block; margin-bottom: 20px;">Hızlı İletişim</span>
            <h1>Bize Ulaşın</h1>
            <p>7/24 kesintisiz hizmet alabileceğiniz yardım hattımız ve iletişim kanallarımız.</p>
        </div>
    </section>

    <section style="padding: 80px 0; background: var(--white);">
        <div class="container">
            <div class="responsive-grid grid-2">
                <div>
                    <h2 style="font-size: 2.5rem; color: var(--primary-color); margin-bottom: 40px;">İletişim Bilgileri</h2>
                    
                    <div style="display: flex; gap: 24px; margin-bottom: 40px;">
                        <div style="flex-shrink: 0; width: 56px; height: 56px; background: #eff6ff; border-radius: 16px; display: flex; align-items: center; justify-content: center; color: var(--accent-color); font-size: 1.5rem;">📍</div>
                        <div>
                            <h4 style="font-size: 1.25rem; margin-bottom: 4px;">Adres</h4>
                            <p style="color: var(--text-light);">Hatay / Dörtyol, Merkez Mahallesi, Uzman Oto Yardım</p>
                        </div>
                    </div>

                    <div style="display: flex; gap: 24px; margin-bottom: 40px;">
                        <div style="flex-shrink: 0; width: 56px; height: 56px; background: #eff6ff; border-radius: 16px; display: flex; align-items: center; justify-content: center; color: var(--accent-color); font-size: 1.5rem;">📞</div>
                        <div>
                            <h4 style="font-size: 1.25rem; margin-bottom: 4px;">Acil Yardım Hattı</h4>
                            <a href="tel:+905426799611" style="font-size: 1.75rem; color: var(--primary-color); text-decoration: none; font-weight: 800;">0542 679 96 11</a>
                        </div>
                    </div>


                    <div style="display: flex; gap: 20px; margin-top: 56px;">
                        <a href="https://wa.me/905426799611" class="btn btn-primary" style="background: #25d366; flex: 1; text-align: center; border: none;">WhatsApp</a>
                        <a href="tel:+905426799611" class="btn btn-primary" style="flex: 1; text-align: center;">Hemen Ara</a>
                    </div>
                </div>

                <div style="background: var(--bg-color); padding: 32px; border-radius: 32px; border: 1px solid #f1f5f9;">
                    <h2 style="font-size: 2rem; color: var(--primary-color); margin-bottom: 32px;">Mesaj Bırakın</h2>
                    <form>
                        <div class="responsive-grid grid-2" style="margin-bottom: 24px;">
                            <div>
                                <label style="display: block; margin-bottom: 10px; font-weight: 600; color: var(--secondary-color);">Ad Soyad</label>
                                <input type="text" style="width: 100%; padding: 16px; border: 1px solid #e2e8f0; border-radius: 12px; font-family: inherit;" placeholder="Adınız Soyadınız">
                            </div>
                            <div>
                                <label style="display: block; margin-bottom: 10px; font-weight: 600; color: var(--secondary-color);">Telefon</label>
                                <input type="tel" style="width: 100%; padding: 16px; border: 1px solid #e2e8f0; border-radius: 12px; font-family: inherit;" placeholder="05XX XXX XX XX">
                            </div>
                        </div>
                        <div style="margin-bottom: 32px;">
                            <label style="display: block; margin-bottom: 10px; font-weight: 600; color: var(--secondary-color);">Mesajınız</label>
                            <textarea style="width: 100%; padding: 16px; border: 1px solid #e2e8f0; border-radius: 12px; height: 160px; font-family: inherit; resize: none;" placeholder="Nasıl yardımcı olabiliriz?"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 20px; border: none; font-size: 1.1rem;">Mesajı Gönder</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Google Map Embed -->
    <section style="height: 500px; filter: grayscale(1); opacity: 0.9;">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d12784.6!2d36.22!3d36.85!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x152f67!2zRMO2cnR5b2wsIEhhdGF5LCBUw7xya2l5ZQ!5e0!3m2!1str!2str!4v1234567890123" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
    </section>
@endsection
