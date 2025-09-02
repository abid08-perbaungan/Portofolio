<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio Lucu & Imut</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Nunito', sans-serif;
            background: linear-gradient(135deg, #FFF0F5 0%, #F0F8FF 100%);
            min-height: 100vh;
        }
        
        .bounce {
            animation: bounce 2s infinite;
        }
        
        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% {
                transform: translateY(0);
            }
            40% {
                transform: translateY(-10px);
            }
            60% {
                transform: translateY(-5px);
            }
        }
        
        .floating {
            animation: floating 3s ease-in-out infinite;
        }
        
        @keyframes floating {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-8px);
            }
        }
        
        .portfolio-card {
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255, 182, 193, 0.3);
        }
        
        .portfolio-card:hover {
            transform: scale(1.05) rotate(2deg);
            box-shadow: 0 20px 40px rgba(255, 182, 193, 0.3);
        }
        
        .cute-btn {
            background: linear-gradient(45deg, #FFB6C1, #FFD700);
            border: none;
            border-radius: 25px;
            padding: 12px 30px;
            color: white;
            font-weight: bold;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(255, 182, 193, 0.3);
        }
        
        .cute-btn:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 8px 25px rgba(255, 182, 193, 0.5);
        }
        
        .sticker {
            position: absolute;
            background: #FFD700;
            padding: 8px 15px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: bold;
            color: #FF69B4;
            transform: rotate(15deg);
            animation: wiggle 4s ease-in-out infinite;
        }
        
        @keyframes wiggle {
            0%, 100% { transform: rotate(15deg); }
            50% { transform: rotate(20deg); }
        }
    </style>
