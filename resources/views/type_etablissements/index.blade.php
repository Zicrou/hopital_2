@extends('base')
@section('title', 'Types d’établissements')
@section('content')
    <div class="heading"><div><div class="eyebrow">Référentiel</div><h1>Types d’établissements</h1><p class="sub">Gérez les catégories utilisées par l’application.</p></div><a href="{{ route('type-etablissements.create') }}" class="btn">＋ Ajouter un type</a></div>
    <div class="card">
        <table class="table"><thead><tr><th>Nom</th><th class="text-end">Actions</th></tr></thead><tbody>
            @forelse($type_etablissements as $type_etablissement)
                <tr><td><strong>{{ $type_etablissement->nom }}</strong></td><td class="text-end"><div class="actions justify-end"><a href="{{ route('type-etablissements.edit', $type_etablissement->id) }}" class="btn secondary small">Modifier</a><form action="{{ route('type-etablissements.destroy', $type_etablissement->id) }}" method="post" class="inline-form">@csrf @method('DELETE')<button type="submit" class="btn danger small" onclick="return confirm('Supprimer ce type ?')">Supprimer</button></form></div></td></tr>
            @empty
                <tr><td colspan="2" class="muted">Aucun type enregistré.</td></tr>
            @endforelse
        </tbody></table>
    </div>
@endsection
