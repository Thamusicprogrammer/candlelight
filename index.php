<?php include './includes/header.php'; ?>

<style>
/* Shimmer animation for hero text - restored from old design */
@keyframes shimmer {
    0% { background-position: -1000px 0; }
    100% { background-position: 1000px 0; }
}

.animate-shimmer {
    background-size: 2000px 100%;
    animation: shimmer 3s linear infinite;
}

/* Testimonial card equal heights */
.testimonial-swiper .swiper-slide {
    height: auto;
}

.testimonial-swiper .bg-white\/10 {
    height: 100%;
    display: flex;
    flex-direction: column;
}

.testimonial-swiper p.text-white {
    flex-grow: 1;
}

/* Ensure consistent padding and layout */
.testimonial-swiper .bg-white\/10 {
    min-height: 400px;
}

/* Partners Marquee Animation */
.marquee-container {
    position: relative;
    width: 100%;
    overflow: hidden;
}

.marquee {
    display: flex;
    gap: 2rem;
    width: max-content;
    animation: marquee 30s linear infinite;
}

.marquee:hover {
    animation-play-state: paused;
}

@keyframes marquee {
    0% {
        transform: translateX(0);
    }
    100% {
        transform: translateX(-50%);
    }
}

.partner-logo {
    flex-shrink: 0;
    width: 160px;
    height: 96px;
    background-color: #f3f4f6;
    border-radius: 0.75rem;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    transition: box-shadow 0.3s ease;
}

.partner-logo:hover {
    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
}

.partner-logo img {
    max-height: 100%;
    max-width: 100%;
    object-fit: contain;
    padding: 0.5rem;
}

/* Impact Cards Equal Height */
.impact-card > div {
    height: 100%;
    min-height: 280px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
}

.impact-card h3 {
    margin-top: auto;
}

.impact-card p {
    margin-top: 0.5rem;
}

/* WhatAapp Contact Bar Styling */
.therapy-contact-bar {
    animation: slideInUp 0.6s ease-out;
}

@keyframes slideInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Pulse animation for WhatsApp buttons */
.therapy-contact-bar a {
    animation: pulse-whatsapp 2s infinite;
}

@keyframes pulse-whatsapp {
    0% {
        box-shadow: 0 0 0 0 rgba(37, 211, 102, 0.7);
    }
    70% {
        box-shadow: 0 0 0 10px rgba(37, 211, 102, 0);
    }
    100% {
        box-shadow: 0 0 0 0 rgba(37, 211, 102, 0);
    }
}

/* Stop pulse on hover */
.therapy-contact-bar a:hover {
    animation: none;
}

/* Mobile Responsive - Show on mobile too with smaller size */
@media (max-width: 768px) {
    .therapy-contact-bar {
        display: flex !important;
        bottom: 80px; /* Pushed up on mobile too */
        right: 20px;
        padding: 2px 4px 2px 2px;
    }
    
    .therapy-contact-bar .flex-col {
        display: none; /* Hide text on mobile */
    }
    
    .therapy-contact-bar a {
        width: 48px;
        height: 48px;
    }
}
</style>

