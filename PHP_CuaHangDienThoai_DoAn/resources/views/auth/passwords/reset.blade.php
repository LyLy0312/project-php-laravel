@extends('layouts.main')

@section('content')
<div class="auth-container"
     style="min-height: 80vh; display: flex; justify-content: center; align-items: center; background: linear-gradient(180deg, #e6f9ff, #ffffff);">

    <div class="auth-card"
         style="background: white; width: 400px; padding: 30px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">

        <h2 style="text-align: center; color: #0099cc; margin-bottom: 20px;">Đặt lại mật khẩu</h2>

        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div class="form-group" style="margin-bottom: 15px;">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" required value="{{ old('email') }}"
                       style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 8px;">
            </div>

            {{-- Mật khẩu mới --}}
            <div class="form-group" style="margin-bottom: 15px; position: relative;">
                <label for="password" style="font-weight: 600;">Mật khẩu mới</label>
                <input id="password" type="password" name="password" required
                       placeholder="Nhập mật khẩu mới"
                       style="width: 100%; padding: 10px 42px 10px 10px; border: 1px solid #ccc; border-radius: 8px; font-size: 14px; box-sizing: border-box; height: 42px;">

                {{-- Nút hiển thị mật khẩu --}}
                <span id="togglePassword"
                      style="position: absolute; margin-top: 7px; right: 12px; top: 30px; cursor: pointer; color: #aaa; font-size: 18px; transition: color 0.3s;">
                    <i id="eyeIcon" class="fas fa-eye"></i>
                </span>

                @error('password')
                    <div style="color: red; font-size: 14px; margin-top: 5px;">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            {{-- Xác nhận mật khẩu --}}
            <div class="form-group" style="margin-bottom: 15px; position: relative;">
                <label for="password_confirmation" style="font-weight: 600;">Xác nhận mật khẩu</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required
                       placeholder="Nhập lại mật khẩu"
                       style="width: 100%; padding: 10px 42px 10px 10px; border: 1px solid #ccc; border-radius: 8px; font-size: 14px; box-sizing: border-box; height: 42px;">

                <span id="togglePasswordConfirmation"
                      style="position: absolute; margin-top: 7px; right: 12px; top: 30px; cursor: pointer; color: #aaa; font-size: 18px; transition: color 0.3s;">
                    <i id="eyeIconConfirmation" class="fas fa-eye"></i>
                </span>
            </div>

            <button type="submit"
                    style="width: 100%; padding: 12px; background-color: #0099cc; color: white; border: none; border-radius: 8px; font-weight: bold; transition: background 0.3s;">
                Đặt lại mật khẩu
            </button>
        </form>
    </div>
</div>

{{-- Font Awesome --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

{{-- Script hiển thị/ẩn mật khẩu --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        function setupToggle(inputId, iconId, toggleId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            const toggle = document.getElementById(toggleId);

            toggle.addEventListener('click', function() {
                const show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                icon.classList.toggle('fa-eye');
                icon.classList.toggle('fa-eye-slash');
            });

            toggle.addEventListener('mouseenter', function() {
                toggle.style.color = '#0099cc';
            });
            toggle.addEventListener('mouseleave', function() {
                toggle.style.color = '#aaa';
            });
        }

        setupToggle('password', 'eyeIcon', 'togglePassword');
        setupToggle('password_confirmation', 'eyeIconConfirmation', 'togglePasswordConfirmation');
    });
</script>
@endsection
