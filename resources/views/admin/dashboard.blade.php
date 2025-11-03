<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="{{ url('css/menu.css') }}">
    <link rel="stylesheet" href="{{ url('css/style2.css') }}">
    <link rel="icon" href="{{ url('css/image/logo1.png') }}">
    <script>
        function searchTable() {
            const input = document.getElementById("searchInput").value.toLowerCase();
            const table = document.getElementById("contactTable");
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
    @include('partials.menu')
    @if (Auth::check() && Auth::user()->usertype)
    <div style="margin-left:25%;padding:1px 16px;height:1000px;">
    @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
        <h1>Tableau de Bord Administrateur</h1>

      
        <div class="card">
            <h2>Statistiques Globales</h2>
          <p>Total des Utilisateurs : {{ $totalUsers }}</p>
            <p>Total des CV créés : {{ $totalCvs }}</p>
           
        </div>

       
        <div class="card">
            <h2>Gestion des Utilisateurs</h2>
            <a href="{{ route('user.index') }}" class="btn btn-primary">Voir Tous les Utilisateurs</a>
            <a href="{{ route('user.create') }}" class="btn btn-secondary">Ajouter un Utilisateur</a>
        </div>

        
        <div class="card">
            <h2>Messages utilisateur</h2>
            <input type="search" id="searchInput" onkeyup="searchTable()" placeholder="Rechercher...">
            <table id="contactTable" style="border: 3px solid black; color: black; width: 100%;">
           
            <thead>
                <tr>
                    <th class="p2">Id</th>
                    <th class="p2">Nom</th>
                    <th class="p2">Message</th>
                    <th class="p2">Date de envoyer</th>
                    <th class="p2" >Actions</th>
                </tr>
            </thead>
            <tbody>
            @foreach($contacts as $contact)
              
                    <tr>
                        <td class="p2">{{ $contact->user_id }}</td>
                        <td class="p3">{{ $contact->user->name }}</td>
                        <td class="p3">{{ $contact->contact }}</td>
                        <td class="p3">{{ $contact->created_at }}</td>
                        
                        <td class="p3">
                        @if (Auth::user()->usertype === 'admin' || $contact->user_id === Auth::id())
                            
                            <form action="{{ route('contact.destroy', $contact->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p4">Supprimer</button>
                    </form>
                            @endif
                        </td>
                    </tr>
                  
                @endforeach
            </tbody>
        </table>
        </div>
           

        
        <div class="card">
            <h2>Actions Rapides</h2>
            <a href='/logout/contact' class="btn btn-primary">Envoyer des notifications</a>
            <a href='/logout/index' class="btn btn-secondary">Logout</a>
          
        </div>
       
       </div>
       @else
            <script>window.location = "/";</script>
        @endif
</body>
</html>
