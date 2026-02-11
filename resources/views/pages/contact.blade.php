@extends('layouts.app')

@section('content')
<section class="container py-5 my-5">
    <div class="row g-5 align-items-center">
        <!-- Contact Info -->
        <div class="col-lg-5">
            <h6 class="text-gold fw-bold text-uppercase mb-3">Get In Touch</h6>
            <h1 class="display-4 fw-bold mb-4" style="font-family: 'Playfair Display', serif;">Let's Start a <span class="text-gold">Conversation</span></h1>
            <p class="text-secondary fs-5 mb-5">Have questions about our menu, reservations, or private events? Our premium concierge team is here to assist you.</p>

            <div class="d-flex align-items-center mb-4">
                <div class="bg-gold p-3 rounded-circle me-4">
                    <i class="fas fa-map-marker-alt fs-4"></i>
                </div>
                <div>
                    <h6 class="fw-bold mb-0">Our Location</h6>
                    <p class="text-secondary mb-0">33 NMA estate, Wumba district Apo AMAC, Abuja 900211</p>
                </div>
            </div>

            <div class="d-flex align-items-center mb-4">
                <div class="bg-gold p-3 rounded-circle me-4">
                    <i class="fas fa-phone-alt fs-4"></i>
                </div>
                <div>
                    <h6 class="fw-bold mb-0">Phone Number</h6>
                    <p class="text-secondary mb-0"> 0806 123 4567 / +234 806 123 4567</p>
                </div>
            </div>

            <div class="d-flex align-items-center mb-5">
                <div class="bg-gold p-3 rounded-circle me-4">
                    <i class="fas fa-envelope fs-4"></i>
                </div>
                <div>
                    <h6 class="fw-bold mb-0">Email Address</h6>
                    <p class="text-secondary mb-0">juddelicious.events.catering@gmail.com</p>
                </div>
            </div>

            <div class="d-flex gap-3">
                <a href="https://m.facebook.com/juddelious/" class="btn btn-outline-dark rounded-circle"><i class="fab fa-facebook-f"></i></a>
                <a href="https://www.instagram.com/juddelicious_events?igsh=MTNoY3Y4bnpiamRyYw==" class="btn btn-outline-dark rounded-circle"><i class="fab fa-instagram"></i></a>
                <a href="https://wa.me/c/2348039146482" class="btn btn-outline-dark rounded-circle"><i class="fab fa-whatsapp"></i></a>
            </div>
        </div>

        <!-- Contact Form -->
        <div class="col-lg-7">
            <div class="card-premium p-5 shadow-lg border-gold border-2">
                @if (session('success'))
                    <div class="alert alert-success border-0 shadow-sm mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger border-0 shadow-sm mb-4">
                        {{ session('error') }}
                    </div>
                @endif

                <form action="{{ route('contact.send') }}" method="POST">
                    @csrf
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-secondary">Full Name</label>
                            <input type="text" name="name" class="form-control p-3 border-0 bg-light @error('name') is-invalid @enderror" 
                                placeholder="Your Name" value="{{ old('name') }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-secondary">Email Address</label>
                            <input type="email" name="email" class="form-control p-3 border-0 bg-light @error('email') is-invalid @enderror" 
                                placeholder="Your Email" value="{{ old('email') }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold small text-secondary">Subject</label>
                            <select name="subject" class="form-select p-3 border-0 bg-light @error('subject') is-invalid @enderror">
                                <option value="General Inquiry" {{ old('subject') == 'General Inquiry' ? 'selected' : '' }}>General Inquiry</option>
                                <option value="Reservation" {{ old('subject') == 'Reservation' ? 'selected' : '' }}>Reservation</option>
                                <option value="Event Booking" {{ old('subject') == 'Event Booking' ? 'selected' : '' }}>Event Booking</option>
                                <option value="Feedback" {{ old('subject') == 'Feedback' ? 'selected' : '' }}>Feedback</option>
                            </select>
                            @error('subject')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold small text-secondary">Your Message</label>
                            <textarea name="message" class="form-control p-3 border-0 bg-light @error('message') is-invalid @enderror" 
                                rows="5" placeholder="How can we help you?" required>{{ old('message') }}</textarea>
                            @error('message')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 text-end">
                            <button type="submit" class="btn btn-gold px-5 py-3 fw-bold shadow-sm">Send Message</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Map Placeholder -->
<div class="w-100" style="height: 450px; background: #eee; display: flex; align-items: center; justify-content: center; border-top: 5px solid var(--primary-gold);">
    <div class="text-center text-secondary">
        <i class="fas fa-map-marked-alt display-1 mb-3"></i>
        <h3>Interactive Map Placeholder</h3>
        <p>Google Maps API integration goes here</p>
    </div>
</div>
@endsection
