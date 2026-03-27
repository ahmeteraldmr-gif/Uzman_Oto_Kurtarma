@extends('layouts.app')

@section('content')
<div style="padding: 140px 0 80px; background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%); min-height: 80vh;">
    <div class="container" style="max-width: 800px;">
        <!-- Header -->
        <div style="text-align: center; margin-bottom: 60px;">
            <span style="background: #dbeafe; color: #2563eb; padding: 8px 20px; border-radius: 99px; font-size: 0.9rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px;">Yardım Merkezi</span>
            <h1 style="font-size: 3rem; margin: 20px 0 16px; font-weight: 800; color: #1e293b;">Sıkça Sorulan Sorular</h1>
            <p style="color: #64748b; font-size: 1.1rem; line-height: 1.6;">Uzman Oto Yardım hakkında merak ettiğiniz tüm soruların cevaplarını burada bulabilirsiniz.</p>
        </div>

        <!-- FAQ Accordion -->
        <div style="display: flex; flex-direction: column; gap: 16px;">
            @forelse($faqs as $faq)
                <div class="faq-item" style="background: white; border-radius: 20px; border: 1px solid #e2e8f0; overflow: hidden; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
                    <button class="faq-trigger" onclick="toggleFaq(this)" style="width: 100%; border: none; background: none; padding: 24px 32px; display: flex; align-items: center; justify-content: space-between; cursor: pointer; text-align: left; transition: background 0.2s;">
                        <span style="font-size: 1.15rem; font-weight: 600; color: #1e293b; padding-right: 20px;">{{ $faq->question }}</span>
                        <div class="faq-icon" style="flex-shrink: 0; width: 28px; height: 28px; background: #f1f5f9; border-radius: 8px; display: flex; align-items: center; justify-content: center; transition: all 0.3s ease;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="color: #64748b;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                        </div>
                    </button>
                    <div class="faq-answer" style="max-height: 0; overflow: hidden; transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); opacity: 0; background: #fafafa;">
                        <div style="padding: 0 32px 32px;">
                            <div style="width: 100%; height: 1px; background: #f1f5f9; margin-bottom: 24px;"></div>
                            <p style="color: #475569; font-size: 1.05rem; line-height: 1.8;">{!! nl2br(e($faq->answer)) !!}</p>
                        </div>
                    </div>
                </div>
            @empty
                <!-- This will be populated by sample data from tinker later -->
            @endforelse
        </div>

        <!-- Question Submission Form -->
        <div style="margin-top: 80px; background: white; padding: 48px; border-radius: 32px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.05); border: 1px solid #e2e8f0;">
            <div style="text-align: center; margin-bottom: 40px;">
                <h2 style="font-size: 2rem; color: #1e293b; margin-bottom: 12px;">Sorunuzu Sorun</h2>
                <p style="color: #64748b;">Cevabını bulamadığımız bir sorunuz mu var? Bize yazın, en kısa sürede cevaplayalım.</p>
            </div>

            @if(session('success'))
                <div style="background: #ecfdf5; color: #065f46; padding: 16px 24px; border-radius: 16px; margin-bottom: 32px; border: 1px solid #a7f3d0; display: flex; align-items: center; gap: 12px;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    {{ session('success') }}
                </div>
            @endif

            <form id="whatsappForm" onsubmit="sendWhatsApp(event)">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 24px;">
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 0.9rem; color: #475569;">Adınız Soyadınız</label>
                        <input type="text" id="wa_name" required placeholder="Ahmet Yılmaz" style="width: 100%; padding: 14px; border: 1px solid #e2e8f0; border-radius: 12px; outline: none; transition: all 0.2s;" onfocus="this.style.borderColor='#2563eb'; this.style.boxShadow='0 0 0 4px rgba(37, 99, 235, 0.1)'">
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 0.9rem; color: #475569;">Telefon Numaranız</label>
                        <input type="tel" id="wa_phone" required placeholder="05xx xxx xx xx" style="width: 100%; padding: 14px; border: 1px solid #e2e8f0; border-radius: 12px; outline: none; transition: all 0.2s;" onfocus="this.style.borderColor='#2563eb'; this.style.boxShadow='0 0 0 4px rgba(37, 99, 235, 0.1)'">
                    </div>
                </div>
                <div style="margin-bottom: 32px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 0.9rem; color: #475569;">Sorunuz</label>
                    <textarea id="wa_question" required rows="4" placeholder="Merak ettiğiniz konuyu buraya yazın..." style="width: 100%; padding: 14px; border: 1px solid #e2e8f0; border-radius: 12px; outline: none; resize: none; transition: all 0.2s;" onfocus="this.style.borderColor='#2563eb'; this.style.boxShadow='0 0 0 4px rgba(37, 99, 235, 0.1)'"></textarea>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 16px; font-size: 1.1rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; display: flex; align-items: center; justify-content: center; gap: 10px; background: #25d366;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M13.601 2.326A7.854 7.854 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.933 7.933 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93a7.898 7.898 0 0 0-2.327-5.607zM7.994 14.52a6.573 6.573 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.557 6.557 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592zm3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.729.729 0 0 0-.529.247c-.182.198-.691.677-.691 1.654 0 .977.71 1.916.81 2.049.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232z"/>
                    </svg>
                    WhatsApp ile Sor
                </button>
            </form>
        </div>

        <!-- Contact CTA -->
        <div style="margin-top: 60px; background: var(--primary-color); padding: 40px; border-radius: 24px; text-align: center; color: white; position: relative; overflow: hidden;">
            <div style="position: absolute; top: -50px; right: -50px; width: 150px; height: 150px; background: rgba(255,255,255,0.05); border-radius: 50%;"></div>
            <h3 style="color: white; font-size: 1.5rem; margin-bottom: 12px; position: relative; z-index: 1;">Aklınızda başka bir soru mu var?</h3>
            <p style="opacity: 0.9; margin-bottom: 24px; position: relative; z-index: 1;">Ekibimizle doğrudan iletişime geçmekten çekinmeyin.</p>
            <a href="{{ route('contact') }}" class="btn" style="background: white; color: var(--primary-color); padding: 14px 32px; font-weight: 700; font-size: 1rem;">Bize Ulaşın</a>
        </div>
    </div>
