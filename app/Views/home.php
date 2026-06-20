<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <link rel="icon" type="image/svg+xml" href="/vite.svg" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Purple Panda Bakery & Café</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Outfit:wght@400;600;800&display=swap" rel="stylesheet">
    <?php if(!empty($data['vite_css'])) echo '<link rel="stylesheet" href="'.$data['vite_css'].'">'; ?>
  </head>
  <body class="bg-cream text-chocolate font-sans">
    
    <!-- Navigation -->
    <nav class="fixed w-full z-50 transition-all duration-300" id="navbar">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20 glass mt-4 px-6 rounded-full">
          <div class="flex-shrink-0 flex items-center gap-3 cursor-pointer">
            <img class="h-10 w-10 object-cover rounded-full shadow-lg" src="<?= BASE_URL ?>images/panda_waving.png" alt="Purple Panda Logo">
            <span class="font-display font-bold text-2xl text-primary">Purple Panda</span>
          </div>
          <div class="hidden md:flex space-x-8 items-center">
            <a href="<?= BASE_URL ?>" class="text-chocolate hover:text-primary transition font-medium">Home</a>
            <a href="<?= BASE_URL ?>menu" class="text-chocolate hover:text-primary transition font-medium">Menu</a>
            <a href="<?= BASE_URL ?>about" class="text-chocolate hover:text-primary transition font-medium">Our Story</a>
            <a href="#gallery" class="text-chocolate hover:text-primary transition font-medium">Gallery</a>
            <button class="bg-primary text-white px-6 py-2 rounded-full font-medium hover:bg-lavender transition shadow-glow hover:shadow-lg hover-scale">
              Order Online
            </button>
          </div>
        </div>
      </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative min-h-screen flex items-center justify-center pt-24 sky-bg overflow-hidden" id="hero">
      <!-- Decorative Floating Pastries Background -->
      <div class="absolute inset-0 z-0 opacity-40 pointer-events-none" id="parallax-bg">
         <img src="<?= BASE_URL ?>images/pastries.png" class="absolute top-10 left-10 w-32 animate-float blur-[2px]" alt="">
         <img src="<?= BASE_URL ?>images/pastries.png" class="absolute bottom-20 right-20 w-48 animate-float-delayed blur-[1px]" alt="">
         <img src="<?= BASE_URL ?>images/pastries.png" class="absolute top-1/3 right-1/4 w-24 animate-float blur-[3px]" alt="">
      </div>

      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 w-full">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
          
          <!-- Text Content -->
          <div class="text-center lg:text-left">
            <h1 class="text-5xl md:text-7xl font-display font-extrabold text-white leading-tight mb-6" id="hero-title">
              Freshly Baked <br/> <span class="text-gold glow">Happiness</span> <br/> Every Day
            </h1>
            <p class="mt-4 text-xl md:text-2xl text-white/90 mb-8 max-w-2xl mx-auto lg:mx-0 font-light" id="hero-subtitle">
              Artisan pastries, handcrafted desserts, premium coffee and unforgettable moments.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start" id="hero-buttons">
              <button class="bg-gold text-chocolate px-8 py-4 rounded-full font-bold text-lg hover-scale shadow-lg">
                Order Online
              </button>
              <button class="glass text-white px-8 py-4 rounded-full font-bold text-lg hover-scale shadow-lg">
                View Menu
              </button>
            </div>
          </div>

          <!-- Mascot Graphic -->
          <div class="relative flex justify-center items-center" id="hero-mascot">
            <div class="absolute w-96 h-96 bg-white/10 rounded-full blur-3xl animate-pulse"></div>
            <img src="<?= BASE_URL ?>images/panda_waving.png" alt="Waving Panda Baker" class="w-full max-w-md relative z-10 animate-float drop-shadow-2xl">
          </div>
        </div>
      </div>

      <!-- Custom SVG Wave Divider -->
      <div class="absolute bottom-0 left-0 w-full overflow-hidden leading-none z-20">
        <svg class="relative block w-full h-[100px]" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
            <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V120H0V95.8C59.71,118.08,130.83,119.93,191.13,109.9Z" fill="#FFF8F0"></path>
        </svg>
      </div>
    </section>

    <!-- Features / Highlights Section -->
    <section class="py-24 bg-cream relative z-10" id="features">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="features-header text-center mb-16">
          <h2 class="text-4xl font-display font-bold text-primary mb-4">Baked with Love, Served with Joy</h2>
          <p class="text-lg text-chocolate/80">Every bite makes you smile. Panda approved delights.</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
          <!-- Feature 1 -->
          <div class="feature-card">
            <div class="glass p-8 text-center hover-scale flex flex-col items-center bg-white/50 border-primary/20 h-full">
              <div class="w-20 h-20 bg-lavender rounded-full flex items-center justify-center mb-6 shadow-md text-3xl">
                <img src="<?= BASE_URL ?>images/pastries.png" class="w-12 h-12" alt="Pastry">
              </div>
              <h3 class="text-2xl font-display font-bold text-primary mb-3">Artisan Pastries</h3>
              <p class="text-chocolate/80">Handcrafted daily using the finest ingredients for a taste of pure magic.</p>
            </div>
          </div>
          <!-- Feature 2 -->
          <div class="feature-card">
            <div class="glass p-8 text-center hover-scale flex flex-col items-center bg-white/50 border-primary/20 h-full">
              <div class="w-20 h-20 bg-pink rounded-full flex items-center justify-center mb-6 shadow-md text-3xl">
                <img src="<?= BASE_URL ?>images/panda_cupcake.png" class="w-12 h-12" alt="Coffee">
              </div>
              <h3 class="text-2xl font-display font-bold text-primary mb-3">Premium Coffee</h3>
              <p class="text-chocolate/80">Rich, aromatic blends sourced from the best farms around the world.</p>
            </div>
          </div>
          <!-- Feature 3 -->
          <div class="feature-card">
            <div class="glass p-8 text-center hover-scale flex flex-col items-center bg-white/50 border-primary/20 h-full">
              <div class="w-20 h-20 bg-gold rounded-full flex items-center justify-center mb-6 shadow-md text-3xl">
                <img src="<?= BASE_URL ?>images/panda_waving.png" class="w-12 h-12" alt="Panda">
              </div>
              <h3 class="text-2xl font-display font-bold text-primary mb-3">Panda Rewards</h3>
              <p class="text-chocolate/80">Join our club to earn points, birthday gifts, and exclusive magical treats.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Statistics -->
    <section class="py-20 bg-white" id="statistics">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
          <div>
            <div class="text-4xl font-display font-bold text-primary mb-2 stat-number" data-target="5000">0</div>
            <p class="text-gray-500 font-medium">Happy Customers</p>
          </div>
          <div>
            <div class="text-4xl font-display font-bold text-pink mb-2 stat-number" data-target="50">0</div>
            <p class="text-gray-500 font-medium">Pastry Varieties</p>
          </div>
          <div>
            <div class="text-4xl font-display font-bold text-gold mb-2 stat-number" data-target="15">0</div>
            <p class="text-gray-500 font-medium">Expert Bakers</p>
          </div>
          <div>
            <div class="text-4xl font-display font-bold text-lavender mb-2 stat-number" data-target="5">0</div>
            <p class="text-gray-500 font-medium">Years of Magic</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Bestsellers -->
    <section class="py-24 bg-cream overflow-hidden relative">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-12 text-center">
        <h2 class="text-4xl font-display font-bold text-primary mb-4">Panda's Favorites</h2>
        <p class="text-lg text-chocolate/80">Swipe to discover our most loved treats.</p>
      </div>
      <div class="swiper mySwiper max-w-7xl mx-auto px-4 pb-16 pt-8 cursor-grab">
        <div class="swiper-wrapper">
          <div class="swiper-slide bg-white rounded-[2rem] p-8 shadow-[0_10px_40px_rgba(123,44,191,0.08)] border border-pink/20 hover-scale text-center">
            <div class="h-48 flex items-center justify-center mb-6">
               <img src="<?= BASE_URL ?>images/panda_cupcake.png" class="max-h-full object-contain drop-shadow-xl hover:rotate-6 transition-transform">
            </div>
            <h3 class="text-2xl font-display font-bold text-primary mb-2">Purple Velvet</h3>
            <p class="text-chocolate/60 text-sm font-medium">Our signature creamy delight.</p>
          </div>
          <div class="swiper-slide bg-white rounded-[2rem] p-8 shadow-[0_10px_40px_rgba(123,44,191,0.08)] border border-blue-100 hover-scale text-center">
            <div class="h-48 flex items-center justify-center mb-6">
               <img src="<?= BASE_URL ?>images/pastries.png" class="max-h-full object-contain drop-shadow-xl hover:-rotate-6 transition-transform">
            </div>
            <h3 class="text-2xl font-display font-bold text-primary mb-2">Cloud Macarons</h3>
            <p class="text-chocolate/60 text-sm font-medium">Light as a cloud, sweet as a dream.</p>
          </div>
          <div class="swiper-slide bg-white rounded-[2rem] p-8 shadow-[0_10px_40px_rgba(123,44,191,0.08)] border border-lavender/30 hover-scale text-center">
            <div class="h-48 flex items-center justify-center mb-6">
               <img src="<?= BASE_URL ?>images/panda_cupcake.png" class="max-h-full object-contain drop-shadow-xl hover:scale-110 transition-transform">
            </div>
            <h3 class="text-2xl font-display font-bold text-primary mb-2">Panda Donut</h3>
            <p class="text-chocolate/60 text-sm font-medium">Glazed with panda approval.</p>
          </div>
          <div class="swiper-slide bg-white rounded-[2rem] p-8 shadow-[0_10px_40px_rgba(123,44,191,0.08)] border border-gold/30 hover-scale text-center">
            <div class="h-48 flex items-center justify-center mb-6">
               <img src="<?= BASE_URL ?>images/pastries.png" class="max-h-full object-contain drop-shadow-xl hover:rotate-3 transition-transform">
            </div>
            <h3 class="text-2xl font-display font-bold text-primary mb-2">Magic Croissant</h3>
            <p class="text-chocolate/60 text-sm font-medium">Flaky, buttery, magical.</p>
          </div>
        </div>
        <div class="swiper-pagination mt-8 relative"></div>
      </div>
    </section>

    <!-- Footer -->
    <footer class="bg-primary text-white pt-16 pb-8 border-t border-white/10">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-12">
          <div>
            <div class="flex items-center gap-3 mb-6">
              <img src="<?= BASE_URL ?>images/panda_waving.png" class="w-10 h-10 bg-white rounded-full">
              <span class="font-display font-bold text-2xl">Purple Panda</span>
            </div>
            <p class="text-white/80">Baked with Love, Served with Joy. Your daily dose of magic.</p>
          </div>
          <div>
            <h4 class="font-bold text-lg mb-4 text-gold">Quick Links</h4>
            <ul class="space-y-2 text-white/80">
              <li><a href="<?= BASE_URL ?>" class="hover:text-gold transition">Home</a></li>
              <li><a href="<?= BASE_URL ?>menu" class="hover:text-gold transition">Menu</a></li>
              <li><a href="<?= BASE_URL ?>about" class="hover:text-gold transition">Our Story</a></li>
            </ul>
          </div>
          <div>
            <h4 class="font-bold text-lg mb-4 text-pink">Opening Hours</h4>
            <ul class="space-y-2 text-white/80">
              <li>Mon - Fri: 7am - 8pm</li>
              <li>Saturday: 8am - 9pm</li>
              <li>Sunday: 8am - 6pm</li>
            </ul>
          </div>
          <div>
            <h4 class="font-bold text-lg mb-4 text-lavender">Follow Us</h4>
            <div class="flex gap-4">
              <a href="#" class="w-10 h-10 bg-white/10 rounded-full flex items-center justify-center hover:bg-gold hover:text-chocolate transition font-bold">IG</a>
              <a href="#" class="w-10 h-10 bg-white/10 rounded-full flex items-center justify-center hover:bg-gold hover:text-chocolate transition font-bold">FB</a>
              <a href="#" class="w-10 h-10 bg-white/10 rounded-full flex items-center justify-center hover:bg-gold hover:text-chocolate transition font-bold">TW</a>
            </div>
          </div>
        </div>
        <div class="text-center text-white/60 text-sm border-t border-white/20 pt-8">
          &copy; 2026 Purple Panda Bakery. All rights reserved.
        </div>
      </div>
    </footer>

    <?php if(!empty($data['vite_js'])) echo '<script type="module" src="'.$data['vite_js'].'"></script>'; ?>
  </body>
</html>
