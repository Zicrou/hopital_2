@extends("base")

@section("content")
    <span class="h1 text-center">Type d'Etablissements</span> <a href="{{ route("type-etablissements.create") }}" class="h1 btn btn-primary">Ajouter</a>
    <div class="card">
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($type_etablissements as $type_etablissement)
                        <tr>
                            <td>{{ $type_etablissement->nom }}</td>
                            <td class="text-end">
                                <a href="{{ route("type-etablissements.edit", $type_etablissement->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                <form action="{{ route("type-etablissements.destroy", $type_etablissement->id) }}" method="post" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                        <tr>

                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
