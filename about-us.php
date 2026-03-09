<?php include 'includes/header.php'; ?>

<!-- HERO SECTION -->
<section class="relative min-h-screen flex items-center justify-center overflow-hidden bg-white">
  <!-- Decorative Elements -->
  <div class="absolute top-0 right-0 w-[800px] h-[800px] bg-candlelight-100 rounded-full blur-3xl opacity-50"></div>
  <div class="absolute bottom-0 left-0 w-[600px] h-[600px] bg-navy-100 rounded-full blur-3xl opacity-30"></div>
  
  <div class="relative z-10 max-w-7xl mx-auto px-6 py-32">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
      
      <!-- Left Content -->
      <div class="space-y-8">
        <div class="hero-badge inline-flex items-center gap-2 px-4 py-2 rounded-full border border-navy-200 bg-navy-50 opacity-0">
          <div class="w-2 h-2 rounded-full bg-navy-600"></div>
          <span class="text-sm font-medium text-navy-700">501(c)(3) Nonprofit Organization</span>
        </div>
        
        <h1 class="hero-title text-5xl md:text-6xl lg:text-7xl font-display font-bold text-navy-900 leading-tight opacity-0">
          Empowering<br/>
          <span class="text-candlelight-600">Special Hearts</span>
        </h1>
        
        <div class="hero-tagline text-2xl font-medium text-gray-600 opacity-0">
          One Flame at a Time
        </div>
        
        <p class="hero-subtitle text-lg text-gray-600 leading-relaxed max-w-xl opacity-0">
          A dedicated nonprofit committed to making a meaningful difference in the lives of children with special needs and their families through comprehensive support, therapy, and education.
        </p>

        <!-- Quick Stats -->
        <div class="hero-stats grid grid-cols-3 gap-6 pt-6 opacity-0">
          <div>
            <div class="text-3xl font-bold text-candlelight-600">1,200+</div>
            <div class="text-sm text-gray-600">Children</div>
          </div>
          <div>
            <div class="text-3xl font-bold text-navy-600">500+</div>
            <div class="text-sm text-gray-600">Families</div>
          </div>
          <div>
            <div class="text-3xl font-bold text-gray-900">3</div>
            <div class="text-sm text-gray-600">Countries</div>
          </div>
        </div>
        
        <div class="hero-ctas flex flex-wrap gap-4 pt-4 opacity-0">
          <a href="#mission" class="inline-flex items-center justify-center px-8 py-4 rounded-full bg-candlelight-600 text-white font-semibold hover:bg-candlelight-700 transition">
            Our Mission
          </a>
          <a href="#approach" class="inline-flex items-center justify-center px-8 py-4 rounded-full border-2 border-navy-900 text-navy-900 hover:bg-navy-900 hover:text-white transition">
            Our Approach
          </a>
        </div>
      </div>

      <!-- Right Visual -->
      <div class="hero-visual relative opacity-0">
        <div class="relative">
          <!-- Main Image -->
          <div class="relative rounded-3xl overflow-hidden shadow-2xl">
            <img src="images/hero-5.webp" alt="Children with special needs" class="w-full h-[600px] object-cover"/>
            <div class="absolute inset-0 bg-gradient-to-t from-navy-900/60 via-navy-900/20 to-transparent"></div>
          </div>

          <!-- Floating Card -->
          <div class="absolute -bottom-6 -left-6 bg-white rounded-2xl p-6 shadow-2xl max-w-xs">
            <div class="flex items-start gap-4">
              <div class="w-12 h-12 rounded-xl bg-navy-100 flex items-center justify-center flex-shrink-0">
                <i class="fas fa-certificate text-navy-600 text-lg"></i>
              </div>
              <div>
                <div class="font-bold text-navy-900 mb-1">Board Certified</div>
                <div class="text-sm text-gray-600">IBCCES Cognitive Specialist with MEd in Special Education</div>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- WHO WE ARE SECTION -->
