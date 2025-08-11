@extends('layout.base')

@section('content')
<style>
  /* Reset et global */
  body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f9fafb;
    margin: 0;
    padding: 0;
    color: #374151;
  }

  h1 {
    text-align: center;
    margin-top: 40px;
    font-size: 2.8rem;
    font-weight: 700;
    color: #2563eb;
    line-height: 1.2;
  }

  p.description {
    max-width: 600px;
    margin: 10px auto 40px;
    text-align: center;
    font-size: 1.1rem;
    color: #6b7280;
  }

  .container {
    max-width: 1100px;
    margin: 0 auto 60px;
    padding: 0 20px;
  }

  /* Grille des équipes */
  .team-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 28px;
  }

  /* Carte d'équipe */
  .team-card {
    background-color: white;
    border-radius: 16px;
    padding: 25px 20px;
    box-shadow: 0 6px 15px rgba(0,0,0,0.07);
    text-align: center;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }
  .team-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.12);
  }

  /* Logo de l’équipe */
  .team-logo {
    width: 100px;
    height: 100px;
    object-fit: contain;
    margin-bottom: 18px;
    border-radius: 12px;
    background-color: #f3f4f6;
    box-shadow: 0 3px 8px rgba(0,0,0,0.1);
  }

  /* Logo spécifique PSG */
  .logo-psg {
    width: 70px;
    height: 70px;
  }

  /* Nom équipe */
  .team-card h3 {
    font-size: 1.5rem;
    font-weight: 700;
    color: #1e40af;
    margin-bottom: 14px;
  }

  /* Description */
  .team-card p {
    font-size: 1rem;
    color: #4b5563;
    min-height: 56px;
    margin-bottom: 22px;
  }

  /* Bouton détail */
  .team-btn {
    padding: 12px 30px;
    background-color: #2563eb;
    color: white;
    font-weight: 600;
    border-radius: 10px;
    text-decoration: none;
    display: inline-block;
    transition: background-color 0.3s ease;
  }
  .team-btn:hover {
    background-color: #1e40af;
  }

  /* Bouton ajouter une équipe */
  .add-team-link {
    display: block;
    width: fit-content;
    margin: 40px auto 0;
    padding: 14px 36px;
    background-color: #22c55e;
    color: white;
    font-weight: 700;
    border-radius: 14px;
    text-decoration: none;
    box-shadow: 0 6px 15px rgba(34,197,94,0.4);
    transition: background-color 0.3s ease, box-shadow 0.3s ease;
  }
  .add-team-link:hover {
    background-color: #16a34a;
    box-shadow: 0 8px 22px rgba(22,163,74,0.6);
  }

  /* Responsive */
  @media (max-width: 480px) {
    .team-card {
      padding: 20px 15px;
    }
    .team-logo {
      width: 80px;
      height: 80px;
    }
  }
</style>

<h1>Parcourir toutes <br> les équipes</h1>
<p class="description">Parcourez la liste de toutes les équipes du championnat du TOGO</p>

<div class="container">
    <div class="team-grid">
        @foreach ($teams as $team)
            <div class="team-card">
                <img
                    src="{{ asset('img/' . $team->logo) }}"
                    alt="Logo de {{ $team->name }}"
                    class="team-logo {{ $team->name === 'PSG' ? 'logo-psg' : '' }}">
                
                <h3>{{ $team->name }}</h3>
                <p>{{ Str::limit($team->description, 80) }}</p>

                <a href="{{ route('teams.show', $team->id) }}" class="team-btn">Détail d'équipe</a>
            </div>
        @endforeach
    </div>

    <a href="{{ route('teams.create') }}" class="add-team-link">Ajouter une équipe</a>
</div>
@endsection
