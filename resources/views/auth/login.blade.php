@extends('layout.base')

@section('content')
<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(135deg, #b9d877, #7593d2);
        margin: 0;
        padding: 0;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #333;
    }

    .login-container {
        background: #fff;
        padding: 40px 35px;
        border-radius: 12px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        width: 100%;
        max-width: 400px;
        box-sizing: border-box;
        text-align: center;
    }

    .login-container h1 {
        font-size: 2.2rem;
        margin-bottom: 30px;
        color: #1e40af;
        font-weight: 700;
    }

    .login-form {
        display: flex;
        flex-direction: column;
        gap: 18px;
    }

    .login-form label {
        text-align: left;
        font-weight: 600;
        font-size: 0.95rem;
        color: #374151;
    }

    .login-form input {
        padding: 12px 15px;
        font-size: 1rem;
        border: 2px solid #d1d5db;
        border-radius: 8px;
        transition: border-color 0.3s ease;
    }

    .login-form input:focus {
        border-color: #3b82f6;
        outline: none;
        box-shadow: 0 0 8px rgba(59,130,246,0.5);
    }

    .form-footer {
        display: flex;
        justify-content: flex-end;
    }

    .form-footer a {
        font-size: 0.9rem;
        color: #3b82f6;
        text-decoration: none;
        transition: color 0.3s ease;
    }

    .form-footer a:hover,
    .form-footer a:focus {
        color: #1e40af;
        text-decoration: underline;
        outline: none;
    }

    button[type="submit"] {
        background-color: #2563eb;
        color: white;
        border: none;
        padding: 14px;
        border-radius: 10px;
        font-size: 1.1rem;
        font-weight: 700;
        cursor: pointer;
        transition: background-color 0.3s ease, box-shadow 0.3s ease;
    }

    button[type="submit"]:hover,
    button[type="submit"]:focus {
        background-color: #1e40af;
        box-shadow: 0 4px 15px rgba(30, 64, 175, 0.6);
        outline: none;
    }

    .alert {
        background-color: #fee2e2;
        color: #b91c1c;
        border: 1px solid #fca5a5;
        padding: 12px 15px;
        border-radius: 8px;
        margin-bottom: 25px;
        font-weight: 600;
        text-align: left;
        box-shadow: 0 0 8px rgba(185, 28, 28, 0.2);
    }
</style>

<div class="login-container">
    <h1>Connexion</h1>

    @if ($errors->any())
        <div class="alert">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('login') }}" method="POST" class="login-form">
        @csrf

        <label for="email">Adresse e-mail</label>
        <input type="email" name="email" id="email" placeholder="exemple@mail.com" value="{{ old('email') }}" required>

        <label for="password">Mot de passe</label>
        <input type="password" name="password" id="password" placeholder="********" required>

        <div class="form-footer">
            <a href="#">Mot de passe oublié ?</a>
        </div>

        <button type="submit">Se connecter</button>
    </form>
</div>
@endsection
