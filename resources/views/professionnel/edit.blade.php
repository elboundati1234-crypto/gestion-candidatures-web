<!DOCTYPE html>
<html>
<head>
    <title>Modifier Expérience Professionnelle</title>
    <link rel="stylesheet" href="{{ url('css/menu.css') }}">
    <link rel="icon" href="{{ url('css/image/logo1.png') }}">
</head>
<body>
    @include('partials.menu12')

    <div style="margin-left:25%;padding:1px 16px;height:1000px;">
    @if (Auth::check() && Auth::user()->usertype)
        <div class="container mt-5">
            <h1>Modifier Expérience Professionnelle</h1>
            <form action="{{ route('professionnel.update', $professionnel->id) }}" method="POST" class="card">
                @csrf
                @method('PUT')
                @if (Auth::user()->usertype === 'admin')
                    <div class="form-group">
                        <label for="user_id">Utilisateur</label>
                        <select class="form-control" id="user_id" name="user_id" required>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ $user->id == $professionnel->user_id ? 'selected' : '' }}>{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                @else
                    <input type="hidden" name="user_id" value="{{ $professionnel->user_id }}">
                @endif
                <div class="form-group">
                    <label for="poste">Poste</label>
                    <input type="text" class="form-control" id="poste" name="poste" value="{{ $professionnel->poste }}" required>
                </div>
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea class="form-control" id="description" name="description" required>{{ $professionnel->description }}</textarea>
                </div>
                <div class="form-group">
                    <label for="entreprise">Entreprise</label>
                    <input type="text" class="form-control" id="entreprise" name="entreprise" value="{{ $professionnel->entreprise }}" required>
                </div>
                <div class="form-group">
                    <label for="ville">Ville</label>
                    <input type="text" class="form-control" id="ville" name="ville" value="{{ $professionnel->ville }}" required>
                </div>
                <div class="form-group">
                    <label for="date_debut">Date de Début</label>
                    <input type="date" class="form-control" id="date_debut" name="date_debut" value="{{ $professionnel->date_debut }}" required>
                </div>
                <div class="form-group">
                    <label for="date_fin">Date de Fin</label>
                    <input type="date" class="form-control" id="date_fin" name="date_fin" value="{{ $professionnel->date_fin }}">
                </div>
                <div class="form-group">
                    <label for="motif_sortie">Motif de Sortie</label>
                    <input type="text" class="form-control" id="motif_sortie" name="motif_sortie" value="{{ $professionnel->motif_sortie }}">
                </div>
                <br>
                <button type="submit" class="btn btn-primary">Mettre à jour</button>
            </form>
        </div>
        @else
            <script>window.location = "/";</script>
        @endif
    </div>
</body>
</html>
