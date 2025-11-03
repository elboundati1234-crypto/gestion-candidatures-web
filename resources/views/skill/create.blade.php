<!DOCTYPE html>
<html>
<head>
    <title>Add Skill</title>
    <link rel="stylesheet" href="{{ url('css/menu.css') }}">
    <link rel="icon" href="{{ url('css/image/logo1.png') }}">
</head>
<body>
    @include('partials.menu15')

    <div style="margin-left:25%;padding:1px 16px;height:1000px;">
        <div class="container mt-5">
            <h1>Add Skill</h1>
            @if (Auth::check() && Auth::user()->usertype)
            <form action="{{ route('skill.store') }}" method="POST" class="card">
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
                    <label for="skill">Skill</label>
                    <input type="text" class="form-control" id="skill" name="skill" required>
                </div>
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea class="form-control" id="description" name="description"></textarea>
                </div>
                <div class="form-group">
                    <label for="type">Type</label>
                    <input type="text" class="form-control" id="type" name="type" required>
                </div>
                <div class="form-group">
                    <label for="niveau">Niveau</label>
                    <input type="text" class="form-control" id="niveau" name="niveau" required>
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
