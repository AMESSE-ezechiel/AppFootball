@extends('layout.base')

@section('content')
<style>
    body {
        background: linear-gradient(135deg, #a4d865, #5d80cc);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        margin: 0;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        color: #1f2937;
    }

    .dashboard-container {
        background: #ffffff;
        max-width: 700px;
        width: 100%;
        padding: 40px 50px;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(59, 130, 246, 0.3);
        text-align: center;
    }

    .dashboard-container h1 {
        font-weight: 800;
        font-size: 2.8rem;
        margin-bottom: 15px;
        color: #1e3a8a;
    }

    .dashboard-container p {
        font-size: 1.2rem;
        color: #4b5563;
        margin-bottom: 40px;
    }

    .dashboard-links {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 20px;
        margin-bottom: 40px;
    }

    .btn-home {
        flex: 1 1 200px;
        background-color: #2563eb;
        color: white;
        padding: 14px 0;
        border-radius: 10px;
        font-weight: 700;
        font-size: 1.1rem;
        text-decoration: none;
        box-shadow: 0 6px 12px rgba(37, 99, 235, 0.4);
        transition: background-color 0.3s ease, box-shadow 0.3s ease;
    }

    .btn-home:hover,
    .btn-home:focus {
        background-color: #1e40af;
        box-shadow: 0 8px 20px rgba(30, 64, 175, 0.6);
        outline: none;
    }

    .logout-form {
        display: flex;
        justify-content: center;
    }

    .logout-button {
        background-color: #ef4444;
        border: none;
        padding: 14px 40px;
        border-radius: 12px;
        color: white;
        font-weight: 700;
        font-size: 1.1rem;
        cursor: pointer;
        box-shadow: 0 6px 12px rgba(239, 68, 68, 0.4);
        transition: background-color 0.3s ease, box-shadow 0.3s ease;
    }

    .logout-button:hover,
    .logout-button:focus {
        background-color: #b91c1c;
        box-shadow: 0 8px 20px rgba(185, 28, 28, 0.6);
        outline: none;
    }

    @media (max-width: 480px) {
        .dashboard-container {
            padding: 30px 20px;
        }
        .btn-home {
            flex: 1 1 100%;
        }
    }
</style>

<div class="dashboard-container">
    <h1>Bienvenue sur le tableau de bord</h1>
    <p>Gérez vos équipes, joueurs, et plus encore depuis cette interface.</p>

    <div class="dashboard-links">
        <a href="{{ route('teams.index') }}" class="btn-home">Gérer les équipes</a>
        <a href="{{ route('players.index') }}" class="btn-home">Gérer les joueurs</a>
        <a href="{{ route('home') }}" class="btn-home">Retour à l'accueil</a>
    </div>

    <form action="{{ route('logout') }}" method="POST" class="logout-form">
        @csrf
        <button type="submit" class="logout-button">Se déconnecter</button>
    </form>
</div>
@endsection
