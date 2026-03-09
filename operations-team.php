<?php include './includes/header.php'; ?>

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

  /* ── Responsibility cards ── */
  .resp-card {
    transition: transform 0.35s ease, box-shadow 0.35s ease;
  }
  .resp-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 20px 40px -8px rgba(26,35,126,.15);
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
          The Backbone of CLSN
        </span>
        <h1 class="hero-h1 font-display font-bold text-5xl md:text-7xl text-white leading-[1.05] mb-6 opacity-0">
          Operations<br/><span class="gold-text">Team</span>
        </h1>
        <p class="hero-p text-xl text-gray-300 leading-relaxed mb-8 opacity-0">
          We are the logistical and administrative backbone that keeps CLSN running. Every vehicle trip, every maintained facility, every stocked supply — we ensure seamless, safe, and efficient operations so our therapy and social work teams can focus entirely on delivering exceptional client care.
        </p>
        <div class="hero-cta flex flex-wrap gap-4 opacity-0">
          <a href="#units" class="inline-flex items-center gap-2 px-8 py-4 rounded-full bg-gradient-to-r from-candlelight-500 to-candlelight-700 text-white font-bold hover:shadow-xl hover:shadow-candlelight-500/30 hover:-translate-y-0.5 transition-all duration-300">
            Explore Our Work <i class="fas fa-arrow-down text-sm"></i>
          </a>
        </div>
      </div>

      <!-- Right: Image -->
      <div class="hero-img opacity-0">
        <div class="img-placeholder rounded-3xl shadow-2xl border-4 border-white/10" style="height: 400px;">
          <i class="fas fa-cogs"></i>
        </div>
        <p class="text-center text-gray-400 text-xs mt-3 italic">Operations team coordinating daily logistics</p>
      </div>

    </div>
  </div>
</section>

<!-- ════════════════════════════════════════════
     MISSION STATEMENT
════════════════════════════════════════════ -->
<section class="relative py-20 bg-white">
  <div class="max-w-4xl mx-auto px-6 text-center reveal">
    <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-candlelight-100 text-candlelight-600 mb-6">
      <i class="fas fa-flag text-3xl"></i>
    </div>
    <h2 class="font-display font-bold text-3xl md:text-4xl text-navy-900 mb-6">
      Our <span class="gold-text">Mission</span>
    </h2>
    <p class="text-gray-600 text-lg leading-relaxed max-w-3xl mx-auto">
      To ensure the seamless, safe, and efficient execution of all daily activities, enabling every department — from Social Work to Therapy — to focus on delivering exceptional client care without operational hindrance. We manage resources, coordinate logistics, maintain assets, and provide critical support services that keep the entire organization running smoothly.
    </p>
  </div>
</section>

<!-- ════════════════════════════════════════════
     UNITS OVERVIEW
