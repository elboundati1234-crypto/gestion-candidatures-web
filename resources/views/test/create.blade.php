<!DOCTYPE html>
<html>
<head>
    <title>Add Skill</title>
    <link rel="stylesheet" href="{{ url('css/menu.css') }}">
    <link rel="icon" href="{{ url('css/image/logo1.png') }}">
</head>
<body>
    @include('partials.menu17')

    <div style="margin-left:25%;padding:1px 16px;height:1000px;">
    <div class="container">
    <h1>Ajouter un Test</h1>
    @if (Auth::check() && Auth::user()->usertype)
    <form action="{{ route('test.store') }}" method="POST" class="card">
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
            <label for="test">Nom du Test</label>
            <input type="text" class="form-control" id="test" name="test" required>
        </div>
        <div class="form-group">
            <label for="type">Type</label>
            <input type="text" class="form-control" id="type" name="type" required>
        </div>
        <div class="form-group">
            <label for="moyen">Moyen</label>
            <input type="text" class="form-control" id="moyen" name="moyen">
        </div>
        <div class="form-group">
            <label for="note">Note</label>
            <input type="number" class="form-control" id="note" name="note">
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
