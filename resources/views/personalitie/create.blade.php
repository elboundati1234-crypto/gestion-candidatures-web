<!DOCTYPE html>
<html>
<head>
    <title>Add Personality</title>
    <link rel="stylesheet" href="{{ url('css/menu.css') }}">
    <link rel="icon" href="{{ url('css/image/logo1.png') }}">
</head>
<body>
    @include('partials.menu13')

    <div style="margin-left:25%;padding:1px 16px;height:1000px;">
        <div class="container mt-5">
            <h1>Add Personality</h1>
            @if (Auth::check() && Auth::user()->usertype)
            <form action="{{ route('personalitie.store') }}" method="POST" class="card">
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
                    <label for="MBTItype">MBTI Type</label>
                    <input type="text" class="form-control" id="MBTItype" name="MBTItype" required>
                </div>
                <div class="form-group">
                    <label for="note">Note</label>
                    <input type="number" class="form-control" id="note" name="note" required>
                </div>
                <br>
                <button type="submit" class="btn btn-primary">Add</button>
            </form>
            @else
            <script>window.location = "/";</script>
        @endif
        </div>
    </div>
</body>
</html>
