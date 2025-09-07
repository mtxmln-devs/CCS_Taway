@extends('layouts.app')

@section('content')
    <div class="hero-section py-5">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="text-start">
                    <h1 class="display-4 fw-bold mb-4">
                        Welcome to<br>
                        College of<br>
                        Computer Studies.
                    </h1>
                    <p class="lead text-muted mb-4">
                        "Where we measure success in lines of code and hours of sleep lost."
                    </p>
                    <div class="d-flex gap-3">
                        <a href="/about" class="btn btn-primary btn-lg px-4">About Us</a>
                        <a href="/contact" class="btn btn-outline-secondary btn-lg px-4">Contact Us</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="text-center">
                    <img src="{{ asset('images/homePic.png') }}" 
                         alt="Home Image" 
                         class="img-fluid"
                         style="max-width: 600px; margin-left: -100px; margin-top: -90px">
                </div>
            </div>
        </div>
    </div>
@endsection
    
@section('scripts')
<script>
document.addEventListener("DOMContentLoaded", () => {
    console.log("Home Page Loaded");
});
</script>
@endsection