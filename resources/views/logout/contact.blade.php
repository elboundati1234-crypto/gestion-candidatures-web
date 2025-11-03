<!DOCTYPE html>
<html>
<head>
  
    @if (Auth::user()->usertype === 'admin')
    <title>Envoyer des notifications</title>
    @else
    <title>Contact</title>
    
    @endif
    <link rel="stylesheet" href="{{ url('css/menu.css') }}">
    <link rel="icon" href="{{ url('css/image/logo1.png') }}">
</head>
<body>
    @include('partials.menu21')
    <div style="margin-left:25%;padding:1px 16px;height:1000px;">
    

    <div class="container">
       
        @if (Auth::check() && Auth::user()->usertype)
        @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
        <form action="{{ route('logout.store') }}" method="POST" class="card">
            @csrf
            @if (Auth::user()->usertype === 'admin')
            <h1>Envoyer des notifications</h1>
            <input type="hidden" name="user_id" value="{{ Auth::id() }}">
                @else
                <h1>Contact</h1>
                    <input type="hidden" name="user_id" value="{{ Auth::id() }}">
                @endif
            <div class="form-group">
                <label for="contact">messages</label>
                <textarea class="form-control" id="contact" name="contact" rows="4"></textarea>
            </div>
            <br>
            <button type="submit" class="btn btn-primary">envoyer</button>
        </form>
        @else
            <script>window.location = "/";</script>
        @endif
    </div>
    </div>
</body>
</html>
