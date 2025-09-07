@extends('layouts.app')

@section('content')
    <div class="row justify-content-center text-center">
        <div class="col-lg-8">
            <h1 class="display-4 fw-bold mb-4" style="margin-left: 400px;">Contact Us</h1>
            <p class="lead text-muted mb-5" style="margin-left: 400px;">
                Explore the future with us. Feel free to get in touch.
            </p>
        </div>
    </div>
    
    <div class="row align-items-center">
        <div class="col-lg-6">
            <div class="text-center">
                <img src="{{ asset('images/contact.png') }}" 
                    alt="Contact Image" 
                    class="img-fluid"
                    style="max-width: 400px; margin-top: -100px; margin-left: -350px;">
            </div>
        </div>
        <div class="col-lg-6">
            <div class="bg-white p-4 shadow rounded" style="margin-left: -250px; margin-top: -10px; border-radius: 120px;">
                <form action="#" method="GET">
                    <h4 class="text-primary mb-3">Send us a Message</h4>
                    
                    <div class="mb-3">
                        <label for="name" class="form-label visually-hidden">Full Name</label>
                        <input type="text" id="name" name="name" class="form-control" placeholder="Full Name" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label visually-hidden">Email address</label>
                        <input type="email" id="email" name="email" class="form-control" placeholder="Email address" required>
                    </div>
                        
                    <div class="mb-3">
                        <label for="message" class="form-label visually-hidden">How can we get better?</label>
                        <textarea id="message" name="message" rows="4" class="form-control" placeholder="How can we get better?" required></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Send message</button>
                </form>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
<script>
document.addEventListener("DOMContentLoaded", () => {
    console.log("Contact Page Loaded");
    
    const form = document.querySelector("form");
    form.addEventListener("submit", function(e) {
        e.preventDefault();
        alert("Form submitted successfully!");
    });
});
</script>
@endsection 