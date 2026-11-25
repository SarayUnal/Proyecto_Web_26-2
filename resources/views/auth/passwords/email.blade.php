
@extends('layouts.app')

@section('content')
<style>
    .sige-password {
        --wine: #741f35;
        --wine-deep: #4a1425;
        --ink: #191719;
        --muted: #777178;

        min-height: calc(100vh - 112px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 15px;
        background: #f7f5f5;
    }

    .password-card {
        width: 100%;
        max-width: 460px;
        background: #fff;
        border-radius: 18px;
        padding: 38px;
        box-shadow: 0 12px 35px rgba(74, 20, 37, .10);
        border: 1px solid #eee7e9;
    }

    .password-icon {
        width: 65px;
        height: 65px;
        margin: 0 auto 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #f5e9ed;
        color: var(--wine);
        font-size: 27px;
    }

    .password-card h2 {
        color: var(--wine-deep);
        font-size: 25px;
        font-weight: 700;
        text-align: center;
        margin-bottom: 10px;
    }

    .password-description {
        color: var(--muted);
        text-align: center;
        font-size: 14px;
        line-height: 1.6;
        margin-bottom: 28px;
    }

    .password-card label {
        color: var(--ink);
        font-weight: 600;
        font-size: 14px;
        margin-bottom: 8px;
    }

    .password-card .form-control {
        border: 1px solid #ddd5d8;
        border-radius: 9px;
        padding: 12px 14px;
        height: auto;
    }

    .password-card .form-control:focus {
        border-color: var(--wine);
        box-shadow: 0 0 0 3px rgba(116, 31, 53, .10);
    }

    .btn-sige {
        width: 100%;
        background: var(--wine);
        color: white;
        border: none;
        border-radius: 9px;
        padding: 12px;
        font-weight: 600;
        transition: .2s;
    }

    .btn-sige:hover {
        background: var(--wine-deep);
        color: white;
    }

    .back-login {
        display: block;
        text-align: center;
        margin-top: 22px;
        color: var(--wine);
        font-size: 14px;
        text-decoration: none;
        font-weight: 600;
    }

    .back-login:hover {
        color: var(--wine-deep);
        text-decoration: underline;
    }
</style>

<div class="sige-password">
    <div class="password-card">

        <div class="password-icon">
            <i class="fas fa-lock"></i>
        </div>

        <h2>¿Olvidaste tu contraseña?</h2>

        <p class="password-description">
            No te preocupes. Ingresa tu correo electrónico institucional
            y te enviaremos un enlace para restablecer tu contraseña.
        </p>

        @if (session('status'))
            <div class="alert alert-success" role="alert">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <div class="mb-4">
                <label for="email">Correo electrónico</label>

                <input
                    id="email"
                    type="email"
                    class="form-control @error('email') is-invalid @enderror"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="ejemplo@unal.edu.co"
                    required
                    autocomplete="email"
                    autofocus
                >

                @error('email')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <button type="submit" class="btn btn-sige">
                Enviar enlace de recuperación
            </button>
        </form>

        <a href="{{ route('login') }}" class="back-login">
            <i class="fas fa-arrow-left"></i> Volver al inicio de sesión
        </a>

    </div>
</div>
@endsection
```
