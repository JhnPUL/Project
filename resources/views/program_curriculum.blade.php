@extends('layouts.app')

@section('title', 'Program Curriculum | CCS')

@section('content')
<div class="curriculum-container">

 
    <aside class="sidebar">
        <div class="sidebar-logo">
            <img src="{{ asset('images/logo.png') }}" alt="Logo">
        </div>

        <nav class="sidebar-menu">
            <a href="{{ route('home') }}"><i class="fa-solid fa-house"></i> Home</a>
            <a href="{{ route('program.curriculum') }}" class="active"><i class="fa-solid fa-book"></i> Program Curriculum</a>
            <a href="{{ route('elective.course') }}"><i class="fa-solid fa-graduation-cap"></i> Elective Course</a>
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
            <p><strong>The BS Information Technology program</strong></p>
            <p>
                Includes the study of the utilization of both hardware and software technologies involving planning, installing, customizing, operating, managing, and administering information technology infrastructure that provides computing solutions to address the needs of an organization.
            </p>

            <h3>Curriculum</h3>

           
            <div class="filter-container">
                <label for="year-select"></label>
                <select id="year-select" onchange="updateCurriculum()">
                    <option value="1st-year-1st-sem">1st Year - 1st Semester</option>
                    <option value="1st-year-2nd-sem">1st Year - 2nd Semester</option>
                    <option value="2nd-year-1st-sem">2nd Year - 1st Semester</option>
                    <option value="2nd-year-2nd-sem">2nd Year - 2nd Semester</option>
                    <option value="3rd-year-1st-sem">3rd Year - 1st Semester</option>
                    <option value="3rd-year-2nd-sem">3rd Year - 2nd Semester</option>
                    <option value="4th-year-1st-sem">4th Year - 1st Semester</option>
                    <option value="4th-year-2nd-sem">4th Year - 2nd Semester</option>
                </select>
            </div>

            
            <div id="curriculum-table-container"></div>
        </section>
    </main>

    <div class="background-overlay"></div>
</div>
@endsection

@push('styles')
<style>
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background: #001a1a;
    color: #fff;
    overflow: hidden;
}


