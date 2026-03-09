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

  /* ── Media cards ── */
  .media-card {
    transition: transform 0.4s cubic-bezier(0.22,1,0.36,1), box-shadow 0.4s ease;
  }
  .media-card:hover {
    transform: translateY(-12px) scale(1.02);
    box-shadow: 0 32px 64px -16px rgba(26,35,126,.25);
  }

  /* ── Platform badges ── */
  .platform-badge {
    transition: all 0.3s ease;
    cursor: pointer;
  }
  .platform-badge:hover {
    transform: scale(1.1);
    box-shadow: 0 8px 16px rgba(0,0,0,.15);
  }

  /* ── Story gallery ── */
  .story-item {
    transition: transform 0.4s ease, filter 0.4s ease;
    cursor: pointer;
  }
  .story-item:hover {
    transform: scale(1.05);
    filter: brightness(1.1);
  }

  /* ── Behind scenes ── */
  .bts-card {
    transition: all 0.4s ease;
  }
  .bts-card:hover {
    transform: translateY(-6px);
  }

  /* ── Floating animation ── */
  @keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-20px); }
  }
  .float { animation: float 3s ease-in-out infinite; }

  /* ── Pulse animation ── */
  @keyframes pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.05); }
  }
  .pulse-slow { animation: pulse 3s ease-in-out infinite; }

  /* ── Reveal ── */
  .reveal { opacity: 0; transform: translateY(28px); transition: opacity .65s ease, transform .65s ease; }
  .reveal.visible { opacity: 1; transform: none; }

  /* ── Video player styling ── */
  .video-wrapper {
    position: relative;
    padding-bottom: 56.25%; /* 16:9 aspect ratio */
    height: 0;
    overflow: hidden;
    border-radius: 1.5rem;
  }
  .video-wrapper iframe {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    border-radius: 1.5rem;
  }

  /* ── Counter animation ── */
  .counter { font-variant-numeric: tabular-nums; }
</style>

<!-- ════════════════════════════════════════════
     HERO
════════════════════════════════════════════ -->
<section class="relative pt-32 pb-28 overflow-hidden bg-gradient-to-br from-navy-900 via-navy-800 to-navy-900">
  <div class="absolute inset-0 opacity-10 pointer-events-none"
    style="background-image:linear-gradient(rgba(255,255,255,.4) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.4) 1px,transparent 1px);background-size:60px 60px;"></div>
  
  <!-- Floating gradient orbs -->
  <div class="absolute top-20 left-10 w-72 h-72 bg-candlelight-500/20 rounded-full blur-3xl float"></div>
  <div class="absolute bottom-20 right-10 w-96 h-96 bg-candlelight-600/15 rounded-full blur-3xl" style="animation: float 4s ease-in-out infinite; animation-delay: 1s;"></div>
  <div class="absolute top-1/2 left-1/3 w-64 h-64 bg-candlelight-400/15 rounded-full blur-3xl" style="animation: float 5s ease-in-out infinite; animation-delay: 2s;"></div>

  <div class="relative max-w-7xl mx-auto px-6">
    <div class="text-center max-w-4xl mx-auto">
      
      <span class="hero-eye inline-flex items-center gap-2 px-4 py-2 rounded-full bg-candlelight-500/15 border border-candlelight-500/30 text-candlelight-300 text-sm font-semibold mb-6 opacity-0">
        <span class="w-2 h-2 rounded-full bg-candlelight-400 animate-pulse"></span>
        Storytellers • Creators • Advocates
      </span>
      
      <h1 class="hero-h1 font-display font-bold text-5xl md:text-7xl text-white leading-[1.05] mb-6 opacity-0">
        The <span class="gold-text">Media</span> Team
      </h1>
      
      <p class="hero-p text-xl text-gray-300 leading-relaxed mb-10 opacity-0 max-w-3xl mx-auto">
        A collective of skilled professionals using content, visuals, and social platforms to amplify one powerful vision: <strong class="text-white">empowering special hearts, one flame at a time</strong>.
      </p>

      <div class="hero-cta flex flex-wrap justify-center gap-4 opacity-0">
        <a href="#what-we-do" class="inline-flex items-center gap-2 px-8 py-4 rounded-full bg-gradient-to-r from-candlelight-500 to-candlelight-700 text-white font-bold hover:shadow-xl hover:shadow-candlelight-500/30 hover:-translate-y-0.5 transition-all duration-300">
          Our Mission <i class="fas fa-arrow-down text-sm"></i>
        </a>
        <a href="#our-work" class="inline-flex items-center gap-2 px-8 py-4 rounded-full border-2 border-white/20 text-white font-bold hover:bg-white/10 transition-all duration-300">
          See Our Work <i class="fas fa-images text-sm"></i>
        </a>
      </div>

      <!-- Platform Icons -->
      <div class="hero-platforms flex flex-wrap justify-center gap-4 mt-12 opacity-0">
        <div class="platform-badge w-14 h-14 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 flex items-center justify-center text-white hover:bg-candlelight-500 transition-all">
          <i class="fab fa-instagram text-xl"></i>
        </div>
        <div class="platform-badge w-14 h-14 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 flex items-center justify-center text-white hover:bg-candlelight-500 transition-all">
          <i class="fab fa-facebook-f text-xl"></i>
        </div>
        <div class="platform-badge w-14 h-14 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 flex items-center justify-center text-white hover:bg-candlelight-500 transition-all">
          <i class="fab fa-twitter text-xl"></i>
        </div>
        <div class="platform-badge w-14 h-14 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 flex items-center justify-center text-white hover:bg-candlelight-500 transition-all">
          <i class="fab fa-youtube text-xl"></i>
        </div>
        <div class="platform-badge w-14 h-14 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 flex items-center justify-center text-white hover:bg-candlelight-500 transition-all">
          <i class="fab fa-linkedin-in text-xl"></i>
        </div>
        <div class="platform-badge w-14 h-14 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 flex items-center justify-center text-white hover:bg-candlelight-500 transition-all">
          <i class="fab fa-tiktok text-xl"></i>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ════════════════════════════════════════════
     WHAT WE DO
