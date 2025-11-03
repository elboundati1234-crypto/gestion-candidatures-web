<!DOCTYPE html>
<html>
<head>
    <title>Liste des Diplomes</title>
    <link rel="stylesheet" href="{{ url('css/menu.css') }}">
    <link rel="icon" href="{{ url('css/image/logo1.png') }}">
</head>
<body>
    @include('partials.menu20')

    <div style="margin-left:25%;padding:1px 16px;height:1000px;">
    @if (Auth::check() && Auth::user()->usertype)
    <div class="container">
        <h1>Modifier des Informations Supplémentaires</h1>
        <form action="{{ route('extra.update', $extra->id) }}" method="POST" class="card">
            @csrf
            @method('PUT')
                @if (Auth::user()->usertype === 'admin')
                    <div class="form-group">
                        <label for="user_id">Utilisateur</label>
                        <select class="form-control" id="user_id" name="user_id" required>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ $user->id == $extra->user_id ? 'selected' : '' }}>{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                @else
                    <input type="hidden" name="user_id" value="{{ $extra->user_id }}">
                @endif
            <div class="form-group">
                <label for="notes">Notes</label>
                <textarea class="form-control" id="notes" name="notes" rows="4">{{ $extra->notes }}</textarea>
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
