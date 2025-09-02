<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Abid's Portfolio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            --primary: #6366f1;
            --secondary: #a5b4fc;
            --dark: #0f172a;
            --light: #f8fafc;
            --accent: #f43f5e;
        }

        body {
            background-color: var(--dark);
            color: var(--light);
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
            cursor: url('/images/alternate.gif'), auto; /* Use your custom GIF cursor */
            
        }

        .custom-cursor {
            position: fixed;
            width: 50px; /* Size of the circle */
            height: 50px; /* Size of the circle */
            border-radius: 50%;
            background-color: var(--primary);
            mix-blend-mode: difference;
            pointer-events: none;
            z-index: 9999;
            transform: translate(-50%, -50%);
            transition: transform 0.2s ease;
        }

        .cursor-dot {
            position: fixed;
            width: 10px;
            height: 10px;
            background-color: var(--accent);
            border-radius: 50%;
            pointer-events: none;
            z-index: 9998;
            transform: translate(-50%, -50%);
        }

        .project-card {
            transition: all 0.3s ease;
            transform-style: preserve-3d;
        }

        .project-card:hover {
            transform: translateY(-10px) scale(1.02);
        }

        .hero-title {
            font-size: clamp(2rem, 8vw, 4rem);
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            animation: gradientShift 8s ease infinite;
            background-size: 200% 200%;
        }
        .hero {
            display: flex;
            justify-content: center;   /* biar konten horizontal balance */
            align-items: center;       /* ini bikin vertikal tengah */
            min-height: 100vh;         /* biar hero penuh tinggi layar */
            padding: 0 5%;             /* kasih sedikit space kiri kanan */
}


        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .nav-item::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0;
            left: 0;
            background-color: var(--primary);
            transition: width 0.3s ease;
        }

        .nav-item:hover::after {
            width: 100%;
        }

        .animate-float {
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }

        .skill-badge {
            transition: all 0.3s ease;
        }

        .skill-badge:hover {
            transform: scale(1.1);
            box-shadow: 0 0 15px rgba(99, 102, 241, 0.5);
        }

        .interactive {
            cursor: url('/images/link1.gif'), auto; /* Custom cursor for clickable elements */
        }

        /* ======================== */
        /* Scroll Reveal Animations */
        /* ======================== */
        [data-reveal] {
            opacity: 0;
            transform: translateY(28px);
            filter: blur(6px);
            transition: opacity .8s ease, transform .8s ease, filter .8s ease;
            transition-delay: var(--delay, 0s);
            will-change: opacity, transform, filter;
        }
        [data-reveal].is-visible {
            opacity: 1;
            transform: none;
            filter: blur(0);
        }
        /* Directions */
        [data-reveal][data-reveal-dir="left"] { transform: translateX(-36px); }
        [data-reveal][data-reveal-dir="right"] { transform: translateX(36px); }
        [data-reveal][data-reveal-type="zoom"] { transform: scale(.96); }
        /* Respect reduced motion */
        @media (prefers-reduced-motion: reduce) {
            [data-reveal] { transition: none; opacity: 1 !important; transform: none !important; filter: none !important; }
        }
    </style>
</head>
<body>
    <div class="custom-cursor"></div>
    <div class="cursor-dot"></div>

    <header class="fixed w-full z-50 backdrop-blur-sm bg-slate-900/80" data-reveal data-reveal-type="zoom">
        <nav class="container mx-auto px-6 py-4">
            <div class="flex justify-between items-center">
                <a href="#" class="text-xl font-bold text-indigo-400" data-reveal data-reveal-dir="left">Abid</a>
                <ul class="hidden md:flex space-x-8" data-reveal data-reveal-dir="right">
                    <li class="nav-item relative"><a href="#home" class="text-slate-300 hover:text-indigo-400 transition">Home</a></li>
                    <li class="nav-item relative"><a href="#projects" class="text-slate-300 hover:text-indigo-400 transition">Projects</a></li>
                    <li class="nav-item relative"><a href="#about" class="text-slate-300 hover:text-indigo-400 transition">About</a></li>
                    <li class="nav-item relative"><a href="#contact" class="text-slate-300 hover:text-indigo-400 transition">Contact</a></li>
                </ul>
                <div class="md:hidden" data-reveal>
                    <button class="mobile-menu-button">
                        <svg class="w-6 h-6 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </nav>
    </header>

    <main>
        <!-- Hero Section -->
       <section id="home" class="min-h-screen flex items-center px-6 pt-24">
  <div class="container mx-auto">
    <div class="flex flex-col md:flex-row items-center gap-12">
      
      <!-- Bagian teks -->
      <!-- Bagian teks -->
