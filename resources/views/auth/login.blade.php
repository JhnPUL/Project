@extends('layouts.app')

@section('title', 'CCS | Login')

@section('content')

<div class="container" id="container">

    {{-- Flash success message --}}
    @if (session('success'))
        <div class="success-message">{{ session('success') }}</div>
    @endif

    {{-- Flash error messages --}}
    @if ($errors->any())
        <div class="error-messages">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Sign Up Form -->
    <div class="form-container sign-up-container">
        <form action="{{ route('signup') }}" method="POST">
            @csrf
            <h1>Create Account</h1>

            <div class="infield">
                <input type="text" placeholder="Name" name="name" required />
            </div>
            <div class="infield">
                <input type="email" placeholder="Email" name="email" required />
            </div>
            <div class="infield">
                <input type="password" placeholder="Password" name="password" required />
            </div>

            <button type="submit">Sign Up</button>
        </form>
    </div>

    <!-- Sign In Form -->
    <div class="form-container sign-in-container">
        <form action="{{ route('signin') }}" method="POST">
            @csrf
            <h1>Sign In</h1>

            <div class="infield">
                <input type="email" placeholder="Email" name="email" required />
            </div>
            <div class="infield">
                <input type="password" placeholder="Password" name="password" required />
            </div>

            <a href="#" class="forgot">Forgot your password?</a>
            <button type="submit">Sign In</button>
        </form>
    </div>

    <!-- Overlay -->
    <div class="overlay-container" id="overlayCon">
        <div class="overlay">
            <div class="overlay-panel overlay-left">
                <h1>Welcome Back!</h1>
                <p>To keep connected with us please login with your personal info</p>
                <button id="signInBtn">Sign In</button>
            </div>
            <div class="overlay-panel overlay-right">
                <h1>Welcome!!</h1>
                <p>Enter and Learn something new</p>
                <br />
                <button id="signUpBtn">Sign Up</button>
            </div>
        </div>
        <button id="overlayBtn"></button>
    </div>
</div>

@endsection

@push('scripts')
<script>
    const container = document.getElementById('container');
    const overlayBtn = document.getElementById('overlayBtn');
    const signInBtn = document.getElementById('signInBtn');
    const signUpBtn = document.getElementById('signUpBtn');

    function togglePanel() {
        container.classList.toggle('right-panel-active');
    }

    overlayBtn.addEventListener('click', togglePanel);
    signInBtn.addEventListener('click', () => {
        container.classList.remove('right-panel-active');
    });
    signUpBtn.addEventListener('click', () => {
        container.classList.add('right-panel-active');
    });
</script>
@endpush
        