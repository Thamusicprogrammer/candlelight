<?php include 'includes/header.php'; ?>

<style>
  :root {
    --cl-gold:   #FFA726;
    --cl-gold-d: #FB8C00;
    --cl-navy:   #1A237E;
    --cl-navy-m: #283593;
  }

  .gold-text {
    background: linear-gradient(135deg, var(--cl-gold) 0%, var(--cl-gold-d) 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
  }

  /* ── Process step cards ── */
  .process-step {
    transition: transform 0.4s cubic-bezier(0.22,1,0.36,1), box-shadow 0.4s ease;
    position: relative;
  }
  .process-step:hover {
    transform: translateY(-8px);
    box-shadow: 0 32px 64px -16px rgba(26,35,126,.2);
  }

  /* ── Process connector ── */
  .process-step::after {
    content: '';
    position: absolute;
    top: 50%;
    right: -3rem;
    width: 3rem;
    height: 3px;
    background: linear-gradient(90deg, var(--cl-gold), transparent);
  }
  @media (max-width: 768px) {
    .process-step::after {
      display: none;
    }
  }
  .process-step:last-child::after { display: none; }

  /* ── Approach cards ── */
  .approach-card {
    transition: transform 0.35s ease, box-shadow 0.35s ease;
  }
  .approach-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 20px 40px -8px rgba(26,35,126,.15);
  }

  /* ── Image placeholder ── */
  .img-placeholder {
    background: linear-gradient(135deg, #f0f0f0 0%, #e0e0e0 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #999;
    font-size: 3rem;
    position: relative;
    overflow: hidden;
  }
  .img-placeholder::before {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,.3), transparent);
    animation: shimmer 2s infinite;
  }
  @keyframes shimmer {
    0% { transform: translateX(-100%); }
    100% { transform: translateX(100%); }
  }

  /* ── Quote styling ── */
  .quote-card {
    position: relative;
  }
  .quote-card::before {
    content: '"';
    position: absolute;
    top: -1rem;
    left: 1rem;
    font-size: 6rem;
    font-family: Georgia, serif;
    color: rgba(255,167,38,.15);
    line-height: 1;
  }

  /* ── Reveal ── */
  .reveal { opacity: 0; transform: translateY(28px); transition: opacity .65s ease, transform .65s ease; }
  .reveal.visible { opacity: 1; transform: none; }
</style>

<!-- ════════════════════════════════════════════
     HERO
════════════════════════════════════════════ -->
<section class="relative pt-32 pb-28 overflow-hidden bg-gradient-to-br from-navy-900 via-navy-800 to-navy-900">
  <div class="absolute inset-0 opacity-5 pointer-events-none"
    style="background-image:linear-gradient(rgba(255,255,255,.4) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.4) 1px,transparent 1px);background-size:60px 60px;"></div>
  <div class="absolute top-0 right-0 w-[700px] h-[700px] bg-candlelight-500/10 rounded-full blur-3xl translate-x-1/3 -translate-y-1/3 pointer-events-none"></div>
  <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-navy-600/30 rounded-full blur-3xl -translate-x-1/4 translate-y-1/4 pointer-events-none"></div>

  <div class="relative max-w-7xl mx-auto px-6">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
      
      <!-- Left: Copy -->
      <div>
        <span class="hero-eye inline-flex items-center gap-2 px-4 py-2 rounded-full bg-candlelight-500/15 border border-candlelight-500/30 text-candlelight-300 text-sm font-semibold mb-6 opacity-0">
          <span class="w-2 h-2 rounded-full bg-candlelight-400 animate-pulse"></span>
          Evidence-Based Care
        </span>
        <h1 class="hero-h1 font-display font-bold text-5xl md:text-7xl text-white leading-[1.05] mb-6 opacity-0">
          Therapy<br/><span class="gold-text">Team</span>
        </h1>
        <p class="hero-p text-xl text-gray-300 leading-relaxed mb-8 opacity-0">
          Compassionate, evidence-based support for children with developmental and learning needs. We partner closely with families to ensure each child receives personalised, effective, and holistic care that extends beyond our sessions into everyday life.
        </p>
        <div class="hero-cta flex flex-wrap gap-4 opacity-0">
          <a href="#process" class="inline-flex items-center gap-2 px-8 py-4 rounded-full bg-gradient-to-r from-candlelight-500 to-candlelight-700 text-white font-bold hover:shadow-xl hover:shadow-candlelight-500/30 hover:-translate-y-0.5 transition-all duration-300">
            Our Process <i class="fas fa-arrow-down text-sm"></i>
          </a>
          <a href="contact.php" class="inline-flex items-center gap-2 px-8 py-4 rounded-full border-2 border-white/20 text-white font-bold hover:bg-white/10 transition-all duration-300">
            Get Started <i class="fas fa-arrow-right text-sm"></i>
          </a>
        </div>
      </div>

      <!-- Right: Image -->
      <div class="hero-img opacity-0">
        <div class="img-placeholder rounded-3xl shadow-2xl border-4 border-white/10" style="height: 400px;">
          <i class="fas fa-hands-helping"></i>
        </div>
        <p class="text-center text-gray-400 text-xs mt-3 italic">Therapist working with child and family</p>
      </div>

    </div>
  </div>
