<?php include './includes/header.php'; ?>

    <!-- Hero Section -->
    <section id="home" class="relative min-h-screen flex items-center justify-center overflow-hidden">
        
        <!-- Crazy Carousel Background -->
        <div class="carousel-container">
            <div class="carousel-slide active" style="background-image: url('images/hero-3.webp');"></div>
            <div class="carousel-slide" style="background-image: url('images/family-support.jpg');"></div>
            <div class="carousel-slide" style="background-image: url('images/child-support.jpg');"></div>
            <div class="carousel-slide" style="background-image: url('https://images.unsplash.com/photo-1587616211892-c0e71c553ab2?w=1920&q=80');"></div>
        </div>
        
        <!-- Gradient Overlay (stronger for readability) -->
        <div class="gradient-overlay"></div>
        
        <!-- Enhanced Particles Background -->
        <div id="particles-js"></div>
        
        <!-- Animated Background Elements -->
        <div class="absolute inset-0 overflow-hidden" style="z-index: 3; pointer-events: none;">
            <div class="absolute top-20 left-10 w-72 h-72 bg-gradient-to-r from-yellow-400/20 to-orange-500/20 rounded-full blur-3xl animate-float"></div>
            <div class="absolute bottom-20 right-10 w-96 h-96 bg-gradient-to-r from-blue-400/15 to-purple-500/15 rounded-full blur-3xl animate-float" style="animation-delay: 2s;"></div>
            <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-gradient-to-r from-orange-400/10 to-pink-500/10 rounded-full blur-3xl animate-pulse-slow"></div>
        </div>
        
        <!-- Hero Content -->
        <div class="relative z-10 container mx-auto px-4 py-32" style="z-index: 10;">
            <div class="max-w-5xl mx-auto text-center">
                <!-- Badge -->
                <div data-aos="fade-down" data-aos-duration="1000">
                    <span class="inline-block px-6 py-2 bg-orange-500/30 backdrop-blur-md border border-orange-400/50 rounded-full text-orange-200 text-sm font-semibold mb-8 shadow-lg">
                        <i class="fas fa-heart mr-2"></i> Empowering Children with Special Needs
                    </span>
                </div>
                
                <!-- Main Heading -->
                <h1 class="font-display text-5xl md:text-7xl lg:text-8xl font-bold text-white mb-6 leading-tight drop-shadow-2xl" data-aos="fade-up" data-aos-delay="200">
                    Every Child Has
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-300 via-orange-400 to-orange-500 animate-shimmer">
                        Potential
                    </span>
                </h1>
                
                <!-- Subheading -->
                <p class="text-xl md:text-2xl text-gray-200 mb-12 max-w-3xl mx-auto leading-relaxed drop-shadow-lg" data-aos="fade-up" data-aos-delay="400">
                    We provide specialized therapies, education, and comprehensive support to help children with Autism, ADHD, and Dyslexia shine brightly.
                </p>
                
                <!-- CTA Buttons -->
                <div class="flex flex-col sm:flex-row items-center justify-center gap-6" data-aos="fade-up" data-aos-delay="600">
                    <a href="#donate" class="group relative px-8 py-4 bg-gradient-to-r from-orange-500 to-orange-600 text-white rounded-full font-semibold text-lg shadow-2xl hover:shadow-orange-500/50 transition-all duration-300 hover:scale-105">
                        <span class="relative z-10 flex items-center">
                            <i class="fas fa-hand-holding-heart mr-3"></i>
                            Make a Difference
                        </span>
                        <div class="absolute inset-0 bg-gradient-to-r from-orange-600 to-orange-700 rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    </a>
                    
                    <a href="#services" class="px-8 py-4 bg-white/20 backdrop-blur-md border-2 border-white/40 text-white rounded-full font-semibold text-lg hover:bg-white/30 transition-all duration-300 hover:scale-105 shadow-xl">
                        <i class="fas fa-arrow-right mr-3"></i>
                        Explore Our Services
                    </a>
                </div>
                
                <!-- Stats -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-8 mt-20" data-aos="fade-up" data-aos-delay="800">
                    <div class="stat-card bg-white/10 backdrop-blur-md p-6 rounded-2xl border border-white/20 shadow-xl">
                        <div class="text-4xl md:text-5xl font-bold text-orange-400 mb-2 counter" data-target="5000">0</div>
                        <div class="text-gray-200 text-sm md:text-base font-medium">Children Empowered</div>
                    </div>
                    <div class="stat-card bg-white/10 backdrop-blur-md p-6 rounded-2xl border border-white/20 shadow-xl">
                        <div class="text-4xl md:text-5xl font-bold text-orange-400 mb-2 counter" data-target="15">0</div>
                        <div class="text-gray-200 text-sm md:text-base font-medium">Years of Impact</div>
                    </div>
                    <div class="stat-card bg-white/10 backdrop-blur-md p-6 rounded-2xl border border-white/20 shadow-xl">
                        <div class="text-4xl md:text-5xl font-bold text-orange-400 mb-2 counter" data-target="12">0</div>
                        <div class="text-gray-200 text-sm md:text-base font-medium">Programs Offered</div>
                    </div>
                    <div class="stat-card bg-white/10 backdrop-blur-md p-6 rounded-2xl border border-white/20 shadow-xl">
                        <div class="text-4xl md:text-5xl font-bold text-orange-400 mb-2 counter" data-target="98">0</div>
                        <div class="text-gray-200 text-sm md:text-base font-medium">Success Rate %</div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Scroll Indicator -->
        <div class="absolute bottom-10 left-1/2 transform -translate-x-1/2 animate-bounce" style="z-index: 10;">
            <a href="#about" class="text-white/70 hover:text-white transition-colors">
                <i class="fas fa-chevron-down text-3xl drop-shadow-lg"></i>
            </a>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-24 bg-gradient-to-b from-white to-gray-50 relative overflow-hidden">
        <!-- Decorative Elements -->
        <div class="absolute top-0 right-0 w-96 h-96 bg-candlelight-100 rounded-full blur-3xl opacity-30 -mr-48 -mt-48"></div>
        
        <div class="container mx-auto px-4 relative z-10">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <!-- Left: Image Collage -->
                <div class="relative" data-aos="fade-right">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-4">
                            <div class="image-card h-64 bg-gradient-to-br from-candlelight-400 to-candlelight-600 rounded-3xl overflow-hidden">
                                <img src="images/CF5.jpg" alt="Children learning" class="w-full h-full object-cover hover:scale-110 transition-transform duration-700">
                            </div>
                            <div class="image-card h-48 bg-gradient-to-br from-navy-400 to-navy-600 rounded-3xl overflow-hidden">
                                <img src="images/CF4.jpg" alt="Therapy session" class="w-full h-full object-cover hover:scale-110 transition-transform duration-700">
                            </div>
                        </div>
                        <div class="space-y-4 mt-8">
                            <div class="image-card h-48 bg-gradient-to-br from-navy-400 to-navy-600 rounded-3xl overflow-hidden">
                                <img src="images/CF3.jpg" alt="Happy children" class="w-full h-full object-cover hover:scale-110 transition-transform duration-700">
                            </div>
                            <div class="image-card h-64 bg-gradient-to-br from-candlelight-400 to-candlelight-600 rounded-3xl overflow-hidden">
                                <img src="images/CF6.jpg" alt="Educational activities" class="w-full h-full object-cover hover:scale-110 transition-transform duration-700">
                            </div>
                        </div>
                    </div>
                    
                    <!-- Floating Badge -->
                    <div class="absolute -bottom-6 -right-6 bg-white rounded-2xl shadow-2xl p-6 animate-float">
                        <div class="flex items-center space-x-4">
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
                <div data-aos="fade-left">
                    <div class="inline-block px-6 py-2 bg-candlelight-100 rounded-full text-candlelight-700 font-semibold mb-6">
                        <i class="fas fa-heart mr-2"></i> About Our Foundation
                    </div>
                    
                    <h2 class="font-display text-4xl md:text-5xl font-bold text-navy-900 mb-6 leading-tight">
                        Lighting The Way to
                        <span class="text-candlelight-600">Brighter Futures</span>
                    </h2>
                    
                    <p class="text-lg text-gray-600 mb-6 leading-relaxed">
                        The Candlelight Foundation for Children with Special Needs is a dedicated non-profit organization committed to making a meaningful difference in the lives of children with exceptionalities and their families.
                    </p>
                    
                    <p class="text-lg text-gray-600 mb-8 leading-relaxed">
                        We understand the unique challenges these children face and the importance of supporting their overall well-being. Our holistic approach encompasses specialized therapies, individualized education, parent training, and mental health support.
                    </p>
                    
                    <!-- Features List -->
                    <div class="space-y-4 mb-8">
                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 bg-candlelight-100 rounded-full flex items-center justify-center flex-shrink-0 mt-1">
                                <i class="fas fa-check text-candlelight-600 text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-navy-900 mb-1">Evidence-Based Therapies</h3>
                                <p class="text-gray-600">Applied Behavior Analysis (ABA) and specialized interventions</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 bg-candlelight-100 rounded-full flex items-center justify-center flex-shrink-0 mt-1">
                                <i class="fas fa-check text-candlelight-600 text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-navy-900 mb-1">Individualized Education</h3>
                                <p class="text-gray-600">Tailored programs for Autism, ADHD, and Dyslexia</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 bg-candlelight-100 rounded-full flex items-center justify-center flex-shrink-0 mt-1">
                                <i class="fas fa-check text-candlelight-600 text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-navy-900 mb-1">Family Support System</h3>
                                <p class="text-gray-600">Comprehensive training and counseling for parents and caregivers</p>
                            </div>
                        </div>
                    </div>
                    
                    <a href="#contact" class="inline-flex items-center px-8 py-4 bg-navy-900 text-white rounded-full font-semibold hover:bg-navy-800 transition-all duration-300 hover:scale-105 shadow-xl">
                        Learn More About Us
                        <i class="fas fa-arrow-right ml-3"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Who We Help Section -->
    <section class="py-24 bg-gradient-to-b from-gray-50 to-white relative overflow-hidden">
        <div class="container mx-auto px-4">
            <div class="text-center max-w-3xl mx-auto mb-16" data-aos="fade-up">
                <div class="inline-block px-6 py-2 bg-candlelight-100 rounded-full text-candlelight-700 font-semibold mb-6">
                    <i class="fas fa-child mr-2"></i> Who We Serve
                </div>
                <h2 class="font-display text-4xl md:text-5xl font-bold text-navy-900 mb-6">
                    Supporting Children With
                    <span class="text-candlelight-600">Special Needs</span>
                </h2>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8">
                <!-- Autism -->
                <div class="bg-white rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-700 rounded-2xl flex items-center justify-center mb-6">
                        <i class="fas fa-puzzle-piece text-white text-2xl"></i>
                    </div>
                    <h3 class="font-display text-2xl font-bold text-navy-900 mb-4">Autism Spectrum</h3>
                    <p class="text-gray-600 mb-4 leading-relaxed">
                        Specialized programs using evidence-based ABA therapy to improve communication, social skills, and daily living activities.
                    </p>
                    <ul class="space-y-2 text-gray-600">
                        <li class="flex items-start">
                            <i class="fas fa-check text-blue-500 mr-2 mt-1"></i>
                            <span>Social skills development</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-blue-500 mr-2 mt-1"></i>
                            <span>Communication therapy</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-blue-500 mr-2 mt-1"></i>
                            <span>Sensory integration</span>
                        </li>
                    </ul>
                </div>
                
                <!-- ADHD -->
                <div class="bg-white rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-green-700 rounded-2xl flex items-center justify-center mb-6">
                        <i class="fas fa-bolt text-white text-2xl"></i>
                    </div>
                    <h3 class="font-display text-2xl font-bold text-navy-900 mb-4">ADHD</h3>
                    <p class="text-gray-600 mb-4 leading-relaxed">
                        Behavioral interventions and strategies to help children focus, manage impulses, and develop organizational skills.
                    </p>
                    <ul class="space-y-2 text-gray-600">
                        <li class="flex items-start">
                            <i class="fas fa-check text-green-500 mr-2 mt-1"></i>
                            <span>Focus enhancement techniques</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-green-500 mr-2 mt-1"></i>
                            <span>Executive function training</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-green-500 mr-2 mt-1"></i>
                            <span>Behavior management</span>
                        </li>
                    </ul>
                </div>
                
                <!-- Dyslexia -->
                <div class="bg-white rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300" data-aos="fade-up" data-aos-delay="300">
                    <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-purple-700 rounded-2xl flex items-center justify-center mb-6">
                        <i class="fas fa-book-reader text-white text-2xl"></i>
                    </div>
                    <h3 class="font-display text-2xl font-bold text-navy-900 mb-4">Dyslexia</h3>
                    <p class="text-gray-600 mb-4 leading-relaxed">
                        Specialized reading programs and multisensory learning approaches to help children overcome reading challenges.
                    </p>
                    <ul class="space-y-2 text-gray-600">
                        <li class="flex items-start">
                            <i class="fas fa-check text-purple-500 mr-2 mt-1"></i>
                            <span>Phonics-based instruction</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-purple-500 mr-2 mt-1"></i>
                            <span>Multisensory learning</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-purple-500 mr-2 mt-1"></i>
                            <span>Reading comprehension</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="py-24 bg-navy-900 relative overflow-hidden">
        <!-- Background Pattern -->
        <div class="absolute inset-0 opacity-5">
            <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'1\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
        </div>
        
        <div class="container mx-auto px-4 relative z-10">
            <div class="text-center max-w-3xl mx-auto mb-16" data-aos="fade-up">
                <div class="inline-block px-6 py-2 bg-candlelight-500/20 backdrop-blur-sm border border-candlelight-400/30 rounded-full text-candlelight-300 font-semibold mb-6">
                    <i class="fas fa-quote-left mr-2"></i> Success Stories
                </div>
                <h2 class="font-display text-4xl md:text-5xl font-bold text-white mb-6">
                    Hear From Our
                    <span class="text-candlelight-400">Amazing Families</span>
                </h2>
                <p class="text-lg text-gray-300">
                    Real stories from parents and caregivers whose lives have been transformed through our programs.
                </p>
            </div>
            
            <!-- Testimonials Swiper -->
            <div class="swiper testimonial-swiper" data-aos="fade-up" data-aos-delay="200">
                <div class="swiper-wrapper pb-16">
                    <!-- Testimonial 1 -->
                    <div class="swiper-slide">
                        <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-3xl p-8 md:p-12">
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
                            <p class="text-white text-xl leading-relaxed mb-8">
                                "Candlelight Foundation has been a blessing to our family. The personalized therapy sessions and parent training workshops have given us the tools and confidence to support our son's development. We've seen remarkable progress in just six months."
                            </p>
                            <div class="flex items-center">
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
                    <div class="swiper-slide">
                        <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-3xl p-8 md:p-12">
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
                            <p class="text-white text-xl leading-relaxed mb-8">
                                "The educational programs at Candlelight have transformed my daughter's learning experience. The teachers understand her dyslexia and use innovative methods that make learning enjoyable. She's now reading confidently!"
                            </p>
                            <div class="flex items-center">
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
                    <div class="swiper-slide">
                        <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-3xl p-8 md:p-12">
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
                            <p class="text-white text-xl leading-relaxed mb-8">
                                "As a single parent navigating ADHD with my son, I felt overwhelmed. The mental health counseling and wellness coaching have been life-changing. The staff truly cares about our family's well-being."
                            </p>
                            <div class="flex items-center">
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

    <!-- Impact/Stats Section -->
    <section id="impact" class="py-24 bg-gradient-to-br from-candlelight-500 via-candlelight-600 to-candlelight-700 relative overflow-hidden">
        <!-- Decorative Elements -->
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute top-0 left-0 w-96 h-96 bg-white/10 rounded-full blur-3xl -ml-48 -mt-48"></div>
            <div class="absolute bottom-0 right-0 w-96 h-96 bg-navy-900/20 rounded-full blur-3xl -mr-48 -mb-48"></div>
        </div>
        
        <div class="container mx-auto px-4 relative z-10">
            <div class="text-center max-w-3xl mx-auto mb-16" data-aos="fade-up">
                <h2 class="font-display text-4xl md:text-5xl font-bold text-white mb-6">
                    Our Impact in Numbers
                </h2>
                <p class="text-xl text-white/90">
                    Measurable results that reflect our commitment to empowering children and families.
                </p>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="text-center" data-aos="fade-up" data-aos-delay="100">
                    <div class="bg-white/20 backdrop-blur-md border border-white/30 rounded-3xl p-8">
                        <div class="text-6xl font-bold text-white mb-4 counter-impact" data-target="5000">0</div>
                        <h3 class="text-xl font-bold text-white mb-2">Children Empowered</h3>
                        <p class="text-white/80">Lives transformed through our programs</p>
                    </div>
                </div>
                
                <div class="text-center" data-aos="fade-up" data-aos-delay="200">
                    <div class="bg-white/20 backdrop-blur-md border border-white/30 rounded-3xl p-8">
                        <div class="text-6xl font-bold text-white mb-4 counter-impact" data-target="3500">0</div>
                        <h3 class="text-xl font-bold text-white mb-2">Families Supported</h3>
                        <p class="text-white/80">Parents trained and counseled</p>
                    </div>
                </div>
                
                <div class="text-center" data-aos="fade-up" data-aos-delay="300">
                    <div class="bg-white/20 backdrop-blur-md border border-white/30 rounded-3xl p-8">
                        <div class="text-6xl font-bold text-white mb-4 counter-impact" data-target="25000">0</div>
                        <h3 class="text-xl font-bold text-white mb-2">Therapy Sessions</h3>
                        <p class="text-white/80">Hours of specialized support</p>
                    </div>
                </div>
                
                <div class="text-center" data-aos="fade-up" data-aos-delay="400">
                    <div class="bg-white/20 backdrop-blur-md border border-white/30 rounded-3xl p-8">
                        <div class="text-6xl font-bold text-white mb-4"><span class="counter-impact" data-target="98">0</span>%</div>
                        <h3 class="text-xl font-bold text-white mb-2">Success Rate</h3>
                        <p class="text-white/80">Parent satisfaction rating</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Partners Marquee -->
    <section class="py-16 bg-white overflow-hidden">
        <div class="container mx-auto px-4 mb-8">
            <div class="text-center">
                <h3 class="font-display text-3xl font-bold text-navy-900 mb-4">Trusted Partners & Collaborators</h3>
                <p class="text-gray-600">Working together to create a brighter future for children with special needs</p>
            </div>
        </div>
        
        <div class="marquee-container">
            <div class="marquee">
                <div class="marquee-content">
                    <div class="partner-logo">
                        <div class="w-40 h-24 bg-gray-100 rounded-xl flex items-center justify-center overflow-hidden">
                            <img src="images/partner2.webp" alt="Partner 1 Logo" class="max-h-full max-w-full object-contain">
                        </div>
                    </div>
                    <div class="partner-logo">
                        <div class="w-40 h-24 bg-gray-100 rounded-xl flex items-center justify-center overflow-hidden">
                            <img src="images/partner3.webp" alt="Partner 2 Logo" class="max-h-full max-w-full object-contain">
                        </div>
                    </div>
                    <div class="partner-logo">
                        <div class="w-40 h-24 bg-gray-100 rounded-xl flex items-center justify-center overflow-hidden">
                            <img src="images/partner4.webp" alt="Partner 3 Logo" class="max-h-full max-w-full object-contain">
                        </div>
                    </div>
                    <div class="partner-logo">
                        <div class="w-40 h-24 bg-gray-100 rounded-xl flex items-center justify-center overflow-hidden">
                            <img src="images/partner5.webp" alt="Partner 4 Logo" class="max-h-full max-w-full object-contain">
                        </div>
                    </div>
                    <div class="partner-logo">
                        <div class="w-40 h-24 bg-gray-100 rounded-xl flex items-center justify-center overflow-hidden">
                            <img src="images/partner6.webp" alt="Partner 5 Logo" class="max-h-full max-w-full object-contain">
                        </div>
                    </div>
                    <div class="partner-logo">
                        <div class="w-40 h-24 bg-gray-100 rounded-xl flex items-center justify-center overflow-hidden">
                            <img src="images/candle-liight-intitute.webp" alt="Partner 6 Logo" class="max-h-full max-w-full object-contain">
                        </div>
                    </div>
                </div>
                <!-- Duplicate for seamless loop -->
                <div class="marquee-content" aria-hidden="true">
                    <div class="partner-logo">
                        <div class="w-40 h-24 bg-gray-100 rounded-xl flex items-center justify-center overflow-hidden">
                            <img src="images/partner2.webp" alt="Partner 1 Logo" class="max-h-full max-w-full object-contain">
                        </div>
                    </div>
                    <div class="partner-logo">
                        <div class="w-40 h-24 bg-gray-100 rounded-xl flex items-center justify-center overflow-hidden">
                            <img src="images/partner3.webp" alt="Partner 2 Logo" class="max-h-full max-w-full object-contain">
                        </div>
                    </div>
                    <div class="partner-logo">
                        <div class="w-40 h-24 bg-gray-100 rounded-xl flex items-center justify-center overflow-hidden">
                            <img src="images/partner4.webp" alt="Partner 3 Logo" class="max-h-full max-w-full object-contain">
                        </div>
                    </div>
                    <div class="partner-logo">
                        <div class="w-40 h-24 bg-gray-100 rounded-xl flex items-center justify-center overflow-hidden">
                            <img src="images/partner5.webp" alt="Partner 4 Logo" class="max-h-full max-w-full object-contain">
                        </div>
                    </div>
                    <div class="partner-logo">
                        <div class="w-40 h-24 bg-gray-100 rounded-xl flex items-center justify-center overflow-hidden">
                            <img src="images/partner6.webp" alt="Partner 5 Logo" class="max-h-full max-w-full object-contain">
                        </div>
                    </div>
                    <div class="partner-logo">
                        <div class="w-40 h-24 bg-gray-100 rounded-xl flex items-center justify-center overflow-hidden">
                            <img src="images/candle-liight-intitute.webp" alt="Partner 6 Logo" class="max-h-full max-w-full object-contain">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-24 bg-white relative overflow-hidden">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto">
                <div class="text-center mb-16" data-aos="fade-up">
                    <div class="inline-block px-6 py-2 bg-navy-100 rounded-full text-navy-700 font-semibold mb-6">
                        <i class="fas fa-envelope mr-2"></i> Get In Touch
                    </div>
                    <h2 class="font-display text-4xl md:text-5xl font-bold text-navy-900 mb-6">
                        Let's Start a
                        <span class="text-candlelight-600">Conversation</span>
                    </h2>
                    <p class="text-lg text-gray-600">
                        Whether you need support for your child, want to volunteer, or have questions, we're here to help.
                    </p>
                </div>
                
                <div class="grid lg:grid-cols-3 gap-8">
                    <!-- Contact Info -->
                    <div class="lg:col-span-1 space-y-6" data-aos="fade-right">
                        <div class="bg-gradient-to-br from-candlelight-50 to-white rounded-2xl p-6 border-2 border-candlelight-100">
                            <div class="w-12 h-12 bg-candlelight-500 rounded-xl flex items-center justify-center mb-4">
                                <i class="fas fa-map-marker-alt text-white text-xl"></i>
                            </div>
                            <h3 class="font-bold text-navy-900 mb-2">Nigeria Office</h3>
                            <p class="text-gray-600">8B Fola Osibo Rd, Lekki Phase 1, Lagos, Nigeria</p>
                        </div>
                        
                        <div class="bg-gradient-to-br from-navy-50 to-white rounded-2xl p-6 border-2 border-navy-100">
                            <div class="w-12 h-12 bg-navy-500 rounded-xl flex items-center justify-center mb-4">
                                <i class="fas fa-map-marker-alt text-white text-xl"></i>
                            </div>
                            <h3 class="font-bold text-navy-900 mb-2">USA Office</h3>
                            <p class="text-gray-600">1603 Capitol Ave Ste 415 #187232, Cheyenne, WY 82001</p>
                        </div>
                        
                        <div class="bg-gradient-to-br from-candlelight-50 to-white rounded-2xl p-6 border-2 border-candlelight-100">
                            <div class="w-12 h-12 bg-candlelight-500 rounded-xl flex items-center justify-center mb-4">
                                <i class="fas fa-phone text-white text-xl"></i>
                            </div>
                            <h3 class="font-bold text-navy-900 mb-2">Phone</h3>
                            <p class="text-gray-600">NG: +234 704 532 0659</p>
                            <p class="text-gray-600">US: +1 307 220 9397</p>
                        </div>
                        
                        <div class="bg-gradient-to-br from-navy-50 to-white rounded-2xl p-6 border-2 border-navy-100">
                            <div class="w-12 h-12 bg-navy-500 rounded-xl flex items-center justify-center mb-4">
                                <i class="fas fa-envelope text-white text-xl"></i>
                            </div>
                            <h3 class="font-bold text-navy-900 mb-2">Email</h3>
                            <p class="text-gray-600">info@candlelightspecialneeds.org</p>
                        </div>
                    </div>
                    
                    <!-- Contact Form -->
                    <div class="lg:col-span-2" data-aos="fade-left">
                        <form id="contact-form" class="bg-gray-50 rounded-2xl p-8 md:p-12">
                            <div class="grid md:grid-cols-2 gap-6 mb-6">
                                <div class="floating-label-group">
                                    <input type="text" id="name" required class="floating-input" placeholder=" ">
                                    <label for="name" class="floating-label">Full Name</label>
                                </div>
                                
                                <div class="floating-label-group">
                                    <input type="email" id="email" required class="floating-input" placeholder=" ">
                                    <label for="email" class="floating-label">Email Address</label>
                                </div>
                            </div>
                            
                            <div class="grid md:grid-cols-2 gap-6 mb-6">
                                <div class="floating-label-group">
                                    <input type="tel" id="phone" required class="floating-input" placeholder=" ">
                                    <label for="phone" class="floating-label">Phone Number</label>
                                </div>
                                
                                <div class="floating-label-group">
                                    <select id="subject" required class="floating-input" style="padding-top: 1.5rem;">
                                        <option value="" disabled selected></option>
                                        <option value="support">Need Support for My Child</option>
                                        <option value="volunteer">Volunteering Opportunities</option>
                                        <option value="donation">Donation Inquiry</option>
                                        <option value="partnership">Partnership</option>
                                        <option value="other">Other</option>
                                    </select>
                                    <label for="subject" class="floating-label">Subject</label>
                                </div>
                            </div>
                            
                            <div class="floating-label-group mb-6">
                                <textarea id="message" required class="floating-input" rows="6" placeholder=" "></textarea>
                                <label for="message" class="floating-label">Your Message</label>
                            </div>
                            
                            <button type="submit" class="w-full md:w-auto px-8 py-4 bg-gradient-to-r from-candlelight-500 to-candlelight-600 text-white rounded-xl font-semibold text-lg hover:from-candlelight-600 hover:to-candlelight-700 transition-all duration-300 shadow-xl hover:shadow-2xl">
                                <i class="fas fa-paper-plane mr-2"></i>
                                Send Message
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Index Page Specific JavaScript - Carousel and Counters Only -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // NOTE: AOS is initialized in main.js - DO NOT initialize here
        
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
        const counters = document.querySelectorAll('.counter');
        const counterImpacts = document.querySelectorAll('.counter-impact');
        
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
        const observerOptions = {
            threshold: 0.5
        };
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateCounter(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);
        
        counters.forEach(counter => observer.observe(counter));
        counterImpacts.forEach(counter => observer.observe(counter));
    });
    </script>
    

<?php include './includes/footer.php'; ?>