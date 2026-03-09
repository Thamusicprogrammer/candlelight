<?php include './includes/header.php'; ?>

<!-- ═══════════════════════════════════════════════════════════════
     CANDLELIGHT SERVICES - REDESIGNED PAGE
     Design System: Navy (#1A237E) + Gold (#FFA726) + Glass Effects
════════════════════════════════════════════════════════════════ -->

<style>
  /* Page-specific custom styles */
  .service-hero-gradient {
    background: linear-gradient(135deg, rgba(26, 35, 126, 0.95) 0%, rgba(63, 81, 181, 0.9) 50%, rgba(255, 167, 38, 0.85) 100%);
  }
  
  .pillar-card {
    transition: all 0.5s cubic-bezier(0.22, 1, 0.36, 1);
  }
  
  .pillar-card:hover {
    transform: translateY(-12px);
  }
  
  .pillar-icon {
    transition: all 0.4s ease;
  }
  
  .pillar-card:hover .pillar-icon {
    transform: scale(1.1) rotate(5deg);
  }
  
  .step-connector {
    position: absolute;
    left: 2rem;
    top: 4rem;
    bottom: -2rem;
    width: 2px;
    background: linear-gradient(to bottom, #FFA726, #1A237E);
  }
  
  .faq-answer {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.4s ease, padding 0.4s ease;
  }
  
  .faq-item.active .faq-answer {
    max-height: 500px;
    padding-top: 1rem;
  }
  
  .faq-icon {
    transition: transform 0.3s ease;
  }
  
  .faq-item.active .faq-icon {
    transform: rotate(45deg);
  }
</style>

<!-- ═══════════════════════════════════════════════════════════════
     HERO SECTION
════════════════════════════════════════════════════════════════ -->
<section class="relative min-h-[90vh] flex items-center overflow-hidden">
  <!-- Animated Background -->
  <div class="absolute inset-0">
    <div class="absolute inset-0 service-hero-gradient"></div>
    <div class="absolute top-0 right-0 w-[800px] h-[800px] bg-candlelight-500/20 rounded-full blur-3xl translate-x-1/3 -translate-y-1/4"></div>
    <div class="absolute bottom-0 left-0 w-[600px] h-[600px] bg-navy-600/30 rounded-full blur-3xl -translate-x-1/4 translate-y-1/4"></div>
    <!-- Grid Pattern -->
    <div class="absolute inset-0 opacity-5" style="background-image: linear-gradient(rgba(255,255,255,.3) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.3) 1px, transparent 1px); background-size: 60px 60px;"></div>
  </div>

  <div class="relative z-10 max-w-7xl mx-auto px-6 py-32">
    <div class="grid lg:grid-cols-2 gap-16 items-center">
      
      <!-- Left Content -->
      <div class="space-y-8">
        <div class="hero-badge inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-candlelight-300 text-sm font-semibold reveal">
          <i class="fas fa-hands-holding-heart mr-2"></i>
          Three Pillars of Support
        </div>
        
        <h1 class="hero-title text-5xl md:text-6xl lg:text-7xl font-display font-bold text-white leading-tight reveal">
          Lighting the Way for
          <span class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-300 via-orange-400 to-orange-500">Children with Special Needs</span>
        </h1>
        
        <p class="hero-subtitle text-xl text-gray-200 leading-relaxed max-w-xl reveal">
          Discover our three transformative services: <strong class="text-candlelight-300">Craft-Chord-Code</strong> creative learning, 
          <strong class="text-candlelight-300">H3 Caregiving</strong> support, and our free 
          <strong class="text-candlelight-300">E-Library</strong>—all designed to help your child thrive.
        </p>

        <!-- Quick Stats -->
        <div class="hero-stats grid grid-cols-3 gap-6 pt-6 reveal">
          <div class="text-center p-4 bg-white/10 backdrop-blur-md rounded-2xl border border-white/10">
            <div class="text-3xl font-bold text-candlelight-400 counter" data-target="10">0</div>
            <div class="text-sm text-gray-300">Years Impact</div>
          </div>
          <div class="text-center p-4 bg-white/10 backdrop-blur-md rounded-2xl border border-white/10">
            <div class="text-3xl font-bold text-candlelight-400 counter" data-target="300">0</div>
            <div class="text-sm text-gray-300">Lives Changed</div>
          </div>
          <div class="text-center p-4 bg-white/10 backdrop-blur-md rounded-2xl border border-white/10">
            <div class="text-3xl font-bold text-candlelight-400 counter" data-target="99">0</div>
            <div class="text-sm text-gray-300">% Satisfaction</div>
          </div>
        </div>
        
        <div class="hero-ctas flex flex-wrap gap-4 pt-4 reveal">
          <a href="#services" class="group relative px-8 py-4 bg-gradient-to-r from-orange-500 to-orange-600 text-white rounded-full font-semibold text-lg shadow-2xl hover:shadow-orange-500/50 transition-all duration-300 hover:scale-105">
            <span class="relative z-10 flex items-center">
              <i class="fas fa-compass mr-3"></i>
              Explore Services
            </span>
          </a>
          <a href="https://library.candlelightspecialneeds.org" target="_blank" class="px-8 py-4 bg-white/20 backdrop-blur-md border-2 border-white/40 text-white rounded-full font-semibold text-lg hover:bg-white/30 transition-all duration-300 hover:scale-105">
            <i class="fas fa-book-reader mr-3"></i>
            Visit E-Library
          </a>
        </div>
      </div>

      <!-- Right Visual -->
      <div class="hero-visual relative reveal">
        <div class="relative">
          <!-- Main Image Container -->
          <div class="relative rounded-3xl overflow-hidden shadow-2xl border-4 border-white/10">
            <img src="assets/img/about/about.png" alt="Candlelight Services" class="w-full h-auto object-cover"/>
            <div class="absolute inset-0 bg-gradient-to-t from-navy-900/40 to-transparent"></div>
          </div>

          <!-- Floating Service Cards -->
          <div class="absolute -bottom-6 -left-6 bg-white rounded-2xl p-4 shadow-2xl animate-float">
            <div class="flex items-center gap-3">
              <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-candlelight-500 to-candlelight-700 flex items-center justify-center text-white">
                <i class="fas fa-graduation-cap"></i>
              </div>
              <div>
                <div class="font-bold text-navy-900 text-sm">C3 Learning</div>
                <div class="text-xs text-gray-500">Creative Classes</div>
              </div>
            </div>
          </div>

          <div class="absolute -top-6 -right-6 bg-white rounded-2xl p-4 shadow-2xl animate-float" style="animation-delay: 1s;">
            <div class="flex items-center gap-3">
              <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-navy-600 to-navy-800 flex items-center justify-center text-white">
                <i class="fas fa-heart"></i>
              </div>
              <div>
                <div class="font-bold text-navy-900 text-sm">H3 Care</div>
                <div class="text-xs text-gray-500">Expert Support</div>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>

  <!-- Scroll Indicator -->
  <div class="absolute bottom-10 left-1/2 transform -translate-x-1/2 animate-bounce">
    <a href="#why-us" class="text-white/70 hover:text-white transition-colors">
      <i class="fas fa-chevron-down text-3xl"></i>
    </a>
  </div>
</section>

<!-- ═══════════════════════════════════════════════════════════════
     WHY CHOOSE US SECTION
════════════════════════════════════════════════════════════════ -->
<section id="why-us" class="relative py-32 bg-white overflow-hidden">
  <!-- Decorative -->
  <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-candlelight-100 rounded-full blur-3xl opacity-30 -mr-48 -mt-48"></div>
  
  <div class="max-w-7xl mx-auto px-6 relative z-10">
    
    <!-- Section Header -->
    <div class="text-center max-w-3xl mx-auto mb-20">
      <span class="inline-block px-4 py-2 bg-navy-100 rounded-full text-navy-700 font-semibold text-sm mb-4 reveal">
        <i class="fas fa-award mr-2"></i> Trusted Excellence
      </span>
      <h2 class="text-4xl md:text-5xl font-display font-bold text-navy-900 mb-6 reveal">
        Why Families Trust <span class="text-candlelight-600">Candlelight Services</span>
      </h2>
      <p class="text-lg text-gray-600 reveal">
        Choosing the right support for your child with special needs can feel overwhelming. We make it easier with certified expertise and heartfelt compassion.
      </p>
    </div>

    <div class="grid lg:grid-cols-2 gap-16 items-center">
      
      <!-- Left: Features List -->
      <div class="space-y-6 reveal">
        
        <div class="group flex items-start gap-6 p-6 bg-gray-50 rounded-2xl hover:bg-white hover:shadow-xl transition-all duration-300 border border-transparent hover:border-candlelight-200">
          <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-candlelight-500 to-candlelight-700 flex items-center justify-center text-white text-xl flex-shrink-0 group-hover:scale-110 transition-transform">
            <i class="fas fa-certificate"></i>
          </div>
          <div>
            <h3 class="text-xl font-bold text-navy-900 mb-2">Expert-Led Programs</h3>
            <p class="text-gray-600 leading-relaxed">
              Our team includes Board-Certified Cognitive Specialists (IBCCES), Special Education Professionals (MEd), and Registered Behavior Technicians (BACB).
            </p>
          </div>
        </div>

        <div class="group flex items-start gap-6 p-6 bg-gray-50 rounded-2xl hover:bg-white hover:shadow-xl transition-all duration-300 border border-transparent hover:border-navy-200">
          <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-navy-600 to-navy-800 flex items-center justify-center text-white text-xl flex-shrink-0 group-hover:scale-110 transition-transform">
            <i class="fas fa-people-group"></i>
          </div>
          <div>
            <h3 class="text-xl font-bold text-navy-900 mb-2">Holistic, Family-Centered Approach</h3>
            <p class="text-gray-600 leading-relaxed">
              We don't just support the child—we empower parents and caregivers with resources, therapy access, and respite care.
            </p>
          </div>
        </div>

        <div class="group flex items-start gap-6 p-6 bg-gray-50 rounded-2xl hover:bg-white hover:shadow-xl transition-all duration-300 border border-transparent hover:border-candlelight-200">
          <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-candlelight-500 to-candlelight-700 flex items-center justify-center text-white text-xl flex-shrink-0 group-hover:scale-110 transition-transform">
            <i class="fas fa-universal-access"></i>
          </div>
          <div>
            <h3 class="text-xl font-bold text-navy-900 mb-2">Inclusive & Adaptive Learning</h3>
            <p class="text-gray-600 leading-relaxed">
              From Craft-Chord-Code's neurodiverse-friendly classes to our E-Library's free tools, we adapt to each child's unique strengths.
            </p>
          </div>
        </div>

        <div class="group flex items-start gap-6 p-6 bg-gray-50 rounded-2xl hover:bg-white hover:shadow-xl transition-all duration-300 border border-transparent hover:border-navy-200">
          <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-navy-600 to-navy-800 flex items-center justify-center text-white text-xl flex-shrink-0 group-hover:scale-110 transition-transform">
            <i class="fas fa-hand-holding-heart"></i>
          </div>
          <div>
            <h3 class="text-xl font-bold text-navy-900 mb-2">Commitment to Underserved</h3>
            <p class="text-gray-600 leading-relaxed">
              We prioritize families who face barriers to quality care, offering sliding-scale fees, scholarships, and community outreach.
            </p>
          </div>
        </div>

      </div>

      <!-- Right: Image & Stats -->
      <div class="relative reveal">
        <div class="relative rounded-3xl overflow-hidden shadow-2xl">
          <img src="assets/img/about/home-banner.png" alt="Why Choose Us" class="w-full h-auto object-cover"/>
        </div>

        <!-- Stats Overlay Card -->
        <div class="absolute -bottom-8 -left-8 bg-white rounded-2xl shadow-2xl p-6 max-w-xs">
          <div class="grid grid-cols-2 gap-4">
            <div class="text-center p-3 bg-candlelight-50 rounded-xl">
              <div class="text-2xl font-bold text-candlelight-600 counter" data-target="98">0</div>
              <div class="text-xs text-gray-600">% Fulfillment</div>
            </div>
            <div class="text-center p-3 bg-navy-50 rounded-xl">
              <div class="text-2xl font-bold text-navy-600 counter" data-target="300">0</div>
              <div class="text-xs text-gray-600">Lives Changed</div>
            </div>
            <div class="text-center p-3 bg-navy-50 rounded-xl">
              <div class="text-2xl font-bold text-navy-600 counter" data-target="50">0</div>
              <div class="text-xs text-gray-600">Partners</div>
            </div>
            <div class="text-center p-3 bg-candlelight-50 rounded-xl">
              <div class="text-2xl font-bold text-candlelight-600 counter" data-target="25">0</div>
              <div class="text-xs text-gray-600">Nations</div>
            </div>
          </div>
        </div>

        <!-- Experience Badge -->
        <div class="absolute -top-6 -right-6 bg-gradient-to-br from-candlelight-500 to-candlelight-700 rounded-2xl p-6 text-white shadow-2xl animate-float">
          <div class="text-center">
            <div class="text-4xl font-bold">15+</div>
            <div class="text-sm opacity-90">Years of<br>Service</div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════════════════════════
     TRANSFORMATION JOURNEY SECTION
════════════════════════════════════════════════════════════════ -->
<section class="relative py-32 bg-gray-50 overflow-hidden">
  <div class="max-w-7xl mx-auto px-6">
    
    <div class="grid lg:grid-cols-2 gap-16 items-center">
      
      <!-- Left: Content -->
      <div class="reveal">
        <span class="inline-block px-4 py-2 bg-candlelight-100 rounded-full text-candlelight-700 font-semibold text-sm mb-4">
          <i class="fas fa-route mr-2"></i> Our Process
        </span>
        <h2 class="text-4xl md:text-5xl font-display font-bold text-navy-900 mb-6 leading-tight">
          Illuminating Paths for <span class="text-candlelight-600">Children & Families</span>
        </h2>
        <p class="text-lg text-gray-600 mb-6 leading-relaxed">
          Welcome to Candlelight Services, a dedicated hub by the Candlelight Foundation for Children with Special Needs. We connect families to transformative resources designed to empower children with autism, ADHD, dyslexia, and other exceptionalities.
        </p>
        <p class="text-lg text-gray-600 mb-8">
          As a 501(c)(3) nonprofit, we combine professional expertise with heartfelt compassion under the guidance of:
        </p>
        
        <div class="flex gap-4">
          <a href="#services" class="px-8 py-4 bg-navy-900 text-white rounded-full font-semibold hover:bg-navy-800 transition-all hover:scale-105 shadow-xl">
            Explore Services
          </a>
          <a href="#contact" class="px-8 py-4 border-2 border-navy-900 text-navy-900 rounded-full font-semibold hover:bg-navy-50 transition-all">
            Contact Us
          </a>
        </div>
      </div>

      <!-- Right: Steps -->
      <div class="relative space-y-8 reveal">
        
        <!-- Step 1 -->
        <div class="relative pl-20">
          <div class="absolute left-0 top-0 w-14 h-14 rounded-2xl bg-gradient-to-br from-candlelight-500 to-candlelight-700 flex items-center justify-center text-white text-xl font-bold shadow-lg">
            01
          </div>
          <div class="absolute left-7 top-16 bottom-0 w-0.5 bg-gradient-to-b from-candlelight-500 to-navy-600"></div>
          <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100 hover:border-candlelight-300 transition-all">
            <h3 class="text-xl font-bold text-navy-900 mb-2">Board-Certified Cognitive Specialists</h3>
            <p class="text-gray-600">IBCCES certified professionals leading assessment and intervention strategies.</p>
          </div>
        </div>

        <!-- Step 2 -->
        <div class="relative pl-20">
          <div class="absolute left-0 top-0 w-14 h-14 rounded-2xl bg-gradient-to-br from-navy-600 to-navy-800 flex items-center justify-center text-white text-xl font-bold shadow-lg">
            02
          </div>
          <div class="absolute left-7 top-16 bottom-0 w-0.5 bg-gradient-to-b from-navy-600 to-candlelight-500"></div>
          <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100 hover:border-navy-300 transition-all">
            <h3 class="text-xl font-bold text-navy-900 mb-2">Special Education Experts</h3>
            <p class="text-gray-600">MEd-qualified educators and Registered Behavior Technicians (BACB).</p>
          </div>
        </div>

        <!-- Step 3 -->
        <div class="relative pl-20">
          <div class="absolute left-0 top-0 w-14 h-14 rounded-2xl bg-gradient-to-br from-candlelight-500 to-candlelight-700 flex items-center justify-center text-white text-xl font-bold shadow-lg">
            03
          </div>
          <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100 hover:border-candlelight-300 transition-all">
            <h3 class="text-xl font-bold text-navy-900 mb-2">Holistic Support System</h3>
            <p class="text-gray-600">Ensuring comprehensive growth, learning, and joy for every child's unique journey.</p>
          </div>
        </div>

      </div>

    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════════════════════════
     THREE PILLARS SECTION
════════════════════════════════════════════════════════════════ -->
<section id="services" class="relative py-32 bg-white overflow-hidden">
  <!-- Decorative -->
  <div class="absolute bottom-0 left-0 w-[800px] h-[800px] bg-navy-100 rounded-full blur-3xl opacity-20 -ml-48 -mb-48"></div>
  
  <div class="max-w-7xl mx-auto px-6 relative z-10">
    
    <!-- Section Header -->
    <div class="text-center max-w-3xl mx-auto mb-20">
      <span class="inline-block px-4 py-2 bg-candlelight-100 rounded-full text-candlelight-700 font-semibold text-sm mb-4 reveal">
        <i class="fas fa-columns mr-2"></i> Our Services
      </span>
      <h2 class="text-4xl md:text-5xl font-display font-bold text-navy-900 mb-6 reveal">
        Our Three <span class="text-candlelight-600">Pillars of Support</span>
      </h2>
      <p class="text-lg text-gray-600 reveal">
        Comprehensive services designed to nurture creativity, provide care, and unlock knowledge for every child and family.
      </p>
    </div>

    <!-- Service Cards Grid -->
    <div class="grid lg:grid-cols-3 gap-8">
      
      <!-- Pillar 1: C3 -->
      <div class="pillar-card group bg-white rounded-3xl p-8 shadow-xl border border-gray-100 hover:shadow-2xl hover:border-candlelight-300 reveal">
        <div class="pillar-icon w-20 h-20 rounded-2xl bg-gradient-to-br from-candlelight-500 to-candlelight-700 flex items-center justify-center text-white text-3xl mb-6 shadow-lg shadow-candlelight-500/30">
          <i class="fas fa-palette"></i>
        </div>
        
        <h3 class="text-2xl font-display font-bold text-navy-900 mb-4 group-hover:text-candlelight-600 transition-colors">
          Craft, Chord & Code
        </h3>
        <p class="text-gray-600 mb-6 leading-relaxed">
          A dynamic digital playground where children discover confidence through creativity! Interactive classes designed for neurodiverse learners.
        </p>
        
        <ul class="space-y-3 mb-8">
          <li class="flex items-center gap-3 text-gray-700">
            <i class="fas fa-check-circle text-candlelight-500"></i>
            <span>Coding & Tech: Scratch, WordPress</span>
          </li>
          <li class="flex items-center gap-3 text-gray-700">
            <i class="fas fa-check-circle text-candlelight-500"></i>
            <span>Arts & Music: Crochet, instruments</span>
          </li>
          <li class="flex items-center gap-3 text-gray-700">
            <i class="fas fa-check-circle text-candlelight-500"></i>
            <span>Life Skills tailored for each child</span>
          </li>
          <li class="flex items-center gap-3 text-candlelight-600 font-semibold">
            <i class="fas fa-star"></i>
            <span>Inclusive, adaptive, and fun!</span>
          </li>
        </ul>
        
        <a href="https://candlelightservices.candlelightspecialneeds.org/c3/" target="_blank" 
           class="inline-flex items-center gap-2 text-candlelight-600 font-bold hover:text-candlelight-700 transition-all group-hover:gap-3">
          Explore Classes <i class="fas fa-arrow-right"></i>
        </a>
      </div>

      <!-- Pillar 2: H3 -->
      <div class="pillar-card group bg-white rounded-3xl p-8 shadow-xl border border-gray-100 hover:shadow-2xl hover:border-navy-300 reveal" style="transition-delay: 100ms;">
        <div class="pillar-icon w-20 h-20 rounded-2xl bg-gradient-to-br from-navy-600 to-navy-800 flex items-center justify-center text-white text-3xl mb-6 shadow-lg shadow-navy-900/30">
          <i class="fas fa-hands-holding-heart"></i>
        </div>
        
        <h3 class="text-2xl font-display font-bold text-navy-900 mb-4 group-hover:text-navy-600 transition-colors">
          Helping Hands for Hire (H³)
        </h3>
        <p class="text-gray-600 mb-6 leading-relaxed">
          We match families with trained, empathetic caregivers who specialize in supporting children with special needs.
        </p>
        
        <ul class="space-y-3 mb-8">
          <li class="flex items-center gap-3 text-gray-700">
            <i class="fas fa-check-circle text-navy-500"></i>
            <span>Behavioral Support & Healing</span>
          </li>
          <li class="flex items-center gap-3 text-gray-700">
            <i class="fas fa-check-circle text-navy-500"></i>
            <span>Skill-Building Activities</span>
          </li>
          <li class="flex items-center gap-3 text-gray-700">
            <i class="fas fa-check-circle text-navy-500"></i>
            <span>Family Respite Care</span>
          </li>
          <li class="flex items-center gap-3 text-navy-600 font-semibold">
            <i class="fas fa-shield-heart"></i>
            <span>Peace of mind for parents</span>
          </li>
        </ul>
        
        <a href="https://candlelightservices.candlelightspecialneeds.org/H3/" target="_blank"
           class="inline-flex items-center gap-2 text-navy-600 font-bold hover:text-navy-800 transition-all group-hover:gap-3">
          Find Caregivers <i class="fas fa-arrow-right"></i>
        </a>
      </div>

      <!-- Pillar 3: E-Library -->
      <div class="pillar-card group bg-white rounded-3xl p-8 shadow-xl border border-gray-100 hover:shadow-2xl hover:border-candlelight-300 reveal" style="transition-delay: 200ms;">
        <div class="pillar-icon w-20 h-20 rounded-2xl bg-gradient-to-br from-candlelight-500 to-candlelight-700 flex items-center justify-center text-white text-3xl mb-6 shadow-lg shadow-candlelight-500/30">
          <i class="fas fa-book-open"></i>
        </div>
        
        <h3 class="text-2xl font-display font-bold text-navy-900 mb-4 group-hover:text-candlelight-600 transition-colors">
          Candlelight E-Library
        </h3>
        <p class="text-gray-600 mb-6 leading-relaxed">
          Access a growing collection of free books, therapeutic resources, and educational tools curated for children, parents, and educators.
        </p>
        
        <ul class="space-y-3 mb-8">
          <li class="flex items-center gap-3 text-gray-700">
            <i class="fas fa-check-circle text-candlelight-500"></i>
            <span>Special Education Strategies</span>
          </li>
          <li class="flex items-center gap-3 text-gray-700">
            <i class="fas fa-check-circle text-candlelight-500"></i>
            <span>Wellness & Behavior Support</span>
          </li>
          <li class="flex items-center gap-3 text-gray-700">
            <i class="fas fa-check-circle text-candlelight-500"></i>
            <span>Inspirational Stories for Kids</span>
          </li>
          <li class="flex items-center gap-3 text-candlelight-600 font-semibold">
            <i class="fas fa-clock"></i>
            <span>Open 24/7, always free</span>
          </li>
        </ul>
        
        <a href="https://candlelightservices.candlelightspecialneeds.org/library/" target="_blank"
           class="inline-flex items-center gap-2 text-candlelight-600 font-bold hover:text-candlelight-700 transition-all group-hover:gap-3">
          Start Reading <i class="fas fa-arrow-right"></i>
        </a>
      </div>

    </div>

    <!-- CTA -->
    <div class="text-center mt-16 reveal">
      <a href="#contact" class="inline-flex items-center gap-3 px-10 py-5 bg-gradient-to-r from-navy-900 to-navy-800 text-white rounded-full font-bold text-lg hover:shadow-2xl hover:scale-105 transition-all">
        <i class="fas fa-calendar-check"></i>
        Request a Consultation
      </a>
    </div>

  </div>
</section>

<!-- ═══════════════════════════════════════════════════════════════
     FAQ SECTION
════════════════════════════════════════════════════════════════ -->
<section id="faq" class="relative py-32 bg-gray-50">
  <div class="max-w-7xl mx-auto px-6">
    
    <div class="grid lg:grid-cols-3 gap-12">
      
      <!-- Left: Header & Contact Card -->
      <div class="lg:col-span-1 reveal">
        <span class="inline-block px-4 py-2 bg-navy-100 rounded-full text-navy-700 font-semibold text-sm mb-4">
          <i class="fas fa-circle-question mr-2"></i> FAQ
        </span>
        <h2 class="text-4xl font-display font-bold text-navy-900 mb-6">
          Common <span class="text-candlelight-600">Questions</span>
        </h2>
        <p class="text-gray-600 mb-8">
          Find answers to frequently asked questions about our services, or reach out for personalized support.
        </p>

        <!-- Contact Card -->
        <div class="bg-gradient-to-br from-navy-900 to-navy-800 rounded-2xl p-8 text-white shadow-xl">
          <div class="w-14 h-14 rounded-xl bg-white/10 flex items-center justify-center text-candlelight-400 text-2xl mb-6">
            <i class="fas fa-comments"></i>
          </div>
          <h3 class="text-xl font-bold mb-3">Still have questions?</h3>
          <p class="text-gray-300 mb-6 text-sm leading-relaxed">
            Can't find what you're looking for? Our team is here to help with prayer, coaching, or service support.
          </p>
          <a href="#contact" class="inline-flex items-center gap-2 px-6 py-3 bg-candlelight-500 text-white rounded-full font-semibold hover:bg-candlelight-600 transition-all w-full justify-center">
            <i class="fas fa-envelope"></i>
            Contact Us
          </a>
        </div>
      </div>

      <!-- Right: FAQ List -->
      <div class="lg:col-span-2 space-y-4 reveal">
        
        <!-- FAQ Item 1 -->
        <div class="faq-item bg-white rounded-2xl border border-gray-200 overflow-hidden hover:border-candlelight-300 transition-all">
          <button class="w-full flex items-center justify-between p-6 text-left" onclick="toggleFaq(this)">
            <h3 class="text-lg font-bold text-navy-900 pr-8">How do I know which service is right for my family?</h3>
            <div class="faq-icon w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-navy-600 flex-shrink-0">
              <i class="fas fa-plus"></i>
            </div>
          </button>
          <div class="faq-answer px-6 pb-6">
            <p class="text-gray-600 leading-relaxed">
              During your initial consultation, we help assess where you are and what you need—whether that's creative learning (C3), caregiving support (H3), or educational resources from the E-Library. Every recommendation is personalized to your child's unique needs and your family's circumstances.
            </p>
          </div>
        </div>

        <!-- FAQ Item 2 -->
        <div class="faq-item bg-white rounded-2xl border border-gray-200 overflow-hidden hover:border-candlelight-300 transition-all">
          <button class="w-full flex items-center justify-between p-6 text-left" onclick="toggleFaq(this)">
            <h3 class="text-lg font-bold text-navy-900 pr-8">Are your services available online?</h3>
            <div class="faq-icon w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-navy-600 flex-shrink-0">
              <i class="fas fa-plus"></i>
            </div>
          </button>
          <div class="faq-answer px-6 pb-6">
            <p class="text-gray-600 leading-relaxed">
              Yes! Most of our sessions—whether C3 mentorship or H3 healing programs—are available virtually. Our E-Library is also fully digital and accessible 24/7 worldwide, ensuring support reaches families regardless of location.
            </p>
          </div>
        </div>

        <!-- FAQ Item 3 -->
        <div class="faq-item bg-white rounded-2xl border border-gray-200 overflow-hidden hover:border-candlelight-300 transition-all">
          <button class="w-full flex items-center justify-between p-6 text-left" onclick="toggleFaq(this)">
            <h3 class="text-lg font-bold text-navy-900 pr-8">Is there a cost for the services?</h3>
            <div class="faq-icon w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-navy-600 flex-shrink-0">
              <i class="fas fa-plus"></i>
            </div>
          </button>
          <div class="faq-answer px-6 pb-6">
            <p class="text-gray-600 leading-relaxed">
              Many of our foundational resources are free or donation-based. The E-Library is completely free. Some coaching or in-depth H3 caregiving sessions may carry a fee, but we're committed to making support accessible regardless of finances through scholarships and sliding-scale options.
            </p>
          </div>
        </div>

        <!-- FAQ Item 4 -->
        <div class="faq-item bg-white rounded-2xl border border-gray-200 overflow-hidden hover:border-candlelight-300 transition-all">
          <button class="w-full flex items-center justify-between p-6 text-left" onclick="toggleFaq(this)">
            <h3 class="text-lg font-bold text-navy-900 pr-8">What qualifications do your caregivers have?</h3>
            <div class="faq-icon w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-navy-600 flex-shrink-0">
              <i class="fas fa-plus"></i>
            </div>
          </button>
          <div class="faq-answer px-6 pb-6">
            <p class="text-gray-600 leading-relaxed">
              All H3 caregivers undergo rigorous screening and training. Many hold certifications as Registered Behavior Technicians (RBT) or have backgrounds in special education. They receive ongoing supervision from our Board-Certified Cognitive Specialists (IBCCES) to ensure the highest quality of care.
            </p>
          </div>
        </div>

      </div>

    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════════════════════════
     CONTACT SECTION
════════════════════════════════════════════════════════════════ -->
<section id="contact" class="relative py-32 bg-white overflow-hidden">
  <!-- Decorative -->
  <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-candlelight-100 rounded-full blur-3xl opacity-30 -mr-48"></div>
  
  <div class="max-w-7xl mx-auto px-6 relative z-10">
    
    <!-- Section Header -->
    <div class="text-center max-w-3xl mx-auto mb-16">
      <span class="inline-block px-4 py-2 bg-candlelight-100 rounded-full text-candlelight-700 font-semibold text-sm mb-4 reveal">
        <i class="fas fa-envelope mr-2"></i> Get In Touch
      </span>
      <h2 class="text-4xl md:text-5xl font-display font-bold text-navy-900 mb-6 reveal">
        Let's Start a <span class="text-candlelight-600">Conversation</span>
      </h2>
      <p class="text-lg text-gray-600 reveal">
        Ready to explore our services? Have questions? We're here to help you find the right support for your family.
      </p>
    </div>

    <div class="grid lg:grid-cols-5 gap-12">
      
      <!-- Left: Contact Info -->
      <div class="lg:col-span-2 space-y-6 reveal">
        
        <div class="bg-gradient-to-br from-candlelight-50 to-white rounded-2xl p-6 border-2 border-candlelight-100 hover:border-candlelight-300 transition-all">
          <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-candlelight-500 to-candlelight-700 flex items-center justify-center text-white mb-4">
            <i class="fas fa-envelope"></i>
          </div>
          <h3 class="font-bold text-navy-900 mb-1">Email Us</h3>
          <p class="text-gray-600 text-sm mb-3">For service inquiries and support</p>
          <a href="mailto:c3@candlelightspecialneeds.org" class="text-candlelight-600 font-bold hover:text-candlelight-700 transition-colors">
            c3@candlelightspecialneeds.org
          </a>
        </div>

        <div class="bg-gradient-to-br from-navy-50 to-white rounded-2xl p-6 border-2 border-navy-100 hover:border-navy-300 transition-all">
          <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-navy-700 to-navy-900 flex items-center justify-center text-white mb-4">
            <i class="fas fa-phone"></i>
          </div>
          <h3 class="font-bold text-navy-900 mb-1">Call Us</h3>
          <p class="text-gray-600 text-sm mb-3">Mon-Sat, 9AM - 5PM WAT</p>
          <a href="tel:+2347045320659" class="text-navy-600 font-bold hover:text-navy-800 transition-colors">
            +234 704 532 0659
          </a>
        </div>

        <div class="bg-gradient-to-br from-candlelight-50 to-white rounded-2xl p-6 border-2 border-candlelight-100 hover:border-candlelight-300 transition-all">
          <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-candlelight-500 to-candlelight-700 flex items-center justify-center text-white mb-4">
            <i class="fas fa-location-dot"></i>
          </div>
          <h3 class="font-bold text-navy-900 mb-1">Visit Us</h3>
          <p class="text-gray-600 text-sm">
            8B Fola Osibo Rd<br>
            Lekki Phase 1, Lagos, Nigeria
          </p>
        </div>

        <!-- Social Links -->
        <div class="flex gap-4 pt-4">
          <a href="https://x.com/CandlelightFSN" target="_blank" class="w-12 h-12 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 hover:bg-navy-900 hover:text-white transition-all">
            <i class="fab fa-x-twitter"></i>
          </a>
          <a href="https://web.facebook.com/candlelightspecialneeds/" target="_blank" class="w-12 h-12 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 hover:bg-blue-600 hover:text-white transition-all">
            <i class="fab fa-facebook-f"></i>
          </a>
          <a href="https://www.instagram.com/candlelight_specialneeds/" target="_blank" class="w-12 h-12 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 hover:bg-pink-600 hover:text-white transition-all">
            <i class="fab fa-instagram"></i>
          </a>
          <a href="https://www.youtube.com/@CandlelightSpecialNeeds" target="_blank" class="w-12 h-12 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 hover:bg-red-600 hover:text-white transition-all">
            <i class="fab fa-youtube"></i>
          </a>
        </div>

      </div>

      <!-- Right: Contact Form -->
      <div class="lg:col-span-3 reveal">
        <form id="services-contact-form" class="bg-gray-50 rounded-3xl p-8 md:p-12 border border-gray-100">
          
          <div class="grid md:grid-cols-2 gap-6 mb-6">
            <div class="form-group">
              <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">Your Name *</label>
              <input type="text" name="name" required class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-candlelight-500 focus:ring-4 focus:ring-candlelight-500/10 transition-all outline-none" placeholder="John Doe">
            </div>
            <div class="form-group">
              <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">Email Address *</label>
              <input type="email" name="email" required class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-candlelight-500 focus:ring-4 focus:ring-candlelight-500/10 transition-all outline-none" placeholder="john@example.com">
            </div>
          </div>

          <div class="grid md:grid-cols-2 gap-6 mb-6">
            <div class="form-group">
              <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">Phone</label>
              <input type="tel" name="phone" class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-candlelight-500 focus:ring-4 focus:ring-candlelight-500/10 transition-all outline-none" placeholder="+234 000 000 0000">
            </div>
            <div class="form-group">
              <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">Service Interest *</label>
              <select name="service" required class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-candlelight-500 focus:ring-4 focus:ring-candlelight-500/10 transition-all outline-none bg-white">
                <option value="">Select a service</option>
                <option value="c3">Craft, Chord & Code (C3)</option>
                <option value="h3">Helping Hands for Hire (H3)</option>
                <option value="library">E-Library Access</option>
                <option value="multiple">Multiple Services</option>
                <option value="other">General Inquiry</option>
              </select>
            </div>
          </div>

          <div class="form-group mb-6">
            <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">Subject *</label>
            <input type="text" name="subject" required class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-candlelight-500 focus:ring-4 focus:ring-candlelight-500/10 transition-all outline-none" placeholder="How can we help you?">
          </div>

          <div class="form-group mb-8">
            <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">Message *</label>
            <textarea name="message" rows="5" required class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-candlelight-500 focus:ring-4 focus:ring-candlelight-500/10 transition-all outline-none resize-none" placeholder="Tell us about your child, your needs, or any questions you have..."></textarea>
          </div>

          <button type="submit" class="w-full md:w-auto px-10 py-4 bg-gradient-to-r from-candlelight-500 to-candlelight-600 text-white rounded-full font-bold text-lg hover:shadow-xl hover:scale-105 transition-all flex items-center justify-center gap-3">
            <i class="fas fa-paper-plane"></i>
            Send Message
          </button>

        </form>
      </div>

    </div>
  </div>
</section>

<!-- Page-specific JavaScript -->
<script>
  // FAQ Toggle Function
  function toggleFaq(button) {
    const item = button.parentElement;
    const isActive = item.classList.contains('active');
    
    // Close all FAQ items
    document.querySelectorAll('.faq-item').forEach(faq => {
      faq.classList.remove('active');
    });
    
    // Open clicked item if it wasn't active
    if (!isActive) {
      item.classList.add('active');
    }
  }

  // Intersection Observer for reveals
  const revealObs = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
        revealObs.unobserve(entry.target);
      }
    });
  }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });

  document.querySelectorAll('.reveal').forEach(el => revealObs.observe(el));

  // Counter Animation
  const counters = document.querySelectorAll('.counter');
  const counterObs = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const target = parseInt(entry.target.getAttribute('data-target'));
        const duration = 2000;
        const step = target / (duration / 16);
        let current = 0;
        
        const timer = setInterval(() => {
          current += step;
          if (current >= target) {
            entry.target.textContent = target + (target < 100 ? '' : '+');
            clearInterval(timer);
          } else {
            entry.target.textContent = Math.floor(current) + (target < 100 ? '' : '');
          }
        }, 16);
        
        counterObs.unobserve(entry.target);
      }
    });
  }, { threshold: 0.5 });

  counters.forEach(counter => counterObs.observe(counter));

  // Form Handling
  document.getElementById('services-contact-form').addEventListener('submit', function(e) {
    e.preventDefault();
    const btn = this.querySelector('button[type="submit"]');
    const originalText = btn.innerHTML;
    
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
    
    // Simulate form submission
    setTimeout(() => {
      btn.innerHTML = '<i class="fas fa-check"></i> Message Sent!';
      btn.classList.remove('from-candlelight-500', 'to-candlelight-600');
      btn.classList.add('from-green-500', 'to-green-600');
      
      setTimeout(() => {
        this.reset();
        btn.disabled = false;
        btn.innerHTML = originalText;
        btn.classList.add('from-candlelight-500', 'to-candlelight-600');
        btn.classList.remove('from-green-500', 'to-green-600');
      }, 2000);
    }, 1500);
  });
</script>

<?php include './includes/footer.php'; ?>