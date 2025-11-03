<!DOCTYPE html>
<html>
<head>
@if (Auth::user()->usertype === 'admin')
    <title>Liste des Utilisateurs</title>
    @else
    <title>COMPTE</title>
    
    @endif

    <link rel="stylesheet" href="{{ url('css/menu.css') }}">
    <link rel="icon" href="{{ url('css/image/logo1.png') }}">
    <script>
        function searchTable() {
            const input = document.getElementById("searchInput").value.toLowerCase();
            const table = document.getElementById("userTable");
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
    @include('partials.menu3')

    <div style="margin-left:25%;padding:1px 16px;height:1000px;">
        @if (Auth::check() && Auth::user()->usertype)
            <div class="container mt-5">
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if (Auth::user()->usertype === 'admin')
                    <h1>Liste des Utilisateurs</h1>
                    <a href="{{ route('user.create') }}" class="btn btn-primary mb-3">Ajouter un Utilisateur</a>
                @else
                    <h1>Compte</h1>
                @endif
                <br>
                @if (Auth::user()->usertype === 'admin')
                    <input type="search" id="searchInput" onkeyup="searchTable()" placeholder="Rechercher...">
                    <table id="userTable" style="border: 3px solid black; color: black; width: 100%;" class="card">
                        <thead>
                            <tr>
                                <th class="p2">ID</th>
                                <th class="p2">Nom</th>
                                <th class="p2">Type</th>
                                <th class="p2">Email</th>
                                <th class="p2">Date de Création</th>
                                <th class="p2">Date de Modification</th>
                                <th class="p2">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $user)
                                <tr>
                                    <td class="p2">{{ $user->id }}</td>
                                    <td class="p3">{{ $user->name }}</td>
                                    <td class="p3">{{ $user->usertype }}</td>
                                    <td class="p3">{{ $user->email }}</td>
                                    <td class="p3">{{ $user->created_at }}</td>
                                    <td class="p3">{{ $user->updated_at }}</td>
                                    <td class="p3">
                                        <a href="{{ route('user.edit', $user->id) }}" class="p5">Modifier</a>
                                        <form action="{{ route('user.destroy', $user->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p4">Supprimer</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    @foreach ($users as $user)
                        @if ($user->id === Auth::id())
                            <div class="card">
                                <h2>Informations de l'utilisateur</h2>
                                <p><strong>Nom: </strong>{{ $user->name }}</p>
                                <p><strong>Email: </strong>{{ $user->email }}</p>
                                <a href="{{ route('user.edit', $user->id) }}" class="btn btn-primary">Modifier</a>
                            </div>
                        @endif
                    @endforeach
                @endif
            </div>
        @else
            <script>window.location = "/";</script>
        @endif
    </div>
</body>
</html>
