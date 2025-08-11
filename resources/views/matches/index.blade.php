@extends('layout.base')

@section('content')
<style>
    .matches-table {
        width: 100%;
        border-collapse: collapse;
        font-family: Arial, sans-serif;
        margin-top: 20px;
        min-width: 700px; /* largeur minimum pour desktop */
    }

    .matches-table th, .matches-table td {
        border: 1px solid #ddd;
        padding: 10px;
        text-align: center;
    }

    .matches-table th {
        background-color: #007BFF;
        color: white;
        font-weight: bold;
    }

    .matches-table tr:nth-child(even) {
        background-color: #f9f9f9;
    }

    .matches-table tr:hover {
        background-color: #f1f1f1;
    }

    .btn {
        padding: 6px 12px;
        border: none;
        text-decoration: none;
        color: white;
        border-radius: 4px;
        cursor: pointer;
        font-size: 14px;
    }

    .btn-edit {
        background-color: #28a745;
    }

    .btn-edit:hover {
        background-color: #218838;
    }

    .btn-delete {
        background-color: #dc3545;
    }

    .btn-delete:hover {
        background-color: #c82333;
    }

    .btn-add {
        display: inline-block;
        margin-bottom: 15px;
        background-color: #007BFF;
        color: white;
        padding: 8px 15px;
        border-radius: 5px;
        text-decoration: none;
        font-weight: bold;
        transition: background-color 0.3s ease;
    }

    .btn-add:hover {
        background-color: #0056b3;
    }

    /* Responsive pour mobiles */
    @media (max-width: 768px) {
        .matches-table {
            min-width: 100%; /* s’adapte à l’écran */
            display: block;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        /* Masquer colonnes Arbitre et Score sur mobile */
        .matches-table th:nth-child(6),
        .matches-table td:nth-child(6),
        .matches-table th:nth-child(7),
        .matches-table td:nth-child(7),
        .matches-table th:nth-child(9),
        .matches-table td:nth-child(9) {
            display: none;
        }
    }
</style>

<a href="{{ route('matches.create') }}" class="btn-add">Ajouter un Match</a>

<table class="matches-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Équipe A</th>
            <th>Équipe B</th>
            <th>Date & Heure</th>
            <th>Lieu</th>
            <th>Type</th>
            <th>Arbitre</th>
            <th>Statut</th>
            <th>Score</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
    @foreach($matches as $match)
        @php
            $matchStart = \Carbon\Carbon::parse($match->match_date . ' ' . $match->match_time);
        @endphp
        <tr>
            <td>{{ $match->id }}</td>
            <td>{{ $match->home_team }}</td>
            <td>{{ $match->away_team }}</td>
            <td>{{ $matchStart->format('d/m/Y H:i') }}</td>
            <td>{{ $match->location }}</td>
            <td>{{ $match->match_type ?? '-' }}</td>
            <td>{{ $match->referee ?? '-' }}</td>
            <td>{{ $match->status }}</td>
            <td>{{ $match->score ?? '-' }}</td>
            <td>
                <a href="{{ route('matches.edit', $match->id) }}" class="btn btn-edit">Modifier</a>
                <form action="{{ route('matches.destroy', $match->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-delete" onclick="return confirm('Confirmer la suppression ?')">Supprimer</button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>

@endsection
