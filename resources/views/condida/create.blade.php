<!DOCTYPE html>
<html>
<head>
    <title>Ajouter Condida</title>
    <link rel="stylesheet" href="{{ url('css/menu.css') }}">
    <link rel="icon" href="{{ url('css/image/logo1.png') }}">
</head>
<body>
    @include('partials.menu4')
    <div style="margin-left:25%;padding:1px 16px;height:1000px;">
    
    
    <div class="container mt-5">
        <h1>Ajouter un Condida</h1>
        @if (Auth::check() && Auth::user()->usertype)
            <form action="{{ route('condida.store') }}" method="POST" class="card">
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
                    <label for="nom">Nom</label>
                    <input type="text" class="form-control" id="nom" name="nom" required>
                </div>
                <div class="form-group">
                    <label for="prenom">Prénom</label>
                    <input type="text" class="form-control" id="prenom" name="prenom" required>
                </div>
                <div class="form-group">
                    <label for="datenaissence">Date de naissance</label>
                    <input type="date" class="form-control" id="datenaissence" name="datenaissence" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="adresse">Adresse</label>
                    <input type="text" class="form-control" id="adresse" name="adresse" required>
                </div>
                <div class="form-group">
                    <label for="tel">Téléphone</label>
                    <input type="text" class="form-control" id="tel" name="tel" required>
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