</head>
<body class="overflow-x-hidden">
    <!-- Header dengan animasi gemas -->
    <header class="relative py-8 px-4 md:px-8">
        <div class="container mx-auto text-center">
            <div class="relative inline-block">
                <span class="sticker top-0 -right-8">⭐ New!</span>
                <h1 class="text-4xl md:text-6xl font-bold text-pink-500 mb-4 bounce">
                    Hello! I'm Creative Designer
                </h1>
            </div>
            <p class="text-xl md:text-2xl text-gray-600 mb-8">
                Membuat desain yang menggemaskan dengan ❤️
            </p>
            <div class="floating">
                <i class="fas fa-heart text-red-400 text-4xl mb-8"></i>
            </div>
        </div>
    </header>

    <!-- About Me Section -->
    <section class="py-16 px-4 md:px-8 bg-white bg-opacity-50">
        <div class="container mx-auto max-w-4xl">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-purple-500 mb-4">
                    Tentang Saya ✨
                </h2>
                <div class="w-24 h-1 bg-pink-300 mx-auto rounded-full"></div>
            </div>
            
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div class="text-center">
                    <div class="relative inline-block">
                        <div class="w-48 h-48 md:w-64 md:h-64 bg-gradient-to-br from-pink-200 to-blue-200 rounded-full mx-auto overflow-hidden shadow-xl">
                            <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/ca05b6de-2019-45ad-9012-5dff73f5cb69.png" alt="Foto profil designer kreatif dengan senyum cerah dan latar belakang pastel" class="w-full h-full object-cover" onerror="this.style.display='none'">
                        </div>
                        <div class="absolute -bottom-2 -right-2 bg-yellow-300 rounded-full w-12 h-12 flex items-center justify-center">
                            <i class="fas fa-palette text-xl text-pink-600"></i>
                        </div>
                    </div>
                </div>
                
                <div>
                    <p class="text-lg text-gray-700 mb-6 leading-relaxed">
                        Halo! Saya seorang UI/UX designer yang passionate dalam menciptakan pengalaman pengguna yang menyenangkan dan intuitif. Saya suka berkreasi dengan warna-warna cerah dan layout yang fungsional!
                    </p>
                    <div class="space-y-3">
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-pink-200 rounded-full flex items-center justify-center mr-3">
                                <i class="fas fa-magic text-pink-600"></i>
                            </div>
                            <span class="text-gray-700">Figma Expert</span>
                        </div>
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-blue-200 rounded-full flex items-center justify-center mr-3">
                                <i class="fas fa-paint-brush text-blue-600"></i>
                            </div>
                            <span class="text-gray-700">UI/UX Design</span>
                        </div>
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-yellow-200 rounded-full flex items-center justify-center mr-3">
                                <i class="fas fa-smile text-yellow-600"></i>
                            </div>
                            <span class="text-gray-700">User-Centered Design</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Portfolio Section -->
    <section class="py-16 px-4 md:px-8">
        <div class="container mx-auto max-w-6xl">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-blue-500 mb-4">
                    Karya Figma Saya 🎨
                </h2>
                <p class="text-lg text-gray-600 mb-8">
                    Berikut adalah beberapa proyek desain yang telah saya buat menggunakan Figma
                </p>
                <div class="w-24 h-1 bg-blue-300 mx-auto rounded-full"></div>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Portfolio Item 1 -->
                <div class="portfolio-card rounded-2xl p-6 text-center group cursor-pointer">
                    <div class="mb-4 relative">
                        <div class="w-full h-48 bg-gradient-to-br from-pink-100 to-purple-100 rounded-xl overflow-hidden">
                            <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/55bf6a52-76dc-4961-b17a-ce1a9256f219.png" alt="Mobile app interface design dengan warna pastel dan layout yang clean" class="w-full h-full object-cover" onerror="this.style.display='none'">
                        </div>
                        <div class="absolute top-3 right-3 bg-green-400 text-white text-xs px-2 py-1 rounded-full">
                            New
                        </div>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-2">Mobile App Design</h3>
                    <p class="text-gray-600 text-sm mb-4">UI design untuk aplikasi kesehatan dengan mood yang cerah</p>
                    <div class="flex justify-center space-x-2">
                        <span class="bg-pink-100 text-pink-600 px-3 py-1 rounded-full text-xs">Figma</span>
                        <span class="bg-blue-100 text-blue-600 px-3 py-1 rounded-full text-xs">UI Design</span>
                    </div>
                </div>

                <!-- Portfolio Item 2 -->
                <div class="portfolio-card rounded-2xl p-6 text-center group cursor-pointer">
                    <div class="mb-4">
                        <div class="w-full h-48 bg-gradient-to-br from-yellow-100 to-orange-100 rounded-xl overflow-hidden">
                            <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/21d1de61-3ae6-47a1-8c4c-39d70c269d10.png" alt="Website e-commerce dengan design responsif dan warna-warna hangat" class="w-full h-full object-cover" onerror="this.style.display='none'">
                        </div>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-2">E-commerce Website</h3>
                    <p class="text-gray-600 text-sm mb-4">Redesign website toko online dengan UX yang lebih baik</p>
                    <div class="flex justify-center space-x-2">
                        <span class="bg-pink-100 text-pink-600 px-3 py-1 rounded-full text-xs">Figma</span>
                        <span class="bg-green-100 text-green-600 px-3 py-1 rounded-full text-xs">Web Design</span>
                    </div>
                </div>

                <!-- Portfolio Item 3 -->
                <div class="portfolio-card rounded-2xl p-6 text-center group cursor-pointer">
                    <div class="mb-4">
                        <div class="w-full h-48 bg-gradient-to-br from-blue-100 to-cyan-100 rounded-xl overflow-hidden">
                            <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/6ec7812d-860b-4aa7-b4aa-a3f23f228864.png" alt="Dashboard admin dengan data visualization yang clear dan intuitive" class="w-full h-full object-cover" onerror="this.style.display='none'">
                        </div>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-2">Admin Dashboard</h3>
                    <p class="text-gray-600 text-sm mb-4">Interface untuk management system dengan data visualization</p>
                    <div class="flex justify-center space-x-2">
                        <span class="bg-pink-100 text-pink-600 px-3 py-1 rounded-full text-xs">Figma</span>
                        <span class="bg-purple-100 text-purple-600 px-3 py-1 rounded-full text-xs">Dashboard</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Coming Soon Section -->
    <section class="py-20 px-4 md:px-8 bg-gradient-to-r from-pink-50 to-blue-50">
        <div class="container mx-auto max-w-4xl text-center">
            <div class="relative">
                <i class="fas fa-wand-magic-sparkles text-6xl text-purple-400 mb-6 floating"></i>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">
                    More Coming Soon! 🚀
                </h2>
                <p class="text-lg text-gray-600 mb-8">
                    Akan ada lebih banyak karya menarik yang akan ditambahkan kedepannya!
                </p>
                <div class="space-x-4">
                    <button class="cute-btn">
                        <i class="fas fa-heart mr-2"></i>Follow My Work
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="py-16 px-4 md:px-8 bg-white">
        <div class="container mx-auto max-w-4xl">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-pink-500 mb-4">
                    Let's Connect! 💌
                </h2>
                <p class="text-lg text-gray-600 mb-8">
                    Tertarik berkolaborasi atau sekedar say hello?
                </p>
                <div class="w-24 h-1 bg-pink-300 mx-auto rounded-full"></div>
            </div>

            <div class="grid md:grid-cols-3 gap-8 text-center">
                <div class="p-6 rounded-2xl bg-pink-50 hover:bg-pink-100 transition-colors">
                    <div class="w-16 h-16 bg-pink-200 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-envelope text-2xl text-pink-600"></i>
                    </div>
                    <h3 class="font-semibold text-gray-800 mb-2">Email</h3>
                    <p class="text-gray-600">hello@example.com</p>
                </div>

                <div class="p-6 rounded-2xl bg-blue-50 hover:bg-blue-100 transition-colors">
                    <div class="w-16 h-16 bg-blue-200 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fab fa-instagram text-2xl text-blue-600"></i>
                    </div>
                    <h3 class="font-semibold text-gray-800 mb-2">Instagram</h3>
                    <p class="text-gray-600">@myportfolio</p>
                </div>

                <div class="p-6 rounded-2xl bg-green-50 hover:bg-green-100 transition-colors">
                    <div class="w-16 h-16 bg-green-200 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fab fa-dribbble text-2xl text-green-600"></i>
                    </div>
                    <h3 class="font-semibold text-gray-800 mb-2">Dribbble</h3>
                    <p class="text-gray-600">myportfolio</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-8 px-4 md:px-8 bg-gray-50 text-center">
        <div class="container mx-auto">
            <div class="flex justify-center space-x-6 mb-6">
                <a href="#" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-md hover:shadow-lg transition-shadow">
                    <i class="fab fa-behance text-purple-500"></i>
                </a>
                <a href="#" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-md hover:shadow-lg transition-shadow">
                    <i class="fab fa-linkedin-in text-blue-500"></i>
                </a>
                <a href="#" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-md hover:shadow-lg transition-shadow">
                    <i class="fab fa-github text-gray-800"></i>
                </a>
            </div>
            <p class="text-gray-600">
                Made with ❤️ using HTML, CSS, and JavaScript
            </p>
        </div>
    </footer>

    <script>
        // Simple hover effect enhancement
        document.addEventListener('DOMContentLoaded', function() {
            const portfolioCards = document.querySelectorAll('.portfolio-card');
            
            portfolioCards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'scale(1.05) rotate(2deg)';
                    this.style.boxShadow = '0 20px 40px rgba(255, 182, 193, 0.3)';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'scale(1) rotate(0deg)';
                    this.style.boxShadow = '0 10px 20px rgba(255, 182, 193, 0.2)';
                });
            });

            // Add confetti effect on button click
            const cuteButtons = document.querySelectorAll('.cute-btn');
            cuteButtons.forEach(button => {
                button.addEventListener('click', function() {
                    createConfetti();
                });
            });

            function createConfetti() {
                const colors = ['#FFB6C1', '#FFD700', '#87CEEB', '#98FB98', '#DDA0DD'];
                const container = document.createElement('div');
                container.style.position = 'fixed';
                container.style.top = '0';
                container.style.left = '0';
                container.style.width = '100%';
                container.style.height = '100%';
                container.style.pointerEvents = 'none';
                container.style.zIndex = '1000';
                
                for (let i = 0; i < 50; i++) {
                    const confetti = document.createElement('div');
                    confetti.style.position = 'absolute';
                    confetti.style.width = '10px';
                    confetti.style.height = '10px';
                    confetti.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
                    confetti.style.borderRadius = '50%';
                    confetti.style.left = Math.random() * 100 + 'vw';
                    confetti.style.animation = `confettiFall ${Math.random() * 2 + 1}s ease-in-out forwards`;
                    
                    const style = document.createElement('style');
                    style.textContent = `
                        @keyframes confettiFall {
                            0% {
                                transform: translateY(-100px) rotate(0deg);
                                opacity: 1;
                            }
                            100% {
                                transform: translateY(100vh) rotate(360deg);
                                opacity: 0;
                            }
                        }
                    `;
                    document.head.appendChild(style);
                    
                    container.appendChild(confetti);
                }
                
                document.body.appendChild(container);
                
                setTimeout(() => {
                    document.body.removeChild(container);
                }, 3000);
            }
        });
    </script>
</body>
</html>

