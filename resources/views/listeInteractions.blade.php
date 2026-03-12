@extends('layouts.master')

@section('content')
    <div class="container py-5">

        <div class="mb-4">
            <h1 class="fw-bold text-primary">Recherche des médicaments</h1>
            <p class="text-muted mb-0">
                Recherchez un médicament par son nom commercial ou par sa famille.
            </p>
        </div>

        <div class="card shadow-sm border-0 rounded-4 mb-4">
            <div class="card-body p-4">
                <h4 class="mb-4 fw-semibold">Filtres de recherche</h4>

                <form method="GET" action="{{ url('/interactions') }}">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nom du médicament</label>
                            <input type="text"
                                   name="nom"
                                   class="form-control form-control-lg rounded-3"
                                   placeholder="Ex : ADIMOL"
                                   value="{{ $nom }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Famille</label>
                            <select name="famille" class="form-select form-select-lg rounded-3">
                                <option value="">Toutes les familles</option>
                                @foreach($familles as $f)
                                    <option value="{{ $f->id_famille }}" {{ $famille == $f->id_famille ? 'selected' : '' }}>
                                        {{ $f->lib_famille }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-lg rounded-3 px-4">
                            Rechercher
                        </button>

                        <a href="{{ url('/interactions') }}" class="btn btn-outline-secondary btn-lg rounded-3 px-4">
                            Réinitialiser
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h3 class="fw-bold mb-1">Résultats</h3>
                        <p class="text-muted mb-0">
                            {{ count($medicaments) }} médicament(s) trouvé(s)
                        </p>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                        <tr>
                            <th class="fw-bold">ID</th>
                            <th class="fw-bold">Nom commercial</th>
                            <th class="fw-bold">Famille</th>
                            <th class="fw-bold">Effets</th>
                            <th class="fw-bold">Contre-indication</th>
                            <th class="fw-bold text-center">Prix</th>
                            <th class="fw-bold text-center">Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($medicaments as $medicament)
                            <tr>
                                <td class="fw-semibold">{{ $medicament->id_medicament }}</td>
                                <td>
                                    <span class="fw-bold text-dark">{{ $medicament->nom_commercial }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">
                                        {{ $medicament->lib_famille }}
                                    </span>
                                </td>
                                <td style="min-width: 280px;">
                                    {{ $medicament->effets }}
                                </td>
                                <td style="min-width: 320px;">
                                    {{ $medicament->contre_indication }}
                                </td>
                                <td class="text-center fw-bold text-success">
                                    {{ number_format($medicament->prix_echantillon, 2, ',', ' ') }} €
                                </td>
                                <td class="text-center">
                                    <a href="{{ url('/interactions/ajouter/'.$medicament->id_medicament) }}"
                                       class="btn btn-success btn-sm rounded-3">
                                        Interagir
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    Aucun médicament trouvé.
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
@endsection
