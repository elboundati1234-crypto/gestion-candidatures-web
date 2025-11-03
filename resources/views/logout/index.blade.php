<!DOCTYPE html>
<html>
<head>
    <title>LogOut</title>
    <link rel="stylesheet" href="{{ url('css/menu.css') }}">
    <link rel="icon" href="{{ url('css/image/logo1.png') }}">
</head>
<body>
    @include('partials.menu10')
    <div style="margin-left:25%;padding:1px 16px;height:1000px;">
        @if(Auth::check())
            <h1>LogOut</h1>
            <br>
            <div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-dropdown-link :href="route('logout')"
                                     onclick="event.preventDefault();
                                                 this.closest('form').submit();" class="btn btn-primary mb-3">
                        {{ __('Log Out') }}
                    </x-dropdown-link>
                </form>
            </div>
        @else
            <script>
                window.location.href = "{{ url('/') }}"; 
            </script>
        @endif
    </div>
</body>
</html>