════════════════════════════════════════════ -->
<section id="units" class="relative py-24 bg-gray-50 overflow-hidden">
  <div class="absolute top-0 right-0 w-96 h-96 bg-candlelight-50 rounded-full blur-3xl opacity-70 translate-x-1/2 -translate-y-1/2 pointer-events-none"></div>

  <div class="relative max-w-7xl mx-auto px-6">
    <div class="text-center mb-14 reveal">
      <span class="inline-block text-xs font-bold uppercase tracking-widest text-candlelight-600 mb-3">Our Units</span>
      <h2 class="font-display font-bold text-4xl md:text-5xl text-navy-900 mb-4">
        Three Pillars of <span class="gold-text">Operational Excellence</span>
      </h2>
      <p class="text-gray-500 text-lg max-w-2xl mx-auto">Each unit works in harmony to support every aspect of CLSN\'s daily operations.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <?php
      $units = [
        ['title'=>'Transport & Logistics','icon'=>'fa-van-shuttle','color'=>'bg-blue-50 border-blue-100','icon_bg'=>'bg-blue-100 text-blue-600','desc'=>'Safe, timely transportation for clients and staff, plus logistics for supplies, equipment, and events.','link'=>'#transport'],
        ['title'=>'Facilities & Asset Management','icon'=>'fa-building','color'=>'bg-green-50 border-green-100','icon_bg'=>'bg-green-100 text-green-600','desc'=>'Daily facility upkeep, asset tracking, repairs, inventory management, and vendor coordination.','link'=>'#facilities'],
        ['title'=>'Operational Support','icon'=>'fa-headset','color'=>'bg-orange-50 border-orange-100','icon_bg'=>'bg-orange-100 text-orange-600','desc'=>'Central coordination, event logistics, budget management, and operational safety compliance.','link'=>'#support'],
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
     TRANSPORT & LOGISTICS UNIT
════════════════════════════════════════════ -->
<section id="transport" class="relative py-24 bg-white">
  <div class="max-w-7xl mx-auto px-6">

    <div class="reveal mb-12">
      <span class="inline-block px-4 py-2 rounded-full bg-blue-100 text-blue-700 text-xs font-bold uppercase tracking-wider mb-4">
        <i class="fas fa-van-shuttle mr-2"></i> Transport & Logistics Unit
      </span>
      <h2 class="font-display font-bold text-4xl md:text-5xl text-navy-900 mb-4">
        Safe, Reliable <span class="gold-text">Movement</span>
      </h2>
      <p class="text-gray-600 text-lg max-w-3xl">
        The safe, timely, and reliable movement of clients, staff, and materials is mission-critical. From daily therapy schedules to emergency supply runs, we ensure every journey is executed with precision and care.
      </p>
    </div>

    <!-- Image + What We Do -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 mb-12 reveal">
      <div>
        <div class="img-placeholder rounded-2xl shadow-lg mb-4" style="height: 300px;">
          <i class="fas fa-car"></i>
        </div>
        <p class="text-center text-gray-500 text-xs italic">CLSN transport vehicle ready for client pickup</p>
      </div>

      <div>
        <h3 class="font-bold text-navy-900 text-2xl mb-6">What We Do</h3>
        <ul class="space-y-3">
          <?php
          $transportServices = [
            'Provide safe client transportation to/from center, home, appointments',
            'Coordinate daily vehicle schedules for therapy, home visits, events',
            'Manage vehicle maintenance, cleanliness, and roadworthiness',
            'Handle procurement logistics (supplies, equipment, groceries)',
            'Execute ad-hoc logistical support for emergencies',
          ];
          foreach($transportServices as $ts): ?>
          <li class="flex items-start gap-3">
            <i class="fas fa-check-circle text-blue-600 mt-0.5 flex-shrink-0"></i>
            <span class="text-gray-700"><?= $ts ?></span>
          </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>

    <!-- Key Responsibilities -->
    <div class="reveal">
      <h3 class="font-bold text-navy-900 text-2xl mb-8">Key Responsibilities</h3>
      <div class="space-y-6">
        <?php
        $transportResp = [
          [
            'title'=>'Daily Transport Scheduling & Dispatch',
            'objective'=>'Optimize vehicle use and ensure punctual execution of all scheduled movements.',
            'procedures'=>[
              'Receive and consolidate transport requests from all departments',
              'Create master trip schedule, assign drivers and vehicles by priority',
              'Brief drivers each morning on routes, client needs, schedules',
              'Monitor trips in real-time and adjust for delays or urgent requests',
            ],
            'icon'=>'fa-calendar-check'
          ],
          [
            'title'=>'Vehicle Maintenance & Safety Management',
            'objective'=>'Maintain vehicles in prime condition, ensuring safety and minimizing downtime.',
            'procedures'=>[
              'Conduct daily first-check inspections (fuel, oil, tires, cleanliness)',
              'Schedule routine servicing per manufacturer specifications',
              'Maintain vehicle logbooks (mileage, fuel, servicing, repairs)',
              'Ensure all vehicle documents (insurance, license) are valid and accessible',
            ],
            'icon'=>'fa-wrench'
          ],
          [
            'title'=>'Client Transport Duty of Care',
            'objective'=>'Ensure the highest standard of safety and comfort for clients during transport.',
            'procedures'=>[
              'Confirm client identity and review care notes before pickup',
              'Utilize appropriate safety restraints (car seats, seatbelts)',
              'Maintain calm, non-distracting vehicle environment',
              'Report any transit incidents immediately to Operations Manager and case manager',
            ],
            'icon'=>'fa-shield-alt'
          ],
        ];
        foreach($transportResp as $tr): ?>
        <div class="resp-card bg-blue-50 rounded-2xl border border-blue-200 p-7">
          <div class="flex items-start gap-4 mb-5">
            <div class="w-12 h-12 rounded-xl bg-blue-600 text-white flex items-center justify-center flex-shrink-0">
              <i class="fas <?= $tr['icon'] ?>"></i>
            </div>
            <div>
              <h4 class="font-bold text-navy-900 text-lg mb-1"><?= $tr['title'] ?></h4>
              <p class="text-gray-600 text-sm italic"><?= $tr['objective'] ?></p>
            </div>
          </div>
          <div class="pl-16">
            <p class="text-xs font-bold text-gray-500 uppercase mb-2">Procedures:</p>
            <ul class="space-y-2">
              <?php foreach($tr['procedures'] as $proc): ?>
              <li class="flex items-start gap-2 text-sm text-gray-700">
                <span class="text-blue-600 font-bold">→</span>
                <span><?= $proc ?></span>
              </li>
              <?php endforeach; ?>
            </ul>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>

  </div>
</section>

<!-- ════════════════════════════════════════════
     FACILITIES & ASSET MANAGEMENT UNIT
════════════════════════════════════════════ -->
<section id="facilities" class="relative py-24 bg-green-50">
  <div class="max-w-7xl mx-auto px-6">

    <div class="reveal mb-12">
      <span class="inline-block px-4 py-2 rounded-full bg-green-100 text-green-700 text-xs font-bold uppercase tracking-wider mb-4">
        <i class="fas fa-building mr-2"></i> Facilities & Asset Management Unit
      </span>
      <h2 class="font-display font-bold text-4xl md:text-5xl text-navy-900 mb-4">
        Functional, Safe <span class="gold-text">Environments</span>
      </h2>
      <p class="text-gray-600 text-lg max-w-3xl">
        Our center, support residence, and equipment must be functional, safe, clean, and conducive to therapeutic care. We manage everything from electricity and plumbing to IT infrastructure and therapy equipment.
      </p>
    </div>

    <!-- What We Do + Image -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 mb-12 reveal">
      <div class="order-2 lg:order-1">
        <h3 class="font-bold text-navy-900 text-2xl mb-6">What We Do</h3>
        <ul class="space-y-3">
          <?php
          $facilitiesServices = [
            'Oversee daily upkeep, cleanliness, and security of all facilities',
            'Manage inventory and maintenance of organizational assets',
            'Coordinate repairs and liaise with external vendors',
            'Ensure essential supplies are always in stock',
          ];
          foreach($facilitiesServices as $fs): ?>
          <li class="flex items-start gap-3">
            <i class="fas fa-check-circle text-green-600 mt-0.5 flex-shrink-0"></i>
            <span class="text-gray-700"><?= $fs ?></span>
          </li>
          <?php endforeach; ?>
        </ul>

        <div class="mt-8 bg-white rounded-2xl p-6 border border-green-200">
          <div class="flex items-center gap-3 mb-3">
            <i class="fas fa-clipboard-list text-green-600 text-xl"></i>
            <h4 class="font-bold text-navy-900">Asset Register</h4>
          </div>
          <p class="text-gray-600 text-sm">
            We maintain a comprehensive digital asset register tracking every item, serial number, location, condition, and custodian with quarterly physical audits.
          </p>
        </div>
      </div>

      <div class="order-1 lg:order-2">
        <div class="img-placeholder rounded-2xl shadow-lg mb-4" style="height: 350px;">
          <i class="fas fa-warehouse"></i>
        </div>
        <p class="text-center text-gray-500 text-xs italic">Well-maintained therapy space and equipment storage</p>
      </div>
    </div>

    <!-- Key Responsibilities -->
    <div class="reveal">
      <h3 class="font-bold text-navy-900 text-2xl mb-8">Key Responsibilities</h3>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <?php
        $facilitiesResp = [
          [
            'title'=>'Daily Facility Operations',
            'objective'=>'Open, secure, and maintain safe, welcoming environment daily.',
            'icon'=>'fa-door-open',
            'procedures'=>[
              'Unlock facilities, disarm security at designated time',
              'Conduct morning walk-through for maintenance issues',
              'Supervise cleaning staff for hygiene protocols',
              'Secure facility at close, lock all access points',
            ]
          ],
          [
            'title'=>'Asset Register & Inventory',
            'objective'=>'Maintain accurate records and ensure proper asset use.',
            'icon'=>'fa-boxes',
            'procedures'=>[
              'Maintain digital register with full details',
              'Conduct quarterly physical audits',
              'Process equipment/repair requests',
              'Manage checkout system for portable assets',
            ]
          ],
          [
            'title'=>'Procurement & Vendors',
            'objective'=>'Acquire goods and services efficiently with value for money.',
            'icon'=>'fa-handshake',
            'procedures'=>[
              'Consolidate purchase requisitions',
              'Source quotations from approved vendors',
              'Coordinate delivery with Logistics Unit',
              'Verify goods and process payment docs',
            ]
          ],
        ];
        foreach($facilitiesResp as $fr): ?>
        <div class="resp-card bg-white rounded-2xl border border-green-200 p-6">
          <div class="w-12 h-12 rounded-xl bg-green-600 text-white flex items-center justify-center mb-4">
            <i class="fas <?= $fr['icon'] ?>"></i>
          </div>
          <h4 class="font-bold text-navy-900 mb-2"><?= $fr['title'] ?></h4>
          <p class="text-gray-600 text-xs italic mb-4"><?= $fr['objective'] ?></p>
          <ul class="space-y-1.5">
            <?php foreach($fr['procedures'] as $proc): ?>
            <li class="flex items-start gap-2 text-xs text-gray-600">
              <span class="text-green-600 font-bold">•</span>
              <span><?= $proc ?></span>
            </li>
            <?php endforeach; ?>
          </ul>
        </div>
        <?php endforeach; ?>
      </div>
    </div>

  </div>
</section>

<!-- ════════════════════════════════════════════
     OPERATIONAL SUPPORT & COORDINATION UNIT
════════════════════════════════════════════ -->
<section id="support" class="relative py-24 bg-white">
  <div class="max-w-7xl mx-auto px-6">

    <div class="reveal mb-12">
      <span class="inline-block px-4 py-2 rounded-full bg-orange-100 text-orange-700 text-xs font-bold uppercase tracking-wider mb-4">
        <i class="fas fa-headset mr-2"></i> Operational Support & Coordination Unit
      </span>
      <h2 class="font-display font-bold text-4xl md:text-5xl text-navy-900 mb-4">
        Central <span class="gold-text">Command</span>
      </h2>
      <p class="text-gray-600 text-lg max-w-3xl">
        Led by the Operations Manager and Assistant, this unit is the central coordination, planning, and problem-solving hub. We bridge departmental requests with operational execution.
      </p>
    </div>

    <!-- What We Do -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-12 reveal">
      <div class="bg-orange-50 rounded-2xl p-8 border border-orange-200">
        <h3 class="font-bold text-navy-900 text-xl mb-5">What We Do</h3>
        <ul class="space-y-3">
          <?php
          $supportServices = [
            'Act as first point of contact for all operational requests',
            'Plan and coordinate logistics for events, meetings, training',
            'Manage Operations Team budget, petty cash, expenses',
            'Develop operational policies, risk assessments, contingency plans',
          ];
          foreach($supportServices as $ss): ?>
          <li class="flex items-start gap-3">
            <i class="fas fa-star text-orange-600 mt-0.5 flex-shrink-0"></i>
            <span class="text-gray-700"><?= $ss ?></span>
          </li>
          <?php endforeach; ?>
        </ul>
      </div>

      <div class="bg-gradient-to-br from-orange-600 to-orange-700 rounded-2xl p-8 text-white">
        <div class="flex items-center gap-3 mb-6">
          <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center">
            <i class="fas fa-tasks text-2xl"></i>
          </div>
          <h3 class="font-bold text-xl">Seamless Coordination</h3>
        </div>
        <p class="text-orange-100 leading-relaxed">
          Every operational request is logged, assessed for priority, assigned to the appropriate unit, and tracked through completion with weekly operations reports.
        </p>
      </div>
    </div>

    <!-- Key Responsibilities -->
    <div class="reveal">
      <h3 class="font-bold text-navy-900 text-2xl mb-8">Key Responsibilities</h3>
      <div class="space-y-6">
        <?php
        $supportResp = [
          [
            'title'=>'Request Triage & Task Allocation',
            'objective'=>'Efficiently process all operational requests and ensure completion.',
            'procedures'=>[
              'Monitor central operations request channel (email/portal)',
              'Log all requests and assess priority (urgent vs routine)',
              'Assign to appropriate unit or individual',
              'Follow up on completion and confirm with requester',
              'Maintain weekly operations report',
            ],
            'icon'=>'fa-inbox-in'
          ],
          [
            'title'=>'Event & Meeting Logistics',
            'objective'=>'Provide flawless logistical support for organizational events.',
            'procedures'=>[
              'Meet with event leads to understand all requirements',
              'Book venues, arrange setup/teardown of furniture and equipment',
              'Coordinate transport and catering for attendees',
              'Serve as on-site operational contact during event',
            ],
            'icon'=>'fa-calendar-alt'
          ],
          [
            'title'=>'Operational Safety & Compliance',
            'objective'=>'Ensure safe working environment and regulatory compliance.',
            'procedures'=>[
              'Conduct monthly safety inspections of facilities and vehicles',
              'Ensure first-aid kits and fire extinguishers are stocked',
              'Maintain and drill staff on emergency procedures (fire, security)',
              'Keep all operational licenses and permits up to date',
            ],
            'icon'=>'fa-hard-hat'
          ],
        ];
        foreach($supportResp as $sr): ?>
        <div class="resp-card bg-orange-50 rounded-2xl border border-orange-200 p-7">
          <div class="flex items-start gap-4 mb-5">
            <div class="w-12 h-12 rounded-xl bg-orange-600 text-white flex items-center justify-center flex-shrink-0">
              <i class="fas <?= $sr['icon'] ?>"></i>
            </div>
            <div>
              <h4 class="font-bold text-navy-900 text-lg mb-1"><?= $sr['title'] ?></h4>
              <p class="text-gray-600 text-sm italic"><?= $sr['objective'] ?></p>
            </div>
          </div>
          <div class="pl-16">
            <p class="text-xs font-bold text-gray-500 uppercase mb-2">Procedures:</p>
            <ul class="space-y-2">
              <?php foreach($sr['procedures'] as $proc): ?>
              <li class="flex items-start gap-2 text-sm text-gray-700">
                <span class="text-orange-600 font-bold">→</span>
                <span><?= $proc ?></span>
              </li>
              <?php endforeach; ?>
            </ul>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>

  </div>
</section>

<!-- ════════════════════════════════════════════
     TEAM COMPOSITION
════════════════════════════════════════════ -->
<section class="relative py-24 bg-gray-50">
  <div class="max-w-7xl mx-auto px-6">

    <div class="reveal mb-12 text-center">
      <span class="inline-block text-xs font-bold uppercase tracking-widest text-candlelight-600 mb-3">Our Team</span>
      <h2 class="font-display font-bold text-4xl md:text-5xl text-navy-900 mb-4">
        Meet the <span class="gold-text">Operations Crew</span>
      </h2>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 reveal">
      <?php
      $team = [
        ['role'=>'Operations Manager','icon'=>'fa-user-tie','color'=>'from-purple-600 to-purple-700','desc'=>'Overall leadership, strategic planning, budget management, vendor relations'],
        ['role'=>'Operations Assistant','icon'=>'fa-user-cog','color'=>'from-blue-600 to-blue-700','desc'=>'Coordination, request processing, documentation, daily scheduling'],
        ['role'=>'Driver 1','icon'=>'fa-id-card','color'=>'from-green-600 to-green-700','desc'=>'Execute transport schedules, maintain vehicles, ensure client safety'],
        ['role'=>'Driver 2','icon'=>'fa-id-card','color'=>'from-orange-600 to-orange-700','desc'=>'Execute transport schedules, maintain vehicles, ensure client safety'],
      ];
      foreach($team as $t): ?>
      <div class="bg-gradient-to-br <?= $t['color'] ?> rounded-2xl p-7 text-white text-center">
        <div class="w-16 h-16 rounded-full bg-white/20 flex items-center justify-center mx-auto mb-4">
          <i class="fas <?= $t['icon'] ?> text-3xl"></i>
        </div>
        <h3 class="font-bold text-lg mb-3"><?= $t['role'] ?></h3>
        <p class="text-white/80 text-sm leading-relaxed"><?= $t['desc'] ?></p>
      </div>
      <?php endforeach; ?>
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
      Operational Support<br/>You Can Count On
    </h2>
    <p class="text-navy-800/80 text-xl max-w-2xl mx-auto mb-12">
      Behind every therapy session, every social work intervention, every success story — there is a dedicated operations team ensuring everything runs smoothly.
    </p>
    <div class="flex flex-wrap justify-center gap-4">
      <a href="contact.php"
         class="inline-flex items-center gap-2 px-10 py-5 rounded-full bg-navy-900 text-white font-bold text-lg hover:bg-navy-800 transition-all duration-300 shadow-xl">
        <i class="fas fa-envelope"></i> Contact Us
      </a>
      <a href="careers.php"
         class="inline-flex items-center gap-2 px-10 py-5 rounded-full border-2 border-navy-900 text-navy-900 font-bold text-lg hover:bg-navy-900 hover:text-white transition-all duration-300">
        <i class="fas fa-briefcase"></i> Join Our Team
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

<?php include './includes/footer.php'; ?>