<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Canva Design Portfolio</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root {
      --primary: #4f46e5;
      --primary-dark: #3730a3;
      --dark: #1e293b;
      --darker: #0f172a;
    }
    
    body {
      background-color: var(--darker);
      color: #e2e8f0;
      font-family: 'Inter', sans-serif;
      overflow-x: hidden;
    }
    
    html {
      scroll-behavior: smooth;
    }
    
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
    
    .animate-in {
      animation: fadeIn 0.5s ease-out forwards;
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
    
    .gallery-item {
      transition: all 0.3s ease;
      transform-origin: center;
    }
    
    .gallery-item:hover {
      transform: scale(1.05);
      box-shadow: 0 10px 25px -5px rgba(79, 70, 229, 0.2);
    }
  </style>
</head>
<body class="relative">
  <!-- Hero section -->
  <header class="relative pt-24 pb-32 overflow-hidden">
    <div class="container mx-auto px-6 text-center animate-in">
      <h1 class="text-5xl md:text-6xl font-bold mb-6 bg-clip-text text-transparent bg-gradient-to-r from-blue-300 to-purple-400">
        My Canva Designs
      </h1>
      <p class="text-xl md:text-2xl text-indigo-200 max-w-3xl mx-auto mb-10">
        A showcase of my creative canva designs for various events and campaigns
      </p>
      <div class="flex justify-center gap-4">
        <a href="#gallery" class="px-8 py-3 bg-indigo-600 hover:bg-indigo-700 rounded-full font-medium transition-all duration-300 transform hover:scale-105">
          Explore Design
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
        Featured <span class="text-indigo-400">Design</span>
      </h2>
      
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <!-- Poster 1 -->
        <div class="gallery-item group relative rounded-xl overflow-hidden bg-slate-900/50 backdrop-blur-sm border border-slate-800 animate-in">
          <div class="overflow-hidden">
            <img src="{{ asset('images/poster1.png') }}" 
                 alt="Poster 1 description" 
                 class="w-full h-64 object-cover transition-transform duration-500 group-hover:scale-105">
          </div>
          <div class="p-6">
            <h3 class="text-xl font-bold mb-2">Poster Literasi</h3>
            <p class="text-slate-400">Tugas bu Rahmi</p>
            <div class="mt-4 flex items-center text-indigo-400">
              <span class="cursor-pointer" onclick="showImage('images/poster1.png')">View Poster</span>


              <i class="fas fa-eye ml-2 text-sm"></i>
            </div>
          </div>
        </div>
        
        <!-- Poster 2 -->
        <div class="gallery-item group relative rounded-xl overflow-hidden bg-slate-900/50 backdrop-blur-sm border border-slate-800 animate-in">
          <div class="overflow-hidden">
            <img src="{{ asset('images/poster2.png') }}" 
                 alt="Poster 2 description" 
                 class="w-full h-64 object-cover transition-transform duration-500 group-hover:scale-105">
          </div>
          <div class="p-6">
            <h3 class="text-xl font-bold mb-2">Kebab😋😋😋</h3>
            <p class="text-slate-400">Iseng doang</p>
            <div class="mt-4 flex items-center text-indigo-400">
              <span class="cursor-pointer" onclick="showImage('images/poster2.png')">View Poster</span>
              <i class="fas fa-eye ml-2 text-sm"></i>
            </div>
          </div>
        </div>
        
        <!-- Poster 3 -->
        <div class="gallery-item group relative rounded-xl overflow-hidden bg-slate-900/50 backdrop-blur-sm border border-slate-800 animate-in">
          <div class="overflow-hidden">
            <img src="{{ asset('images/poster3.png') }}" 
                 alt="Poster 3 description" 
                 class="w-full h-64 object-cover transition-transform duration-500 group-hover:scale-105">
          </div>
          <div class="p-6">
            <h3 class="text-xl font-bold mb-2">Perpustakaan Online</h3>
            <p class="text-slate-400">Tugas Bu Rici</p>
            <div class="mt-4 flex items-center text-indigo-400">
              <span class="cursor-pointer" onclick="showImage('images/poster3.png')">View Poster</span>
              <i class="fas fa-eye ml-2 text-sm"></i>
            </div>
          </div>
        </div>
        
        <!-- Add more posters as needed -->
      </div>
    </div>
  </section>
  
  <!-- Image Modal -->
  <div id="imageModal" class="fixed inset-0 bg-black bg-opacity-75 flex items-center justify-center hidden">
    <span class="absolute top-4 right-4 text-white cursor-pointer" onclick="closeModal()">&times;</span>
    <img id="modalImage" src="" alt="Poster" class="max-w-full max-h-full">
  </div>

  <!-- CTA section -->
  <section id="contact" class="py-32 px-6 bg-gradient-to-b from-slate-900/80 to-slate-950 relative overflow-hidden">
    <div class="container mx-auto max-w-4xl text-center">
      <h2 class="text-4xl font-bold mb-6 animate-in">Interested in Collaborating?</h2>
      <p class="text-xl text-slate-400 mb-10 max-w-2xl mx-auto animate-in delay-100">
        Let's discuss your next design project or any opportunities to work together.
      </p>
      <a href="mailto:hello@example.com" 
         class="inline-block px-10 py-4 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-full font-bold text-lg shadow-lg hover:shadow-xl transition-all duration-300 floating animate-in delay-200">
        Get in Touch
      </a>
    </div>
  </section>
  
  <!-- Footer -->
  <footer class="py-10 text-center text-slate-500 text-sm">
    <div class="container mx-auto px-6">
      <p>© 2023 My Poster Design Portfolio. All rights reserved.</p>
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
          <i class="fab fa-github"></i>
        </a>
      </div>
    </div>
  </footer>
  
  <script>
    document.addEventListener('DOMContentLoaded', () => {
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
      
      animateOnScroll();
      window.addEventListener('scroll', animateOnScroll);
      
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
    });

    function showImage(src) {
      const modal = document.getElementById('imageModal');
      const modalImage = document.getElementById('modalImage');
      modalImage.src = src;
      modal.classList.remove('hidden');
    }

    function closeModal() {
      const modal = document.getElementById('imageModal');
      modal.classList.add('hidden');
    }
  </script>
</body>
</html>
