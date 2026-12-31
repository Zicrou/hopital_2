@extends('base')
@section('title', 'Réponses oui / non')
@section('content')
    <div class="heading"><div><div class="eyebrow">Référentiel</div><h1>Réponses oui / non</h1><p class="sub">Gérez les libellés proposés dans les formulaires.</p></div><a href="{{ route('oui-non.create') }}" class="btn">＋ Ajouter une réponse</a></div>
    <div class="card table-container"><table class="table"><thead><tr><th>Libellé</th><th class="text-end">Actions</th></tr></thead><tbody>
        @forelse($ouiNons as $item)<tr><td><strong>{{ $item->libelle }}</strong></td><td class="text-end"><a href="{{ route('oui-non.edit', $item->id) }}" class="btn secondary small">Modifier</a></td></tr>
        @empty<tr><td colspan="2" class="muted">Aucune réponse enregistrée.</td></tr>@endforelse
    </tbody></table></div>
@endsection
