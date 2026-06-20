<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Menu - Purple Panda Bakery & Café</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Outfit:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <?php if(!empty($data['vite_css'])) echo '<link rel="stylesheet" href="'.$data['vite_css'].'">'; ?>
  </head>
  <body class="bg-cream text-chocolate font-sans">
    
    <!-- Navigation (Shared) -->
    <nav class="fixed w-full z-50 transition-all duration-300 bg-white/80 backdrop-blur-md shadow-sm" id="navbar">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20 px-6">
          <a href="<?= BASE_URL ?>" class="flex-shrink-0 flex items-center gap-3 cursor-pointer">
            <img class="h-10 w-10 object-cover rounded-full shadow-lg" src="<?= BASE_URL ?>images/panda_cupcake.png" alt="Purple Panda Logo">
            <span class="font-display font-bold text-2xl text-primary">Purple Panda</span>
          </a>
          <div class="hidden md:flex space-x-8 items-center">
            <a href="<?= BASE_URL ?>" class="text-chocolate hover:text-primary transition font-medium">Home</a>
            <a href="<?= BASE_URL ?>menu" class="text-primary font-bold">Menu</a>
            <a href="<?= BASE_URL ?>about" class="text-chocolate hover:text-primary transition font-medium">Our Story</a>
            <button class="bg-primary text-white px-6 py-2 rounded-full font-medium hover:bg-lavender transition shadow-glow hover:shadow-lg hover-scale">
              Cart (0)
            </button>
          </div>
        </div>
      </div>
    </nav>

    <!-- Menu Header -->
    <header class="pt-32 pb-16 sky-bg relative overflow-hidden">
      <div class="max-w-7xl mx-auto px-4 text-center relative z-10">
        <h1 class="text-5xl font-display font-extrabold text-white mb-4 animate-float">Our Magical Menu</h1>
        <p class="text-xl text-white/90">Find your next sweet obsession.</p>
      </div>
      <!-- SVG Wave -->
      <div class="absolute bottom-0 left-0 w-full overflow-hidden leading-none z-20">
        <svg class="relative block w-full h-[60px]" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
            <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V120H0V95.8C59.71,118.08,130.83,119.93,191.13,109.9Z" fill="#FFF8F0"></path>
        </svg>
      </div>
    </header>

    <!-- Categories Filter & Search -->
    <section class="py-8 bg-cream">
      <div class="max-w-7xl mx-auto px-4 flex flex-col md:flex-row justify-between items-center gap-4">
        <div class="flex gap-4 overflow-x-auto pb-4 w-full md:w-auto scrollbar-hide" id="category-filters">
          <button class="px-6 py-2 rounded-full bg-primary text-white font-medium whitespace-nowrap shadow-md">All</button>
          <button class="px-6 py-2 rounded-full bg-white text-chocolate hover:bg-pastel transition font-medium whitespace-nowrap shadow-sm">Cakes</button>
          <button class="px-6 py-2 rounded-full bg-white text-chocolate hover:bg-pastel transition font-medium whitespace-nowrap shadow-sm">Pastries</button>
          <button class="px-6 py-2 rounded-full bg-white text-chocolate hover:bg-pastel transition font-medium whitespace-nowrap shadow-sm">Coffee</button>
          <button class="px-6 py-2 rounded-full bg-white text-chocolate hover:bg-pastel transition font-medium whitespace-nowrap shadow-sm">Drinks</button>
        </div>
        <div class="relative w-full md:w-64">
          <input type="text" placeholder="Search menu..." class="w-full px-4 py-2 rounded-full border border-gray-200 focus:outline-none focus:border-primary shadow-sm">
        </div>
      </div>
    </section>

    <!-- Menu Items Grid -->
    <section class="pb-24 bg-cream">
      <div class="max-w-7xl mx-auto px-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8" id="menu-grid">
          
          <!-- Product Card -->
          <div class="bg-white rounded-3xl p-4 shadow-sm hover:shadow-xl transition-shadow hover-scale group relative">
            <div class="absolute top-4 left-4 bg-gold text-white text-xs font-bold px-2 py-1 rounded-full z-10">Bestseller</div>
            <div class="h-48 w-full bg-pink/20 rounded-2xl mb-4 overflow-hidden flex items-center justify-center relative">
               <img src="<?= BASE_URL ?>images/panda_cupcake.png" alt="Purple Velvet Cupcake" class="h-32 object-contain group-hover:scale-110 transition duration-300">
            </div>
            <h3 class="font-display font-bold text-lg text-primary mb-1">Purple Velvet Cupcake</h3>
            <p class="text-sm text-gray-500 mb-3">250 kcal • Soft & Fluffy</p>
            <div class="flex justify-between items-center">
              <span class="font-bold text-lg">$4.50</span>
              <button class="bg-primary text-white w-10 h-10 rounded-full flex items-center justify-center hover:bg-lavender transition shadow-md group-hover:animate-bounce">
                +
              </button>
            </div>
          </div>

          <!-- Product Card 2 -->
          <div class="bg-white rounded-3xl p-4 shadow-sm hover:shadow-xl transition-shadow hover-scale group">
            <div class="h-48 w-full bg-blue-50 rounded-2xl mb-4 overflow-hidden flex items-center justify-center">
               <img src="<?= BASE_URL ?>images/pastries.png" alt="Cloud Macarons" class="h-32 object-contain group-hover:scale-110 transition duration-300">
            </div>
            <h3 class="font-display font-bold text-lg text-primary mb-1">Cloud Macarons (6)</h3>
            <p class="text-sm text-gray-500 mb-3">300 kcal • Assorted flavors</p>
            <div class="flex justify-between items-center">
              <span class="font-bold text-lg">$12.00</span>
              <button class="bg-primary text-white w-10 h-10 rounded-full flex items-center justify-center hover:bg-lavender transition shadow-md">
                +
              </button>
            </div>
          </div>

           <!-- Product Card 3 -->
           <div class="bg-white rounded-3xl p-4 shadow-sm hover:shadow-xl transition-shadow hover-scale group">
            <div class="h-48 w-full bg-amber-50 rounded-2xl mb-4 overflow-hidden flex items-center justify-center">
               <div class="text-6xl">☕</div>
            </div>
            <h3 class="font-display font-bold text-lg text-primary mb-1">Panda Magic Latte</h3>
            <p class="text-sm text-gray-500 mb-3">150 kcal • Signature blend</p>
            <div class="flex justify-between items-center">
              <span class="font-bold text-lg">$5.50</span>
              <button class="bg-primary text-white w-10 h-10 rounded-full flex items-center justify-center hover:bg-lavender transition shadow-md">
                +
              </button>
            </div>
          </div>

           <!-- Product Card 4 -->
           <div class="bg-white rounded-3xl p-4 shadow-sm hover:shadow-xl transition-shadow hover-scale group relative">
            <div class="absolute top-4 left-4 bg-primary text-white text-xs font-bold px-2 py-1 rounded-full z-10">New</div>
            <div class="h-48 w-full bg-green-50 rounded-2xl mb-4 overflow-hidden flex items-center justify-center">
               <div class="text-6xl">🍵</div>
            </div>
            <h3 class="font-display font-bold text-lg text-primary mb-1">Matcha Dream Roll</h3>
            <p class="text-sm text-gray-500 mb-3">280 kcal • Japanese Matcha</p>
            <div class="flex justify-between items-center">
              <span class="font-bold text-lg">$6.50</span>
              <button class="bg-primary text-white w-10 h-10 rounded-full flex items-center justify-center hover:bg-lavender transition shadow-md">
                +
              </button>
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- Bestseller Swiper Section -->
    <section class="py-16 bg-white overflow-hidden">
       <div class="max-w-7xl mx-auto px-4">
         <h2 class="text-3xl font-display font-bold text-primary mb-8 text-center">Featured Delights</h2>
         <div class="swiper mySwiper">
            <div class="swiper-wrapper">
              <div class="swiper-slide bg-cream p-8 rounded-3xl text-center">
                 <h3 class="font-display font-bold text-xl text-primary">Golden Croissant</h3>
                 <p class="text-gray-500">Flaky perfection.</p>
              </div>
              <div class="swiper-slide bg-pink/20 p-8 rounded-3xl text-center">
                 <h3 class="font-display font-bold text-xl text-primary">Strawberry Tart</h3>
                 <p class="text-gray-500">Fresh and sweet.</p>
              </div>
              <div class="swiper-slide bg-amber-50 p-8 rounded-3xl text-center">
                 <h3 class="font-display font-bold text-xl text-primary">Classic Donut</h3>
                 <p class="text-gray-500">Glazed magic.</p>
              </div>
              <div class="swiper-slide bg-blue-50 p-8 rounded-3xl text-center">
                 <h3 class="font-display font-bold text-xl text-primary">Blueberry Muffin</h3>
                 <p class="text-gray-500">Bursting with flavor.</p>
              </div>
            </div>
         </div>
       </div>
    </section>

    <?php if(!empty($data['vite_js'])) echo '<script type="module" src="'.$data['vite_js'].'"></script>'; ?>
  </body>
</html>
