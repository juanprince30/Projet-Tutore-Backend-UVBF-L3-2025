@extends('main.index')

@section('title', 'Réservations')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Liste des Commandes</h2>

    <table class="table table-bordered table-striped">
        <thead class="bg-my">
            <tr>
                <th class="text-dark">#</th>
                <th class="text-dark">Nom</th>
                <th class="text-dark">Email</th>
                <th class="text-dark">Médicament</th>
                <th class="text-dark">Quantité</th>
                <th class="text-dark">Statut</th>
                <th class="text-dark">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($reservation as $index => $res)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $res->user->name }}</td>
                    <td>{{ $res->user->email }}</td>
                    <td>{{ $res->stock->drug->nom_drug ?? 'Non défini' }}</td>
                    <td>{{ $res->quantite_reservation }}</td>
                    <td>
                        @if ($res->statut_reservation === 'valider')
                            <span class="badge badge-success">Valider</span>
                        @elseif ($res->statut_reservation === 'en cours')
                            <span class="badge badge-warning">En Cours</span>
                        @else
                            <span class="badge badge-danger">{{ $res->statut_reservation }}</span>
                        @endif
                    </td>
                    <td>
                        <form action="{{ route('reservation.update', $res->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <select name="statut" id="statut" class="form-control d-inline w-auto" onchange="this.form.submit()">
                                <option disabled selected>Modifier Statut</option>
                                <option value="valider">Valider</option>
                                <option value="en cours">En attente</option>
                                <option value="annuler">Annuler</option>
                            </select>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection
