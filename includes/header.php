<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Candlelight Foundation - Empowering children with special needs through specialized therapies, education, and family support.">
    <meta name="keywords" content="special needs, autism, ADHD, dyslexia, therapy, education, children">
    <title>Candlelight Foundation | Empowering Special Hearts</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="images/favicon.ico">
    <link rel="shortcut icon" type="image/x-icon" href="images/favicon.ico">
    
    <!-- Preconnect for Performance -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    
    <!-- Google Fonts - Premium Typography -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- AOS - Animate On Scroll -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="./css/custom.css">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        candlelight: {
                            50: '#FFF9F0',
                            100: '#FFF3E0',
                            200: '#FFE0B2',
                            300: '#FFCC80',
                            400: '#FFB74D',
                            500: '#FFA726',
                            600: '#FB8C00',
                            700: '#F57C00',
                            800: '#EF6C00',
                            900: '#E65100',
                        },
                        navy: {
                            50: '#E8EAF6',
                            100: '#C5CAE9',
                            200: '#9FA8DA',
                            300: '#7986CB',
                            400: '#5C6BC0',
                            500: '#3F51B5',
                            600: '#3949AB',
                            700: '#303F9F',
                            800: '#283593',
                            900: '#1A237E',
                        }
                    },
                    fontFamily: {
                        display: ['Playfair Display', 'serif'],
                        body: ['Plus Jakarta Sans', 'sans-serif'],
                    },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'pulse-slow': 'pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                        'shimmer': 'shimmer 2s linear infinite',
                        'glow': 'glow 2s ease-in-out infinite alternate',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0px)' },
                            '50%': { transform: 'translateY(-20px)' },
                        },
                        shimmer: {
                            '0%': { backgroundPosition: '-1000px 0' },
                            '100%': { backgroundPosition: '1000px 0' },
                        },
                        glow: {
                            '0%': { boxShadow: '0 0 20px rgba(255, 167, 38, 0.5)' },
                            '100%': { boxShadow: '0 0 40px rgba(255, 167, 38, 0.8)' },
                        }
                    }
                }
            }
        }
    </script>
    
    <!-- CRITICAL FIX: CSS to separate desktop hover and mobile click interactions -->
    <style>
        html, body {
            overflow-x: hidden;
        }
        
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Inter:wght@400;600;700&display=swap');
        
        .font-display { font-family: 'Playfair Display', serif; }
        body { font-family: 'Inter', sans-serif; }
        
        /* Enhanced Particles Container */
        #particles-js {
            position: absolute;
            width: 100%;
            height: 100%;
            z-index: 1;
            pointer-events: none;
        }
        
        /* Carousel Styles */
        .carousel-container {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 0;
            pointer-events: none;
        }
        
        .carousel-slide {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            transition: opacity 2s ease-in-out, transform 25s linear;
            background-size: cover;
            background-position: center;
            transform: scale(1);
            pointer-events: none;
        }
        
        .carousel-slide.active {
            opacity: 1;
            animation: kenBurns 25s ease-in-out infinite;
        }
        
        @keyframes kenBurns {
            0% { transform: scale(1) translate(0, 0); }
            50% { transform: scale(1.15) translate(-3%, -2%); }
            100% { transform: scale(1) translate(0, 0); }
        }
        
        /* Alternative crazy animations for different slides */
        .carousel-slide:nth-child(2).active {
            animation: kenBurnsAlt1 20s ease-in-out infinite;
        }
        
        .carousel-slide:nth-child(3).active {
            animation: kenBurnsAlt2 22s ease-in-out infinite;
        }
        
        .carousel-slide:nth-child(4).active {
            animation: kenBurnsAlt3 24s ease-in-out infinite;
        }
        
        @keyframes kenBurnsAlt1 {
            0% { transform: scale(1.1) translate(2%, 0); }
            50% { transform: scale(1.25) translate(-5%, 3%); }
            100% { transform: scale(1.1) translate(2%, 0); }
        }
        
        @keyframes kenBurnsAlt2 {
            0% { transform: scale(1) translate(-2%, -2%) rotate(0deg); }
            50% { transform: scale(1.2) translate(4%, 1%) rotate(1deg); }
            100% { transform: scale(1) translate(-2%, -2%) rotate(0deg); }
        }
        
        @keyframes kenBurnsAlt3 {
            0% { transform: scale(1.15) translate(0, 3%); }
            33% { transform: scale(1.05) translate(-4%, -2%); }
            66% { transform: scale(1.25) translate(3%, 2%); }
            100% { transform: scale(1.15) translate(0, 3%); }
        }
        
        /* Stronger overlay to keep text readable */
        .gradient-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, 
                rgba(10, 22, 40, 0.85) 0%, 
                rgba(26, 41, 66, 0.8) 50%, 
                rgba(10, 22, 40, 0.85) 100%);
            z-index: 2;
            pointer-events: none;
        }
        
        /* Shimmer animation */
        @keyframes shimmer {
            0% { background-position: -1000px 0; }
            100% { background-position: 1000px 0; }
        }
        
        .animate-shimmer {
            background-size: 2000px 100%;
            animation: shimmer 3s linear infinite;
        }
        
        /* Float animation */
        @keyframes float {
            0%, 100% { transform: translateY(0) translateX(0); }
            33% { transform: translateY(-20px) translateX(10px); }
            66% { transform: translateY(-10px) translateX(-10px); }
        }
        
        .animate-float {
            animation: float 6s ease-in-out infinite;
        }
        
        /* Pulse slow */
        @keyframes pulse-slow {
            0%, 100% { opacity: 0.3; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(1.05); }
        }
        
        .animate-pulse-slow {
            animation: pulse-slow 8s ease-in-out infinite;
        }
        
        /* Stat card hover effect */
        .stat-card {
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        /* Bounce animation */
        @keyframes bounce {
            0%, 100% { transform: translateY(0) translateX(-50%); }
            50% { transform: translateY(-10px) translateX(-50%); }
        }
        
        .animate-bounce {
            animation: bounce 2s ease-in-out infinite;
        }
        
        /* ============================================
           CRITICAL FIX: Desktop vs Mobile Dropdown Separation
           ============================================ */
        
        /* Desktop dropdowns - ONLY for hover-capable devices */
        @media (hover: hover) and (pointer: fine) {
            .nav-dropdown:hover .dropdown-menu {
                opacity: 1;
                visibility: visible;
                transform: translateY(0);
            }
            
            .nav-dropdown:hover .fa-chevron-down {
                transform: rotate(180deg);
            }
        }
        
        /* Disable hover effects on touch devices */
        @media (hover: none) or (pointer: coarse) {
            .nav-dropdown .dropdown-menu {
                /* Never show on hover for touch devices */
                opacity: 0 !important;
                visibility: hidden !important;
            }
        }
        
        /* ============================================
           MOBILE MENU CRITICAL FIXES - OPTION 2
           ============================================ */
        
        /* Ensure mobile menu is properly hidden */
        #mobile-menu.hidden {
            display: none !important;
        }
        
        #mobile-menu.flex {
            display: flex !important;
        }
        
        /* Prevent body scroll when menu is open */
        body.menu-open {
            overflow: hidden;
            touch-action: none;
            position: fixed;
            width: 100%;
            height: 100%;
        }
        
        /* Ensure mobile menu has highest z-index */
        #mobile-menu {
            z-index: 2147483647 !important;
            isolation: isolate;
        }
        
        #mobile-menu-btn {
            z-index: 2147483646 !important;
            position: relative;
            touch-action: manipulation;
            -webkit-tap-highlight-color: transparent;
        }
        
        /* Mobile menu content always clickable */
        #mobile-menu * {
            pointer-events: auto;
            touch-action: manipulation;
        }
        
        #mobile-menu a, 
        #mobile-menu button {
            pointer-events: auto;
            cursor: pointer;
            touch-action: manipulation;
            -webkit-tap-highlight-color: rgba(255, 167, 38, 0.3);
        }
        
        /* Mobile dropdown smooth animation */
        .mobile-dropdown-content {
            overflow: hidden;
            transition: max-height 0.3s ease, opacity 0.3s ease;
            max-height: 0;
            opacity: 0;
        }
        
        .mobile-dropdown-content:not(.hidden) {
            max-height: 500px;
            opacity: 1;
        }
        
        /* Chevron rotation */
        .mobile-dropdown-btn i.fa-chevron-down {
            transition: transform 0.3s ease;
        }
        
        .mobile-dropdown-btn[aria-expanded="true"] i.fa-chevron-down {
            transform: rotate(180deg);
        }
        
        /* Desktop nav link styles */
        .nav-link {
            position: relative;
            touch-action: manipulation;
        }
        
        /* Primary button styles */
        .btn-primary {
            display: inline-flex;
            align-items: center;
            padding: 0.75rem 1.5rem;
            background: linear-gradient(to right, #FFA726, #FB8C00);
            color: white;
            font-weight: 600;
            border-radius: 9999px;
            box-shadow: 0 10px 15px -3px rgba(255, 167, 38, 0.3);
            transition: all 0.3s ease;
            touch-action: manipulation;
        }
        
        .btn-primary:hover {
            background: linear-gradient(to right, #FB8C00, #F57C00);
            transform: scale(1.05);
            box-shadow: 0 20px 25px -5px rgba(255, 167, 38, 0.4);
        }
        
        /* Dropdown menu base styles */
        .dropdown-menu {
            position: absolute;
            top: 100%;
            left: 0;
            margin-top: 0.5rem;
            background: white;
            border-radius: 0.75rem;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
            opacity: 0;
            visibility: hidden;
            transform: translateY(0.5rem);
            transition: all 0.3s ease;
            z-index: 50;
        }
        
        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1rem;
            color: #374151;
            transition: all 0.2s ease;
        }
        
        .dropdown-item:hover {
            background: #FFF3E0;
            color: #F57C00;
        }
        
        /* Ensure all interactive elements have proper touch handling */
        button, a {
            touch-action: manipulation;
        }
        
        /* Disable AOS on mobile to prevent interference with mobile menu */
        @media only screen and (max-width: 1024px) {
            [data-aos],
            [data-aos].aos-init,
            [data-aos].aos-animate {
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
                animation: none !important;
                visibility: visible !important;
                pointer-events: auto !important;
                -webkit-transform: none !important;
                -moz-transform: none !important;
                -ms-transform: none !important;
                -o-transform: none !important;
            }
            
            .aos-init, .aos-animate {
                will-change: auto !important;
            }
        }
    </style>
</head>
<body class="font-body antialiased bg-white text-gray-900 overflow-x-hidden">

    <!-- Navigation -->
    <nav id="navbar" class="fixed w-full top-0 z-50 transition-all duration-300">
        <div class="container mx-auto px-4 py-4">
            <div class="flex items-center justify-between bg-white/90 backdrop-blur-md rounded-2xl shadow-lg px-6 py-3">
                <div class="flex items-center space-x-3">
                    <div class="w-15 h-15 rounded-full flex items-center justify-center">
                        <img src="images/logo-candlelight.svg" alt="Logo" class="w-12 h-12 object-contain">
                    </div>
                    <div>
                        <h1 class="font-display font-bold text-xl text-navy-800">Candlelight Foundation</h1>
                        <p class="text-xs text-gray-500">For Children With Special Needs</p>
                    </div>
                </div>
                
                <!-- Desktop Menu -->
                <div class="hidden lg:flex items-center space-x-8">
                    <a href="index.php" class="nav-link text-gray-700 hover:text-candlelight-600 transition-colors font-medium">Home</a>
                    
                    <!-- About Dropdown -->
                    <div class="nav-dropdown relative group">
                        <button class="nav-link text-gray-700 hover:text-candlelight-600 transition-colors font-medium flex items-center gap-1">
                            About
                            <i class="fas fa-chevron-down text-xs transition-transform duration-300"></i>
                        </button>
                        <div class="dropdown-menu w-56">
                            <div class="py-2">
                                <a href="about-us.php" class="dropdown-item">
                                    <i class="fas fa-users text-candlelight-600"></i>
                                    <span>Who We Are</span>
                                </a>
                                <a href="autism.php" class="dropdown-item">
                                    <i class="fas fa-puzzle-piece text-candlelight-600"></i>
                                    <span>What is Autism?</span>
                                </a>
                                <a href="adhd.php" class="dropdown-item">
                                    <i class="fas fa-bolt text-candlelight-600"></i>
                                    <span>What is ADHD?</span>
                                </a>
                                <a href="dyslexia.php" class="dropdown-item">
                                    <i class="fas fa-book-open text-candlelight-600"></i>
                                    <span>What is Dyslexia?</span>
                                </a>
                                <a href="careers.php" class="dropdown-item">
                                    <i class="fas fa-briefcase text-candlelight-600"></i>
                                    <span>Careers</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- What We Do Dropdown -->
                    <div class="nav-dropdown relative group">
                        <button class="nav-link text-gray-700 hover:text-candlelight-600 transition-colors font-medium flex items-center gap-1">
                            What We Do
                            <i class="fas fa-chevron-down text-xs transition-transform duration-300"></i>
                        </button>
                        <div class="dropdown-menu w-64">
                            <div class="py-2">
                                <a href="what-we-offer.php" class="dropdown-item">
                                    <i class="fas fa-hands-helping text-candlelight-600"></i>
                                    <span>How We Can Help</span>
                                </a>
                                <a href="global-initiatives.php" class="dropdown-item">
                                    <i class="fas fa-globe text-candlelight-600"></i>
                                    <span>Global Initiatives</span>
                                </a>
                                <a href="therapy-services.php" class="dropdown-item">
                                    <i class="fas fa-stethoscope text-candlelight-600"></i>
                                    <span>CLSN Therapy Services</span>
                                </a>
                                <a href="candlelight-services.php" class="dropdown-item">
                                    <i class="fas fa-star text-candlelight-600"></i>
                                    <span>Candlelight Services</span>
                                </a>
                                <a href="events.php" class="dropdown-item">
                                    <i class="fas fa-calendar text-candlelight-600"></i>
                                    <span>Our Events</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Departments Dropdown -->
                    <div class="nav-dropdown relative group">
                        <button class="nav-link text-gray-700 hover:text-candlelight-600 transition-colors font-medium flex items-center gap-1">
                            Department
                            <i class="fas fa-chevron-down text-xs transition-transform duration-300"></i>
                        </button>
                        <div class="dropdown-menu w-56">
                            <div class="py-2">
                                <a href="social-work.php" class="dropdown-item">
                                    <i class="fas fa-hands-helping text-candlelight-600"></i>
                                    <span>Social Works</span>
                                </a>
                                <a href="dd-team.php" class="dropdown-item">
                                    <i class="fas fa-laptop-code text-candlelight-600"></i>
                                    <span>Digital Development</span>
                                </a>
                                <a href="operations-team.php" class="dropdown-item">
                                    <i class="fas fa-cogs text-candlelight-600"></i>
                                    <span>Operations Team</span>
                                </a>
                                <a href="programs-team.php" class="dropdown-item">
                                    <i class="fas fa-project-diagram text-candlelight-600"></i>
                                    <span>Programs Team</span>
                                </a>
                                <a href="therapy-team.php" class="dropdown-item">
                                    <i class="fas fa-user-md text-candlelight-600"></i>
                                    <span>Therapy Team</span>
                                </a>
                                <a href="media-team.php" class="dropdown-item">
                                    <i class="fas fa-photo-video text-candlelight-600"></i>
                                    <span>Media Team</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Find Support Dropdown -->
                    <div class="nav-dropdown relative group">
                        <button class="nav-link text-gray-700 hover:text-candlelight-600 transition-colors font-medium flex items-center gap-1">
                            Support
                            <i class="fas fa-chevron-down text-xs transition-transform duration-300"></i>
                        </button>
                        <div class="dropdown-menu w-56">
                            <div class="py-2">
                                <a href="help-and-information.php" class="dropdown-item">
                                    <i class="fas fa-info-circle text-candlelight-600"></i>
                                    <span>Help & Information</span>
                                </a>
                                <a href="blog.php" class="dropdown-item">
                                    <i class="fas fa-blog text-candlelight-600"></i>
                                    <span>Blog</span>
                                </a>
                                <a href="faqs.php" class="dropdown-item">
                                    <i class="fas fa-question-circle text-candlelight-600"></i>
                                    <span>FAQs</span>
                                </a>
                                <a href="contact.php" class="dropdown-item">
                                    <i class="fas fa-envelope text-candlelight-600"></i>
                                    <span>Contact Us</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <a href="volunteer.php" class="nav-link text-gray-700 hover:text-candlelight-600 transition-colors font-medium">Volunteer</a>
                    
                    <a href="donate.php" class="btn-primary">
                        <i class="fas fa-heart mr-2"></i> Donate Now
                    </a>
                </div>
                
                <!-- Mobile Menu Button -->
                <button id="mobile-menu-btn" class="lg:hidden text-gray-700 text-2xl p-2 focus:outline-none" aria-label="Toggle mobile menu" aria-expanded="false" aria-controls="mobile-menu">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>
    </nav>

    <!-- Mobile Menu - COMPLETELY ISOLATED FROM DESKTOP -->
    <div id="mobile-menu" class="fixed inset-0 bg-navy-900 hidden flex-col h-full overflow-y-auto" role="dialog" aria-modal="true" aria-label="Mobile navigation menu">
        
        <!-- Mobile Menu Header -->
        <div class="flex items-center justify-between px-6 py-4 border-b border-white/10 bg-navy-900 sticky top-0 z-10">
            <!-- Logo -->
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center">
                    <img src="images/logo-candlelight.svg" alt="Candlelight Foundation" class="w-8 h-8 object-contain">
                </div>
                <div>
                    <h2 class="font-display font-bold text-lg text-white">Candlelight Foundation</h2>
                    <p class="text-xs text-white/60">For Children With Special Needs</p>
                </div>
            </div>
            
            <!-- Close Button -->
            <button id="mobile-menu-close" class="w-10 h-10 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center text-white transition-all duration-300 hover:rotate-90" aria-label="Close menu">
                <i class="fas fa-times text-lg"></i>
            </button>
        </div>

        <!-- Search Box -->
        <div class="px-6 py-4 border-b border-white/10 bg-navy-900">
            <form action="search.php" method="GET" class="relative">
                <input 
                    type="search" 
                    name="q" 
                    placeholder="Search our website..." 
                    class="w-full bg-white/10 border border-white/20 rounded-xl px-4 py-3 pl-12 text-white placeholder-white/50 focus:outline-none focus:border-candlelight-400 focus:bg-white/15 transition-all"
                    required
                    minlength="2"
                    aria-label="Search website"
                >
                <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-white/50"></i>
                <button type="submit" class="absolute right-3 top-1/2 transform -translate-y-1/2 px-3 py-1 bg-candlelight-600 hover:bg-candlelight-500 text-white text-sm rounded-lg transition-colors">
                    Search
                </button>
            </form>
            <p class="text-xs text-white/40 mt-2">Press Enter or tap Search</p>
        </div>

        <!-- Navigation Links - Mobile Only -->
        <div class="flex-1 px-6 py-4 space-y-1 bg-navy-900">
            <a href="index.php" class="mobile-nav-link flex items-center gap-3 text-white text-xl font-display py-3 border-b border-white/10 hover:text-candlelight-400 hover:pl-2 transition-all">
                <i class="fas fa-home text-candlelight-400 text-sm w-6"></i>
                Home
            </a>
            
            <!-- About Accordion -->
            <div class="mobile-dropdown border-b border-white/10">
                <button class="mobile-dropdown-btn flex items-center justify-between w-full text-white text-xl font-display py-3 hover:text-candlelight-400 transition-colors" aria-expanded="false">
                    <span class="flex items-center gap-3">
                        <i class="fas fa-info-circle text-candlelight-400 text-sm w-6"></i>
                        About
                    </span>
                    <i class="fas fa-chevron-down text-lg transition-transform duration-300"></i>
                </button>
                <div class="mobile-dropdown-content hidden pl-6 space-y-2 pb-3">
                    <a href="about-us.php" class="block text-white/80 text-lg py-2 hover:text-candlelight-400 transition-colors">Who We Are</a>
                    <a href="autism.php" class="block text-white/80 text-lg py-2 hover:text-candlelight-400 transition-colors">What is Autism?</a>
                    <a href="adhd.php" class="block text-white/80 text-lg py-2 hover:text-candlelight-400 transition-colors">What is ADHD?</a>
                    <a href="dyslexia.php" class="block text-white/80 text-lg py-2 hover:text-candlelight-400 transition-colors">What is Dyslexia?</a>
                    <a href="careers.php" class="block text-white/80 text-lg py-2 hover:text-candlelight-400 transition-colors">Careers</a>
                </div>
            </div>

            <!-- What We Do Accordion -->
            <div class="mobile-dropdown border-b border-white/10">
                <button class="mobile-dropdown-btn flex items-center justify-between w-full text-white text-xl font-display py-3 hover:text-candlelight-400 transition-colors" aria-expanded="false">
                    <span class="flex items-center gap-3">
                        <i class="fas fa-hands-helping text-candlelight-400 text-sm w-6"></i>
                        What We Do
                    </span>
                    <i class="fas fa-chevron-down text-lg transition-transform duration-300"></i>
                </button>
                <div class="mobile-dropdown-content hidden pl-6 space-y-2 pb-3">
                    <a href="what-we-offer.php" class="block text-white/80 text-lg py-2 hover:text-candlelight-400 transition-colors">How We Can Help</a>
                    <a href="global-initiatives.php" class="block text-white/80 text-lg py-2 hover:text-candlelight-400 transition-colors">Global Initiatives</a>
                    <a href="therapy-services.php" class="block text-white/80 text-lg py-2 hover:text-candlelight-400 transition-colors">Therapy Services</a>
                    <a href="candlelight-services.php" class="block text-white/80 text-lg py-2 hover:text-candlelight-400 transition-colors">Candlelight Services</a>
                    <a href="events.php" class="block text-white/80 text-lg py-2 hover:text-candlelight-400 transition-colors">Our Events</a>
                </div>
            </div>

            <!-- Department Accordion -->
            <div class="mobile-dropdown border-b border-white/10">
                <button class="mobile-dropdown-btn flex items-center justify-between w-full text-white text-xl font-display py-3 hover:text-candlelight-400 transition-colors" aria-expanded="false">
                    <span class="flex items-center gap-3">
                        <i class="fas fa-building text-candlelight-400 text-sm w-6"></i>
                        Department
                    </span>
                    <i class="fas fa-chevron-down text-lg transition-transform duration-300"></i>
                </button>
                <div class="mobile-dropdown-content hidden pl-6 space-y-2 pb-3">
                    <a href="social-work.php" class="block text-white/80 text-lg py-2 hover:text-candlelight-400 transition-colors">Social Works</a>
                    <a href="dd-team.php" class="block text-white/80 text-lg py-2 hover:text-candlelight-400 transition-colors">Digital Development</a>
                    <a href="operations-team.php" class="block text-white/80 text-lg py-2 hover:text-candlelight-400 transition-colors">Operations</a>
                    <a href="programs-team.php" class="block text-white/80 text-lg py-2 hover:text-candlelight-400 transition-colors">Programs</a>
                    <a href="therapy-team.php" class="block text-white/80 text-lg py-2 hover:text-candlelight-400 transition-colors">Therapy Team</a>
                    <a href="media-team.php" class="block text-white/80 text-lg py-2 hover:text-candlelight-400 transition-colors">Media Team</a>
                </div>
            </div>
            
            <!-- Support Accordion -->
            <div class="mobile-dropdown border-b border-white/10">
                <button class="mobile-dropdown-btn flex items-center justify-between w-full text-white text-xl font-display py-3 hover:text-candlelight-400 transition-colors" aria-expanded="false">
                    <span class="flex items-center gap-3">
                        <i class="fas fa-life-ring text-candlelight-400 text-sm w-6"></i>
                        Support
                    </span>
                    <i class="fas fa-chevron-down text-lg transition-transform duration-300"></i>
                </button>
                <div class="mobile-dropdown-content hidden pl-6 space-y-2 pb-3">
                    <a href="help-and-information.php" class="block text-white/80 text-lg py-2 hover:text-candlelight-400 transition-colors">Help & Information</a>
                    <a href="blog.php" class="block text-white/80 text-lg py-2 hover:text-candlelight-400 transition-colors">Blog</a>
                    <a href="faqs.php" class="block text-white/80 text-lg py-2 hover:text-candlelight-400 transition-colors">FAQs</a>
                    <a href="contact.php" class="block text-white/80 text-lg py-2 hover:text-candlelight-400 transition-colors">Contact Us</a>
                </div>
            </div>

            <a href="volunteer.php" class="mobile-nav-link flex items-center gap-3 text-white text-xl font-display py-3 border-b border-white/10 hover:text-candlelight-400 hover:pl-2 transition-all">
                <i class="fas fa-hand-sparkles text-candlelight-400 text-sm w-6"></i>
                Volunteer
            </a>
        </div>

        <!-- Bottom CTA -->
        <div class="px-6 py-6 border-t border-white/10 bg-navy-900">
            <a href="donate.php" class="btn-primary w-full text-xl text-center justify-center py-4 bg-gradient-to-r from-candlelight-500 to-candlelight-600 hover:from-candlelight-400 hover:to-candlelight-500 rounded-xl shadow-lg shadow-candlelight-500/25">
                <i class="fas fa-heart mr-2"></i> Donate Now
            </a>
            <div class="flex justify-center gap-4 mt-4">
                <a href="tel:+2347045320659" class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center text-white hover:bg-candlelight-600 transition-colors">
                    <i class="fas fa-phone text-sm"></i>
                </a>
                <a href="https://api.whatsapp.com/send?phone=+2347045320659" target="_blank" class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center text-white hover:bg-green-500 transition-colors">
                    <i class="fab fa-whatsapp text-sm"></i>
                </a>
                <a href="mailto:info@candlelightspecialneeds.org" class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center text-white hover:bg-candlelight-600 transition-colors">
                    <i class="fas fa-envelope text-sm"></i>
                </a>
            </div>
        </div>
    </div>

</body>
</html>