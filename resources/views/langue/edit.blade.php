<!DOCTYPE html>
<html>
<head>
    <title>Modifier Langue</title>
    <link rel="stylesheet" href="{{ url('css/menu.css') }}">
    <link rel="icon" href="{{ url('css/image/logo1.png') }}">
</head>
<body>
    @include('partials.menu9')

    <div style="margin-left:25%;padding:1px 16px;height:1000px;">
    @if (Auth::check() && Auth::user()->usertype)
        <div class="container mt-5">
            <h1>Modifier Langue</h1>
            <form action="{{ route('langue.update', $langue->id) }}" method="POST" class="card"> 
                @csrf
                @method('PUT')
                @if (Auth::user()->usertype === 'admin')
                    <div class="form-group">
                        <label for="user_id">Utilisateur</label>
                        <select class="form-control" id="user_id" name="user_id" required>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ $user->id == $langue->user_id ? 'selected' : '' }}>{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                @else
                    <input type="hidden" name="user_id" value="{{ $langue->user_id }}">
                @endif
                <div class="form-group">
                    <label for="nom">Langue</label>
                    <input type="text" class="form-control" id="nom" name="nom" value="{{ $langue->nom }}" required>
                </div>
                <div class="form-group">
                    <label for="lire">Lire</label>
                    <select class="form-control" id="lire" name="lire" required>
                        <option value="1" {{ $langue->lire == 1 ? 'selected' : '' }}>25%</option>
                        <option value="2" {{ $langue->lire == 2 ? 'selected' : '' }}>50%</option>
                        <option value="3" {{ $langue->lire == 3 ? 'selected' : '' }}>75%</option>
                        <option value="4" {{ $langue->lire == 4 ? 'selected' : '' }}>100%</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="ecrire">Écrire</label>
                    <select class="form-control" id="ecrire" name="ecrire" required>
                        <option value="1" {{ $langue->ecrire == 1 ? 'selected' : '' }}>25%</option>
                        <option value="2" {{ $langue->ecrire == 2 ? 'selected' : '' }}>50%</option>
                        <option value="3" {{ $langue->ecrire == 3 ? 'selected' : '' }}>75%</option>
                        <option value="4" {{ $langue->ecrire == 4 ? 'selected' : '' }}>100%</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="parlez">Parlez</label>
                    <select class="form-control" id="parlez" name="parlez" required>
                        <option value="1" {{ $langue->parlez == 1 ? 'selected' : '' }}>25%</option>
                        <option value="2" {{ $langue->parlez == 2 ? 'selected' : '' }}>50%</option>
                        <option value="3" {{ $langue->parlez == 3 ? 'selected' : '' }}>75%</option>
                        <option value="4" {{ $langue->parlez == 4 ? 'selected' : '' }}>100%</option>
                    </select>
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