<!-- HERO SECTION -->
<section id="home" class="relative min-h-screen flex items-center justify-center overflow-hidden bg-navy-900">
    
    <!-- Crazy Carousel Background -->
    <div class="carousel-container absolute inset-0 z-0">
        <div class="carousel-slide active" style="background-image: url('images/hero-3.webp');"></div>
        <div class="carousel-slide" style="background-image: url('images/family-support.jpg');"></div>
        <div class="carousel-slide" style="background-image: url('images/child-support.jpg');"></div>
        <div class="carousel-slide" style="background-image: url('https://images.unsplash.com/photo-1587616211892-c0e71c553ab2?w=1920&q=80 ');"></div>
    </div>
    
    <!-- Gradient Overlay -->
    <div class="gradient-overlay absolute inset-0 z-[2]"></div>
    
    <!-- Particles -->
    <div id="particles-js" class="absolute inset-0 z-[1]"></div>
    
    <!-- Animated Background Elements -->
    <div class="absolute inset-0 overflow-hidden z-[3] pointer-events-none">
        <div class="absolute top-20 left-10 w-72 h-72 bg-gradient-to-r from-candlelight-400/20 to-orange-500/20 rounded-full blur-3xl animate-float"></div>
        <div class="absolute bottom-20 right-10 w-96 h-96 bg-gradient-to-r from-blue-400/15 to-purple-500/15 rounded-full blur-3xl animate-float" style="animation-delay: 2s;"></div>
        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-gradient-to-r from-orange-400/10 to-pink-500/10 rounded-full blur-3xl animate-pulse-slow"></div>
    </div>
    
    <!-- Hero Content -->
    <div class="relative z-10 container mx-auto px-4 py-32">
        <div class="max-w-5xl mx-auto text-center">
            <!-- Badge -->
            <div class="hero-badge opacity-0 inline-flex items-center gap-2 px-6 py-2 bg-candlelight-500/30 backdrop-blur-md border border-candlelight-400/50 rounded-full text-candlelight-200 text-sm font-semibold mb-8 shadow-lg">
                <i class="fas fa-heart"></i>
                <span>Empowering Children with Special Needs</span>
            </div>
            
            <!-- Main Heading -->
            <h1 class="hero-title opacity-0 font-display text-5xl md:text-7xl lg:text-8xl font-bold text-white mb-6 leading-tight drop-shadow-2xl">
                Every Child Has
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-300 via-orange-400 to-orange-500 animate-shimmer">Potential</span>
            </h1>
            
            <!-- Subheading -->
            <p class="hero-subtitle opacity-0 text-xl md:text-2xl text-gray-200 mb-12 max-w-3xl mx-auto leading-relaxed drop-shadow-lg">
                We provide specialized therapies, education, and comprehensive support to help children with Autism, ADHD, and Dyslexia shine brightly.
            </p>
            
            <!-- CTA Buttons -->
            <div class="hero-ctas opacity-0 flex flex-col sm:flex-row items-center justify-center gap-6">
                <a href="donate.php" class="group relative px-8 py-4 bg-gradient-to-r from-candlelight-500 to-candlelight-600 text-white rounded-full font-semibold text-lg shadow-2xl hover:shadow-candlelight-500/50 transition-all duration-300 hover:scale-105">
                    <span class="relative z-10 flex items-center gap-2">
                        <i class="fas fa-hand-holding-heart"></i>
                        Make a Difference
                    </span>
                </a>
                
                <a href="services.php" class="px-8 py-4 bg-white/20 backdrop-blur-md border-2 border-white/40 text-white rounded-full font-semibold text-lg hover:bg-white/30 transition-all duration-300 hover:scale-105 shadow-xl inline-flex items-center gap-2">
                    <i class="fas fa-arrow-right"></i>
                    Explore Our Services
                </a>
            </div>
            
            <!-- Stats -->
            <div class="hero-stats opacity-0 grid grid-cols-2 md:grid-cols-4 gap-8 mt-20">
                <div class="stat-card bg-white/10 backdrop-blur-md p-6 rounded-2xl border border-white/20 shadow-xl">
                    <div class="text-4xl md:text-5xl font-bold text-candlelight-400 mb-2 counter" data-target="5000">0</div>
                    <div class="text-gray-200 text-sm md:text-base font-medium">Children Empowered</div>
                </div>
                <div class="stat-card bg-white/10 backdrop-blur-md p-6 rounded-2xl border border-white/20 shadow-xl">
                    <div class="text-4xl md:text-5xl font-bold text-candlelight-400 mb-2 counter" data-target="15">0</div>
                    <div class="text-gray-200 text-sm md:text-base font-medium">Years of Impact</div>
                </div>
                <div class="stat-card bg-white/10 backdrop-blur-md p-6 rounded-2xl border border-white/20 shadow-xl">
                    <div class="text-4xl md:text-5xl font-bold text-candlelight-400 mb-2 counter" data-target="12">0</div>
                    <div class="text-gray-200 text-sm md:text-base font-medium">Programs Offered</div>
                </div>
                <div class="stat-card bg-white/10 backdrop-blur-md p-6 rounded-2xl border border-white/20 shadow-xl">
                    <div class="text-4xl md:text-5xl font-bold text-candlelight-400 mb-2 counter" data-target="98">0</div>
                    <div class="text-gray-200 text-sm md:text-base font-medium">Success Rate %</div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Scroll Indicator -->
    <div class="absolute bottom-10 left-1/2 transform -translate-x-1/2 animate-bounce z-10">
        <a href="#about" class="text-white/70 hover:text-white transition-colors">
            <i class="fas fa-chevron-down text-3xl drop-shadow-lg"></i>
        </a>
    </div>
</section>

