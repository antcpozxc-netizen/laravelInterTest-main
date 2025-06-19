@extends('layouts.intern.internLayout')

@section('styles')
<style rel="stylesheet" type="text/css">
    body {
        background-color: #fff;
    }

    .card {
        width: 50%;
        /* Adjust width to match the photo */
        height: 400px;
        /* Fixed height for the card */
        padding: 20px;
        background-color: #F3F5FC;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        /* Space between top and bottom content */
    }

    .card h3 {
        font-size: 24px;
        margin-bottom: 15px;
    }

    .card p {
        font-size: 14px;
        margin-bottom: 20px;
        color: #666;
    }

    .form-control {
        height: 40px;
        margin-bottom: 20px;
        border: 1px solid #ccc;
        /* Default border color */
        border-radius: 4px;
        padding: 10px;
        width: 70%;
        /* Adjust width of the input box */
        margin: 0 auto;
        /* Center the input box */
    }

    input {
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        color: #697077;
        border: 1px solid #ccc;
        /* Default border color */
    }

    .btn-primary {
        height: 40px;
        background-color: #474BC2;
        border: none;
        border-radius: 5px;
        font-size: 16px;
        width: 40%;
        /* Match the width of the input box */
        margin: 0 auto;
        /* Center the button */
    }

    .btn-primary:hover {
        background-color: #686bc5;
    }

    .code-input {
        display: flex;
        justify-content: center;
        margin-bottom: 20px;
    }

    .code-input input {
        width: 50px;
        height: 50px;
        text-align: center;
        font-size: 18px;
        margin: 0 2px;
        /* Adjust the space between input boxes */
        border: 1px solid #B5B6B6;
        /* Default border color */
        box-shadow: none;
        transition: border-color 0.3s ease;
        /* Smooth transition for border color */
    }

    .code-input input:focus {
        border-color: #474BC2;
        /* Border color when focused */
        outline: none;
        /* Remove default outline */
        cursor: text;
        /* Change cursor to text when focused */
    }

    .password-input-container {
        position: relative;
        width: 70%;
        /* Match the width of the input box */
        margin: 0 auto;
        /* Center the container */
    }

    .input-wrapper {
        position: relative;
    }

    .input-wrapper .password-toggle {
        position: absolute;
        right: 10px;
        /* Positions icon inside the input */
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
        font-size: 18px;
        color: #333;
    }

    .input-wrapper .password-toggle:hover {
        color: #474BC2;
    }

    .form-label {
        display: block;
        margin-bottom: 5px;
        font-size: 14px;
        color: #333;
        text-align: left;
        margin-left: 15%;
        /* Align with the input box */
    }

    #passwordResetSuccessCard .card {
        width: 70%;
        /* Match design */
        padding: 20px;
        background-color: #F3F5FC;
        text-align: center;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    #passwordResetSuccessCard h3 {
        font-size: 20px;
        font-weight: bold;
        margin-bottom: 10px;
    }

    #passwordResetSuccessCard p {
        font-size: 14px;
        color: #666;
        margin-bottom: 20px;
    }

    #passwordResetSuccessCard .btn-primary {
        width: 30%;
        background-color: #474BC2;
        border: none;
        border-radius: 5px;
        font-size: 16px;
    }

    #passwordResetSuccessCard .btn-primary:hover {
        background-color: #686bc5;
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

<!-- Forgot Password Card -->
<div class="container" id="emailCard">
    <div class="card mx-auto" style="border: 1px solid #B1BBE7;">
        <div class="card-body text-center">
            <h3 data-translate="FORGOT PASSWORD?">FORGOT PASSWORD?</h3>
            <p style="color:#000;">Enter your email to reset your password</p>
            <form class="text-center">
                <div class="form-group">
                    <input type="email" class="form-control" id="email" placeholder="Enter your email" required>
                </div>
            </form>
        </div>
        <div class="text-center" style="border: none;">
            <button id="sendCodeBtn" type="button" class="btn btn-primary" onclick="showCodeCard()">
                <span class="spinner-border spinner-border-sm d-none" id="sendCodeSpinner" role="status" aria-hidden="true"></span>
                <span id="sendCodeText" data-translate="Send 5-digit code">Send 5-digit code</span>
            </button>
        </div>
    </div>
</div>

