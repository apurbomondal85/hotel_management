<nav class="navbar navbar-expand-lg navbar-dark fixed-top site-nav py-3">
    <div class="container">
        <a class="navbar-brand brand-mark fw-bold" href="{{ route('home') }}">ASTERIA <span class="text-accent">HOUSE</span></a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-4">
                <li class="nav-item"><a class="nav-link" href="{{ route('rooms') }}">Rooms & suites</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('house') }}">The house</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('dining') }}">Dining</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('contact') }}">Contact</a></li>
                <li class="nav-item ms-lg-2"><a class="btn btn-accent px-4 py-2" href="{{ route('booking') }}">Book your stay <i class="bi bi-arrow-up-right ms-2"></i></a></li>
            </ul>
        </div>
    </div>
</nav>
