@extends('layout.base')

@section('content')
<style>
    .form-container {
        max-width: 700px;
        margin: 50px auto;
        background: #f1f5f9;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .form-container h2 { text-align: center; margin-bottom: 20px; }
    .form-group { margin-bottom: 15px; }
    label { font-weight: bold; }
    input, select {
        width: 100%; padding: 10px;
        border-radius: 5px; border: 1px solid #ccc;
    }
    button {
        background-color: #1d4ed8; color: white;
        padding: 10px 20px; border: none;
        border-radius: 5px; cursor: pointer;
        display: block; margin: 0 auto;
    }
</style>

<div class="form-container">
    <h2>Ajouter un Match</h2>
    <form action="{{ route('matches.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Équipe A</label>
            <input type="text" name="home_team" required>
        </div>
        <div class="form-group">
            <label>Équipe B</label>
            <input type="text" name="away_team" required>
        </div>
        <div class="form-group">
            <label>Date du Match</label>
            <input type="date" name="match_date" required>
        </div>
        <div class="form-group">
            <label>Heure du Match</label>
            <input type="time" name="match_time" required>
        </div>
        <div class="form-group">
            <label>Lieu</label>
            <input type="text" name="location">
        </div>
        <div class="form-group">
            <label>Type de Match</label>
            <select name="match_type">
                <option value="">-- Sélectionnez --</option>
                <option value="Amical">Amical</option>
                <option value="Championnat">Championnat</option>
                <option value="Coupe">Coupe</option>
                <option value="Autre">Autre</option>
            </select>
        </div>
        <div class="form-group">
            <label>Arbitre</label>
            <input type="text" name="referee">
        </div>
        <div class="form-group">
            <label>Statut</label>
            <select name="status" required>
                <option value="Prévu">Prévu</option>
                <option value="En cours">En cours</option>
                <option value="Terminé">Terminé</option>
                <option value="Reporté">Reporté</option>
            </select>
        </div>
        <div class="form-group">
            <label>Score (optionnel)</label>
            <input type="text" name="score" placeholder="Ex: 2-1">
        </div>
        <button type="submit">Enregistrer</button>
    </form>
</div>
@endsection