<!-- Enter Code Card -->
<div class="container" id="codeCard" style="display: none;">
    <div class="card mx-auto" style="border: 1px solid #B1BBE7;">
        <div class="card-body text-center">
            <h3 data-translate="ENTER YOUR CODE">ENTER YOUR CODE</h3>
            <p><span data-translate="We sent a code to">We sent a code to</span> <b><span id="userEmail"></span></b></p>
            <div class="code-input">
                <input type="text" maxlength="1" class="form-control" id="code1">
                <input type="text" maxlength="1" class="form-control" id="code2">
                <input type="text" maxlength="1" class="form-control" id="code3">
                <input type="text" maxlength="1" class="form-control" id="code4">
                <input type="text" maxlength="1" class="form-control" id="code5">
            </div>
            <p style="margin-bottom:0;" data-translate="If you didn't receive the code?">If you didn't receive the code? </p>
            <a href="#" style="text-decoration:none; color:#474BC2;" onclick="resendCode()">RESEND</a>
        </div>
        <div class="text-center" style="border: none;">
            <button id="continueBtn" type="button" class="btn btn-primary" onclick="submitCode()">
                <span class="spinner-border spinner-border-sm d-none" id="continueSpinner" role="status" aria-hidden="true"></span>
                <span id="continueText" data-translate="Continue">Continue</span>
            </button>

        </div>
    </div>
</div>

<!-- Set New Password Card -->
<div class="container" id="newPasswordCard" style="display: none;">
    <div class="card mx-auto" style="border: 1px solid #B1BBE7; width: 50%; height: 400px; padding: 20px; background-color: #F3F5FC; display: flex; flex-direction: column; justify-content: space-between;">
        <div class="card-body text-center" style="padding: 0;">
            <h3 data-translate="NEW PASSWORD" style="font-size: 24px; margin-bottom: 15px;" data-translate="NEW PASSWORD">NEW PASSWORD</h3>
            <p style="color: #000; font-size: 14px; margin-bottom: 20px;" data-translate="Must be at least 8 characters.">Must be at least 8 characters.</p>

            <div class="password-input-container" style="position: relative; width: 70%; margin: 0 auto;">
                <label for="newPassword" class="form-label" style="display: block; margin-bottom: 5px; font-size: 14px; color: #333; text-align: left; margin-left: 0%;" data-translate="Password">Password</label>
                <div class="input-wrapper" style="position: relative; width: 100%;">
                    <input type="password" class="form-control" id="newPassword" required style="height: 40px; border: 1px solid #ccc; border-radius: 4px; padding: 10px 40px 10px 10px; width: 100%; margin: 0; background-color: #fff; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); color: #697077;">
                    <i class="bi bi-eye-slash password-toggle" onclick="togglePassword('newPassword', this)" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer; font-size: 18px; color: #333; background-color: #fff; height: 40px; line-height: 40px; padding: 0 5px; border-top:1px solid #ccc;border-bottom:1px solid #ccc;"></i>
                </div>
            </div>

            <div class="password-input-container" style="position: relative; width: 70%; margin: 20px auto 0;">
                <label for="confirmPassword" class="form-label" style="display: block; margin-bottom: 5px; font-size: 14px; color: #333; text-align: left; margin-left: 0%;" data-translate="Confirm Password">Confirm Password</label>
                <div class="input-wrapper" style="position: relative; width: 100%;">
                    <input type="password" class="form-control" id="confirmPassword" required style="height: 40px; border: 1px solid #ccc; border-radius: 4px; padding: 10px 40px 10px 10px; width: 100%; margin: 0; background-color: #fff; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); color: #697077;">
                    <i class="bi bi-eye-slash password-toggle" onclick="togglePassword('confirmPassword', this)" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer; font-size: 18px; color: #333; background-color: #fff; height: 40px; line-height: 40px; padding: 0 5px; border-top:1px solid #ccc;border-bottom:1px solid #ccc;"></i>
                </div>
            </div>
        </div>

        <div class="text-center" style="border: none;">
            <button id="setPasswordBtn" type="button" class="btn btn-primary" onclick="setNewPassword()" style="height: 40px; background-color: #474BC2; border: none; border-radius: 5px; font-size: 16px; width: 40%; color: #fff;">
                <span class="spinner-border spinner-border-sm d-none" id="setPasswordSpinner" role="status" aria-hidden="true"></span>
                <span id="setPasswordText" data-translate="Set Password">Set new password</span>
            </button>

        </div>
    </div>
