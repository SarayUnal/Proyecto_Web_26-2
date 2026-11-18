@extends('layouts.app')

@section('content')
<style>
    .sige-login {
        --wine: #741f35;
        --wine-deep: #4a1425;
        --ink: #191719;
        --muted: #777178;
        min-height: calc(100vh - 112px);
        display: grid;
        place-items: center;
        padding: 2rem 1.25rem;
        background:
            radial-gradient(ellipse at 12% 12%, rgba(116, 31, 53, .07), transparent 34%),
            #f8f7f6;
        color: var(--ink);
        font-family: 'Nunito', sans-serif;
    }

    .sige-login__card {
        width: min(100%, 980px);
        min-height: 570px;
        display: grid;
        grid-template-columns: .92fr 1.08fr;
        overflow: hidden;
        border: 1px solid rgba(25, 23, 25, .07);
        border-radius: 22px;
        background: #fff;
        box-shadow: 0 24px 70px rgba(48, 23, 31, .12);
        animation: sige-appear .7s cubic-bezier(.2, .75, .25, 1) both;
    }

    .sige-login__brand {
        position: relative;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-height: 100%;
        overflow: hidden;
        padding: 2.5rem;
        background: linear-gradient(145deg, var(--wine) 0%, var(--wine-deep) 100%);
        color: #fff;
        isolation: isolate;
    }

    .sige-login__brand::before,
    .sige-login__brand::after {
        position: absolute;
        z-index: -1;
        border: 1px solid rgba(255, 255, 255, .13);
        border-radius: 50%;
        content: "";
        pointer-events: none;
    }

    .sige-login__brand::before {
        width: 380px;
        height: 380px;
        right: -175px;
        top: 115px;
        box-shadow: 0 0 0 35px rgba(255, 255, 255, .025), 0 0 0 75px rgba(255, 255, 255, .02);
        animation: sige-drift 9s ease-in-out infinite alternate;
    }

    .sige-login__brand::after {
        width: 190px;
        height: 190px;
        right: -60px;
        top: 210px;
        background: rgba(255, 255, 255, .035);
        animation: sige-drift 7s ease-in-out infinite alternate-reverse;
    }

    .sige-login__identity {
        display: flex;
        align-items: center;
        gap: .8rem;
        font-size: .82rem;
        font-weight: 800;
        letter-spacing: .17em;
    }

    .sige-login__monogram {
        display: grid;
        width: 42px;
        height: 42px;
        place-items: center;
        border: 1px solid rgba(255, 255, 255, .48);
        border-radius: 13px;
        font-family: Georgia, serif;
        font-size: 1.45rem;
        font-weight: 400;
        letter-spacing: 0;
    }

    .sige-login__intro {
        position: relative;
        z-index: 1;
        max-width: 330px;
        margin: 3rem 0;
        animation: sige-rise .7s .12s both;
    }

    .sige-login__eyebrow {
        margin-bottom: 1rem;
        color: rgba(255, 255, 255, .72);
        font-size: .72rem;
        font-weight: 800;
        letter-spacing: .18em;
        text-transform: uppercase;
    }

    .sige-login__title {
        margin: 0 0 1rem;
        color: #fff;
        font-family: Georgia, 'Times New Roman', serif;
        font-size: clamp(2.2rem, 4vw, 3.2rem);
        font-weight: 400;
        letter-spacing: -.035em;
        line-height: 1.08;
    }

    .sige-login__description {
        max-width: 290px;
        margin: 0;
        color: rgba(255, 255, 255, .76);
        font-size: .98rem;
        line-height: 1.75;
    }

    .sige-login__caption {
        position: relative;
        z-index: 1;
        margin: 0;
        color: rgba(255, 255, 255, .67);
        font-size: .78rem;
        letter-spacing: .035em;
    }

    .sige-login__form-side {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 3.25rem clamp(2rem, 6vw, 5rem);
    }

    .sige-login__form-wrap {
        width: 100%;
        max-width: 360px;
        animation: sige-rise .7s .18s both;
    }

    .sige-login__form-heading {
        margin: 0 0 .45rem;
        color: var(--ink);
        font-size: 1.8rem;
        font-weight: 800;
        letter-spacing: -.04em;
    }

    .sige-login__form-subheading {
        margin: 0 0 2rem;
        color: var(--muted);
        font-size: .92rem;
    }

    .sige-login__field {
        margin-bottom: 1.25rem;
    }

    .sige-login__label {
        display: block;
        margin-bottom: .48rem;
        color: #302b2f;
        font-size: .84rem;
        font-weight: 800;
    }

    .sige-login__input-wrap {
        position: relative;
    }

    .sige-login__input {
        width: 100%;
        min-height: 50px;
        padding: .8rem .95rem;
        border: 1px solid #e6e1e3;
        border-radius: 10px;
        outline: none;
        background: #fff;
        color: var(--ink);
        font: inherit;
        font-size: .92rem;
        transition: border-color .2s ease, box-shadow .2s ease, background .2s ease;
    }

    .sige-login__input::placeholder {
        color: #aaa4a8;
    }

    .sige-login__input:focus {
        border-color: var(--wine);
        background: #fffdfd;
        box-shadow: 0 0 0 4px rgba(116, 31, 53, .1);
    }

    .sige-login__input.is-invalid {
        border-color: #bd354b;
    }

    .sige-login__error {
        display: block;
        margin-top: .42rem;
        color: #b4233b;
        font-size: .8rem;
    }

    .sige-login__options {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: .75rem;
        margin: .2rem 0 1.65rem;
    }

    .sige-login__remember {
        display: inline-flex;
        align-items: center;
        gap: .55rem;
        color: #5f585d;
        cursor: pointer;
        font-size: .84rem;
    }

    .sige-login__checkbox {
        width: 16px;
        height: 16px;
        accent-color: var(--wine);
        cursor: pointer;
    }

    .sige-login__forgot {
        color: var(--wine);
        font-size: .82rem;
        font-weight: 800;
        text-decoration: none;
        transition: color .2s ease;
    }

    .sige-login__forgot:hover {
        color: var(--wine-deep);
        text-decoration: underline;
        text-underline-offset: 3px;
    }

    .sige-login__submit {
        display: inline-flex;
        width: 100%;
        min-height: 51px;
        align-items: center;
        justify-content: center;
        gap: .65rem;
        border: 0;
        border-radius: 10px;
        background: var(--wine);
        box-shadow: 0 8px 18px rgba(116, 31, 53, .19);
        color: #fff;
        cursor: pointer;
        font: inherit;
        font-size: .93rem;
        font-weight: 800;
        transition: transform .2s ease, background .2s ease, box-shadow .2s ease;
    }

    .sige-login__submit:hover {
        transform: translateY(-2px);
        background: var(--wine-deep);
        box-shadow: 0 12px 24px rgba(116, 31, 53, .26);
    }

    .sige-login__submit:active {
        transform: translateY(0);
    }

    .sige-login__submit:focus-visible,
    .sige-login__forgot:focus-visible,
    .sige-login__checkbox:focus-visible {
        outline: 3px solid rgba(116, 31, 53, .35);
        outline-offset: 3px;
    }

    .sige-login__status {
        margin: 0 0 1.25rem;
        padding: .75rem .9rem;
        border: 1px solid #d6eadc;
        border-radius: 9px;
        background: #f1faf3;
        color: #27623b;
        font-size: .85rem;
    }

    @keyframes sige-appear {
        from { opacity: 0; transform: translateY(14px) scale(.99); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }

    @keyframes sige-rise {
        from { opacity: 0; transform: translateY(12px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes sige-drift {
        from { transform: translate3d(0, -5px, 0) rotate(-4deg); }
        to { transform: translate3d(-9px, 9px, 0) rotate(4deg); }
    }

    @media (max-width: 760px) {
        .sige-login {
            min-height: auto;
            padding: 1.25rem .75rem 2rem;
        }

        .sige-login__card {
            min-height: auto;
            grid-template-columns: 1fr;
            border-radius: 18px;
        }

        .sige-login__brand {
            min-height: 260px;
            padding: 1.5rem 1.75rem;
        }

        .sige-login__intro {
            margin: 2rem 0 1.5rem;
        }

        .sige-login__title {
            max-width: 360px;
            font-size: 2.35rem;
        }

        .sige-login__description {
            max-width: 360px;
            font-size: .9rem;
        }

        .sige-login__caption {
            display: none;
        }

        .sige-login__form-side {
            padding: 2.25rem 1.75rem 2.5rem;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .sige-login *,
        .sige-login *::before,
        .sige-login *::after {
            animation-duration: .01ms !important;
            animation-iteration-count: 1 !important;
            scroll-behavior: auto !important;
            transition-duration: .01ms !important;
        }
    }
</style>

<section class="sige-login" aria-labelledby="sige-login-title">
    <div class="sige-login__card">
        <aside class="sige-login__brand">
            <div class="sige-login__identity">
                <span class="sige-login__monogram" aria-hidden="true">S</span>
                <span>SIGE</span>
            </div>

            <div class="sige-login__intro">
                <p class="sige-login__eyebrow">Sistema de gestión</p>
                <h1 class="sige-login__title" id="sige-login-title">Todo gran camino comienza por conocerte.</h1>
                <p class="sige-login__description">
                    Inicia sesión y sigue trazando tu ruta hacia el éxito.
                </p>
            </div>

            <p class="sige-login__caption">Con SIGE continúa construyendo tu historia universitaria.</p>
        </aside>

        <div class="sige-login__form-side">
            <div class="sige-login__form-wrap">
                <h2 class="sige-login__form-heading">Bienvenido(a)</h2>
                <p class="sige-login__form-subheading">Inicia sesión para continuar en SIGE.</p>

                @if (session('status'))
                    <div class="sige-login__status" role="status">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="sige-login__field">
                        <label for="login" class="sige-login__label">Usuario</label>
                        <div class="sige-login__input-wrap">
                            <input
                                id="login"
                                type="text"
                                class="sige-login__input @error('login') is-invalid @enderror"
                                name="login"
                                value="{{ old('login') }}"
                                placeholder="Escribe tu usuario"
                                required
                                autofocus
                                autocomplete="username"
                                aria-describedby="@error('login') login-error @enderror"
                            >
                        </div>
                        @error('login')
                            <span class="sige-login__error" id="login-error" role="alert">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    <div class="sige-login__field">
                        <label for="password" class="sige-login__label">Contraseña</label>
                        <div class="sige-login__input-wrap">
                            <input
                                id="password"
                                type="password"
                                class="sige-login__input @error('password') is-invalid @enderror"
                                name="password"
                                placeholder="Escribe tu contraseña"
                                required
                                autocomplete="current-password"
                                aria-describedby="@error('password') password-error @enderror"
                            >
                        </div>
                        @error('password')
                            <span class="sige-login__error" id="password-error" role="alert">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    <div class="sige-login__options">
                        <label class="sige-login__remember" for="remember">
                            <input
                                class="sige-login__checkbox"
                                type="checkbox"
                                name="remember"
                                id="remember"
                                {{ old('remember') ? 'checked' : '' }}
                            >
                            <span>Recordarme</span>
                        </label>

                        @if (Route::has('password.request'))
                            <a class="sige-login__forgot" href="{{ route('password.request') }}">
                                ¿Olvidaste tu contraseña?
                            </a>
                        @endif
                    </div>

                    <button type="submit" class="sige-login__submit">
                        <span>Iniciar sesión</span>
                        <span aria-hidden="true">→</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
