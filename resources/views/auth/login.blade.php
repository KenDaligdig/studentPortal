
@extends('layout')

@section('size', 'full')

@section('content')

<style>
    /* LOGIN BACKGROUND */
    .login-page {
        position: fixed;
        top: 55px;
        right: 0;
        bottom: 0;
        left: 0;

        width: 100%;
        display: flex;
        justify-content: center;
        align-items: center;

        padding: 30px 20px;
        overflow-x: hidden;
        overflow-y: auto;

        background: linear-gradient(
            135deg,
            #dbeafe 0%,
            #e0e7ff 50%,
            #f3e8ff 100%
        );

        z-index: 20;
    }

    /* LOGIN CARD */
    .login-card {
        width: 100%;
        max-width: 480px;
        padding: 40px;

        background: #ffffff;
        border: 1px solid rgba(255,255,255,.8);
        border-radius: 20px;

        box-shadow: 0 15px 40px rgba(59,91,150,.13);

        animation: loginFade .5s ease;
    }

    @keyframes loginFade {
        from {
            opacity: 0;
            transform: translateY(15px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* HEADER */
    .login-header {
        margin-bottom: 30px;
    }

    .welcome-icon {
        width: 58px;
        height: 58px;

        display: flex;
        justify-content: center;
        align-items: center;

        background: linear-gradient(135deg, #2563eb, #8b5cf6);
        color: white;

        border-radius: 16px;
        font-size: 27px;
        margin-bottom: 18px;

        box-shadow: 0 6px 15px rgba(99,102,241,.25);
    }

    .login-header h1 {
        margin: 0 0 8px;
        font-size: clamp(1.6rem, 4vw, 2rem);
        color: #243447;
    }

    .login-header p {
        margin: 0;
        color: #718096;
        font-size: 15px;
        line-height: 1.5;
    }

    /* LABELS */
    .login-card label {
        display: block;
        margin-bottom: 18px;
        font-weight: 600;
        color: #344256;
    }

    /* INPUT GROUP */
    .input-group {
        position: relative;
        width: 100%;
        margin-top: 8px;
    }

    .login-card .input-group input {
        display: block;
        width: 100%;
        height: 50px;

        margin: 0;
        padding: 12px 14px;

        border: 1px solid #dce3eb;
        border-radius: 10px;

        outline: none;
        font-size: 16px;

        background: #ffffff;
        color: #1f2933;
    }

    .login-card .input-group input:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 4px rgba(99,102,241,.12);
    }

    .login-card .password-input {
        padding-right: 75px !important;
    }

    /* SHOW PASSWORD */
    .login-card .toggle-password {
        position: absolute;
        top: 50%;
        right: 12px;
        left: auto;
        transform: translateY(-50%);

        display: inline-block;
        width: auto;
        height: auto;
        min-height: 0;

        margin: 0;
        padding: 8px;

        background: transparent;
        border: none;

        color: #6366f1;
        font-size: 13px;
        font-weight: 700;

        cursor: pointer;
        z-index: 2;
    }

    .login-card .toggle-password:hover {
        color: #4338ca;
    }

    /* LOGIN BUTTON */
    .login-card .login-btn {
        display: block;
        width: 100%;
        min-height: 50px;

        margin: 5px 0 0;
        padding: 14px;

        background: linear-gradient(135deg, #2563eb, #7c3aed);
        color: white;

        border: none;
        border-radius: 10px;

        font-size: 15px;
        font-weight: 700;

        cursor: pointer;
        transition: .3s;

        box-shadow: 0 5px 15px rgba(79,70,229,.2);
    }

    .login-card .login-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(79,70,229,.3);
    }

    .login-card .login-btn:disabled {
        opacity: .7;
        cursor: not-allowed;
        transform: none;
    }

    /* REGISTER LINK */
    .create-account {
        text-align: center;
        margin-top: 24px;

        color: #718096;
        font-size: 14px;
        line-height: 1.6;
    }

    .create-account a {
        color: #4f46e5;
        font-weight: 700;
        text-decoration: none;
    }

    .create-account a:hover {
        color: #7c3aed;
        text-decoration: underline;
    }

    /* ERROR */
    .login-error {
        background: #fee2e2;
        color: #b91c1c;

        padding: 12px;
        border-radius: 8px;

        margin-bottom: 20px;
        font-size: 14px;

        overflow-wrap: anywhere;
    }

    /* TABLET */
    @media (max-width: 768px) {
        .login-page {
            padding: 25px 18px;
        }

        .login-card {
            max-width: 450px;
            padding: 32px;
        }
    }

    /* MOBILE */
    @media (max-width: 480px) {
        .login-page {
            padding: 20px 14px;
            align-items: center;
        }

        .login-card {
            width: 100%;
            max-width: 100%;
            padding: 25px 20px;
            border-radius: 16px;
        }

        .login-header {
            margin-bottom: 25px;
        }

        .welcome-icon {
            width: 50px;
            height: 50px;
            font-size: 24px;
        }

        .login-header h1 {
            font-size: 1.7rem;
        }
    }

    /* SMALL MOBILE */
    @media (max-width: 350px) {
        .login-page {
            padding: 15px 10px;
        }

        .login-card {
            padding: 22px 16px;
        }

        .login-header h1 {
            font-size: 1.5rem;
        }

        .login-header p,
        .create-account {
            font-size: 13px;
        }
    }

    /* ACCESSIBILITY */
    @media (prefers-reduced-motion: reduce) {
        .login-card {
            animation: none;
        }

        .login-card * {
            transition: none !important;
        }
    }
</style>

<div class="login-page">

    <div class="login-card">

        <div class="login-header">
            <div class="welcome-icon">👋</div>

            <h1>Welcome Back!</h1>

            <p>Log in to access your student portal.</p>
        </div>

        @if ($errors->any())
            <div class="login-error">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST"
              action="{{ route('login') }}"
              id="loginForm">

            @csrf

            <label>
                Email

                <div class="input-group">
                    <input
                        type="email"
                        name="email"
                        placeholder="Enter your email address"
                        value="{{ old('email') }}"
                        autocomplete="email"
                        required
                    >
                </div>
            </label>

            <label>
                Password

                <div class="input-group">

                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="password-input"
                        placeholder="Enter your password"
                        autocomplete="current-password"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        id="togglePassword">
                        Show
                    </button>

                </div>
            </label>

            <button
                type="submit"
                class="login-btn"
                id="loginButton">
                Log in
            </button>

        </form>

        <div class="create-account">
            Don't have an account?
            <a href="{{ route('register') }}">
                Create an account
            </a>
        </div>

    </div>

</div>

<script>
    // SHOW / HIDE PASSWORD
    const passwordInput = document.getElementById('password');
    const togglePassword = document.getElementById('togglePassword');

    togglePassword.addEventListener('click', function() {
        const isPassword = passwordInput.type === 'password';

        passwordInput.type = isPassword ? 'text' : 'password';

        this.textContent = isPassword ? 'Hide' : 'Show';
    });

    // LOGIN LOADING EFFECT
    const loginForm = document.getElementById('loginForm');
    const loginButton = document.getElementById('loginButton');

    loginForm.addEventListener('submit', function() {
        if (!loginForm.checkValidity()) return;

        loginButton.disabled = true;
        loginButton.textContent = 'Logging in...';
    });
</script>

@endsection
