<!DOCTYPE html>
<html>
<head>
    <title>Liste des Condidas</title>
    <link rel="stylesheet" href="{{ url('css/menu.css') }}">
    <link rel="icon" href="{{ url('css/image/logo1.png') }}">
    <script>
        function searchTable() {
            const input = document.getElementById("searchInput").value.toLowerCase();
            const table = document.getElementById("condidaTable");
            const rows = table.getElementsByTagName("tr");

            for (let i = 1; i < rows.length; i++) {
                const cells = rows[i].getElementsByTagName("td");
                let match = false;

                for (let j = 0; j < cells.length; j++) {
                    if (cells[j].innerText.toLowerCase().includes(input)) {
                        match = true;
                        break;
                    }
                }

                rows[i].style.display = match ? "" : "none";
            }
        }
    </script>
</head>
<body>
    @include('partials.menu5')

    <div style="margin-left:25%;padding:1px 16px;height:1000px;">
        @if (Auth::check() && Auth::user()->usertype)
            <div class="container mt-5">
                <h1>Liste des Condidas</h1>
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif
                @if (Auth::user()->usertype === 'admin')
                    <a href="{{ route('condida.create') }}" class="btn btn-primary mb-3">Ajouter un Condida</a><br>
                    <input type="search" id="searchInput" onkeyup="searchTable()" placeholder="Rechercher...">
                @endif
                <br>
                <table id="condidaTable" class="card" style="border: 3px solid black; color: black; width: 100%;">
                    <thead>
                        <tr>
                            @if (Auth::user()->usertype === 'admin')
                                <th class="p2">ID</th>
                                <th class="p2">Nom</th>
                                <th class="p2">Prénom</th>
                                <th class="p2">Date de Naissance</th>
                                <th class="p2">Email</th>
                                <th class="p2">Adresse</th>
                                <th class="p2">Téléphone</th>
                                <th class="p2">CV</th>
                                <th class="p2">Date de Création</th>
                                <th class="p2">Date de Modification</th>
                                <th class="p2">Actions</th>
                            @else
                                <th class="p2">Nom</th>
                                <th class="p2">Prénom</th>
                                <th class="p2">Date de Naissance</th>
                                <th class="p2">Email</th>
                                <th class="p2">Adresse</th>
                                <th class="p2">Téléphone</th>
                                <th class="p2">CV</th>
                                <th class="p2">Actions</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($condidas as $condida)
                            @if (Auth::user()->usertype === 'admin' || $condida->user_id === Auth::id())
                                <tr>
                                    @if (Auth::user()->usertype === 'admin')
                                        <td class="p2">{{ $condida->user_id }}</td>
                                        <td class="p3">{{ $condida->nom }}</td>
                                        <td class="p3">{{ $condida->prenom }}</td>
                                        <td class="p3">{{ $condida->datenaissence }}</td>
                                        <td class="p3">{{ $condida->email }}</td>
                                        <td class="p3">{{ $condida->adresse }}</td>
                                        <td class="p3">{{ $condida->tel }}</td>
                                        <td class="p3">
                                            <a href="{{ route('condida.cv', $condida->id) }}" class="btn btn-info">CV</a>
                                        </td>
                                        <td class="p3">{{ $condida->created_at->format('d/m/Y H:i:s') }}</td>
                                        <td class="p3">{{ $condida->updated_at->format('d/m/Y H:i:s') }}</td>
                                    @else
                                        <td class="p3">{{ $condida->nom }}</td>
                                        <td class="p3">{{ $condida->prenom }}</td>
                                        <td class="p3">{{ $condida->datenaissence }}</td>
                                        <td class="p3">{{ $condida->email }}</td>
                                        <td class="p3">{{ $condida->adresse }}</td>
                                        <td class="p3">{{ $condida->tel }}</td>
                                        <td class="p3">
                                            <a href="{{ route('condida.cv', $condida->id) }}" class="btn btn-info">CV</a>
                                        </td>
                                    @endif
                                    <td class="p3">
                                        @if (Auth::user()->usertype === 'admin' || $condida->user_id === Auth::id())
                                            <a href="{{ route('condida.edit', $condida->id) }}" class="p5">Modifier</a>
                                            <form action="{{ route('condida.destroy', $condida->id) }}" method="POST" style="display:inline;">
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
