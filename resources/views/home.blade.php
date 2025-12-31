@extends('layouts.app')

@section('title', 'Saif Academy - Transform Your Learning Experience')

@section('content')
<style>
.title-underline {
    width: 80px;
    height: 4px;
    background: linear-gradient(90deg, #007bff, #00bcd4);
    margin: 10px auto 0;
    border-radius: 2px;
}
</style>

<!-- Hero Section -->
<section id="hero" class="hero">
    <img src="{{ asset('Images/channels4_banner.jpg') }}" alt="Saif Academy Banner" class="hero-image">
    <div class="hero-overlay">
        <div class="hero-content">
            <h1 class="hero-title">Welcome to Saif Academy</h1>
            <p class="hero-subtitle">Transforming Education Through Excellence and Innovation</p>
            <div class="hero-buttons">
                <a href="#courses" class="btn btn-light">Explore Courses</a>
                <a href="#contact" class="btn btn-outline">Get in Touch</a>
            </div>
        </div>
    </div>
</section>

<!-- Objectives Section -->
<section id="objectives" class="section">
    <div class="container">
        <div class="section-title fade-in">
            <h2>Our Objectives</h2>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card fade-in delay-1">
                    <div class="card-body">
                        <p class="lead">The objectives of Saif Academy are:</p>
                        <ul class="mt-4">
                            <li class="mb-3 fade-in delay-2">
                                <i class="fas fa-check-circle text-primary me-2"></i>
                                To teach academic English for PEC, JSC, SSC and HSC candidates
                            </li>
                            <li class="mb-3 fade-in delay-3">
                                <i class="fas fa-check-circle text-primary me-2"></i>
                                To teach basic English
                            </li>
                            <li class="mb-3 fade-in delay-4">
                                <i class="fas fa-check-circle text-primary me-2"></i>
                                To teach everyday English
                            </li>
                            <li class="mb-3 fade-in delay-5">
                                <i class="fas fa-check-circle text-primary me-2"></i>
                                To motivate students and guardians
                            </li>
                            <li class="fade-in delay-6">
                                <i class="fas fa-check-circle text-primary me-2"></i>
                                To share teaching experience
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Founder Section -->
<section id="founder" class="section">
    <div class="container">
        <div class="section-title fade-in text-center mb-5">
            <h2 class="text-primary">Meet Our Founder</h2>
            <div class="title-underline"></div>
        </div>
        <div class="row justify-content-center">
            <div class="col-md-10 col-lg-8">
                <div class="card profile-card fade-in delay-1 shadow-lg border-0">
                    <div class="card-body text-center p-5">
                        <div class="profile-image-container mb-4">
                            <img src="{{ asset('Images/557020939_3106169459563916_1510829939522939057_n.jpg') }}" alt="Md Saifullah Saif" class="rounded-circle border border-primary border-3" style="width: 200px; height: 200px; object-fit: cover;">
                        </div>
                        <h3 class="profile-name h2 mb-2 text-primary">Md Saifullah Saif</h3>
                        <p class="profile-title lead text-muted mb-4">Senior Teacher at Monipur High School & College (Branch-1)</p>

                        <div class="profile-education text-start mt-4">
                            <h4 class="mb-3 text-primary">Education</h4>
                            <div class="education-item mb-3 p-3 bg-light rounded">
                                <div class="d-flex">
                                    <div class="me-3 text-primary">
                                        <i class="fas fa-graduation-cap fa-2x"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-1">Comilla Victoria Government College</h5>
                                        <p class="mb-0 text-muted">Studied at</p>
                                    </div>
                                </div>
                            </div>
                            <div class="education-item p-3 bg-light rounded">
                                <div class="d-flex">
                                    <div class="me-3 text-primary">
                                        <i class="fas fa-school fa-2x"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-1">Muradnagar D.R. Govt. Pilot High School, Comilla</h5>
                                        <p class="mb-0 text-muted">Went to</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Courses Section -->
<section id="courses" class="section">
    <div class="container">
        <div class="section-title fade-in">
            <h2>Featured Courses</h2>
        </div>
<div class="row">
    @forelse($courses as $course)
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card course-card fade-in">
                <img src="{{ course_image($course->image) }}"
                     alt="{{ $course->title }}"
                     class="card-img-top"
                     style="height: 300px; object-fit: cover;">

                <div class="course-body">
                    <h5 class="course-title">{{ $course->title }}</h5>
                    <p class="course-description">{{ Str::limit($course->description, 100) }}</p>
                    <div class="d-flex justify-content-between align-items-center">
                        @if($course->price)
                            <p class="course-price mb-0">৳{{ $course->price }}</p>
                        @else
                            <p class="course-price mb-0">Free</p>
                        @endif
                        <a href="{{ route('courses.enroll', $course->id) }}" class="btn btn-primary">Enroll Now</a>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12 text-center py-5">
            <i class="fas fa-book-open fa-3x text-muted mb-3"></i>
            <h4>No courses available at the moment</h4>
            <p class="text-muted">Please check back later for new courses!</p>
        </div>
    @endforelse
</div>
    </div>
</section>



<!-- Videos Section -->
<section id="videos" class="section video-section">
    <div class="container">
        <div class="section-title fade-in">
            <h2>Our Educational Videos</h2>
        </div>
        <div class="video-grid">
            <div class="video-card fade-in delay-1">
                <div class="video-wrapper">
                    <iframe src="https://www.youtube.com/embed/KE662l7BW64" allowfullscreen></iframe>
                </div>
            </div>
            <div class="video-card fade-in delay-2">
                <div class="video-wrapper">
                    <iframe src="https://www.youtube.com/embed/hcKOyIA9Bk4" allowfullscreen></iframe>
                </div>
            </div>
            <div class="video-card fade-in delay-3">
                <div class="video-wrapper">
                    <iframe src="https://www.youtube.com/embed/M8QJdXaYHGY" allowfullscreen></iframe>
                </div>
            </div>
            <div class="video-card fade-in delay-4">
                <div class="video-wrapper">
                    <iframe src="https://www.youtube.com/embed/TcaZVQt00-o" allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </div>
</section>



<!-- Contact Section -->
<section id="contact" class="section bg-gray-100">
    <div class="container">
        <div class="section-title fade-in">
            <h2>Get In Touch</h2>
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
<footer class="footer" style="color: white;">
    <div class="container">
        <div class="row text-white">
            <div class="col-md-4 mb-4 mb-md-0">
                <img src="{{ asset('Images/Logo-White.png') }}" alt="Saif Academy Logo" class="footer-logo">
                <p class="text-white">Saif Academy is dedicated to providing quality education and transforming lives through innovative teaching methods.</p>
            </div>
            <div class="col-md-4 mb-4 mb-md-0">
                <h5 class="text-white">Quick Links</h5>
                <div class="footer-links">
                    <a href="#hero" class="footer-link text-white" style="text-decoration: none;">Home</a>
                    <a href="#objectives" class="footer-link text-white" style="text-decoration: none;">Objectives</a>
                    <a href="#founder" class="footer-link text-white" style="text-decoration: none;">Founder</a>
                    <a href="#courses" class="footer-link text-white" style="text-decoration: none;">Courses</a>
                    <a href="#contact" class="footer-link text-white" style="text-decoration: none;">Contact</a>
                </div>
            </div>
            <div class="col-md-4">
                <h5 class="text-white">Contact Info</h5>
                <p class="text-white"><i class="fas fa-envelope me-2"></i>mdsaifullah77469@gmail.com</p>
                <p class="text-white"><i class="fas fa-phone me-2"></i> +880 01552636185</p>
                <p class="text-white"><i class="fas fa-map-marker-alt me-2"></i> Mirpur,Dhaka,Bangladesh</p>
            </div>
        </div>
        <div class="footer-bottom mt-4 text-white">
            <p class="text-white">&copy; 2025 Saif Academy. All rights reserved.</p>
        </div>
    </div>
</footer>
@endsection