</div>

<!-- Password Reset Success Card -->
<div class="container" id="passwordResetSuccessCard" style="display: none;">
    <div class="card mx-auto" style="border: 1px solid #B1BBE7;">
        <div class="card-body text-center">
            <h3 data-translate="PASSWORD RESET SUCCESSFUL">PASSWORD RESET SUCCESSFUL</h3>
            <p data-translate="Your password has been reset. You can sign in to use InternPlus now.">Your password has been reset. You can <br> sign in to use InternPlus now.</p>
            <img src="../assets/img/login.png" alt="Success Icon" style="width: 120px; margin: 20px 0;">
            <br>
            <div class="text-center">
                <button type="button" class="btn btn-primary" onclick="redirectToLogin()" data-translate="Login">Login</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script type="text/javascript">
    // ========== แปลภาษา ==========
    async function updateLanguage(language) {
        document.getElementById('dropdownLabel').textContent = language.toUpperCase();
        localStorage.setItem('selectedLanguage', language);

        const translations = {
            'en': {
                'emailPlaceholder': "Enter your email"
            },
            'th': {
                'emailPlaceholder': "ใส่อีเมลของคุณ"
            },
            'my': {
                'emailPlaceholder': "သင့် အီးမဲလ်ကို ရိုက်ထည့်ပါ"
            }
        };

        const searchInput = document.getElementById('searchInput');
        if (searchInput) {
            searchInput.setAttribute("placeholder", translations[language]?.searchPlaceholder || translations['en'].searchPlaceholder);
        }

        const emailInput = document.getElementById('email');
        if (emailInput) {
            emailInput.setAttribute("placeholder", translations[language]?.emailPlaceholder || translations['en'].emailPlaceholder);
        }

        const elementsToTranslate = document.querySelectorAll('[data-translate]');
        for (const element of elementsToTranslate) {
            const key = element.getAttribute('data-translate');
            if (translations[language][key]) {
                element.innerText = translations[language][key];
            } else {
                const translatedText = await translateText(key, language);
                element.innerText = translatedText;
            }
        }
    }

    async function translateText(text, targetLanguage) {
        try {
            const response = await fetch(`https://translate.googleapis.com/translate_a/single?client=gtx&sl=auto&tl=${targetLanguage}&dt=t&q=${encodeURIComponent(text)}`);
            const data = await response.json();
            return data[0][0][0];
        } catch (error) {
            console.error('Translation error:', error);
            return text;
        }
    }

    // ========== Forgot Password ระบบใหม่ ==========

    let codeTimeoutTimer;

    // 1. ส่ง Email และแสดงฟอร์มกรอกโค้ด
    function showCodeCard() {
        const email = document.getElementById('email').value;
        const sendBtn = document.getElementById('sendCodeBtn');
        const spinner = document.getElementById('sendCodeSpinner');
        const text = document.getElementById('sendCodeText');

        if (!email) {
            alert('Please enter your email.');
            return;
        }

        spinner.classList.remove('d-none');
        text.classList.add('d-none');
        sendBtn.disabled = true;

        fetch('/intern/forgot_pw/send-code', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    email
                })
            })
            .then(async response => {
                spinner.classList.add('d-none');
                text.classList.remove('d-none');
                sendBtn.disabled = false;

                if (response.ok) {
                    document.getElementById('emailCard').style.display = 'none';
                    document.getElementById('codeCard').style.display = 'block';
                    document.getElementById('userEmail').textContent = email;
                    document.getElementById('code1').focus();
                    startCodeTimeout(); // เริ่มนับถอยหลัง
                } else {
                    const data = await response.json();
                    alert(data.message);
                }
            })
            .catch(error => {
                spinner.classList.add('d-none');
                text.classList.remove('d-none');
                sendBtn.disabled = false;
                console.error('Error:', error);
                alert('Something went wrong.');
            });
    }

    // 2. ส่งโค้ดยืนยัน
    function submitCode() {
        const email = document.getElementById('email').value;
        const code = [
            document.getElementById('code1').value,
            document.getElementById('code2').value,
            document.getElementById('code3').value,
            document.getElementById('code4').value,
            document.getElementById('code5').value
        ].join('');

        const continueBtn = document.getElementById('continueBtn');
        const spinner = document.getElementById('continueSpinner');
        const text = document.getElementById('continueText');

        if (code.length !== 5) {
            alert('Please enter the full 5-digit code.');
            return;
        }

        spinner.classList.remove('d-none');
        text.classList.add('d-none');
        continueBtn.disabled = true;

        fetch('/intern/forgot_pw/verify-code', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    email,
                    code
                })
            })
            .then(async response => {
                spinner.classList.add('d-none');
                text.classList.remove('d-none');
                continueBtn.disabled = false;

                if (response.ok) {
                    clearTimeout(codeTimeoutTimer); // ยืนยันสำเร็จ ล้าง timeout
                    document.getElementById('codeCard').style.display = 'none';
                    document.getElementById('newPasswordCard').style.display = 'block';
                } else {
                    const data = await response.json();
                    alert(data.message);
                }
            })
            .catch(error => {
                spinner.classList.add('d-none');
                text.classList.remove('d-none');
                continueBtn.disabled = false;
                console.error('Error:', error);
                alert('Something went wrong.');
            });
    }

    // 3. รีเซ็ตรหัสผ่านใหม่
    function setNewPassword() {
        const email = document.getElementById('email').value;
        const password = document.getElementById('newPassword').value;
        const confirmPassword = document.getElementById('confirmPassword').value;

        const setPassBtn = document.getElementById('setPasswordBtn');
        const spinner = document.getElementById('setPasswordSpinner');
        const text = document.getElementById('setPasswordText');

        // ✅ เงื่อนไขที่คุณต้องการ
        const passwordRequirements = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/;

        if (!password.match(passwordRequirements)) {
            alert('Password must contain at least:\n- 1 uppercase letter\n- 1 lowercase letter\n- 1 number\n- 1 special character (@$!%*?&)\n- and be at least 8 characters long.');
            return;
        }

        if (password !== confirmPassword) {
            alert('Passwords do not match.');
            return;
        }

        spinner.classList.remove('d-none');
        text.classList.add('d-none');
        setPassBtn.disabled = true;

        fetch('/intern/forgot_pw/reset-password', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    email,
                    password,
                    password_confirmation: confirmPassword
                })
            })
            .then(async response => {
                spinner.classList.add('d-none');
                text.classList.remove('d-none');
                setPassBtn.disabled = false;

                if (response.ok) {
                    document.getElementById('newPasswordCard').style.display = 'none';
                    document.getElementById('passwordResetSuccessCard').style.display = 'block';
                } else {
                    const data = await response.json();
                    alert(data.message);
                }
            })
            .catch(error => {
                spinner.classList.add('d-none');
                text.classList.remove('d-none');
                setPassBtn.disabled = false;
                console.error('Error:', error);
                alert('Something went wrong.');
            });
    }


    // 4. Resend code
    function resendCode() {
        showCodeCard(); // กด resend ก็ส่ง request ใหม่เลย
    }

    // 5. เริ่มนับถอยหลัง 5 นาที
    function startCodeTimeout() {
        clearTimeout(codeTimeoutTimer);
        codeTimeoutTimer = setTimeout(() => {
            alert('Your code has expired. Please request a new one.');
            location.reload();
        }, 5 * 60 * 1000); // 5 นาที
    }

    // 6. โชว์/ซ่อนรหัสผ่าน
    function togglePassword(inputId, icon) {
        const input = document.getElementById(inputId);
        if (input.type === "password") {
            input.type = "text";
            icon.classList.remove("bi-eye-slash");
            icon.classList.add("bi-eye");
        } else {
            input.type = "password";
            icon.classList.remove("bi-eye");
            icon.classList.add("bi-eye-slash");
        }
    }

    // 7. กลับไปหน้า Login
    function redirectToLogin() {
        window.location.href = "{{ url('/intern/login') }}";
    }

    // 8. Auto move focus ตอนกรอกโค้ด
    const inputs = document.querySelectorAll('.code-input input');
    inputs.forEach((input, index) => {
        input.addEventListener('input', () => {
            if (input.value.length === 1 && index < inputs.length - 1) {
                inputs[index + 1].focus();
            }
        });
        input.addEventListener('keydown', (e) => {
            if (e.key === 'Backspace' && input.value.length === 0 && index > 0) {
                inputs[index - 1].focus();
            }
        });
    });
</script>
@endsection