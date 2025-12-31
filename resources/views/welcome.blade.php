@extends('frontend.layout')

@section('frontend_content')
    <!-- Hero Section -->
    <section class="hero-section d-flex align-items-center justify-content-center text-center text-light">
        <div class="overlay"></div>
        <div class="hero-content container position-relative">
            <h1 class="display-4 fw-bold mb-3">Elevate Your Style</h1>
            <p class="lead mb-4">Discover our premium fashion collection crafted for elegance and comfort.</p>
            <div>
                <a href="{{ route('frontend.shop') }}" class="btn btn-highlight btn-lg px-4 py-2 me-3">
                    Shop Now
                </a>
                <a href="" class="btn btn-outline-light btn-lg px-4 py-2">
                    Discover More
                </a>
            </div>
        </div>
    </section>
@endsection