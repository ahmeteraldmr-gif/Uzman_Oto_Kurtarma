@extends('layouts.app')

@section('content')
    <section class="hero" style="padding-top: 140px; padding-bottom: 80px;">
        <div class="container">
            <span style="color: var(--accent-color); font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em; display: block; margin-bottom: 20px;">Sahadan Kareler</span>
            <h1>Galeri</h1>
            <p>Fatih Mehmet Kaplankıran ve ekibinin profesyonel çalışma anlarından ve başarılı kurtarma operasyonlarından enstantaneler.</p>
        </div>
    </section>

    <section style="padding: 80px 0; background: var(--bg-color);">
        <div class="container">
            <div class="responsive-grid grid-3">
                @foreach($images as $image)
                    <div style="background: white; border-radius: 24px; overflow: hidden; box-shadow: var(--shadow); border: 1px solid #f1f5f9; display: flex; flex-direction: column;">
                        <div style="height: 280px; overflow: hidden;">
                            <img src="{{ asset('img/' . $image->image_path) }}" alt="Uzman Oto Yardım Çalışma" style="width: 100%; height: 100%; object-fit: cover; transition: var(--transition); cursor: pointer;" onmouseover="this.style.transform='scale(1.08)'" onmouseout="this.style.transform='scale(1)'">
                        </div>
                        <div style="padding: 24px;">
                            <p style="color: var(--text-light); font-size: 0.9rem; margin-bottom: 20px;">{{ $image->description }}</p>
                            
                            <!-- Comments Section -->
                            <div style="border-top: 1px solid #f1f5f9; padding-top: 15px;">
                                <h4 style="font-size: 1rem; margin-bottom: 12px;">Yorumlar ({{ $image->comments->count() }})</h4>
                                <div style="max-height: 150px; overflow-y: auto; margin-bottom: 15px;">
                                    @forelse($image->comments as $comment)
                                        <div style="background: #f8fafc; padding: 10px; border-radius: 12px; margin-bottom: 10px;">
                                            <strong style="font-size: 0.85rem; color: var(--primary-color);">{{ $comment->user_name }}</strong>
                                            <p style="font-size: 0.85rem; margin: 5px 0 0 0;">{{ $comment->content }}</p>
                                        </div>
                                    @empty
                                        <p style="font-size: 0.85rem; color: var(--text-light);">Henüz onaylı yorum yok.</p>
                                    @endforelse
                                </div>
                                
                                <!-- Comment Form -->
                                <form action="{{ route('comments.store', $image->id) }}" method="POST" style="display: flex; flex-direction: column; gap: 10px;">
                                    @csrf
                                    <input type="text" name="user_name" placeholder="Adınız" required style="padding: 8px 12px; border-radius: 8px; border: 1px solid #e2e8f0; font-size: 0.85rem;">
                                    <textarea name="content" placeholder="Yorumunuz..." required style="padding: 8px 12px; border-radius: 8px; border: 1px solid #e2e8f0; font-size: 0.85rem; resize: none;" rows="2"></textarea>
                                    <button type="submit" class="btn btn-primary" style="padding: 8px 15px; font-size: 0.8rem; align-self: flex-start;">Gönder</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Professional CTA -->
    <section style="padding: 100px 0; background: var(--white); text-align: center;">
        <div class="container">
            <h2 style="font-size: 2.5rem; margin-bottom: 24px;">Hizmetimize Mi İhtiyacınız Var?</h2>
            <p style="color: var(--text-light); margin-bottom: 40px;">Professional ekiplerimiz 7/24 hizmetinizde.</p>
            <a href="tel:+905426799611" class="btn btn-primary">Şimdi Bize Ulaşın</a>
        </div>
    </section>
@endsection