</div>

<style>
    .faq-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);
        border-color: #cbd5e1;
    }

    .faq-item.active {
        border-color: #2563eb;
        box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.1);
    }

    .faq-item.active .faq-trigger {
        background: #f8faff;
    }

    .faq-item.active .faq-icon {
        background: #2563eb;
        transform: rotate(180deg);
    }

    .faq-item.active .faq-icon svg {
        color: white;
    }

    .faq-item.active .faq-answer {
        max-height: 500px; /* Adjust if answers are very long */
        opacity: 1;
        padding-top: 0;
    }
</style>

<script>
    function sendWhatsApp(event) {
        event.preventDefault();
        const name = document.getElementById('wa_name').value;
        const phone = document.getElementById('wa_phone').value;
        const question = document.getElementById('wa_question').value;
        
        const message = `Merhaba, S.S.S. sayfasından bir sorum var:%0A%0A*Ad Soyad:* ${name}%0A*Telefon:* ${phone}%0A*Soru:* ${question}`;
        const whatsappUrl = `https://wa.me/905426799611?text=${message}`;
        
        window.open(whatsappUrl, '_blank');
    }

    function toggleFaq(button) {
        const item = button.parentElement;
        const answer = item.querySelector('.faq-answer');
        const isActive = item.classList.contains('active');

        // Close all other FAQs (Optional - remove if you want multiple open)
        document.querySelectorAll('.faq-item').forEach(el => {
            if (el !== item) {
                el.classList.remove('active');
                el.querySelector('.faq-answer').style.maxHeight = '0';
                el.querySelector('.faq-answer').style.opacity = '0';
            }
        });

        if (!isActive) {
            item.classList.add('active');
            answer.style.maxHeight = answer.scrollHeight + 'px';
            answer.style.opacity = '1';
        } else {
            item.classList.remove('active');
            answer.style.maxHeight = '0';
            answer.style.opacity = '0';
        }
    }
</script>
@endsection
