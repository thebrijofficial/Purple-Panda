<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panda Catcher - Purple Panda</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Outfit:wght@400;600;800&display=swap" rel="stylesheet">
    <?php if(!empty($data['vite_css'])) echo '<link rel="stylesheet" href="'.$data['vite_css'].'">'; ?>
</head>
<body class="bg-cream text-chocolate font-sans overflow-hidden">
    
    <nav class="absolute w-full z-50 p-6 flex justify-between items-center">
        <a href="<?= BASE_URL ?>" class="bg-white/50 backdrop-blur-md px-6 py-2 rounded-full font-bold text-primary shadow-sm hover-scale">← Back to Bakery</a>
        <div class="glass px-6 py-2">
            <span class="font-display font-bold text-xl">Score: <span id="game-score" class="text-primary">0</span></span>
        </div>
    </nav>

    <div id="panda-game" class="relative w-full h-screen sky-bg">
        <!-- Game Area -->
        <div id="game-area" class="absolute inset-0 overflow-hidden cursor-none">
            
            <!-- Player (Panda) -->
            <div id="player" class="absolute bottom-10 left-1/2 transform -translate-x-1/2 w-32 h-32 z-20 pointer-events-none transition-transform duration-75">
                <img src="<?= BASE_URL ?>../public/images/panda_waving.png" alt="Player" class="w-full h-full object-contain drop-shadow-xl">
            </div>

            <!-- Start Screen -->
            <div id="start-screen" class="absolute inset-0 flex flex-col items-center justify-center bg-black/40 backdrop-blur-sm z-30 text-white">
                <h1 class="text-6xl font-display font-extrabold mb-4 text-gold glow">Cupcake Catcher</h1>
                <p class="text-xl mb-8">Catch the cupcakes to earn Loyalty Points! Avoid the burnt cookies.</p>
                <button id="start-btn" class="bg-primary text-white px-10 py-4 rounded-full font-bold text-2xl hover-scale shadow-glass">Play Now</button>
            </div>

        </div>
    </div>

    <?php if(!empty($data['vite_js'])) echo '<script type="module" src="'.$data['vite_js'].'"></script>'; ?>
</body>
</html>
