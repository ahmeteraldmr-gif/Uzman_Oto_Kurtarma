@extends('layouts.app')

@section('content')
<div style="padding: 120px 0 60px; background: #f1f5f9; min-height: 100vh;">
    <div class="container">
        <!-- Header -->
        <div style="background: white; padding: 32px; border-radius: 24px; box-shadow: var(--shadow-sm); margin-bottom: 40px; display: flex; justify-content: space-between; align-items: center; border: 1px solid #e2e8f0;">
            <div>
                <h1 style="font-size: 2rem; margin-bottom: 4px;">Yönetim Paneli</h1>
                <p style="color: var(--text-light); font-size: 0.95rem;">Hoş geldiniz, sisteminizi buradan yönetebilirsiniz.</p>
            </div>
            <a href="{{ route('admin.logout') }}" class="btn" style="color: #ef4444; border: 1px solid #fee2e2; background: #fff1f2; padding: 12px 24px;">Güvenli Çıkış</a>
        </div>

        @if(session('success'))
            <div style="background: #dcfce7; color: #166534; padding: 16px 24px; border-radius: 16px; margin-bottom: 32px; border: 1px solid #bbf7d0; display: flex; align-items: center; gap: 12px; animation: slideIn 0.3s ease-out;">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                {{ session('success') }}
            </div>
        @endif

        <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 40px;">
            <!-- Sidebar / Stats & Quick Forms -->
            <div style="display: flex; flex-direction: column; gap: 32px;">
                <!-- Stats Overview -->
                <div style="background: var(--primary-color); color: white; padding: 32px; border-radius: 24px; box-shadow: var(--shadow);">
                    <h3 style="color: white; margin-bottom: 20px; font-size: 1.25rem;">Hızlı Özet</h3>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                        <div style="background: rgba(255,255,255,0.1); padding: 16px; border-radius: 16px;">
                            <span style="display: block; font-size: 0.8rem; opacity: 0.7;">Fotoğraflar</span>
                            <span style="font-size: 1.5rem; font-weight: 700;">{{ $galleryItems->count() }}</span>
                        </div>
                        <div style="background: rgba(255,255,255,0.1); padding: 16px; border-radius: 16px;">
                            <span style="display: block; font-size: 0.8rem; opacity: 0.7;">Hizmetler</span>
                            <span style="font-size: 1.5rem; font-weight: 700;">{{ $services->count() }}</span>
                        </div>
                        <div style="background: rgba(255,255,255,0.1); padding: 16px; border-radius: 16px;">
                            <span style="display: block; font-size: 0.8rem; opacity: 0.7;">S.S.S. Soruları</span>
                            <span style="font-size: 1.5rem; font-weight: 700;">{{ $faqs->count() }}</span>
                        </div>
                        <div style="background: rgba(255,255,255,0.1); padding: 16px; border-radius: 16px; position: relative; {{ $unreadQuestions->count() > 0 ? 'border: 1px solid #fca5a5;' : '' }}">
                            <span style="display: block; font-size: 0.8rem; opacity: 0.7;">Yeni Sorular</span>
                            <span style="font-size: 1.5rem; font-weight: 700;">{{ $unreadQuestions->count() }}</span>
                            @if($unreadQuestions->count() > 0)
                                <span style="position: absolute; top: -5px; right: -5px; width: 12px; height: 12px; background: #ef4444; border-radius: 50%; animation: pulse 2s infinite;"></span>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Add FAQ Form -->
                <div style="background: white; padding: 32px; border-radius: 24px; box-shadow: var(--shadow-sm); border: 1px solid #e2e8f0;">
                    <h3 style="margin-bottom: 24px; display: flex; align-items: center; gap: 10px;">
                        <span style="background: #ecfdf5; color: #10b981; width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">?</span>
                        Yeni Soru Ekle
                    </h3>
                    <form action="{{ route('admin.faq.store') }}" method="POST">
                        @csrf
                        <div style="margin-bottom: 16px;">
                            <label style="display: block; margin-bottom: 8px; font-weight: 500; font-size: 0.9rem;">Soru</label>
                            <input type="text" name="question" required placeholder="Örn: Çalışma saatleriniz nedir?" style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 12px; outline: none;">
                        </div>
                        <div style="margin-bottom: 16px;">
                            <label style="display: block; margin-bottom: 8px; font-weight: 500; font-size: 0.9rem;">Cevap</label>
                            <textarea name="answer" required rows="3" placeholder="Sorunun cevabını ayrıntılı yazın..." style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 12px; outline: none; resize: none;"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary" style="width: 100%; background: #10b981; border: none; box-shadow: 0 4px 14px rgba(16, 185, 129, 0.3);">Soruyu Kaydet</button>
                    </form>
                </div>

                <!-- Add Service Form -->
                <div style="background: white; padding: 32px; border-radius: 24px; box-shadow: var(--shadow-sm); border: 1px solid #e2e8f0;">
                    <h3 style="margin-bottom: 24px; display: flex; align-items: center; gap: 10px;">
                        <span style="background: #dbeafe; color: #2563eb; width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">+</span>
                        Yeni Hizmet Ekle
                    </h3>
                    <form action="{{ route('admin.service.store') }}" method="POST">
                        @csrf
                        <div style="margin-bottom: 16px;">
                            <label style="display: block; margin-bottom: 8px; font-weight: 500; font-size: 0.9rem;">Hizmet Başlığı</label>
                            <input type="text" name="title" required placeholder="Örn: Oto Çekici" style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 12px; outline: none; transition: border-color 0.2s;" onfocus="this.style.borderColor='var(--accent-color)'" onblur="this.style.borderColor='#e2e8f0'">
                        </div>
                        <div style="margin-bottom: 16px;">
                            <label style="display: block; margin-bottom: 8px; font-weight: 500; font-size: 0.9rem;">Açıklama</label>
                            <textarea name="description" required rows="3" placeholder="Hizmet detaylarını yazın..." style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 12px; outline: none; resize: none; transition: border-color 0.2s;" onfocus="this.style.borderColor='var(--accent-color)'" onblur="this.style.borderColor='#e2e8f0'"></textarea>
                        </div>
                        <div style="margin-bottom: 24px;">
                            <label style="display: block; margin-bottom: 8px; font-weight: 500; font-size: 0.9rem;">İkon (Lucide adı - Opsiyonel)</label>
                            <input type="text" name="icon" placeholder="Örn: truck" style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 12px; outline: none;">
                        </div>
                        <button type="submit" class="btn btn-primary" style="width: 100%;">Hizmeti Kaydet</button>
                    </form>
                </div>

                <!-- Upload Photo Form -->
                <div style="background: white; padding: 32px; border-radius: 24px; box-shadow: var(--shadow-sm); border: 1px solid #e2e8f0;">
                    <h3 style="margin-bottom: 24px; display: flex; align-items: center; gap: 10px;">
                        <span style="background: #fef3c7; color: #d97706; width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">📷</span>
                        Yeni Fotoğraf Yükle
                    </h3>
                    <form action="{{ route('admin.photo.upload') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div style="margin-bottom: 16px;">
                            <label style="display: block; margin-bottom: 8px; font-weight: 500; font-size: 0.9rem;">Fotoğraf Seç</label>
                            <div style="border: 2px dashed #e2e8f0; padding: 20px; border-radius: 12px; text-align: center; cursor: pointer; transition: background 0.2s;" onclick="this.querySelector('input').click()" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='white'">
                                <input type="file" name="photo" required style="display: none;">
                                <span style="font-size: 0.9rem; color: var(--text-light);">Tıklayın veya Dosya Sürükleyin</span>
                            </div>
                        </div>
                        <div style="margin-bottom: 24px;">
                            <label style="display: block; margin-bottom: 8px; font-weight: 500; font-size: 0.9rem;">Açıklama</label>
                            <textarea name="description" required rows="2" placeholder="Fotoğraf hakkında kısa bilgi..." style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 12px; outline: none; resize: none;"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary" style="width: 100%; background: #d97706; box-shadow: 0 4px 14px rgba(217, 119, 6, 0.3);">Fotoğrafı Yayına Al</button>
                    </form>
                </div>
            </div>

            <!-- Main Content Area -->
            <div style="display: flex; flex-direction: column; gap: 40px;">
                <!-- Pending Comments -->
                <div style="background: white; padding: 32px; border-radius: 24px; box-shadow: var(--shadow-sm); border: 1px solid #e2e8f0;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
                        <h3 style="display: flex; align-items: center; gap: 10px;">
                            Yorum Onayları
                            <span style="background: #fee2e2; color: #ef4444; padding: 4px 12px; border-radius: 99px; font-size: 0.8rem; font-weight: 700;">{{ $pendingComments->count() }} Bekliyor</span>
                        </h3>
                    </div>
                    <div style="display: flex; flex-direction: column; gap: 16px;">
                        @forelse($pendingComments as $comment)
                            <div style="border: 1px solid #f1f5f9; padding: 24px; border-radius: 20px; background: #fafafa; transition: transform 0.2s;" onmouseover="this.style.transform='translateX(5px)'" onmouseout="this.style.transform='translateX(0)'">
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                                    <div>
                                        <strong style="font-size: 1.05rem; color: var(--primary-color);">{{ $comment->user_name }}</strong>
                                        <span style="display: block; font-size: 0.8rem; color: var(--text-light); margin-top: 2px;">{{ $comment->created_at->format('d.m.Y H:i') }}</span>
                                    </div>
                                    <span style="font-size: 0.75rem; background: #e2e8f0; padding: 4px 10px; border-radius: 8px;">ID: {{ $comment->gallery_item_id }}</span>
                                </div>
                                <p style="font-size: 0.95rem; margin-bottom: 20px; line-height: 1.6;">{{ $comment->content }}</p>
                                <div style="display: flex; gap: 12px;">
                                    <form action="{{ route('admin.comment.approve', $comment->id) }}" method="POST" style="flex: 1;">
                                        @csrf
                                        <button type="submit" class="btn" style="width: 100%; background: #22c55e; color: white; padding: 10px; font-size: 0.85rem;">Onayla</button>
                                    </form>
                                    <form action="{{ route('admin.comment.delete', $comment->id) }}" method="POST" style="flex: 1;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn" style="width: 100%; background: #ef4444; color: white; padding: 10px; font-size: 0.85rem;">Sil</button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div style="text-align: center; padding: 40px; color: var(--text-light);">
                                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="opacity: 0.2; margin-bottom: 16px;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                                <p>Onay bekleyen yorum bulunmuyor.</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- FAQ List Management -->
                <div style="background: white; padding: 32px; border-radius: 24px; box-shadow: var(--shadow-sm); border: 1px solid #e2e8f0;">
                    <h3 style="margin-bottom: 24px;">S.S.S. Yönetimi</h3>
                    <div style="display: grid; grid-template-columns: 1fr; gap: 16px;">
                        @foreach($faqs as $faq)
                            <div style="border: 1px solid #f1f5f9; border-radius: 16px; overflow: hidden;">
                                <div style="display: flex; justify-content: space-between; align-items: flex-start; padding: 20px; transition: background 0.2s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='transparent'">
                                    <div style="flex: 1; margin-right: 20px;">
                                        <h4 style="font-size: 1rem; margin-bottom: 4px;">{{ $faq->question }}</h4>
                                        <p style="font-size: 0.85rem; color: var(--text-light);">{{ Str::limit($faq->answer, 100) }}</p>
                                    </div>
                                    <div style="display: flex; gap: 8px;">
                                        <button onclick="toggleEditFaq('{{ $faq->id }}')" class="btn" style="color: #2563eb; border: 1px solid #dbeafe; padding: 8px 16px; font-size: 0.8rem;">Düzenle</button>
                                        <form action="{{ route('admin.faq.delete', $faq->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn" style="color: #ef4444; border: 1px solid #fee2e2; padding: 8px 16px; font-size: 0.8rem;" onclick="return confirm('Bu soruyu silmek istediğinizden emin misiniz?')">Sil</button>
                                        </form>
                                    </div>
                                </div>
                                <div id="edit-faq-{{ $faq->id }}" style="display: none; padding: 20px; background: #f8fafc; border-top: 1px solid #e2e8f0;">
                                    <form action="{{ route('admin.faq.update', $faq->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div style="margin-bottom: 12px;">
                                            <input type="text" name="question" value="{{ $faq->question }}" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
                                        </div>
                                        <div style="margin-bottom: 12px;">
                                            <textarea name="answer" required rows="3" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">{{ $faq->answer }}</textarea>
                                        </div>
                                        <div style="display: flex; gap: 8px;">
                                            <button type="submit" class="btn" style="background: #2563eb; color: white; padding: 8px 16px; font-size: 0.8rem;">Kaydet</button>
                                            <button type="button" onclick="toggleEditFaq('{{ $faq->id }}')" class="btn" style="background: #64748b; color: white; padding: 8px 16px; font-size: 0.8rem;">İptal</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- User Questions Management -->
                <div style="background: white; padding: 32px; border-radius: 24px; box-shadow: var(--shadow-sm); border: 1px solid #e2e8f0; {{ $unreadQuestions->count() > 0 ? 'outline: 2px solid #3b82f6;' : '' }}">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
                        <h3 style="display: flex; align-items: center; gap: 10px;">
                            Gelen Sorular
                            @if($unreadQuestions->count() > 0)
                                <span style="background: #3b82f6; color: white; padding: 4px 12px; border-radius: 99px; font-size: 0.8rem; font-weight: 700;">{{ $unreadQuestions->count() }} Yeni</span>
                            @endif
                        </h3>
                    </div>
                    <div style="display: flex; flex-direction: column; gap: 16px;">
                        @forelse($allQuestions as $q)
                            <div style="border: 1px solid {{ $q->is_read ? '#f1f5f9' : '#dbeafe' }}; padding: 24px; border-radius: 20px; background: {{ $q->is_read ? '#fafafa' : '#f0f7ff' }};">
                                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px;">
                                    <div>
                                        <strong style="font-size: 1.05rem; color: #1e293b;">{{ $q->name }}</strong>
                                        <span style="display: block; font-size: 0.85rem; color: #64748b; margin-top: 2px;">📞 {{ $q->phone }}</span>
                                    </div>
                                    <span style="font-size: 0.75rem; color: #64748b;">{{ $q->created_at->format('d.m.Y H:i') }}</span>
                                </div>
                                <p style="font-size: 0.95rem; margin-bottom: 20px; line-height: 1.6; color: #334155; font-style: italic;">"{{ $q->question }}"</p>
                                <div style="display: flex; gap: 12px;">
                                    @if(!$q->is_read)
                                        <form action="{{ route('admin.question.read', $q->id) }}" method="POST" style="flex: 1;">
                                            @csrf
                                            <button type="submit" class="btn" style="width: 100%; background: #3b82f6; color: white; padding: 10px; font-size: 0.85rem;">Okundu İşaretle</button>
                                        </form>
                                    @endif
                                    <form action="{{ route('admin.question.delete', $q->id) }}" method="POST" style="flex: 1;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn" style="width: 100%; background: #ef4444; color: white; padding: 10px; font-size: 0.85rem;">Sil</button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div style="text-align: center; padding: 40px; color: var(--text-light);">
                                <p>Henüz gelen bir soru bulunmuyor.</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Service List Management -->
                <div style="background: white; padding: 32px; border-radius: 24px; box-shadow: var(--shadow-sm); border: 1px solid #e2e8f0;">
                    <h3 style="margin-bottom: 24px;">Aktif Hizmetler</h3>
                    <div style="display: grid; grid-template-columns: 1fr; gap: 16px;">
                        @foreach($services as $service)
                            <div style="display: flex; justify-content: space-between; align-items: center; padding: 20px; border: 1px solid #f1f5f9; border-radius: 16px; transition: background 0.2s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='transparent'">
                                <div style="display: flex; align-items: center; gap: 16px;">
                                    <div style="width: 44px; height: 44px; background: #eff6ff; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #2563eb; font-weight: 700;">
                                        {{ strtoupper(substr($service->title, 0, 1)) }}
                                    </div>
                                    <div>
                                        <h4 style="font-size: 1rem; margin-bottom: 2px;">{{ $service->title }}</h4>
                                        <p style="font-size: 0.85rem; color: var(--text-light);">{{ Str::limit($service->description, 60) }}</p>
                                    </div>
                                </div>
                                <form action="{{ route('admin.service.delete', $service->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn" style="color: #ef4444; border: 1px solid #fee2e2; padding: 8px 16px; font-size: 0.8rem;" onclick="return confirm('Bu hizmeti silmek istediğinizden emin misiniz?')">Sil</button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Gallery Grid Management -->
                <div style="background: white; padding: 32px; border-radius: 24px; box-shadow: var(--shadow-sm); border: 1px solid #e2e8f0;">
                    <h3 style="margin-bottom: 24px;">Galeri Yönetimi</h3>
                    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 20px;">
                        @foreach($galleryItems as $item)
                            <div style="position: relative; border-radius: 16px; overflow: hidden; height: 180px; group">
                                <img src="{{ asset('img/' . $item->image_path) }}" style="width: 100%; height: 100%; object-fit: cover;">
                                <div style="position: absolute; inset: 0; background: rgba(0,0,0,0.4); opacity: 0; transition: opacity 0.3s; display: flex; flex-direction: column; justify-content: space-between; padding: 12px;" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0'">
                                    <p style="color: white; font-size: 0.75rem;">{{ Str::limit($item->description, 30) }}</p>
                                    <form action="{{ route('admin.photo.delete', $item->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn" style="width: 100%; background: #ef4444; color: white; padding: 6px; font-size: 0.75rem;" onclick="return confirm('Bu fotoğrafı silmek istediğinizden emin misiniz?')">Sil</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @keyframes slideIn {
        from { transform: translateY(-20px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }
    @keyframes pulse {
        0% { transform: scale(1); opacity: 1; }
        50% { transform: scale(1.5); opacity: 0.5; }
        100% { transform: scale(1); opacity: 1; }
    }

    function toggleEditFaq(id) {
        const el = document.getElementById('edit-faq-' + id);
        el.style.display = el.style.display === 'none' ? 'block' : 'none';
    }
</style>
@endsection
