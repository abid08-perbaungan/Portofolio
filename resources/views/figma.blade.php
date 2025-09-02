<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Figma Portfolio</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root {
      --primary: #6366f1;
      --primary-dark: #4f46e5;
      --dark: #0f172a;
      --darker: #020617;
    }
    
    body {
      background-color: var(--darker);
      color: #e2e8f0;
      font-family: 'Inter', sans-serif;
      overflow-x: hidden;
    }
    
    /* Smooth scrolling */
    html {
      scroll-behavior: smooth;
    }
    
    /* Custom scrollbar */
    ::-webkit-scrollbar {
      width: 10px;
    }
    ::-webkit-scrollbar-track {
      background: var(--darker);
    }
    ::-webkit-scrollbar-thumb {
      background: var(--primary);
      border-radius: 10px;
    }
    
    /* Animation classes */
    .animate-in {
      animation: fadeIn 0.5s ease-out forwards;
    }
    
    .delay-100 {
      animation-delay: 0.1s;
    }
    
    .delay-200 {
      animation-delay: 0.2s;
    }
    
    .delay-300 {
      animation-delay: 0.3s;
    }
    
    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    
    /* Gallery item hover effect */
    .gallery-item {
      transition: all 0.3s ease;
      transform-origin: center;
    }
    
    .gallery-item:hover {
      transform: scale(1.03);
      box-shadow: 0 10px 25px -5px rgba(99, 102, 241, 0.2);
    }
    
    /* Floating animation for CTA */
    @keyframes float {
      0%, 100% {
        transform: translateY(0);
      }
      50% {
        transform: translateY(-10px);
      }
    }
    
    .floating {
      animation: float 3s ease-in-out infinite;
    }
    
    /* Custom wave divider */
    .wave-divider {
      position: absolute;
      bottom: 0;
      left: 0;
      width: 100%;
      overflow: hidden;
      line-height: 0;
      transform: rotate(180deg);
    }
    
    .wave-divider svg {
      position: relative;
      display: block;
      width: calc(100% + 1.3px);
      height: 50px;
    }
    
    .wave-divider .shape-fill {
      fill: var(--dark);
    }
  </style>