<!-- ABOUT SECTION -->
<section id="about" class="relative py-32 bg-white overflow-hidden">
    <!-- Decorative Elements -->
    <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-candlelight-100 rounded-full blur-3xl opacity-30 translate-x-1/3 -translate-y-1/3"></div>
    
    <div class="relative max-w-7xl mx-auto px-6">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <!-- Left: Image Collage -->
            <div class="about-visual opacity-0 relative">
                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-4">
                        <div class="h-64 rounded-3xl overflow-hidden shadow-lg">
                            <img src="images/CF5.jpg" alt="Children learning" class="w-full h-full object-cover hover:scale-110 transition-transform duration-700">
                        </div>
                        <div class="h-48 rounded-3xl overflow-hidden shadow-lg">
                            <img src="images/CF4.jpg" alt="Therapy session" class="w-full h-full object-cover hover:scale-110 transition-transform duration-700">
                        </div>
                    </div>
                    <div class="space-y-4 mt-8">
                        <div class="h-48 rounded-3xl overflow-hidden shadow-lg">
                            <img src="images/CF3.jpg" alt="Happy children" class="w-full h-full object-cover hover:scale-110 transition-transform duration-700">
                        </div>
                        <div class="h-64 rounded-3xl overflow-hidden shadow-lg">
                            <img src="images/CF6.jpg" alt="Educational activities" class="w-full h-full object-cover hover:scale-110 transition-transform duration-700">
                        </div>
                    </div>
                </div>
                
                <!-- Floating Badge -->
                <div class="absolute -bottom-6 -right-6 bg-white rounded-2xl shadow-2xl p-6 animate-float">
                    <div class="flex items-center gap-4">
                        <div class="w-16 h-16 bg-gradient-to-br from-candlelight-500 to-candlelight-700 rounded-full flex items-center justify-center">
                            <i class="fas fa-award text-white text-2xl"></i>
                        </div>
                        <div>
                            <div class="font-bold text-2xl text-navy-900">15+</div>
                            <div class="text-sm text-gray-600">Years Experience</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Right: Content -->
            <div class="about-content space-y-6">
                <div class="about-eyebrow opacity-0 inline-flex items-center gap-2 px-6 py-2 bg-candlelight-100 rounded-full text-candlelight-700 font-semibold">
                    <i class="fas fa-heart"></i>
                    <span>About Our Foundation</span>
                </div>
                
                <h2 class="about-title opacity-0 font-display text-4xl md:text-5xl font-bold text-navy-900 leading-tight">
                    Lighting The Way to
                    <span class="text-candlelight-600">Brighter Futures</span>
                </h2>
                
                <p class="about-text opacity-0 text-lg text-gray-600 leading-relaxed">
                    The Candlelight Foundation for Children with Special Needs is a dedicated non-profit organization committed to making a meaningful difference in the lives of children with exceptionalities and their families.
                </p>
                
                <p class="about-text opacity-0 text-lg text-gray-600 leading-relaxed">
                    We understand the unique challenges these children face and the importance of supporting their overall well-being. Our holistic approach encompasses specialized therapies, individualized education, parent training, and mental health support.
                </p>
                
                <!-- Features List -->
                <div class="about-features space-y-4 opacity-0">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-candlelight-100 rounded-full flex items-center justify-center flex-shrink-0 mt-1">
                            <i class="fas fa-check text-candlelight-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-navy-900 mb-1">Evidence-Based Therapies</h3>
                            <p class="text-gray-600">Applied Behavior Analysis (ABA) and specialized interventions</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-candlelight-100 rounded-full flex items-center justify-center flex-shrink-0 mt-1">
                            <i class="fas fa-check text-candlelight-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-navy-900 mb-1">Individualized Education</h3>
                            <p class="text-gray-600">Tailored programs for Autism, ADHD, and Dyslexia</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-candlelight-100 rounded-full flex items-center justify-center flex-shrink-0 mt-1">
                            <i class="fas fa-check text-candlelight-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-navy-900 mb-1">Family Support System</h3>
                            <p class="text-gray-600">Comprehensive training and counseling for parents and caregivers</p>
                        </div>
                    </div>
                </div>
                
                <a href="about-us.php" class="about-cta opacity-0 inline-flex items-center gap-2 px-8 py-4 bg-navy-900 text-white rounded-full font-semibold hover:bg-navy-800 transition-all duration-300 hover:scale-105 shadow-xl">
                    Learn More About Us
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- WHO WE HELP SECTION -->
<section class="relative py-32 bg-gray-50">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <div class="help-eyebrow opacity-0 inline-flex items-center gap-2 px-6 py-2 bg-candlelight-100 rounded-full text-candlelight-700 font-semibold">
                <i class="fas fa-child"></i>
                <span>Who We Serve</span>
            </div>
            <h2 class="help-title opacity-0 font-display text-4xl md:text-5xl font-bold text-navy-900 mt-6 mb-6">
                Supporting Children With
                <span class="text-candlelight-600">Special Needs</span>
            </h2>
        </div>
        
        <div class="grid md:grid-cols-3 gap-8">
            <!-- Autism -->
            <div class="help-card opacity-0 bg-white rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 border border-gray-100">
                <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-700 rounded-2xl flex items-center justify-center mb-6">
                    <i class="fas fa-puzzle-piece text-white text-2xl"></i>
                </div>
                <h3 class="font-display text-2xl font-bold text-navy-900 mb-4">Autism Spectrum</h3>
                <p class="text-gray-600 mb-4 leading-relaxed">
                    Specialized programs using evidence-based ABA therapy to improve communication, social skills, and daily living activities.
                </p>
                <ul class="space-y-2 text-gray-600">
                    <li class="flex items-start gap-2">
                        <i class="fas fa-check text-blue-500 mt-1"></i>
                        <span>Social skills development</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="fas fa-check text-blue-500 mt-1"></i>
                        <span>Communication therapy</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="fas fa-check text-blue-500 mt-1"></i>
                        <span>Sensory integration</span>
                    </li>
                </ul>
            </div>
            
            <!-- ADHD -->
            <div class="help-card opacity-0 bg-white rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 border border-gray-100" style="transition-delay: 0.1s">
                <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-green-700 rounded-2xl flex items-center justify-center mb-6">
                    <i class="fas fa-bolt text-white text-2xl"></i>
                </div>
                <h3 class="font-display text-2xl font-bold text-navy-900 mb-4">ADHD</h3>
                <p class="text-gray-600 mb-4 leading-relaxed">
                    Behavioral interventions and strategies to help children focus, manage impulses, and develop organizational skills.
                </p>
                <ul class="space-y-2 text-gray-600">
                    <li class="flex items-start gap-2">
                        <i class="fas fa-check text-green-500 mt-1"></i>
                        <span>Focus enhancement techniques</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="fas fa-check text-green-500 mt-1"></i>
                        <span>Executive function training</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="fas fa-check text-green-500 mt-1"></i>
                        <span>Behavior management</span>
                    </li>
                </ul>
            </div>
            
            <!-- Dyslexia -->
            <div class="help-card opacity-0 bg-white rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 border border-gray-100" style="transition-delay: 0.2s">
                <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-purple-700 rounded-2xl flex items-center justify-center mb-6">
                    <i class="fas fa-book-reader text-white text-2xl"></i>
                </div>
                <h3 class="font-display text-2xl font-bold text-navy-900 mb-4">Dyslexia</h3>
                <p class="text-gray-600 mb-4 leading-relaxed">
                    Specialized reading programs and multisensory learning approaches to help children overcome reading challenges.
                </p>
                <ul class="space-y-2 text-gray-600">
                    <li class="flex items-start gap-2">
                        <i class="fas fa-check text-purple-500 mt-1"></i>
                        <span>Phonics-based instruction</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="fas fa-check text-purple-500 mt-1"></i>
                        <span>Multisensory learning</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="fas fa-check text-purple-500 mt-1"></i>
                        <span>Reading comprehension</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- TESTIMONIALS SECTION -->
