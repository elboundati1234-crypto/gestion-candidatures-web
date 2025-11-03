
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="{{ url('css/menu.css') }}">
    <link rel="stylesheet" href="{{ url('css/style2.css') }}">
    <link rel="icon" href="{{ url('css/image/logo1.png') }}">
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
        <h1>Tableau de Bord Utilisateur</h1>

      
        <div class="card">
            <h2>Notification Importante</h2>
            @foreach($contacts as $contact)
                <div class="notification">
                    
                    <p><strong>Message:</strong> {{ $contact->contact }}    &nbsp  &nbsp   &nbsp <strong>Date de l'envoi:</strong> {{ $contact->created_at }}</p>
                   
                    <form action="{{ route('contact.destroy', $contact->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p4">Supprimer</button>
                    </form>
                    <hr>
                </div>
            @endforeach
        </div>

        
        
        <div class="card">
            <h2>Actions Rapides</h2>
            <a href='/logout/contact' class="btn btn-primary">Contact</a>
            <a href='/logout/index' class="btn btn-secondary">Logout</a>
          
        </div>
    </div>
    @else
            <script>window.location = "/";</script>
        @endif
</body>
</html>
