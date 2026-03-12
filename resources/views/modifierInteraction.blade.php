@extends('layouts.master')

@section('content')
    <br><br>
    <div class="container">
        <h2>Modifier une interaction</h2>

        <form method="POST" action="{{ url('/interactions/modifier/'.$interaction->id_medicament.'/'.$interaction->med_id_medicament) }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Médicament 1</label>
                <select name="medicament1" class="form-control">
                    @foreach($medicaments as $medicament)
                        <option value="{{ $medicament->id_medicament }}"
                            {{ $interaction->id_medicament == $medicament->id_medicament ? 'selected' : '' }}>
                            {{ $medicament->nom_commercial }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Médicament 2</label>
                <select name="medicament2" class="form-control">
                    @foreach($medicaments as $medicament)
                        <option value="{{ $medicament->id_medicament }}"
                            {{ $interaction->med_id_medicament == $medicament->id_medicament ? 'selected' : '' }}>
                            {{ $medicament->nom_commercial }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-success">Modifier</button>
            <a href="{{ url('/interactions') }}" class="btn btn-secondary">Retour</a>
        </form>
    </div>
@endsection
