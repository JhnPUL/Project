@extends('layouts.app')

@section('title', 'Elective Course | CCS')

@section('content')
<div class="curriculum-container">

    
    <aside class="sidebar">
        <div class="sidebar-logo">
            <img src="{{ asset('images/logo.png') }}" alt="Logo">
        </div>

        <nav class="sidebar-menu">
            <a href="{{ route('home') }}"><i class="fa-solid fa-house"></i> Home</a>
            <a href="{{ route('program.curriculum') }}"><i class="fa-solid fa-book"></i> Program Curriculum</a>
            <a href="{{ route('elective.course') }}" class="active"><i class="fa-solid fa-graduation-cap"></i> Elective Course</a>
            <a href="{{ route('contact') }}"><i class="fa-solid fa-envelope"></i> Contact</a>
        </nav>
    </aside>

   
    <main class="content-area">
        <header class="topbar">
            <h1>INFORMATION TECHNOLOGY</h1>
            <div class="profile-icon">
                <img src="{{ asset('images/profile.png') }}" alt="Profile">
            </div>
        </header>

        <section class="program-details">
            <h2>Recommended Elective Courses</h2>
            <p>
                Explore electives aligned with your interests to enhance your technical and professional growth.
            </p>

            <h3>3rd Year - 1st Semester</h3>
            <div class="elective-row">
                <div class="elective-card">
                    <img src="{{ asset('images/websystems.jpg') }}" alt="Web Systems">
                    <h4>ITEC 311 - Web Systems & Technologies 2</h4>
                    <p>Develop interactive and data-driven web applications.</p>
                </div>

                <div class="elective-card">
                    <img src="{{ asset('images/mobile.jpg') }}" alt="Mobile Tech">
                    <h4>ITEC 314 - Mobile Technology 2</h4>
                    <p>Advance your skills in mobile application development.</p>
                </div>

                <div class="elective-card">
                    <img src="{{ asset('images/securitym.jpg') }}" alt="Security">
                    <h4>ITEC 315 - IT Security & Management</h4>
                    <p>Understand risk management and cyber protection systems.</p>
                </div>

                <div class="elective-card">
                    <img src="{{ asset('images/embedded.jpg') }}" alt="Embedded Systems">
                    <h4>ITEC 316 - Embedded Systems</h4>
                    <p>Design smart systems and IoT-enabled devices.</p>
                </div>

                <div class="elective-card">
                    <img src="{{ asset('images/digitalforensics.jpg') }}" alt="Digital Forensics">
                    <h4>ITEC 317 - Digital Forensics</h4>
                    <p>Cybercrime investigation, data recovery, and legal compliance.</p>
                </div>

            </div>

            <h3>3rd Year - 2nd Semester</h3>
            <div class="elective-row">
                <div class="elective-card">
                    <img src="{{ asset('images/ecommerce.jpg') }}" alt="E-Commerce">
                    <h4>ITEC 320 - E-Commerce Technology</h4>
                    <p>Build secure online stores and payment systems.</p>
                </div>

                <div class="elective-card">
                    <img src="{{ asset('images/websystems.jpg') }}" alt="Web Systems and Technologies 3">
                    <h4>ITEC 321 - Web Systems and Technologies 3</h4>
                    <p>Develop interactive and data-driven web applications.</p>
                </div>

                <div class="elective-card">
                    <img src="{{ asset('images/defensive.jpg') }}" alt="Defensive Programming">
                    <h4>ITEC 322 - Defensive Programming</h4>
                    <p>Code robust systems that prevent common software errors.</p>
                </div>

                <div class="elective-card">
                    <img src="{{ asset('images/iot.jpg') }}" alt="Internet of Things">
                    <h4>ITEC 323 - Internet of Things</h4>
                    <p>Connect physical devices through the power of networks.</p>
                </div>

                <div class="elective-card">
                    <img src="{{ asset('images/sia.jpg') }}" alt="Systems Integration and Architecture 2">
                    <h4>ITEC 324 - Systems Integration and Architecture 2</h4>
                    <p>It focuses on the integration of information systems in organizations.</p>
                </div>

                <div class="elective-card">
                    <img src="{{ asset('images/platformt.jpg') }}" alt="Platform Technology">
                    <h4>ITEC 3121 - Platform Technology</h4>
                    <p>It covers recommending appropriate operating systems.</p>
                </div>

                <div class="elective-card">
                    <img src="{{ asset('images/systemqa.jpg') }}" alt="System Quality Assurance">
                    <h4>ITEC 3122 - System Quality Assurance</h4>
                    <p>It refers to the practice of continually testing the software.</p>
                </div>

            </div>
        </section>
    </main>

    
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
}

.curriculum-container {
    display: flex;
    width: 100%;
    height: 100vh;
    position: relative;
    z-index: 1;
}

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

.content-area {
    flex: 1;
    display: flex;
    flex-direction: column;
    padding: 20px 40px;
    overflow-y: auto;
    backdrop-filter: blur(4px);
}

.topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-bottom: 15px;
    border-bottom: 2px solid cyan;
}

.topbar h1 {
    font-size: 1.8rem;
    color: cyan;
    font-weight: 700;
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

.program-details {
    width: 100%;
}

.program-details h2 {
    color: cyan;
    margin-top: 20px;
}

.program-details p {
    color: #ccc;
    margin-bottom: 20px;
}

.program-details h3 {
    margin-top: 30px;
    color: cyan;
    font-size: 1.2rem;
    border-bottom: 1px solid cyan;
    padding-bottom: 5px;
}

.elective-row {
    display: flex;
    justify-content: flex-start;
    align-items: stretch;
    flex-wrap: wrap; 
    gap: 20px;
    margin-top: 15px;
    width: 100%;
}

.elective-card {
    flex: 1 1 calc(20% - 20px); 
    background: rgba(255, 255, 255, 0.1);
    border-radius: 10px;
    padding: 15px;
    text-align: center;
    backdrop-filter: blur(2px);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    min-width: 220px;
    box-sizing: border-box;
}

.elective-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 0 15px cyan;
}

.elective-card img {
    width: 100px;
    height: 100px;
    margin-bottom: 10px;
    border-radius: 8px;
}

.elective-card h4 {
    color: cyan;
    font-size: 15px;
    margin-bottom: 5px;
}

.elective-card p {
    color: #ddd;
    font-size: 14px;
}
</style>
@endpush
