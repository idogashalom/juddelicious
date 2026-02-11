@extends('layouts.app')

@section('content')
<!-- About Hero -->
<section class="py-5" style="background: #f8f9fa;">
    <div class="container py-5">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <h6 class="text-gold fw-bold text-uppercase mb-3">Our Story</h6>
                <h1 class="display-3 fw-bold mb-4" style="font-family: 'Playfair Display', serif;">A Legacy of <span class="text-gold">Golden</span> Flavors</h1>
                <p class="lead text-secondary mb-4">Juddelicious Limited (popularly known as Juddelicious Events & Catering) is a full-service catering and events management company based in Abuja, Nigeria, with extended coverage across Lagos, Jos, Ibadan, Makurdi, Kano, Kaduna, Lafia, Calabar, and Uyo. </p>
                <p class="text-secondary mb-5">We specialize in corporate catering, event planning, execution, and management, delivering exceptional culinary experiences tailored to diverse client needs. Over the years, we have consistently provided top-quality catering services for NGOs, INGOs, embassies, development partners, and private clients, ensuring that every event is seamless, memorable, and professionally handled. </p>
                <div class="row g-4 text-center">
                    <div class="col-4">
                        <h2 class="fw-bold text-gold mb-0">25+</h2>
                        <small class="text-secondary fw-bold">Years of Excellence</small>
                    </div>
                    <div class="col-4">
                        <h2 class="fw-bold text-gold mb-0">15</h2>
                        <small class="text-secondary fw-bold">Master Chefs</small>
                    </div>
                    <div class="col-4">
                        <h2 class="fw-bold text-gold mb-0">12k</h2>
                        <small class="text-secondary fw-bold">Happy Guests</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="position-relative">
                    <img src="https://i.pinimg.com/736x/b3/5c/88/b35c88e2144e0f3b0a3cb8922956baad.jpg" class="img-fluid rounded-4 shadow-lg">
                    {{-- <div class="position-absolute top-100 start-0 translate-middle-y bg-gold p-4 rounded-4 shadow-lg d-none d-md-block" style="width: 250px;">
                        <h5 class="fw-bold mb-0">Award Winning Restaurant 2023</h5>
                    </div> --}}
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Our Mission -->
<section class="container py-5 my-5">
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card-premium p-5 h-100 text-center bg-ash" style="background: #fcfcfc;">
                <i class="fas fa-gem text-gold display-4 mb-4"></i>
                <h4 class="fw-bold mb-3">Our Mission</h4>
                <p class="text-secondary">To consistently deliver wholesome, delicious, and beautifully presented meals while providing seamless event experiences that exceed client expectations.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-premium p-5 h-100 text-center border-gold border-2">
                <i class="fas fa-magic text-gold display-4 mb-4"></i>
                <h4 class="fw-bold mb-3">Our Vision</h4>
                <p class="text-secondary">To be the most trusted catering and event management company in Nigeria, known for creativity, reliability, and unmatched culinary excellence.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-premium p-5 h-100 text-center bg-ash" style="background: #fcfcfc;">
                <i class="fas fa-heart text-gold display-4 mb-4"></i>
                <h4 class="fw-bold mb-3">Service Excellence</h4>
                <p class="text-secondary">Our dedicated staff is committed to providing a seamless and personalized experience for every guest.</p>
            </div>
        </div>
    </div>
</section>

<!-- Team Section -->
<section class="bg-light py-5">
    <div class="container py-5">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold" style="font-family: 'Playfair Display', serif;">Meet Our <span class="text-gold">Master Chef</span></h2>
            <p class="text-secondary">The creative minds behind your favorite delicacies</p>
        </div>
       <div class="row g-4" style="display: flex; justify-content: center;">
    @for($i = 0; $i < 1; $i++)
    <div class="col-md-3" style="display: flex; justify-content: center; width: 100%;">
        <div class="card-premium overflow-hidden text-center"
             style="
              width: 50%;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        background: #fff;
        margin: auto; /* center the card */
     ">

            <!-- Image -->
            <img 
                src="https://i.pinimg.com/1200x/2d/2d/5b/2d2d5b640005372f2193576f003c0646.jpg"
                style="
                      width: 100%;      /* make image full width of card */
            height: 300px;    /* fixed height */
            object-fit: cover; /* cover the space without stretching */
            display: block;   /* remove extra bottom spacing */
            border-top-left-radius: 15px;  /* round top corners */
            border-top-right-radius: 15px;
        "
    >

            <!-- Content -->
            <div style="padding: 20px;">
                <h5 style="font-weight: 700; margin-bottom: 5px;">
                    Chef Judith Sampresto
                </h5>

                <p style="
                    font-size: 14px;
                    font-weight: 600;
                    margin-bottom: 15px;
                    color: #E3A034;
                ">
                    Executive Chef
                </p>

                <!-- Instagram -->
                <div style="display: flex; justify-content: center;">
                    <a href="https://www.instagram.com/juddelicious_events?igsh=MTNoY3Y4bnpiamRyYw=="
                       target="_blank"
                       style="
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            width: 40px;
                            height: 40px;
                            border-radius: 50%;
                            background: #1a1a1a;
                            color: #ffffff;
                            font-size: 18px;
                            text-decoration: none;
                            transition: all 0.3s ease;
                       ">
                        <i class="fab fa-instagram"></i>
                    </a>
                </div>
            </div>

        </div>
    </div>
    @endfor
</div>


    </div>
</section>
@endsection
