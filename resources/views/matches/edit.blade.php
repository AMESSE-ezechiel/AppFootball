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
.form-group { margin-bottom: 15px; }
label { font-weight: bold; }
input, select {
    width: 100%;
    padding: 10px;
    border-radius: 5px;
    border: 1px solid #ccc;
}
button {
    background-color: #1d4ed8;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    display: block;
    margin: 0 auto;
}
</style>

<div class="form-container">
    <h2>Modifier le Match</h2>
    <form action="{{ route('matches.update', $match->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Équipe A</label>
            <input type="text" name="home_team" value="{{ old('home_team', $match->home_team) }}" required>
        </div>

        <div class="form-group">
            <label>Équipe B</label>
            <input type="text" name="away_team" value="{{ old('away_team', $match->away_team) }}" required>
        </div>

        <div class="form-group">
            <label>Date du Match</label>
            <input type="date" name="match_date" value="{{ old('match_date', \Carbon\Carbon::parse($match->match_date)->format('Y-m-d')) }}" required>
        </div>

        <div class="form-group">
            <label>Heure du Match</label>
            <input type="time" name="match_time" value="{{ old('match_time', $match->match_time) }}" required>
        </div>

        <div class="form-group">
            <label>Lieu</label>
            <input type="text" name="location" value="{{ old('location', $match->location) }}">
        </div>

        <div class="form-group">
            <label>Type de Match</label>
            <select name="match_type">
                <option value="">-- Sélectionnez --</option>
                <option value="Amical" {{ old('match_type', $match->match_type) == 'Amical' ? 'selected' : '' }}>Amical</option>
                <option value="Championnat" {{ old('match_type', $match->match_type) == 'Championnat' ? 'selected' : '' }}>Championnat</option>
                <option value="Coupe" {{ old('match_type', $match->match_type) == 'Coupe' ? 'selected' : '' }}>Coupe</option>
                <option value="Autre" {{ old('match_type', $match->match_type) == 'Autre' ? 'selected' : '' }}>Autre</option>
            </select>
        </div>

        <div class="form-group">
            <label>Arbitre</label>
            <input type="text" name="referee" value="{{ old('referee', $match->referee) }}">
        </div>

        <div class="form-group">
            <label>Statut</label>
            <select name="status" required>
                <option value="Prévu" {{ old('status', $match->status) == 'Prévu' ? 'selected' : '' }}>Prévu</option>
                <option value="En cours" {{ old('status', $match->status) == 'En cours' ? 'selected' : '' }}>En cours</option>
                <option value="Terminé" {{ old('status', $match->status) == 'Terminé' ? 'selected' : '' }}>Terminé</option>
                <option value="Reporté" {{ old('status', $match->status) == 'Reporté' ? 'selected' : '' }}>Reporté</option>
            </select>
        </div>

        <div class="form-group">
            <label>Score</label>
            <input type="text" name="score" value="{{ old('score', $match->score) }}" placeholder="Ex: 2-1">
        </div>

        <button type="submit">Mettre à jour</button>
    </form>
</div>
@endsection
