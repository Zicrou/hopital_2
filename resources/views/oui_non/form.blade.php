@extends('base')
@section('title', $ouiNon->exists ? 'Modifier une réponse' : 'Ajouter une réponse')
@section('content')
    <div class="heading"><div><div class="eyebrow">Référentiel</div><h1>{{ $ouiNon->exists ? 'Modifier une réponse' : 'Ajouter une réponse' }}</h1><p class="sub">Renseignez le libellé de la réponse.</p></div></div>
    <div class="card form-card"><form action="{{ route($ouiNon->exists ? 'oui-non.update' : 'oui-non.store', ['id' => $ouiNon->id]) }}" method="POST">@csrf @method($ouiNon->exists ? 'put' : 'post') @include('shared.input', ['label' => 'Libellé', 'name' => 'libelle', 'value' => $ouiNon->libelle])<div class="actions"><button type="submit" class="btn">Enregistrer</button><a href="{{ route('oui-non.index') }}" class="btn secondary">Annuler</a></div></form></div>
@endsection