<section class="relative py-32 bg-navy-900 overflow-hidden">
    <!-- Background Pattern -->
    <div class="absolute inset-0 opacity-5">
        <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg \'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'1\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
    </div>
    
    <div class="relative max-w-7xl mx-auto px-6">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <div class="testimonial-eyebrow opacity-0 inline-flex items-center gap-2 px-6 py-2 bg-candlelight-500/20 backdrop-blur-sm border border-candlelight-400/30 rounded-full text-candlelight-300 font-semibold">
                <i class="fas fa-quote-left"></i>
                <span>Success Stories</span>
            </div>
            <h2 class="testimonial-title opacity-0 font-display text-4xl md:text-5xl font-bold text-white mt-6 mb-6">
                Hear From Our
                <span class="text-candlelight-400">Amazing Families</span>
            </h2>
            <p class="testimonial-subtitle opacity-0 text-lg text-gray-300">
                Real stories from parents and caregivers whose lives have been transformed through our programs.
            </p>
        </div>
        
        <!-- Testimonials Swiper -->
        <div class="testimonial-swiper opacity-0 swiper">
            <div class="swiper-wrapper pb-16 items-stretch">
                <!-- Testimonial 1 -->
                <div class="swiper-slide h-auto">
                    <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-3xl p-8 md:p-12 h-full flex flex-col">
                        <div class="flex items-center mb-6">
                            <i class="fas fa-quote-left text-candlelight-400 text-4xl mr-4"></i>
                            <div class="flex text-candlelight-400 text-xl">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star ml-1"></i>
                                <i class="fas fa-star ml-1"></i>
                                <i class="fas fa-star ml-1"></i>
                                <i class="fas fa-star ml-1"></i>
                            </div>
                        </div>
                        <p class="text-white text-xl leading-relaxed mb-8 flex-grow">
                            "Candlelight Foundation has been a blessing to our family. The personalized therapy sessions and parent training workshops have given us the tools and confidence to support our son's development. We've seen remarkable progress in just six months."
                        </p>
                        <div class="flex items-center mt-auto">
                            <div class="w-16 h-16 bg-gradient-to-br from-candlelight-500 to-candlelight-700 rounded-full flex items-center justify-center text-white text-xl font-bold mr-4">
                                AS
                            </div>
                            <div>
                                <h4 class="text-white font-bold text-lg">Adeyemi Sarah</h4>
                                <p class="text-gray-300 text-sm">Parent of Child with Autism</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Testimonial 2 -->
                <div class="swiper-slide h-auto">
                    <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-3xl p-8 md:p-12 h-full flex flex-col">
                        <div class="flex items-center mb-6">
                            <i class="fas fa-quote-left text-candlelight-400 text-4xl mr-4"></i>
                            <div class="flex text-candlelight-400 text-xl">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star ml-1"></i>
                                <i class="fas fa-star ml-1"></i>
                                <i class="fas fa-star ml-1"></i>
                                <i class="fas fa-star ml-1"></i>
                            </div>
                        </div>
                        <p class="text-white text-xl leading-relaxed mb-8 flex-grow">
                            "The educational programs at Candlelight have transformed my daughter's learning experience. The teachers understand her dyslexia and use innovative methods that make learning enjoyable. She's now reading confidently!"
                        </p>
                        <div class="flex items-center mt-auto">
                            <div class="w-16 h-16 bg-gradient-to-br from-navy-500 to-navy-700 rounded-full flex items-center justify-center text-white text-xl font-bold mr-4">
                                OJ
                            </div>
                            <div>
                                <h4 class="text-white font-bold text-lg">Okonkwo James</h4>
                                <p class="text-gray-300 text-sm">Parent of Child with Dyslexia</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Testimonial 3 -->
                <div class="swiper-slide h-auto">
                    <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-3xl p-8 md:p-12 h-full flex flex-col">
                        <div class="flex items-center mb-6">
                            <i class="fas fa-quote-left text-candlelight-400 text-4xl mr-4"></i>
                            <div class="flex text-candlelight-400 text-xl">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star ml-1"></i>
                                <i class="fas fa-star ml-1"></i>
                                <i class="fas fa-star ml-1"></i>
                                <i class="fas fa-star ml-1"></i>
                            </div>
                        </div>
                        <p class="text-white text-xl leading-relaxed mb-8 flex-grow">
                            "As a single parent navigating ADHD with my son, I felt overwhelmed. The mental health counseling and wellness coaching have been life-changing. The staff truly cares about our family's well-being."
                        </p>
                        <div class="flex items-center mt-auto">
                            <div class="w-16 h-16 bg-gradient-to-br from-candlelight-500 to-candlelight-700 rounded-full flex items-center justify-center text-white text-xl font-bold mr-4">
                                ME
                            </div>
                            <div>
                                <h4 class="text-white font-bold text-lg">Mohammed Esther</h4>
                                <p class="text-gray-300 text-sm">Parent of Child with ADHD</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </div>
