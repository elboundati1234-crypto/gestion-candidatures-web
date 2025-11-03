

@if(Auth::check() && Auth::user()->usertype == 'admin')
    <nav>
        <ul>
            <li><a href="{{ route('admin.dashboard') }}" class="active">Home</a></li>
            <li><a href="{{ route('user.create') }}">Ajouter Utilisateur</a></li>
            <li><a href="{{ route('user.index') }}">Liste Utilisateurs</a></li>
            <li><a href="{{ route('condida.create') }}">Ajouter Condida</a></li>
            <li><a href="{{ route('condida.index') }}">Liste Condidas</a></li>
            <li><a href="{{ route('diplome.create') }}">Ajouter diplome</a></li>
            <li><a href="{{ route('diplome.index') }}">Liste diplome</a></li>
            <li><a href="{{ route('langue.create') }}">Ajouter Langue</a></li>
            <li><a href="{{ route('langue.index') }}">Liste Langues</a></li>
            <li><a href="{{ route('professionnel.create') }}">Ajouter professionel</a></li>
            <li><a href="{{ route('professionnel.index') }}">Liste professionel</a></li>
            <li><a href="{{ route('personalitie.create') }}">Ajouter personalitie</a></li>
            <li><a href="{{ route('personalitie.index') }}">Liste personalitie</a></li>
            <li><a href="{{ route('skill.create') }}">Ajouter skill</a></li>
            <li><a href="{{ route('skill.index') }}">Liste skill</a></li>
            <li><a href="{{ route('test.create') }}">Ajouter test</a></li>
            <li><a href="{{ route('test.index') }}">Liste test</a></li>
            <li><a href="{{ route('extra.create') }}">Ajouter extra</a></li>
            <li><a href="{{ route('extra.index') }}">Liste extra</a></li>
            <li><a href="{{ route('logout.contact') }}">Envoyer des notifications</a></li>
            <li><a href='/logout/index'>Logout</a></li>
        </ul>
    </nav>
@else
    <nav>
        <ul>
            <li><a href="{{ route('dashboard') }}" class="active">Home</a></li>
          
            <li><a href="{{ route('user.index') }}"> votre compte</a></li>
            <li><a href="{{ route('condida.create') }}">Ajouter Condida</a></li>
            <li><a href="{{ route('condida.index') }}">Liste Condidas</a></li>
            <li><a href="{{ route('diplome.create') }}">Ajouter diplome</a></li>
            <li><a href="{{ route('diplome.index') }}">Liste diplome</a></li>
            <li><a href="{{ route('langue.create') }}">Ajouter Langue</a></li>
            <li><a href="{{ route('langue.index') }}">Liste Langues</a></li>
            <li><a href="{{ route('professionnel.create') }}">Ajouter professionel</a></li>
            <li><a href="{{ route('professionnel.index') }}">Liste professionel</a></li>
            <li><a href="{{ route('personalitie.create') }}">Ajouter personalitie</a></li>
            <li><a href="{{ route('personalitie.index') }}">Liste personalitie</a></li>
            <li><a href="{{ route('skill.create') }}">Ajouter skill</a></li>
            <li><a href="{{ route('skill.index') }}">Liste skill</a></li>
            <li><a href="{{ route('test.create') }}">Ajouter test</a></li>
            <li><a href="{{ route('test.index') }}">Liste test</a></li>
            <li><a href="{{ route('extra.create') }}">Ajouter extra</a></li>
            <li><a href="{{ route('extra.index') }}">Liste extra</a></li>
            <li><a href="{{ route('logout.contact') }}">Contact</a></li>
            <li><a href='/logout/index'>Logout</a></li>
        </ul>
    </nav>
@endif