<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Our Story - Purple Panda Bakery & Café</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Outfit:wght@400;600;800&display=swap" rel="stylesheet">
    <?php if(!empty($data['vite_css'])) echo '<link rel="stylesheet" href="'.$data['vite_css'].'">'; ?>
  </head>
  <body class="bg-cream text-chocolate font-sans">
    
    <!-- Navigation (Shared) -->
    <nav class="fixed w-full z-50 transition-all duration-300 bg-white/80 backdrop-blur-md shadow-sm" id="navbar">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20 px-6">
          <a href="<?= BASE_URL ?>" class="flex-shrink-0 flex items-center gap-3 cursor-pointer">
            <img class="h-10 w-10 object-cover rounded-full shadow-lg" src="<?= BASE_URL ?>images/panda_waving.png" alt="Purple Panda Logo">
            <span class="font-display font-bold text-2xl text-primary">Purple Panda</span>
          </a>
          <div class="hidden md:flex space-x-8 items-center">
            <a href="<?= BASE_URL ?>" class="text-chocolate hover:text-primary transition font-medium">Home</a>
            <a href="<?= BASE_URL ?>menu" class="text-chocolate hover:text-primary transition font-medium">Menu</a>
            <a href="<?= BASE_URL ?>about" class="text-primary font-bold">Our Story</a>
            <button class="bg-primary text-white px-6 py-2 rounded-full font-medium hover:bg-lavender transition shadow-glow hover:shadow-lg hover-scale">
              Order Online
            </button>
          </div>
        </div>
      </div>
    </nav>

    <!-- Header Section -->
    <header class="pt-32 pb-24 sky-bg relative overflow-hidden">
      <div class="max-w-7xl mx-auto px-4 text-center relative z-10">
        <h1 class="text-5xl font-display font-extrabold text-white mb-6 animate-float">The Purple Panda Journey</h1>
        <p class="text-xl text-white/90 max-w-2xl mx-auto leading-relaxed">
          It all started with a simple dream: to bake the world a happier place, one cupcake at a time.
        </p>
      </div>
      <!-- Custom SVG Wave -->
      <div class="absolute bottom-0 left-0 w-full overflow-hidden leading-none z-20">
        <svg class="relative block w-full h-[60px]" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
            <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V120H0V95.8C59.71,118.08,130.83,119.93,191.13,109.9Z" fill="#FFF8F0"></path>
        </svg>
      </div>
    </header>

    <!-- Story Timeline -->
    <section class="py-20 bg-cream" id="story-timeline">
      <div class="max-w-4xl mx-auto px-4">
        
        <div class="relative border-l-4 border-primary/30 pl-8 ml-4 md:ml-0 md:pl-0 md:border-l-0 md:border-t-0 space-y-16">
          
          <!-- Timeline Item 1 -->
          <div class="timeline-item relative md:flex md:justify-between md:items-center w-full">
             <div class="hidden md:block w-5/12 text-right pr-8">
                <h3 class="font-display font-bold text-2xl text-primary">2020: The First Bake</h3>
                <p class="text-chocolate/80 mt-2">In a small kitchen, our founder created the signature Purple Velvet Cupcake. The magic had begun.</p>
             </div>
             <div class="absolute -left-[41px] top-0 md:left-1/2 md:-translate-x-1/2 md:top-1/2 md:-translate-y-1/2 w-8 h-8 rounded-full bg-gold border-4 border-cream shadow-md z-10"></div>
             <div class="md:w-5/12 md:pl-8 text-left">
                <div class="md:hidden">
                   <h3 class="font-display font-bold text-xl text-primary">2020: The First Bake</h3>
                   <p class="text-chocolate/80 mt-2">In a small kitchen, our founder created the signature Purple Velvet Cupcake.</p>
                </div>
                <img src="<?= BASE_URL ?>images/panda_cupcake.png" alt="First Bake" class="rounded-3xl shadow-lg hover-scale mt-4 md:mt-0 max-w-[200px] bg-pink/20">
             </div>
          </div>

          <!-- Timeline Item 2 -->
          <div class="timeline-item relative md:flex md:justify-between md:items-center w-full">
             <div class="md:w-5/12 text-right md:pr-8">
                <div class="md:hidden">
                   <h3 class="font-display font-bold text-xl text-primary">2022: Panda Meets Coffee</h3>
                   <p class="text-chocolate/80 mt-2">We opened our first physical café and introduced premium artisanal coffee to pair with our bakes.</p>
                </div>
                <img src="<?= BASE_URL ?>images/pastries.png" alt="Café Opening" class="rounded-3xl shadow-lg hover-scale mt-4 md:mt-0 max-w-[200px] ml-auto bg-blue-50">
             </div>
             <div class="absolute -left-[41px] top-0 md:left-1/2 md:-translate-x-1/2 md:top-1/2 md:-translate-y-1/2 w-8 h-8 rounded-full bg-pink border-4 border-cream shadow-md z-10"></div>
             <div class="hidden md:block w-5/12 pl-8 text-left">
                <h3 class="font-display font-bold text-2xl text-primary">2022: Panda Meets Coffee</h3>
                <p class="text-chocolate/80 mt-2">We opened our first physical café and introduced premium artisanal coffee to pair with our magical bakes.</p>
             </div>
          </div>

        </div>
      </div>
    </section>

    <!-- Statistics Section -->
    <section class="py-20 bg-white" id="statistics">
       <div class="max-w-7xl mx-auto px-4">
         <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            <div class="glass p-6 bg-lavender/10 border-none shadow-sm hover:shadow-lg transition">
               <h4 class="text-4xl md:text-5xl font-display font-bold text-primary mb-2 stat-number" data-target="15000">0</h4>
               <p class="text-chocolate/70 font-medium">Cakes Served</p>
            </div>
            <div class="glass p-6 bg-pink/10 border-none shadow-sm hover:shadow-lg transition">
               <h4 class="text-4xl md:text-5xl font-display font-bold text-primary mb-2 stat-number" data-target="50000">0</h4>
               <p class="text-chocolate/70 font-medium">Happy Customers</p>
            </div>
            <div class="glass p-6 bg-amber-50 border-none shadow-sm hover:shadow-lg transition">
               <h4 class="text-4xl md:text-5xl font-display font-bold text-primary mb-2 stat-number" data-target="120000">0</h4>
               <p class="text-chocolate/70 font-medium">Coffee Cups</p>
            </div>
            <div class="glass p-6 bg-green-50 border-none shadow-sm hover:shadow-lg transition">
               <h4 class="text-4xl md:text-5xl font-display font-bold text-primary mb-2 stat-number" data-target="500">0</h4>
               <p class="text-chocolate/70 font-medium">Daily Fresh Bakes</p>
            </div>
         </div>
       </div>
    </section>

    <!-- Call to Action -->
    <section class="py-24 sky-bg relative text-center text-white overflow-hidden">
        <img src="<?= BASE_URL ?>images/panda_waving.png" class="mx-auto w-48 mb-8 animate-float drop-shadow-2xl" alt="Panda Waving">
        <h2 class="text-4xl font-display font-bold mb-6">Be Part of Our Story</h2>
        <button class="bg-gold text-chocolate px-10 py-4 rounded-full font-bold text-xl hover-scale shadow-lg">Visit Us Today</button>
    </section>

    <?php if(!empty($data['vite_js'])) echo '<script type="module" src="'.$data['vite_js'].'"></script>'; ?>
  </body>
</html>