</section>

<!-- IMPACT/STATS SECTION -->
<section id="impact" class="relative py-32 bg-gradient-to-br from-candlelight-500 via-candlelight-600 to-candlelight-700 overflow-hidden">
    <!-- Decorative Elements -->
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute top-0 left-0 w-96 h-96 bg-white/10 rounded-full blur-3xl -ml-48 -mt-48"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-navy-900/20 rounded-full blur-3xl -mr-48 -mb-48"></div>
    </div>
    
    <div class="relative max-w-7xl mx-auto px-6">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <h2 class="impact-title opacity-0 font-display text-4xl md:text-5xl font-bold text-white mb-6">
                Our Impact in Numbers
            </h2>
            <p class="impact-subtitle opacity-0 text-xl text-white/90">
                Measurable results that reflect our commitment to empowering children and families.
            </p>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8 items-stretch">
            <div class="impact-card opacity-0 text-center">
                <div class="bg-white/20 backdrop-blur-md border border-white/30 rounded-3xl p-8">
                    <div class="text-6xl font-bold text-white mb-4 counter-impact" data-target="5000">0</div>
                    <h3 class="text-xl font-bold text-white mb-2">Children Empowered</h3>
                    <p class="text-white/80">Lives transformed through our programs</p>
                </div>
            </div>
            
            <div class="impact-card opacity-0 text-center" style="transition-delay: 0.1s">
                <div class="bg-white/20 backdrop-blur-md border border-white/30 rounded-3xl p-8">
                    <div class="text-6xl font-bold text-white mb-4 counter-impact" data-target="3500">0</div>
                    <h3 class="text-xl font-bold text-white mb-2">Families Supported</h3>
                    <p class="text-white/80">Parents trained and counseled</p>
                </div>
            </div>
            
            <div class="impact-card opacity-0 text-center" style="transition-delay: 0.2s">
                <div class="bg-white/20 backdrop-blur-md border border-white/30 rounded-3xl p-8">
                    <div class="text-6xl font-bold text-white mb-4 counter-impact" data-target="25000">0</div>
                    <h3 class="text-xl font-bold text-white mb-2">Therapy Sessions</h3>
                    <p class="text-white/80">Hours of specialized support</p>
                </div>
            </div>
            
            <div class="impact-card opacity-0 text-center" style="transition-delay: 0.3s">
                <div class="bg-white/20 backdrop-blur-md border border-white/30 rounded-3xl p-8">
                    <div class="text-6xl font-bold text-white mb-4"><span class="counter-impact" data-target="98">0</span>%</div>
                    <h3 class="text-xl font-bold text-white mb-2">Success Rate</h3>
                    <p class="text-white/80">Parent satisfaction rating</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- PARTNERS MARQUEE -->
