@extends('layouts.app')

@section('title', 'Contact | CyberLand')

@section('content')
<div class="contact-container">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="sidebar-logo">
            <img src="{{ asset('images/logo.png') }}" alt="Logo">
        </div>

        <nav class="sidebar-menu">
            <a href="{{ route('home') }}"><i class="fa-solid fa-house"></i> Home</a>
            <a href="{{ route('program.curriculum') }}"><i class="fa-solid fa-book"></i> Program Curriculum</a>
            <a href="{{ route('elective.course') }}"><i class="fa-solid fa-graduation-cap"></i> Elective Course</a>
            <a href="{{ route('contact') }}" class="active"><i class="fa-solid fa-envelope"></i> Contact</a>
        </nav>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="content-area">
        <header class="topbar">
            <h1>COLLEGE OF COMPUTER STUDIES</h1>
            <div class="profile-icon">
                <img src="{{ asset('images/profile.png') }}" alt="Profile">
            </div>
        </header>

        <!-- PAGE HEADER -->
        <section class="contact-header">
            <h2>Get in Touch</h2>
            <p>We’d love to hear from you. Visit or contact us at Camarines Sur Polytechnic Colleges, Nabua, Camarines Sur.</p>
        </section>

        <!-- HORIZONTAL INFO CARDS -->
        <section class="info-card-section">
            <div class="info-card">
                <i class="fa-solid fa-building-columns"></i>
                <div>
                    <h3>Address</h3>
                    <p>Camarines Sur Polytechnic Colleges<br>Nabua, Camarines Sur</p>
                </div>
            </div>

            <div class="info-card">
                <i class="fa-solid fa-envelope"></i>
                <div>
                    <h3>Email</h3>
                    <ul>
                        <li>johncaigas@my.cspc.edu.ph</li>
                        <li>ervalenzuela@my.cspc.edu.ph</li>
                        <li>krsalcedo@my.cspc.edu.ph</li>
                    </ul>
                </div>
            </div>

            <div class="info-card">
                <i class="fa-solid fa-phone"></i>
                <div>
                    <h3>Contact</h3>
                    <p>(+63) 917-000-0000<br>(+63) 905-123-4567</p>
                </div>
            </div>

            <div class="info-card">
                <i class="fa-solid fa-clock"></i>
                <div>
                    <h3>Office Hours</h3>
                    <p>Monday – Friday<br>8:00 AM – 5:00 PM</p>
                </div>
            </div>
        </section>

        <!-- MAP BELOW -->
        <section class="map-section">
            <iframe
                src="https://www.google.com/maps?q=Camarines+Sur+Polytechnic+Colleges,+Nabua,+Camarines+Sur,+Philippines&output=embed"
                width="100%" height="450" style="border:0; border-radius:15px;" allowfullscreen="" loading="lazy">
            </iframe>
        </section>
    </main>

    <!-- BACKGROUND -->
    <div class="background-overlay"></div>
</div>
@endsection

@push('styles')
<style>
body, html {
    margin: 0;
    padding: 0;
    width: 100%;
    height: 100%;
    font-family: 'Poppins', sans-serif;
    background: #001a1a;
    color: #fff;
    overflow: hidden;
}

/* === MAIN CONTAINER === */
.contact-container {
    display: flex;
    height: 100vh;
    width: 100%;
    position: relative;
    z-index: 1;
}

/* === BACKGROUND === */
.background-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: url("{{ asset('images/background.jpg') }}") no-repeat center center/cover;
    filter: brightness(0.4) blur(2px);
    z-index: -1;
}

/* === SIDEBAR === */
.sidebar {
    width: 230px;
    background-color: rgba(8, 59, 58, 0.95);
    display: flex;
    flex-direction: column;
    align-items: center;
    padding-top: 30px;
    backdrop-filter: blur(3px);
}

.sidebar-logo img {
    width: 150px;
    margin-bottom: 30px;
}

.sidebar-menu {
    display: flex;
    flex-direction: column;
    gap: 15px;
    width: 100%;
    padding-left: 30px;
}

.sidebar-menu a {
    color: white;
    text-decoration: none;
    font-size: 15px;
    display: flex;
    align-items: center;
    gap: 10px;
    transition: 0.3s;
}

.sidebar-menu a:hover,
.sidebar-menu a.active {
    color: cyan;
    font-weight: bold;
}

/* === MAIN CONTENT === */
.content-area {
    flex: 1;
    display: flex;
    flex-direction: column;
    padding: 25px 60px;
    overflow-y: auto;
    backdrop-filter: blur(4px);
}

/* === TOPBAR === */
.topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 2px solid cyan;
    padding-bottom: 15px;
    margin-bottom: 25px;
}

.topbar h1 {
    color: cyan;
    font-size: 1.8rem;
}

.profile-icon img {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    border: 2px solid cyan;
    cursor: pointer;
    transition: 0.3s;
}
.profile-icon img:hover {
    transform: scale(1.1);
    box-shadow: 0 0 10px cyan;
}

/* === CONTACT HEADER === */
.contact-header {
    margin-bottom: 20px;
}
.contact-header h2 {
    color: cyan;
    font-size: 1.6rem;
}
.contact-header p {
    color: #ccc;
}

/* === INFO CARDS (HORIZONTAL) === */
.info-card-section {
    display: flex;
    justify-content: space-between;
    align-items: stretch;
    flex-wrap: wrap;
    gap: 20px;
    margin-top: 15px;
    margin-bottom: 25px;
    width: 100%;
}

.info-card {
    flex: 1;
    min-width: 410px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 12px;
    padding: 20px;
    display: flex;
    align-items: flex-start;
    gap: 15px;
    text-align: left;
    backdrop-filter: blur(3px);
    transition: 0.3s ease;
}

.info-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 0 15px cyan;
}

.info-card i {
    font-size: 45px;
    color: cyan;
    flex-shrink: 0;
    margin-top: 5px;
}

.info-card h3 {
    color: cyan;
    font-size: 1.1rem;
    margin-bottom: 5px;
}

.info-card p, .info-card li {
    color: #ddd;
    font-size: 14px;
    line-height: 1.5;
}

.info-card ul {
    list-style: none;
    padding-left: 0;
    margin: 0;
}

/* === MAP SECTION === */
.map-section {
    width: 100%;
    margin-top: 15px;
}
</style>
@endpush
