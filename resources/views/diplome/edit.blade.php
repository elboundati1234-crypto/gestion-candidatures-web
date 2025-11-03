<!DOCTYPE html>
<html>
<head>
    <title>Modifier Diplome</title>
    <link rel="stylesheet" href="{{ url('css/menu.css') }}">
    <link rel="icon" href="{{ url('css/image/logo1.png') }}">
</head>
<body>
    @include('partials.menu7')

    <div style="margin-left:25%;padding:1px 16px;height:1000px;">
    @if (Auth::check() && Auth::user()->usertype)
        <div class="container mt-5">
            <h1>Modifier Diplome</h1>
            <form action="{{ route('diplome.update', $diplome->id) }}" method="POST" class="card">
                @csrf
                @method('PUT')
                @if(Auth::user()->usertype == 'admin')
                    <div class="form-group">
                        <label for="user_id">Utilisateur</label>
                        <select class="form-control" id="user_id" name="user_id" required>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ $user->id == $diplome->user_id ? 'selected' : '' }}>{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                @else
                    <input type="hidden" name="user_id" value="{{ $diplome->user_id }}">
                @endif
                <div class="form-group">
                    <label for="titre">Titre</label>
                    <input type="text" class="form-control" id="titre" name="titre" value="{{ $diplome->titre }}" required>
                </div>
                <div class="form-group">
                    <label for="etablissement">Établissement</label>
                    <input type="text" class="form-control" id="etablissement" name="etablissement" value="{{ $diplome->etablissement }}" required>
                </div>
                <div class="form-group">
                    <label for="ville">Ville</label>
                    <input type="text" class="form-control" id="ville" name="ville" value="{{ $diplome->ville }}" required>
                </div>
                <div class="form-group">
                    <label for="date_debut">Date de début</label>
                    <input type="date" class="form-control" id="date_debut" name="date_debut" value="{{ $diplome->date_debut }}" required>
                </div>
                <div class="form-group">
                    <label for="date_fin">Date de fin</label>
                    <input type="date" class="form-control" id="date_fin" name="date_fin" value="{{ $diplome->date_fin }}" required>
                </div>
                <div class="form-group">
                    <label for="mention">Mention</label>
                    <input type="text" class="form-control" id="mention" name="mention" value="{{ $diplome->mention }}" required>
                </div>
                <div class="form-group">
                    <label for="note">Note</label>
                    <input type="number" step="0.01" class="form-control" id="note" name="note" value="{{ $diplome->note }}" required>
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