<section class="py-16 bg-white overflow-hidden">
    <div class="max-w-7xl mx-auto px-6 mb-8">
        <div class="text-center">
            <h3 class="partners-title opacity-0 font-display text-3xl font-bold text-navy-900 mb-4">Trusted Partners & Collaborators</h3>
            <p class="partners-subtitle opacity-0 text-gray-600">Working together to create a brighter future for children with special needs</p>
        </div>
    </div>
    
    <div class="marquee-container">
        <div class="marquee">
            <!-- Partner logos repeated twice for seamless loop -->
            <?php 
            $partners = [
                'images/partner2.webp',
                'images/partner3.webp', 
                'images/partner4.webp',
                'images/partner5.webp',
                'images/partner6.webp',
                'images/candle-liight-intitute.webp'
            ];
            foreach(array_merge($partners, $partners) as $partner): 
            ?>
            <div class="partner-logo">
                <img src="<?= $partner ?>" alt="Partner Logo">
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CONTACT SECTION -->
<section id="contact" class="relative py-32 bg-white overflow-hidden">
    <div class="max-w-7xl mx-auto px-6">
        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-16">
                <div class="contact-eyebrow opacity-0 inline-flex items-center gap-2 px-6 py-2 bg-navy-100 rounded-full text-navy-700 font-semibold">
                    <i class="fas fa-envelope"></i>
                    <span>Get In Touch</span>
                </div>
                <h2 class="contact-title opacity-0 font-display text-4xl md:text-5xl font-bold text-navy-900 mt-6 mb-6">
                    Let's Start a
                    <span class="text-candlelight-600">Conversation</span>
                </h2>
                <p class="contact-subtitle opacity-0 text-lg text-gray-600">
                    Whether you need support for your child, want to volunteer, or have questions, we're here to help.
                </p>
            </div>
            
            <div class="grid lg:grid-cols-3 gap-8">
                <!-- Contact Info -->
                <div class="contact-info opacity-0 space-y-6">
                    <div class="bg-gradient-to-br from-candlelight-50 to-white rounded-2xl p-6 border-2 border-candlelight-100 hover:shadow-lg transition-shadow">
                        <div class="w-12 h-12 bg-candlelight-500 rounded-xl flex items-center justify-center mb-4">
                            <i class="fas fa-map-marker-alt text-white text-xl"></i>
                        </div>
                        <h3 class="font-bold text-navy-900 mb-2">Nigeria Office</h3>
                        <p class="text-gray-600">8B Fola Osibo Rd, Lekki Phase 1, Lagos, Nigeria</p>
                    </div>
                    
                    <div class="bg-gradient-to-br from-navy-50 to-white rounded-2xl p-6 border-2 border-navy-100 hover:shadow-lg transition-shadow">
                        <div class="w-12 h-12 bg-navy-500 rounded-xl flex items-center justify-center mb-4">
                            <i class="fas fa-map-marker-alt text-white text-xl"></i>
                        </div>
                        <h3 class="font-bold text-navy-900 mb-2">USA Office</h3>
                        <p class="text-gray-600">1603 Capitol Ave Ste 415 #187232, Cheyenne, WY 82001</p>
                    </div>
                    
                    <div class="bg-gradient-to-br from-candlelight-50 to-white rounded-2xl p-6 border-2 border-candlelight-100 hover:shadow-lg transition-shadow">
                        <div class="w-12 h-12 bg-candlelight-500 rounded-xl flex items-center justify-center mb-4">
                            <i class="fas fa-phone text-white text-xl"></i>
                        </div>
                        <h3 class="font-bold text-navy-900 mb-2">Phone</h3>
                        <p class="text-gray-600">NG: +234 704 532 0659</p>
                        <p class="text-gray-600">US: +1 307 220 9397</p>
                    </div>
                    
                    <div class="bg-gradient-to-br from-navy-50 to-white rounded-2xl p-6 border-2 border-navy-100 hover:shadow-lg transition-shadow">
                        <div class="w-12 h-12 bg-navy-500 rounded-xl flex items-center justify-center mb-4">
                            <i class="fas fa-envelope text-white text-xl"></i>
                        </div>
                        <h3 class="font-bold text-navy-900 mb-2">Email</h3>
                        <p class="text-gray-600">info@candlelightspecialneeds.org</p>
                    </div>
                </div>
                
                <!-- Contact Form -->
                <div class="contact-form opacity-0 lg:col-span-2">
                    <form id="contact-form" class="bg-gray-50 rounded-2xl p-8 md:p-12 border border-gray-200">
                        <div class="grid md:grid-cols-2 gap-6 mb-6">
                            <div class="relative">
                                <input type="text" id="name" required class="peer w-full px-4 py-4 rounded-xl border-2 border-gray-200 focus:border-candlelight-500 focus:outline-none bg-white transition-colors" placeholder=" ">
                                <label for="name" class="absolute left-4 top-4 text-gray-500 transition-all peer-focus:-top-2 peer-focus:text-xs peer-focus:text-candlelight-600 peer-focus:bg-white peer-focus:px-1 peer-not-placeholder-shown:-top-2 peer-not-placeholder-shown:text-xs peer-not-placeholder-shown:bg-white peer-not-placeholder-shown:px-1">Full Name</label>
                            </div>
                            
                            <div class="relative">
                                <input type="email" id="email" required class="peer w-full px-4 py-4 rounded-xl border-2 border-gray-200 focus:border-candlelight-500 focus:outline-none bg-white transition-colors" placeholder=" ">
                                <label for="email" class="absolute left-4 top-4 text-gray-500 transition-all peer-focus:-top-2 peer-focus:text-xs peer-focus:text-candlelight-600 peer-focus:bg-white peer-focus:px-1 peer-not-placeholder-shown:-top-2 peer-not-placeholder-shown:text-xs peer-not-placeholder-shown:bg-white peer-not-placeholder-shown:px-1">Email Address</label>
                            </div>
                        </div>
                        
                        <div class="grid md:grid-cols-2 gap-6 mb-6">
                            <div class="relative">
                                <input type="tel" id="phone" required class="peer w-full px-4 py-4 rounded-xl border-2 border-gray-200 focus:border-candlelight-500 focus:outline-none bg-white transition-colors" placeholder=" ">
                                <label for="phone" class="absolute left-4 top-4 text-gray-500 transition-all peer-focus:-top-2 peer-focus:text-xs peer-focus:text-candlelight-600 peer-focus:bg-white peer-focus:px-1 peer-not-placeholder-shown:-top-2 peer-not-placeholder-shown:text-xs peer-not-placeholder-shown:bg-white peer-not-placeholder-shown:px-1">Phone Number</label>
                            </div>
                            
                            <div class="relative">
                                <select id="subject" required class="peer w-full px-4 py-4 rounded-xl border-2 border-gray-200 focus:border-candlelight-500 focus:outline-none bg-white transition-colors">
                                    <option value="" disabled selected></option>
                                    <option value="support">Need Support for My Child</option>
                                    <option value="volunteer">Volunteering Opportunities</option>
                                    <option value="donation">Donation Inquiry</option>
                                    <option value="partnership">Partnership</option>
                                    <option value="other">Other</option>
                                </select>
                                <label for="subject" class="absolute left-4 top-4 text-gray-500 transition-all peer-focus:-top-2 peer-focus:text-xs peer-focus:text-candlelight-600 peer-focus:bg-white peer-focus:px-1 peer-not-placeholder-shown:-top-2 peer-not-placeholder-shown:text-xs peer-not-placeholder-shown:bg-white peer-not-placeholder-shown:px-1">Subject</label>
                            </div>
                        </div>
                        
                        <div class="relative mb-6">
                            <textarea id="message" required class="peer w-full px-4 py-4 rounded-xl border-2 border-gray-200 focus:border-candlelight-500 focus:outline-none bg-white transition-colors resize-none" rows="6" placeholder=" "></textarea>
                            <label for="message" class="absolute left-4 top-4 text-gray-500 transition-all peer-focus:-top-2 peer-focus:text-xs peer-focus:text-candlelight-600 peer-focus:bg-white peer-focus:px-1 peer-not-placeholder-shown:-top-2 peer-not-placeholder-shown:text-xs peer-not-placeholder-shown:bg-white peer-not-placeholder-shown:px-1">Your Message</label>
                        </div>
                        
                        <button type="submit" class="w-full md:w-auto px-8 py-4 bg-gradient-to-r from-candlelight-500 to-candlelight-600 text-white rounded-xl font-semibold text-lg hover:from-candlelight-600 hover:to-candlelight-700 transition-all duration-300 shadow-xl hover:shadow-2xl inline-flex items-center justify-center gap-2">
                            <i class="fas fa-paper-plane"></i>
                            Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Floating Contact Bar -->
