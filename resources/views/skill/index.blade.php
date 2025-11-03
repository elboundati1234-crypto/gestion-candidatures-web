<!DOCTYPE html>
<html>
<head>
    <title>Skills</title>
    <link rel="stylesheet" href="{{ url('css/menu.css') }}">
    <link rel="icon" href="{{ url('css/image/logo1.png') }}">
    <script>
        function searchTableById() {
            const input = document.getElementById("searchInput").value.toLowerCase();
            const table = document.getElementById("skillsTable");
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
    @include('partials.menu16')

    <div style="margin-left:25%;padding:1px 16px;height:1000px;">
        @if (Auth::check() && Auth::user()->usertype)
            <div class="container mt-5">
                <h1>Skills</h1>
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif
                @if (Auth::user()->usertype === 'admin')
                    <a href="{{ route('skill.create') }}" class="btn btn-primary mb-3">Add Skill</a><br>
                    <input type="search" id="searchInput" onkeyup="searchTableById()" placeholder="Recherche par ID">
                @endif
                <br>
                <table id="skillsTable" style="border: 3px solid black; color: black; width: 100%;" class="card">
                    <thead>
                        <tr>
                            @if (Auth::user()->usertype === 'admin')
                                <th class="p2">ID</th>
                                <th class="p2">Skill</th>
                                <th class="p2">Description</th>
                                <th class="p2">Type</th>
                                <th class="p2">Niveau</th>
                                <th class="p2">Date de Création</th>
                                <th class="p2">Date de Modification</th>
                                <th class="p2">Actions</th>
                            @else
                                <th class="p2">Skill</th>
                                <th class="p2">Description</th>
                                <th class="p2">Type</th>
                                <th class="p2">Niveau</th>
                                <th class="p2">Actions</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($skills as $skill)
                            @if (Auth::user()->usertype === 'admin' || $skill->user_id === Auth::id())
                                <tr>
                                    @if (Auth::user()->usertype === 'admin')
                                        <td class="p2">{{ $skill->user_id }}</td>
                                        <td class="p3">{{ $skill->skill }}</td>
                                        <td class="p3">{{ $skill->description }}</td>
                                        <td class="p3">{{ $skill->type }}</td>
                                        <td class="p3">{{ $skill->niveau }}</td>
                                        <td class="p3">{{ $skill->created_at }}</td>
                                        <td class="p3">{{ $skill->updated_at }}</td>
                                    @else
                                        <td class="p3">{{ $skill->skill }}</td>
                                        <td class="p3">{{ $skill->description }}</td>
                                        <td class="p3">{{ $skill->type }}</td>
                                        <td class="p3">{{ $skill->niveau }}</td>
                                    @endif
                                    <td>
                                        @if (Auth::user()->usertype === 'admin' || $skill->user_id === Auth::id())
                                            <a href="{{ route('skill.edit', $skill->id) }}" class="p5">Modifier</a>
                                            <form action="{{ route('skill.destroy', $skill->id) }}" method="POST" style="display:inline;">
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