</section>

<!-- ════════════════════════════════════════════
     MISSION STATEMENT
════════════════════════════════════════════ -->
<section class="relative py-20 bg-white">
  <div class="max-w-4xl mx-auto px-6 reveal">
    <div class="quote-card bg-gradient-to-br from-candlelight-50 to-white rounded-3xl border-2 border-candlelight-100 p-10 md:p-12">
      <h2 class="font-display font-bold text-3xl md:text-4xl text-navy-900 mb-6 leading-snug">
        Parents are their child's strongest and most consistent therapists
      </h2>
      <p class="text-gray-700 text-lg leading-relaxed mb-4">
        Because of the natural bond between parents and their children, we work closely with families to ensure therapy extends beyond sessions and becomes part of daily life.
      </p>
      <p class="text-gray-600 leading-relaxed">
        Our model is built around empowering parents with the confidence, tools, and strategies they need to help their child thrive — at home, at school, and in the community.
      </p>
    </div>
  </div>
</section>

<!-- ════════════════════════════════════════════
     OUR PROCESS
════════════════════════════════════════════ -->
<section id="process" class="relative py-24 bg-gray-50">
  <div class="max-w-7xl mx-auto px-6">

    <div class="text-center mb-14 reveal">
      <span class="inline-block text-xs font-bold uppercase tracking-widest text-candlelight-600 mb-3">How We Work</span>
      <h2 class="font-display font-bold text-4xl md:text-5xl text-navy-900 mb-4">
        Our <span class="gold-text">Process</span>
      </h2>
      <p class="text-gray-500 text-lg max-w-2xl mx-auto">
        A structured and supportive onboarding pathway — from first enquiry to personalised therapy program.
      </p>
    </div>

    <!-- Process Steps -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-16 reveal">
      <?php
      $processSteps = [
        [
          'num'=>'1','title'=>'Initial Consultation','icon'=>'fa-comments','color'=>'from-blue-500 to-blue-600',
          'desc'=>'We schedule a consultation meeting to understand your child\'s unique needs, strengths, and challenges.'
        ],
        [
          'num'=>'2','title'=>'Intake & Review','icon'=>'fa-clipboard-list','color'=>'from-purple-500 to-purple-600',
          'desc'=>'An intake packet is sent to complete. Our team reviews it within 5 working days to get a full picture.'
        ],
        [
          'num'=>'3','title'=>'Assessment Session','icon'=>'fa-search','color'=>'from-green-500 to-green-600',
          'desc'=>'Comprehensive assessment meeting to evaluate developmental profile and determine intervention plan.'
        ],
        [
          'num'=>'4','title'=>'Onboarding & Assignment','icon'=>'fa-user-check','color'=>'from-orange-500 to-orange-600',
          'desc'=>'Family is onboarded into our system and a supervising therapist is assigned to coordinate care.'
        ],
      ];
      foreach($processSteps as $i => $step): ?>
      <div class="process-step" style="transition-delay:<?= $i*0.1 ?>s">
        <div class="bg-white rounded-3xl border-2 border-gray-200 overflow-hidden h-full">
          <div class="bg-gradient-to-br <?= $step['color'] ?> p-6 text-white">
            <div class="flex items-center gap-3 mb-3">
              <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center font-bold text-xl">
                <?= $step['num'] ?>
              </div>
              <div class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center">
                <i class="fas <?= $step['icon'] ?>"></i>
              </div>
            </div>
            <h3 class="font-bold text-lg mb-2"><?= $step['title'] ?></h3>
          </div>
          <div class="p-6">
            <p class="text-gray-600 text-sm leading-relaxed"><?= $step['desc'] ?></p>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <!-- Process Image -->
    <div class="reveal">
      <div class="img-placeholder rounded-2xl shadow-lg" style="height: 300px;">
        <i class="fas fa-route"></i>
      </div>
      <p class="text-center text-gray-500 text-xs mt-3 italic">Journey from first contact to ongoing family partnership</p>
    </div>

  </div>