.curriculum-container {
    display: flex;
    height: 100vh;
    width: 100%;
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
    color: white;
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
    color: white;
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


.filter-container {
    margin-top: 15px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.filter-container label {
    font-weight: bold;
    color: cyan;
}

.filter-container select {
    background-color: rgba(8, 59, 58, 0.9);
    border: 1px solid cyan;
    color: white;
    padding: 5px 10px;
    border-radius: 5px;
    font-size: 14px;
    cursor: pointer;
}

.filter-container select:focus {
    outline: none;
    box-shadow: 0 0 10px cyan;
}


.curriculum-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 8px;
    overflow: hidden;
}

.curriculum-table th {
    background-color: rgba(8, 59, 58, 0.9);
    color: white;
    text-align: left;
    padding: 10px;
}

.curriculum-table td {
    border: 1px solid rgba(255, 255, 255, 0.2);
    padding: 8px 10px;
    font-size: 14px;
}

.curriculum-table tr:nth-child(even) {
    background-color: rgba(255, 255, 255, 0.05);
}

.program-details {
    margin-top: 20px;
}

.program-details p{
    color: white;
}
</style>
@endpush

@push('scripts')
<script>
function updateCurriculum() {
    const year = document.getElementById('year-select').value;
    const container = document.getElementById('curriculum-table-container');
    let tableHTML = '';

    switch (year) {
        case '1st-year-1st-sem':
            tableHTML = `
            <table class="curriculum-table">
                <thead><tr><th colspan="4">First Year, First Semester</th></tr></thead>
                <tbody>
                    <tr><td>CCIT 101</td><td>INTRODUCTION TO COMPUTING</td><td>3</td><td>None</td></tr>
                    <tr><td>CCIT 102</td><td>COMPUTER PROGRAMMING 1</td><td>3</td><td>None</td></tr>
                    <tr><td>IT 115</td><td>NETWORKING 1</td><td>3</td><td>None</td></tr>
                    <tr><td>ITA 112</td><td>MULTIMEDIA SYSTEMS</td><td>3</td><td>None</td></tr>
                    <tr><td>GE 5</td><td>PURPOSIVE COMMUNICATION</td><td>3</td><td>None</td></tr>
                    <tr><td>GE 1</td><td>UNDERSTANDING THE SELF</td><td>3</td><td>None</td></tr>
                    <tr><td>GE 8</td><td>ETHICS</td><td>3</td><td>None</td></tr>
                    <tr><td>PE 1</td><td>PHYSICAL ACTIVITIES TOWARDS HEALTH AND FITNESS 1 (PATHFit 1)</td><td>2</td><td>None</td></tr>
                </tbody>
            </table>`;
            break;

        case '1st-year-2nd-sem':
            tableHTML = `
            <table class="curriculum-table">
                <thead><tr><th colspan="4">First Year, Second Semester</th></tr></thead>
                <tbody>
                    <tr><td>CCIT 103</td><td>COMPUTER PROGRAMMING 2</td><td>3</td><td>CCIT 102</td></tr>
                    <tr><td>IT 127</td><td>INTRODUCTION TO HUMAN COMPUTER INTERACTION </td><td>3</td><td>CCIT 101, CCIT 102/ITA 121</td></tr>
                    <tr><td>IT 1210</td><td>DISCRETE MATHEMATICS </td><td>3</td><td>None</td></tr>
                    <tr><td>IT 1211</td><td>NETWORKING 2</td><td>3</td><td>IT 115</td></tr><tr>
                    <tr><td>ITA 121</td><td>WEB SYSTEMS AND TECHNOLOGIES 1</td><td>3</td><td>CCIT 101/IT 127</td></tr>
                    <tr><td>GE 3</td><td>THE CONTEMPORARY WORLD</td><td>3</td><td>None</td></tr>
                    <tr><td>GE 4</td><td>MATHEMATICS IN THE MODERN WORLD</td><td>3</td><td>None</td></tr>
                    <tr><td>PE 2</td><td>PHYSICAL ACTIVITIES TOWARDS HEAELTH AND FITNESES 2 (PATHfit-2) EXERCISE-BASED FITNESS ACTIVITIES</td><td>2</td><td>PE 1</td></tr>
                    <tr><td>NSTP 2</td><td>NATIONAL SERVICE TRAINING PROGRAM 2</td><td>3</td><td>NSTP 1</td></tr>
                </tbody>
            </table>`;
            break;

        case '2nd-year-1st-sem':
            tableHTML = `
            <table class="curriculum-table">
                <thead><tr><th colspan="4">Second Year, First Semester</th></tr></thead>
                <tbody>
                    <tr><td>CCIT 104</td><td>DATA STRUCTURES AND ALGORITHMS</td><td>3</td><td>CCIT 103/IT 1210</td></tr>
                    <tr><td>CCIT 105</td><td>INFORMATION MANAGEMENT 1 </td><td>3</td><td>CCIT 103/CCIT 104</td></tr>
                    <tr><td>IT 213</td><td>OBJECT ORIENTED PROGRAMMING </td><td>3</td><td>CCIT 103/CCIT 105</td></tr>
                    <tr><td>ITA 215</td><td>IT INFRASTRUCTURE & NETWROK TECHNOLOGIES </td><td>3</td><td>IT 1211</td></tr>
                    <tr><td>ITA 216</td><td>PLATFORM SECURITY </td><td>3</td><td>ITA 1211/ITA 215</td></tr>
                    <tr><td>ITA 213</td><td>MOBILE TECHNOLOGY 1</td><td>3</td><td>ITA 121, IT 127/IT 213, CCIT 104</td></tr>
                    <tr><td>GE 7</td><td>SCIENCE, TECHNOLOGY AND SOCIERTY </td><td>3</td><td>None</td></tr>
                    <tr><td>GE ELECT 7 </td><td>INDIGENOUSE CREATIVE CRAFTS </td><td>3</td><td>None</td></tr>
                    <tr><td>PE 3</td><td>PHYSICAL ACTIVITIES TOWARDS HEAELTH AND FITNESES 3 (PATHfit-3) MENU OF DANCE, SPORTS, MARTIAL ARTS, GROUP EXERCISE, OUTDOOR AND ADVENTURE ACTIVITIES</td><td>2</td><td>PE 2</td></tr>
                </tbody>
            </table>`;
            break;

        case '2nd-year-2nd-sem':
            tableHTML = `
            <table class="curriculum-table">
                <thead><tr><th colspan="4">Second Year, Second Semester</th></tr></thead>
                <tbody>
                    <tr><td>IT 225</td><td>INFORMATION MANAGEMENT 2</td><td>3</td><td>CCIT 105</td></tr>
                    <tr><td>ITA 223</td><td>INTEGRATIVE PROGRAMMING AND TECHNOLOGIES 1 </td><td>3</td><td>IT 213</td></tr>
                    <tr><td>ITA 225</td><td>PROBABILITY AND STATISTICS IN INFORMATION TECHNOLOGY</td><td>3</td><td>IT 1210</td></tr>
                    <tr><td>ITA 226</td><td>CYBERSECURITY</td><td>3</td><td>IT 215</td></tr>
                    <tr><td>ITA 227</td><td>IT PROJECT MANAGEMENT</td><td>3</td><td>None</td></tr>
                    <tr><td>GE 2</td><td>READINGS IN PHILIPPINE HISTORY</td><td>3</td><td>None</td></tr>
                    <tr><td>GE 9</td><td>THE LIFE AND WORKS OF RIZAL</td><td>3</td><td>None</td></tr>
                    <tr><td>GE ELECT 4 </td><td>GENDER AND SOCIETY</td><td>3</td><td>None</td></tr>
                    <tr><td>PE 3</td><td>PHYSICAL ACTIVITIES TOWARDS HEAELTH AND FITNESES 4 (PATHfit-4) MENU OF DANCE, SPORTS, MARTIAL ARTS, GROUP EXERCISE, OUTDOOR AND ADVENTURE ACTIVITIES</td><td>2</td><td>PE 3</td></tr>
                </tbody>
            </table>`;
            break;

        case '3rd-year-1st-sem':
            tableHTML = `
            <table class="curriculum-table">
                <thead><tr><th colspan="4">Third Year, First Semester</th></tr></thead>
                <tbody>
                    <tr><td>CCIT 106</td><td>APPLICATION DEVELOPMENT AND EMERGING TECHNOLOGIES</td><td>3</td><td>CCIT 105</td></tr>
                    <tr><td>IT 317</td><td>SYSTEMS INTEGRATION AND ARCHITECTURE 1</td><td>3</td><td>ITA 227</td></tr>
                    <tr><td>IT 3110</td><td>QUANTITATIVE METHODS</td><td>3</td><td>ITA 225</td></tr>
                    <tr><td>IT 3111</td><td>INFORMATION ASSURANCE AND SECURITY 1</td><td>3</td><td> CCIT 105, ATA 226/IT 317</td></tr>
                    <tr><td>ITA 315</td><td>METHODS OF RESEARCH IN COMPUTING</td><td>3</td><td>None</td></tr>
                    <tr><td></td><td>PROFESSIONAL ELECTIVE 1</td><td>3</td><td></td></tr>
                    <tr><td></td><td>PROFESSIONAL ELECTIVE 2</td><td>3</td><td></td></tr>
                    <tr><td>ITA 3110 </td><td>ENGLISH PROFICIENCY PROGRAM</td><td>1</td><td>None</td></tr>
                    <tr><td>GE 6</td><td>ART APPRECIATION</td><td>3</td><td>None</td></tr>
                </tbody>
            </table>`;
            break;

        case '3rd-year-2nd-sem':
            tableHTML = `
            <table class="curriculum-table">
                <thead><tr><th colspan="4">Third Year, Second Semester</th></tr></thead>
                <tbody>
                    <tr><td>IT 329</td><td>SOCIAL AND PROFESSIONAL ISSUES</td><td>3</td><td>3rd Year Standing</td></tr>
                    <tr><td>IT 3210</td><td>INFORMATION ASSURANCE AND SECURITY 2</td><td>3</td><td>IT 3111</td></tr>
                    <tr><td>IT 3211</td><td>CAPSTONE PROJECT 1</td><td>3</td><td>3rd Year Standing</td></tr>
                    <tr><td></td><td>PROFESSIONAL ELECTIVE 3</td><td>3</td><td></td></tr>
                    <tr><td></td><td>PROFESSIONAL ELECTIVE 4</td><td>3</td><td></td></tr>
                    <tr><td>GE ELECT 8</td><td>READING VISUAL ART</td><td>3</td><td>None</td></tr>
                </tbody>
            </table>`;
            break;
        
        case '4th-year-1st-sem':
            tableHTML = `
            <table class="curriculum-table">
                <thead><tr><th colspan="4">Fourth Year, First Semester</th></tr></thead>
                <tbody>
                    <tr><td>IT 4112</td><td>SYSTEMS ADMINISTRATION AND MAINTENANCE</td><td>3</td><td>IT 3210</td></tr>
                    <tr><td>IT 4113</td><td>CAPSTONE PROJECT 2</td><td>3</td><td>IT 3211</td></tr>
                </tbody>
            </table>`;
            break;
        
        case '4th-year-2nd-sem':
            tableHTML = `
            <table class="curriculum-table">
                <thead><tr><th colspan="4">Fourth Year, Second Semester</th></tr></thead>
                <tbody>
                    <tr><td>IT 4214</td><td>OJT TRAINING/PRACTICUM (486 hrs)</td><td>9</td><td>4th Year Standing</td></tr>
                </tbody>
            </table>`;
            break;

        default:
            tableHTML = `<p style="margin-top:20px;">Please select a year and semester to view the curriculum.</p>`;
    }

    container.innerHTML = tableHTML;
}


window.onload = updateCurriculum;
</script>
@endpush