<div class="therapy-contact-bar hidden md:flex fixed bottom-24 right-6 z-50 items-center gap-4 bg-white rounded-full shadow-2xl p-2 pr-6 border border-gray-100 hover:shadow-3xl transition-all duration-300">
    <div class="flex flex-col items-end mr-2">
        <span class="text-xs text-gray-500 font-semibold uppercase tracking-wider">Need Help?</span>
        <span class="text-sm font-bold text-navy-900">Chat with us</span>
    </div>
    
    <!-- Nigeria WhatsApp -->
    <a href="https://api.whatsapp.com/send?phone=2347045320659&text=Hello%20Candlelight%20Foundation" 
       target="_blank" 
       class="group relative w-12 h-12 bg-green-500 rounded-full flex items-center justify-center text-white hover:bg-green-600 transition-all duration-300 hover:scale-110 shadow-lg"
       title="Contact Nigeria Office">
        <i class="fab fa-whatsapp text-2xl"></i>
        <span class="absolute -top-8 left-1/2 transform -translate-x-1/2 bg-navy-900 text-white text-xs py-1 px-2 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap">NG</span>
    </a>
    
    <!-- USA WhatsApp -->
    <a href="https://api.whatsapp.com/send?phone=13072209397&text=Hello%20Candlelight%20Foundation" 
       target="_blank" 
       class="group relative w-12 h-12 bg-blue-600 rounded-full flex items-center justify-center text-white hover:bg-blue-700 transition-all duration-300 hover:scale-110 shadow-lg"
       title="Contact USA Office">
        <i class="fab fa-whatsapp text-2xl"></i>
        <span class="absolute -top-8 left-1/2 transform -translate-x-1/2 bg-navy-900 text-white text-xs py-1 px-2 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap">US</span>
    </a>
</div>

