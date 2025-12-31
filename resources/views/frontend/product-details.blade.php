@extends('frontend.layout')
@section('frontend_content')
      <!-- Product Details -->
  <section class="product-detail-section py-5">
    <div class="container">
      <div class="row g-5 align-items-center">

        <!-- Product Image -->
        <div class="col-md-6">
          <div class="product-slider">
             <img src="https://cdn-img.prettylittlething.com/4/9/0/8/490856e6e7fb41df8f015adf84ab6db9d1b4d90a_CNK5571_1_cream_textured_bardot_flare_long_sleeve_mini_dress.jpg?imwidth=600" class="slide active" />
             <img src="https://cdn-img.prettylittlething.com/b/8/d/3/b8d3d6a88a5f4b407d0e5d90899b32de0dc86f7e_CNK5571_2_cream_textured_bardot_flare_long_sleeve_mini_dress.jpg?imwidth=400" class="slide" />
             <img src="https://cdn-img.prettylittlething.com/e/3/6/5/e365607fcb8cd25dd45f702a93ccf9b3b4a52531_CNK5571_4_cream_textured_bardot_flare_long_sleeve_mini_dress.jpg?imwidth=400" class="slide" />
  
             <button class="slider-btn prev">&#10094;</button>
             <button class="slider-btn next">&#10095;</button>
          </div>
        </div>


        <!-- Product Info -->
        <div class="col-md-6">
          <h2 class="fw-bold mb-3">Classic White Dress</h2>
          <p class="text-muted">SKU: 101293</p>
          <h4 class="price mb-4">$89.99</h4>

          <p class="mb-4">
            This elegant white dress is designed to make every occasion special. Crafted from premium materials, it features a perfect fit and a timeless design.
          </p>

          <!-- Size Selection -->
          <div class="mb-4">
            <h6 class="fw-semibold mb-2">Select Size:</h6>
            <div class="btn-group" role="group">
              <input type="radio" class="btn-check" name="size" id="sizeS" autocomplete="off">
              <label class="btn btn-outline-dark" for="sizeS">S</label>

              <input type="radio" class="btn-check" name="size" id="sizeM" autocomplete="off" checked>
              <label class="btn btn-outline-dark" for="sizeM">M</label>

              <input type="radio" class="btn-check" name="size" id="sizeL" autocomplete="off">
              <label class="btn btn-outline-dark" for="sizeL">L</label>

              <input type="radio" class="btn-check" name="size" id="sizeXL" autocomplete="off">
              <label class="btn btn-outline-dark" for="sizeXL">XL</label>
            </div>
          </div>

          <!-- Quantity Selector -->
          <div class="mb-4">
            <h6 class="fw-semibold mb-2">Quantity:</h6>
            <div class="input-group quantity-group w-50">
              <button class="btn btn-outline-dark" id="decreaseQty">-</button>
              <input type="text" id="quantity" class="form-control text-center" value="1" readonly>
              <button class="btn btn-outline-dark" id="increaseQty">+</button>
            </div>
          </div>

          <!-- Add to Cart -->
          <button class="btn btn-highlight px-5 py-2 fw-semibold" id="addToCartBtn">
            Add to Cart
          </button>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="text-center py-4">
    <p class="mb-0 text-muted">&copy; 2025 LuxeTrend — All Rights Reserved</p>
  </footer>
@endsection