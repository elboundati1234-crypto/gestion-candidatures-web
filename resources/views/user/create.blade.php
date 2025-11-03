<!DOCTYPE html>
<html>
<head>
    <title>Ajouter Utilisateur</title>
    <link rel="stylesheet" href="{{ url('css/menu.css') }}">
    <link rel="icon" href="{{ url('css/image/logo1.png') }}">
 
</head>
<body>
    @include('partials.menu2')
    <div style="margin-left:25%;padding:1px 16px;height:1000px;">
    <h1>Ajouter Utilisateur</h1>
    <!-- Formulaire pour ajouter un utilisateur -->
   
    <div class="content">
       
    @if (Auth::check() && Auth::user()->usertype)
        <!-- Formulaire pour ajouter un utilisateur -->
        <form action="{{ route('user.store') }}" method="POST" class="card">
            @csrf

            <div class="form-group">
                <label for="name">Nom:</label>
                <input type="text" id="name" name="name" required>
            </div>

            <div class="form-group">
                <label for="usertype">Type d'utilisateur:</label>
                <select id="usertype" name="usertype" required>
                    <option value="admin">Admin</option>
                    <option value="user">user</option>
                </select>
            </div>

            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="form-group">
                <label for="password">Mot de passe:</label>
                <input type="password" id="password" name="password" required>
            </div>
            <br>
            <div>
                <button type="submit" class="btn btn-primary">Ajouter Utilisateur</button>
            </div>
        </form>
        @else
            <script>window.location = "/";</script>
        @endif
    </div>
</body>
</html>
