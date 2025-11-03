<!DOCTYPE html>
<html>
<head>
    <title>Modifier Condida</title>
    <link rel="stylesheet" href="{{ url('css/menu.css') }}">
    <link rel="icon" href="{{ url('css/image/logo1.png') }}">
</head>
<body>
    @include('partials.menu5')

    <div style="margin-left:25%;padding:1px 16px;height:1000px;">
        @if (Auth::check() && Auth::user()->usertype)
            <div class="container mt-5">
                <h1>Modifier Condida</h1>
                <form action="{{ route('condida.update', $condida->id) }}" method="POST" class="card">
                    @csrf
                    @method('PUT')
                    @if (Auth::user()->usertype === 'admin')
                        <div class="form-group">
                            <label for="user_id">Utilisateur</label>
                            <select class="form-control" id="user_id" name="user_id" required>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ $user->id == $condida->user_id ? 'selected' : '' }}>{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    @else
                        <input type="hidden" name="user_id" value="{{ $condida->user_id }}">
                    @endif
                    <div class="form-group">
                        <label for="nom">Nom</label>
                        <input type="text" class="form-control" id="nom" name="nom" value="{{ $condida->nom }}" required>
                    </div>
                    <div class="form-group">
                        <label for="prenom">Prénom</label>
                        <input type="text" class="form-control" id="prenom" name="prenom" value="{{ $condida->prenom }}" required>
                    </div>
                    <div class="form-group">
                        <label for="datenaissence">Date de naissance</label>
                        <input type="date" class="form-control" id="datenaissence" name="datenaissence" value="{{ $condida->datenaissence }}" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="{{ $condida->email }}" required>
                    </div>
                    <div class="form-group">
                        <label for="adresse">Adresse</label>
                        <input type="text" class="form-control" id="adresse" name="adresse" value="{{ $condida->adresse }}" required>
                    </div>
                    <div class="form-group">
                        <label for="tel">Téléphone</label>
                        <input type="text" class="form-control" id="tel" name="tel" value="{{ $condida->tel }}" required>
                    </div>
                   
                    <br>
                    <button type="submit" class="btn btn-primary">Modifier</button>
                </form>
            </div>
        @else
            <script>window.location = "/";</script>
        @endif
    </div>
</body>
</html>