<section class="relative py-32 bg-gray-50">
  <div class="max-w-7xl mx-auto px-6">
    
    <div class="grid grid-cols-1 lg:grid-cols-5 gap-16">
      
      <!-- Left: Eyebrow + Title -->
      <div class="lg:col-span-2">
        <div class="sticky top-32">
          <span class="who-eyebrow inline-block text-sm font-medium tracking-wider text-navy-600 uppercase mb-4 opacity-0">
            Who We Are
          </span>
          <h2 class="who-title text-4xl md:text-5xl font-display font-bold text-navy-900 leading-tight opacity-0">
            A Foundation Built on <span class="text-candlelight-600">Expertise</span>
          </h2>
        </div>
      </div>

      <!-- Right: Content -->
      <div class="lg:col-span-3 space-y-8">
        
        <div class="who-content space-y-6 text-lg text-gray-700 leading-relaxed opacity-0">
          <p>
            Candlelight Foundation for Children with Special Needs is a <span class="font-semibold text-candlelight-600">501(c)(3) nonprofit corporation</span> committed to enhancing the lives of children and families affected by autism, ADHD, and dyslexia, particularly in underserved communities.
          </p>
          <p>
            Our foundation is guided by the expertise of a <span class="font-semibold text-navy-600">Board Certified Cognitive Specialist (IBCCES)</span> with an MEd in Special Education from a prestigious university in the United States. Additionally, our leadership includes a Registered Behavior Technician (BACB) and a Certified Health and Wellness Coach.
          </p>
          <p>
            We understand the unique challenges these children and their families face, and we are dedicated to providing comprehensive support that encompasses education, therapy, emotional well-being, and community engagement.
          </p>
        </div>

        <!-- Credentials Grid -->
        <div class="credentials-grid grid grid-cols-2 gap-4 opacity-0">
          <div class="bg-white rounded-2xl p-6 border border-gray-200 hover:border-navy-300 transition">
            <div class="text-navy-600 font-bold mb-2">IBCCES</div>
            <div class="text-sm text-gray-600">Board Certified Cognitive Specialist</div>
          </div>
          <div class="bg-white rounded-2xl p-6 border border-gray-200 hover:border-navy-300 transition">
            <div class="text-candlelight-600 font-bold mb-2">MEd</div>
            <div class="text-sm text-gray-600">Special Education</div>
          </div>
          <div class="bg-white rounded-2xl p-6 border border-gray-200 hover:border-navy-300 transition">
            <div class="text-navy-600 font-bold mb-2">RBT</div>
            <div class="text-sm text-gray-600">Registered Behavior Technician (BACB)</div>
          </div>
          <div class="bg-white rounded-2xl p-6 border border-gray-200 hover:border-navy-300 transition">
            <div class="text-candlelight-600 font-bold mb-2">Certified</div>
            <div class="text-sm text-gray-600">Health & Wellness Coach</div>
          </div>
        </div>

      </div>

    </div>
  </div>
</section>

<!-- MISSION & VISION SECTION -->
<section id="mission" class="relative py-32 bg-white">
  <div class="max-w-7xl mx-auto px-6">
    
    <div class="text-center mb-20">
      <span class="mission-eyebrow inline-block text-sm font-medium tracking-wider text-candlelight-600 uppercase mb-4 opacity-0">
        Our Purpose
      </span>
      <h2 class="mission-title text-4xl md:text-5xl font-display font-bold text-navy-900 opacity-0">
        Mission & Vision
      </h2>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
      
      <!-- Mission -->
      <div class="mission-card group relative bg-gray-50 rounded-3xl p-12 hover:bg-gray-100 transition-all duration-500 opacity-0">
        <div class="absolute top-8 right-8 w-24 h-24 bg-candlelight-100 rounded-full blur-2xl"></div>
        <div class="relative">
          <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-candlelight-100 text-candlelight-600 mb-8 group-hover:scale-110 transition-transform">
            <i class="fas fa-bullseye text-2xl"></i>
          </div>
          <h3 class="text-3xl font-display font-bold text-navy-900 mb-6">Our Mission</h3>
          <p class="text-lg text-gray-700 leading-relaxed">
            To provide comprehensive support, specialized therapies, and educational programs to children with autism, ADHD, and dyslexia, while empowering their families with resources, knowledge, and community support—especially in underserved communities.
          </p>
        </div>
      </div>

      <!-- Vision -->
      <div class="vision-card group relative bg-navy-900 rounded-3xl p-12 hover:bg-navy-800 transition-all duration-500 opacity-0">
        <div class="absolute top-8 right-8 w-24 h-24 bg-navy-700 rounded-full blur-2xl"></div>
        <div class="relative">
          <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-white/10 text-candlelight-400 mb-8 group-hover:scale-110 transition-transform">
            <i class="fas fa-eye text-2xl"></i>
          </div>
          <h3 class="text-3xl font-display font-bold text-white mb-6">Our Vision</h3>
          <p class="text-lg text-gray-300 leading-relaxed">
            To be a guiding light for every child with special needs, fostering a world where inclusivity, understanding, and comprehensive support enable every child to reach their full potential and thrive in their communities.
          </p>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- CORE VALUES SECTION -->