════════════════════════════════════════════ -->
<section id="what-we-do" class="relative py-24 bg-white">
  <div class="max-w-7xl mx-auto px-6">

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
      
      <!-- Left: Visual -->
      <div class="reveal">
        <div class="img-placeholder rounded-3xl shadow-2xl" style="height: 500px;">
          <i class="fas fa-camera-retro"></i>
        </div>
        <p class="text-center text-gray-500 text-xs mt-4 italic">Behind the lens: Capturing authentic stories</p>
      </div>

      <!-- Right: Copy -->
      <div>
        <span class="reveal inline-block text-xs font-bold uppercase tracking-widest text-candlelight-600 mb-3">Our Purpose</span>
        <h2 class="reveal font-display font-bold text-4xl md:text-5xl text-navy-900 mb-6 leading-tight">
          Honest Storytelling,<br/><span class="gold-text">Powerful Impact</span>
        </h2>
        
        <div class="space-y-6">
          <p class="reveal text-gray-700 text-lg leading-relaxed">
            Through honest storytelling, creative visuals, and intentional design, we spotlight the truths and lived realities within the special needs community.
          </p>
          
          <div class="reveal space-y-4">
            <?php
            $purposes = [
              ['icon'=>'fa-eye','text'=>'We raise awareness about the realities children with special needs face'],
              ['icon'=>'fa-lightbulb','text'=>'We shape perception through authentic, compelling narratives'],
              ['icon'=>'fa-comments','text'=>'We drive meaningful conversations that matter'],
              ['icon'=>'fa-heart','text'=>'We promote inclusion and advocate for visibility and value'],
            ];
            foreach($purposes as $p): ?>
            <div class="flex items-start gap-4 p-4 bg-gray-50 rounded-2xl border border-gray-100 hover:border-candlelight-200 hover:bg-candlelight-50/30 transition-all duration-300">
              <div class="w-10 h-10 rounded-xl bg-candlelight-100 text-candlelight-600 flex items-center justify-center flex-shrink-0">
                <i class="fas <?= $p['icon'] ?>"></i>
              </div>
              <p class="text-gray-700 leading-relaxed pt-1"><?= $p['text'] ?></p>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ════════════════════════════════════════════
     OUR CRAFT