<div class="md:w-1/2 text-center md:text-left mx-auto pl-6 md:pl-12 lg:pl-20" data-reveal data-reveal-dir="left">
  <h1 class="hero-title font-bold mb-6 leading-tight">
    Hi, I'm <span class="text-indigo-400">Abid</span>
  </h1>
  <p class="text-slate-300 text-lg mb-8 max-w-lg mx-auto md:mx-0">
    Creative Designer & Developer passionate about crafting beautiful digital experiences. 
    I specialize in UI/UX design, web development, and IoT solutions.
  </p>
  <div class="flex flex-col sm:flex-row gap-4 justify-center md:justify-start">
    <a href="#projects" class="px-6 py-3 bg-indigo-600 hover:bg-indigo-700 rounded-lg font-medium transition duration-300 transform hover:scale-105">View My Work</a>
    <a href="#contact" class="px-6 py-3 border border-indigo-600 text-indigo-400 hover:bg-indigo-600 hover:text-white rounded-lg font-medium transition duration-300 transform hover:scale-105">Contact Me</a>
  </div>
</div>


      <!-- Bagian foto -->
      <div class="md:w-1/2 flex justify-center" data-reveal data-reveal-dir="right">
        <div class="relative w-64 h-64 md:w-80 md:h-80 rounded-full overflow-hidden border-4 border-indigo-500/30 animate-float">
          <img src="{{ asset('images/okelah.jpg') }}" alt="Portrait of Abid" class="w-full h-full object-cover" />
        </div>
      </div>
    </div>
  </div>  
