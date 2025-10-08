@extends('layouts.app')

@section('title', 'CCS | Home')

@section('content')
<div class="home-container">


    <div class="home-left">
        <div class="home-header">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="logo">
        </div>

        <div class="home-text">
            <h1>Welcome to Elective Course<br>Recommendation for IT</h1>
            <p>Don't waste credits on random courses. Stop guessing, start specializing, and register for the future.</p>
            <a href="{{ route('program.curriculum') }}" class="updates-btn">Latest Updates</a>
        </div>
    </div>

    
    <div class="home-right">
        <img src="{{ asset('images/background.jpg') }}" alt="Campus Image" class="background-img">

       
        <div class="profile-icon">
            <img src="{{ asset('images/profile.png') }}" alt="Profile" class="profile-pic">
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    body {
        margin: 0;
        padding: 0;
        font-family: 'Poppins', sans-serif;
        background: white;
        color: black;
        overflow: hidden;
    }

    .home-container {
        display: flex;
        height: 100vh;
        width: 100%;
    }

    
    .home-left {
        flex: 0.2;
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 60px 80px;
        background: linear-gradient(to bottom, rgba(0,255,255,0.2), white);
    }

    .home-header {
        position: absolute;
        top: 20px;
        left: 40px;
    }

    .logo {
        width: 180px;
        height: auto;
    }

    .home-text {
        max-width: 500px;
    }

    .home-text h1 {
        font-size: 2.2rem;
        font-weight: 700;
        color: black;
    }

    .home-text p {
        margin-top: 10px;
        color: #333;
        line-height: 1.6;
        font-size: 15px;
    }

    .updates-btn {
        margin-top: 25px;
        padding: 10px 25px;
        border: 2px solid black;
        border-radius: 20px;
        background: linear-gradient(to right, #2e8b57, #a8e063);
        color: black;
        font-weight: bold;
        cursor: pointer;
        transition: 0.3s;
    }

    .updates-btn:hover {
        transform: scale(1.05);
        background: linear-gradient(to right, #006400, #32cd32);
    }

   
    .home-right {
        flex: 0.8;
        position: relative;
        overflow: hidden;
    }

    .background-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    
    .profile-icon {
        position: absolute;
        top: 20px;
        right: 30px;
    }

    .profile-pic {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        border: 2px solid cyan;
        object-fit: cover;
        cursor: pointer;
        transition: 0.3s;
    }

    .profile-pic:hover {
        transform: scale(1.1);
        box-shadow: 0 0 10px cyan;
    }
</style>
@endpush
