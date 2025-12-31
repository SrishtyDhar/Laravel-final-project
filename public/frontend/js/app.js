// HOME PAGE

// JavaScript Image Slider
document.addEventListener('DOMContentLoaded', function () {
  const hero = document.querySelector('.hero-section');
  if (!hero || !window.heroImages) return;

  let currentIndex = 0;

  function changeBackground() {
    hero.style.backgroundImage = `url('${window.heroImages[currentIndex]}')`;
    currentIndex = (currentIndex + 1) % window.heroImages.length;
  }

  changeBackground();
  setInterval(changeBackground, 5000);
});






// SHOP PAGE
// Example placeholder for cart or animations
document.addEventListener('DOMContentLoaded', () => {
  const buttons = document.querySelectorAll('.product-card button');
  buttons.forEach(btn => {
    btn.addEventListener('click', () => {
      btn.textContent = 'Added!';
      btn.classList.add('btn-success');
      setTimeout(() => {
        btn.textContent = 'Add to Cart';
        btn.classList.remove('btn-success');
      }, 2000);
    });
  });
});
// Add to cart
let cart = [];
const cartCount = document.querySelector('.cart-count');
const cartItems = document.getElementById('cartItems');
const cartTotal = document.getElementById('cartTotal');
document.querySelectorAll('.add-to-cart').forEach(btn => {
  btn.addEventListener('click', () => {
    const product = { id: btn.dataset.id, title: btn.dataset.title, price: parseFloat(btn.dataset.price) };
    cart.push(product); updateCart();
  });
});


// Product Details Page 
// Quantity Selector Logic
const qtyInput = document.getElementById('quantity');
const increaseBtn = document.getElementById('increaseQty');
const decreaseBtn = document.getElementById('decreaseQty');

increaseBtn.addEventListener('click', () => {
  let qty = parseInt(qtyInput.value);
  qtyInput.value = qty + 1;
});

decreaseBtn.addEventListener('click', () => {
  let qty = parseInt(qtyInput.value);
  if (qty > 1) qtyInput.value = qty - 1;
});

// Add to Cart Animation
const addToCartBtn = document.getElementById('addToCartBtn');
addToCartBtn.addEventListener('click', () => {
  addToCartBtn.textContent = 'Added to Cart!';
  addToCartBtn.classList.add('btn-success');
  setTimeout(() => {
    addToCartBtn.textContent = 'Add to Cart';
    addToCartBtn.classList.remove('btn-success');
  }, 2000);
});

// Product Image Slider
document.addEventListener('DOMContentLoaded', () => {
  const slides = document.querySelectorAll('.product-slider .slide');
  const prevBtn = document.querySelector('.slider-btn.prev');
  const nextBtn = document.querySelector('.slider-btn.next');
  let current = 0;

  function showSlide(index, direction) {
    slides.forEach((slide, i) => {
      slide.classList.remove('active', 'prev');

      if (i === index) slide.classList.add('active');

      if (direction === 'prev' && i === current)
        slide.classList.add('prev');
    });

    current = index;
  }


  nextBtn.addEventListener('click', () => {
    let nextIndex = (current + 1) % slides.length;
    showSlide(nextIndex, 'next');
  });

  prevBtn.addEventListener('click', () => {
    let prevIndex = (current - 1 + slides.length) % slides.length;
    showSlide(prevIndex, 'prev');
  });

  // Auto-slide every 5 seconds
  setInterval(() => {
    let nextIndex = (current + 1) % slides.length;
    showSlide(nextIndex, 'next');
  }, 5000);
});

