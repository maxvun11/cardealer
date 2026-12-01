<header class="header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-xl-3 col-lg-3 col-md-3 col-sm-3 col">
                <div class="logo d-flex align-items-center justify-content-between">
                    <a href="{{ route('home') }}"><img src="{{ asset('images/logo.png') }}" alt="Pythogorax home"></a>
                    @auth
                        <span class="nav-link text-white" style="font-size: 20px; font-weight: bold;">Welcome, {{ auth()->user()->name }}!</span>
                    @endauth
                </div>
            </div>
            <div class="col-xl-9 col-lg-9 col-md-9 col-sm-9 px-0">
                <nav class="navigation navbar navbar-expand-md navbar-dark px-0">
                    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#main-nav"
                        aria-controls="main-nav" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="main-nav">
                        <ul class="navbar-nav mr-auto">
                            <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('aboutUs') }}">About Us</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('viewCar') }}">Cars</a></li>
                            @can('update-car')
                                <li class="nav-item"><a class="nav-link" href="{{ route('updateCar') }}">Update Car Inventory</a></li>
                                <li class="nav-item"><a class="nav-link" href="{{ route('viewAppointmentPage') }}">View Appointment</a></li>
                            @else
                                <li class="nav-item"><a class="nav-link" href="{{ route('afterSales') }}">After Sales</a></li>
                            @endcan
                            <li class="nav-item"><a class="nav-link" href="#contact">Contact Us</a></li>
                            <li class="nav-item">
                                @auth
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button class="nav-link btn-nav" type="submit"><i class="fa fa-sign-out-alt padd_right" aria-hidden="true"></i>Logout</button>
                                    </form>
                                @else
                                    <a class="nav-link" href="{{ route('login') }}"><i class="fa fa-user-circle padd_right" aria-hidden="true"></i>Login/Sign Up</a>
                                @endauth
                            </li>
                        </ul>
                    </div>
                </nav>
            </div>
        </div>
    </div>
</header>