</section>


        <!-- Projects Section -->
        <section id="projects" class="py-20 bg-slate-900">
            <div class="container mx-auto px-6">
                <div class="text-center mb-16" data-reveal>
                    <h2 class="text-4xl font-bold mb-4">My <span class="text-indigo-400">Projects</span></h2>
                    <p class="text-slate-400 max-w-2xl mx-auto">
                        Here are some of my recent works across different fields from design to development
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <!-- Figma Project -->
                    <div class="project-card bg-slate-800 rounded-xl overflow-hidden group" data-reveal>
                        <a href="{{ route('projects.figma') }}"><div class="h-48 overflow-hidden">
                            <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/b55eb441-7e2b-44a0-ae52-c3652068a020.png" alt="Modern UI/UX design project in Figma showing mobile app interfaces with vibrant colors" class="w-full h-full object-cover transition duration-500 group-hover:scale-105" />
                        </div>
                        <div class="p-6"></a>
                            <h3 class="text-xl font-bold mb-2" data-reveal>Figma UI/UX Design</h3>
                            <p class="text-slate-400 mb-4" data-reveal>Modern mobile app UI/UX design with interactive prototypes and design system</p>
                            <div class="flex flex-wrap gap-2" data-reveal>
                                <span class="skill-badge px-3 py-1 bg-indigo-900/50 text-indigo-400 rounded-full text-sm">Figma</span>
                                <span class="skill-badge px-3 py-1 bg-indigo-900/50 text-indigo-400 rounded-full text-sm">UI Design</span>
                                <span class="skill-badge px-3 py-1 bg-indigo-900/50 text-indigo-400 rounded-full text-sm">Prototyping</span>
                            </div>
                        </div>
                    </div>

                    <!-- Web Project -->
                    <div class="project-card bg-slate-800 rounded-xl overflow-hidden group" data-reveal>
                        <div class="h-48 overflow-hidden">
                            <a href="{{ route('projects.webbb') }}"><img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/6a8cb0ec-f948-437f-bc5f-3bb5934a8926.png" alt="Screenshot of a modern responsive website with dark theme and vibrant accent colors" class="w-full h-full object-cover transition duration-500 group-hover:scale-105" /></a>
                        </div>
                        <div class="p-6">
                                <h3 class="text-xl font-bold mb-2" data-reveal>Mobile App</h3>
                            <p class="text-slate-400 mb-4" data-reveal>Mobile App</p>
                            <div class="flex flex-wrap gap-2" data-reveal>
                                <span class="skill-badge px-3 py-1 bg-indigo-900/50 text-indigo-400 rounded-full text-sm">Flutter</span>
                                <span class="skill-badge px-3 py-1 bg-indigo-900/50 text-indigo-400 rounded-full text-sm">Dart</span>
                                <span class="skill-badge px-3 py-1 bg-indigo-900/50 text-indigo-400 rounded-full text-sm">AndroidStudio</span>
                            </div>
                        </div>
                    </div>

                    <!-- Canva Poster -->
                    <div class="project-card bg-slate-800 rounded-xl overflow-hidden group" data-reveal>
                        <div class="h-48 overflow-hidden">
                            <a href="{{ route('projects.poster') }}"><img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/a082bc95-642b-49a9-ba58-f2f425f1cfd7.png" alt="Event poster design created in Canva with bold typography and vibrant colors" class="w-full h-full object-cover transition duration-500 group-hover:scale-105" /></a>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold mb-2" data-reveal>Poster Design</h3>
                            <p class="text-slate-400 mb-4" data-reveal>Creative event poster for a music festival with eye-catching typography</p>
                            <div class="flex flex-wrap gap-2" data-reveal>
                                <span class="skill-badge px-3 py-1 bg-indigo-900/50 text-indigo-400 rounded-full text-sm">Canva</span>
                                <span class="skill-badge px-3 py-1 bg-indigo-900/50 text-indigo-400 rounded-full text-sm">Graphic Design</span>
                                <span class="skill-badge px-3 py-1 bg-indigo-900/50 text-indigo-400 rounded-full text-sm">Typography</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- About Section -->
        <section id="about" class="py-20">
            <div class="container mx-auto px-6">
                <div class="flex flex-col md:flex-row items-center gap-12">
                    <div class="md:w-1/2" data-reveal data-reveal-dir="left">
                        <img src="{{ asset('images/aku.jpg') }}" alt="Abid working on a laptop at a creative workspace with plants and design books" class="w-full rounded-xl shadow-xl" />
                    </div>
                    <div class="md:w-1/2" data-reveal data-reveal-dir="right">
                        <h2 class="text-4xl font-bold mb-6">About <span class="text-indigo-400">Me</span></h2>
                        <p class="text-slate-400 mb-6" data-reveal>
                            I'm a versatile creative professional with expertise in both design and development. 
                            My journey started with graphic design and evolved into full-stack development, 
                            allowing me to bridge the gap between aesthetics and functionality.
                        </p>
                        <div class="mb-8" data-reveal>
                            <h3 class="text-xl font-bold mb-4 text-indigo-400">Skills</h3>
                            <div class="flex flex-wrap gap-2">
                                <span class="skill-badge px-3 py-1 bg-indigo-900/50 text-indigo-400 rounded-full" data-reveal>UI/UX Design</span>
                                <span class="skill-badge px-3 py-1 bg-indigo-900/50 text-indigo-400 rounded-full" data-reveal>Web Development</span>
                                <span class="skill-badge px-3 py-1 bg-indigo-900/50 text-indigo-400 rounded-full" data-reveal>Mobile Apps</span>
                                <span class="skill-badge px-3 py-1 bg-indigo-900/50 text-indigo-400 rounded-full" data-reveal>IoT Solutions</span>
                                <span class="skill-badge px-3 py-1 bg-indigo-900/50 text-indigo-400 rounded-full" data-reveal>Graphic Design</span>
                                <span class="skill-badge px-3 py-1 bg-indigo-900/50 text-indigo-400 rounded-full" data-reveal>Figma</span>
                                <span class="skill-badge px-3 py-1 bg-indigo-900/50 text-indigo-400 rounded-full" data-reveal>Canva</span>
                                <span class="skill-badge px-3 py-1 bg-indigo-900/50 text-indigo-400 rounded-full" data-reveal>JavaScript</span>
                            </div>
                        </div>
                        <a href="#contact" class="inline-block px-6 py-3 bg-indigo-600 hover:bg-indigo-700 rounded-lg font-medium transition duration-300" data-reveal data-reveal-type="zoom">Get in Touch</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contact Section -->
        <section id="contact" class="py-20 bg-slate-900">
            <div class="container mx-auto px-6">
                <div class="text-center mb-16" data-reveal>
                    <h2 class="text-4xl font-bold mb-4">Get In <span class="text-indigo-400">Touch</span></h2>
                    <p class="text-slate-400 max-w-2xl mx-auto">
                        Have a project in mind or want to discuss opportunities? Feel free to reach out!
                    </p>
                </div>
                <div class="max-w-3xl mx-auto bg-slate-800 rounded-xl p-8" data-reveal>
                    <form class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div data-reveal>
                                <label for="name" class="block text-slate-300 mb-2">Name</label>
                                <input type="text" id="name" class="w-full px-4 py-3 bg-slate-700 border border-slate-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 text-slate-300">
                            </div>
                            <div data-reveal>
                                <label for="email" class="block text-slate-300 mb-2">Email</label>
                                <input type="email" id="email" class="w-full px-4 py-3 bg-slate-700 border border-slate-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 text-slate-300">
                            </div>
                        </div>
                        <div data-reveal>
                            <label for="subject" class="block text-slate-300 mb-2">Subject</label>
                            <input type="text" id="subject" class="w-full px-4 py-3 bg-slate-700 border border-slate-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 text-slate-300">
                        </div>
                        <div data-reveal>
                            <label for="message" class="block text-slate-300 mb-2">Message</label>
                            <textarea id="message" rows="6" class="w-full px-4 py-3 bg-slate-700 border border-slate-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 text-slate-300"></textarea>
                        </div>
                        <div data-reveal>
                            <button type="submit" class="px-6 py-3 bg-indigo-600 hover:bg-indigo-700 rounded-lg font-medium transition duration-300 w-full md:w-auto">Send Message</button>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </main>

    <footer class="bg-slate-900 border-t border-slate-800 py-12" data-reveal>
        <div class="container mx-auto px-6">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="mb-6 md:mb-0" data-reveal data-reveal-dir="left">
                    <a href="#" class="text-2xl font-bold text-indigo-400">Abid</a>
                    <p class="text-slate-400 mt-2 max-w-md">
                        Bringing creative ideas to life through design & code
                    </p>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-8" data-reveal data-reveal-dir="right">
                    <div>
                        <h3 class="text-lg font-bold text-indigo-400 mb-4">Explore</h3>
                        <ul class="space-y-2">
                            <li><a href="#home" class="text-slate-400 hover:text-indigo-400 transition">Home</a></li>
                            <li><a href="#projects" class="text-slate-400 hover:text-indigo-400 transition">Projects</a></li>
                            <li><a href="#about" class="text-slate-400 hover:text-indigo-400 transition">About</a></li>
                            <li><a href="#contact" class="text-slate-400 hover:text-indigo-400 transition">Contact</a></li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-indigo-400 mb-4">Connect</h3>
                        <ul class="space-y-2">
                            <li><a href="https://github.com" class="text-slate-400 hover:text-indigo-400 transition">GitHub</a></li>
                            <li><a href="https://dribbble.com" class="text-slate-400 hover:text-indigo-400 transition">Dribbble</a></li>
                            <li><a href="https://linkedin.com" class="text-slate-400 hover:text-indigo-400 transition">LinkedIn</a></li>
                            <li><a href="https://behance.net" class="text-slate-400 hover:text-indigo-400 transition">Behance</a></li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-indigo-400 mb-4">Contact</h3>
                        <ul class="space-y-2">
                            <li class="text-slate-400">abidaqilsyah08@gmail.com</li>
                            <li class="text-slate-400">+62 812 8047 4949</li>
                            <li class="text-slate-400">Medan, Indonesia</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="border-t border-slate-800 mt-12 pt-8 text-center text-slate-500">
                <p>&copy; 2023 Abid. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
