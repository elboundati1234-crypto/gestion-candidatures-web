<!DOCTYPE html>
<html>
<head>
    <title>Ajouter Expérience Professionnelle</title>
    <link rel="stylesheet" href="{{ url('css/menu.css') }}">
    <link rel="icon" href="{{ url('css/image/logo1.png') }}">
</head>
<body>
    @include('partials.menu11')

    <div style="margin-left:25%;padding:1px 16px;height:1000px;">
        <div class="container mt-5">
            <h1>Ajouter Expérience Professionnelle</h1>
            @if (Auth::check() && Auth::user()->usertype)
            <form action="{{ route('professionnel.store') }}" method="POST" class="card">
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
                    <label for="poste">Poste</label>
                    <input type="text" class="form-control" id="poste" name="poste" required>
                </div>
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea class="form-control" id="description" name="description" required></textarea>
                </div>
                <div class="form-group">
                    <label for="entreprise">Entreprise</label>
                    <input type="text" class="form-control" id="entreprise" name="entreprise" required>
                </div>
                <div class="form-group">
                    <label for="ville">Ville</label>
                    <input type="text" class="form-control" id="ville" name="ville" required>
                </div>
                <div class="form-group">
                    <label for="date_debut">Date de Début</label>
                    <input type="date" class="form-control" id="date_debut" name="date_debut" required>
                </div>
                <div class="form-group">
                    <label for="date_fin">Date de Fin</label>
                    <input type="date" class="form-control" id="date_fin" name="date_fin">
                </div>
                <div class="form-group">
                    <label for="motif_sortie">Motif de Sortie</label>
                    <input type="text" class="form-control" id="motif_sortie" name="motif_sortie">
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