</head>
<body class="relative">
  <!-- Animated background -->
  <div class="fixed inset-0 -z-10 overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-br from-indigo-900/20 to-indigo-950/70"></div>
    <div class="absolute inset-0 bg-[url('https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/1d757671-1a35-41e1-9972-36c4b4e1c323.png')] bg-cover bg-center opacity-5 mix-blend-overlay" 
         alt="Abstract geometric background with subtle grid lines and particles in dark indigo tones"></div>
  </div>
  
  <!-- Hero section -->
  <header class="relative pt-24 pb-32 overflow-hidden">
    <div class="wave-divider">
      <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
        <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" class="shape-fill"></path>
      </svg>
    </div>
    
    <div class="container mx-auto px-6 text-center animate-in">
      <h1 class="text-5xl md:text-6xl font-bold mb-6 bg-clip-text text-transparent bg-gradient-to-r from-indigo-300 to-purple-400">
        My Figma Creations
      </h1>
      <p class="text-xl md:text-2xl text-indigo-200 max-w-3xl mx-auto mb-10 delay-100">
        A collection of my design projects, wireframes, and UI explorations
      </p>
      <div class="flex justify-center gap-4 delay-200">
        <a href="#gallery" class="px-8 py-3 bg-indigo-600 hover:bg-indigo-700 rounded-full font-medium transition-all duration-300 transform hover:scale-105">
          Explore Works
        </a>
        <a href="#contact" class="px-8 py-3 border border-indigo-400 text-indigo-300 hover:bg-indigo-900/30 rounded-full font-medium transition-all duration-300">
          Get in Touch
        </a>
        <!-- Back Button -->
        <button onclick="window.history.back()" class="px-8 py-3 border border-indigo-400 text-indigo-300 hover:bg-indigo-900/30 rounded-full font-medium transition-all duration-300">
          Back
        </button>
      </div>
    </div>
  </header>
  
  <!-- Gallery section -->
  <section id="gallery" class="py-20 px-6">
    <div class="container mx-auto">
      <h2 class="text-3xl md:text-4xl font-bold mb-16 text-center animate-in">
        Featured <span class="text-indigo-400">Projects</span>
      </h2>
      
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <!-- Project 1 -->
        <a href="https://www.figma.com/design/qQ1vyerNBLe2wJfCjdbLiN/ui-?node-id=2002-183&t=HFBfbcLQZh75lIKW-1" target="_blank" 
           class="gallery-item group relative rounded-xl overflow-hidden bg-slate-900/50 backdrop-blur-sm border border-slate-800 hover:border-indigo-500/50 animate-in delay-100">
          <div class="overflow-hidden">
            <img src="{{ asset('images/Home.png') }}" 
                 alt="Modern dashboard UI design with dark theme, data visualization widgets, and clean typography" 
                 class="w-full h-64 object-cover transition-transform duration-500 group-hover:scale-105">
          </div>
          <div class="p-6">
            <h3 class="text-xl font-bold mb-2">Heavy Equipment</h3>
            <p class="text-slate-400">The heavy equipment application is a digital solution to monitor, manage, and optimize the use of heavy machinery efficiently</p>
            <div class="mt-4 flex items-center text-indigo-400">
              <span>View in Figma</span>
              <i class="fas fa-external-link-alt ml-2 text-sm"></i>
            </div>
          </div>
          <div class="absolute inset-0 bg-indigo-900/30 opacity-0 group-hover:opacity-100 transition-opacity"></div>
        </a>
        
        <!-- Project 2 -->
        <a href="https://www.figma.com/design/8jYbOTuUdYW6jjet0h396D/Untitled?node-id=1-3&t=t53glSpvh4H1OraX-1" target="_blank" 
           class="gallery-item group relative rounded-xl overflow-hidden bg-slate-900/50 backdrop-blur-sm border border-slate-800 hover:border-indigo-500/50 animate-in delay-200">
          <div class="overflow-hidden">
            <img src="{{ asset('images/2.png') }}" 
                 alt="Mobile app design for food delivery with vibrant colors, food cards, and smooth animations" 
                 class="w-full h-64 object-cover transition-transform duration-500 group-hover:scale-105">
          </div>
          <div class="p-6">
            <h3 class="text-xl font-bold mb-2">Game Web</h3>
            <p class="text-slate-400">A web game is an interactive digital experience that runs directly in a browser without requiring downloads or installations</p>
            <div class="mt-4 flex items-center text-indigo-400">
              <span>View in Figma</span>
              <i class="fas fa-external-link-alt ml-2 text-sm"></i>
            </div>
          </div>
          <div class="absolute inset-0 bg-indigo-900/30 opacity-0 group-hover:opacity-100 transition-opacity"></div>
        </a>
        
        <!-- Project 3 -->
        <a href="https://www.figma.com/design/8TpGoHtkEDSw5cS2KFKROj/contoh-desain-e-commerce?node-id=395-35&t=yxu0oAMvtUmJdTMZ-1" target="_blank" 
           class="gallery-item group relative rounded-xl overflow-hidden bg-slate-900/50 backdrop-blur-sm border border-slate-800 hover:border-indigo-500/50 animate-in delay-300">
          <div class="overflow-hidden">
            <img src="{{ asset('images/SHOP.png') }}" 
                 alt="E-commerce website design with product showcase, dark theme, and 3D product viewer integration" 
                 class="w-full h-64 object-cover transition-transform duration-500 group-hover:scale-105">
          </div>
          <div class="p-6">
            <h3 class="text-xl font-bold mb-2">E-Commerce</h3>
            <p class="text-slate-400">E-commerce is the buying and selling of goods or services online through digital platforms</p>
            <div class="mt-4 flex items-center text-indigo-400">
              <span>View in Figma</span>
              <i class="fas fa-external-link-alt ml-2 text-sm"></i>
            </div>
          </div>
          <div class="absolute inset-0 bg-indigo-900/30 opacity-0 group-hover:opacity-100 transition-opacity"></div>
        </a>
        
        
      </div>
    </div>
  </section>
  
  <!-- CTA section -->
  <section id="contact" class="py-32 px-6 bg-gradient-to-b from-slate-900/80 to-slate-950 relative overflow-hidden">
    <div class="absolute inset-0 -z-10 grid grid-cols-5">
      <div class="h-full border-r border-slate-800/30"></div>
      <div class="h-full border-r border-slate-800/30"></div>
      <div class="h-full border-r border-slate-800/30"></div>
      <div class="h-full border-r border-slate-800/30"></div>
      <div class="h-full"></div>
    </div>
    
    <div class="container mx-auto max-w-4xl text-center">
      <h2 class="text-4xl font-bold mb-6 animate-in">Like What You See?</h2>
      <p class="text-xl text-slate-400 mb-10 max-w-2xl mx-auto animate-in delay-100">
        Let's collaborate on your next design project or discuss potential opportunities.
      </p>
      <a href="abidaqilsyah08@gmail.com" 
         class="inline-block px-10 py-4 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-full font-bold text-lg shadow-lg hover:shadow-xl transition-all duration-300 floating animate-in delay-200">
        Get in Touch
      </a>
    </div>
  </section>
  
  <!-- Footer -->
  <footer class="py-10 text-center text-slate-500 text-sm">
    <div class="container mx-auto px-6">
      <p>© 2023 My Figma Portfolio. All rights reserved.</p>
      <div class="flex justify-center gap-4 mt-4">
        <a href="#" class="hover:text-indigo-400 transition-colors">
          <i class="fab fa-dribbble"></i>
        </a>
        <a href="#" class="hover:text-indigo-400 transition-colors">
          <i class="fab fa-behance"></i>
        </a>
        <a href="#" class="hover:text-indigo-400 transition-colors">
          <i class="fab fa-linkedin-in"></i>
        </a>
        <a href="#" class="hover:text-indigo-400 transition-colors">
          <i class="fab fa-figma"></i>
        </a>
      </div>
    </div>
  </footer>
  
  <script>
    // Scroll reveal animation
    document.addEventListener('DOMContentLoaded', () => {
      // Animate elements when they come into view
      const animateOnScroll = () => {
        const elements = document.querySelectorAll('.animate-in');
        elements.forEach(el => {
          const elementTop = el.getBoundingClientRect().top;
          const elementVisible = 150;
          
          if (elementTop < window.innerHeight - elementVisible) {
el.classList.add('animate-in');
          }
        });
      };
      
      // Run once on load
      animateOnScroll();
      
      // Then run on scroll
      window.addEventListener('scroll', animateOnScroll);
      
      // Smooth scrolling for anchor links
      document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
          e.preventDefault();
          const target = document.querySelector(this.getAttribute('href'));
          if (target) {
            window.scrollTo({
              top: target.offsetTop - 80,
              behavior: 'smooth'
            });
          }
        });
      });
      
      // Parallax effect for background
      const bg = document.querySelector('.fixed.inset-0');
      window.addEventListener('scroll', () => {
        const scrollPosition = window.pageYOffset;
        bg.style.transform = `translateY(${scrollPosition * 0.5}px)`;
      });
    });
  </script>
</body>
</html>