════════════════════════════════════════════ -->
<section class="relative py-24 bg-gradient-to-br from-gray-50 to-white">
  <div class="max-w-7xl mx-auto px-6">

    <div class="text-center mb-14 reveal">
      <span class="inline-block text-xs font-bold uppercase tracking-widest text-candlelight-600 mb-3">Our Expertise</span>
      <h2 class="font-display font-bold text-4xl md:text-5xl text-navy-900 mb-4">
        What We <span class="gold-text">Create</span>
      </h2>
      <p class="text-gray-500 text-lg max-w-2xl mx-auto">Every piece of content we produce is crafted with purpose, empathy, and excellence.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
      <?php
      $crafts = [
        [
          'title'=>'Content Creation','icon'=>'fa-pen-fancy','color'=>'from-candlelight-400 to-candlelight-600',
          'desc'=>'Compelling stories, articles, and copy that educate and inspire action',
          'examples'=>['Blog posts','Social captions','Campaign messaging','Press releases']
        ],
        [
          'title'=>'Visual Design','icon'=>'fa-palette','color'=>'from-candlelight-500 to-candlelight-700',
          'desc'=>'Eye-catching graphics, branding, and visual identities that stand out',
          'examples'=>['Social media graphics','Infographics','Brand materials','Event collateral']
        ],
        [
          'title'=>'Photography','icon'=>'fa-camera','color'=>'from-navy-700 to-navy-900',
          'desc'=>'Authentic, emotion-driven imagery capturing real moments and impact',
          'examples'=>['Event coverage','Portrait sessions','Documentary photo','Behind-the-scenes']
        ],
        [
          'title'=>'Videography','icon'=>'fa-video','color'=>'from-candlelight-600 to-candlelight-800',
          'desc'=>'Powerful video content that moves hearts and changes minds',
          'examples'=>['Testimonial videos','Event recaps','Documentary shorts','Social video']
        ],
        [
          'title'=>'Social Media Strategy','icon'=>'fa-hashtag','color'=>'from-navy-600 to-navy-800',
          'desc'=>'Strategic campaigns across platforms that amplify reach and engagement',
          'examples'=>['Campaign planning','Community management','Analytics & insights','Platform optimization']
        ],
        [
          'title'=>'Brand Storytelling','icon'=>'fa-book-open','color'=>'from-candlelight-500 to-candlelight-700',
          'desc'=>'Cohesive narratives that build connection and drive mission forward',
          'examples'=>['Impact reports','Donor stories','Annual highlights','Mission messaging']
        ],
      ];
      foreach($crafts as $i => $craft): ?>
      <div class="media-card reveal bg-white rounded-3xl overflow-hidden border-2 border-gray-100"
           style="transition-delay:<?= $i*0.08 ?>s">
        <div class="bg-gradient-to-br <?= $craft['color'] ?> p-8 text-white">
          <div class="w-14 h-14 rounded-2xl bg-white/20 flex items-center justify-center text-2xl mb-4">
            <i class="fas <?= $craft['icon'] ?>"></i>
          </div>
          <h3 class="font-bold text-2xl mb-2"><?= $craft['title'] ?></h3>
          <p class="text-white/90 text-sm"><?= $craft['desc'] ?></p>
        </div>
        <div class="p-6">
          <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">What we deliver:</p>
          <ul class="space-y-2">
            <?php foreach($craft['examples'] as $ex): ?>
            <li class="flex items-center gap-2 text-sm text-gray-600">
              <i class="fas fa-check text-candlelight-600 text-xs"></i>
              <span><?= $ex ?></span>
            </li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

  </div>
</section>

<!-- ════════════════════════════════════════════
     OUR WORK / PORTFOLIO
════════════════════════════════════════════ -->
<section id="our-work" class="relative py-24 bg-navy-900 overflow-hidden">
  <div class="absolute inset-0 opacity-5"
    style="background-image:radial-gradient(circle,rgba(255,255,255,.4) 1px,transparent 1px);background-size:30px 30px;"></div>

  <div class="relative max-w-7xl mx-auto px-6">
    
    <div class="text-center mb-14 reveal">
      <span class="inline-block text-xs font-bold uppercase tracking-widest text-candlelight-400 mb-3">Portfolio</span>
      <h2 class="font-display font-bold text-4xl md:text-5xl text-white mb-4">
        Stories We've <span class="gold-text">Told</span>
      </h2>
      <p class="text-gray-400 text-lg max-w-2xl mx-auto">A glimpse into the content, campaigns, and moments we've captured.</p>
    </div>

    <!-- Story Gallery Grid -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 reveal">
      <?php for($i = 1; $i <= 8; $i++): ?>
      <div class="story-item group">
        <div class="img-placeholder rounded-2xl aspect-square" style="height: auto;">
          <i class="fas fa-image text-4xl"></i>
        </div>
        <div class="mt-2 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
          <p class="text-white text-xs font-semibold">Story <?= $i ?></p>
        </div>
      </div>
      <?php endfor; ?>
    </div>

    <!-- View More -->
    <div class="text-center mt-12 reveal">
      <a href="https://www.instagram.com/candlelight_specialneeds/" target="_blank" 
         class="inline-flex items-center gap-2 px-8 py-4 rounded-full bg-candlelight-500 text-white font-bold hover:bg-candlelight-600 transition-all duration-300 shadow-xl">
        <i class="fab fa-instagram"></i> View Full Portfolio on Instagram
      </a>
    </div>

  </div>
