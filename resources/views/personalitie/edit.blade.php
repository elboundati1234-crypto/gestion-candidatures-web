<!DOCTYPE html>
<html>
<head>
    <title>Edit Personality</title>
    <link rel="stylesheet" href="{{ url('css/menu.css') }}">
    <link rel="icon" href="{{ url('css/image/logo1.png') }}">
</head>
<body>
    @include('partials.menu14')

    <div style="margin-left:25%;padding:1px 16px;height:1000px;">
    @if (Auth::check() && Auth::user()->usertype)
        <div class="container mt-5">
            <h2>Edit Personality</h2>
            <form action="{{ route('personalitie.update', $personality->id) }}" method="POST" class="card">
                @csrf
                @method('PUT')
                @if (Auth::user()->usertype === 'admin')
                    <div class="form-group">
                        <label for="user_id">Utilisateur</label>
                        <select class="form-control" id="user_id" name="user_id" required>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ $user->id == $personality->user_id ? 'selected' : '' }}>{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                @else
                    <input type="hidden" name="user_id" value="{{ $personality->user_id }}">
                @endif
                <div class="form-group">
                    <label for="MBTItype">MBTI Type</label>
                    <input type="text" class="form-control" id="MBTItype" name="MBTItype" value="{{ $personality->MBTItype }}" required>
                </div>
                <div class="form-group">
                    <label for="note">Note</label>
                    <textarea class="form-control" id="note" name="note">{{ $personality->note }}</textarea>
                </div>
                <br>
                <button type="submit" class="btn btn-primary">Update</button>
            </form>
        </div>
        @else
            <script>window.location = "/";</script>
        @endif
    </div>
</body>
</html>
