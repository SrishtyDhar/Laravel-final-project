@extends('frontend.layout')

@section('frontend_content')
    @push('frontend_css')
        <style>
            /* Your previous CSS here */
        </style>
    @endpush

    <div class="container my-5">
        <div class="checkout-card">
            <h4 class="checkout-title text-center mb-4">Confirm Your Order</h4>

            <div class="row g-4">

                <!-- Customer Details -->
                <div class="col-lg-4 col-md-12">
                    <h6 class="section-title">Billing Details</h6>

                    <form id="checkoutForm" method="POST" action="{{ route('order.placement') }}">
                        @csrf

                        <label class="custom-label">Name</label>
                        <input type="text" id="name" name="name" class="custom-input mb-2" placeholder="Your Name">
                        @error('name')<p class="text-danger">{{ $message }}</p>@enderror

                        <label class="custom-label">Email</label>
                        <input type="email" id="email" name="email" class="custom-input mb-2" placeholder="Your Email">
                        @error('email')<p class="text-danger">{{ $message }}</p>@enderror

                        <label class="custom-label">Phone</label>
                        <input type="tel" id="phone" name="phone" class="custom-input mb-2" placeholder="+880 1XXXXXXXXX">
                        @error('phone')<p class="text-danger">{{ $message }}</p>@enderror

                        <label class="custom-label">Address</label>
                        <textarea id="address" name="address" rows="4" class="custom-textarea mb-2" placeholder="Provide Your Address"></textarea>
                        @error('address')<p class="text-danger">{{ $message }}</p>@enderror

                        <h6 class="section-title mt-4">Payment Method</h6>
                        <label class="d-block mb-2">
                            <input type="radio" name="payment_method" value="cod" checked> Cash on Delivery
                        </label>
                        <label class="d-block mb-2">
                            <input type="radio" name="payment_method" value="mobile"> Online Payment
                        </label>

                        <button type="button" id="sslczPayBtn" class="btn-checkout w-100">Place Order</button>
                    </form>
                </div>

                <!-- Order Summary -->
                <div class="col-lg-8 col-md-12">
                    <h6 class="section-title text-end">Order Summary</h6>

                    <div class="table-responsive order-table">
                        <table class="table table-borderless text-center mb-0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Product Title</th>
                                    <th>Total</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $total = 0; @endphp
                                @foreach(session('cart', []) as $key => $cart)
                                    @php
                                        $lineTotal = $cart['price'] * $cart['qty'];
                                        $total += $lineTotal;
                                    @endphp
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $cart['title'] }}</td>
                                        <td>৳ {{ number_format($lineTotal,2) }}</td>
                                        <td>
                                            <a href="{{ route('delete.cart', $key) }}" class="remove-btn">✕</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="summary-box d-flex justify-content-between">
                        <span>Total Payable</span>
                        <span>৳ {{ number_format($total,2) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('frontend_js')
<script>
    $('#sslczPayBtn').on('click', function(){
        let paymentMethod = $('input[name="payment_method"]:checked').val();

        let postData = {
            name: $('#name').val(),
            email: $('#email').val(),
            phone: $('#phone').val(),
            address: $('#address').val(),
            payment_method: paymentMethod,
            _token: '{{ csrf_token() }}'
        };

        $(this).attr('postdata', JSON.stringify(postData));

        if(paymentMethod === 'cod'){
            $('#checkoutForm').submit();
            return;
        }

        // Load SSLCOMMERZ script only on click
        if(!document.getElementById('sslcz-embed')){
            let s = document.createElement('script');
            s.id = 'sslcz-embed';
            s.src = 'https://sandbox.sslcommerz.com/embed.min.js';
            document.body.appendChild(s);
        }
    });
</script>
@endpush