</section>

<!-- ════════════════════════════════════════════
     IMPACT METRICS
════════════════════════════════════════════ -->
<section class="relative py-20 bg-gradient-to-br from-candlelight-500 via-candlelight-600 to-candlelight-700">
  <div class="absolute inset-0 opacity-10"
    style="background-image:url('data:image/svg+xml,%3Csvg viewBox=%220 0 256 256%22 xmlns=%22http://www.w3.org/2000/svg%22%3E%3Cfilter id=%22n%22%3E%3CfeTurbulance type=%22fractalNoise%22 baseFrequency=%220.9%22 numOctaves=%224%22 stitchTiles=%22stitch%22/%3E%3C/filter%3E%3Crect width=%22100%25%22 height=%22100%25%22 filter=%22url(%23n)%22 opacity=%221%22/%3E%3C/svg%3E');"></div>

  <div class="relative max-w-7xl mx-auto px-6">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-8 reveal">
      <?php
      $metrics = [
        ['value'=>'50K+','label'=>'Social Reach','icon'=>'fa-users'],
        ['value'=>'200+','label'=>'Stories Told','icon'=>'fa-book-open'],
        ['value'=>'100+','label'=>'Events Covered','icon'=>'fa-camera'],
        ['value'=>'1M+','label'=>'Impressions','icon'=>'fa-eye'],
      ];
      foreach($metrics as $m): ?>
      <div class="text-center text-white">
        <div class="w-16 h-16 rounded-2xl bg-navy-900/30 flex items-center justify-center mx-auto mb-4">
          <i class="fas <?= $m['icon'] ?> text-2xl"></i>
        </div>
        <div class="counter font-display font-bold text-4xl md:text-5xl mb-2" data-target="<?= str_replace(['+','K','M'],'',$m['value']) ?>"><?= $m['value'] ?></div>
        <div class="text-navy-900/80 font-semibold text-sm"><?= $m['label'] ?></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ════════════════════════════════════════════
     BEHIND THE SCENES
════════════════════════════════════════════ -->
<section class="relative py-24 bg-white">
  <div class="max-w-7xl mx-auto px-6">

    <div class="text-center mb-14 reveal">
      <span class="inline-block text-xs font-bold uppercase tracking-widest text-candlelight-600 mb-3">Behind the Lens</span>
      <h2 class="font-display font-bold text-4xl md:text-5xl text-navy-900 mb-4">
        How We <span class="gold-text">Work</span>
      </h2>
      <p class="text-gray-500 text-lg max-w-2xl mx-auto">From concept to creation — a peek into our creative process.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
      <?php
      $bts = [
        ['title'=>'Concept & Planning','desc'=>'Every great story starts with a clear vision and strategic plan','icon'=>'fa-lightbulb','img'=>'fas fa-clipboard-list'],
        ['title'=>'Content Creation','desc'=>'Writing, designing, filming — bringing ideas to life with skill and care','icon'=>'fa-magic','img'=>'fas fa-pencil-ruler'],
        ['title'=>'Review & Refinement','desc'=>'Iterating until every detail is perfect and message is clear','icon'=>'fa-sync','img'=>'fas fa-eye'],
        ['title'=>'Launch & Amplify','desc'=>'Publishing across platforms and monitoring engagement to maximize impact','icon'=>'fa-rocket','img'=>'fas fa-chart-line'],
      ];
      foreach($bts as $i => $b): ?>
      <div class="bts-card reveal bg-gradient-to-br from-gray-50 to-white rounded-3xl p-8 border-2 border-gray-100 hover:border-candlelight-300 hover:shadow-xl transition-all duration-300"
           style="transition-delay:<?= $i*0.1 ?>s">
        <div class="flex items-start gap-6">
          <div class="img-placeholder w-24 h-24 rounded-2xl flex-shrink-0">
            <i class="<?= $b['img'] ?> text-2xl"></i>
          </div>
          <div>
            <div class="flex items-center gap-3 mb-3">
              <div class="w-10 h-10 rounded-xl bg-candlelight-100 text-candlelight-600 flex items-center justify-center">
                <i class="fas <?= $b['icon'] ?>"></i>
              </div>
              <h3 class="font-bold text-xl text-navy-900"><?= $b['title'] ?></h3>
            </div>
            <p class="text-gray-600 leading-relaxed"><?= $b['desc'] ?></p>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

  </div>
</section>

<!-- ════════════════════════════════════════════
     FEATURED VIDEO