<section class="relative py-32 bg-gray-50">
  <div class="max-w-7xl mx-auto px-6">
    
    <div class="text-center mb-20">
      <span class="values-eyebrow inline-block text-sm font-medium tracking-wider text-navy-600 uppercase mb-4 opacity-0">
        What Drives Us
      </span>
      <h2 class="values-title text-4xl md:text-5xl font-display font-bold text-navy-900 opacity-0">
        Core Values
      </h2>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
      
      <div class="value-card group bg-white rounded-2xl p-8 border border-gray-200 hover:border-candlelight-500 hover:shadow-xl transition-all duration-300 opacity-0">
        <div class="w-12 h-12 rounded-xl bg-candlelight-100 flex items-center justify-center mb-6 group-hover:bg-candlelight-600 group-hover:scale-110 transition-all">
          <i class="fas fa-heart text-lg text-candlelight-600 group-hover:text-white transition-colors"></i>
        </div>
        <h3 class="text-xl font-bold text-navy-900 mb-3">Compassion</h3>
        <p class="text-gray-600 leading-relaxed">
          Deep empathy and understanding for every child and family we serve.
        </p>
      </div>

      <div class="value-card group bg-white rounded-2xl p-8 border border-gray-200 hover:border-navy-500 hover:shadow-xl transition-all duration-300 opacity-0">
        <div class="w-12 h-12 rounded-xl bg-navy-100 flex items-center justify-center mb-6 group-hover:bg-navy-600 group-hover:scale-110 transition-all">
          <i class="fas fa-medal text-lg text-navy-600 group-hover:text-white transition-colors"></i>
        </div>
        <h3 class="text-xl font-bold text-navy-900 mb-3">Excellence</h3>
        <p class="text-gray-600 leading-relaxed">
          Commitment to evidence-based practices and board-certified expertise.
        </p>
      </div>

      <div class="value-card group bg-white rounded-2xl p-8 border border-gray-200 hover:border-candlelight-500 hover:shadow-xl transition-all duration-300 opacity-0">
        <div class="w-12 h-12 rounded-xl bg-candlelight-100 flex items-center justify-center mb-6 group-hover:bg-candlelight-600 group-hover:scale-110 transition-all">
          <i class="fas fa-users text-lg text-candlelight-600 group-hover:text-white transition-colors"></i>
        </div>
        <h3 class="text-xl font-bold text-navy-900 mb-3">Inclusivity</h3>
        <p class="text-gray-600 leading-relaxed">
          Building a community where every child is valued and supported.
        </p>
      </div>

      <div class="value-card group bg-white rounded-2xl p-8 border border-gray-200 hover:border-navy-500 hover:shadow-xl transition-all duration-300 opacity-0">
        <div class="w-12 h-12 rounded-xl bg-navy-100 flex items-center justify-center mb-6 group-hover:bg-navy-600 group-hover:scale-110 transition-all">
          <i class="fas fa-hands-helping text-lg text-navy-600 group-hover:text-white transition-colors"></i>
        </div>
        <h3 class="text-xl font-bold text-navy-900 mb-3">Empowerment</h3>
        <p class="text-gray-600 leading-relaxed">
          Equipping families with knowledge and resources to advocate effectively.
        </p>
      </div>

      <div class="value-card group bg-white rounded-2xl p-8 border border-gray-200 hover:border-candlelight-500 hover:shadow-xl transition-all duration-300 opacity-0">
        <div class="w-12 h-12 rounded-xl bg-candlelight-100 flex items-center justify-center mb-6 group-hover:bg-candlelight-600 group-hover:scale-110 transition-all">
          <i class="fas fa-globe text-lg text-candlelight-600 group-hover:text-white transition-colors"></i>
        </div>
        <h3 class="text-xl font-bold text-navy-900 mb-3">Global Impact</h3>
        <p class="text-gray-600 leading-relaxed">
          Extending reach to underserved communities across borders.
        </p>
      </div>

      <div class="value-card group bg-white rounded-2xl p-8 border border-gray-200 hover:border-navy-500 hover:shadow-xl transition-all duration-300 opacity-0">
        <div class="w-12 h-12 rounded-xl bg-navy-100 flex items-center justify-center mb-6 group-hover:bg-navy-600 group-hover:scale-110 transition-all">
          <i class="fas fa-hand-holding-heart text-lg text-navy-600 group-hover:text-white transition-colors"></i>
        </div>
        <h3 class="text-xl font-bold text-navy-900 mb-3">Holistic Care</h3>
        <p class="text-gray-600 leading-relaxed">
          Addressing complete well-being through comprehensive support systems.
        </p>
      </div>

    </div>
  </div>
