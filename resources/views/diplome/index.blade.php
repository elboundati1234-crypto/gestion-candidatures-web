<!DOCTYPE html>
<html>
<head>
    <title>Liste des Diplomes</title>
    <link rel="stylesheet" href="{{ url('css/menu.css') }}">
    <link rel="icon" href="{{ url('css/image/logo1.png') }}">
    <script>
        function searchTableById() {
            const input = document.getElementById("searchInput").value.toLowerCase();
            const table = document.getElementById("diplomeTable");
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
    @include('partials.menu7')

    <div style="margin-left:25%;padding:1px 16px;height:1000px;">
        @if (Auth::check() && Auth::user()->usertype)
            <div class="container mt-5">
                <h1>Liste des Diplomes</h1>
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif
                @if (Auth::user()->usertype === 'admin')
                    <a href="{{ route('diplome.create') }}" class="btn btn-primary mb-3">Ajouter un Diplome</a><br>
                    <input type="search" id="searchInput" onkeyup="searchTableById()" placeholder="Recherche par ID">
                @endif
                <br>
                <table id="diplomeTable" style="border: 3px solid black; color: black; width: 100%;" class="card">
                    <thead>
                        <tr>
                            @if (Auth::user()->usertype === 'admin')
                                <th class="p2">ID</th>
                                <th class="p2">Titre</th>
                                <th class="p2">Établissement</th>
                                <th class="p2">Ville</th>
                                <th class="p2">Date de Début</th>
                                <th class="p2">Date de Fin</th>
                                <th class="p2">Mention</th>
                                <th class="p2">Note</th>
                                <th class="p2">Date de Création</th>
                                <th class="p2">Date de Modification</th>
                                <th class="p2">Actions</th>
                            @else
                                <th class="p2">Titre</th>
                                <th class="p2">Établissement</th>
                                <th class="p2">Ville</th>
                                <th class="p2">Date de Début</th>
                                <th class="p2">Date de Fin</th>
                                <th class="p2">Mention</th>
                                <th class="p2">Note</th>
                                <th class="p2">Actions</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($diplomes as $diplome)
                            @if (Auth::user()->usertype === 'admin' || $diplome->user_id === Auth::id())
                                <tr>
                                    @if (Auth::user()->usertype === 'admin')
                                        <td class="p2">{{ $diplome->user_id }}</td>
                                        <td class="p3">{{ $diplome->titre }}</td>
                                        <td class="p3">{{ $diplome->etablissement }}</td>
                                        <td class="p3">{{ $diplome->ville }}</td>
                                        <td class="p3">{{ $diplome->date_debut }}</td>
                                        <td class="p3">{{ $diplome->date_fin }}</td>
                                        <td class="p3">{{ $diplome->mention }}</td>
                                        <td class="p3">{{ $diplome->note }}</td>
                                        <td class="p3">{{ $diplome->created_at }}</td>
                                        <td class="p3">{{ $diplome->updated_at }}</td>
                                    @else
                                        <td class="p3">{{ $diplome->titre }}</td>
                                        <td class="p3">{{ $diplome->etablissement }}</td>
                                        <td class="p3">{{ $diplome->ville }}</td>
                                        <td class="p3">{{ $diplome->date_debut }}</td>
                                        <td class="p3">{{ $diplome->date_fin }}</td>
                                        <td class="p3">{{ $diplome->mention }}</td>
                                        <td class="p3">{{ $diplome->note }}</td>
                                    @endif
                                    <td class="p3">
                                        @if (Auth::user()->usertype === 'admin' || $diplome->user_id === Auth::id())
                                            <a href="{{ route('diplome.edit', $diplome->id) }}" class="p5">Modifier</a>
                                            <form action="{{ route('diplome.destroy', $diplome->id) }}" method="POST" style="display:inline;">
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
