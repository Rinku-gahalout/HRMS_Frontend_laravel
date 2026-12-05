@extends('frontend.layouts.app')

@section('content')

<style>
body {
    background: #0f172a;
    font-family: 'Inter', sans-serif;
}

/* Container */
.team-container {
    max-width: 1200px;
    margin: 40px auto;
    padding: 0 20px;
}

/* Page Header */
.team-header {
    color: #fff;
    text-align: center;
    margin-bottom: 30px;
}

.team-header h1 {
    font-size: 28px;
    color: #6366f1; /* accent color */
    margin-bottom: 5px;
}

.team-header p {
    color: #cbd5e1;
    font-size: 14px;
}

/* Team Grid */
.team-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
}

/* Team Card */
.team-card {
    background: rgba(255,255,255,0.05);
    backdrop-filter: blur(15px);
    padding: 20px;
    border-radius: 12px;
    text-align: center;
    border-left: 4px solid #6366f1;
    transition: 0.3s;
}

.team-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(99,102,241,0.3);
}

/* Profile Image */
.team-card img {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    border: 2px solid #fff;
    object-fit: cover;
    margin-bottom: 10px;
}

/* Name and Details */
.team-card h4 {
    color: #fff;
    margin: 5px 0;
}

.team-card p {
    color: #cbd5e1;
    font-size: 13px;
    margin: 2px 0;
}
  /* Team Grid */
.team-grid{
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
    overflow: visible !important;
}

/* Team Card */
.team-card{
    position: relative;
    overflow: visible !important;
    background: rgba(255,255,255,0.05);
    backdrop-filter: blur(15px);
    padding: 20px;
    border-radius: 12px;
    text-align: center;
    border-left: 4px solid #6366f1;
    transition: all .3s ease;
    z-index: 1;
}

.team-card:hover{
    z-index: 9999;
}

/* Profile wrapper */
.profile-wrapper{
    position: relative;
    display: inline-block;
}

/* Small image */
.profile-thumb{
    width: 80px;
    height: 80px;
    border-radius: 50%;
    border: 2px solid #fff;
    object-fit: cover;
    cursor: pointer;
}

/* Large popup image */
.profile-preview{
    position: absolute;
    top: 50%;
    left: 100px;
    transform: translateY(-50%);
    width: 280px;
    height: 280px;

    background: #fff;
    padding: 5px;
    border-radius: 15px;

    box-shadow: 0 15px 40px rgba(0,0,0,.5);

    opacity: 0;
    visibility: hidden;

    transition: all .3s ease;
    z-index: 10000;
}

.profile-preview img{
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 12px;
}

/* Show on hover */
.profile-wrapper:hover .profile-preview{
    opacity: 1;
    visibility: visible;
}

/* Mobile */
@media(max-width:768px){
    .profile-preview{
        width: 200px;
        height: 200px;
        left: 50%;
        top: -220px;
        transform: translateX(-50%);
    }
}
</style>

<div class="team-container">

    <div class="team-header">
        <h1>Our Team</h1>
        <p>Meet the talented people behind our success.</p>
    </div>

    <div class="team-grid">

    @if(!empty($employees))
        @foreach($employees as $emp)
            <div class="team-card">
                @php
    $profileImage = file_exists(public_path('uploads/profile/'.$emp['employee_code'].'.png'))
        ? asset('uploads/profile/'.$emp['employee_code'].'.png')
        : asset('img/avatar5.png');
@endphp

<div class="profile-wrapper">
    <img class="profile-thumb" src="{{ $profileImage }}" alt="{{ $emp['first_name'] }}">

    <div class="profile-preview">
        <img src="{{ $profileImage }}" alt="{{ $emp['first_name'] }}">
    </div>
</div>
                <h4>
                    {{ $emp['first_name'] }} {{ $emp['last_name'] }}
                </h4>

                <p><strong>ID:</strong> {{ $emp['employee_code'] }}</p>

                <p>{{ $emp['designation'] }}</p>

                <p>{{ $emp['email'] }}</p>
            </div>
        @endforeach
    @else
        <p>No employees found</p>
    @endif

</div>

</div>

@endsection