════════════════════════════════════════════ -->
<section class="relative py-24 bg-gray-50">
  <div class="max-w-5xl mx-auto px-6">
    
    <div class="text-center mb-12 reveal">
      <span class="inline-block text-xs font-bold uppercase tracking-widest text-candlelight-600 mb-3">Featured Content</span>
      <h2 class="font-display font-bold text-4xl md:text-5xl text-navy-900 mb-4">
        Watch Our <span class="gold-text">Latest Story</span>
      </h2>
    </div>

    <div class="reveal">
      <div class="img-placeholder rounded-3xl shadow-2xl" style="height: 500px;">
        <i class="fas fa-play-circle text-6xl"></i>
      </div>
      <p class="text-center text-gray-500 text-sm mt-4 italic">Featured: Recent campaign video or testimonial</p>
    </div>

  </div>
</section>

<!-- ════════════════════════════════════════════
     CTA / FOLLOW US
════════════════════════════════════════════ -->
<section class="relative py-28 overflow-hidden bg-gradient-to-br from-navy-900 via-navy-800 to-navy-900">
  <div class="absolute inset-0 opacity-5 pointer-events-none"
    style="background-image:linear-gradient(rgba(255,255,255,.4) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.4) 1px,transparent 1px);background-size:60px 60px;"></div>

  <div class="relative max-w-4xl mx-auto px-6 text-center reveal">
    <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-candlelight-500/20 text-candlelight-400 mb-6 pulse-slow">
      <i class="fas fa-heart text-4xl"></i>
    </div>
    <h2 class="font-display font-bold text-4xl md:text-6xl text-white mb-6 leading-tight">
      Follow Our Journey
    </h2>
    <p class="text-gray-300 text-xl max-w-2xl mx-auto mb-12">
      Join us on social media to see the stories, meet the families, and witness the impact we're making together — one story at a time.
    </p>
    <div class="flex flex-wrap justify-center gap-4">
      <a href="https://www.instagram.com/candlelight_specialneeds/" target="_blank"
         class="inline-flex items-center gap-2 px-8 py-4 rounded-full bg-gradient-to-r from-candlelight-500 to-candlelight-700 text-white font-bold hover:shadow-xl hover:shadow-candlelight-500/30 hover:-translate-y-0.5 transition-all duration-300">
        <i class="fab fa-instagram text-xl"></i> Instagram
      </a>
      <a href="https://www.facebook.com/share/1DM5CPUhWy/" target="_blank"
         class="inline-flex items-center gap-2 px-8 py-4 rounded-full bg-gradient-to-r from-navy-600 to-navy-800 text-white font-bold hover:shadow-xl hover:shadow-navy-500/30 hover:-translate-y-0.5 transition-all duration-300">
        <i class="fab fa-facebook-f text-xl"></i> Facebook
      </a>
      <a href="https://youtube.com/@candlelightspecialneeds" target="_blank"
         class="inline-flex items-center gap-2 px-8 py-4 rounded-full bg-gradient-to-r from-candlelight-600 to-candlelight-800 text-white font-bold hover:shadow-xl hover:shadow-candlelight-500/30 hover:-translate-y-0.5 transition-all duration-300">
        <i class="fab fa-youtube text-xl"></i> YouTube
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
    [['.hero-eye',0],['.hero-h1',140],['.hero-p',280],['.hero-cta',420],['.hero-platforms',560]].forEach(([sel, d]) => {
      const el = document.querySelector(sel);
      if (!el) return;
      el.style.transition = 'opacity .85s cubic-bezier(0.22,1,0.36,1), transform .85s cubic-bezier(0.22,1,0.36,1)';
      el.style.transform  = 'translateY(22px)';
      setTimeout(() => { el.style.transform = 'translateY(0)'; el.style.opacity = '1'; }, d);
    });
  });

  /* ── Counter animation ── */
  const counterObs = new IntersectionObserver(entries => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        const counter = e.target;
        const target = parseInt(counter.dataset.target);
        const text = counter.textContent;
        let current = 0;
        const increment = target / 60;
        
        const timer = setInterval(() => {
          current += increment;
          if (current >= target) {
            current = target;
            clearInterval(timer);
          }
          counter.textContent = Math.floor(current).toLocaleString() + text.replace(/[0-9]/g, '');
        }, 30);
        
        counterObs.unobserve(counter);
      }
    });
  }, { threshold: 0.5 });
  
  document.querySelectorAll('.counter[data-target]').forEach(el => counterObs.observe(el));
</script>

<?php include 'includes/footer.php'; ?>
