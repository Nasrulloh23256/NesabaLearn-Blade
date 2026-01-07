{{-- Layout untuk halaman autentikasi (login/register/forgot). --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title')</title>

    {{-- Memuat aset standar yang diperlukan form autentikasi. --}}    
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Gaya khusus halaman autentikasi, termasuk slider gambar. --}}
    <style>
        body {
            background: #050B1A;
            color: rgba(255, 255, 255, 0.9);
        }

        .auth-slider {
            position: relative;
            width: 100%;
            height: 100%;
            overflow: hidden;
            border-radius: 24px;
        }

        .auth-slide {
            position: absolute;
            inset: 0;
            opacity: 0;
            transform: scale(1.05);
            transition: opacity 0.9s ease, transform 0.9s ease;
        }

        .auth-slide.is-active {
            opacity: 1;
            transform: scale(1);
            z-index: 5;
        }

        .auth-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .auth-slide::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(10, 25, 49, 0.65) 0%, rgba(10, 25, 49, 0.85) 100%);
            z-index: 2;
        }

        .auth-slider-brand {
            position: absolute;
            top: 22px;
            left: 24px;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 10px 18px;
            border-radius: 18px;
            background: rgba(6, 13, 27, 0.45);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(120, 144, 255, 0.25);
            box-shadow: 0 18px 28px rgba(6, 13, 27, 0.25);
            z-index: 16;
        }

        .auth-slider-brand .brand-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            border-radius: 11px;
            background: linear-gradient(130deg, #47D3FF 0%, #7961FF 55%, #FF5BC6 100%);
            box-shadow: 0 10px 18px rgba(121, 97, 255, 0.35);
        }

        .auth-slider-brand .brand-icon img {
            width: 22px;
            height: 22px;
            object-fit: contain;
        }

        .auth-slider-brand .brand-text {
            font-size: 20px;
            font-weight: 700;
            background: linear-gradient(90deg, #47D3FF 0%, #7961FF 52%, #FF5BC6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .auth-slider-dots {
            position: absolute;
            bottom: 28px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            align-items: center;
            gap: 10px;
            z-index: 15;
        }

        .auth-slider-dot {
            width: 11px;
            height: 11px;
            border-radius: 9999px;
            border: 2px solid rgba(255, 255, 255, 0.6);
            background: transparent;
            padding: 0;
            transition: transform 0.3s ease, background 0.3s ease, border-color 0.3s ease;
            cursor: pointer;
        }

        .auth-slider-dot.is-active {
            transform: scale(1.15);
            background: linear-gradient(90deg, #47D3FF 0%, #7961FF 60%, #FF5BC6 100%);
            border-color: rgba(255, 255, 255, 0.9);
        }

        .auth-slider-dot:focus-visible {
            outline: 2px solid rgba(132, 197, 255, 0.7);
            outline-offset: 2px;
        }

        .text-gradient-primary {
            background: linear-gradient(90deg, #47D3FF 0%, #7961FF 55%, #FF5BC6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .auth-card {
            background: rgba(11, 19, 36, 0.92);
            border-radius: 28px;
            border: none;
            padding: clamp(2.75rem, 5vw, 4rem);
            display: flex;
            flex-direction: column;
            gap: 32px;
            width: min(420px, 100%);
            box-shadow: 0 32px 80px rgba(5, 12, 30, 0.45);
            backdrop-filter: blur(24px);
        }

        .auth-card-header p {
            color: rgba(255, 255, 255, 0.65);
            font-size: 0.95rem;
            margin-top: 6px;
        }

        .auth-card-header h2 {
            font-size: clamp(1.9rem, 3vw, 2.4rem);
            font-weight: 800;
            margin: 0;
        }

        .auth-field {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .auth-label {
            font-size: 0.9rem;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.78);
        }

        .auth-input {
            width: 100%;
            border-radius: 14px;
            padding: 14px 18px;
            border: 1px solid rgba(255, 255, 255, 0.14);
            background: rgba(15, 31, 61, 0.9);
            color: #ffffff;
            font-size: 0.95rem;
            transition: border 0.2s ease, box-shadow 0.2s ease;
        }

        .auth-input::placeholder {
            color: rgba(226, 232, 255, 0.45);
        }

        .auth-input:focus {
            outline: none;
            border-color: rgba(121, 97, 255, 0.8);
            box-shadow: 0 0 0 4px rgba(121, 97, 255, 0.15);
        }

        .auth-password-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .auth-input-password {
            padding-right: 48px;
        }

        .password-toggle {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            border-radius: 999px;
            border: none;
            background: rgba(255, 255, 255, 0.08);
            color: rgba(255, 255, 255, 0.75);
            cursor: pointer;
            transition: background 0.2s ease, color 0.2s ease;
        }

        .password-toggle:hover {
            background: rgba(121, 97, 255, 0.2);
            color: rgba(255, 255, 255, 0.9);
        }

        .password-toggle svg {
            width: 18px;
            height: 18px;
            pointer-events: none;
        }

        .password-toggle .icon-hidden {
            display: none;
        }

        .password-toggle.is-visible .icon-visible {
            display: none;
        }

        .password-toggle.is-visible .icon-hidden {
            display: block;
        }

        .auth-remember {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.72);
        }

        .auth-checkbox {
            width: 16px;
            height: 16px;
            border-radius: 4px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            accent-color: #47D3FF;
            background: transparent;
        }

        .auth-submit {
            width: 100%;
            border: none;
            border-radius: 999px;
            padding: 14px 18px;
            font-weight: 600;
            font-size: 1rem;
            letter-spacing: 0.01em;
            color: #ffffff;
            background: linear-gradient(90deg, #47D3FF 0%, #7961FF 55%, #FF5BC6 100%);
            box-shadow: 0 20px 45px rgba(71, 126, 255, 0.35);
            transition: transform 0.18s ease, filter 0.18s ease;
            cursor: pointer;
        }

        .auth-submit:hover {
            filter: brightness(0.94);
            transform: translateY(-1px);
        }

        .auth-submit:focus-visible {
            outline: 3px solid rgba(121, 97, 255, 0.5);
            outline-offset: 4px;
        }

        .auth-footer {
            text-align: center;
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.6);
        }

        .auth-footer .gradient-link {
            margin-left: 4px;
        }
    </style>

    <style>
        .gradient-link {
            position: relative;
            display: inline-flex;
            align-items: center;
            background: linear-gradient(90deg, #47D3FF 0%, #7961FF 55%, #FF5BC6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 600;
            transition: filter 0.22s ease;
        }

        .gradient-link::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: -4px;
            width: 100%;
            height: 2px;
            border-radius: 999px;
            background: linear-gradient(90deg, rgba(71, 211, 255, 0.45) 0%, rgba(121, 97, 255, 0.45) 50%, rgba(255, 91, 198, 0.45) 100%);
            transition: opacity 0.22s ease, background 0.22s ease;
            opacity: 0.7;
        }

        .gradient-link:hover {
            filter: brightness(0.88);
        }

        .gradient-link:hover::after {
            background: linear-gradient(90deg, #47D3FF 0%, #7961FF 55%, #FF5BC6 100%);
            opacity: 1;
        }
    </style>

    {{-- stack styles --}}
    @stack('styles')
</head>
<body class="bg-[#050B1A] antialiased text-white/90">
    <div class="min-h-screen w-screen flex items-stretch justify-center p-4 md:p-6 lg:p-8">
        <div class="flex flex-col md:flex-row w-full max-w-9xl border border-white/10 bg-white/5 backdrop-blur-xl rounded-3xl shadow-[0_30px_80px_rgba(5,10,30,0.45)] overflow-hidden">
            <!-- Left Panel - Branding & Copy -->
            <div class="hidden md:flex w-full md:w-1/2 p-8 md:p-12 bg-[var(--color-primary-dark)] text-white space-y-6 relative overflow-hidden flex-col justify-between">
                @php
                    $authSlides = [
                        ['src' => asset('img/placeholder/login1.jpeg'), 'alt' => 'Kegiatan belajar NesabaLearn'],
                        ['src' => asset('img/placeholder/login2.jpeg'), 'alt' => 'Mentor mendampingi peserta NesabaLearn'],
                        ['src' => asset('img/placeholder/login3.jpeg'), 'alt' => 'Suasana kelas interaktif NesabaLearn'],
                    ];
                @endphp
                <div class="absolute inset-0 z-0">
                    <div class="auth-slider" data-auth-slider>
                        <div class="auth-slider-brand">
                            <span class="brand-icon">
                                <img src="{{ asset('img/logo/nesabalearn-logo.png') }}" alt="Logo NesabaLearn">
                            </span>
                            <span class="brand-text">NesabaLearn</span>
                        </div>
                        @foreach ($authSlides as $index => $slide)
                            <div class="auth-slide {{ $index === 0 ? 'is-active' : '' }}" data-slide="{{ $index }}">
                                <img src="{{ $slide['src'] }}" alt="{{ $slide['alt'] }}">
                            </div>
                        @endforeach
                        <div class="auth-slider-dots" data-auth-slider-dots>
                            @foreach ($authSlides as $index => $slide)
                                <button type="button"
                                    class="auth-slider-dot {{ $index === 0 ? 'is-active' : '' }}"
                                    data-slide-to="{{ $index }}"
                                    aria-label="Tampilkan slide {{ $index + 1 }}">
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="relative z-10 space-y-6">
                    {{-- content and copywriting --}}
                    <div class="space-y-4">
                        <h1 class="text-3xl md:text-4xl font-semibold bg-gradient-to-r from-[#47D3FF] via-[#7961FF] to-[#FF5BC6] bg-clip-text text-transparent">NesabaLearn</h1>
                        <p class="text-[var(--color-primary-light)] leading-relaxed">Platform pembelajaran online yang dirancang untuk membantu Anda mencapai potensi terbaik.</p>
                    </div>
                </div>
                <!-- Logo Section -->
                <div class="relative z-10 flex justify-end items-center space-x-4 mt-8">
                    <img src="/assets/images/logo/diktisaintek.png" alt="Dikti Saintek Logo" class="w-10 h-10 object-contain">
                    <img src="/assets/images/logo/smkn-1-bangil.png" alt="SMKN 1 Bangil Logo" class="w-10 h-10 object-contain">
                    <img src="/assets/images/logo/unesa.png" alt="Unesa Logo" class="w-10 h-10 object-contain">
                </div>
            </div>
            <!-- Right Panel - Content -->
            <div class="w-full h-full md:w-1/2 p-6 md:p-12 bg-gradient-to-br from-[#060C1D] via-[#091534] to-[#111B3B] flex items-center justify-center">
                <div class="w-full flex items-center justify-center">
                    @yield('content')
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Menghidupkan slider visual di sisi kiri halaman login.
            const slider = document.querySelector('[data-auth-slider]');
            if (!slider) return;

            const slides = Array.from(slider.querySelectorAll('[data-slide]'));
            const dots = Array.from(slider.querySelectorAll('[data-slide-to]'));
            if (slides.length <= 1) return;

            let current = 0;
            let timerId;
            const interval = 6000;

            const setActive = (index) => {
                slides[current].classList.remove('is-active');
                dots[current]?.classList.remove('is-active');
                current = index;
                slides[current].classList.add('is-active');
                dots[current]?.classList.add('is-active');
            };

            const goTo = (index) => {
                const target = (index + slides.length) % slides.length;
                setActive(target);
            };

            const start = () => {
                stop();
                timerId = setInterval(() => {
                    goTo(current + 1);
                }, interval);
            };

            const stop = () => {
                if (timerId) {
                    clearInterval(timerId);
                    timerId = null;
                }
            };

            dots.forEach((dot, idx) => {
                dot.addEventListener('click', () => {
                    if (idx === current) return;
                    goTo(idx);
                    start();
                });
            });

            slider.addEventListener('mouseenter', stop);
            slider.addEventListener('mouseleave', start);

            start();

            // Aksi untuk menampilkan/sembunyikan password pada field yang mendukung.
            document.querySelectorAll('[data-toggle-password]').forEach((button) => {
                const targetId = button.getAttribute('data-toggle-password');
                const input = document.getElementById(targetId);
                if (!input) return;

                button.addEventListener('click', () => {
                    const isPassword = input.type === 'password';
                    input.type = isPassword ? 'text' : 'password';
                    button.classList.toggle('is-visible', isPassword);
                    button.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
                });
            });
        });
    </script>

    {{-- stack scripts --}}
    @stack('scripts')
</body>
</html>