</section>

<!-- ════════════════════════════════════════════
     OUR APPROACH
════════════════════════════════════════════ -->
<section class="relative py-24 bg-white">
  <div class="max-w-7xl mx-auto px-6">

    <div class="text-center mb-14 reveal">
      <span class="inline-block text-xs font-bold uppercase tracking-widest text-candlelight-600 mb-3">Our Philosophy</span>
      <h2 class="font-display font-bold text-4xl md:text-5xl text-navy-900 mb-4">
        Family-Centered <span class="gold-text">Approach</span>
      </h2>
      <p class="text-gray-500 text-lg max-w-2xl mx-auto">
        We equip families with confidence, tools, and strategies to help their child thrive — not just in sessions, but in everyday life.
      </p>
    </div>

    <!-- Image + What We Do -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 mb-16 reveal">
      <div>
        <div class="img-placeholder rounded-2xl shadow-lg mb-4" style="height: 400px;">
          <i class="fas fa-users"></i>
        </div>
        <p class="text-center text-gray-500 text-xs italic">Parent training session in progress</p>
      </div>

      <div class="flex flex-col justify-center">
        <h3 class="font-display font-bold text-3xl text-navy-900 mb-6">
          How We <span class="gold-text">Empower</span> Families
        </h3>
        <div class="space-y-4">
          <?php
          $empowerment = [
            ['icon'=>'fa-graduation-cap','title'=>'Tailored Training & Coaching','desc'=>'Personalized parent coaching sessions to build skills and confidence'],
            ['icon'=>'fa-heart','title'=>'Emotional & Practical Support','desc'=>'Ongoing support that addresses the whole family\'s wellbeing'],
            ['icon'=>'fa-chalkboard-teacher','title'=>'Workshops & Seminars','desc'=>'Community learning sessions, parent workshops, and educational events'],
            ['icon'=>'fa-home','title'=>'Real-Life Integration','desc'=>'Strategies designed to fit naturally into your daily routines and lifestyle'],
          ];
          foreach($empowerment as $e): ?>
          <div class="flex items-start gap-4 p-5 bg-gray-50 rounded-2xl border border-gray-200 hover:border-candlelight-200 hover:bg-candlelight-50/50 transition-all duration-300">
            <div class="w-12 h-12 rounded-xl bg-candlelight-100 text-candlelight-600 flex items-center justify-center flex-shrink-0">
              <i class="fas <?= $e['icon'] ?>"></i>
            </div>
            <div>
              <h4 class="font-bold text-navy-900 mb-1"><?= $e['title'] ?></h4>
              <p class="text-gray-600 text-sm"><?= $e['desc'] ?></p>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <!-- 4 Core Pillars -->
    <div class="reveal">
      <h3 class="font-bold text-navy-900 text-2xl mb-8 text-center">Our Core Commitments</h3>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <?php
        $pillars = [
          ['icon'=>'fa-chalkboard-teacher','title'=>'Train & Coach','desc'=>'Provide tailored training and coaching to parents','color'=>'from-blue-500 to-blue-600'],
          ['icon'=>'fa-hands-helping','title'=>'Support Holistically','desc'=>'Support families emotionally, practically, and strategically','color'=>'from-purple-500 to-purple-600'],
          ['icon'=>'fa-users-class','title'=>'Educate Continuously','desc'=>'Offer ongoing education through workshops and seminars','color'=>'from-green-500 to-green-600'],
          ['icon'=>'fa-calendar-check','title'=>'Integrate Daily','desc'=>'Create interventions that fit into real-life routines','color'=>'from-orange-500 to-orange-600'],
        ];
        foreach($pillars as $p): ?>
        <div class="approach-card bg-gradient-to-br <?= $p['color'] ?> rounded-2xl p-7 text-white text-center">
          <div class="w-16 h-16 rounded-2xl bg-white/20 flex items-center justify-center mx-auto mb-5">
            <i class="fas <?= $p['icon'] ?> text-2xl"></i>
          </div>
          <h4 class="font-bold text-lg mb-3"><?= $p['title'] ?></h4>
          <p class="text-white/90 text-sm leading-relaxed"><?= $p['desc'] ?></p>
        </div>
        <?php endforeach; ?>
      </div>
    </div>

  </div>
