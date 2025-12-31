@extends('layouts.landing')

@section('title', 'Saif Academy - Transform Your Learning Experience')

@section('content')
<!-- Navigation -->
<nav class="navbar">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            <img src="{{ asset('Images/Logo-White.png') }}" alt="Saif Academy Logo">
            Saif Academy
        </a>
        <button class="navbar-toggler" type="button" aria-label="Toggle navigation">
            <span class="fas fa-bars"></span>
        </button>
        <div class="navbar-collapse">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" href="#hero">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#objectives">Objectives</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#founder">Founder</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#videos">Videos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#gallery">Gallery</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#contact">Contact</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section id="hero" class="hero">
    <div class="container hero-content">
        <h1 class="hero-title fade-in">Welcome to Saif Academy</h1>
        <p class="hero-subtitle fade-in delay-1">Transforming Education Through Excellence and Innovation</p>
        <div class="hero-buttons fade-in delay-2">
            <a href="#courses" class="btn btn-light">Explore Courses</a>
            <a href="#contact" class="btn btn-outline">Get in Touch</a>
        </div>
    </div>
</section>

<!-- Objectives Section -->
<section id="objectives" class="section">
    <div class="container">
        <div class="section-title">
            <h2 class="fade-in">Our Objectives</h2>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="card fade-in delay-1">
                    <div class="card-body">
                        <p class="lead">The objectives of Saif Academy are:</p>
                        <ul class="mt-3">
                            <li class="mb-2">To teach academic English for PEC, JSC, SSC, and HSC candidates</li>
                            <li class="mb-2">To teach basic English</li>
                            <li class="mb-2">To teach everyday English</li>
                            <li class="mb-2">To motivate students and guardians</li>
                            <li>To share teaching experience</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Founder Section -->
<section id="founder" class="section bg-gray-100">
    <div class="container">
        <div class="section-title">
            <h2 class="fade-in">Meet Our Founder</h2>
        </div>
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="profile-card fade-in delay-1">
                    <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=400&q=80" alt="Md Saifullah Saif" class="profile-image">
                    <h3 class="profile-name">Md Saifullah Saif</h3>
                    <p class="profile-title">Senior Teacher at Monipur High School & College (Branch-1)</p>
                    
                    <div class="profile-education">
                        <h4 class="mb-3">Education</h4>
                        <div class="education-item">
                            Studied at Comilla Victoria Government College
                        </div>
                        <div class="education-item">
                            Went to Muradnagar D.R. Govt. Pilot High School, Comilla
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Videos Section -->
<section id="videos" class="section">
    <div class="container">
        <div class="section-title">
            <h2 class="fade-in">Our Educational Videos</h2>
        </div>
        <div class="video-grid">
            <div class="video-card fade-in delay-1">
                <div class="video-wrapper">
                    <iframe src="https://www.youtube.com/embed/WlNtYs9G-YA" allowfullscreen></iframe>
                </div>
                <div class="video-title">Educational Video 1</div>
            </div>
            <div class="video-card fade-in delay-2">
                <div class="video-wrapper">
                    <iframe src="https://www.youtube.com/embed/MkrhIu94qM8" allowfullscreen></iframe>
                </div>
                <div class="video-title">Educational Video 2</div>
            </div>
            <div class="video-card fade-in delay-3">
                <div class="video-wrapper">
                    <iframe src="https://www.youtube.com/embed/z-4TFiL681I" allowfullscreen></iframe>
                </div>
                <div class="video-title">Educational Video 3</div>
            </div>
            <div class="video-card fade-in delay-4">
                <div class="video-wrapper">
                    <iframe src="https://www.youtube.com/embed/KE662l7BW64" allowfullscreen></iframe>
                </div>
                <div class="video-title">Educational Video 4</div>
            </div>
        </div>
    </div>
</section>

<!-- Gallery Section -->
<section id="gallery" class="section bg-gray-100">
    <div class="container">
        <div class="section-title">
            <h2 class="fade-in">Gallery</h2>
        </div>
        <div class="image-gallery">
            <div class="gallery-image fade-in delay-1">
                <img src="{{ asset('Images/channels4_banner.jpg') }}" alt="Gallery Image 1">
                <div class="gallery-overlay">
                    <div class="gallery-title">Our Academy Banner</div>
                </div>
            </div>
            <div class="gallery-image fade-in delay-2">
                <img src="{{ asset('Images/557020939_3106169459563916_1510829939522939057_n.jpg') }}" alt="Gallery Image 2">
                <div class="gallery-overlay">
                    <div class="gallery-title">Academy Activities</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section id="contact" class="section">
    <div class="container">
        <div class="section-title">
            <h2 class="fade-in">Get In Touch</h2>
        </div>
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="contact-form fade-in delay-1">
                    <form id="contactForm" action="{{ route('contact.store') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="form-group">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="form-group">
                            <label for="subject" class="form-label">Subject</label>
                            <input type="text" class="form-control" id="subject" name="subject">
                        </div>
                        <div class="form-group">
                            <label for="message" class="form-label">Message</label>
                            <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Send Message</button>
                    </form>
                    <div id="formMessage" class="mt-3"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="footer">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4 mb-md-0">
                <img src="{{ asset('Images/Logo-White.png') }}" alt="Saif Academy Logo" class="footer-logo">
                <p>Saif Academy is dedicated to providing quality education and transforming lives through innovative teaching methods.</p>
            </div>
            <div class="col-md-4 mb-4 mb-md-0">
                <h5>Quick Links</h5>
                <div class="footer-links">
                    <a href="#hero" class="footer-link">Home</a>
                    <a href="#objectives" class="footer-link">Objectives</a>
                    <a href="#founder" class="footer-link">Founder</a>
                    <a href="#contact" class="footer-link">Contact</a>
                </div>
            </div>
            <div class="col-md-4">
                <h5>Contact Info</h5>
                <p><i class="fas fa-envelope me-2"></i> info@saifacademy.edu</p>
                <p><i class="fas fa-phone me-2"></i> +880 1234 567890</p>
                <p><i class="fas fa-map-marker-alt me-2"></i> Comilla, Bangladesh</p>
            </div>
        </div>
        <div class="footer-bottom mt-4">
            <p>&copy; 2025 Saif Academy. All rights reserved.</p>
        </div>
    </div>
</footer>
@endsection