// =========================
// Custom Cursor Animation
// =========================
const cursor = document.querySelector('.custom-cursor');

// Set the default cursor style for the body
if (document && document.body) {
  document.body.style.cursor = 'url("/images/alternate.gif"), auto';
}

document.addEventListener('mousemove', (e) => {
    cursor.style.left = e.clientX + 'px';
    cursor.style.top = e.clientY + 'px';
});

// Change cursor style on hover for interactive elements
const interactiveElements = document.querySelectorAll('a, button, input, textarea, .project-card');

interactiveElements.forEach(el => {
    el.addEventListener('mouseenter', () => {
        document.body.classList.add('interactive'); // Add class for interactive cursor
    });

    el.addEventListener('mouseleave', () => {
        document.body.classList.remove('interactive'); // Remove class for default cursor
    });
});

// =========================
// Smooth scrolling for anchor links
// =========================
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        // only intercept if same-page hash
        const target = document.querySelector(this.getAttribute('href'));
        if (!target) return;
        e.preventDefault();
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
});

// =========================
// Mobile menu toggle
// =========================
const mobileMenuButton = document.querySelector('.mobile-menu-button');
const navMenu = document.querySelector('header nav ul');

if (mobileMenuButton && navMenu) {
  mobileMenuButton.addEventListener('click', () => {
      navMenu.classList.toggle('hidden');
      navMenu.classList.toggle('flex');
      navMenu.classList.toggle('flex-col');
      navMenu.classList.toggle('absolute');
      navMenu.classList.toggle('top-full');
      navMenu.classList.toggle('left-0');
      navMenu.classList.toggle('right-0');
      navMenu.classList.toggle('bg-slate-900');
      navMenu.classList.toggle('px-6');
      navMenu.classList.toggle('py-4');
      navMenu.classList.toggle('space-y-4');
  });
}

