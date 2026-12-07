<nav class="navbar navbar-expand-lg navbar-dark hm-navbar shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold hm-brand" href="{{ url('/') }}">HOLLOW<span>.MARCH</span> </a>
        <button class="navbar-toggler" type="button"data-bs-toggle="collapse"         
            data-bs-target="#navbarNav"aria-controls="navbarNav"aria-expanded="false"
            aria-label="Toggle navigation"> <span class="navbar-toggler-icon"></span>   
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a href="{{ url('/') }}" class="nav-link hm-nav-link">
                        Home
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('/profile') }}" class="nav-link hm-nav-link">
                        Profile
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('/project') }}" class="nav-link hm-nav-link">
                        Produk
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('/contact') }}" class="nav-link hm-nav-link">
                        Contact
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('/login') }}" class="nav-link hm-admin-link">
                        Admin
                    </a>
                </li>

            </ul>
        </div>
    </div>
</nav>