</section>

<!-- HOLISTIC APPROACH SECTION -->
<section id="approach" class="relative py-32 bg-white">
  <div class="max-w-7xl mx-auto px-6">
    
    <div class="text-center mb-20">
      <span class="approach-eyebrow inline-block text-sm font-medium tracking-wider text-candlelight-600 uppercase mb-4 opacity-0">
        How We Work
      </span>
      <h2 class="approach-title text-4xl md:text-5xl font-display font-bold text-navy-900 mb-6 opacity-0">
        Holistic <span class="text-navy-600">Approach</span>
      </h2>
      <p class="approach-subtitle text-xl text-gray-600 max-w-3xl mx-auto opacity-0">
        We believe that the well-being of a child is deeply connected with the well-being of their parents and caregivers. That's why we extend comprehensive support to every member of the family.
      </p>
    </div>

    <div class="space-y-6">
      
      <div class="approach-item group flex items-start gap-8 bg-gray-50 rounded-2xl p-10 hover:bg-gray-100 transition-all opacity-0">
        <div class="w-16 h-16 rounded-2xl bg-candlelight-100 flex items-center justify-center flex-shrink-0 group-hover:bg-candlelight-600 group-hover:scale-110 transition-all">
          <i class="fas fa-graduation-cap text-2xl text-candlelight-600 group-hover:text-white transition-colors"></i>
        </div>
        <div>
          <h3 class="text-2xl font-bold text-navy-900 mb-4">Educational Programs</h3>
          <p class="text-lg text-gray-700 leading-relaxed">
            Specialized learning plans tailored to each child's unique needs, incorporating adaptive techniques and evidence-based methodologies to support academic growth and skill development.
          </p>
        </div>
      </div>

      <div class="approach-item group flex items-start gap-8 bg-gray-50 rounded-2xl p-10 hover:bg-gray-100 transition-all opacity-0">
        <div class="w-16 h-16 rounded-2xl bg-navy-100 flex items-center justify-center flex-shrink-0 group-hover:bg-navy-600 group-hover:scale-110 transition-all">
          <i class="fas fa-stethoscope text-2xl text-navy-600 group-hover:text-white transition-colors"></i>
        </div>
        <div>
          <h3 class="text-2xl font-bold text-navy-900 mb-4">Therapy Services</h3>
          <p class="text-lg text-gray-700 leading-relaxed">
            Comprehensive behavioral, speech, occupational, and cognitive therapy delivered by board-certified professionals using proven intervention strategies tailored to individual needs.
          </p>
        </div>
      </div>

      <div class="approach-item group flex items-start gap-8 bg-gray-50 rounded-2xl p-10 hover:bg-gray-100 transition-all opacity-0">
        <div class="w-16 h-16 rounded-2xl bg-candlelight-100 flex items-center justify-center flex-shrink-0 group-hover:bg-candlelight-600 group-hover:scale-110 transition-all">
          <i class="fas fa-people-group text-2xl text-candlelight-600 group-hover:text-white transition-colors"></i>
        </div>
        <div>
          <h3 class="text-2xl font-bold text-navy-900 mb-4">Family Support</h3>
          <p class="text-lg text-gray-700 leading-relaxed">
            Parent training, caregiver resources, support groups, and wellness coaching to empower families with the knowledge, tools, and community connections they need to thrive together.
          </p>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- TRANSPARENCY SECTION -->
