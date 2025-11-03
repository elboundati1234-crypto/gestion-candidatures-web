<!DOCTYPE html>
<html>
<head>
    <title>Ajouter Diplome</title>
    <link rel="stylesheet" href="{{ url('css/menu.css') }}">
    <link rel="icon" href="{{ url('css/image/logo1.png') }}">
</head>
<body>
    @include('partials.menu6')
    <div style="margin-left:25%;padding:1px 16px;height:1000px;">
    
   
    <div class="container mt-5">
        <h1>Ajouter un Diplome</h1>
        @if (Auth::check() && Auth::user()->usertype)
        <form action="{{ route('diplome.store') }}" method="POST" class="card">
            @csrf
            @if (Auth::user()->usertype === 'admin')
                <div class="form-group">
                    <label for="user_id">Utilisateur</label>
                    <select class="form-control" id="user_id" name="user_id" required>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>
            @else
                <input type="hidden" name="user_id" value="{{ Auth::id() }}">
            @endif
            <div class="form-group">
                <label for="titre">Titre</label>
                <input type="text" class="form-control" id="titre" name="titre" required>
            </div>
            <div class="form-group">
                <label for="etablissement">Établissement</label>
                <input type="text" class="form-control" id="etablissement" name="etablissement" required>
            </div>
            <div class="form-group">
                <label for="ville">Ville</label>
                <input type="text" class="form-control" id="ville" name="ville" required>
            </div>
            <div class="form-group">
                <label for="date_debut">Date de début</label>
                <input type="date" class="form-control" id="date_debut" name="date_debut" required>
            </div>
            <div class="form-group">
                <label for="date_fin">Date de fin</label>
                <input type="date" class="form-control" id="date_fin" name="date_fin" required>
            </div>
            <div class="form-group">
                <label for="mention">Mention</label>
                <input type="text" class="form-control" id="mention" name="mention" required>
            </div>
            <div class="form-group">
                <label for="note">Note</label>
                <input type="number" step="0.01" class="form-control" id="note" name="note" required>
            </div>
            <br>
            <button type="submit" class="btn btn-primary">Ajouter</button>
        </form>
        @else
            <script>window.location = "/";</script>
        @endif
    </div>
</div>
</body>
</html>