// =========================
// Scroll animation (NEW): Reveal on scroll for ANY [data-reveal]
// =========================
const revealables = document.querySelectorAll('[data-reveal]');

const revealObserver = new IntersectionObserver((entries, obs) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.classList.add('is-visible');
      // unobserve after first reveal for performance
      obs.unobserve(entry.target);
    }
  })
}, { threshold: 0.15, rootMargin: '0px 0px -10% 0px' });

revealables.forEach((el) => {
  // Optional: stagger via inline CSS var --delay if parent wants
  revealObserver.observe(el);
});

// =========================
// Staggered animation for project cards
// =========================
const projectCards = document.querySelectorAll('#projects .project-card');
projectCards.forEach((card, idx) => {
  // add reveal attribute if not present (already present above, but safe)
  card.setAttribute('data-reveal', '');
  card.style.setProperty('--delay', `${idx * 0.12}s`);
});

// (Legacy) Scroll animation for projects — kept for backward compatibility,
// but reveal system already handles the entrance animation
const legacyObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
}, { threshold: 0.1 });

projectCards.forEach(card => {
    card.style.opacity = '0';
    card.style.transform = 'translateY(20px)';
    card.style.transition = 'all 0.5s ease';
    legacyObserver.observe(card);
});

// =========================
// Form submission
// =========================
const contactForm = document.querySelector('form');
if (contactForm) {
    contactForm.addEventListener('submit', (e) => {
        e.preventDefault();
        alert('Thank you for your message! I will get back to you soon.');
        contactForm.reset();
    });
}

    </script>
</body>
</html>
