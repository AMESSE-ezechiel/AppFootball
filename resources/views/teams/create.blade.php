@extends('layout.base')

@section('content')
<div class="create-team-container">
    <h1>Créer une nouvelle équipe</h1>

    @if ($errors->any())
        <div class="alert">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>⚠️ {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('teams.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label for="name">Nom de l’équipe</label>
        <input type="text" id="name" name="name" placeholder="Nom de l'équipe" required>

        <label for="description">Description</label>
        <textarea id="description" name="description" rows="4" placeholder="Une courte description..."></textarea>

        <label for="logo">Logo (image)</label>
        <input type="file" id="logo" name="logo" accept="image/*">

        <button type="submit">Créer l’équipe</button>
    </form>
</div>

<style>
    .create-team-container {
        max-width: 480px;
        margin: 50px auto;
        padding: 35px 40px;
        background: #ffffff;
        border-radius: 14px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        color: #1f2937;
    }

    .create-team-container h1 {
        text-align: center;
        margin-bottom: 30px;
        font-weight: 800;
        font-size: 2rem;
        color: #2563eb;
    }

    .create-team-container label {
        display: block;
        margin-top: 20px;
        font-weight: 600;
        font-size: 1rem;
        color: #374151;
    }

    .create-team-container input[type="text"],
    .create-team-container textarea,
    .create-team-container input[type="file"] {
        width: 100%;
        padding: 12px 15px;
        margin-top: 8px;
        border-radius: 8px;
        border: 1.8px solid #d1d5db;
        font-size: 1rem;
        transition: border-color 0.3s ease;
        font-family: inherit;
        color: #111827;
        box-sizing: border-box;
    }

    .create-team-container input[type="text"]:focus,
    .create-team-container textarea:focus,
    .create-team-container input[type="file"]:focus {
        border-color: #2563eb;
        outline: none;
        box-shadow: 0 0 6px rgba(37, 99, 235, 0.4);
    }

    textarea {
        resize: vertical;
        min-height: 90px;
    }

    .create-team-container button {
        margin-top: 30px;
        width: 100%;
        padding: 14px 0;
        background-color: #2563eb;
        color: white;
        font-weight: 700;
        font-size: 1.15rem;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        box-shadow: 0 6px 12px rgba(37, 99, 235, 0.4);
        transition: background-color 0.3s ease, box-shadow 0.3s ease;
    }

    .create-team-container button:hover,
    .create-team-container button:focus {
        background-color: #1e40af;
        box-shadow: 0 8px 20px rgba(30, 64, 175, 0.6);
        outline: none;
    }

    .alert {
        background-color: #fee2e2;
        border: 1.5px solid #f87171;
        color: #b91c1c;
        border-radius: 10px;
        padding: 15px 20px;
        margin-bottom: 25px;
        font-weight: 600;
        font-size: 0.95rem;
        box-shadow: 0 2px 6px rgba(185, 28, 28, 0.25);
    }

    .alert ul {
        margin-left: 18px;
        list-style-type: disc;
    }
</style>
@endsection