<section class="relative py-32 bg-navy-900">
  <div class="absolute inset-0 opacity-10">
    <div class="absolute top-20 right-20 w-96 h-96 bg-candlelight-500 rounded-full blur-3xl"></div>
    <div class="absolute bottom-20 left-20 w-96 h-96 bg-navy-600 rounded-full blur-3xl"></div>
  </div>

  <div class="relative max-w-4xl mx-auto px-6 text-center">
    
    <div class="transparency-content space-y-8 opacity-0">
      <div class="inline-flex items-center justify-center w-20 h-20 rounded-2xl bg-white/10 text-candlelight-400 mb-6">
        <i class="fas fa-file-contract text-3xl"></i>
      </div>

      <h2 class="text-4xl md:text-5xl font-display font-bold text-white mb-6">
        Financial Transparency
      </h2>
      
      <p class="text-xl text-gray-300 max-w-2xl mx-auto mb-12">
        As a 501(c)(3) nonprofit, we are committed to transparency and accountability. Our audited financial reports are available for public review.
      </p>

      <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-8">
        <div class="flex items-center justify-between flex-wrap gap-6">
          <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-xl bg-candlelight-600/20 flex items-center justify-center">
              <i class="fas fa-file-pdf text-2xl text-candlelight-400"></i>
            </div>
            <div class="text-left">
              <div class="font-bold text-white text-lg">2024 Annual Report</div>
              <div class="text-sm text-gray-400">Audited Financial Statements</div>
            </div>
          </div>
          <a href="/files/CLFCSN2024.pdf" download class="inline-flex items-center justify-center px-8 py-4 rounded-full bg-candlelight-600 text-white font-semibold hover:bg-candlelight-700 transition">
            Download PDF
          </a>
        </div>
      </div>

      <p class="text-gray-400 pt-6">
        Every dollar donated goes directly toward supporting children and families in need.
      </p>
    </div>

  </div>
</section>

<!-- CTA SECTION -->
<section class="relative py-32 bg-candlelight-600">
  <div class="max-w-5xl mx-auto px-6 text-center">
    <h2 class="cta-title text-4xl md:text-5xl font-display font-bold text-white mb-8 opacity-0">
      Join Us in Making a Difference
    </h2>
    <p class="cta-subtitle text-xl text-candlelight-100 mb-12 max-w-2xl mx-auto opacity-0">
      Whether through volunteering, donations, or spreading awareness, your support helps us light the way for children with special needs.
    </p>
    <div class="cta-buttons flex flex-wrap justify-center gap-4 opacity-0">
      <a href="/donate" class="inline-flex items-center justify-center px-10 py-5 rounded-full bg-white text-candlelight-600 font-bold text-lg hover:bg-gray-50 transition shadow-xl">
        Make a Donation
      </a>
      <a href="/volunteer" class="inline-flex items-center justify-center px-10 py-5 rounded-full bg-navy-900 text-white font-bold text-lg hover:bg-navy-800 transition">
        Become a Volunteer
      </a>
    </div>
  </div>
</section>

