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

  /* ── Process cards ── */
  .process-card {
    transition: transform 0.35s ease, box-shadow 0.35s ease;
  }
  .process-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 20px 40px -8px rgba(26,35,126,.15);
  }

  /* ── Service tabs ── */
  .service-tab {
    transition: all 0.3s ease;
    cursor: pointer;
  }
  .service-tab.active {
    background: linear-gradient(135deg, var(--cl-gold), var(--cl-gold-d));
    color: white;
    border-color: transparent;
  }

  /* ── Accordion ── */
  .accordion-content {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.45s cubic-bezier(0.22,1,0.36,1);
  }
  .accordion-content.open { max-height: 2000px; }
  .accordion-icon { transition: transform 0.3s ease; }
  .accordion-icon.open { transform: rotate(180deg); }

  /* ── Reveal ── */
  .reveal { opacity: 0; transform: translateY(28px); transition: opacity .65s ease, transform .65s ease; }
  .reveal.visible { opacity: 1; transform: none; }

  /* ── Tab panels ── */
  .tab-panel { display: none; }
  .tab-panel.active { display: block; }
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
        Holistic Support Services
      </span>
      <h1 class="hero-h1 font-display font-bold text-5xl md:text-7xl text-white leading-[1.05] mb-6 opacity-0">
        Social Work<br/><span class="gold-text">Department</span>
      </h1>
      <p class="hero-p text-xl text-gray-300 leading-relaxed mb-10 opacity-0">
        Our multidisciplinary social work team provides comprehensive support — from nutrition and psychology to counseling and case management — ensuring every child and family receives holistic, personalized care.
      </p>
      <div class="hero-stats grid grid-cols-4 gap-4 opacity-0">
        <div class="text-center">
          <div class="font-display font-bold text-3xl text-candlelight-400">5</div>
          <div class="text-gray-400 text-xs mt-1">Specialized Units</div>
        </div>
        <div class="text-center">
          <div class="font-display font-bold text-3xl text-candlelight-400">360°</div>
          <div class="text-gray-400 text-xs mt-1">Holistic Care</div>
        </div>
        <div class="text-center">
          <div class="font-display font-bold text-3xl text-candlelight-400">24/7</div>
          <div class="text-gray-400 text-xs mt-1">Client Support</div>
        </div>
        <div class="text-center">
          <div class="font-display font-bold text-3xl text-candlelight-400">1:1</div>
          <div class="text-gray-400 text-xs mt-1">Personalized Plans</div>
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
        Five Pillars of <span class="gold-text">Holistic Support</span>
      </h2>
      <p class="text-gray-500 text-lg max-w-2xl mx-auto">Each unit works seamlessly together to address every aspect of a child's wellbeing and family support.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <?php
      $units = [
        ['title'=>'Nutrition Unit','icon'=>'fa-apple-alt','color'=>'bg-green-50 border-green-100','icon_bg'=>'bg-green-100 text-green-600','desc'=>'Personalized meal plans addressing allergies, hyperactivity triggers, and growth needs for children with ASD and CP.','link'=>'#nutrition'],
        ['title'=>'Counseling Unit','icon'=>'fa-user-friends','color'=>'bg-blue-50 border-blue-100','icon_bg'=>'bg-blue-100 text-blue-600','desc'=>'Mental health, stress management, grief, marriage/family, and career counseling for clients and families.','link'=>'#counseling'],
        ['title'=>'Psychology Unit','icon'=>'fa-brain','color'=>'bg-purple-50 border-purple-100','icon_bg'=>'bg-purple-100 text-purple-600','desc'=>'Evidence-based ABA services with comprehensive assessments, individualized treatment plans, and ongoing progress monitoring.','link'=>'#psychology'],
        ['title'=>'Case Management','icon'=>'fa-clipboard-list','color'=>'bg-orange-50 border-orange-100','icon_bg'=>'bg-orange-100 text-orange-600','desc'=>'Evaluation, HMO coordination, research, physiotherapy referrals, SME support, and support request processing.','link'=>'#case-management'],
        ['title'=>'Support Residence','icon'=>'fa-home','color'=>'bg-pink-50 border-pink-100','icon_bg'=>'bg-pink-100 text-pink-600','desc'=>'Intensive one-year residential program providing therapy, counseling, skill-building, and structured reintegration.','link'=>'#residence'],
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
     NUTRITION UNIT
════════════════════════════════════════════ -->
<section id="nutrition" class="relative py-24 bg-green-50">
  <div class="max-w-7xl mx-auto px-6">

    <div class="reveal mb-12">
      <span class="inline-block px-4 py-2 rounded-full bg-green-100 text-green-700 text-xs font-bold uppercase tracking-wider mb-4">
        <i class="fas fa-apple-alt mr-2"></i> Nutrition Unit
      </span>
      <h2 class="font-display font-bold text-4xl md:text-5xl text-navy-900 mb-4">
        Personalized <span class="gold-text">Nutrition Care</span>
      </h2>
      <p class="text-gray-600 text-lg max-w-3xl">
        Supporting children with Autism Spectrum Disorder (ASD) and Cerebral Palsy (CP) through safe, personalized, health-focused nutrition that supports growth, improves digestion, and reduces hyperactivity triggers.
      </p>
    </div>

    <!-- What We Do -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
      <div class="reveal bg-white rounded-2xl p-8 border border-green-200">
        <h3 class="font-bold text-navy-900 text-xl mb-5 flex items-center gap-3">
          <span class="w-10 h-10 rounded-xl bg-green-100 text-green-600 flex items-center justify-center">
            <i class="fas fa-check-circle"></i>
          </span>
          What We Do
        </h3>
        <ul class="space-y-3">
          <?php
          $nutritionServices = [
            'Provide individualized meal plans for each child',
            'Identify food allergies, intolerances, and hyperactivity triggers',
            'Guide parents on healthy meal preparation',
            'Support children with chewing, swallowing, or feeding difficulties',
            'Monitor progress to ensure proper growth',
            'Avoid food allergies and sensitivities',
            'Balance blood sugar levels',
            'Increase omega-3 fatty acid supply via food',
          ];
          foreach($nutritionServices as $s): ?>
          <li class="flex items-start gap-3">
            <i class="fas fa-leaf text-green-600 mt-1 flex-shrink-0"></i>
            <span class="text-gray-700"><?= $s ?></span>
          </li>
          <?php endforeach; ?>
        </ul>
      </div>

      <!-- 4 Stage Process -->
      <div class="reveal space-y-4">
        <h3 class="font-bold text-navy-900 text-xl mb-5">Nutrition Care Process (4 Stages)</h3>
        <?php
        $stages = [
          ['num'=>'1','title'=>'Assessment','desc'=>'Collect pregnancy history, feeding history, allergies, weight, and feeding challenges.','icon'=>'fa-clipboard-check'],
          ['num'=>'2','title'=>'Diagnosis','desc'=>'Identify nutrition problems using standardized criteria (inadequate intake, intolerances, imbalances).','icon'=>'fa-stethoscope'],
          ['num'=>'3','title'=>'Intervention','desc'=>'Create personalized meal plans with calculated calories, portions, and nutrition education for parents.','icon'=>'fa-utensils'],
          ['num'=>'4','title'=>'Monitoring','desc'=>'Review progress every 30–90 days, check growth, and adjust plans as needed.','icon'=>'fa-chart-line'],
        ];
        foreach($stages as $st): ?>
        <div class="process-card flex items-start gap-4 bg-white rounded-2xl p-6 border border-green-200">
          <div class="w-12 h-12 rounded-xl bg-green-600 text-white flex items-center justify-center font-bold text-lg flex-shrink-0">
            <?= $st['num'] ?>
          </div>
          <div class="flex-1">
            <h4 class="font-bold text-navy-900 mb-1"><?= $st['title'] ?></h4>
            <p class="text-gray-600 text-sm"><?= $st['desc'] ?></p>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="reveal bg-green-100 border border-green-200 rounded-2xl p-6 flex items-start gap-4">
      <div class="w-10 h-10 rounded-xl bg-green-600 text-white flex items-center justify-center flex-shrink-0">
        <i class="fas fa-info"></i>
      </div>
      <p class="text-gray-700 text-sm leading-relaxed">
        <strong>Approved Standards:</strong> Our process follows the Nutrition Care Process (NCP) approved by the Academy of Nutrition & Dietetics and Dietitians Association of Nigeria.
      </p>
    </div>

  </div>
</section>

<!-- ════════════════════════════════════════════
     COUNSELING UNIT
════════════════════════════════════════════ -->
<section id="counseling" class="relative py-24 bg-white">
  <div class="max-w-7xl mx-auto px-6">

    <div class="reveal mb-12">
      <span class="inline-block px-4 py-2 rounded-full bg-blue-100 text-blue-700 text-xs font-bold uppercase tracking-wider mb-4">
        <i class="fas fa-user-friends mr-2"></i> Counseling Unit
      </span>
      <h2 class="font-display font-bold text-4xl md:text-5xl text-navy-900 mb-4">
        Emotional & <span class="gold-text">Psychosocial Support</span>
      </h2>
      <p class="text-gray-600 text-lg max-w-3xl">
        Providing holistic care for clients and their families through professional counseling services that address mental health, stress, relationships, grief, and career development.
      </p>
    </div>

    <!-- Services Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 reveal">
      <?php
      $counselingServices = [
        ['title'=>'Mental Health Counseling','icon'=>'fa-brain','desc'=>'Address depression, anxiety, trauma with emotional support and wellness goals.','procedures'=>['Assess intervention focus','Provide emotional support','Set clear wellness goals']],
        ['title'=>'Stress Management','icon'=>'fa-spa','desc'=>'Identify stressors and develop coping strategies to manage triggers.','procedures'=>['Identify stress triggers','Recommend coping strategies','Improve time management','Encourage self-care']],
        ['title'=>'Marriage/Family Counseling','icon'=>'fa-heart','desc'=>'Improve relationships, resolve conflicts, strengthen communication.','procedures'=>['Identify disconnection patterns','Build balanced connections','Identify strengths','Improve intimacy']],
        ['title'=>'Grief Counseling','icon'=>'fa-hands-helping','desc'=>'Support processing loss and healing after death of a loved one.','procedures'=>['Accept loss and normalize grief','Encourage healthy coping','Provide emotional support']],
        ['title'=>'Career Counseling','icon'=>'fa-briefcase','desc'=>'Help identify interests, skills, and goals for informed career decisions.','procedures'=>['Explore interests and competence','Identify career paths','Recommend skill development']],
      ];
      foreach($counselingServices as $i => $cs): ?>
      <div class="bg-gray-50 rounded-2xl p-7 border border-gray-200 hover:shadow-lg hover:-translate-y-1 transition-all duration-300"
           style="transition-delay:<?= $i*0.06 ?>s">
        <div class="w-12 h-12 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center text-xl mb-4">
          <i class="fas <?= $cs['icon'] ?>"></i>
        </div>
        <h3 class="font-bold text-navy-900 text-lg mb-2"><?= $cs['title'] ?></h3>
        <p class="text-gray-600 text-sm mb-4"><?= $cs['desc'] ?></p>
        <details class="text-sm">
          <summary class="text-candlelight-600 font-semibold cursor-pointer hover:text-candlelight-700">Procedures</summary>
          <ul class="mt-3 space-y-1.5 pl-4">
            <?php foreach($cs['procedures'] as $proc): ?>
            <li class="text-gray-600 text-xs">• <?= $proc ?></li>
            <?php endforeach; ?>
          </ul>
        </details>
      </div>
      <?php endforeach; ?>
    </div>

    <div class="reveal mt-10 bg-blue-50 border border-blue-200 rounded-2xl p-6 flex items-start gap-4">
      <div class="w-10 h-10 rounded-xl bg-blue-600 text-white flex items-center justify-center flex-shrink-0">
        <i class="fas fa-globe"></i>
      </div>
      <p class="text-gray-700 text-sm leading-relaxed">
        <strong>Open to All:</strong> Our counseling services are not limited to registered clients. Interested individuals outside the organization can also benefit from professional counseling support.
      </p>
    </div>

  </div>
</section>

<!-- ════════════════════════════════════════════
     PSYCHOLOGY UNIT
════════════════════════════════════════════ -->
<section id="psychology" class="relative py-24 bg-purple-50">
  <div class="max-w-7xl mx-auto px-6">

    <div class="reveal mb-12">
      <span class="inline-block px-4 py-2 rounded-full bg-purple-100 text-purple-700 text-xs font-bold uppercase tracking-wider mb-4">
        <i class="fas fa-brain mr-2"></i> Psychology Unit
      </span>
      <h2 class="font-display font-bold text-4xl md:text-5xl text-navy-900 mb-4">
        Evidence-Based <span class="gold-text">ABA Services</span>
      </h2>
      <p class="text-gray-600 text-lg max-w-3xl">
        High-quality Applied Behavior Analysis (ABA) services in a safe, supportive, non-judgmental environment for individuals with Autism Spectrum Disorder and other developmental needs.
      </p>
    </div>

    <!-- Core Services -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-12 reveal">
      <div class="bg-white rounded-2xl p-8 border border-purple-200">
        <h3 class="font-bold text-navy-900 text-xl mb-5">What We Do</h3>
        <ul class="space-y-3">
          <?php
          $psychServices = [
            'Conduct Psychological Assessments',
            'Develop Individualized Treatment Plans',
            'Assign Goals on Rethink BH',
            'Treatment Plan Reviews',
            'Client Chatroom Management',
          ];
          foreach($psychServices as $ps): ?>
          <li class="flex items-center gap-3">
            <i class="fas fa-check-circle text-purple-600"></i>
            <span class="text-gray-700 font-medium"><?= $ps ?></span>
          </li>
          <?php endforeach; ?>
        </ul>
      </div>

      <div class="bg-white rounded-2xl p-8 border border-purple-200">
        <h3 class="font-bold text-navy-900 text-xl mb-5">Assessment Domains</h3>
        <div class="flex flex-wrap gap-2">
          <?php
          $domains = ['Demographic Info','Developmental Milestones','Cognitive','Psychomotor','Sensory','Behavioral','Socio-Emotional','Speech & Language','Daily Living','Parent Concerns'];
          foreach($domains as $d): ?>
          <span class="px-3 py-1.5 rounded-full bg-purple-100 text-purple-700 text-xs font-semibold"><?= $d ?></span>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <!-- Process Timeline -->
    <div class="reveal">
      <h3 class="font-bold text-navy-900 text-2xl mb-8 text-center">Our Process</h3>
      <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
        <?php
        $psychProcess = [
          ['step'=>'1','title'=>'Psychological Assessment','desc'=>'Comprehensive evaluation across all domains'],
          ['step'=>'2','title'=>'Treatment Plan Development','desc'=>'Personalized goals and intervention strategies'],
          ['step'=>'3','title'=>'Treatment Plan Review','desc'=>'Align all stakeholders on roles and goals'],
          ['step'=>'4','title'=>'Monthly Therapist Review','desc'=>'Monitor progress and adjust interventions'],
          ['step'=>'5','title'=>'6-Month Assessment','desc'=>'Evaluate impact and degree of progress'],
        ];
        foreach($psychProcess as $pp): ?>
        <div class="text-center">
          <div class="w-14 h-14 rounded-full bg-purple-600 text-white flex items-center justify-center font-bold text-xl mx-auto mb-3 shadow-lg">
            <?= $pp['step'] ?>
          </div>
          <h4 class="font-bold text-navy-900 text-sm mb-1"><?= $pp['title'] ?></h4>
          <p class="text-gray-600 text-xs"><?= $pp['desc'] ?></p>
        </div>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="reveal mt-10 bg-purple-100 border border-purple-200 rounded-2xl p-6 flex items-start gap-4">
      <div class="w-10 h-10 rounded-xl bg-purple-600 text-white flex items-center justify-center flex-shrink-0">
        <i class="fas fa-comments"></i>
      </div>
      <p class="text-gray-700 text-sm leading-relaxed">
        <strong>Client Chatrooms:</strong> After assessment, dedicated chatrooms are created for each client, including the clinical director, psychologists, nutritionist, parents, and caseworker for coordinated expert guidance.
      </p>
    </div>

  </div>
</section>

<!-- ════════════════════════════════════════════
     CASE MANAGEMENT UNIT
════════════════════════════════════════════ -->
<section id="case-management" class="relative py-24 bg-white">
  <div class="max-w-7xl mx-auto px-6">

    <div class="reveal mb-12">
      <span class="inline-block px-4 py-2 rounded-full bg-orange-100 text-orange-700 text-xs font-bold uppercase tracking-wider mb-4">
        <i class="fas fa-clipboard-list mr-2"></i> Case Management Unit
      </span>
      <h2 class="font-display font-bold text-4xl md:text-5xl text-navy-900 mb-4">
        Comprehensive <span class="gold-text">Client Support</span>
      </h2>
      <p class="text-gray-600 text-lg max-w-3xl">
        Coordinating all aspects of client care — from initial evaluation to ongoing support services, ensuring every need is met through systematic planning and resource coordination.
      </p>
    </div>

    <!-- Services Accordion -->
    <div class="reveal space-y-4">
      <?php
      $caseServices = [
        [
          'title'=>'New Client Evaluation',
          'icon'=>'fa-user-plus',
          'objective'=>'Determine the level of psychosocial support and intervention required.',
          'procedures'=>[
            'Client Introduction: Client explains needs from social work team',
            'Environmental Impact: Evaluate living conditions, family support, safety',
            'Economic Capacity: Assess financial stability and vulnerabilities',
            'Health Status: Screen for physical, mental, emotional health conditions',
            'Intervention Planning: Categorize support needs',
          ]
        ],
        [
          'title'=>'HMO Eligibility Evaluation',
          'icon'=>'fa-hospital',
          'objective'=>'Determine clients requiring Health Maintenance Organization enrollment.',
          'procedures'=>[
            'Review health history and medical records',
            'Assess frequency/pattern of illness or hospital visits',
            'Identify chronic or recurring health conditions',
            'Recommend HMO enrollment for high-risk clients',
            'Notify finance/admin for processing',
          ]
        ],
        [
          'title'=>'Research & Evidence-Based Practice',
          'icon'=>'fa-microscope',
          'objective'=>'Strengthen evidence-based practice within the department.',
          'procedures'=>[
            'Identify gaps in client outcomes and service delivery',
            'Conduct surveys and data collection',
            'Review national/international best practices',
            'Generate reports to guide policy updates',
            'Collaborate with external research bodies',
          ]
        ],
        [
          'title'=>'Physiotherapy/Massage Coordination',
          'icon'=>'fa-hands',
          'objective'=>'Ensure appropriate physical rehabilitation and wellness support.',
          'procedures'=>[
            'Identify clients requiring physiotherapy/massage',
            'Assign to therapists',
            'Therapists perform assessments and develop goals',
            'Monitor progress and adjust care plans',
            'Document interventions and outcomes',
          ]
        ],
        [
          'title'=>'SME (Enterprise) Support',
          'icon'=>'fa-store',
          'objective'=>'Empower clients for independent and sustainable livelihood.',
          'procedures'=>[
            'Determine clients in need',
            'Conduct skills and capacity assessments',
            'Provide business development sensitization',
            'Support with business planning and mentorship',
            'Monitor and evaluate SME outcomes',
          ]
        ],
        [
          'title'=>'Support Request Review',
          'icon'=>'fa-hand-holding-heart',
          'objective'=>'Process client support requests effectively and fairly.',
          'procedures'=>[
            'Receive and log support requests (financial, medical, educational)',
            'Review client history and prior support',
            'Verify documentation and conduct follow-ups',
            'Approve, modify, or decline per guidelines',
            'Communicate decisions and update records',
          ]
        ],
      ];

      foreach($caseServices as $i => $srv):
        $accordionId = 'accordion-'.($i+1);
      ?>
      <div class="border-2 border-gray-100 rounded-2xl overflow-hidden hover:border-orange-200 transition-colors duration-300">
        <button class="accordion-btn w-full flex items-center justify-between p-6 text-left" onclick="toggleAccordion('<?= $accordionId ?>')">
          <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-orange-100 text-orange-700 flex items-center justify-center text-xl flex-shrink-0">
              <i class="fas <?= $srv['icon'] ?>"></i>
            </div>
            <div>
              <div class="font-bold text-navy-900 text-lg"><?= $srv['title'] ?></div>
              <div class="text-sm text-gray-500 mt-0.5"><?= $srv['objective'] ?></div>
            </div>
          </div>
          <div class="accordion-icon text-2xl text-gray-400 flex-shrink-0 ml-4" id="icon-<?= $accordionId ?>">
            <i class="fas fa-chevron-down"></i>
          </div>
        </button>
        <div class="accordion-content" id="<?= $accordionId ?>">
          <div class="px-6 pb-6 border-t border-gray-100 pt-4">
            <h4 class="font-semibold text-navy-900 mb-3 text-sm">Procedures:</h4>
            <ul class="space-y-2">
              <?php foreach($srv['procedures'] as $proc): ?>
              <li class="flex items-start gap-3">
                <i class="fas fa-check-circle text-orange-600 mt-0.5 flex-shrink-0 text-sm"></i>
                <span class="text-gray-700 text-sm"><?= $proc ?></span>
              </li>
              <?php endforeach; ?>
            </ul>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

  </div>
</section>

<!-- ════════════════════════════════════════════
     SUPPORT RESIDENCE PROGRAM
════════════════════════════════════════════ -->
<section id="residence" class="relative py-24 bg-pink-50">
  <div class="max-w-7xl mx-auto px-6">

    <div class="reveal mb-12 text-center">
      <span class="inline-block px-4 py-2 rounded-full bg-pink-100 text-pink-700 text-xs font-bold uppercase tracking-wider mb-4">
        <i class="fas fa-home mr-2"></i> Support Residence Program
      </span>
      <h2 class="font-display font-bold text-4xl md:text-5xl text-navy-900 mb-4">
        Intensive <span class="gold-text">One-Year Program</span>
      </h2>
      <p class="text-gray-600 text-lg max-w-3xl mx-auto">
        A structured residential program providing comprehensive therapy, counseling, skill-building, and health support for milestone development and successful societal reintegration.
      </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 reveal">
      
      <div class="bg-white rounded-3xl p-8 border-2 border-pink-200">
        <h3 class="font-bold text-navy-900 text-xl mb-6 flex items-center gap-3">
          <span class="w-10 h-10 rounded-xl bg-pink-600 text-white flex items-center justify-center">
            <i class="fas fa-bullseye"></i>
          </span>
          Objective
        </h3>
        <p class="text-gray-700 leading-relaxed">
          Provide a structured one-year intensive therapy program for client's milestone development and successful reintegration into society through comprehensive residential support.
        </p>
      </div>

      <div class="bg-white rounded-3xl p-8 border-2 border-pink-200">
        <h3 class="font-bold text-navy-900 text-xl mb-6 flex items-center gap-3">
          <span class="w-10 h-10 rounded-xl bg-pink-600 text-white flex items-center justify-center">
            <i class="fas fa-clipboard-check"></i>
          </span>
          Procedures
        </h3>
        <ul class="space-y-3">
          <li class="flex items-start gap-3">
            <i class="fas fa-check text-pink-600 mt-1 flex-shrink-0"></i>
            <span class="text-gray-700">Admit eligible clients based on assessment criteria</span>
          </li>
          <li class="flex items-start gap-3">
            <i class="fas fa-check text-pink-600 mt-1 flex-shrink-0"></i>
            <span class="text-gray-700">Provide housing, feeding, therapy, counseling, and health support</span>
          </li>
          <li class="flex items-start gap-3">
            <i class="fas fa-check text-pink-600 mt-1 flex-shrink-0"></i>
            <span class="text-gray-700">Develop personalized transition plans for reintegration</span>
          </li>
          <li class="flex items-start gap-3">
            <i class="fas fa-check text-pink-600 mt-1 flex-shrink-0"></i>
            <span class="text-gray-700">Monitor progress throughout residency and after exit</span>
          </li>
        </ul>
      </div>

    </div>

    <div class="reveal mt-10 bg-gradient-to-br from-pink-600 to-pink-700 rounded-3xl p-10 text-white">
      <div class="max-w-3xl mx-auto text-center">
        <h3 class="font-display font-bold text-3xl mb-4">Comprehensive 12-Month Care</h3>
        <p class="text-pink-100 text-lg mb-8">
          Our residential program provides everything a child needs to thrive: expert therapy, nutritious meals, skill development, emotional support, and a safe, nurturing environment.
        </p>
        <a href="contact.php" class="inline-flex items-center gap-2 px-8 py-4 rounded-full bg-white text-pink-600 font-bold hover:bg-pink-50 transition-all duration-300 shadow-lg">
          <i class="fas fa-phone-alt"></i>
          Inquire About Admission
        </a>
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
      Ready to Access Our<br/>Social Work Services?
    </h2>
    <p class="text-navy-800/80 text-xl max-w-2xl mx-auto mb-12">
      Our multidisciplinary team is here to provide comprehensive support for your child and family. Get in touch to learn more about our services.
    </p>
    <div class="flex flex-wrap justify-center gap-4">
      <a href="contact.php"
         class="inline-flex items-center gap-2 px-10 py-5 rounded-full bg-navy-900 text-white font-bold text-lg hover:bg-navy-800 transition-all duration-300 shadow-xl">
        <i class="fas fa-envelope"></i> Contact Our Team
      </a>
      <a href="what-we-offer.php"
         class="inline-flex items-center gap-2 px-10 py-5 rounded-full border-2 border-navy-900 text-navy-900 font-bold text-lg hover:bg-navy-900 hover:text-white transition-all duration-300">
        <i class="fas fa-info-circle"></i> All Our Services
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

  /* ── Accordion toggle ── */
  function toggleAccordion(id) {
    const content = document.getElementById(id);
    const icon = document.getElementById('icon-' + id);
    const isOpen = content.classList.contains('open');
    
    // Close all
    document.querySelectorAll('.accordion-content').forEach(c => c.classList.remove('open'));
    document.querySelectorAll('.accordion-icon').forEach(i => i.classList.remove('open'));
    
    // Open clicked if it was closed
    if (!isOpen) {
      content.classList.add('open');
      icon.classList.add('open');
    }
  }
</script>


<?php include 'includes/footer.php'; ?>