<!DOCTYPE html>
<html>
<head>
    <title>Edit Skill</title>
    <link rel="stylesheet" href="{{ url('css/menu.css') }}">
    <link rel="icon" href="{{ url('css/image/logo1.png') }}">
</head>
<body>
    @include('partials.menu18')

    <div style="margin-left:25%;padding:1px 16px;height:1000px;">
    @if (Auth::check() && Auth::user()->usertype)
    <div class="container">
    <h1>Modifier le Test</h1>
    <form action="{{ route('test.update', $test->id) }}" method="POST" class="card">
        @csrf
        @method('PUT')
                @if (Auth::user()->usertype === 'admin')
                    <div class="form-group">
                        <label for="user_id">Utilisateur</label>
                        <select class="form-control" id="user_id" name="user_id" required>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ $user->id == $test->user_id ? 'selected' : '' }}>{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                @else
                    <input type="hidden" name="user_id" value="{{ $test->user_id }}">
                @endif
        <div class="form-group">
            <label for="test">Nom du Test</label>
            <input type="text" class="form-control" id="test" name="test" value="{{ $test->test }}" required>
        </div>
        <div class="form-group">
            <label for="type">Type</label>
            <input type="text" class="form-control" id="type" name="type" value="{{ $test->type }}" required>
        </div>
        <div class="form-group">
            <label for="moyen">Moyen</label>
            <input type="text" class="form-control" id="moyen" name="moyen" value="{{ $test->moyen }}">
        </div>
        <div class="form-group">
            <label for="note">Note</label>
            <input type="number" class="form-control" id="note" name="note" value="{{ $test->note }}">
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
