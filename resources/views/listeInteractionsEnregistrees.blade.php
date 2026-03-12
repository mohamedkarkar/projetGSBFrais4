@extends('layouts.master')

@section('content')
    <div class="container py-5">

        <h1 class="fw-bold text-primary mb-4">
            Interactions médicamenteuses enregistrées
        </h1>

        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body p-4">

                <div class="table-responsive">
                    <table class="table table-hover align-middle">

                        <thead class="table-light">
                        <tr>
                            <th>Médicament 1</th>
                            <th>Médicament 2</th>
                        </tr>
                        </thead>

                        <tbody>

                        @forelse($interactions as $interaction)
                            <tr>
                                <td>
                                <span class="fw-bold text-dark">
                                    {{ $interaction->medicament1 }}
                                </span>
                                </td>

                                <td>
                                <span class="fw-bold text-dark">
                                    {{ $interaction->medicament2 }}
                                </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="text-center text-muted py-4">
                                    Aucune interaction enregistrée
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
