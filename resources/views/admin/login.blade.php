@extends('layouts.app')

@section('content')
<div style="padding: 180px 0; background: #f8fafc;">
    <div class="container" style="max-width: 500px;">
        <div style="background: white; padding: 40px; border-radius: 24px; box-shadow: var(--shadow);">
            <h2 style="margin-bottom: 32px; text-align: center;">Yönetici Girişi</h2>
            
            @if(session('error'))
                <div style="background: #fee2e2; color: #ef4444; padding: 12px; border-radius: 12px; margin-bottom: 24px;">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('admin.login.submit') }}" method="POST" autocomplete="off">
                @csrf
                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 500;">Kullanıcı Adı</label>
                    <input type="text" name="username" required autocomplete="off" style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 12px; outline: none;">
                </div>
                <div style="margin-bottom: 32px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 500;">Şifre</label>
                    <input type="password" name="password" required autocomplete="new-password" style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 12px; outline: none;">
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">Giriş Yap</button>
            </form>
        </div>
    </div>
</div>
@endsection
