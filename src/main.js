import './style.css'
import gsap from 'gsap'
import { ScrollTrigger } from 'gsap/ScrollTrigger'
import Swiper from 'swiper'
import { Navigation, Pagination, Autoplay } from 'swiper/modules'
import 'swiper/css'
import 'swiper/css/navigation'
import 'swiper/css/pagination'

gsap.registerPlugin(ScrollTrigger)

document.addEventListener('DOMContentLoaded', () => {
  
  // Hero Animations
  const heroTitle = document.getElementById('hero-title');
  if(heroTitle) {
    const tl = gsap.timeline();
    tl.from('#navbar', { y: -100, opacity: 0, duration: 1, ease: 'power3.out' })
      .from('#hero-title', { y: 50, opacity: 0, duration: 1, ease: 'power3.out' }, '-=0.5')
      .from('#hero-subtitle', { y: 30, opacity: 0, duration: 0.8, ease: 'power3.out' }, '-=0.6')
      .from('#hero-buttons button', { y: 20, opacity: 0, duration: 0.5, stagger: 0.2, ease: 'power2.out' }, '-=0.4')
      .from('#hero-mascot', { x: 100, opacity: 0, duration: 1.2, ease: 'elastic.out(1, 0.5)' }, '-=1');
  }

  // Interactive Mascot (Eyes/Wave)
  const mascot = document.querySelector('#hero-mascot img');
  if(mascot) {
    mascot.addEventListener('mouseenter', () => {
      gsap.to(mascot, { scale: 1.1, rotation: 5, duration: 0.3, ease: 'power1.inOut' });
    });
    mascot.addEventListener('mouseleave', () => {
      gsap.to(mascot, { scale: 1, rotation: 0, duration: 0.5, ease: 'power1.inOut' });
    });
  }

  // Parallax background floating items
  gsap.to('#parallax-bg img', {
    yPercent: 50,
    ease: "none",
    scrollTrigger: {
      trigger: "#hero",
      start: "top top",
      end: "bottom top",
      scrub: true
    }
  });

  // Features Scroll Animations
  gsap.from('#features .features-header', {
    scrollTrigger: {
      trigger: '#features',
      start: 'top 80%',
    },
    y: 50,
    opacity: 0,
    duration: 1,
    ease: 'power3.out'
  });

  gsap.from('#features .feature-card', {
    scrollTrigger: {
      trigger: '#features',
      start: 'top 70%',
    },
    y: 50,
    opacity: 0,
    duration: 0.8,
    stagger: 0.2,
    ease: 'power3.out'
  });

  // Menu Page Animations & Swiper
  if(document.querySelector('.mySwiper')) {
    new Swiper('.mySwiper', {
      modules: [Navigation, Pagination, Autoplay],
      slidesPerView: 1,
      spaceBetween: 20,
      breakpoints: {
        640: { slidesPerView: 2 },
        1024: { slidesPerView: 3 },
      },
      autoplay: {
        delay: 3000,
        disableOnInteraction: false,
      },
      loop: true,
    });
  }

  // Animate Menu Grid Items on scroll
  if(document.getElementById('menu-grid')) {
    gsap.from('#menu-grid > div', {
      scrollTrigger: {
        trigger: '#menu-grid',
        start: 'top 80%',
      },
      y: 40,
      opacity: 0,
      duration: 0.6,
      stagger: 0.1,
      ease: 'back.out(1.5)'
    });
  }

  // About Page Animations
  if(document.getElementById('story-timeline')) {
    gsap.from('.timeline-item', {
      scrollTrigger: {
        trigger: '#story-timeline',
        start: 'top 70%',
      },
      x: (index) => index % 2 === 0 ? -50 : 50,
      opacity: 0,
      duration: 0.8,
      stagger: 0.3,
      ease: 'power3.out'
    });
  }

  // Number Counter Animation
  const stats = document.querySelectorAll('.stat-number');
  if(stats.length > 0) {
    stats.forEach(stat => {
      const target = parseInt(stat.getAttribute('data-target'));
      let obj = { val: 0 };
      gsap.to(obj, {
        scrollTrigger: {
          trigger: '#statistics',
          start: 'top 80%',
        },
        val: target,
        duration: 2,
        onUpdate: function() {
          stat.innerHTML = Math.ceil(obj.val).toLocaleString();
        }
      });
    });
  }

  // --- E-Commerce Cart Logic (MVP) ---
  let cartCount = 0;
  // Simple check for Add to Cart buttons
  document.querySelectorAll('button').forEach(btn => {
      if(btn.innerText.includes('+')) {
          btn.addEventListener('click', (e) => {
              cartCount++;
              const cartIndicator = document.querySelector('nav button');
              if(cartIndicator && cartIndicator.innerText.includes('Cart')) {
                  cartIndicator.innerText = `Cart (${cartCount})`;
                  gsap.fromTo(cartIndicator, {scale: 1.2}, {scale: 1, duration: 0.3, ease: 'back.out(2)'});
              }
              // Floating +1 animation
              const plusOne = document.createElement('div');
              plusOne.innerText = '+1';
              plusOne.className = 'absolute text-gold font-bold text-xl pointer-events-none z-50';
              plusOne.style.left = e.clientX + 'px';
              plusOne.style.top = e.clientY + 'px';
              document.body.appendChild(plusOne);
              gsap.to(plusOne, { y: -50, opacity: 0, duration: 1, onComplete: () => plusOne.remove() });
          });
      }
  });

  // --- Panda Catcher Game Logic ---
  const gameArea = document.getElementById('game-area');
  if(gameArea) {
      const player = document.getElementById('player');
      const startBtn = document.getElementById('start-btn');
      const startScreen = document.getElementById('start-screen');
      const scoreEl = document.getElementById('game-score');
      
      let gameActive = false;
      let score = 0;
      let playerX = window.innerWidth / 2;

      // Mouse Move Tracking
      gameArea.addEventListener('mousemove', (e) => {
          if(gameActive) {
              playerX = e.clientX;
              player.style.left = playerX + 'px';
          }
      });

      function spawnCupcake() {
          if(!gameActive) return;
          const cupcake = document.createElement('div');
          cupcake.className = 'absolute w-12 h-12 z-10';
          cupcake.innerHTML = '<img src="/Purple Panda/public/images/pastries.png" class="w-full h-full object-contain" />';
          cupcake.style.left = Math.random() * (window.innerWidth - 50) + 'px';
          cupcake.style.top = '-50px';
          gameArea.appendChild(cupcake);

          gsap.to(cupcake, {
              top: window.innerHeight + 50,
              duration: Math.random() * 2 + 2,
              ease: 'none',
              onUpdate: function() {
                  // Collision detection
                  const cRect = cupcake.getBoundingClientRect();
                  const pRect = player.getBoundingClientRect();
                  if (
                      cRect.bottom > pRect.top &&
                      cRect.top < pRect.bottom &&
                      cRect.right > pRect.left &&
                      cRect.left < pRect.right
                  ) {
                      score += 10;
                      scoreEl.innerText = score;
                      gsap.fromTo(scoreEl, {scale: 1.5}, {scale: 1, duration: 0.3});
                      cupcake.remove();
                      this.kill();
                  }
              },
              onComplete: () => cupcake.remove()
          });

          setTimeout(spawnCupcake, Math.random() * 1000 + 500);
      }

      startBtn.addEventListener('click', () => {
          gsap.to(startScreen, {opacity: 0, duration: 0.5, onComplete: () => {
              startScreen.style.display = 'none';
              gameActive = true;
              spawnCupcake();
          }});
      });
  }

});