<script src="https://cdnjs.cloudflare.com/ajax/libs/animejs/3.2.1/anime.min.js"></script>
<script>
  document.addEventListener("DOMContentLoaded", () => {
    const prefersReducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

    if (!prefersReducedMotion) {
      // Hero
      anime.timeline({ easing: "cubicBezier(0.22, 1, 0.36, 1)" })
        .add({ targets: ".hero-badge", opacity: [0, 1], translateY: [10, 0], duration: 600 })
        .add({ targets: ".hero-title", opacity: [0, 1], translateY: [30, 0], duration: 800 }, "-=300")
        .add({ targets: ".hero-tagline", opacity: [0, 1], translateY: [20, 0], duration: 600 }, "-=400")
        .add({ targets: ".hero-subtitle", opacity: [0, 1], translateY: [20, 0], duration: 600 }, "-=300")
        .add({ targets: ".hero-stats", opacity: [0, 1], translateY: [20, 0], duration: 600 }, "-=300")
        .add({ targets: ".hero-ctas", opacity: [0, 1], scale: [0.95, 1], duration: 600 }, "-=200")
        .add({ targets: ".hero-visual", opacity: [0, 1], scale: [0.98, 1], duration: 1000 }, "-=800");

      const observerOptions = { threshold: 0.15, rootMargin: "0px 0px -100px 0px" };
      
      const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting && !entry.target.classList.contains('animated')) {
            entry.target.classList.add('animated');
            
            if (entry.target.classList.contains('who-eyebrow')) {
              anime.timeline({ easing: "cubicBezier(0.22, 1, 0.36, 1)" })
                .add({ targets: ".who-eyebrow", opacity: [0, 1], translateY: [10, 0], duration: 600 })
                .add({ targets: ".who-title", opacity: [0, 1], translateY: [20, 0], duration: 800 }, "-=300")
                .add({ targets: ".who-content", opacity: [0, 1], translateY: [30, 0], duration: 800 }, "-=400")
                .add({ targets: ".credentials-grid", opacity: [0, 1], translateY: [30, 0], duration: 600 }, "-=300");
            }

            if (entry.target.classList.contains('mission-eyebrow')) {
              anime.timeline({ easing: "cubicBezier(0.22, 1, 0.36, 1)" })
                .add({ targets: ".mission-eyebrow", opacity: [0, 1], translateY: [10, 0], duration: 600 })
                .add({ targets: ".mission-title", opacity: [0, 1], translateY: [20, 0], duration: 800 }, "-=300")
                .add({ targets: [".mission-card", ".vision-card"], opacity: [0, 1], translateY: [40, 0], duration: 800, delay: anime.stagger(200) }, "-=400");
            }

            if (entry.target.classList.contains('values-eyebrow')) {
              anime.timeline({ easing: "cubicBezier(0.22, 1, 0.36, 1)" })
                .add({ targets: ".values-eyebrow", opacity: [0, 1], translateY: [10, 0], duration: 600 })
                .add({ targets: ".values-title", opacity: [0, 1], translateY: [20, 0], duration: 800 }, "-=300")
                .add({ targets: ".value-card", opacity: [0, 1], translateY: [30, 0], duration: 600, delay: anime.stagger(80) }, "-=400");
            }

            if (entry.target.classList.contains('approach-eyebrow')) {
              anime.timeline({ easing: "cubicBezier(0.22, 1, 0.36, 1)" })
                .add({ targets: ".approach-eyebrow", opacity: [0, 1], translateY: [10, 0], duration: 600 })
                .add({ targets: ".approach-title", opacity: [0, 1], translateY: [20, 0], duration: 800 }, "-=300")
                .add({ targets: ".approach-subtitle", opacity: [0, 1], translateY: [15, 0], duration: 600 }, "-=400")
                .add({ targets: ".approach-item", opacity: [0, 1], translateY: [30, 0], duration: 600, delay: anime.stagger(150) }, "-=300");
            }

            if (entry.target.classList.contains('transparency-content')) {
              anime({
                targets: ".transparency-content",
                opacity: [0, 1],
                translateY: [40, 0],
                duration: 1000,
                easing: "cubicBezier(0.22, 1, 0.36, 1)"
              });
            }

            if (entry.target.classList.contains('cta-title')) {
              anime.timeline({ easing: "cubicBezier(0.22, 1, 0.36, 1)" })
                .add({ targets: ".cta-title", opacity: [0, 1], translateY: [30, 0], duration: 800 })
                .add({ targets: ".cta-subtitle", opacity: [0, 1], translateY: [20, 0], duration: 600 }, "-=400")
                .add({ targets: ".cta-buttons", opacity: [0, 1], scale: [0.95, 1], duration: 600 }, "-=200");
            }
          }
        });
      }, observerOptions);

      document.querySelectorAll('.who-eyebrow, .mission-eyebrow, .values-eyebrow, .approach-eyebrow, .transparency-content, .cta-title').forEach(el => observer.observe(el));
    }
  });
</script>

<?php include 'includes/footer.php'; ?>