</section>

<!-- ════════════════════════════════════════════
     PARENT TESTIMONIAL
════════════════════════════════════════════ -->
<section class="relative py-24 bg-gradient-to-br from-navy-900 to-navy-800 overflow-hidden">
  <div class="absolute inset-0 opacity-5 pointer-events-none"
    style="background-image:radial-gradient(circle,rgba(255,255,255,.4) 1px,transparent 1px);background-size:30px 30px;"></div>

  <div class="relative max-w-4xl mx-auto px-6 text-center reveal">
    <i class="fas fa-quote-left text-candlelight-500 text-4xl mb-6 block"></i>
    <blockquote class="font-display text-2xl md:text-3xl text-white leading-relaxed mb-8">
      "The therapy team didn't just work with my son — they equipped me with the tools to be his best advocate and teacher every single day."
    </blockquote>
    <div class="flex items-center justify-center gap-3">
      <div class="w-12 h-12 rounded-full bg-candlelight-500/20 flex items-center justify-center text-candlelight-400 font-bold">
        M
      </div>
      <div class="text-left">
        <div class="font-bold text-white">Mercy A.</div>
        <div class="text-gray-400 text-sm">Parent, Lagos</div>
      </div>
    </div>
  </div>
</section>

<!-- ════════════════════════════════════════════
     OUR GOAL
════════════════════════════════════════════ -->
<section class="relative py-24 bg-white">
  <div class="max-w-5xl mx-auto px-6 reveal">
    <div class="bg-gradient-to-br from-candlelight-500 via-candlelight-600 to-candlelight-700 rounded-3xl p-10 md:p-16 text-center relative overflow-hidden">
      <div class="absolute inset-0 opacity-10"
        style="background-image:url('data:image/svg+xml,%3Csvg viewBox=%220 0 256 256%22 xmlns=%22http://www.w3.org/2000/svg%22%3E%3Cfilter id=%22n%22%3E%3CfeTurbulence type=%22fractalNoise%22 baseFrequency=%220.9%22 numOctaves=%224%22 stitchTiles=%22stitch%22/%3E%3C/filter%3E%3Crect width=%22100%25%22 height=%22100%25%22 filter=%22url(%23n)%22 opacity=%221%22/%3E%3C/svg%3E');"></div>
      
      <div class="relative">
        <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-navy-900/20 text-navy-900 mb-6">
          <i class="fas fa-bullseye text-4xl"></i>
        </div>
        <h2 class="font-display font-bold text-4xl md:text-5xl text-navy-900 mb-6">
          Our Goal is Simple
        </h2>
        <p class="text-navy-800/90 text-xl md:text-2xl max-w-3xl mx-auto leading-relaxed">
          To equip families with the confidence, tools, and strategies they need to help their child thrive — today, tomorrow, and for years to come.
        </p>
      </div>
    </div>
  </div>
</section>

<!-- ════════════════════════════════════════════
     SERVICES OVERVIEW
