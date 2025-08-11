@extends('layout.base')

@section('content')
<style>
  body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f3f4f6;
    margin: 0;
    padding: 0;
    color: #374151;
  }

  h1 {
    text-align: center;
    margin-top: 30px;
    font-size: 2.8rem;
    color: #1e40af;
    font-weight: 700;
  }

  p.description {
    text-align: center;
    max-width: 600px;
    margin: 10px auto 40px;
    font-size: 1.1rem;
    color: #6b7280;
  }

  .container {
    max-width: 1200px;
    margin: 0 auto 60px;
    padding: 0 20px;
  }

  .add-btn {
    display: block;
    width: max-content;
    margin: 0 auto 40px;
    padding: 14px 32px;
    background-color: #22c55e;
    color: white;
    font-weight: 700;
    border-radius: 12px;
    text-decoration: none;
    box-shadow: 0 6px 15px rgba(34, 197, 94, 0.4);
    transition: background-color 0.3s ease, box-shadow 0.3s ease;
  }
  .add-btn:hover {
    background-color: #16a34a;
    box-shadow: 0 8px 20px rgba(22, 163, 74, 0.6);
  }

  .team-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 28px;
  }

  .team-card {
    background-color: white;
    border-radius: 16px;
    padding: 25px 20px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.07);
    text-align: center;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    display: flex;
    flex-direction: column;
    align-items: center;
  }
  .team-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.12);
  }

  .team-logo {
    width: 110px;
    height: 110px;
    object-fit: contain;
    margin-bottom: 18px;
    border-radius: 14px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    background-color: #f9fafb;
  }

  .team-card h3 {
    font-size: 1.5rem;
    color: #1e40af;
    margin-bottom: 12px;
    font-weight: 700;
  }

  .team-card p {
    color: #6b7280;
    font-size: 1rem;
    margin-bottom: 22px;
    min-height: 48px; /* uniform card height */
  }

  .btn-group {
    display: flex;
    gap: 12px;
    justify-content: center;
    flex-wrap: wrap;
  }

  .btn {
    padding: 10px 22px;
    border-radius: 10px;
    font-weight: 600;
    font-size: 0.95rem;
    cursor: pointer;
    border: none;
    text-decoration: none;
    transition: background-color 0.3s ease;
    user-select: none;
  }

  .team-btn {
    background-color: #2563eb;
    color: white;
    flex: 1 1 80px;
    min-width: 80px;
  }
  .team-btn:hover {
    background-color: #1e40af;
  }

  .edit-btn {
    background-color: #fbbf24;
    color: #444;
    flex: 1 1 80px;
    min-width: 80px;
  }
  .edit-btn:hover {
    background-color: #d97706;
    color: white;
  }

  .delete-btn {
    background-color: #ef4444;
    color: white;
    flex: 1 1 80px;
    min-width: 80px;
  }
  .delete-btn:hover {
    background-color: #b91c1c;
  }

  /* Responsive tweaks */
  @media (max-width: 480px) {
    .team-card {
      padding: 20px 15px;
    }
    .btn-group {
      flex-direction: column;
      gap: 10px;
    }
    .btn {
      flex: none;
      width: 100%;
    }
  }
</style>

<h1>Parcourir toutes les équipes</h1>
<p class="description">Parcourez la liste de toutes les équipes du championnat du TOGO</p>

<div class="container">
    <a href="{{ route('teams.create') }}" class="add-btn">Ajouter une équipe</a>

    <div class="team-grid">
        @foreach ($teams as $team)
            <div class="team-card">
                @if ($team->logo)
                    <img src="{{ asset('img/' . $team->logo) }}" alt="Logo de {{ $team->name }}" class="team-logo">
                @endif

                <h3>{{ $team->name }}</h3>
                <p>{{ Str::limit($team->description, 90) }}</p>

                <div class="btn-group">
                    <a href="{{ route('teams.show', $team->id) }}" class="btn team-btn">Voir</a>
                    <a href="{{ route('teams.edit', $team->id) }}" class="btn edit-btn">Modifier</a>

                    <form action="{{ route('teams.destroy', $team->id) }}" method="POST" onsubmit="return confirm('Confirmer la suppression ?');" style="display: inline-block; flex: 1 1 80px;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn delete-btn">Supprimer</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
