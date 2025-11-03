<!DOCTYPE html>
<html>
<head>
    
    @if (Auth::user()->usertype === 'admin')
    <title>Édition d'utilisateur</title>
    @else
    <title>Édition de Compte</title>
    
    @endif
    <link rel="stylesheet" href="{{ asset('css/menu.css') }}">
    <link rel="icon" href="{{ url('css/image/logo1.png') }}">
</head>
<body>
    @include('partials.menu3')
    <div style="margin-left:25%;padding:1px 16px;height:1000px;">
    @if (Auth::check() && Auth::user()->usertype)
        <div class="content">
            <h1>Édition d'utilisateur</h1>

            <form action="{{ route('user.update', $user->id) }}" method="POST" class="card">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="name">Nom:</label>
                    <input type="text" id="name" name="name" value="{{ $user->name }}" required>
                </div>

                @if (Auth::user()->usertype === 'admin')
                <div class="form-group">
                    <label for="usertype">Type d'utilisateur:</label>
                    <select id="usertype" name="usertype" required>
                        <option value="admin" {{ $user->usertype == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="user" {{ $user->usertype == 'user' ? 'selected' : '' }}>User</option>
                    </select>
                </div>
                @else
                <input type="hidden" name="user_id" value="{{ $user->usertype }}">
                @endif

                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" value="{{ $user->email }}" required>
                </div>

                <div class="form-group">
                    <label for="password">Nouveau mot de passe:</label>
                    <input type="password" id="password" name="password">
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
