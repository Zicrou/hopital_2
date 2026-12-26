@extends("base")

@section("content")

    <h1 class="text-center">{{ $type_etablissement->exists? "Modifier un type d'établissement" : "Ajouter un type d'établissement" }}</h1>
    <div class="card">
        <div class="card-body">
            <form action="{{ route($type_etablissement->exists ? "type-etablissements.update" : "type-etablissements.store",  ['type_etablissement' => $type_etablissement->id]) }}" method="POST">
                @csrf
                @method($type_etablissement->exists ? 'put' : 'post')
                <div class="mb-3">
                    <label for="nom" class="form-label">Nom du type l'établissement</label>
                    <input type="text" name="nom" id="nom" class="form-control" value="{{ $type_etablissement->nom }}" required>
                </div>
                <button type="submit" class="btn btn-primary">Enregistrer</button>
            </form>
        </div>
    </div>
@endsection
