@extends('base')
@section('title', $type_etablissement->exists ? 'Modifier un type' : 'Ajouter un type')
@section('content')
    <div class="heading"><div><div class="eyebrow">Référentiel</div><h1>{{ $type_etablissement->exists ? 'Modifier un type' : 'Ajouter un type' }}</h1><p class="sub">Renseignez le libellé du type d’établissement.</p></div></div>
    <div class="card form-card"><form action="{{ route($type_etablissement->exists ? 'type-etablissements.update' : 'type-etablissements.store', ['type_etablissement' => $type_etablissement->id]) }}" method="POST">@csrf @method($type_etablissement->exists ? 'put' : 'post') @include('shared.input', ['label' => "Nom du type d'établissement", 'name' => 'nom', 'value' => $type_etablissement->nom])<div class="actions"><button type="submit" class="btn">Enregistrer</button><a href="{{ route('type-etablissements.index') }}" class="btn secondary">Annuler</a></div></form></div>
@endsection
