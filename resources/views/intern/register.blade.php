@extends('layouts.intern.internLayout')

@section('styles')
<style type="text/css" rel="stylesheet">
    body {
        background-color: #fff;
    }
</style>
@endsection

@section('content')

<!-- Navigation Bar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white py-3">
    <div class="container d-flex justify-content-start align-items-center">
        <!-- INTERNPLUS -->
        <a class="navbar-brand fw-bold me-3" href="{{url('intern')}}" style="font-size:40px;">INTERNPLUS</a>

        <!-- Language Dropdown -->
        <div class="dropdown" style="display: inline-block;">
            <button class="btn btn-white" style="border:none;" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
                <span id="dropdownLabel">EN</span> <i class="bi bi-chevron-down"></i>
            </button>
            <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                <li><a class="dropdown-item" href="#" onclick="updateLanguage('en')">EN</a></li>
                <li><a class="dropdown-item" href="#" onclick="updateLanguage('th')">THAI</a></li>
                <li><a class="dropdown-item" href="#" onclick="updateLanguage('my')">MYAN</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Registration Section -->
<div class="container mt-5">
    <div class="card registration-card" style="background-color:#f3f5fc;border: 1px solid #B1BBE7;">
        <div class="row g-0">
            <div class="col-md-6 registration-image" style="display:flex; display:flex; justify-content:center;">
                <img src="{{ secure_asset('assets/img/pencil.png') }}" alt="Registration Visual" style="width:350px;" class="img-fluid">
            </div>
            <div class="col-md-6">
                <div class="card-body">
                    <h2 class="card-title" style="font-size:48px;" data-translate="REGISTER">REGISTER</h2>
                    @if ($errors->any())
                    <div class="alert alert-danger" role="alert" style="margin-bottom:20px;">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                            <li data-translate="{{ $error }}">{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                    <form action="{{ route('intern.register.submit') }}" method="POST">
                        @csrf
                        <p style="margin:0;" data-translate="First Name">First Name</p>
                        <div class="mb-3 input-group" style="box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);">
                            <span class="input-group-text" style="border:0;background-color:#fff;"><i class="bi bi-person"></i></span>
                            <input type="text" class="form-control" id="firstName" name="first_name" style="border:0;" required value="{{ old('first_name') }}">
                        </div>
                        <p style="margin:0;" data-translate="Last Name">Last Name</p>
                        <div class="mb-3 input-group" style="box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);">
                            <span class="input-group-text" style="border:0;background-color:#fff;"><i class="bi bi-person-check"></i></span>
                            <input type="text" class="form-control" id="lastName" name="last_name" style="border:0;" required value="{{ old('last_name') }}">
                        </div>
                        <p style="margin:0;" data-translate="Email Address">Email Address</p>
                        <div class="mb-3 input-group" style="box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);">
                            <span class="input-group-text" style="border:0;background-color:#fff;"><i class="bi bi-envelope"></i></span>
                            <input type="email" class="form-control" style="border:0;" id="email" name="email" placeholder="" required value="{{ old('email') }}">
                        </div>
                        <p style="margin:0;" data-translate="Password">Password</p>
                        <div class="mb-3 input-group" style="box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);">
                            <span class="input-group-text" style="border:0;background-color:#fff;"><i class="bi bi-lock"></i></span>
                            <input type="password" class="form-control" id="password" name="password" style="border:0;" aria-label="Password" required>
                            <span class="input-group-text" style="cursor: pointer;border:0;background-color:#fff;" onclick="togglePasswordVisibility()">
                                <i class="bi bi-eye-slash" style="border:0;" id="toggleIcon"></i>
                            </span>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-black w-100 mb-3" style="background-color:#474bc2;color:white; border:0; border-radius:4px;">
                                Register
                            </button>
                        </div>
                        <div class="social-login text-center d-flex justify-content-center">
                            <a href="{{ route('login.facebook', ['role' => 'intern']) }}" class="btn social-btn me-2" id="facebook-btn" style="text-decoration: none;">
                                <i class="bi bi-facebook"></i> facebook
                            </a>

                            <a href="{{ route('login.google', ['role' => 'intern']) }}" class="btn social-btn me-2" id="facebook-btn" style="text-decoration: none;">
                                <i class="bi bi-google"></i> Google
                            </a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('script')
<script type="text/javascript">
    function togglePasswordVisibility() {
        var passwordInput = document.getElementById('password');
        var toggleIcon = document.getElementById('toggleIcon');
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            toggleIcon.classList.replace('bi-eye-slash', 'bi-eye');
        } else {
            passwordInput.type = 'password';
            toggleIcon.classList.replace('bi-eye', 'bi-eye-slash');
        }
    }

    // Function to update language and translate all elements
    async function updateLanguage(language) {
        document.getElementById('dropdownLabel').textContent = language.toUpperCase();

        // ✅ Save the selected language in localStorage
        localStorage.setItem('selectedLanguage', language);

        // ✅ Define translations for static text (placeholders, buttons, etc.)
        const translations = {
            'en': {
                'emailPlaceholder': ""
            },
            'th': {
                'emailPlaceholder': ""
            },
            'my': {
                'emailPlaceholder': ""
            }
        };

        // ✅ Update placeholders
        const searchInput = document.getElementById('searchInput');
        if (searchInput) {
            searchInput.setAttribute("placeholder", translations[language]?.searchPlaceholder || translations['en'].searchPlaceholder);
        }

        const emailInput = document.getElementById('email');
        if (emailInput) {
            emailInput.setAttribute("placeholder", translations[language]?.emailPlaceholder || translations['en'].emailPlaceholder);
        }

        // ✅ Update text content using predefined translations or Google Translate API
        const elementsToTranslate = document.querySelectorAll('[data-translate]');
        for (const element of elementsToTranslate) {
            const key = element.getAttribute('data-translate');

            if (translations[language][key]) {
                element.innerText = translations[language][key];
            } else {
                // Use Google Translate API if predefined translation is unavailable
                const translatedText = await translateText(key, language);
                element.innerText = translatedText;
            }
        }
    }

    // ✅ Function to translate text using Google Translate API
    async function translateText(text, targetLanguage) {
        try {
            const response = await fetch(
                `https://translate.googleapis.com/translate_a/single?client=gtx&sl=auto&tl=${targetLanguage}&dt=t&q=${encodeURIComponent(text)}`
            );
            const data = await response.json();
            return data[0][0][0]; // Extract the translated text
        } catch (error) {
            console.error('Translation error:', error);
            return text; // Fallback to the original text if translation fails
        }
    }
</script>

@endsection