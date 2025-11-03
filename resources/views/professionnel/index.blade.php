<!DOCTYPE html>
<html>
<head>
    <title>Liste des Expériences Professionnelles</title>
    <link rel="stylesheet" href="{{ url('css/menu.css') }}">
    <link rel="icon" href="{{ url('css/image/logo1.png') }}">
    <script>
        function searchTableById() {
            const input = document.getElementById("searchInput").value.toLowerCase();
            const table = document.getElementById("professionnelTable");
            const rows = table.getElementsByTagName("tr");

            for (let i = 1; i < rows.length; i++) {
                const cell = rows[i].getElementsByTagName("td")[0];
                if (cell) {
                    const id = cell.innerText.toLowerCase();
                    rows[i].style.display = id.includes(input) ? "" : "none";
                }
            }
        }
    </script>
</head>
<body>
    @include('partials.menu12')

    <div style="margin-left:25%;padding:1px 16px;height:1000px;">
        @if (Auth::check() && Auth::user()->usertype)
            <div class="container mt-5">
                <h1>Liste des Expériences Professionnelles</h1>
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif
                @if (Auth::user()->usertype === 'admin')
                    <a href="{{ route('professionnel.create') }}" class="btn btn-primary mb-3">Ajouter une Expérience</a><br>
                    <input type="search" id="searchInput" onkeyup="searchTableById()" placeholder="Recherche par ID">
                @endif
                <br>
                <table id="professionnelTable" style="border: 3px solid black; color: black; width: 100%;" class="card">
                    <thead>
                        <tr>
                            @if (Auth::user()->usertype === 'admin')
                                <th class="p2">ID</th>
                                <th class="p2">Poste</th>
                                <th class="p2">Description</th>
                                <th class="p2">Entreprise</th>
                                <th class="p2">Ville</th>
                                <th class="p2">Date de Début</th>
                                <th class="p2">Date de Fin</th>
                                <th class="p2">Motif de Sortie</th>
                                <th class="p2">Date de Création</th>
                                <th class="p2">Date de Modification</th>
                                <th class="p2">Actions</th>
                            @else
                                <th class="p2">Poste</th>
                                <th class="p2">Description</th>
                                <th class="p2">Entreprise</th>
                                <th class="p2">Ville</th>
                                <th class="p2">Date de Début</th>
                                <th class="p2">Date de Fin</th>
                                <th class="p2">Motif de Sortie</th>
                                <th class="p2">Actions</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($professionnels as $professionnel)
                            @if (Auth::user()->usertype === 'admin' || $professionnel->user_id === Auth::id())
                                <tr>
                                    @if (Auth::user()->usertype === 'admin')
                                        <td class="p2">{{ $professionnel->user_id }}</td>
                                        <td class="p3">{{ $professionnel->poste }}</td>
                                        <td class="p3">{{ $professionnel->description }}</td>
                                        <td class="p3">{{ $professionnel->entreprise }}</td>
                                        <td class="p3">{{ $professionnel->ville }}</td>
                                        <td class="p3">{{ $professionnel->date_debut }}</td>
                                        <td class="p3">{{ $professionnel->date_fin }}</td>
                                        <td class="p3">{{ $professionnel->motif_sortie }}</td>
                                        <td class="p3">{{ $professionnel->created_at }}</td>
                                        <td class="p3">{{ $professionnel->updated_at }}</td>
                                    @else
                                        <td class="p3">{{ $professionnel->poste }}</td>
                                        <td class="p3">{{ $professionnel->description }}</td>
                                        <td class="p3">{{ $professionnel->entreprise }}</td>
                                        <td class="p3">{{ $professionnel->ville }}</td>
                                        <td class="p3">{{ $professionnel->date_debut }}</td>
                                        <td class="p3">{{ $professionnel->date_fin }}</td>
                                        <td class="p3">{{ $professionnel->motif_sortie }}</td>
                                    @endif
                                    <td>
                                        @if (Auth::user()->usertype === 'admin' || $professionnel->user_id === Auth::id())
                                            <a href="{{ route('professionnel.edit', $professionnel->id) }}" class="p5">Modifier</a>
                                            <form action="{{ route('professionnel.destroy', $professionnel->id) }}" method="POST" style="display:inline-block;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="p4">Supprimer</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <script>window.location = "/";</script>
        @endif
    </div>
</body>
</html>
