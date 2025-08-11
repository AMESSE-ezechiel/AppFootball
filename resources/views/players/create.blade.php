@extends('layout.base')

@section('content')
<div class="create-player-container">
    <h1>Ajouter un joueur</h1>

    @if ($errors->any())
        <div class="alert">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>⚠️ {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('players.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label for="team_id">Équipe</label>
        <select name="team_id" id="team_id" required>
            <option value="">-- Choisir une équipe --</option>
            @foreach ($teams as $team)
                <option value="{{ $team->id }}">{{ $team->name }}</option>
            @endforeach
        </select>

        <label for="name">Nom du joueur</label>
        <input type="text" id="name" name="name" required placeholder="Nom complet">

        <label for="position">Poste</label>
        <input type="text" id="position" name="position" placeholder="Ex: Attaquant, Gardien…">

        <label for="photo">Photo</label>
        <input type="file" id="photo" name="photo" accept="image/*">

        <button type="submit">Ajouter</button>
    </form>
</div>

<style>
.create-player-container {
    max-width: 480px;
    margin: 50px auto;
    padding: 40px 35px;
    background: #ffffff;
    border-radius: 14px;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color: #1f2937;
}

.create-player-container h1 {
    text-align: center;
    margin-bottom: 30px;
    font-weight: 800;
    font-size: 2rem;
    color: #16a34a;
}

.create-player-container label {
    display: block;
    margin-top: 20px;
    font-weight: 600;
    font-size: 1rem;
    color: #374151;
}

.create-player-container input[type="text"],
.create-player-container input[type="file"],
.create-player-container select {
    width: 100%;
    padding: 12px 14px;
    margin-top: 8px;
    border-radius: 8px;
    border: 1.8px solid #d1d5db;
    font-size: 1rem;
    transition: border-color 0.3s ease;
    font-family: inherit;
    color: #111827;
    box-sizing: border-box;
}

.create-player-container input[type="text"]:focus,
.create-player-container select:focus,
.create-player-container input[type="file"]:focus {
    border-color: #16a34a;
    outline: none;
    box-shadow: 0 0 6px rgba(22, 163, 74, 0.4);
}

.create-player-container button {
    margin-top: 35px;
    width: 100%;
    padding: 14px 0;
    background-color: #16a34a;
    color: white;
    font-weight: 700;
    font-size: 1.15rem;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    box-shadow: 0 6px 12px rgba(22, 163, 74, 0.4);
    transition: background-color 0.3s ease, box-shadow 0.3s ease;
}

.create-player-container button:hover,
.create-player-container button:focus {
    background-color: #15803d;
    box-shadow: 0 8px 20px rgba(21, 128, 61, 0.6);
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
