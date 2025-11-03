<!DOCTYPE html>
<html>
<head>
    <title>Ajouter diplome</title>
      
    <link rel="stylesheet" href="{{ url('css/menu.css') }}">
    <link rel="icon" href="{{ url('css/image/logo1.png') }}">
</head>
<body>
    @include('partials.menu19')
    <div style="margin-left:25%;padding:1px 16px;height:1000px;">
    
   
    <div class="container">
        <h1>Ajouter des Informations Supplémentaires</h1>
        @if (Auth::check() && Auth::user()->usertype)
        <form action="{{ route('extra.store') }}" method="POST" class="card">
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
                <label for="notes">Notes</label>
                <textarea class="form-control" id="notes" name="notes" rows="4"></textarea>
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
