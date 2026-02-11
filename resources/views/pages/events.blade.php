@extends('layouts.app')

@section('content')
<!-- Header -->
<section class="py-5" style="background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1511795409834-ef04bbd61622?w=1600'); background-size: cover; background-position: center; color: white;">
    <div class="container text-center py-5">
        <h1 class="display-3 fw-bold mb-3" style="font-family: 'Playfair Display', serif;">Premium <span class="text-gold">Events</span></h1>
        <p class="lead mx-auto" style="max-width: 700px;">Juddelicious will bring your perfect event to life with expert planning and irresistible food.</p>
    </div>
</section>

<!-- Event Categories -->
<section class="container py-5 my-5">
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card-premium h-100 p-4 border-gold border-2 text-center" >
                <div class="mb-4">
                    <i class="fas fa-building text-gold display-4"></i>
                </div>
                <h4 class="fw-bold mb-3">Corporate Events</h4>
                <p class="text-secondary mb-4">Impress your clients and team with our professional yet luxurious setting for meetings and gala dinners.</p>
              <button
    style="
        width: 100%;
        padding: 14px 20px;
        background: #1a1a1a;
        color: #FFFFFF;
        font-size: 16px;
        font-weight: 600;
        border: 2px solid #FFFFFF;
        border-radius: 10px;
        cursor: pointer;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
    "
    onmouseover="
        this.style.background='#FFFFFF';
        this.style.color='#1a1a1a';
        this.style.transform='translateY(-2px)';
        this.style.boxShadow='0 8px 20px rgba(0,0,0,0.2)';
    "
    onmouseout="
        this.style.background='#1a1a1a';
        this.style.color='#FFFFFF';
        this.style.transform='translateY(0)';
        this.style.boxShadow='0 4px 15px rgba(0,0,0,0.1)';
    "
    onmousedown="this.style.transform='scale(0.97)'"
    onmouseup="this.style.transform='translateY(-2px)'"
>
    Book Now
</button>

            </div>
        </div>

        <div class="col-md-4">
            <div class="card-premium h-100 p-4 border-gold border-2 text-center" style="border:2px;  box-shadow: 0 4px 15px rgba(0,0,0,0.1); ">
                <div class="mb-4">
                    <i class="fas fa-heart text-gold display-4"></i>
                </div>
                <h4 class="fw-bold mb-3">Weddings</h4>
                <p class="text-secondary mb-4">Create timeless memories with our exquisite wedding packages tailored to your specific dream celebration.</p>
              <button
    style="
        width: 100%;
        padding: 14px 20px;
        background: #1a1a1a;
        color: #FFFFFF;
        font-size: 16px;
        font-weight: 600;
        border: 2px solid #FFFFFF;
        border-radius: 10px;
        cursor: pointer;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
    "
    onmouseover="
        this.style.background='#FFFFFF';
        this.style.color='#1a1a1a';
        this.style.transform='translateY(-2px)';
        this.style.boxShadow='0 8px 20px rgba(0,0,0,0.2)';
    "
    onmouseout="
        this.style.background='#1a1a1a';
        this.style.color='#FFFFFF';
        this.style.transform='translateY(0)';
        this.style.boxShadow='0 4px 15px rgba(0,0,0,0.1)';
    "
    onmousedown="this.style.transform='scale(0.97)'"
    onmouseup="this.style.transform='translateY(-2px)'"
