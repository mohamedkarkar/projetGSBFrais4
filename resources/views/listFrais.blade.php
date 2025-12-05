@extends('layouts.master')
@section('content')
    <div class="container mt-4">
        <h2 class="mb-4">Liste des fiches de frais</h2>

        <table class="table table-striped table-bordered">
            <thead class="thead-dark">
            <tr>
                <th>Mois</th>
                <th>Montant saisi</th>
                <th>Nb justificatifs</th>
                <th>Montant validé</th>
                <th>État</th>
                <th>Modifier</th>
            </tr>
            </thead>
            <tbody>
            @foreach($fiches as $frais)
                <tr>
                    <td>{{ $frais->anneemois }}</td>
                    <td>{{ $frais->montant_saisi  }}</td>
                    <td>{{ $frais->nbjustificatifs  }}</td>
                    <td>{{ $frais->montantvalide }}</td>
                    <td>{{ $frais->id_etat }}</td>
                    <td>
                        <a href="{{ url('editerFrais/' .$frais->id_frais) }}" class="btn btn-sm btn-primary">
                            Modifier
                        </a>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
