<?php include './includes/header.php'; ?>

<style>
  /* ── Page-level design tokens ── */
  :root {
    --cl-gold:   #FFA726;
    --cl-gold-d: #FB8C00;
    --cl-navy:   #1A237E;
    --cl-navy-m: #283593;
    --cl-navy-l: #3949AB;
    --cl-white:  #FFFFFF;
    --cl-slate:  #F8FAFC;
  }

  /* ── Hero gradient text ── */
  .gold-text {
    background: linear-gradient(135deg, var(--cl-gold) 0%, var(--cl-gold-d) 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
  }

  /* ── Service cards ── */
  .service-card {
    position: relative;
    overflow: hidden;
    transition: transform 0.4s cubic-bezier(0.22,1,0.36,1),
                box-shadow 0.4s cubic-bezier(0.22,1,0.36,1);
  }
  .service-card::before {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, var(--cl-gold) 0%, var(--cl-gold-d) 100%);
    opacity: 0;
    transition: opacity 0.4s ease;
    z-index: 0;
  }
  .service-card:hover { transform: translateY(-8px); box-shadow: 0 32px 64px -12px rgba(255,167,38,.25); }
  .service-card:hover::before { opacity: 1; }
  .service-card:hover .sc-icon  { background: rgba(255,255,255,.2); color: white; }
  .service-card:hover .sc-title { color: white; }
  .service-card:hover .sc-body  { color: rgba(255,255,255,.85); }
  .service-card:hover .sc-tag   { background: rgba(255,255,255,.2); color: white; }
  .service-card > * { position: relative; z-index: 1; }

  /* ── Support cards ── */
  .support-card {
    transition: transform 0.35s ease, box-shadow 0.35s ease;
  }
  .support-card:hover { transform: translateY(-6px); box-shadow: 0 24px 48px -8px rgba(26,35,126,.15); }

  /* ── Number counter ── */
  .stat-num {
    font-variant-numeric: tabular-nums;
    background: linear-gradient(135deg, var(--cl-gold) 0%, var(--cl-gold-d) 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
  }

  /* ── Process step line connector ── */
  .step-connector { position: relative; }
  .step-connector:not(:last-child)::after {
    content: '';
    position: absolute;
    top: 2.5rem;
    left: calc(50% + 2.5rem);
    width: calc(100% - 5rem);
    height: 2px;
    background: linear-gradient(90deg, var(--cl-gold), transparent);
  }
  @media (max-width: 768px) {
    .step-connector:not(:last-child)::after { display: none; }
  }

  /* ── Accordion ── */
  .accordion-content {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.45s cubic-bezier(0.22,1,0.36,1);
  }
  .accordion-content.open { max-height: 600px; }
  .accordion-icon { transition: transform 0.3s ease; }
  .accordion-icon.open { transform: rotate(45deg); }

  /* ── Floating badge ── */
  @keyframes floatBadge {
    0%,100% { transform: translateY(0px) rotate(-3deg); }
    50%     { transform: translateY(-12px) rotate(-3deg); }
  }
  .float-badge { animation: floatBadge 4s ease-in-out infinite; }

  /* ── Marquee ── */
  @keyframes marquee {
    from { transform: translateX(0); }
    to   { transform: translateX(-50%); }
  }
  .marquee-track { animation: marquee 20s linear infinite; }
  .marquee-track:hover { animation-play-state: paused; }

  /* ── Scroll animations (opacity 0 by default) ── */
  .reveal { opacity: 0; transform: translateY(32px); transition: opacity .7s ease, transform .7s ease; }
  .reveal.visible { opacity: 1; transform: none; }
</style>

<!-- ════════════════════════════════════════════
     HERO SECTION
════════════════════════════════════════════ -->
<section class="relative min-h-[80vh] flex items-center overflow-hidden bg-gradient-to-br from-navy-900 via-navy-800 to-navy-900 pt-24">

  <!-- Background decorations -->
  <div class="absolute inset-0 pointer-events-none">
    <div class="absolute top-0 right-0 w-[700px] h-[700px] bg-candlelight-500/10 rounded-full blur-3xl -translate-y-1/3 translate-x-1/3"></div>
    <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-navy-600/30 rounded-full blur-3xl translate-y-1/3 -translate-x-1/4"></div>
    <!-- Grid lines -->
    <div class="absolute inset-0 opacity-5"
      style="background-image: linear-gradient(rgba(255,255,255,.3) 1px, transparent 1px),
                                linear-gradient(90deg, rgba(255,255,255,.3) 1px, transparent 1px);
             background-size: 60px 60px;">
    </div>
  </div>

  <div class="relative max-w-7xl mx-auto px-6 py-20 grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">

    <!-- Left -->
    <div>
      <span class="hero-eye inline-flex items-center gap-2 px-4 py-2 rounded-full bg-candlelight-500/15 border border-candlelight-500/30 text-candlelight-300 text-sm font-semibold mb-6 opacity-0">
        <span class="w-2 h-2 rounded-full bg-candlelight-400 animate-pulse"></span>
        Comprehensive Support Services
      </span>

      <h1 class="hero-h1 font-display font-bold text-5xl md:text-6xl lg:text-7xl text-white leading-[1.05] mb-6 opacity-0">
        How We <br/><span class="gold-text">Can Help</span><br/>Your Child
      </h1>

      <p class="hero-p text-xl text-gray-300 leading-relaxed max-w-xl mb-10 opacity-0">
        From specialized therapies to educational programs, parent training, and emotional support — we provide everything a child with special needs requires to thrive.
      </p>

      <div class="hero-ctas flex flex-wrap gap-4 opacity-0">
        <a href="#services" class="inline-flex items-center gap-2 px-8 py-4 rounded-full bg-gradient-to-r from-candlelight-500 to-candlelight-700 text-white font-bold shadow-lg hover:shadow-candlelight-500/30 hover:scale-105 transition-all duration-300">
          Explore Services
          <i class="fas fa-arrow-right"></i>
        </a>
        <a href="contact.php" class="inline-flex items-center gap-2 px-8 py-4 rounded-full border-2 border-white/20 text-white font-semibold hover:bg-white/10 transition-all duration-300">
          Talk to Us
          <i class="fas fa-comments"></i>
        </a>
      </div>
    </div>

    <!-- Right — stat cards -->
    <div class="hero-cards grid grid-cols-2 gap-4 opacity-0">
      <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-6 hover:bg-white/10 transition-all duration-300">
        <div class="text-4xl font-bold stat-num mb-1">1,200+</div>
        <div class="text-gray-300 text-sm">Children Supported</div>
      </div>
      <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-6 hover:bg-white/10 transition-all duration-300 mt-6">
        <div class="text-4xl font-bold stat-num mb-1">14</div>
        <div class="text-gray-300 text-sm">States Covered</div>
      </div>
      <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-6 hover:bg-white/10 transition-all duration-300 -mt-6">
        <div class="text-4xl font-bold stat-num mb-1">6+</div>
        <div class="text-gray-300 text-sm">Core Therapy Types</div>
      </div>
      <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-6 hover:bg-white/10 transition-all duration-300">
        <div class="text-4xl font-bold stat-num mb-1">50+</div>
        <div class="text-gray-300 text-sm">Expert Team Members</div>
      </div>
    </div>

  </div>

  <!-- Scroll indicator -->
  <div class="absolute bottom-8 left-1/2 -translate-x-1/2 flex flex-col items-center gap-2 text-white/40 text-xs">
    <span>Scroll</span>
    <i class="fas fa-chevron-down animate-bounce"></i>
  </div>
</section>

<!-- ════════════════════════════════════════════
     MARQUEE STRIP
════════════════════════════════════════════ -->
<div class="bg-candlelight-500 py-4 overflow-hidden">
  <div class="flex marquee-track whitespace-nowrap">
    <?php
    $items = ['Behavioral Therapy','Speech Therapy','Feeding Therapy','Cognitive Therapy','Occupational Therapy','Physical Therapy','Individualized Learning','Assistive Technology','Mental Health Counselling','Parent Training','Health Coaching','Social Support'];
    $repeated = array_merge($items, $items);
    foreach($repeated as $item): ?>
      <span class="inline-flex items-center gap-3 mx-8 text-navy-900 font-bold text-sm uppercase tracking-wider">
        <span class="w-2 h-2 rounded-full bg-navy-900/40"></span>
        <?= $item ?>
      </span>
    <?php endforeach; ?>
  </div>
</div>

<!-- ════════════════════════════════════════════
     CORE THERAPIES
════════════════════════════════════════════ -->
<section id="services" class="relative py-24 bg-white overflow-hidden">
  <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-candlelight-50 rounded-full blur-3xl opacity-60 translate-x-1/3 -translate-y-1/3"></div>

  <div class="relative max-w-7xl mx-auto px-6">

    <div class="text-center mb-16 reveal">
      <span class="inline-block text-sm font-semibold tracking-widest text-candlelight-600 uppercase mb-3">Core Programs</span>
      <h2 class="font-display font-bold text-4xl md:text-5xl text-navy-900 mb-4">
        Specialized <span class="gold-text">Therapies</span>
      </h2>
      <p class="text-lg text-gray-500 max-w-2xl mx-auto">
        Evidence-based therapeutic interventions designed around each child's unique profile, delivered by credentialed specialists.
      </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

      <!-- Behavioral Therapy -->
      <div class="service-card reveal bg-gray-50 rounded-3xl p-8 cursor-default">
        <div class="sc-icon w-14 h-14 rounded-2xl bg-candlelight-100 text-candlelight-700 flex items-center justify-center text-2xl mb-6 transition-all duration-300">
          <i class="fas fa-brain"></i>
        </div>
        <h3 class="sc-title font-display font-bold text-xl text-navy-900 mb-3 transition-colors duration-300">Behavioral Therapy</h3>
        <p class="sc-body text-gray-600 text-sm leading-relaxed mb-5 transition-colors duration-300">
          Using Applied Behavior Analysis (ABA) and evidence-based approaches to improve social skills, manage behavior, and encourage positive development for children with Autism and ADHD.
        </p>
        <div class="flex flex-wrap gap-2">
          <span class="sc-tag text-xs px-3 py-1 rounded-full bg-candlelight-100 text-candlelight-700 font-medium transition-all duration-300">ABA</span>
          <span class="sc-tag text-xs px-3 py-1 rounded-full bg-candlelight-100 text-candlelight-700 font-medium transition-all duration-300">Autism</span>
          <span class="sc-tag text-xs px-3 py-1 rounded-full bg-candlelight-100 text-candlelight-700 font-medium transition-all duration-300">ADHD</span>
        </div>
      </div>

      <!-- Speech Therapy -->
      <div class="service-card reveal bg-gray-50 rounded-3xl p-8 cursor-default" style="transition-delay:.1s">
        <div class="sc-icon w-14 h-14 rounded-2xl bg-navy-100 text-navy-700 flex items-center justify-center text-2xl mb-6 transition-all duration-300">
          <i class="fas fa-comment-dots"></i>
        </div>
        <h3 class="sc-title font-display font-bold text-xl text-navy-900 mb-3 transition-colors duration-300">Speech Therapy</h3>
        <p class="sc-body text-gray-600 text-sm leading-relaxed mb-5 transition-colors duration-300">
          Personalized sessions targeting articulation, fluency, and voice regulation to enhance communication abilities and speech clarity for children with speech challenges.
        </p>
        <div class="flex flex-wrap gap-2">
          <span class="sc-tag text-xs px-3 py-1 rounded-full bg-navy-100 text-navy-700 font-medium transition-all duration-300">Articulation</span>
          <span class="sc-tag text-xs px-3 py-1 rounded-full bg-navy-100 text-navy-700 font-medium transition-all duration-300">Fluency</span>
          <span class="sc-tag text-xs px-3 py-1 rounded-full bg-navy-100 text-navy-700 font-medium transition-all duration-300">Dyslexia</span>
        </div>
      </div>

      <!-- Feeding Therapy -->
      <div class="service-card reveal bg-gray-50 rounded-3xl p-8 cursor-default" style="transition-delay:.2s">
        <div class="sc-icon w-14 h-14 rounded-2xl bg-candlelight-100 text-candlelight-700 flex items-center justify-center text-2xl mb-6 transition-all duration-300">
          <i class="fas fa-utensils"></i>
        </div>
        <h3 class="sc-title font-display font-bold text-xl text-navy-900 mb-3 transition-colors duration-300">Feeding Therapy</h3>
        <p class="sc-body text-gray-600 text-sm leading-relaxed mb-5 transition-colors duration-300">
          Addressing food textures, tastes, and swallowing challenges to develop a positive relationship with food and build safe, enjoyable eating habits.
        </p>
        <div class="flex flex-wrap gap-2">
          <span class="sc-tag text-xs px-3 py-1 rounded-full bg-candlelight-100 text-candlelight-700 font-medium transition-all duration-300">Sensory</span>
          <span class="sc-tag text-xs px-3 py-1 rounded-full bg-candlelight-100 text-candlelight-700 font-medium transition-all duration-300">Nutrition</span>
        </div>
      </div>

      <!-- Cognitive Therapy -->
      <div class="service-card reveal bg-gray-50 rounded-3xl p-8 cursor-default" style="transition-delay:.3s">
        <div class="sc-icon w-14 h-14 rounded-2xl bg-navy-100 text-navy-700 flex items-center justify-center text-2xl mb-6 transition-all duration-300">
          <i class="fas fa-puzzle-piece"></i>
        </div>
        <h3 class="sc-title font-display font-bold text-xl text-navy-900 mb-3 transition-colors duration-300">Cognitive Therapy</h3>
        <p class="sc-body text-gray-600 text-sm leading-relaxed mb-5 transition-colors duration-300">
          Stimulating and improving attention, memory, and problem-solving skills through targeted activities designed for children with Autism and ADHD.
        </p>
        <div class="flex flex-wrap gap-2">
          <span class="sc-tag text-xs px-3 py-1 rounded-full bg-navy-100 text-navy-700 font-medium transition-all duration-300">Memory</span>
          <span class="sc-tag text-xs px-3 py-1 rounded-full bg-navy-100 text-navy-700 font-medium transition-all duration-300">Attention</span>
        </div>
      </div>

      <!-- Physical Therapy -->
      <div class="service-card reveal bg-gray-50 rounded-3xl p-8 cursor-default" style="transition-delay:.35s">
        <div class="sc-icon w-14 h-14 rounded-2xl bg-candlelight-100 text-candlelight-700 flex items-center justify-center text-2xl mb-6 transition-all duration-300">
          <i class="fas fa-running"></i>
        </div>
        <h3 class="sc-title font-display font-bold text-xl text-navy-900 mb-3 transition-colors duration-300">Physical Therapy</h3>
        <p class="sc-body text-gray-600 text-sm leading-relaxed mb-5 transition-colors duration-300">
          Targeted interventions to improve strength, balance, and coordination for children experiencing physical challenges or motor skill difficulties.
        </p>
        <div class="flex flex-wrap gap-2">
          <span class="sc-tag text-xs px-3 py-1 rounded-full bg-candlelight-100 text-candlelight-700 font-medium transition-all duration-300">Strength</span>
          <span class="sc-tag text-xs px-3 py-1 rounded-full bg-candlelight-100 text-candlelight-700 font-medium transition-all duration-300">Balance</span>
        </div>
      </div>

      <!-- Occupational Therapy -->
      <div class="service-card reveal bg-gray-50 rounded-3xl p-8 cursor-default" style="transition-delay:.4s">
        <div class="sc-icon w-14 h-14 rounded-2xl bg-navy-100 text-navy-700 flex items-center justify-center text-2xl mb-6 transition-all duration-300">
          <i class="fas fa-hands"></i>
        </div>
        <h3 class="sc-title font-display font-bold text-xl text-navy-900 mb-3 transition-colors duration-300">Occupational Therapy</h3>
        <p class="sc-body text-gray-600 text-sm leading-relaxed mb-5 transition-colors duration-300">
          Building fine motor skills and the practical abilities needed for daily tasks, school activities, and independent living.
        </p>
        <div class="flex flex-wrap gap-2">
          <span class="sc-tag text-xs px-3 py-1 rounded-full bg-navy-100 text-navy-700 font-medium transition-all duration-300">Fine Motor</span>
          <span class="sc-tag text-xs px-3 py-1 rounded-full bg-navy-100 text-navy-700 font-medium transition-all duration-300">Daily Skills</span>
        </div>
      </div>

      <!-- Assistive Technology -->
      <div class="service-card reveal bg-gray-50 rounded-3xl p-8 cursor-default" style="transition-delay:.45s">
        <div class="sc-icon w-14 h-14 rounded-2xl bg-candlelight-100 text-candlelight-700 flex items-center justify-center text-2xl mb-6 transition-all duration-300">
          <i class="fas fa-laptop-medical"></i>
        </div>
        <h3 class="sc-title font-display font-bold text-xl text-navy-900 mb-3 transition-colors duration-300">Assistive Technology</h3>
        <p class="sc-body text-gray-600 text-sm leading-relaxed mb-5 transition-colors duration-300">
          Incorporating adaptive devices and technology tools that aid speech, support learning, and assist with daily tasks to maximize independence.
        </p>
        <div class="flex flex-wrap gap-2">
          <span class="sc-tag text-xs px-3 py-1 rounded-full bg-candlelight-100 text-candlelight-700 font-medium transition-all duration-300">AAC</span>
          <span class="sc-tag text-xs px-3 py-1 rounded-full bg-candlelight-100 text-candlelight-700 font-medium transition-all duration-300">Adaptive Tools</span>
        </div>
      </div>

      <!-- Social & Emotional -->
      <div class="service-card reveal bg-gray-50 rounded-3xl p-8 cursor-default" style="transition-delay:.5s">
        <div class="sc-icon w-14 h-14 rounded-2xl bg-navy-100 text-navy-700 flex items-center justify-center text-2xl mb-6 transition-all duration-300">
          <i class="fas fa-heart"></i>
        </div>
        <h3 class="sc-title font-display font-bold text-xl text-navy-900 mb-3 transition-colors duration-300">Social & Emotional Support</h3>
        <p class="sc-body text-gray-600 text-sm leading-relaxed mb-5 transition-colors duration-300">
          Counseling and support groups offering a safe space for children to express feelings, navigate social relationships, and learn effective coping strategies.
        </p>
        <div class="flex flex-wrap gap-2">
          <span class="sc-tag text-xs px-3 py-1 rounded-full bg-navy-100 text-navy-700 font-medium transition-all duration-300">Counseling</span>
          <span class="sc-tag text-xs px-3 py-1 rounded-full bg-navy-100 text-navy-700 font-medium transition-all duration-300">Groups</span>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ════════════════════════════════════════════
     EDUCATIONAL PROGRAMS  (split layout)
════════════════════════════════════════════ -->
<section class="relative py-24 bg-navy-900 overflow-hidden">
  <div class="absolute inset-0 pointer-events-none opacity-5"
    style="background-image: radial-gradient(circle, rgba(255,255,255,.4) 1px, transparent 1px); background-size: 30px 30px;">
  </div>
  <div class="absolute top-0 left-0 w-[600px] h-[600px] bg-candlelight-500/10 rounded-full blur-3xl -translate-x-1/3 -translate-y-1/4"></div>

  <div class="relative max-w-7xl mx-auto px-6">

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">

      <!-- Left text -->
      <div class="reveal">
        <span class="inline-block text-sm font-semibold tracking-widest text-candlelight-400 uppercase mb-4">Educational Programs</span>
        <h2 class="font-display font-bold text-4xl md:text-5xl text-white mb-6 leading-tight">
          Individualized <br/><span class="gold-text">Learning Plans</span>
        </h2>
        <p class="text-gray-300 text-lg leading-relaxed mb-8">
          Every child learns differently. Our educators design personalized learning plans built around each child's unique strengths, pace, and areas of growth — ensuring a genuinely effective educational experience.
        </p>

        <div class="space-y-4">
          <div class="flex items-start gap-4 bg-white/5 rounded-2xl p-5 border border-white/10 hover:bg-white/10 transition-all duration-300">
            <div class="w-10 h-10 rounded-xl bg-candlelight-500/20 text-candlelight-400 flex items-center justify-center flex-shrink-0">
              <i class="fas fa-user-graduate"></i>
            </div>
            <div>
              <div class="font-bold text-white mb-1">Adaptive Learning Materials</div>
              <div class="text-sm text-gray-400">Customized resources and techniques matched to each child's learning style.</div>
            </div>
          </div>
          <div class="flex items-start gap-4 bg-white/5 rounded-2xl p-5 border border-white/10 hover:bg-white/10 transition-all duration-300">
            <div class="w-10 h-10 rounded-xl bg-candlelight-500/20 text-candlelight-400 flex items-center justify-center flex-shrink-0">
              <i class="fas fa-book-reader"></i>
            </div>
            <div>
              <div class="font-bold text-white mb-1">Literacy & Numeracy Skills</div>
              <div class="text-sm text-gray-400">Systematic programs to build strong academic foundations at every level.</div>
            </div>
          </div>
          <div class="flex items-start gap-4 bg-white/5 rounded-2xl p-5 border border-white/10 hover:bg-white/10 transition-all duration-300">
            <div class="w-10 h-10 rounded-xl bg-candlelight-500/20 text-candlelight-400 flex items-center justify-center flex-shrink-0">
              <i class="fas fa-star"></i>
            </div>
            <div>
              <div class="font-bold text-white mb-1">Life Skills Development</div>
              <div class="text-sm text-gray-400">Enhancing self-care, social interaction, and daily living for long-term independence.</div>
            </div>
          </div>
        </div>
      </div>

      <!-- Right: visual card grid -->
      <div class="reveal grid grid-cols-2 gap-4">
        <div class="bg-gradient-to-br from-candlelight-500 to-candlelight-700 rounded-3xl p-8 text-navy-900">
          <i class="fas fa-child text-4xl mb-4 block"></i>
          <div class="font-display font-bold text-3xl mb-1">100%</div>
          <div class="text-sm font-semibold opacity-80">Individualized Plans</div>
        </div>
        <div class="bg-white/5 border border-white/10 rounded-3xl p-8 text-white mt-6">
          <i class="fas fa-chalkboard-teacher text-4xl text-candlelight-400 mb-4 block"></i>
          <div class="font-display font-bold text-3xl mb-1">IEP</div>
          <div class="text-sm text-gray-400">Specialized Support</div>
        </div>
        <div class="bg-white/5 border border-white/10 rounded-3xl p-8 text-white -mt-6">
          <i class="fas fa-award text-4xl text-candlelight-400 mb-4 block"></i>
          <div class="font-display font-bold text-3xl mb-1">STEM</div>
          <div class="text-sm text-gray-400">Adaptive Curriculum</div>
        </div>
        <div class="bg-gradient-to-br from-navy-700 to-navy-600 border border-white/10 rounded-3xl p-8 text-white">
          <i class="fas fa-hands-helping text-4xl text-candlelight-400 mb-4 block"></i>
          <div class="font-display font-bold text-3xl mb-1">1:1</div>
          <div class="text-sm text-gray-400">Dedicated Support</div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ════════════════════════════════════════════
     FAMILY SUPPORT  (3 accordion items)
════════════════════════════════════════════ -->
<section class="relative py-24 bg-white">
  <div class="max-w-7xl mx-auto px-6">

    <div class="text-center mb-16 reveal">
      <span class="inline-block text-sm font-semibold tracking-widest text-candlelight-600 uppercase mb-3">Family & Caregiver</span>
      <h2 class="font-display font-bold text-4xl md:text-5xl text-navy-900 mb-4">
        Support <span class="gold-text">Beyond the Child</span>
      </h2>
      <p class="text-lg text-gray-500 max-w-2xl mx-auto">
        We believe the whole family needs support. Our programs empower parents and caregivers with the tools, knowledge, and emotional backing they need.
      </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">

      <!-- Accordion -->
      <div class="space-y-4 reveal">

        <!-- Item 1 -->
        <div class="border-2 border-gray-100 rounded-2xl overflow-hidden hover:border-candlelight-200 transition-colors duration-300">
          <button class="accordion-btn w-full flex items-center justify-between p-6 text-left" onclick="toggleAccordion(this)">
            <div class="flex items-center gap-4">
              <div class="w-12 h-12 rounded-xl bg-candlelight-100 text-candlelight-700 flex items-center justify-center text-xl flex-shrink-0">
                <i class="fas fa-users"></i>
              </div>
              <div>
                <div class="font-bold text-navy-900 text-lg">Parent & Caregiver Training</div>
                <div class="text-sm text-gray-500">Equipping families with practical knowledge</div>
              </div>
            </div>
            <div class="accordion-icon text-2xl text-gray-400 flex-shrink-0 ml-4">+</div>
          </button>
          <div class="accordion-content">
            <div class="px-6 pb-6 space-y-3 text-gray-600 leading-relaxed">
              <p>We offer comprehensive training programs designed to empower parents and caregivers:</p>
              <ul class="space-y-2 mt-3">
                <li class="flex items-start gap-3"><i class="fas fa-check-circle text-candlelight-600 mt-0.5 flex-shrink-0"></i><span>Workshops on understanding Autism, ADHD, and Dyslexia</span></li>
                <li class="flex items-start gap-3"><i class="fas fa-check-circle text-candlelight-600 mt-0.5 flex-shrink-0"></i><span>Strategies for effective communication with children with special needs</span></li>
                <li class="flex items-start gap-3"><i class="fas fa-check-circle text-candlelight-600 mt-0.5 flex-shrink-0"></i><span>Guidance on creating a supportive, inclusive home environment</span></li>
                <li class="flex items-start gap-3"><i class="fas fa-check-circle text-candlelight-600 mt-0.5 flex-shrink-0"></i><span>Emotional and psychological support for parents navigating unique challenges</span></li>
              </ul>
            </div>
          </div>
        </div>

        <!-- Item 2 -->
        <div class="border-2 border-gray-100 rounded-2xl overflow-hidden hover:border-candlelight-200 transition-colors duration-300">
          <button class="accordion-btn w-full flex items-center justify-between p-6 text-left" onclick="toggleAccordion(this)">
            <div class="flex items-center gap-4">
              <div class="w-12 h-12 rounded-xl bg-navy-100 text-navy-700 flex items-center justify-center text-xl flex-shrink-0">
                <i class="fas fa-heartbeat"></i>
              </div>
              <div>
                <div class="font-bold text-navy-900 text-lg">Health & Wellness Coaching</div>
                <div class="text-sm text-gray-500">Holistic wellbeing for the whole family</div>
              </div>
            </div>
            <div class="accordion-icon text-2xl text-gray-400 flex-shrink-0 ml-4">+</div>
          </button>
          <div class="accordion-content">
            <div class="px-6 pb-6 space-y-3 text-gray-600 leading-relaxed">
              <p>Our wellness coaching supports the physical and mental health of both children and families:</p>
              <ul class="space-y-2 mt-3">
                <li class="flex items-start gap-3"><i class="fas fa-check-circle text-navy-600 mt-0.5 flex-shrink-0"></i><span>Nutritional advice and meal planning for healthy family lifestyles</span></li>
                <li class="flex items-start gap-3"><i class="fas fa-check-circle text-navy-600 mt-0.5 flex-shrink-0"></i><span>Stress management and self-care strategies for parents and caregivers</span></li>
                <li class="flex items-start gap-3"><i class="fas fa-check-circle text-navy-600 mt-0.5 flex-shrink-0"></i><span>Guidance on accessing healthcare resources and community services</span></li>
              </ul>
            </div>
          </div>
        </div>

        <!-- Item 3 -->
        <div class="border-2 border-gray-100 rounded-2xl overflow-hidden hover:border-candlelight-200 transition-colors duration-300">
          <button class="accordion-btn w-full flex items-center justify-between p-6 text-left" onclick="toggleAccordion(this)">
            <div class="flex items-center gap-4">
              <div class="w-12 h-12 rounded-xl bg-candlelight-100 text-candlelight-700 flex items-center justify-center text-xl flex-shrink-0">
                <i class="fas fa-brain"></i>
              </div>
              <div>
                <div class="font-bold text-navy-900 text-lg">Mental Health Counselling</div>
                <div class="text-sm text-gray-500">Professional emotional support & guidance</div>
              </div>
            </div>
            <div class="accordion-icon text-2xl text-gray-400 flex-shrink-0 ml-4">+</div>
          </button>
          <div class="accordion-content">
            <div class="px-6 pb-6 space-y-3 text-gray-600 leading-relaxed">
              <p>Recognizing emotional challenges faced by children and caregivers, we provide:</p>
              <ul class="space-y-2 mt-3">
                <li class="flex items-start gap-3"><i class="fas fa-check-circle text-candlelight-600 mt-0.5 flex-shrink-0"></i><span>Professional guidance for managing stress, anxiety, and emotional wellbeing</span></li>
                <li class="flex items-start gap-3"><i class="fas fa-check-circle text-candlelight-600 mt-0.5 flex-shrink-0"></i><span>Coping strategies tailored to the demands of caring for children with special needs</span></li>
                <li class="flex items-start gap-3"><i class="fas fa-check-circle text-candlelight-600 mt-0.5 flex-shrink-0"></i><span>A safe, confidential space for open discussion and emotional processing</span></li>
              </ul>
            </div>
          </div>
        </div>

      </div>

      <!-- Right sticky card -->
      <div class="reveal lg:sticky lg:top-32">
        <div class="bg-gradient-to-br from-navy-900 to-navy-800 rounded-3xl p-10 text-white relative overflow-hidden">
          <div class="absolute top-0 right-0 w-48 h-48 bg-candlelight-500/10 rounded-full blur-2xl"></div>
          <div class="relative">
            <div class="w-16 h-16 rounded-2xl bg-candlelight-500/20 flex items-center justify-center text-candlelight-400 text-3xl mb-6">
              <i class="fas fa-star"></i>
            </div>
            <h3 class="font-display font-bold text-2xl mb-4">Holistic Family Support</h3>
            <p class="text-gray-300 leading-relaxed mb-8">
              We believe in the potential of every child and in the importance of supporting their whole family. Our foundation provides comprehensive care that encompasses education, therapy, emotional wellbeing, and community engagement.
            </p>
            <div class="grid grid-cols-2 gap-4 mb-8">
              <div class="bg-white/5 rounded-xl p-4 text-center border border-white/10">
                <div class="text-2xl font-bold text-candlelight-400 mb-1">Free</div>
                <div class="text-xs text-gray-400">Initial Assessment</div>
              </div>
              <div class="bg-white/5 rounded-xl p-4 text-center border border-white/10">
                <div class="text-2xl font-bold text-candlelight-400 mb-1">24/7</div>
                <div class="text-xs text-gray-400">Online Resources</div>
              </div>
            </div>
            <a href="contact.php" class="inline-flex items-center gap-2 w-full justify-center px-8 py-4 rounded-full bg-gradient-to-r from-candlelight-500 to-candlelight-700 text-white font-bold hover:shadow-lg hover:shadow-candlelight-500/30 transition-all duration-300">
              <i class="fas fa-phone-alt"></i>
              Get Started Today
            </a>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ════════════════════════════════════════════
     HOW IT WORKS  (process steps)
════════════════════════════════════════════ -->
<section class="relative py-24 bg-gray-50 overflow-hidden">
  <div class="max-w-7xl mx-auto px-6">

    <div class="text-center mb-16 reveal">
      <span class="inline-block text-sm font-semibold tracking-widest text-candlelight-600 uppercase mb-3">The Process</span>
      <h2 class="font-display font-bold text-4xl md:text-5xl text-navy-900 mb-4">
        How We <span class="gold-text">Get Started</span>
      </h2>
      <p class="text-lg text-gray-500 max-w-2xl mx-auto">
        A simple, supportive pathway from first contact to ongoing care.
      </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-8">

      <?php
      $steps = [
        ['step'=>'01','icon'=>'fa-phone-alt','title'=>'Initial Contact','body'=>'Reach out via our website or phone. Our team responds promptly to understand your needs.'],
        ['step'=>'02','icon'=>'fa-clipboard-check','title'=>'Assessment','body'=>'A comprehensive evaluation by our specialists to understand your child\'s unique profile.'],
        ['step'=>'03','icon'=>'fa-file-medical-alt','title'=>'Care Plan','body'=>'We develop an individualized plan combining the right therapies and educational programs.'],
        ['step'=>'04','icon'=>'fa-chart-line','title'=>'Ongoing Support','body'=>'Regular progress reviews, parent updates, and continuous adjustment of the care plan.'],
      ];
      foreach($steps as $i => $s): ?>
      <div class="step-connector reveal text-center" style="transition-delay:<?= $i * 0.1 ?>s">
        <div class="relative inline-flex items-center justify-center w-20 h-20 rounded-full bg-gradient-to-br from-candlelight-500 to-candlelight-700 text-white text-2xl mb-5 shadow-lg shadow-candlelight-500/25">
          <i class="fas <?= $s['icon'] ?>"></i>
          <span class="absolute -top-2 -right-2 w-7 h-7 rounded-full bg-navy-900 border-2 border-white text-white text-xs font-bold flex items-center justify-center"><?= $s['step'] ?></span>
        </div>
        <h3 class="font-display font-bold text-xl text-navy-900 mb-3"><?= $s['title'] ?></h3>
        <p class="text-gray-600 text-sm leading-relaxed"><?= $s['body'] ?></p>
      </div>
      <?php endforeach; ?>

    </div>
  </div>
</section>

<!-- ════════════════════════════════════════════
     CONDITIONS WE SUPPORT
════════════════════════════════════════════ -->
<section class="relative py-24 bg-white">
  <div class="max-w-7xl mx-auto px-6">

    <div class="text-center mb-16 reveal">
      <span class="inline-block text-sm font-semibold tracking-widest text-candlelight-600 uppercase mb-3">Conditions</span>
      <h2 class="font-display font-bold text-4xl md:text-5xl text-navy-900 mb-4">
        Who We <span class="gold-text">Support</span>
      </h2>
      <p class="text-lg text-gray-500 max-w-2xl mx-auto">
        Our programs are designed for children across a wide range of special needs and learning differences.
      </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

      <a href="autism.php" class="support-card reveal group block bg-navy-900 rounded-3xl overflow-hidden">
        <div class="bg-gradient-to-br from-blue-500/20 to-purple-500/20 p-8">
          <div class="w-16 h-16 rounded-2xl bg-white/10 flex items-center justify-center text-white text-3xl mb-6 group-hover:bg-candlelight-500/30 transition-all duration-300">
            <i class="fas fa-puzzle-piece"></i>
          </div>
          <h3 class="font-display font-bold text-2xl text-white mb-3">Autism Spectrum</h3>
          <p class="text-gray-300 leading-relaxed mb-6">
            Comprehensive ABA-based behavioral therapies, social skills programs, and individualized educational plans for children across the autism spectrum.
          </p>
          <div class="flex items-center gap-2 text-candlelight-400 font-semibold text-sm group-hover:gap-4 transition-all duration-300">
            Learn More <i class="fas fa-arrow-right"></i>
          </div>
        </div>
      </a>

      <a href="adhd.php" class="support-card reveal group block bg-navy-900 rounded-3xl overflow-hidden" style="transition-delay:.1s">
        <div class="bg-gradient-to-br from-candlelight-500/20 to-orange-500/20 p-8">
          <div class="w-16 h-16 rounded-2xl bg-white/10 flex items-center justify-center text-white text-3xl mb-6 group-hover:bg-candlelight-500/30 transition-all duration-300">
            <i class="fas fa-bolt"></i>
          </div>
          <h3 class="font-display font-bold text-2xl text-white mb-3">ADHD</h3>
          <p class="text-gray-300 leading-relaxed mb-6">
            Focused cognitive and behavioral strategies to help children with ADHD build attention, manage impulses, and unlock their energy positively.
          </p>
          <div class="flex items-center gap-2 text-candlelight-400 font-semibold text-sm group-hover:gap-4 transition-all duration-300">
            Learn More <i class="fas fa-arrow-right"></i>
          </div>
        </div>
      </a>

      <a href="dyslexia.php" class="support-card reveal group block bg-navy-900 rounded-3xl overflow-hidden" style="transition-delay:.2s">
        <div class="bg-gradient-to-br from-green-500/20 to-teal-500/20 p-8">
          <div class="w-16 h-16 rounded-2xl bg-white/10 flex items-center justify-center text-white text-3xl mb-6 group-hover:bg-candlelight-500/30 transition-all duration-300">
            <i class="fas fa-book-open"></i>
          </div>
          <h3 class="font-display font-bold text-2xl text-white mb-3">Dyslexia</h3>
          <p class="text-gray-300 leading-relaxed mb-6">
            Specialized reading interventions, multi-sensory learning techniques, and speech therapy to support children with dyslexia at every age.
          </p>
          <div class="flex items-center gap-2 text-candlelight-400 font-semibold text-sm group-hover:gap-4 transition-all duration-300">
            Learn More <i class="fas fa-arrow-right"></i>
          </div>
        </div>
      </a>

    </div>
  </div>
</section>

<!-- ════════════════════════════════════════════
     CTA SECTION
════════════════════════════════════════════ -->
<section class="relative py-32 overflow-hidden">
  <!-- Gold gradient background -->
  <div class="absolute inset-0 bg-gradient-to-br from-candlelight-500 via-candlelight-600 to-candlelight-700"></div>
  <!-- Noise texture overlay -->
  <div class="absolute inset-0 opacity-10"
    style="background-image: url('data:image/svg+xml,%3Csvg viewBox=\'0 0 256 256\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cfilter id=\'noise\'%3E%3CfeTurbulence type=\'fractalNoise\' baseFrequency=\'0.9\' numOctaves=\'4\' stitchTiles=\'stitch\'/%3E%3C/filter%3E%3Crect width=\'100%25\' height=\'100%25\' filter=\'url(%23noise)\' opacity=\'1\'/%3E%3C/svg%3E');">
  </div>
  <!-- Floating badge -->
  <div class="float-badge absolute top-12 right-12 hidden lg:flex items-center gap-2 bg-navy-900/80 backdrop-blur-sm rounded-full px-5 py-3 text-white text-sm font-semibold border border-white/10">
    <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></span>
    Accepting New Referrals
  </div>

  <div class="relative max-w-4xl mx-auto px-6 text-center">
    <div class="reveal">
      <h2 class="font-display font-bold text-4xl md:text-6xl text-navy-900 mb-6 leading-tight">
        Ready to Take the <br/>Next Step?
      </h2>
      <p class="text-xl text-navy-800/80 max-w-2xl mx-auto mb-12">
        Every child deserves the right support. Contact us today for a free initial consultation and let's build a plan together.
      </p>
      <div class="flex flex-wrap justify-center gap-4">
        <a href="contact.php" class="inline-flex items-center gap-2 px-10 py-5 rounded-full bg-navy-900 text-white font-bold text-lg hover:bg-navy-800 transition-all duration-300 shadow-xl">
          <i class="fas fa-envelope"></i>
          Contact Us Today
        </a>
        <a href="donate.php" class="inline-flex items-center gap-2 px-10 py-5 rounded-full border-2 border-navy-900 text-navy-900 font-bold text-lg hover:bg-navy-900 hover:text-white transition-all duration-300">
          <i class="fas fa-heart"></i>
          Support Our Mission
        </a>
      </div>
    </div>
  </div>
</section>

<!-- ════════════════════════════════════════════
     SCRIPTS
════════════════════════════════════════════ -->
<script>
  // ── Scroll reveal ──
  const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach((entry, idx) => {
      if (entry.isIntersecting) {
        entry.target.style.transitionDelay = entry.target.style.transitionDelay || '0s';
        entry.target.classList.add('visible');
        revealObserver.unobserve(entry.target);
      }
    });
  }, { threshold: 0.12, rootMargin: '0px 0px -60px 0px' });

  document.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));

  // ── Hero animations ──
  document.addEventListener("DOMContentLoaded", () => {
    const pref = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    if (pref) {
      document.querySelectorAll('.opacity-0').forEach(el => el.style.opacity = '1');
      return;
    }
    const tl = [
      { el: '.hero-eye',  delay: 0   },
      { el: '.hero-h1',   delay: 150 },
      { el: '.hero-p',    delay: 300 },
      { el: '.hero-ctas', delay: 450 },
      { el: '.hero-cards',delay: 550 },
    ];
    tl.forEach(({ el, delay }) => {
      const nodes = document.querySelectorAll(el);
      nodes.forEach(node => {
        setTimeout(() => {
          node.style.transition = 'opacity .8s cubic-bezier(0.22,1,0.36,1), transform .8s cubic-bezier(0.22,1,0.36,1)';
          node.style.transform  = 'translateY(0)';
          node.style.opacity    = '1';
        }, delay);
      });
    });
  });

  // ── Accordion ──
  function toggleAccordion(btn) {
    const content = btn.nextElementSibling;
    const icon    = btn.querySelector('.accordion-icon');
    const isOpen  = content.classList.contains('open');

    // Close all
    document.querySelectorAll('.accordion-content').forEach(c => c.classList.remove('open'));
    document.querySelectorAll('.accordion-icon').forEach(i => i.classList.remove('open'));

    if (!isOpen) {
      content.classList.add('open');
      icon.classList.add('open');
    }
  }

  // Auto-open first accordion
  document.addEventListener("DOMContentLoaded", () => {
    const firstBtn = document.querySelector('.accordion-btn');
    if (firstBtn) toggleAccordion(firstBtn);
  });
</script>

<?php include './includes/footer.php'; ?>