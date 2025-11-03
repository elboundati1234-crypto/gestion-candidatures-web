
<style type="text/css">
        #s1{
            min-height: 100vh;
    background: url('css/image/2004.jpg') no-repeat;
    background-size: cover;
    background-position: center;
        }
        </style>
         <link rel="icon" href="{{ url('css/image/logo1.png') }}">
<div class="container" id="s1">
        <div class="box form-box">
<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600">
        {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
    </div>
    <br>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div class="field input">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="field input">
            <x-primary-button class="btn">
                {{ __('Email Password Reset Link') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
</div> </div>