════════════════════════════════════════════ -->
<section class="relative py-24 bg-gray-50">
  <div class="max-w-7xl mx-auto px-6">
    
    <div class="text-center mb-14 reveal">
      <span class="inline-block text-xs font-bold uppercase tracking-widest text-candlelight-600 mb-3">What We Offer</span>
      <h2 class="font-display font-bold text-4xl md:text-5xl text-navy-900 mb-4">
        Therapy <span class="gold-text">Services</span>
      </h2>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 reveal">
      <?php
      $services = [
        ['icon'=>'fa-brain','title'=>'Applied Behavior Analysis (ABA)','desc'=>'Evidence-based therapy for autism spectrum disorder'],
        ['icon'=>'fa-comments','title'=>'Speech & Language Therapy','desc'=>'Communication and language development support'],
        ['icon'=>'fa-utensils','title'=>'Feeding Therapy','desc'=>'Addressing sensory and nutritional feeding challenges'],
        ['icon'=>'fa-hand-paper','title'=>'Occupational Therapy','desc'=>'Fine motor skills and daily living activities'],
        ['icon'=>'fa-running','title'=>'Physical Therapy','desc'=>'Gross motor development and strength building'],
        ['icon'=>'fa-user-friends','title'=>'Social & Emotional Support','desc'=>'Building relationships and emotional regulation'],
      ];
      foreach($services as $s): ?>
      <div class="bg-white rounded-2xl p-7 border border-gray-200 hover:border-candlelight-300 hover:shadow-lg transition-all duration-300">
        <div class="w-12 h-12 rounded-xl bg-candlelight-100 text-candlelight-600 flex items-center justify-center text-xl mb-4">
          <i class="fas <?= $s['icon'] ?>"></i>
        </div>
        <h3 class="font-bold text-navy-900 text-lg mb-2"><?= $s['title'] ?></h3>
        <p class="text-gray-600 text-sm"><?= $s['desc'] ?></p>
      </div>
      <?php endforeach; ?>
    </div>

    <div class="mt-10 text-center reveal">
      <a href="what-we-offer.php" class="inline-flex items-center gap-2 text-candlelight-600 font-bold hover:text-candlelight-700 transition-colors">
        View All Services & Programs <i class="fas fa-arrow-right"></i>
      </a>
    </div>

  </div>
</section>

<!-- ════════════════════════════════════════════
     CTA SECTION
════════════════════════════════════════════ -->
<section class="relative py-28 overflow-hidden bg-gradient-to-br from-navy-900 via-navy-800 to-navy-900">
  <div class="absolute inset-0 opacity-5 pointer-events-none"
    style="background-image:linear-gradient(rgba(255,255,255,.4) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.4) 1px,transparent 1px);background-size:60px 60px;"></div>

  <div class="relative max-w-4xl mx-auto px-6 text-center reveal">
    <h2 class="font-display font-bold text-4xl md:text-6xl text-white mb-6 leading-tight">
      Ready to Start<br/>Your Family's Journey?
    </h2>
    <p class="text-gray-300 text-xl max-w-2xl mx-auto mb-12">
      Take the first step today. Our compassionate therapy team is here to partner with you and help your child reach their full potential.
    </p>
    <div class="flex flex-wrap justify-center gap-4">
      <a href="contact.php"
         class="inline-flex items-center gap-2 px-10 py-5 rounded-full bg-gradient-to-r from-candlelight-500 to-candlelight-700 text-white font-bold text-lg hover:shadow-xl hover:shadow-candlelight-500/30 hover:-translate-y-0.5 transition-all duration-300 shadow-xl">
        <i class="fas fa-phone-alt"></i> Schedule a Consultation
      </a>
      <a href="what-we-offer.php"
         class="inline-flex items-center gap-2 px-10 py-5 rounded-full border-2 border-white/20 text-white font-bold text-lg hover:bg-white/10 transition-all duration-300">
        <i class="fas fa-info-circle"></i> Learn More
      </a>
    </div>
  </div>
</section>

<!-- ════════════════════════════════════════════
     SCRIPTS
════════════════════════════════════════════ -->
<script>
  /* ── Reveal ── */
  const revObs = new IntersectionObserver(entries => {
    entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); revObs.unobserve(e.target); } });
  }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });
  document.querySelectorAll('.reveal').forEach(el => revObs.observe(el));

  /* ── Hero entrance ── */
  document.addEventListener('DOMContentLoaded', () => {
    [['.hero-eye',0],['.hero-h1',140],['.hero-p',280],['.hero-cta',420],['.hero-img',560]].forEach(([sel, d]) => {
      const el = document.querySelector(sel);
      if (!el) return;
      el.style.transition = 'opacity .85s cubic-bezier(0.22,1,0.36,1), transform .85s cubic-bezier(0.22,1,0.36,1)';
      el.style.transform  = 'translateY(22px)';
      setTimeout(() => { el.style.transform = 'translateY(0)'; el.style.opacity = '1'; }, d);
    });
  });
</script>

<?php include 'includes/footer.php'; ?>