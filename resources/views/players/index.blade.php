@extends('layout.base')

@section('content')
<style>
    .container {
        max-width: 900px;
        margin: 40px auto;
        padding: 20px;
        background: #f9fafb;
        border-radius: 8px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    h1 {
        text-align: center;
        font-weight: 700;
        margin-bottom: 25px;
        color: #1e40af;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        border-radius: 6px;
        overflow: hidden;
        box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }
    thead tr {
        background: #e0e7ff;
        text-align: left;
    }
    th, td {
        padding: 12px 15px;
        border-bottom: 1px solid #ddd;
    }
    tbody tr:hover {
        background: #f0f4ff;
    }
    img.player-photo {
        width: 80px;
        height: auto;
        border-radius: 6px;
        object-fit: cover;
        box-shadow: 0 1px 4px rgba(0,0,0,0.1);
    }
    .btn {
        padding: 8px 14px;
        border-radius: 5px;
        text-decoration: none;
        font-weight: 600;
        transition: background-color 0.3s ease;
        cursor: pointer;
        display: inline-block;
    }
    .btn-add {
        background-color: #2563eb;
        color: white;
        margin-bottom: 20px;
    }
    .btn-add:hover {
        background-color: #1e40af;
    }
    .btn-edit {
        background-color: #065f46;
        color: #f9faf9;
        margin-right: 10px;
    }
    .btn-edit:hover {
        text-decoration: underline;
    }
    .btn-delete {
        color: #dc2626;
        border: none;
        background: none;
        padding: 0;
        font-weight: 600;
    }
    .btn-delete:hover {
        text-decoration: underline;
    }
    .alert-success {
        background-color: #d1fae5;
        color: #065f46;
        padding: 10px 15px;
        border-radius: 6px;
        margin-bottom: 20px;
        text-align: center;
        font-weight: 600;
    }
</style>

<div class="container">
    <h1>Liste des joueurs</h1>

    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('players.create') }}" class="btn btn-add">Ajouter un joueur</a>

    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Équipe</th>
                    <th>Photo</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($players as $player)
                    <tr>
                        <td>{{ $player->name }}</td>
                        <td>{{ $player->team->name }}</td>
                        <td>
                            @if($player->photo)
                                <img src="{{ asset('storage/' . $player->photo) }}" alt="Photo de {{ $player->name }}" class="player-photo">
                            @else
                                <span style="color:#888;">Pas de photo</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('players.edit', $player) }}" class="btn btn-edit">Modifier</a>

                            <form action="{{ route('players.destroy', $player) }}" method="POST" style="display:inline;" onsubmit="return confirm('Supprimer ce joueur ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-delete">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align:center; color:#999; padding: 20px 0;">Aucun joueur trouvé.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
