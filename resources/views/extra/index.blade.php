<!DOCTYPE html>
<html>
<head>
    <title>Liste des Diplomes</title>
    <link rel="stylesheet" href="{{ url('css/menu.css') }}">
    <link rel="icon" href="{{ url('css/image/logo1.png') }}">
    <script>
        function searchTableById() {
            const input = document.getElementById("searchInput").value.toLowerCase();
            const table = document.getElementById("extraTable");
            const rows = table.getElementsByTagName("tr");

            for (let i = 0; i < rows.length; i++) {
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
    @include('partials.menu20')

    <div style="margin-left:25%;padding:1px 16px;height:1000px;">
    @if (Auth::check() && Auth::user()->usertype)
    <div class="container">
        <h1>Informations Supplémentaires</h1>
        @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            @if (Auth::user()->usertype === 'admin')
        <a href="{{ route('extra.create') }}" class="btn btn-primary mb-3">Ajouter des Informations Supplémentaires</a><br>
        <input type="search" id="searchInput" onkeyup="searchTableById()" placeholder="Recherche par ID">
        @endif
        <br>
        <table id="extraTable" style="border: 3px solid black; color: black; width: 100%;" class="card">
            <thead>
                <tr>
                @if (Auth::user()->usertype === 'admin')
                    <th class="p2">ID</th>
                  
                    <th class="p2">Notes</th>
                    <th class="p2">Date de Création</th>
                    <th class="p2">Date de Modification</th>
                    <th class="p2">Actions</th>
                @else
                    <th class="p2">Notes</th>
                    <th class="p2">Actions</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach ($extras as $extra)
                @if (Auth::user()->usertype === 'admin' || $extra->user_id === Auth::id())
                    <tr>
                    @if (Auth::user()->usertype === 'admin')
                        <td class="p2">{{ $extra->user_id }}</td>
                        
                        <td class="p3">{{ $extra->notes }}</td>
                        <td class="p3">{{ $extra->created_at }}</td>
                        <td class="p3">{{ $extra->updated_at }}</td>
                    @else
                    <td class="p3">{{ $extra->notes }}</td>
                    @endif
                        <td class="p3">
                        @if (Auth::user()->usertype === 'admin' || $extra->user_id === Auth::id())
                            <a href="{{ route('extra.edit', $extra->id) }}" class="p5">Modifier</a>
                            <form action="{{ route('extra.destroy', $extra->id) }}" method="POST" style="display:inline;">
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