> Book Now
</button>

            </div>
        </div>
        <div class="col-md-4">
            <div class="card-premium h-100 p-4 border-gold border-2 text-center">
                <div class="mb-4">
                    <i class="fas fa-birthday-cake text-gold display-4"></i>
                </div>
                <h4 class="fw-bold mb-3">Private Parties</h4>
                <p class="text-secondary mb-4">Celebrate birthdays, anniversaries, and milestones with premium catering and a vibrant atmosphere.</p>

            <button
    style="
        width: 100%;
        padding: 14px 20px;
        background: #1a1a1a;
        color: #FFFFFF;
        font-size: 16px;
        font-weight: 600;
        border: 2px solid #FFFFFF;
        border-radius: 10px;
        cursor: pointer;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
    "
    onmouseover="
        this.style.background='#FFFFFF';
        this.style.color='#1a1a1a';
        this.style.transform='translateY(-2px)';
        this.style.boxShadow='0 8px 20px rgba(0,0,0,0.2)';
    "
    onmouseout="
        this.style.background='#1a1a1a';
        this.style.color='#FFFFFF';
        this.style.transform='translateY(0)';
        this.style.boxShadow='0 4px 15px rgba(0,0,0,0.1)';
    "
    onmousedown="this.style.transform='scale(0.97)'"
    onmouseup="this.style.transform='translateY(-2px)'"
>
    Book Now
</button>

            </div>
        </div>
    </div>
</section>

<!-- Upcoming Events Grid -->
<section class="bg-light py-5">
    <div class="container py-5">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold" style="font-family: 'Playfair Display', serif;">Our Works</h2>
            <p class="text-secondary" >See the amazing events we've created with our wonderful clients</p>
        </div>

    @php
$events = [
    [
        'video' => 'videos/vid 1.mp4',
        'title' => 'TechCorp Annual Gala',
        'type'  => 'Corporate Event',
        'desc'  => 'A sophisticated corporate event with innovative technology integrations.'
    ],
    [
        'video' => 'videos/vid 2.mp4',
        'title' => 'Garden Themed Wedding',
        'type'  => 'Wedding Event',
        'desc'  => 'A romantic garden wedding with personalized touches and flawless execution.'
    ],
    [
        'video' => 'videos/vid 3.mp4',
        'title' => 'Birthday Bash Extravaganza',
        'type'  => 'Entertainment Event',
        'desc'  => 'An elegant garden party with custom decorations and gourmet catering.'
    ],
];
@endphp

<div class="row g-4 justify-content-center">

@foreach($events as $index => $event)
<div class="col-md-4">

    <div
        style="
            background:#ffffff;
            border-radius:15px;
            overflow:hidden;
            height:100%;
            transition:0.4s ease;
            transform:
                {{ $index === 1 ? 'scale(1.12) translateY(-25px)' : 'scale(1)' }};
            box-shadow:
                {{ $index === 1
                    ? '0 30px 70px rgba(0,0,0,0.3)'
                    : '0 4px 15px rgba(0,0,0,0.1)' }};
            z-index: {{ $index === 1 ? '10' : '1' }};
        "
        onmouseover="this.style.transform='scale(1.08)'"
        onmouseout="this.style.transform='{{ $index === 1 ? 'scale(1.12) translateY(-25px)' : 'scale(1)' }}'"
    >

        <!-- VIDEO -->
        <video
            autoplay
            muted
            loop
            playsinline
            width="100%"
            height="350"
            style="object-fit:cover;"
        >
            <source src="{{ asset($event['video']) }}" type="video/mp4">
        </video>

        <!-- CONTENT -->
        <div style="padding:24px; text-align:center;">
            <h5 style="font-weight:700; margin-bottom:8px;">
                {{ $event['title'] }}
            </h5>

            <p style="color:#B0B0B0; margin-bottom:10px;">
                {{ $event['type'] }}
            </p>

            <p style="color:#777; margin-bottom:20px;">
                {{ $event['desc'] }}
            </p>

            <!-- BUTTON -->
            <a href="https://www.instagram.com/juddelicious_events?igsh=MTNoY3Y4bnpiamRyYw==" target="_blank" style="text-decoration:none;">
            <button
                style="
                    width:100%;
                    padding:12px;
                    background:#1a1a1a;
                    color:#ffffff;
                    border:none;
                    border-radius:50px;
                    font-weight:600;
                    cursor:pointer;
                    transition:0.3s;
                "
                onmouseover="this.style.transform='scale(1.05)'"
                onmouseout="this.style.transform='scale(1)'"
            >
                View More
            </button>
            </a>
        </div>

    </div>

</div>
@endforeach

</div>

</section>
@endsection
