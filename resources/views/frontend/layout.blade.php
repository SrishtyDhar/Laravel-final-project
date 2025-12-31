<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Elegant E-Commerce Hero</title>
    <!-- Bootstrap 5 -->
    <link href="{{ asset('frontend/css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('frontend/css/bootstrap.min.css') }}" rel="stylesheet">
    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('frontend/css/style.css') }}">

@stack('frontend_css')
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg sticky-top custom-navbar">
        <div class="container">
            <a class="navbar-brand fw-bold fs-3" href="#">
                <span class="brand-highlight">Luxe</span>Trend
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav align-items-lg-center">
                    <li class="nav-item"><a class="nav-link active" href="#">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('frontend.shop') }}">Shop</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Collection</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">About</a></li>
                    <li class="nav-item ms-lg-3">
                        <a href="#" class="btn btn-highlight px-4 py-2">Explore</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>



    <!-- Floating Cart Badge -->
    <div class="floating-cart" data-bs-toggle="offcanvas" data-bs-target="#cartOffcanvas">
        <iconify-icon icon="tdesign:cart" width="28" height="28"></iconify-icon>
        <span class="cart-count">
            {{ collect(session('cart', []))->sum('qty') }}
        </span>
    </div>

    <!-- Cart Offcanvas -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="cartOffcanvas">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title">Your Cart</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>

        <div class="offcanvas-body">

            @foreach (session('cart', []) as $key => $cart)
                <div class="row mb-3">
                    <div class="col-2">
                        <img class="img-fluid" src="{{ asset('storage/product/' . $cart['image']) }}" alt="">
                    </div>

                    <div class="col-8">
                        <p class="mb-0">{{ $cart['title'] }}</p>
                        <p class="mb-0">Qty: {{ $cart['qty'] }}</p>
                        <p class="mb-0">Price: {{ $cart['price'] }} * {{ $cart['qty'] }} =
                            {{ $cart['price'] * $cart['qty'] }}Tk</p>
                    </div>

                    <div class="col-2">
                        <a href="{{ route('delete.cart',$key) }}" class="cross"><iconify-icon icon="gridicons:cross" width="20" height="20"></iconify-icon></a>
                    </div>
                </div>
            @endforeach

            <a href="{{ route('checkout.form') }}" class="btn btn-highlight checkout  w-100 mt-3">
                Checkout
            </a>
        </div>
    </div>

    @session('success')
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>{{ $value }}</strong>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endsession
    @session('danger')
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>{{ $value }}</strong>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endsession

    @yield('frontend_content')



    <!-- JQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- JS -->
    <script src="{{ asset('frontend/js/app.js') }}"></script>
    <!-- Slider Images-->
    <script>
        window.heroImages = [
            "{{ asset('frontend/images/hero-sec-01.jpg') }}",
            "{{ asset('frontend/images/hero-sec-02.jpg') }}",
            "{{ asset('frontend/images/hero-sec-03.jpg') }}"
        ];
    </script>
    <!-- Bootstrap -->
    <script src="{{ asset('frontend/js/all.min.js') }}"></script>
    <script src="{{ asset('frontend/js/bootstrap.bundle.min.js') }}"></script>
    <script src="https://code.iconify.design/iconify-icon/3.0.0/iconify-icon.min.js"></script>
@stack('frontend_js')

</body>

</html>