<!-- SCRIPTS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/animejs/3.2.1/anime.min.js "></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js "></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const prefersReducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    
    // Initialize Swiper for testimonials
    new Swiper('.testimonial-swiper', {
        slidesPerView: 1,
        spaceBetween: 30,
        loop: true,
        autoplay: {
            delay: 5000,
            disableOnInteraction: false,
        },
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
        },
        breakpoints: {
            768: {
                slidesPerView: 2,
            },
            1024: {
                slidesPerView: 3,
            }
        }
    });
    
    // Carousel functionality
    const slides = document.querySelectorAll('.carousel-slide');
    let currentSlide = 0;
    
    function nextSlide() {
        slides[currentSlide].classList.remove('active');
        currentSlide = (currentSlide + 1) % slides.length;
        slides[currentSlide].classList.add('active');
    }
    
    setInterval(nextSlide, 6000);
    
    // Counter animation
    function animateCounter(el) {
        const target = parseInt(el.getAttribute('data-target'));
        const duration = 2000;
        const step = target / (duration / 16);
        let current = 0;
        
        const timer = setInterval(() => {
            current += step;
            if (current >= target) {
                el.textContent = target.toLocaleString();
                clearInterval(timer);
            } else {
                el.textContent = Math.floor(current).toLocaleString();
            }
        }, 16);
    }
    
    // Intersection Observer for counters
    const counterObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateCounter(entry.target);
                counterObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });
    
    document.querySelectorAll('.counter, .counter-impact').forEach(counter => counterObserver.observe(counter));
    
    if (!prefersReducedMotion) {
        // Hero entrance animations
        anime.timeline({ easing: "cubicBezier(0.22, 1, 0.36, 1)" })
            .add({ targets: ".hero-badge", opacity: [0, 1], translateY: [20, 0], duration: 800 })
            .add({ targets: ".hero-title", opacity: [0, 1], translateY: [40, 0], duration: 1000 }, "-=600")
            .add({ targets: ".hero-subtitle", opacity: [0, 1], translateY: [30, 0], duration: 800 }, "-=600")
            .add({ targets: ".hero-ctas", opacity: [0, 1], translateY: [20, 0], duration: 600 }, "-=400")
            .add({ targets: ".hero-stats", opacity: [0, 1], translateY: [30, 0], duration: 800 }, "-=400");
        
        // Scroll reveal observer
        const observerOptions = { threshold: 0.15, rootMargin: "0px 0px -100px 0px" };
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting && !entry.target.classList.contains('animated')) {
                    entry.target.classList.add('animated');
                    
                    if (entry.target.classList.contains('about-visual')) {
                        anime({
                            targets: entry.target,
                            opacity: [0, 1],
                            translateX: [-50, 0],
                            duration: 1000,
                            easing: "cubicBezier(0.22, 1, 0.36, 1)"
                        });
                    }
                    
                    if (entry.target.classList.contains('about-eyebrow')) {
                        anime.timeline({ easing: "cubicBezier(0.22, 1, 0.36, 1)" })
                            .add({ targets: ".about-eyebrow", opacity: [0, 1], translateY: [10, 0], duration: 600 })
                            .add({ targets: ".about-title", opacity: [0, 1], translateY: [20, 0], duration: 800 }, "-=300")
                            .add({ targets: ".about-text", opacity: [0, 1], translateY: [20, 0], duration: 600, delay: anime.stagger(100) }, "-=400")
                            .add({ targets: ".about-features", opacity: [0, 1], translateY: [30, 0], duration: 800 }, "-=300")
                            .add({ targets: ".about-cta", opacity: [0, 1], scale: [0.9, 1], duration: 600 }, "-=200");
                    }
                    
                    if (entry.target.classList.contains('help-eyebrow')) {
                        anime.timeline({ easing: "cubicBezier(0.22, 1, 0.36, 1)" })
                            .add({ targets: ".help-eyebrow", opacity: [0, 1], translateY: [10, 0], duration: 600 })
                            .add({ targets: ".help-title", opacity: [0, 1], translateY: [20, 0], duration: 800 }, "-=300")
                            .add({ targets: ".help-card", opacity: [0, 1], translateY: [40, 0], duration: 800, delay: anime.stagger(150) }, "-=400");
                    }
                    
                    if (entry.target.classList.contains('testimonial-eyebrow')) {
                        anime.timeline({ easing: "cubicBezier(0.22, 1, 0.36, 1)" })
                            .add({ targets: ".testimonial-eyebrow", opacity: [0, 1], translateY: [10, 0], duration: 600 })
                            .add({ targets: ".testimonial-title", opacity: [0, 1], translateY: [20, 0], duration: 800 }, "-=300")
                            .add({ targets: ".testimonial-subtitle", opacity: [0, 1], translateY: [15, 0], duration: 600 }, "-=400")
                            .add({ targets: ".testimonial-swiper", opacity: [0, 1], translateY: [30, 0], duration: 1000 }, "-=300");
                    }
                    
                    if (entry.target.classList.contains('impact-title')) {
                        anime.timeline({ easing: "cubicBezier(0.22, 1, 0.36, 1)" })
                            .add({ targets: ".impact-title", opacity: [0, 1], translateY: [20, 0], duration: 800 })
                            .add({ targets: ".impact-subtitle", opacity: [0, 1], translateY: [15, 0], duration: 600 }, "-=400")
                            .add({ targets: ".impact-card", opacity: [0, 1], translateY: [40, 0], duration: 800, delay: anime.stagger(100) }, "-=300");
                    }
                    
                    if (entry.target.classList.contains('partners-title')) {
                        anime.timeline({ easing: "cubicBezier(0.22, 1, 0.36, 1)" })
                            .add({ targets: ".partners-title", opacity: [0, 1], translateY: [20, 0], duration: 800 })
                            .add({ targets: ".partners-subtitle", opacity: [0, 1], translateY: [15, 0], duration: 600 }, "-=400");
                    }
                    
                    if (entry.target.classList.contains('contact-eyebrow')) {
                        anime.timeline({ easing: "cubicBezier(0.22, 1, 0.36, 1)" })
                            .add({ targets: ".contact-eyebrow", opacity: [0, 1], translateY: [10, 0], duration: 600 })
                            .add({ targets: ".contact-title", opacity: [0, 1], translateY: [20, 0], duration: 800 }, "-=300")
                            .add({ targets: ".contact-subtitle", opacity: [0, 1], translateY: [15, 0], duration: 600 }, "-=400")
                            .add({ targets: ".contact-info", opacity: [0, 1], translateX: [-30, 0], duration: 800 }, "-=300")
                            .add({ targets: ".contact-form", opacity: [0, 1], translateX: [30, 0], duration: 800 }, "-=600");
                    }
                }
            });
        }, observerOptions);
        
        // Observe elements
        document.querySelectorAll('.about-visual, .about-eyebrow, .help-eyebrow, .testimonial-eyebrow, .impact-title, .partners-title, .contact-eyebrow').forEach(el => observer.observe(el));
    } else {
        // Show all elements if reduced motion preferred
        document.querySelectorAll('.opacity-0').forEach(el => el.style.opacity = '1');
    }
});
</script>

<?php include './includes/footer.php'; ?>