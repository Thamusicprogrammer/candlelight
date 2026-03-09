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

  /* ── SOP cards ── */
  .sop-card {
    transition: transform 0.4s cubic-bezier(0.22,1,0.36,1), box-shadow 0.4s ease;
  }
  .sop-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 32px 64px -16px rgba(26,35,126,.2);
  }

  /* ── Function cards ── */
  .func-card {
    transition: transform 0.35s ease, box-shadow 0.35s ease;
  }
  .func-card:hover {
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

  /* ── Process flow ── */
  .process-step::before {
    content: '';
    position: absolute;
    top: 50%;
    right: -2rem;
    width: 2rem;
    height: 2px;
    background: linear-gradient(90deg, var(--cl-gold), transparent);
  }
  .process-step:last-child::before { display: none; }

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
          Core Implementation Arm
        </span>
        <h1 class="hero-h1 font-display font-bold text-5xl md:text-7xl text-white leading-[1.05] mb-6 opacity-0">
          Programs<br/><span class="gold-text">Department</span>
        </h1>
        <p class="hero-p text-xl text-gray-300 leading-relaxed mb-8 opacity-0">
          We transform vision into action. From community needs assessments to measurable impact evaluations, the Programs Department designs, coordinates, and delivers all interventions that create lasting change for children with special needs and their families.
        </p>
        <div class="hero-cta flex flex-wrap gap-4 opacity-0">
          <a href="#functions" class="inline-flex items-center gap-2 px-8 py-4 rounded-full bg-gradient-to-r from-candlelight-500 to-candlelight-700 text-white font-bold hover:shadow-xl hover:shadow-candlelight-500/30 hover:-translate-y-0.5 transition-all duration-300">
            Our Core Functions <i class="fas fa-arrow-down text-sm"></i>
          </a>
        </div>
      </div>

      <!-- Right: Image -->
      <div class="hero-img opacity-0">
        <div class="img-placeholder rounded-3xl shadow-2xl border-4 border-white/10" style="height: 400px;">
          <i class="fas fa-users"></i>
        </div>
        <p class="text-center text-gray-400 text-xs mt-3 italic">Programs team conducting community engagement session</p>
      </div>

    </div>
  </div>
</section>

<!-- ════════════════════════════════════════════
     OVERVIEW & MISSION
════════════════════════════════════════════ -->
<section class="relative py-20 bg-white">
  <div class="max-w-6xl mx-auto px-6 reveal">
    <div class="bg-gradient-to-br from-candlelight-50 to-white rounded-3xl border-2 border-candlelight-100 p-10 md:p-12">
      <div class="flex items-start gap-6">
        <div class="w-16 h-16 rounded-2xl bg-candlelight-500 text-white flex items-center justify-center text-2xl flex-shrink-0">
          <i class="fas fa-lightbulb"></i>
        </div>
        <div>
          <h2 class="font-display font-bold text-3xl text-navy-900 mb-4">
            Translating Vision into <span class="gold-text">Impact</span>
          </h2>
          <p class="text-gray-700 leading-relaxed text-lg mb-4">
            The Program Department is the core implementation arm of the Candlelight Foundation. We translate policies, strategies, and donor commitments into practical, impactful actions at community level.
          </p>
          <p class="text-gray-600 leading-relaxed">
            Every program we design and deliver is aligned with our mission, vision, and values — ensuring that our interventions respond effectively to the real needs of children with special needs and their families across Nigeria.
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ════════════════════════════════════════════
     CORE FUNCTIONS
════════════════════════════════════════════ -->
<section id="functions" class="relative py-24 bg-gray-50">
  <div class="max-w-7xl mx-auto px-6">

    <div class="text-center mb-14 reveal">
      <span class="inline-block text-xs font-bold uppercase tracking-widest text-candlelight-600 mb-3">What We Do</span>
      <h2 class="font-display font-bold text-4xl md:text-5xl text-navy-900 mb-4">
        Six Core <span class="gold-text">Functions</span>
      </h2>
      <p class="text-gray-500 text-lg max-w-2xl mx-auto">From identifying community needs to measuring program impact — we manage the full program lifecycle.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <?php
      $functions = [
        [
          'num'=>'1','title'=>'Program Identification & Design','icon'=>'fa-search','color'=>'from-blue-500 to-blue-600',
          'points'=>['Conduct community needs assessments','Identify gaps affecting children with special needs','Design evidence-informed interventions']
        ],
        [
          'num'=>'2','title'=>'Program Planning & Coordination','icon'=>'fa-calendar-alt','color'=>'from-purple-500 to-purple-600',
          'points'=>['Develop detailed work plans and budgets','Coordinate internal teams and stakeholders','Prepare implementation tools and guidelines']
        ],
        [
          'num'=>'3','title'=>'Program Implementation','icon'=>'fa-hands-helping','color'=>'from-green-500 to-green-600',
          'points'=>['Execute approved programs','Supervise field activities and volunteers','Ensure safeguarding and quality standards']
        ],
        [
          'num'=>'4','title'=>'Monitoring, Evaluation & Learning','icon'=>'fa-chart-line','color'=>'from-orange-500 to-orange-600',
          'points'=>['Track progress against indicators','Measure outcomes and impact','Document lessons learned']
        ],
        [
          'num'=>'5','title'=>'Reporting & Documentation','icon'=>'fa-file-alt','color'=>'from-pink-500 to-pink-600',
          'points'=>['Prepare timely donor reports','Maintain accurate program records','Support organizational learning']
        ],
        [
          'num'=>'6','title'=>'Partnership & Stakeholder Engagement','icon'=>'fa-handshake','color'=>'from-indigo-500 to-indigo-600',
          'points'=>['Work with schools, healthcare, NGOs, government','Support advocacy initiatives','Build community partnerships']
        ],
      ];
      foreach($functions as $i => $f): ?>
      <div class="func-card reveal bg-white rounded-2xl border-2 border-gray-100 overflow-hidden"
           style="transition-delay:<?= $i*0.06 ?>s">
        <div class="bg-gradient-to-br <?= $f['color'] ?> p-6 text-white">
          <div class="flex items-center gap-3 mb-3">
            <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center font-bold text-xl">
              <?= $f['num'] ?>
            </div>
            <div class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center">
              <i class="fas <?= $f['icon'] ?>"></i>
            </div>
          </div>
          <h3 class="font-bold text-lg"><?= $f['title'] ?></h3>
        </div>
        <div class="p-6">
          <ul class="space-y-2">
            <?php foreach($f['points'] as $point): ?>
            <li class="flex items-start gap-2 text-sm text-gray-700">
              <i class="fas fa-check text-candlelight-600 mt-0.5 flex-shrink-0"></i>
              <span><?= $point ?></span>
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
     STANDARD OPERATING PROCEDURES
════════════════════════════════════════════ -->
<section class="relative py-24 bg-white">
  <div class="max-w-7xl mx-auto px-6">

    <div class="text-center mb-14 reveal">
      <span class="inline-block text-xs font-bold uppercase tracking-widest text-candlelight-600 mb-3">How We Work</span>
      <h2 class="font-display font-bold text-4xl md:text-5xl text-navy-900 mb-4">
        Standard Operating <span class="gold-text">Procedures</span>
      </h2>
      <p class="text-gray-500 text-lg max-w-2xl mx-auto">
        Clear guidance ensuring consistency, accountability, quality service delivery, and safeguarding across all programs.
      </p>
    </div>

    <!-- SOP Process Flow Image -->
    <div class="reveal mb-16">
      <div class="img-placeholder rounded-2xl shadow-lg" style="height: 300px;">
        <i class="fas fa-project-diagram"></i>
      </div>
      <p class="text-center text-gray-500 text-xs mt-3 italic">Program lifecycle: From idea to impact measurement</p>
    </div>

    <!-- 6 SOPs -->
    <div class="space-y-8 reveal">
      <?php
      $sops = [
        [
          'num'=>'1','title'=>'Program Idea Development and Approval','icon'=>'fa-lightbulb','color'=>'bg-blue-50 border-blue-200',
          'explanation'=>'Ensures all programs are relevant, need-based, evidence-informed, and aligned with strategic priorities.',
          'procedures'=>[
            'Program ideas originate from community needs, beneficiary feedback, partner recommendations, or research',
            'Concept note developed outlining: background, objectives, beneficiaries, activities, outcomes, risks, budget',
            'Reviewed by Managing Director/Country Manager for technical soundness',
            'Submitted to Management for approval',
            'Only approved programs proceed to planning stage'
          ]
        ],
        [
          'num'=>'2','title'=>'Program Planning and Work Plan Development','icon'=>'fa-tasks','color'=>'bg-purple-50 border-purple-200',
          'explanation'=>'Structured approach to translate approved ideas into actionable, measurable plans.',
          'procedures'=>[
            'Detailed work plan developed (activities, timelines, responsible persons, deliverables)',
            'Comprehensive budget prepared with Managing Director/Country Manager',
            'Required resources identified (staff, volunteers, materials, logistics, partnerships)',
            'Internal planning meetings clarify roles, responsibilities, coordination',
            'Final plans and budgets validated by Management before implementation'
          ]
        ],
        [
          'num'=>'3','title'=>'Program Implementation','icon'=>'fa-rocket','color'=>'bg-green-50 border-green-200',
          'explanation'=>'Guides ethical, inclusive, and effective delivery of program activities.',
          'procedures'=>[
            'Pre-implementation briefings conducted with staff and volunteers',
            'Community leaders and stakeholders engaged for participation and ownership',
            'Activities implemented according to approved work plan and budget',
            'Safeguarding and child protection standards applied throughout',
            'Activities documented (attendance, photos, media, reports, feedback)'
          ]
        ],
        [
          'num'=>'4','title'=>'Monitoring, Evaluation, and Learning (MEL)','icon'=>'fa-chart-bar','color'=>'bg-orange-50 border-orange-200',
          'explanation'=>'Ensures programs achieve intended objectives and generate measurable impact.',
          'procedures'=>[
            'Clear indicators and success measures defined during planning',
            'Data collected throughout implementation (surveys, registers, observations, interviews)',
            'Post-program reviews assess achievements, challenges, lessons',
            'Findings and recommendations documented',
            'Insights used to improve future program design and implementation'
          ]
        ],
        [
          'num'=>'5','title'=>'Reporting and Documentation','icon'=>'fa-file-invoice','color'=>'bg-pink-50 border-pink-200',
          'explanation'=>'Promotes transparency, accountability, and institutional memory.',
          'procedures'=>[
            'Program reports prepared within 7–14 days after completion',
            'Reports include: objectives, activities, outputs, outcomes, challenges, lessons, recommendations',
            'Supporting documents archived in hard and soft copy formats',
            'Approved highlights shared with Communications Unit for visibility and advocacy'
          ]
        ],
        [
          'num'=>'6','title'=>'Risk Management and Safeguarding','icon'=>'fa-shield-alt','color'=>'bg-red-50 border-red-200',
          'explanation'=>'Safeguards children, families, staff, volunteers, and the organization from harm.',
          'procedures'=>[
            'Potential risks identified during program planning (operational, financial, reputational, safeguarding)',
            'Child safeguarding and protection principles applied throughout',
            'Any incident or safeguarding concern reported immediately to Management',
            'Corrective and preventive actions taken to minimize risks and prevent recurrence'
          ]
        ],
      ];

      foreach($sops as $i => $sop): ?>
      <div class="sop-card <?= $sop['color'] ?> rounded-3xl border-2 overflow-hidden">
        <!-- Header -->
        <div class="p-7 flex items-start gap-6">
          <div class="flex flex-col items-center gap-3 flex-shrink-0">
            <div class="w-16 h-16 rounded-2xl bg-navy-900 text-white flex items-center justify-center font-bold text-2xl shadow-lg">
              <?= $sop['num'] ?>
            </div>
            <div class="w-12 h-12 rounded-xl bg-white/50 flex items-center justify-center">
              <i class="fas <?= $sop['icon'] ?> text-navy-900 text-xl"></i>
            </div>
          </div>
          <div class="flex-1">
            <h3 class="font-display font-bold text-2xl text-navy-900 mb-3">
              SOP <?= $sop['num'] ?>: <?= $sop['title'] ?>
            </h3>
            <p class="text-gray-700 italic leading-relaxed"><?= $sop['explanation'] ?></p>
          </div>
        </div>

        <!-- Procedures -->
        <div class="bg-white p-7 border-t-2 <?= str_replace('bg-', 'border-', $sop['color']) ?>">
          <h4 class="font-bold text-navy-900 mb-4 text-sm uppercase tracking-wider">Procedures:</h4>
          <div class="space-y-3">
            <?php foreach($sop['procedures'] as $j => $proc): ?>
            <div class="flex items-start gap-3">
              <div class="w-7 h-7 rounded-lg bg-candlelight-100 text-candlelight-700 flex items-center justify-center font-bold text-xs flex-shrink-0">
                <?= chr(97 + $j) ?>
              </div>
              <p class="text-gray-700 text-sm leading-relaxed"><?= $proc ?></p>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

  </div>
</section>

<!-- ════════════════════════════════════════════
     IMPACT METRICS
════════════════════════════════════════════ -->
<section class="relative py-20 bg-gradient-to-br from-navy-900 to-navy-800 overflow-hidden">
  <div class="absolute inset-0 opacity-5 pointer-events-none"
    style="background-image:radial-gradient(circle,rgba(255,255,255,.4) 1px,transparent 1px);background-size:30px 30px;"></div>

  <div class="relative max-w-7xl mx-auto px-6">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6 reveal">
      <?php
      $metrics = [
        ['label'=>'Programs Delivered','value'=>'50+','icon'=>'fa-clipboard-check'],
        ['label'=>'Communities Reached','value'=>'30+','icon'=>'fa-map-marker-alt'],
        ['label'=>'Families Impacted','value'=>'800+','icon'=>'fa-users'],
        ['label'=>'Partners Engaged','value'=>'25+','icon'=>'fa-handshake'],
      ];
      foreach($metrics as $m): ?>
      <div class="text-center">
        <div class="w-16 h-16 rounded-2xl bg-candlelight-500/20 text-candlelight-400 flex items-center justify-center text-2xl mx-auto mb-4">
          <i class="fas <?= $m['icon'] ?>"></i>
        </div>
        <div class="font-display font-bold text-4xl text-white mb-2"><?= $m['value'] ?></div>
        <div class="text-gray-400 text-sm"><?= $m['label'] ?></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ════════════════════════════════════════════
     CALL TO ACTION (PARTNERSHIP)
════════════════════════════════════════════ -->
<section class="relative py-28 overflow-hidden bg-gradient-to-br from-candlelight-500 via-candlelight-600 to-candlelight-700">
  <div class="absolute inset-0 opacity-10"
    style="background-image:url('data:image/svg+xml,%3Csvg viewBox=%220 0 256 256%22 xmlns=%22http://www.w3.org/2000/svg%22%3E%3Cfilter id=%22n%22%3E%3CfeTurbulence type=%22fractalNoise%22 baseFrequency=%220.9%22 numOctaves=%224%22 stitchTiles=%22stitch%22/%3E%3C/filter%3E%3Crect width=%22100%25%22 height=%22100%25%22 filter=%22url(%23n)%22 opacity=%221%22/%3E%3C/svg%3E');"></div>

  <div class="relative max-w-4xl mx-auto px-6 text-center reveal">
    <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-navy-900/20 text-navy-900 mb-6">
      <i class="fas fa-hands-helping text-4xl"></i>
    </div>
    <h2 class="font-display font-bold text-4xl md:text-6xl text-navy-900 mb-6 leading-tight">
      Partner With Us to<br/>Create Lasting Change
    </h2>
    <p class="text-navy-800/80 text-xl max-w-2xl mx-auto mb-12">
      Candlelight Foundation invites donors, partners, and stakeholders to collaborate in funding and scaling programs that create measurable, lasting impact for children with special needs. Together, we can strengthen inclusion, innovation, and sustainability.
    </p>
    <div class="flex flex-wrap justify-center gap-4">
      <a href="donate.php"
         class="inline-flex items-center gap-2 px-10 py-5 rounded-full bg-navy-900 text-white font-bold text-lg hover:bg-navy-800 transition-all duration-300 shadow-xl">
        <i class="fas fa-heart"></i> Support Our Programs
      </a>
      <a href="contact.php"
         class="inline-flex items-center gap-2 px-10 py-5 rounded-full border-2 border-navy-900 text-navy-900 font-bold text-lg hover:bg-navy-900 hover:text-white transition-all duration-300">
        <i class="fas fa-handshake"></i> Become a Partner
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