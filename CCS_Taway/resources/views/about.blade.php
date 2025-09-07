@extends('layouts.app')

@section('content')
    <div class="row align-items-center mb-5">
        <div class="col-lg-6">
            <div class="text-start">
                <h1 class="display-4 fw-bold mb-4">
                    College of<br>
                    Computer Studies
                </h1>
                <p class="lead text-muted mb-4">
                    College of Computer Studies aims to provide quality instruction so as to produce graduates who are equipped with the competencies required for professional Information and Communications Technology.
                </p>
                <div class="d-flex gap-3">
                    <a href="/" class="btn btn-primary btn-lg px-4">Go Home</a>
                    <a href="/contact" class="btn btn-outline-secondary btn-lg px-4">Contact Us</a>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="text-center">
                <img src="{{ asset('images/about.png') }}" 
                    alt="About Image" 
                    class="img-fluid"
                    style="max-width: 600px;">
            </div>
        </div>
    </div>
    
    <div class="row align-items-center mt-5">
        <div class="col-lg-6">
            <div class="text-start">
                <h1 class="display-4 fw-bold mb-4">
                    Our Mission<br>
                </h1>                <p class="lead">The mission of the CSPC College of Computer Studies is to:</p>
                <ul class="list-unstyled mb-4">
                    <li class="my-3"><strong>Provide Quality Education:</strong> Deliver comprehensive and up-to-date curricula that meet the standards of the local and global IT industry.</li>
                    <li class="my-3"><strong>Develop Competent Professionals:</strong> Equip students with the fundamental knowledge, practical skills, and specialized expertise required for successful careers in computer science, information technology, and related fields.</li>
                    <li class="my-3"><strong>Foster Innovation and Research:</strong> Encourage a culture of innovation and research by engaging both students and faculty in relevant projects and scholarly activities that address societal challenges.</li>
                    <li class="my-3"><strong>Instill Ethical Values:</strong> Uphold the highest standards of professional ethics, integrity, and social responsibility among our students and faculty, preparing them to be morally upright citizens.</li>
                    <li class="my-3"><strong>Serve the Community:</strong> Extend our expertise and resources to the local community through outreach programs, technology-related services, and collaborative initiatives.</li>
                </ul>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="text-center">
                <img src="{{ asset('images/target.png') }}" 
                    alt="Mission Target" 
                    class="img-fluid"
                    style="max-width: 600px;">
            </div>
        </div>
    </div>

    <div class="row align-items-center mt-5">
        <div class="col-lg-6">
            <div class="text-start">
                <h1 class="display-4 fw-bold mb-4">
                    Our Vision<br>
                </h1>
                <p class="lead">
                The CSPC College of Computer Studies envisions itself as the premier
                center of excellence in computer and information technology education
                in the Bicol Region and beyond. We aim to be a world-class institution
                known for producing highly skilled, innovative, and ethically grounded
                IT professionals who are at the forefront of technological change. We
                aspire to be a key driver of progress, leveraging our expertise to
                empower local industries, solve real-world problems, and contribute 
                significantly to a technologically advanced and sustainable society.</p>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="text-center">
                <img src="{{ asset('images/robot.png') }}" 
                    alt="Mission Target" 
                    class="img-fluid"
                    style="max-width: 500px;">
            </div>
        </div>
    </div>
     
    <footer class="footer mt-auto py-5 bg-light border-top">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <h5 class="fw-bold text-dark">College of Computer Studies</h5>
                <p class="text-muted">Providing quality instruction and <br>producing competent IT professionals.</p>
            </div>
            <div class="col-md-4 mb-4">
                <h5 class="fw-bold text-dark">Quick Links</h5>
                <ul class="list-unstyled">
                    <li><a href="/" class="text-decoration-none text-muted">Home</a></li>
                    <li><a href="/about" class="text-decoration-none text-muted">About</a></li>
                    <li><a href="/contact" class="text-decoration-none text-muted">Contact</a></li>
                </ul>
            </div>
            <div class="col-md-4 mb-4">
                <h5 class="fw-bold text-dark">Contact Info</h5>
                <ul class="list-unstyled">
                    <li class="text-muted">Nabua, Camarines Sur, Philippines</li>
                    <li class="text-muted">ccs@cspc.edu.ph</li>
                    <li class="text-muted">0912-3456-789</li>
                </ul>
            </div>
        </div>
        <div class="text-center pt-3">
            <p class="mb-0 text-muted">&copy; {{ date('Y') }} College of Computer Studies. All Rights Reserved.</p>
        </div>
    </div>
</footer>

@endsection

@section('scripts')
<script>
document.addEventListener("DOMContentLoaded", () => {
    console.log("About Page Loaded");
});
</script>
@endsection

