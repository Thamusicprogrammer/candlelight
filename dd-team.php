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

  /* ── Unit cards ── */
  .unit-card {
    transition: transform 0.4s cubic-bezier(0.22,1,0.36,1), box-shadow 0.4s ease;
  }
  .unit-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 32px 64px -16px rgba(26,35,126,.2);
  }

  /* ── Phase cards ── */
  .phase-card {
    transition: transform 0.35s ease, box-shadow 0.35s ease;
  }
  .phase-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 20px 40px -8px rgba(26,35,126,.15);
  }

  /* ── Tool badges ── */
  .tool-badge {
    transition: all 0.25s ease;
  }
  .tool-badge:hover {
    transform: scale(1.05);
    box-shadow: 0 4px 12px rgba(0,0,0,.1);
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
    <div class="max-w-3xl">
      <span class="hero-eye inline-flex items-center gap-2 px-4 py-2 rounded-full bg-candlelight-500/15 border border-candlelight-500/30 text-candlelight-300 text-sm font-semibold mb-6 opacity-0">
        <span class="w-2 h-2 rounded-full bg-candlelight-400 animate-pulse"></span>
        Innovation & Technology
      </span>
      <h1 class="hero-h1 font-display font-bold text-5xl md:text-7xl text-white leading-[1.05] mb-6 opacity-0">
        Digital Development<br/><span class="gold-text">Team</span>
      </h1>
      <p class="hero-p text-xl text-gray-300 leading-relaxed mb-10 opacity-0">
        Building the digital infrastructure that powers CLSN\'s mission — from animated storytelling and multimedia content to secure web platforms and integrated digital solutions.
      </p>
      <div class="hero-stats grid grid-cols-4 gap-4 opacity-0">
        <div class="text-center">
          <div class="font-display font-bold text-3xl text-candlelight-400">3</div>
          <div class="text-gray-400 text-xs mt-1">Core Units</div>
        </div>
        <div class="text-center">
          <div class="font-display font-bold text-3xl text-candlelight-400">100%</div>
          <div class="text-gray-400 text-xs mt-1">Brand Compliant</div>
        </div>
        <div class="text-center">
          <div class="font-display font-bold text-3xl text-candlelight-400">24/7</div>
          <div class="text-gray-400 text-xs mt-1">System Uptime</div>
        </div>
        <div class="text-center">
          <div class="font-display font-bold text-3xl text-candlelight-400">WCAG</div>
          <div class="text-gray-400 text-xs mt-1">Accessible</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ════════════════════════════════════════════
     UNITS OVERVIEW
════════════════════════════════════════════ -->
<section class="relative py-24 bg-white overflow-hidden">
  <div class="absolute top-0 right-0 w-96 h-96 bg-candlelight-50 rounded-full blur-3xl opacity-70 translate-x-1/2 -translate-y-1/2 pointer-events-none"></div>

  <div class="relative max-w-7xl mx-auto px-6">
    <div class="text-center mb-14 reveal">
      <span class="inline-block text-xs font-bold uppercase tracking-widest text-candlelight-600 mb-3">Our Units</span>
      <h2 class="font-display font-bold text-4xl md:text-5xl text-navy-900 mb-4">
        Three Pillars of <span class="gold-text">Digital Excellence</span>
      </h2>
      <p class="text-gray-500 text-lg max-w-2xl mx-auto">Strategic leadership, creative storytelling, and robust technical infrastructure working together seamlessly.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <?php
      $units = [
        ['title'=>'Leadership & Strategy','icon'=>'fa-compass','color'=>'bg-purple-50 border-purple-100','icon_bg'=>'bg-purple-100 text-purple-600','desc'=>'Strategic oversight, project intake, resource allocation, and stakeholder communication for all digital initiatives.','link'=>'#leadership'],
        ['title'=>'Animation & Multimedia','icon'=>'fa-film','color'=>'bg-pink-50 border-pink-100','icon_bg'=>'bg-pink-100 text-pink-600','desc'=>'2D/3D animation, motion graphics, visual effects, and multimedia production for marketing and education.','link'=>'#animation'],
        ['title'=>'Web Development','icon'=>'fa-code','color'=>'bg-blue-50 border-blue-100','icon_bg'=>'bg-blue-100 text-blue-600','desc'=>'Website architecture, web applications, responsive design, accessibility, security, and ongoing maintenance.','link'=>'#web-dev'],
      ];
      foreach($units as $i => $u): ?>
      <a href="<?= $u['link'] ?>" class="unit-card reveal block rounded-3xl p-8 border-2 <?= $u['color'] ?> group"
         style="transition-delay:<?= $i*0.08 ?>s">
        <div class="w-14 h-14 rounded-2xl <?= $u['icon_bg'] ?> flex items-center justify-center text-2xl mb-5 group-hover:scale-110 transition-transform duration-300">
          <i class="fas <?= $u['icon'] ?>"></i>
        </div>
        <h3 class="font-display font-bold text-xl text-navy-900 mb-3"><?= $u['title'] ?></h3>
        <p class="text-gray-600 text-sm leading-relaxed mb-5"><?= $u['desc'] ?></p>
        <div class="flex items-center gap-2 text-candlelight-600 font-bold text-sm group-hover:gap-3 transition-all duration-300">
          Learn More <i class="fas fa-arrow-right text-xs"></i>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ════════════════════════════════════════════
     LEADERSHIP & STRATEGY UNIT
════════════════════════════════════════════ -->
<section id="leadership" class="relative py-24 bg-purple-50">
  <div class="max-w-7xl mx-auto px-6">

    <div class="reveal mb-12">
      <span class="inline-block px-4 py-2 rounded-full bg-purple-100 text-purple-700 text-xs font-bold uppercase tracking-wider mb-4">
        <i class="fas fa-compass mr-2"></i> Leadership & Strategy Unit
      </span>
      <h2 class="font-display font-bold text-4xl md:text-5xl text-navy-900 mb-4">
        Strategic <span class="gold-text">Oversight</span>
      </h2>
      <p class="text-gray-600 text-lg max-w-3xl">
        Ensuring all digital projects align with CLSN\'s mission through strategic direction, resource management, and stakeholder coordination.
      </p>
    </div>

    <!-- What We Do -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-12 reveal">
      <div class="bg-white rounded-2xl p-8 border border-purple-200">
        <h3 class="font-bold text-navy-900 text-xl mb-5">Core Responsibilities</h3>
        <ul class="space-y-3">
          <?php
          $leadership = [
            'Provide strategic direction and project oversight',
            'Manage resource allocation and prioritization',
            'Serve as primary liaison with executive leadership',
            'Ensure brand standards compliance across deliverables',
          ];
          foreach($leadership as $l): ?>
          <li class="flex items-start gap-3">
            <i class="fas fa-check-circle text-purple-600 mt-0.5 flex-shrink-0"></i>
            <span class="text-gray-700"><?= $l ?></span>
          </li>
          <?php endforeach; ?>
        </ul>
      </div>

      <div class="bg-gradient-to-br from-purple-600 to-purple-700 rounded-2xl p-8 text-white">
        <div class="flex items-center gap-3 mb-6">
          <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center">
            <i class="fas fa-bullseye text-2xl"></i>
          </div>
          <h3 class="font-bold text-xl">Project Success</h3>
        </div>
        <p class="text-purple-100 leading-relaxed">
          Every project undergoes rigorous intake evaluation to ensure strategic value, resource feasibility, and alignment with organizational goals before approval.
        </p>
      </div>
    </div>

    <!-- Project Process -->
    <div class="reveal">
      <h3 class="font-bold text-navy-900 text-2xl mb-8">Project Management Process</h3>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <?php
        $projectProcess = [
          ['step'=>'1','title'=>'Request Submission','desc'=>'All requests submitted via designated central channel','icon'=>'fa-inbox'],
          ['step'=>'2','title'=>'Initial Review','desc'=>'Team Lead evaluates clarity, strategic value, scope, and resources','icon'=>'fa-search'],
          ['step'=>'3','title'=>'Kick-off & Briefing','desc'=>'Define objectives, deliverables, timeline, approvers, and success metrics','icon'=>'fa-rocket'],
        ];
        foreach($projectProcess as $pp): ?>
        <div class="phase-card bg-white rounded-2xl p-7 border border-purple-200">
          <div class="flex items-center gap-3 mb-4">
            <div class="w-12 h-12 rounded-xl bg-purple-600 text-white flex items-center justify-center font-bold text-lg flex-shrink-0">
              <?= $pp['step'] ?>
            </div>
            <div class="w-10 h-10 rounded-xl bg-purple-100 text-purple-600 flex items-center justify-center">
              <i class="fas <?= $pp['icon'] ?>"></i>
            </div>
          </div>
          <h4 class="font-bold text-navy-900 mb-2"><?= $pp['title'] ?></h4>
          <p class="text-gray-600 text-sm"><?= $pp['desc'] ?></p>
        </div>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="reveal mt-10 bg-purple-100 border border-purple-200 rounded-2xl p-6 flex items-start gap-4">
      <div class="w-10 h-10 rounded-xl bg-purple-600 text-white flex items-center justify-center flex-shrink-0">
        <i class="fas fa-comments"></i>
      </div>
      <p class="text-gray-700 text-sm leading-relaxed">
        <strong>Project Communication:</strong> Dedicated MS Teams chatrooms are created for each major project, including core team members and key stakeholders for centralized, transparent communication.
      </p>
    </div>

  </div>
</section>

<!-- ════════════════════════════════════════════
     ANIMATION & MULTIMEDIA UNIT
════════════════════════════════════════════ -->
<section id="animation" class="relative py-24 bg-white">
  <div class="max-w-7xl mx-auto px-6">

    <div class="reveal mb-12">
      <span class="inline-block px-4 py-2 rounded-full bg-pink-100 text-pink-700 text-xs font-bold uppercase tracking-wider mb-4">
        <i class="fas fa-film mr-2"></i> Animation & Multimedia Production Unit
      </span>
      <h2 class="font-display font-bold text-4xl md:text-5xl text-navy-900 mb-4">
        Visual <span class="gold-text">Storytelling</span>
      </h2>
      <p class="text-gray-600 text-lg max-w-3xl">
        Transforming concepts into dynamic visual narratives that educate, inform, and connect with the CLSN community through animation and multimedia.
      </p>
    </div>

    <!-- What We Do -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-12 reveal">
      <div class="bg-pink-50 rounded-2xl p-8 border border-pink-200">
        <h3 class="font-bold text-navy-900 text-xl mb-5">Services We Provide</h3>
        <ul class="space-y-3">
          <?php
          $animServices = [
            'Develop 2D/3D animations and motion graphics',
            'Produce animated content illustrating CLSN\'s impact',
            'Create tailored multimedia assets (GIFs, videos)',
            'Ensure brand guideline and accessibility compliance',
          ];
          foreach($animServices as $as): ?>
          <li class="flex items-start gap-3">
            <i class="fas fa-video text-pink-600 mt-0.5 flex-shrink-0"></i>
            <span class="text-gray-700"><?= $as ?></span>
          </li>
          <?php endforeach; ?>
        </ul>
      </div>

      <div class="bg-white rounded-2xl p-8 border border-pink-200">
        <h3 class="font-bold text-navy-900 text-xl mb-5">Primary Software</h3>
        <div class="flex flex-wrap gap-2">
          <?php
          $animTools = ['Adobe After Effects','Blender','Maya','AI Animation Tools','Adobe Creative Suite'];
          foreach($animTools as $at): ?>
          <span class="tool-badge px-4 py-2 rounded-full bg-pink-100 text-pink-700 text-xs font-bold"><?= $at ?></span>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <!-- 3-Stage Process -->
    <div class="reveal">
      <h3 class="font-bold text-navy-900 text-2xl mb-8 text-center">Animation Production Pipeline</h3>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <?php
        $animStages = [
          [
            'num'=>'1','title'=>'Pre-Production','icon'=>'fa-pencil-ruler','color'=>'from-pink-500 to-pink-600',
            'steps'=>['Script & Brief Finalization','Storyboarding & Style Frames','Asset Preparation (logos, audio)']
          ],
          [
            'num'=>'2','title'=>'Production','icon'=>'fa-clapperboard','color'=>'from-pink-600 to-pink-700',
            'steps'=>['Animation Development','Internal Review by Team Lead']
          ],
          [
            'num'=>'3','title'=>'Post-Production','icon'=>'fa-film','color'=>'from-pink-700 to-pink-800',
            'steps'=>['Stakeholder Review & Revisions','Final Rendering & Quality Check','Delivery & Archiving']
          ],
        ];
        foreach($animStages as $stage): ?>
        <div class="bg-gradient-to-br <?= $stage['color'] ?> rounded-2xl p-7 text-white">
          <div class="flex items-center gap-3 mb-5">
            <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center font-bold text-xl">
              <?= $stage['num'] ?>
            </div>
            <div class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center">
              <i class="fas <?= $stage['icon'] ?>"></i>
            </div>
          </div>
          <h4 class="font-bold text-xl mb-4"><?= $stage['title'] ?></h4>
          <ul class="space-y-2">
            <?php foreach($stage['steps'] as $step): ?>
            <li class="flex items-start gap-2 text-sm">
              <i class="fas fa-check mt-0.5 flex-shrink-0 text-pink-200"></i>
              <span class="text-pink-50"><?= $step ?></span>
            </li>
            <?php endforeach; ?>
          </ul>
        </div>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="reveal mt-10 bg-pink-50 border border-pink-200 rounded-2xl p-6 flex items-start gap-4">
      <div class="w-10 h-10 rounded-xl bg-pink-600 text-white flex items-center justify-center flex-shrink-0">
        <i class="fas fa-sync-alt"></i>
      </div>
      <p class="text-gray-700 text-sm leading-relaxed">
        <strong>Standard Revisions:</strong> One major revision round is included as standard. All final files are delivered via designated cloud storage with full project archiving in the departmental repository.
      </p>
    </div>

  </div>
</section>

<!-- ════════════════════════════════════════════
     WEB DEVELOPMENT UNIT
════════════════════════════════════════════ -->
<section id="web-dev" class="relative py-24 bg-blue-50">
  <div class="max-w-7xl mx-auto px-6">

    <div class="reveal mb-12">
      <span class="inline-block px-4 py-2 rounded-full bg-blue-100 text-blue-700 text-xs font-bold uppercase tracking-wider mb-4">
        <i class="fas fa-code mr-2"></i> Web Development & Digital Infrastructure Unit
      </span>
      <h2 class="font-display font-bold text-4xl md:text-5xl text-navy-900 mb-4">
        Digital <span class="gold-text">Foundation</span>
      </h2>
      <p class="text-gray-600 text-lg max-w-3xl">
        Building secure, accessible, and robust digital infrastructure — from the official CLSN website to integrated web applications with cybersecurity best practices.
      </p>
    </div>

    <!-- What We Do -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-12 reveal">
      <div class="bg-white rounded-2xl p-8 border border-blue-200">
        <h3 class="font-bold text-navy-900 text-xl mb-5">Core Services</h3>
        <ul class="space-y-3">
          <?php
          $webServices = [
            'Architect and develop CLSN website & web apps',
            'Ensure responsive design and cross-browser compatibility',
            'Implement WCAG accessibility standards',
            'Apply cybersecurity best practices',
            'Integrate third-party tools',
            'Provide ongoing maintenance and support',
          ];
          foreach($webServices as $ws): ?>
          <li class="flex items-start gap-3">
            <i class="fas fa-check-circle text-blue-600 mt-0.5 flex-shrink-0"></i>
            <span class="text-gray-700"><?= $ws ?></span>
          </li>
          <?php endforeach; ?>
        </ul>
      </div>

      <div class="bg-white rounded-2xl p-8 border border-blue-200">
        <h3 class="font-bold text-navy-900 text-xl mb-5">Development Stack</h3>
        <div class="space-y-3">
          <div>
            <p class="text-xs font-bold text-gray-400 uppercase mb-2">IDE & Version Control</p>
            <div class="flex flex-wrap gap-2">
              <span class="tool-badge px-3 py-1.5 rounded-full bg-blue-100 text-blue-700 text-xs font-bold">VS Code</span>
              <span class="tool-badge px-3 py-1.5 rounded-full bg-blue-100 text-blue-700 text-xs font-bold">GitHub/GitLab</span>
              <span class="tool-badge px-3 py-1.5 rounded-full bg-blue-100 text-blue-700 text-xs font-bold">Git</span>
            </div>
          </div>
          <div>
            <p class="text-xs font-bold text-gray-400 uppercase mb-2">Hosting & Infrastructure</p>
            <div class="flex flex-wrap gap-2">
              <span class="tool-badge px-3 py-1.5 rounded-full bg-blue-100 text-blue-700 text-xs font-bold">Hostinger</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- 5-Phase Process -->
    <div class="reveal">
      <h3 class="font-bold text-navy-900 text-2xl mb-8 text-center">Web Development Lifecycle</h3>
      <div class="space-y-4">
        <?php
        $webPhases = [
          ['phase'=>'1','title'=>'Discovery & Planning','icon'=>'fa-lightbulb','desc'=>'Stakeholder discussions, user needs, sitemaps, user flows, technical specifications'],
          ['phase'=>'2','title'=>'Design & Prototyping','icon'=>'fa-palette','desc'=>'Wireframes, high-fidelity prototypes, stakeholder review, iterative feedback'],
          ['phase'=>'3','title'=>'Development','icon'=>'fa-code','desc'=>'Version-controlled coding, feature branches, regular check-ins, staging server builds'],
          ['phase'=>'4','title'=>'Testing & QA','icon'=>'fa-check-double','desc'=>'Unit testing, integration testing, cross-browser checks, UAT, bug tracking'],
          ['phase'=>'5','title'=>'Deployment & Post-Launch','icon'=>'fa-rocket','desc'=>'Production deployment, performance monitoring, security checks, user analytics, launch support'],
        ];
        foreach($webPhases as $i => $wp): ?>
        <div class="phase-card flex items-start gap-6 bg-white rounded-2xl p-7 border-2 border-blue-200 hover:border-blue-400 transition-all duration-300">
          <div class="flex flex-col items-center gap-2 flex-shrink-0">
            <div class="w-14 h-14 rounded-xl bg-blue-600 text-white flex items-center justify-center font-bold text-xl shadow-lg">
              <?= $wp['phase'] ?>
            </div>
            <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center">
              <i class="fas <?= $wp['icon'] ?>"></i>
            </div>
          </div>
          <div class="flex-1">
            <h4 class="font-bold text-navy-900 text-lg mb-2"><?= $wp['title'] ?></h4>
            <p class="text-gray-600 text-sm leading-relaxed"><?= $wp['desc'] ?></p>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="reveal mt-10 bg-blue-100 border border-blue-200 rounded-2xl p-6 flex items-start gap-4">
      <div class="w-10 h-10 rounded-xl bg-blue-600 text-white flex items-center justify-center flex-shrink-0">
        <i class="fas fa-shield-alt"></i>
      </div>
      <p class="text-gray-700 text-sm leading-relaxed">
        <strong>Security & Accessibility:</strong> All web products undergo rigorous security audits and WCAG compliance testing to protect sensitive data and ensure inclusive access for all users.
      </p>
    </div>

  </div>
</section>

<!-- ════════════════════════════════════════════
     TEAM INTEGRATION & STANDARDS
════════════════════════════════════════════ -->
<section class="relative py-24 bg-gray-50">
  <div class="max-w-7xl mx-auto px-6">

    <div class="reveal mb-12 text-center">
      <span class="inline-block text-xs font-bold uppercase tracking-widest text-candlelight-600 mb-3">Excellence Standards</span>
      <h2 class="font-display font-bold text-4xl md:text-5xl text-navy-900 mb-4">
        Integration & <span class="gold-text">Best Practices</span>
      </h2>
      <p class="text-gray-500 text-lg max-w-2xl mx-auto">How we onboard new team members and maintain consistent, high-quality standards across all digital work.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
      
      <!-- Onboarding Process -->
      <div class="reveal bg-white rounded-3xl p-8 border border-gray-200 shadow-sm">
        <div class="flex items-center gap-3 mb-6">
          <div class="w-12 h-12 rounded-xl bg-green-100 text-green-600 flex items-center justify-center text-xl">
            <i class="fas fa-user-plus"></i>
          </div>
          <h3 class="font-bold text-navy-900 text-2xl">Onboarding Process</h3>
        </div>
        <div class="space-y-4">
          <?php
          $onboarding = [
            ['step'=>'IT & Tools Setup','desc'=>'Email, MS Teams, software platforms'],
            ['step'=>'Manual Review','desc'=>'Read and acknowledge Operational Manual'],
            ['step'=>'Role-Specific Training','desc'=>'Tools walkthrough with Team Lead'],
            ['step'=>'Progress Tracking','desc'=>'Weekly achievement reports (HR + Team Lead)'],
            ['step'=>'System Access','desc'=>'GitHub/GitLab, SeamlessHR, project boards'],
            ['step'=>'Project Shadowing','desc'=>'Shadow a full project cycle'],
            ['step'=>'Integration Meeting','desc'=>'Attend departmental weekly sync'],
          ];
          foreach($onboarding as $i => $ob): ?>
          <div class="flex items-start gap-4">
            <div class="w-8 h-8 rounded-full bg-green-600 text-white flex items-center justify-center font-bold text-sm flex-shrink-0">
              <?= $i+1 ?>
            </div>
            <div>
              <div class="font-bold text-navy-900 text-sm"><?= $ob['step'] ?></div>
              <div class="text-gray-600 text-xs mt-0.5"><?= $ob['desc'] ?></div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Non-Negotiable Standards -->
      <div class="reveal bg-gradient-to-br from-navy-900 to-navy-800 rounded-3xl p-8 text-white shadow-lg">
        <div class="flex items-center gap-3 mb-6">
          <div class="w-12 h-12 rounded-xl bg-candlelight-500/20 text-candlelight-400 flex items-center justify-center text-xl">
            <i class="fas fa-star"></i>
          </div>
          <h3 class="font-bold text-2xl">Non-Negotiable Standards</h3>
        </div>
        <ul class="space-y-4">
          <?php
          $standards = [
            ['title'=>'Version Control','desc'=>'All code via Git with clear commit messages'],
            ['title'=>'File Management','desc'=>'Consistent, descriptive naming conventions'],
            ['title'=>'Code Documentation','desc'=>'Thorough comments + updated README files'],
            ['title'=>'Brand Compliance','desc'=>'Strict adherence to CLSN brand guidelines'],
            ['title'=>'Feedback Culture','desc'=>'Professional constructive feedback'],
            ['title'=>'Communication','desc'=>'Clear, timely, via appropriate channels'],
          ];
          foreach($standards as $std): ?>
          <li class="flex items-start gap-3">
            <i class="fas fa-check-circle text-candlelight-400 mt-0.5 flex-shrink-0"></i>
            <div>
              <div class="font-bold text-sm"><?= $std['title'] ?></div>
              <div class="text-gray-400 text-xs mt-0.5"><?= $std['desc'] ?></div>
            </div>
          </li>
          <?php endforeach; ?>
        </ul>
      </div>

    </div>

    <!-- Tools & Platforms -->
    <div class="reveal bg-white rounded-3xl p-8 border border-gray-200">
      <h3 class="font-bold text-navy-900 text-2xl mb-6">Primary Software & Platforms</h3>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <?php
        $toolCategories = [
          ['category'=>'Design & Prototyping','tools'=>['Figma','Adobe XD','Adobe Creative Suite']],
          ['category'=>'Animation','tools'=>['Adobe After Effects','Blender','Maya','AI Animation Tools']],
          ['category'=>'Development','tools'=>['VS Code','GitHub/GitLab','Hostinger Control Panel']],
          ['category'=>'Project Management','tools'=>['Microsoft Planner','TeamFlect','Outlook','Teams']],
          ['category'=>'File Storage','tools'=>['OneDrive','SharePoint']],
        ];
        foreach($toolCategories as $tc): ?>
        <div>
          <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3"><?= $tc['category'] ?></p>
          <div class="flex flex-wrap gap-2">
            <?php foreach($tc['tools'] as $tool): ?>
            <span class="tool-badge px-3 py-1.5 rounded-full bg-gray-100 text-gray-700 text-xs font-semibold border border-gray-200">
              <?= $tool ?>
            </span>
            <?php endforeach; ?>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>

  </div>
</section>

<!-- ════════════════════════════════════════════
     CTA SECTION
════════════════════════════════════════════ -->
<section class="relative py-28 overflow-hidden bg-gradient-to-br from-candlelight-500 via-candlelight-600 to-candlelight-700">
  <div class="absolute inset-0 opacity-10"
    style="background-image:url('data:image/svg+xml,%3Csvg viewBox=%220 0 256 256%22 xmlns=%22http://www.w3.org/2000/svg%22%3E%3Cfilter id=%22n%22%3E%3CfeTurbulence type=%22fractalNoise%22 baseFrequency=%220.9%22 numOctaves=%224%22 stitchTiles=%22stitch%22/%3E%3C/filter%3E%3Crect width=%22100%25%22 height=%22100%25%22 filter=%22url(%23n)%22 opacity=%221%22/%3E%3C/svg%3E');"></div>

  <div class="relative max-w-4xl mx-auto px-6 text-center reveal">
    <h2 class="font-display font-bold text-4xl md:text-6xl text-navy-900 mb-6 leading-tight">
      Need Digital<br/>Development Support?
    </h2>
    <p class="text-navy-800/80 text-xl max-w-2xl mx-auto mb-12">
      From animation and web development to strategic digital planning — our team is ready to bring your vision to life with professional, accessible, and brand-compliant solutions.
    </p>
    <div class="flex flex-wrap justify-center gap-4">
      <a href="contact.php"
         class="inline-flex items-center gap-2 px-10 py-5 rounded-full bg-navy-900 text-white font-bold text-lg hover:bg-navy-800 transition-all duration-300 shadow-xl">
        <i class="fas fa-envelope"></i> Contact Our Team
      </a>
      <a href="careers.php"
         class="inline-flex items-center gap-2 px-10 py-5 rounded-full border-2 border-navy-900 text-navy-900 font-bold text-lg hover:bg-navy-900 hover:text-white transition-all duration-300">
        <i class="fas fa-users"></i> Join Our Team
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
    [['.hero-eye',0],['.hero-h1',140],['.hero-p',280],['.hero-stats',420]].forEach(([sel, d]) => {
      const el = document.querySelector(sel);
      if (!el) return;
      el.style.transition = 'opacity .85s cubic-bezier(0.22,1,0.36,1), transform .85s cubic-bezier(0.22,1,0.36,1)';
      el.style.transform  = 'translateY(22px)';
      setTimeout(() => { el.style.transform = 'translateY(0)'; el.style.opacity = '1'; }, d);
    });
  });
</script>

<?php include './includes/footer.php'; ?>