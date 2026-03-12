@extends('layouts.master')

@section('content')
    <div class="container py-5">

        <div class="mb-4">
            <h1 class="fw-bold text-primary">Gestion des interactions</h1>
            <p class="text-muted mb-0">
                Médicament sélectionné : <strong>{{ $medicamentSelectionne->nom_commercial }}</strong>
            </p>
        </div>

        @if(session('erreur'))
            <div class="alert alert-danger rounded-3">
                {{ session('erreur') }}
            </div>
        @endif

        @if(session('success'))
            <div class="alert alert-success rounded-3">
                {{ session('success') }}
            </div>
        @endif

        <div class="card shadow-sm border-0 rounded-4 mb-4">
            <div class="card-body p-4">
                <h4 class="fw-bold mb-3">Interactions déjà enregistrées</h4>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                        <tr>
                            <th>Médicament sélectionné</th>
                            <th>Médicament en interaction</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($interactions as $interaction)
                            <tr>
                                <td>{{ $interaction->medicamentSelectionne }}</td>
                                <td>{{ $interaction->autreMedicament }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="text-center text-muted py-4">
                                    Aucune interaction enregistrée pour ce médicament.
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body p-4">
                <h4 class="fw-bold mb-3">Ajouter une nouvelle interaction</h4>

                <form method="POST" action="{{ url('/interactions/valider') }}">
                    @csrf

                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Médicament sélectionné</label>
                            <select name="medicament1" class="form-select form-select-lg rounded-3" required>
                                @foreach($medicaments as $medicament)
                                    <option value="{{ $medicament->id_medicament }}"
                                        {{ $medicamentSelectionne->id_medicament == $medicament->id_medicament ? 'selected' : '' }}>
                                        {{ $medicament->nom_commercial }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Médicament en interaction</label>
                            <select name="medicament2" class="form-select form-select-lg rounded-3" required>
                                <option value="">Choisir un médicament</option>
                                @foreach($medicaments as $medicament)
                                    @if($medicament->id_medicament != $medicamentSelectionne->id_medicament)
                                        <option value="{{ $medicament->id_medicament }}">
                                            {{ $medicament->nom_commercial }}
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-success btn-lg rounded-3 px-4">
                            Ajouter l’interaction
                        </button>

                        <a href="{{ url('/interactions') }}" class="btn btn-outline-secondary btn-lg rounded-3 px-4">
                            Retour
                        </a>
                    </div>
                </form>
            </div>
        </div>

    </div>
@endsection
