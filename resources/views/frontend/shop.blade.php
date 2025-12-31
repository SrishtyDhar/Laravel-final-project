@extends('frontend.layout')
@section('frontend_content')
    <!-- Hero Banner -->
    <section class="shop-hero text-center text-light d-flex align-items-center justify-content-center">
        <div class="container">
            <h1 class="display-4 fw-bold mb-3">Shop the Latest Trends</h1>
            <p class="lead mb-0">Elevate your wardrobe with our curated fashion pieces.</p>
        </div>
    </section>

    <!-- Product Grid -->
    <section class="products py-5">
        <div class="container">
            <div class="row g-4">

                @forelse ($products as $product)
                    <!-- Product Card -->
                    <div class="col-md-4 col-sm-6">
                        <div class="product-card">
                            <a href="{{ route('frontend.product.details') }}">
                                <img src="{{ asset('storage/product/' . ($product->images->first()->image ??  asset('build/assets/img/placeholder.jpg') )) }}"
                                    class="img-fluid product-img" alt="{{ $product->title }}">
                            </a>
                            

                            <div class="product-info text-center p-3">
                                <h5>{{ $product->title }}</h5>
                                <p class="price">${{ $product->price }}</p>

                                <a href="{{ route('addto.cart', $product->id) }}"
                                    class="btn btn-outline-dark w-100 mt-2 add-to-cart">
                                    Add to Cart
                                </a>
                            </div>
                        </div>
                    </div>


                @empty
                @endforelse

                {{-- <div class="col-md-4 col-sm-6">
                    <div class="product-card">
                        <img src="https://tse1.mm.bing.net/th/id/OIP.G_jaZyQkMpmHUdKk5B2u6AHaI0?rs=1&pid=ImgDetMain&o=7&rm=3"
                            class="img-fluid product-img" alt="Jacket">
                        <div class="product-info text-center p-3">
                            <h5>Stylish Leather Jacket</h5>
                            <p class="price">$149.00</p>
                            <button class="btn btn-outline-dark w-100 mt-2">Add to Cart</button>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 col-sm-6">
                    <div class="product-card">
                        <img src="https://images-na.ssl-images-amazon.com/images/I/81E1+kRA7VL.jpg"
                            class="img-fluid product-img" alt="Handbag">
                        <div class="product-info text-center p-3">
                            <h5>Luxury Handbag</h5>
                            <p class="price">$210.00</p>
                            <button class="btn btn-outline-dark w-100 mt-2">Add to Cart</button>
                        </div>
                    </div>
                </div> --}}
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="text-center py-4">
        <p class="mb-0 text-muted">&copy; 2025 LuxeTrend — All Rights Reserved</p>
    </footer>
@endsection
