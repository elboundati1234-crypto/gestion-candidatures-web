<!DOCTYPE html>
<html>
<head>
    <title>Ajouter Langue</title>
    <link rel="stylesheet" href="{{ url('css/menu.css') }}">
    <link rel="icon" href="{{ url('css/image/logo1.png') }}">
</head>
<body>
    @include('partials.menu8')

    <div style="margin-left:25%;padding:1px 16px;height:1000px;">
        <div class="container mt-5">
            <h1>Ajouter une Langue</h1>
            @if (Auth::check() && Auth::user()->usertype)
            <form action="{{ route('langue.store') }}" method="POST" class="card">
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
                    <label for="nom">Langue</label>
                    <input type="text" class="form-control" id="nom" name="nom" required>
                </div>
                <div class="form-group">
                    <label for="lire">Lire</label>
                    <select class="form-control" id="lire" name="lire" required>
                        <option value="1">25%</option>
                        <option value="2">50%</option>
                        <option value="3">75%</option>
                        <option value="4">100%</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="ecrire">Écrire</label>
                    <select class="form-control" id="ecrire" name="ecrire" required>
                        <option value="1">25%</option>
                        <option value="2">50%</option>
                        <option value="3">75%</option>
                        <option value="4">100%</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="parlez">Parlez</label>
                    <select class="form-control" id="parlez" name="parlez" required>
                        <option value="1">25%</option>
                        <option value="2">50%</option>
                        <option value="3">75%</option>
                        <option value="4">100%</option>
                    </select>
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
