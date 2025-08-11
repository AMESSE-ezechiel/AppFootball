@extends('layout.base')

@section('content')
<style>
  .team-detail-container {
    max-width: 1000px;
    margin: 40px auto;
    padding: 30px;
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  }

  .team-info {
    display: flex;
    align-items: center;
    gap: 25px;
    margin-bottom: 40px;
    flex-wrap: wrap;
  }

  .team-logo {
    width: 130px;
    height: 130px;
    border-radius: 16px;
    object-fit: cover;
    box-shadow: 0 4px 15px rgba(0,0,0,0.15);
    transition: transform 0.3s ease;
  }
  .team-logo:hover {
    transform: scale(1.05);
  }

  .team-info h1 {
    font-size: 2.8rem;
    color: #1e3a8a;
    margin-bottom: 8px;
  }

  .team-description {
    font-size: 1.1rem;
    color: #4b5563;
    max-width: 650px;
    line-height: 1.5;
  }

  .players-section h2 {
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 20px;
    color: #2563eb;
  }

  .players-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
    gap: 22px;
  }

  .player-card {
    background-color: #f9fafb;
    border-radius: 14px;
    padding: 20px;
    text-align: center;
    box-shadow: 0 4px 15px rgba(37, 99, 235, 0.15);
    transition: box-shadow 0.3s ease;
  }
  .player-card:hover {
    box-shadow: 0 8px 25px rgba(37, 99, 235, 0.3);
  }

  .player-photo {
    width: 110px;
    height: 110px;
    object-fit: cover;
    border-radius: 50%;
    border: 4px solid #2563eb;
    margin-bottom: 12px;
    transition: transform 0.3s ease;
  }
  .player-photo:hover {
    transform: scale(1.1);
  }

  .player-card h4 {
    font-size: 1.25rem;
    font-weight: 700;
    margin-bottom: 6px;
    color: #1e40af;
  }

  .player-card p {
    font-size: 1rem;
    color: #6b7280;
    margin-bottom: 14px;
    font-style: italic;
  }

  .player-actions {
    display: flex;
    justify-content: center;
    gap: 12px;
  }

  .player-actions a,
  .player-actions button {
    font-size: 0.9rem;
    padding: 8px 14px;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: background-color 0.3s ease;
    border: none;
  }

  .player-actions a {
    background-color: #2563eb;
    color: white;
    text-decoration: none;
  }
  .player-actions a:hover {
    background-color: #1d4ed8;
  }

  .player-actions button {
    background-color: #ef4444;
    color: white;
  }
  .player-actions button:hover {
    background-color: #b91c1c;
  }

  .back-link {
    display: inline-block;
    margin-top: 40px;
    background-color: #22c55e;
    color: white;
    padding: 12px 28px;
    border-radius: 10px;
    font-weight: 700;
    text-decoration: none;
    font-size: 1.1rem;
    transition: background-color 0.3s ease;
    box-shadow: 0 4px 12px rgba(34, 197, 94, 0.4);
  }
  .back-link:hover {
    background-color: #16a34a;
    box-shadow: 0 6px 18px rgba(22, 163, 74, 0.6);
  }

  /* Responsive */
  @media (max-width: 600px) {
    .team-info {
      flex-direction: column;
      align-items: center;
    }
    .team-description {
      max-width: 100%;
      text-align: center;
    }
    .players-grid {
      grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
    }
  }
</style>

<div class="team-detail-container">
  <div class="team-info">
    <img src="{{ asset('img/' . $team->logo) }}" alt="Logo de {{ $team->name }}" class="team-logo">
    <div>
      <h1>{{ $team->name }}</h1>
      <p class="team-description">{{ $team->description }}</p>
    </div>
  </div>

  <div class="players-section">
    <h2>Joueurs de l’équipe</h2>

    @if ($team->players->isEmpty())
      <p style="font-style: italic; color: #6b7280;">Aucun joueur enregistré pour cette équipe.</p>
    @else
      <div class="players-grid">
        @foreach ($team->players as $player)
          <div class="player-card">
            <img src="{{ asset('storage/' . ($player->photo ?? 'default.png')) }}" alt="{{ $player->name }}" class="player-photo">
            <h4>{{ $player->name }}</h4>
            <p>{{ $player->position }}</p>

            <div class="player-actions">
              <a href="{{ route('players.edit', $player->id) }}">Modifier</a>
              <form action="{{ route('players.destroy', $player->id) }}" method="POST" onsubmit="return confirm('Supprimer ce joueur ?');">
                @csrf
                @method('DELETE')
                <button type="submit">Supprimer</button>
              </form>
            </div>
          </div>
        @endforeach
      </div>
    @endif
  </div>

  <a href="{{ route('home') }}" class="back-link">← Retour aux équipes</a>
</div>
@endsection
