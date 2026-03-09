<?php include './includes/header.php'; ?>

<style>
  :root {
    --cl-gold:    #FFA726;
    --cl-gold-d:  #FB8C00;
    --cl-navy:    #1A237E;
    --cl-navy-m:  #283593;
  }

  .gold-text {
    background: linear-gradient(135deg, var(--cl-gold) 0%, var(--cl-gold-d) 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
  }

  /* ── Donate type tab ── */
  .donate-tab {
    transition: all 0.3s cubic-bezier(0.22,1,0.36,1);
    cursor: pointer;
  }
  .donate-tab.active {
    background: linear-gradient(135deg, var(--cl-gold), var(--cl-gold-d));
    color: white;
    box-shadow: 0 8px 24px rgba(255,167,38,.35);
  }

  /* ── Amount pill ── */
  .amount-pill {
    transition: all 0.25s ease;
    cursor: pointer;
    user-select: none;
  }
  .amount-pill:hover { border-color: var(--cl-gold); color: var(--cl-gold-d); }
  .amount-pill.selected {
    background: linear-gradient(135deg, var(--cl-gold), var(--cl-gold-d));
    color: white;
    border-color: transparent;
    box-shadow: 0 4px 16px rgba(255,167,38,.35);
    transform: translateY(-2px);
  }

  /* ── Frequency pill ── */
  .freq-pill {
    transition: all 0.25s ease;
    cursor: pointer;
    user-select: none;
  }
  .freq-pill.selected {
    background: var(--cl-navy);
    color: white;
    border-color: transparent;
  }

  /* ── Currency tab ── */
  .currency-tab {
    transition: all 0.2s ease;
    cursor: pointer;
  }
  .currency-tab.selected {
    background: var(--cl-navy);
    color: white;
    border-color: transparent;
  }

  /* ── Form inputs ── */
  .form-input {
    width: 100%;
    padding: 0.875rem 1.125rem;
    border: 2px solid #E5E7EB;
    border-radius: 0.875rem;
    font-size: 0.9375rem;
    color: #1e293b;
    background: #fff;
    transition: border-color .25s, box-shadow .25s, background .25s;
    outline: none;
    font-family: inherit;
    appearance: none;
    -webkit-appearance: none;
  }
  .form-input::placeholder { color: #9CA3AF; }
  .form-input:focus {
    border-color: var(--cl-gold);
    box-shadow: 0 0 0 4px rgba(255,167,38,.12);
    background: #FFFBF5;
  }

  /* ── Custom amount input ── */
  .custom-amount-wrap { position: relative; }
  .custom-amount-wrap .currency-symbol {
    position: absolute;
    left: 1.125rem;
    top: 50%;
    transform: translateY(-50%);
    color: #6B7280;
    font-weight: 700;
    font-size: 1rem;
    pointer-events: none;
  }
  .custom-amount-wrap input { padding-left: 2.25rem; }

  /* ── Payment method card ── */
  .payment-card {
    transition: transform 0.35s cubic-bezier(0.22,1,0.36,1), box-shadow 0.35s ease;
    cursor: pointer;
  }
  .payment-card:hover { transform: translateY(-4px); box-shadow: 0 20px 40px -8px rgba(26,35,126,.15); }
  .payment-card.selected {
    border-color: var(--cl-gold);
    box-shadow: 0 0 0 3px rgba(255,167,38,.2), 0 20px 40px -8px rgba(26,35,126,.12);
  }

  /* ── Bank detail rows ── */
  .bank-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0.75rem 0;
    border-bottom: 1px solid #F3F4F6;
    gap: 1rem;
  }
  .bank-row:last-child { border: none; padding-bottom: 0; }
  .copy-btn {
    padding: 0.3rem 0.75rem;
    border-radius: 0.5rem;
    background: #F3F4F6;
    color: #6B7280;
    font-size: 0.75rem;
    font-weight: 700;
    cursor: pointer;
    border: none;
    font-family: inherit;
    transition: all 0.2s ease;
    flex-shrink: 0;
  }
  .copy-btn:hover { background: var(--cl-gold); color: white; }
  .copy-btn.copied { background: #10B981; color: white; }

  /* ── Impact tier cards ── */
  .tier-card {
    transition: transform 0.4s cubic-bezier(0.22,1,0.36,1), box-shadow 0.4s ease;
  }
  .tier-card:hover { transform: translateY(-8px); box-shadow: 0 32px 64px -16px rgba(26,35,126,.2); }
  .tier-card.featured {
    background: linear-gradient(135deg, var(--cl-gold) 0%, var(--cl-gold-d) 100%);
    color: white;
  }
  .tier-card.featured * { color: white !important; }
  .tier-card.featured .tier-amount { 
    background: none !important;
    -webkit-background-clip: unset !important;
    -webkit-text-fill-color: white !important;
    background-clip: unset !important;
    color: white !important;
  }

  /* ── Stat counter ── */
  .stat-num { font-variant-numeric: tabular-nums; }

  /* ── Progress bar ── */
  .progress-bar-inner {
    height: 100%;
    border-radius: 9999px;
    background: linear-gradient(90deg, var(--cl-gold), var(--cl-gold-d));
    transition: width 1.8s cubic-bezier(0.22,1,0.36,1);
    width: 0%;
  }

  /* ── Sponsor heart card ── */
  .sponsor-card {
    transition: transform 0.35s cubic-bezier(0.22,1,0.36,1), box-shadow 0.35s ease;
  }
  .sponsor-card:hover { transform: translateY(-6px); box-shadow: 0 24px 48px -8px rgba(26,35,126,.18); }

  /* ── Trust badges ── */
  .trust-badge {
    transition: transform 0.3s ease;
  }
  .trust-badge:hover { transform: scale(1.05); }

  /* ── Pulse heart ── */
  @keyframes heartbeat {
    0%, 100% { transform: scale(1); }
    14%       { transform: scale(1.2); }
    28%       { transform: scale(1); }
    42%       { transform: scale(1.12); }
    70%       { transform: scale(1); }
  }
  .heartbeat { animation: heartbeat 2s ease-in-out infinite; display: inline-block; }

  /* ── Floating particles ── */
  @keyframes floatUp {
    0%   { transform: translateY(0) rotate(0deg); opacity: 1; }
    100% { transform: translateY(-120px) rotate(360deg); opacity: 0; }
  }

  /* ── Reveal ── */
  .reveal { opacity: 0; transform: translateY(28px); transition: opacity .65s ease, transform .65s ease; }
  .reveal.visible { opacity: 1; transform: none; }

  /* ── Currency panel visibility ── */
  .currency-panel { display: none; }
  .currency-panel.active { display: block; }
</style>

<!-- ════════════════════════════════════════════
     HERO
════════════════════════════════════════════ -->
<section class="relative pt-32 pb-28 overflow-hidden bg-gradient-to-br from-navy-900 via-navy-800 to-navy-900">
  <!-- Grid texture -->
  <div class="absolute inset-0 opacity-5 pointer-events-none"
    style="background-image:linear-gradient(rgba(255,255,255,.4) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.4) 1px,transparent 1px);background-size:60px 60px;"></div>
  <!-- Glow blobs -->
  <div class="absolute top-0 right-0 w-[700px] h-[700px] bg-candlelight-500/10 rounded-full blur-3xl translate-x-1/3 -translate-y-1/3 pointer-events-none"></div>
  <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-navy-600/30 rounded-full blur-3xl -translate-x-1/4 translate-y-1/4 pointer-events-none"></div>

  <div class="relative max-w-7xl mx-auto px-6">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">

      <!-- Left: Copy -->
      <div>
        <span class="hero-eye inline-flex items-center gap-2 px-4 py-2 rounded-full bg-candlelight-500/15 border border-candlelight-500/30 text-candlelight-300 text-sm font-semibold mb-6 opacity-0">
          <span class="heartbeat text-candlelight-400">❤</span>
          Make a Difference Today
        </span>
        <h1 class="hero-h1 font-display font-bold text-5xl md:text-6xl lg:text-7xl text-white leading-[1.05] mb-6 opacity-0">
          Light Up a<br/><span class="gold-text">Child's Future</span>
        </h1>
        <p class="hero-p text-xl text-gray-300 leading-relaxed max-w-xl mb-10 opacity-0">
          Every donation — big or small — funds therapy sessions, educational programs, and emotional support for children with Autism, ADHD, and Dyslexia across Nigeria and beyond.
        </p>
        <div class="hero-stats grid grid-cols-3 gap-4 opacity-0">
          <div class="text-center">
            <div class="font-display font-bold text-3xl text-candlelight-400 stat-num" data-target="1200">0</div>
            <div class="text-gray-400 text-xs mt-1">Children Supported</div>
          </div>
          <div class="text-center border-x border-white/10">
            <div class="font-display font-bold text-3xl text-candlelight-400 stat-num" data-target="14">0</div>
            <div class="text-gray-400 text-xs mt-1">States Reached</div>
          </div>
          <div class="text-center">
            <div class="font-display font-bold text-3xl text-candlelight-400 stat-num" data-target="50">0</div>
            <div class="text-gray-400 text-xs mt-1">Expert Staff</div>
          </div>
        </div>
      </div>

      <!-- Right: Floating impact card -->
      <div class="hero-card opacity-0">
        <div class="bg-white/8 backdrop-blur-md border border-white/15 rounded-3xl p-8">
          <!-- Fundraising progress -->
          <div class="mb-6">
            <div class="flex justify-between items-end mb-2">
              <span class="text-white font-bold text-sm">2025 Fundraising Goal</span>
              <span class="text-candlelight-400 font-bold text-sm">68% reached</span>
            </div>
            <div class="w-full h-3 bg-white/10 rounded-full overflow-hidden">
              <div class="progress-bar-inner" style="width:0%" data-width="68%"></div>
            </div>
            <div class="flex justify-between mt-2">
              <span class="text-gray-400 text-xs">₦8.2M raised</span>
              <span class="text-gray-400 text-xs">Goal: ₦12M</span>
            </div>
          </div>
          <!-- Recent donors ticker -->
          <div class="bg-white/5 rounded-2xl p-4 mb-5 border border-white/10">
            <p class="text-gray-400 text-xs font-semibold uppercase tracking-wider mb-3">Recent Supporters</p>
            <div id="donor-ticker" class="space-y-2">
              <!-- JS populated -->
            </div>
          </div>
          <!-- CTA scroll -->
          <a href="#donate-form" class="block text-center w-full py-4 rounded-2xl bg-gradient-to-r from-candlelight-500 to-candlelight-700 text-white font-bold text-lg hover:shadow-xl hover:shadow-candlelight-500/30 hover:-translate-y-0.5 transition-all duration-300">
            Donate Now &darr;
          </a>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ════════════════════════════════════════════
     IMPACT TIERS
════════════════════════════════════════════ -->
<section class="relative py-24 bg-white overflow-hidden">
  <div class="absolute top-0 right-0 w-96 h-96 bg-candlelight-50 rounded-full blur-3xl opacity-70 translate-x-1/2 -translate-y-1/2 pointer-events-none"></div>

  <div class="relative max-w-7xl mx-auto px-6">
    <div class="text-center mb-14 reveal">
      <span class="inline-block text-xs font-bold uppercase tracking-widest text-candlelight-600 mb-3">Your Impact</span>
      <h2 class="font-display font-bold text-4xl md:text-5xl text-navy-900 mb-4">
        See What Your Gift <span class="gold-text">Unlocks</span>
      </h2>
      <p class="text-gray-500 text-lg max-w-2xl mx-auto">Every naira, dollar, or pound goes directly to supporting children with special needs.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
      <?php
      $tiers = [
        ['amount'=>'₦5,000','usd'=>'$5','label'=>'Seed of Hope','icon'=>'fa-seedling','color'=>'bg-green-50 border-green-100','icon_bg'=>'bg-green-100 text-green-600','desc'=>'Provides one therapy session consumables for a child in need.','featured'=>false],
        ['amount'=>'₦15,000','usd'=>'$15','label'=>'Bright Spark','icon'=>'fa-bolt','color'=>'bg-blue-50 border-blue-100','icon_bg'=>'bg-blue-100 text-blue-600','desc'=>'Funds a full week of educational materials for one child.','featured'=>false],
        ['amount'=>'₦50,000','usd'=>'$50','label'=>'Light Bearer','icon'=>'fa-star','color'=>'bg-gradient-to-br from-candlelight-500 to-candlelight-700','icon_bg'=>'bg-white/25 text-white','desc'=>'Sponsors a month of speech therapy sessions for a child.','featured'=>true],
        ['amount'=>'₦150,000','usd'=>'$150','label'=>'Champion','icon'=>'fa-trophy','color'=>'bg-purple-50 border-purple-100','icon_bg'=>'bg-purple-100 text-purple-600','desc'=>'Covers a full quarter of support for one child — therapy, education & care.','featured'=>false],
      ];
      foreach($tiers as $i => $t): ?>
      <div class="tier-card reveal rounded-3xl p-8 border-2 <?= $t['color'] ?> <?= $t['featured'] ? 'border-transparent relative shadow-2xl shadow-candlelight-300' : '' ?>"
           style="transition-delay:<?= $i*0.08 ?>s">
        <?php if($t['featured']): ?>
          <div class="absolute top-4 right-4 px-3 py-1 rounded-full bg-white/25 text-white text-xs font-bold uppercase tracking-wider">Most Popular</div>
        <?php endif; ?>
        <div class="w-14 h-14 rounded-2xl <?= $t['icon_bg'] ?> flex items-center justify-center text-2xl mb-5">
          <i class="fas <?= $t['icon'] ?>"></i>
        </div>
        <div class="font-display font-bold text-3xl mb-1 <?= $t['featured'] ? 'text-white' : 'gold-text' ?>">
          <?= $t['amount'] ?>
        </div>
        <div class="text-sm <?= $t['featured'] ? 'text-white/70' : 'text-gray-400' ?> mb-1">or <?= $t['usd'] ?> USD</div>
        <h3 class="font-bold text-lg mb-3 <?= $t['featured'] ? 'text-white' : 'text-navy-900' ?>">
          <?= $t['label'] ?>
        </h3>
        <p class="text-sm leading-relaxed <?= $t['featured'] ? 'text-white/80' : 'text-gray-500' ?>">
          <?= $t['desc'] ?>
        </p>
        <button
          onclick="selectAmount('<?= $t['amount'] ?>')"
          class="mt-6 w-full py-3 rounded-xl font-bold text-sm transition-all duration-300
            <?= $t['featured']
              ? 'bg-white text-candlelight-700 hover:bg-white/90'
              : 'border-2 border-current text-candlelight-600 hover:bg-candlelight-50' ?>">
          Give <?= $t['amount'] ?>
        </button>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ════════════════════════════════════════════
     DONATE FORM
════════════════════════════════════════════ -->
<section id="donate-form" class="relative py-24 bg-gray-50 overflow-hidden">
  <div class="absolute bottom-0 left-0 w-96 h-96 bg-navy-900/5 rounded-full blur-3xl pointer-events-none"></div>

  <div class="relative max-w-7xl mx-auto px-6">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10 items-start">

      <!-- ── MAIN FORM ── -->
      <div class="lg:col-span-2 reveal">
        <div class="bg-white rounded-3xl shadow-xl border border-gray-100 p-8 md:p-12">

          <div class="mb-8">
            <span class="text-xs font-bold uppercase tracking-widest text-candlelight-600 mb-2 block">Step 1 of 2</span>
            <h2 class="font-display font-bold text-3xl md:text-4xl text-navy-900">
              Choose Your <span class="gold-text">Donation</span>
            </h2>
          </div>

          <!-- Donate Type Tabs -->
          <div class="flex gap-3 mb-8 p-1.5 bg-gray-100 rounded-2xl">
            <button class="donate-tab active flex-1 py-3 rounded-xl font-bold text-sm" id="tab-single" onclick="switchTab('single')">
              <i class="fas fa-gift mr-2"></i> Single Donation
            </button>
            <button class="donate-tab flex-1 py-3 rounded-xl font-bold text-sm text-gray-600" id="tab-sponsor" onclick="switchTab('sponsor')">
              <i class="fas fa-heart mr-2"></i> Sponsor a Heart
            </button>
          </div>

          <!-- ══ SINGLE DONATION PANEL ══ -->
          <div id="panel-single">

            <!-- Frequency -->
            <div class="mb-7">
              <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-3">Donation Frequency</label>
              <div class="flex flex-wrap gap-3">
                <?php foreach(['One Time','Monthly','Quarterly','Annually'] as $f): ?>
                <button class="freq-pill px-5 py-2.5 rounded-full border-2 border-gray-200 text-gray-700 font-semibold text-sm <?= $f==='One Time'?'selected':'' ?>"
                  onclick="selectFreq(this, '<?= $f ?>')">
                  <?= $f ?>
                </button>
                <?php endforeach; ?>
              </div>
            </div>

            <!-- Currency -->
            <div class="mb-7">
              <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-3">Currency</label>
              <div class="flex flex-wrap gap-2">
                <?php
                $currencies = [
                  ['code'=>'NGN','symbol'=>'₦','label'=>'Naira'],
                  ['code'=>'USD','symbol'=>'$','label'=>'USD'],
                  ['code'=>'GBP','symbol'=>'£','label'=>'GBP'],
                  ['code'=>'EUR','symbol'=>'€','label'=>'Euro'],
                ];
                foreach($currencies as $c): ?>
                <button class="currency-tab px-4 py-2 rounded-xl border-2 border-gray-200 text-gray-700 font-bold text-sm <?= $c['code']==='NGN'?'selected':'' ?>"
                  onclick="selectCurrency('<?= $c['code'] ?>','<?= $c['symbol'] ?>')">
                  <?= $c['symbol'] ?> <?= $c['label'] ?>
                </button>
                <?php endforeach; ?>
              </div>
            </div>

            <!-- Amount pills -->
            <div class="mb-7">
              <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-3">Select Amount</label>
              <div id="amount-pills" class="flex flex-wrap gap-3">
                <!-- Populated by JS based on currency -->
              </div>
            </div>

            <!-- Custom amount -->
            <div class="mb-8">
              <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-3">Or Enter Custom Amount</label>
              <div class="custom-amount-wrap">
                <span class="currency-symbol" id="currency-symbol">₦</span>
                <input type="number" id="custom-amount" class="form-input" placeholder="Enter amount" min="1" onchange="onCustomAmount()" oninput="onCustomAmount()">
              </div>
            </div>

            <!-- Donor info -->
            <div class="border-t border-gray-100 pt-8 mb-8">
              <span class="text-xs font-bold uppercase tracking-widest text-gray-500 mb-5 block">Your Information <span class="text-gray-300">(optional — for receipt)</span></span>
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                <div>
                  <label class="block text-xs font-semibold text-gray-600 mb-1.5">First Name</label>
                  <input type="text" class="form-input" placeholder="Amara" id="donor-firstname">
                </div>
                <div>
                  <label class="block text-xs font-semibold text-gray-600 mb-1.5">Last Name</label>
                  <input type="text" class="form-input" placeholder="Okafor" id="donor-lastname">
                </div>
              </div>
              <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Email Address</label>
                <input type="email" class="form-input" placeholder="you@example.com" id="donor-email">
              </div>

              <!-- Anonymous toggle -->
              <label class="flex items-center gap-3 mt-4 cursor-pointer group">
                <div class="relative">
                  <input type="checkbox" id="anon-check" class="sr-only">
                  <div class="w-11 h-6 bg-gray-200 rounded-full transition-colors duration-200 peer-checked:bg-candlelight-500" id="anon-track"></div>
                  <div class="absolute top-0.5 left-0.5 w-5 h-5 bg-white rounded-full shadow transition-transform duration-200" id="anon-thumb"></div>
                </div>
                <span class="text-sm text-gray-600 font-medium group-hover:text-gray-800">Donate anonymously</span>
              </label>
            </div>

            <!-- Payment Method Selection -->
            <div class="mb-8">
              <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-4">Choose Payment Method</label>
              <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

                <div class="payment-card border-2 border-gray-200 rounded-2xl p-5 text-center selected" onclick="selectPayment(this,'paypal')">
                  <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center mx-auto mb-3">
                    <i class="fab fa-paypal text-blue-600 text-xl"></i>
                  </div>
                  <div class="font-bold text-gray-800 text-sm">PayPal</div>
                  <div class="text-xs text-gray-400 mt-0.5">Secure & instant</div>
                </div>

                <div class="payment-card border-2 border-gray-200 rounded-2xl p-5 text-center" onclick="selectPayment(this,'bank')">
                  <div class="w-10 h-10 rounded-xl bg-candlelight-50 flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-university text-candlelight-600 text-xl"></i>
                  </div>
                  <div class="font-bold text-gray-800 text-sm">Bank Transfer</div>
                  <div class="text-xs text-gray-400 mt-0.5">All currencies</div>
                </div>

                <div class="payment-card border-2 border-gray-200 rounded-2xl p-5 text-center" onclick="selectPayment(this,'other')">
                  <div class="w-10 h-10 rounded-xl bg-green-50 flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-mobile-alt text-green-600 text-xl"></i>
                  </div>
                  <div class="font-bold text-gray-800 text-sm">Mobile / Other</div>
                  <div class="text-xs text-gray-400 mt-0.5">Contact us</div>
                </div>

              </div>
            </div>

            <!-- Proceed button -->
            <a id="paypal-btn" href="https://paypal.com/us/fundraiser/charity/5461778" target="_blank"
               class="block w-full text-center py-5 rounded-2xl bg-gradient-to-r from-candlelight-500 to-candlelight-700 text-white font-bold text-lg shadow-lg shadow-candlelight-500/25 hover:shadow-xl hover:shadow-candlelight-500/35 hover:-translate-y-0.5 transition-all duration-300">
              <i class="fab fa-paypal mr-2"></i>
              Continue to PayPal
            </a>

          </div><!-- /panel-single -->

          <!-- ══ SPONSOR A HEART PANEL ══ -->
          <div id="panel-sponsor" class="hidden">
            <div class="bg-gradient-to-br from-navy-900 to-navy-800 rounded-2xl p-8 mb-6 text-white relative overflow-hidden">
              <div class="absolute top-0 right-0 w-40 h-40 bg-candlelight-500/10 rounded-full blur-2xl pointer-events-none"></div>
              <div class="relative">
                <div class="text-4xl mb-4">❤️</div>
                <h3 class="font-display font-bold text-2xl mb-3">Sponsor a Special Heart</h3>
                <p class="text-gray-300 leading-relaxed text-sm">
                  Choose the exceptionality, age range, and support interval that resonates with you. Your sponsorship provides essential resources and creates a personal connection between you and the child — a bond that brings joy, hope, and a brighter future.
                </p>
              </div>
            </div>

            <!-- Exceptionality -->
            <div class="mb-6">
              <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-3">Child's Exceptionality</label>
              <div class="grid grid-cols-3 gap-3">
                <?php
                $exceptions = [
                  ['label'=>'Autism','icon'=>'fa-puzzle-piece'],
                  ['label'=>'ADHD','icon'=>'fa-bolt'],
                  ['label'=>'Dyslexia','icon'=>'fa-book-open'],
                ];
                foreach($exceptions as $ex): ?>
                <button class="sponsor-select-btn p-4 rounded-2xl border-2 border-gray-200 hover:border-candlelight-400 transition-all text-center" onclick="selectSponsor(this)">
                  <i class="fas <?= $ex['icon'] ?> text-candlelight-500 text-xl mb-2 block"></i>
                  <span class="font-bold text-sm text-gray-700"><?= $ex['label'] ?></span>
                </button>
                <?php endforeach; ?>
              </div>
            </div>

            <!-- Age range -->
            <div class="mb-6">
              <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-3">Age Range</label>
              <div class="flex flex-wrap gap-3">
                <?php foreach(['3–6 years','7–12 years','13–17 years','18+ years'] as $age): ?>
                <button class="sponsor-age-btn px-4 py-2.5 rounded-full border-2 border-gray-200 text-gray-700 font-semibold text-sm hover:border-candlelight-400 transition-all" onclick="selectSponsorAge(this)">
                  <?= $age ?>
                </button>
                <?php endforeach; ?>
              </div>
            </div>

            <!-- Interval -->
            <div class="mb-8">
              <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-3">Support Interval</label>
              <div class="flex flex-wrap gap-3">
                <?php foreach(['Monthly','Quarterly','Annually'] as $si): ?>
                <button class="freq-pill px-5 py-2.5 rounded-full border-2 border-gray-200 text-gray-700 font-semibold text-sm hover:border-navy-400 transition-all" onclick="selectFreq(this,'<?= $si ?>')">
                  <?= $si ?>
                </button>
                <?php endforeach; ?>
              </div>
            </div>

            <a href="contact.php" class="block w-full text-center py-5 rounded-2xl bg-gradient-to-r from-candlelight-500 to-candlelight-700 text-white font-bold text-lg shadow-lg shadow-candlelight-500/25 hover:shadow-xl hover:shadow-candlelight-500/35 hover:-translate-y-0.5 transition-all duration-300">
              <i class="fas fa-heart mr-2"></i>
              Enquire About Sponsoring a Heart
            </a>
          </div><!-- /panel-sponsor -->

        </div>
      </div>

      <!-- ── SIDEBAR ── -->
      <div class="space-y-6 reveal" style="transition-delay:.15s">

        <!-- Summary box -->
        <div class="bg-gradient-to-br from-navy-900 to-navy-800 rounded-2xl p-7 text-white border border-navy-700 sticky top-28">
          <h3 class="font-display font-bold text-lg mb-5 flex items-center gap-2">
            <i class="fas fa-receipt text-candlelight-400"></i> Donation Summary
          </h3>
          <div class="space-y-3 mb-6">
            <div class="flex justify-between text-sm">
              <span class="text-gray-400">Amount</span>
              <span class="font-bold text-white" id="summary-amount">₦0</span>
            </div>
            <div class="flex justify-between text-sm">
              <span class="text-gray-400">Frequency</span>
              <span class="font-bold text-white" id="summary-freq">One Time</span>
            </div>
            <div class="flex justify-between text-sm">
              <span class="text-gray-400">Currency</span>
              <span class="font-bold text-white" id="summary-currency">Naira (₦)</span>
            </div>
          </div>
          <div class="border-t border-white/10 pt-4 mb-6">
            <div class="flex justify-between">
              <span class="text-gray-300 font-semibold">Total</span>
              <span class="font-display font-bold text-xl text-candlelight-400" id="summary-total">₦0</span>
            </div>
          </div>
          <div class="flex items-start gap-3 bg-candlelight-500/10 rounded-xl p-4 border border-candlelight-500/20">
            <i class="fas fa-shield-alt text-candlelight-400 mt-0.5 flex-shrink-0"></i>
            <p class="text-xs text-gray-300 leading-relaxed">100% of your gift goes directly to children's programs. Secure payment processing.</p>
          </div>
        </div>

        <!-- Trust badges -->
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
          <h4 class="font-bold text-gray-700 text-sm mb-4 flex items-center gap-2">
            <span class="w-5 h-1 rounded-full bg-gradient-to-r from-candlelight-500 to-candlelight-700"></span>
            Why Trust Us
          </h4>
          <div class="space-y-3">
            <?php
            $badges = [
              ['icon'=>'fa-shield-alt','text'=>'Registered non-profit organisation'],
              ['icon'=>'fa-hand-holding-heart','text'=>'100% of donations fund programs'],
              ['icon'=>'fa-file-invoice','text'=>'Donation receipts provided'],
              ['icon'=>'fa-globe','text'=>'Operating across 14 Nigerian states'],
            ];
            foreach($badges as $b): ?>
            <div class="trust-badge flex items-center gap-3">
              <div class="w-8 h-8 rounded-lg bg-candlelight-100 text-candlelight-700 flex items-center justify-center text-sm flex-shrink-0">
                <i class="fas <?= $b['icon'] ?>"></i>
              </div>
              <span class="text-gray-600 text-sm"><?= $b['text'] ?></span>
            </div>
            <?php endforeach; ?>
          </div>
        </div>

      </div><!-- /sidebar -->

    </div>
  </div>
</section>

<!-- ════════════════════════════════════════════
     BANK DETAILS
════════════════════════════════════════════ -->
<section class="relative py-24 bg-white overflow-hidden">
  <div class="max-w-7xl mx-auto px-6">

    <div class="text-center mb-14 reveal">
      <span class="inline-block text-xs font-bold uppercase tracking-widest text-candlelight-600 mb-3">Bank Transfer</span>
      <h2 class="font-display font-bold text-4xl md:text-5xl text-navy-900 mb-4">
        Direct Bank <span class="gold-text">Deposit</span>
      </h2>
      <p class="text-gray-500 text-lg max-w-2xl mx-auto">Transfer directly to our verified accounts in any currency. All transactions are securely processed.</p>
    </div>

    <!-- Currency switcher -->
    <div class="flex justify-center gap-3 mb-10 flex-wrap reveal">
      <?php
      $bankCurrencies = [
        ['code'=>'NGN','label'=>'₦ Naira','active'=>true],
        ['code'=>'USD','label'=>'$ USD','active'=>false],
        ['code'=>'GBP','label'=>'£ GBP','active'=>false],
        ['code'=>'EUR','label'=>'€ Euro','active'=>false],
        ['code'=>'PAYPAL','label'=>'PayPal','active'=>false],
      ];
      foreach($bankCurrencies as $bc): ?>
      <button class="bank-tab px-6 py-3 rounded-full border-2 font-bold text-sm transition-all duration-200 <?= $bc['active'] ? 'border-navy-900 bg-navy-900 text-white' : 'border-gray-200 text-gray-600 hover:border-navy-400' ?>"
        onclick="showBank('<?= $bc['code'] ?>')">
        <?= $bc['label'] ?>
      </button>
      <?php endforeach; ?>
    </div>

    <!-- Bank panels -->
    <div class="max-w-3xl mx-auto">

      <!-- NGN -->
      <div class="bank-panel active reveal" id="bank-NGN">
        <div class="bg-gradient-to-br from-gray-50 to-white rounded-3xl border border-gray-200 shadow-lg overflow-hidden">
          <div class="bg-gradient-to-r from-navy-900 to-navy-800 px-8 py-5 flex items-center gap-4">
            <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center text-white">
              <i class="fas fa-university"></i>
            </div>
            <div>
              <div class="text-white font-bold">Zenith Bank</div>
              <div class="text-gray-400 text-xs">Nigerian Naira (₦) Account</div>
            </div>
          </div>
          <div class="px-8 py-6 space-y-1">
            <div class="bank-row">
              <span class="text-gray-500 text-sm">Account Name</span>
              <div class="flex items-center gap-2">
                <span class="font-bold text-navy-900 text-sm">Candlelight Foundation For Children With Special Needs</span>
              </div>
            </div>
            <div class="bank-row">
              <span class="text-gray-500 text-sm">Bank Name</span>
              <div class="flex items-center gap-2">
                <span class="font-bold text-navy-900 text-sm">Zenith Bank</span>
                <button class="copy-btn" onclick="copyText(this,'Zenith Bank')">Copy</button>
              </div>
            </div>
            <div class="bank-row">
              <span class="text-gray-500 text-sm">Contact Foundation</span>
              <div class="flex items-center gap-2">
                <span class="font-bold text-navy-900 text-sm">info@candlelightspecialneeds.org</span>
                <button class="copy-btn" onclick="copyText(this,'info@candlelightspecialneeds.org')">Copy</button>
              </div>
            </div>
          </div>
          <div class="px-8 pb-6">
            <div class="bg-candlelight-50 border border-candlelight-200 rounded-xl p-4 text-sm text-candlelight-800">
              <i class="fas fa-info-circle mr-2"></i>
              For the full account number, please contact us at <strong>info@candlelightspecialneeds.org</strong> or WhatsApp <strong>+234 704 532 0659</strong>
            </div>
          </div>
        </div>
      </div>

      <!-- USD -->
      <div class="bank-panel hidden" id="bank-USD">
        <div class="bg-gradient-to-br from-gray-50 to-white rounded-3xl border border-gray-200 shadow-lg overflow-hidden">
          <div class="bg-gradient-to-r from-blue-900 to-blue-800 px-8 py-5 flex items-center gap-4">
            <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center text-white text-lg font-bold">$</div>
            <div>
              <div class="text-white font-bold">American Express National Bank</div>
              <div class="text-gray-300 text-xs">USD ($) Account</div>
            </div>
          </div>
          <div class="px-8 py-6 space-y-1">
            <div class="bank-row">
              <span class="text-gray-500 text-sm">Bank Name</span>
              <div class="flex items-center gap-2">
                <span class="font-bold text-navy-900 text-sm">American Express National Bank</span>
                <button class="copy-btn" onclick="copyText(this,'American Express National Bank')">Copy</button>
              </div>
            </div>
            <div class="bank-row">
              <span class="text-gray-500 text-sm">Address</span>
              <span class="font-bold text-navy-900 text-sm">Salt Lake City, UT P.O. Box 30381</span>
            </div>
            <div class="bank-row">
              <span class="text-gray-500 text-sm">ACH Routing</span>
              <div class="flex items-center gap-2">
                <span class="font-mono font-bold text-navy-900 text-sm tracking-wide">124303243</span>
                <button class="copy-btn" onclick="copyText(this,'124303243')">Copy</button>
              </div>
            </div>
            <div class="bank-row">
              <span class="text-gray-500 text-sm">Wire Routing</span>
              <div class="flex items-center gap-2">
                <span class="font-mono font-bold text-navy-900 text-sm tracking-wide">124303243</span>
                <button class="copy-btn" onclick="copyText(this,'124303243')">Copy</button>
              </div>
            </div>
            <div class="bank-row">
              <span class="text-gray-500 text-sm">Account No.</span>
              <div class="flex items-center gap-2">
                <span class="font-mono font-bold text-navy-900 text-sm tracking-wide">400116295207</span>
                <button class="copy-btn" onclick="copyText(this,'400116295207')">Copy</button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- GBP -->
      <div class="bank-panel hidden" id="bank-GBP">
        <div class="bg-gradient-to-br from-gray-50 to-white rounded-3xl border border-gray-200 shadow-lg overflow-hidden">
          <div class="bg-gradient-to-r from-indigo-900 to-indigo-800 px-8 py-5 flex items-center gap-4">
            <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center text-white text-lg font-bold">£</div>
            <div>
              <div class="text-white font-bold">Citibank N.A. London</div>
              <div class="text-gray-300 text-xs">GBP (£) Account</div>
            </div>
          </div>
          <div class="px-8 py-6 space-y-1">
            <div class="bank-row">
              <span class="text-gray-500 text-sm">Bank</span>
              <div class="flex items-center gap-2">
                <span class="font-bold text-navy-900 text-sm">Citibank N.A. London</span>
                <button class="copy-btn" onclick="copyText(this,'Citibank N.A. London')">Copy</button>
              </div>
            </div>
            <div class="bank-row">
              <span class="text-gray-500 text-sm">SWIFT Code</span>
              <div class="flex items-center gap-2">
                <span class="font-mono font-bold text-navy-900 text-sm tracking-widest">CITIGB2L</span>
                <button class="copy-btn" onclick="copyText(this,'CITIGB2L')">Copy</button>
              </div>
            </div>
            <div class="bank-row">
              <span class="text-gray-500 text-sm">IBAN</span>
              <div class="flex items-center gap-2">
                <span class="font-mono font-bold text-navy-900 text-sm tracking-widest">GB22CITI18500805527945</span>
                <button class="copy-btn" onclick="copyText(this,'GB22CITI18500805527945')">Copy</button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- EUR -->
      <div class="bank-panel hidden" id="bank-EUR">
        <div class="bg-gradient-to-br from-gray-50 to-white rounded-3xl border border-gray-200 shadow-lg overflow-hidden">
          <div class="bg-gradient-to-r from-yellow-700 to-yellow-800 px-8 py-5 flex items-center gap-4">
            <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center text-white text-lg font-bold">€</div>
            <div>
              <div class="text-white font-bold">Citibank N.A. London</div>
              <div class="text-yellow-200 text-xs">Euro (€) Account</div>
            </div>
          </div>
          <div class="px-8 py-6 space-y-1">
            <div class="bank-row">
              <span class="text-gray-500 text-sm">Bank</span>
              <div class="flex items-center gap-2">
                <span class="font-bold text-navy-900 text-sm">Citibank N.A. London</span>
                <button class="copy-btn" onclick="copyText(this,'Citibank N.A. London')">Copy</button>
              </div>
            </div>
            <div class="bank-row">
              <span class="text-gray-500 text-sm">SWIFT Code</span>
              <div class="flex items-center gap-2">
                <span class="font-mono font-bold text-navy-900 text-sm tracking-widest">CITIGB2L</span>
                <button class="copy-btn" onclick="copyText(this,'CITIGB2L')">Copy</button>
              </div>
            </div>
            <div class="bank-row">
              <span class="text-gray-500 text-sm">IBAN</span>
              <div class="flex items-center gap-2">
                <span class="font-mono font-bold text-navy-900 text-sm tracking-widest">GB87CITI18500808663076</span>
                <button class="copy-btn" onclick="copyText(this,'GB87CITI18500808663076')">Copy</button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- PayPal -->
      <div class="bank-panel hidden" id="bank-PAYPAL">
        <div class="bg-gradient-to-br from-gray-50 to-white rounded-3xl border border-gray-200 shadow-lg overflow-hidden text-center p-12">
          <div class="w-20 h-20 rounded-full bg-blue-100 flex items-center justify-center mx-auto mb-5">
            <i class="fab fa-paypal text-blue-600 text-4xl"></i>
          </div>
          <h3 class="font-display font-bold text-2xl text-navy-900 mb-3">Donate via PayPal</h3>
          <p class="text-gray-500 mb-8 max-w-sm mx-auto">Pay directly into our verified PayPal Giving Fund account — fast, secure, and available worldwide.</p>
          <a href="https://paypal.com/us/fundraiser/charity/5461778" target="_blank"
             class="inline-flex items-center gap-3 px-10 py-4 rounded-full bg-blue-600 text-white font-bold text-lg hover:bg-blue-700 hover:-translate-y-0.5 transition-all duration-300 shadow-lg">
            <i class="fab fa-paypal"></i>
            Donate with PayPal
          </a>
        </div>
      </div>

    </div><!-- /max-w-3xl -->

    <!-- After transfer info -->
    <div class="max-w-3xl mx-auto mt-8 reveal">
      <div class="bg-navy-50 border border-navy-100 rounded-2xl p-6 flex items-start gap-4">
        <div class="w-10 h-10 rounded-xl bg-navy-900 text-white flex items-center justify-center flex-shrink-0">
          <i class="fas fa-envelope"></i>
        </div>
        <div>
          <p class="font-bold text-navy-900 mb-1">After your transfer</p>
          <p class="text-gray-600 text-sm leading-relaxed">
            Please send your transfer receipt to <a href="mailto:info@candlelightspecialneeds.org" class="text-candlelight-600 font-semibold hover:underline">info@candlelightspecialneeds.org</a> or WhatsApp <a href="https://api.whatsapp.com/send?phone=+2347045320659" class="text-candlelight-600 font-semibold hover:underline">+234 704 532 0659</a> so we can send your tax receipt and update our records.
          </p>
        </div>
      </div>
    </div>

  </div>
</section>

<!-- ════════════════════════════════════════════
     STORIES / TESTIMONIALS
════════════════════════════════════════════ -->
<section class="relative py-24 bg-gradient-to-br from-navy-900 to-navy-800 overflow-hidden">
  <div class="absolute inset-0 opacity-5 pointer-events-none"
    style="background-image:radial-gradient(circle,rgba(255,255,255,.4) 1px,transparent 1px);background-size:30px 30px;"></div>
  <div class="absolute top-0 right-0 w-96 h-96 bg-candlelight-500/10 rounded-full blur-3xl translate-x-1/2 -translate-y-1/2 pointer-events-none"></div>

  <div class="relative max-w-7xl mx-auto px-6">
    <div class="text-center mb-14 reveal">
      <span class="inline-block text-xs font-bold uppercase tracking-widest text-candlelight-400 mb-3">Real Impact</span>
      <h2 class="font-display font-bold text-4xl md:text-5xl text-white mb-4">
        Your Gift Changes <span class="gold-text">Lives</span>
      </h2>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <?php
      $stories = [
        ['quote'=>'Thanks to the therapy sessions funded by donors, my son now communicates in full sentences. Two years ago, he was completely non-verbal.','name'=>'Blessing O.','role'=>'Parent, Lagos','icon'=>'fa-quote-left'],
        ['quote'=>'The Candlelight Foundation gave my daughter a chance at a normal education. Their specialist teachers have transformed her confidence completely.','name'=>'Chukwuemeka A.','role'=>'Parent, Abuja','icon'=>'fa-quote-left'],
        ['quote'=>'Donor support allowed us to travel from Sokoto for assessments. We finally have answers and a plan. Every donor is a hero to us.','name'=>'Hauwa M.','role'=>'Caregiver, Sokoto','icon'=>'fa-quote-left'],
      ];
      foreach($stories as $i => $s): ?>
      <div class="reveal bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-8 hover:bg-white/10 transition-all duration-300"
           style="transition-delay:<?= $i*0.1 ?>s">
        <i class="fas fa-quote-left text-candlelight-500 text-2xl mb-4 block"></i>
        <p class="text-gray-300 leading-relaxed text-sm mb-6 italic">"<?= $s['quote'] ?>"</p>
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-full bg-candlelight-500/20 flex items-center justify-center text-candlelight-400 font-bold text-sm">
            <?= strtoupper(substr($s['name'],0,1)) ?>
          </div>
          <div>
            <div class="font-bold text-white text-sm"><?= $s['name'] ?></div>
            <div class="text-gray-400 text-xs"><?= $s['role'] ?></div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ════════════════════════════════════════════
     FINAL CTA
════════════════════════════════════════════ -->
<section class="relative py-28 overflow-hidden">
  <div class="absolute inset-0 bg-gradient-to-br from-candlelight-500 via-candlelight-600 to-candlelight-700"></div>
  <div class="absolute inset-0 opacity-10"
    style="background-image:url('data:image/svg+xml,%3Csvg viewBox=\'0 0 256 256\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cfilter id=\'n\'%3E%3CfeTurbulence type=\'fractalNoise\' baseFrequency=\'0.9\' numOctaves=\'4\' stitchTiles=\'stitch\'/%3E%3C/filter%3E%3Crect width=\'100%25\' height=\'100%25\' filter=\'url(%23n)\' opacity=\'1\'/%3E%3C/svg%3E');"></div>

  <div class="relative max-w-4xl mx-auto px-6 text-center reveal">
    <div class="text-6xl mb-6">
      <span class="heartbeat">❤️</span>
    </div>
    <h2 class="font-display font-bold text-4xl md:text-6xl text-navy-900 mb-6 leading-tight">
      Every Child Deserves<br/>to Shine Brightly
    </h2>
    <p class="text-navy-800/80 text-xl max-w-2xl mx-auto mb-12">
      Join thousands of supporters lighting the way for children with special needs. Your gift — any amount — creates real, lasting change.
    </p>
    <div class="flex flex-wrap justify-center gap-4">
      <a href="#donate-form"
         class="inline-flex items-center gap-2 px-10 py-5 rounded-full bg-navy-900 text-white font-bold text-lg hover:bg-navy-800 transition-all duration-300 shadow-xl">
        <i class="fas fa-heart"></i> Donate Now
      </a>
      <a href="contact.php"
         class="inline-flex items-center gap-2 px-10 py-5 rounded-full border-2 border-navy-900 text-navy-900 font-bold text-lg hover:bg-navy-900 hover:text-white transition-all duration-300">
        <i class="fas fa-comments"></i> Talk to Us First
      </a>
    </div>
  </div>
</section>

<!-- ════════════════════════════════════════════
     SCRIPTS
════════════════════════════════════════════ -->
<script>
  /* ────────────────────────────────
     Reveal on scroll
  ──────────────────────────────── */
  const revObs = new IntersectionObserver(entries => {
    entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); revObs.unobserve(e.target); } });
  }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });
  document.querySelectorAll('.reveal').forEach(el => revObs.observe(el));

  /* ────────────────────────────────
     Hero entrance
  ──────────────────────────────── */
  document.addEventListener('DOMContentLoaded', () => {
    const seq = [['.hero-eye',0],['.hero-h1',140],['.hero-p',280],['.hero-stats',420],['.hero-card',560]];
    seq.forEach(([sel, d]) => {
      const els = document.querySelectorAll(sel);
      els.forEach(el => {
        el.style.transition = 'opacity .85s cubic-bezier(0.22,1,0.36,1), transform .85s cubic-bezier(0.22,1,0.36,1)';
        el.style.transform  = 'translateY(22px)';
        setTimeout(() => { el.style.transform = 'translateY(0)'; el.style.opacity = '1'; }, d);
      });
    });

    // Animate stat counters
    setTimeout(() => animateCounters(), 600);

    // Progress bar
    setTimeout(() => {
      document.querySelectorAll('.progress-bar-inner').forEach(bar => {
        bar.style.width = bar.dataset.width;
      });
    }, 900);

    // Donor ticker
    populateTicker();

    // Default amounts
    updateAmountPills('NGN','₦');
  });

  /* ────────────────────────────────
     Stat counters
  ──────────────────────────────── */
  function animateCounters() {
    document.querySelectorAll('.stat-num[data-target]').forEach(el => {
      const target = parseInt(el.dataset.target);
      const suffix = target >= 1000 ? '+' : '+';
      let current  = 0;
      const step   = target / 60;
      const timer  = setInterval(() => {
        current += step;
        if (current >= target) { current = target; clearInterval(timer); }
        el.textContent = Math.floor(current).toLocaleString() + suffix;
      }, 20);
    });
  }

  /* ────────────────────────────────
     Donor ticker
  ──────────────────────────────── */
  const donors = [
    { name: 'Adaeze O.', amount: '₦10,000', time: '2 min ago' },
    { name: 'Anonymous', amount: '$25',      time: '8 min ago' },
    { name: 'Emeka J.',  amount: '₦50,000', time: '15 min ago' },
    { name: 'Sarah M.',  amount: '£20',     time: '1 hr ago' },
    { name: 'Fatima K.', amount: '₦5,000',  time: '2 hr ago' },
  ];
  let donorIdx = 0;
  function populateTicker() {
    const ticker = document.getElementById('donor-ticker');
    if (!ticker) return;
    ticker.innerHTML = '';
    [0,1,2].forEach(i => {
      const d = donors[(donorIdx + i) % donors.length];
      const row = document.createElement('div');
      row.className = 'flex items-center justify-between';
      row.innerHTML = `
        <div class="flex items-center gap-2">
          <div class="w-6 h-6 rounded-full bg-candlelight-500/30 text-candlelight-300 text-xs font-bold flex items-center justify-center">${d.name[0]}</div>
          <span class="text-white text-xs font-semibold">${d.name}</span>
        </div>
        <div class="text-right">
          <div class="text-candlelight-400 text-xs font-bold">${d.amount}</div>
          <div class="text-gray-500 text-xs">${d.time}</div>
        </div>`;
      ticker.appendChild(row);
    });
    donorIdx = (donorIdx + 1) % donors.length;
  }
  setInterval(populateTicker, 4000);

  /* ────────────────────────────────
     Amount pills data
  ──────────────────────────────── */
  const amountSets = {
    NGN: ['₦2,000','₦5,000','₦10,000','₦25,000','₦50,000','₦100,000'],
    USD: ['$5','$10','$25','$50','$100','$250'],
    GBP: ['£5','£10','£20','£50','£100','£250'],
    EUR: ['€5','€10','€20','€50','€100','€250'],
  };
  let currentSymbol = '₦';
  let currentCurrency = 'NGN';
  let selectedAmount = '';
  let selectedFreq   = 'One Time';
  let selectedCurrencyLabel = 'Naira (₦)';

  function updateAmountPills(currency, symbol) {
    const container = document.getElementById('amount-pills');
    if (!container) return;
    container.innerHTML = '';
    (amountSets[currency] || amountSets['NGN']).forEach(amt => {
      const btn = document.createElement('button');
      btn.className = 'amount-pill px-5 py-3 rounded-xl border-2 border-gray-200 text-gray-700 font-bold text-sm';
      btn.textContent = amt;
      btn.onclick = () => {
        document.querySelectorAll('.amount-pill').forEach(p => p.classList.remove('selected'));
        btn.classList.add('selected');
        selectedAmount = amt;
        document.getElementById('custom-amount').value = '';
        updateSummary();
      };
      container.appendChild(btn);
    });
  }

  /* ────────────────────────────────
     Currency selection
  ──────────────────────────────── */
  function selectCurrency(code, symbol) {
    document.querySelectorAll('.currency-tab').forEach(t => t.classList.remove('selected'));
    event.currentTarget.classList.add('selected');
    currentSymbol   = symbol;
    currentCurrency = code;
    document.getElementById('currency-symbol').textContent = symbol;
    const labels = {NGN:'Naira (₦)',USD:'USD ($)',GBP:'GBP (£)',EUR:'Euro (€)'};
    selectedCurrencyLabel = labels[code] || code;
    selectedAmount = '';
    updateAmountPills(code, symbol);
    updateSummary();
    document.getElementById('summary-currency').textContent = selectedCurrencyLabel;
  }

  /* ────────────────────────────────
     Frequency selection
  ──────────────────────────────── */
  function selectFreq(btn, freq) {
    btn.closest('.flex').querySelectorAll('.freq-pill').forEach(p => p.classList.remove('selected'));
    btn.classList.add('selected');
    selectedFreq = freq;
    document.getElementById('summary-freq').textContent = freq;
    updateSummary();
  }

  /* ────────────────────────────────
     Custom amount
  ──────────────────────────────── */
  function onCustomAmount() {
    document.querySelectorAll('.amount-pill').forEach(p => p.classList.remove('selected'));
    const val = document.getElementById('custom-amount').value;
    selectedAmount = val ? currentSymbol + parseFloat(val).toLocaleString() : '';
    updateSummary();
  }

  /* ────────────────────────────────
     Summary panel
  ──────────────────────────────── */
  function updateSummary() {
    document.getElementById('summary-amount').textContent   = selectedAmount || '—';
    document.getElementById('summary-total').textContent    = selectedAmount || '—';
    document.getElementById('summary-freq').textContent     = selectedFreq;
    document.getElementById('summary-currency').textContent = selectedCurrencyLabel;
  }

  /* ────────────────────────────────
     Select amount from tier cards
  ──────────────────────────────── */
  function selectAmount(amount) {
    document.getElementById('donate-form').scrollIntoView({ behavior: 'smooth' });
    setTimeout(() => {
      // find matching pill or set custom
      let found = false;
      document.querySelectorAll('.amount-pill').forEach(p => {
        if (p.textContent === amount) { p.click(); found = true; }
      });
    }, 600);
  }

  /* ────────────────────────────────
     Payment method
  ──────────────────────────────── */
  function selectPayment(card, method) {
    document.querySelectorAll('.payment-card').forEach(c => c.classList.remove('selected'));
    card.classList.add('selected');
    const btn = document.getElementById('paypal-btn');
    if (method === 'paypal') {
      btn.innerHTML = '<i class="fab fa-paypal mr-2"></i> Continue to PayPal';
      btn.href = 'https://paypal.com/us/fundraiser/charity/5461778';
    } else if (method === 'bank') {
      btn.innerHTML = '<i class="fas fa-university mr-2"></i> View Bank Details Below';
      btn.href = '#bank-NGN';
    } else {
      btn.innerHTML = '<i class="fas fa-envelope mr-2"></i> Contact Us to Arrange';
      btn.href = 'contact.php';
    }
  }

  /* ────────────────────────────────
     Donate tabs (Single / Sponsor)
  ──────────────────────────────── */
  function switchTab(tab) {
    document.getElementById('panel-single').classList.toggle('hidden', tab !== 'single');
    document.getElementById('panel-sponsor').classList.toggle('hidden', tab !== 'sponsor');
    document.getElementById('tab-single').classList.toggle('active', tab === 'single');
    document.getElementById('tab-sponsor').classList.toggle('active', tab === 'sponsor');
    if (tab === 'single') {
      document.getElementById('tab-single').classList.add('active');
      document.getElementById('tab-sponsor').classList.remove('active');
      document.getElementById('tab-sponsor').classList.add('text-gray-600');
    } else {
      document.getElementById('tab-sponsor').classList.add('active');
      document.getElementById('tab-sponsor').classList.remove('text-gray-600');
      document.getElementById('tab-single').classList.remove('active');
    }
  }

  /* ────────────────────────────────
     Sponsor selectors
  ──────────────────────────────── */
  function selectSponsor(btn) {
    btn.closest('.grid').querySelectorAll('.sponsor-select-btn').forEach(b => {
      b.classList.remove('border-candlelight-400','bg-candlelight-50');
    });
    btn.classList.add('border-candlelight-400','bg-candlelight-50');
  }
  function selectSponsorAge(btn) {
    btn.closest('.flex').querySelectorAll('.sponsor-age-btn').forEach(b => {
      b.classList.remove('border-candlelight-400','bg-candlelight-50','text-candlelight-700');
    });
    btn.classList.add('border-candlelight-400','bg-candlelight-50','text-candlelight-700');
  }

  /* ────────────────────────────────
     Bank panel switcher
  ──────────────────────────────── */
  function showBank(code) {
    document.querySelectorAll('.bank-panel').forEach(p => p.classList.add('hidden'));
    document.querySelectorAll('.bank-tab').forEach(t => {
      t.classList.remove('bg-navy-900','text-white','border-navy-900');
      t.classList.add('border-gray-200','text-gray-600');
    });
    const panel = document.getElementById('bank-' + code);
    if (panel) panel.classList.remove('hidden');
    event.currentTarget.classList.add('bg-navy-900','text-white','border-navy-900');
    event.currentTarget.classList.remove('border-gray-200','text-gray-600');
  }

  /* ────────────────────────────────
     Copy to clipboard
  ──────────────────────────────── */
  function copyText(btn, text) {
    navigator.clipboard.writeText(text).then(() => {
      btn.textContent = 'Copied!';
      btn.classList.add('copied');
      setTimeout(() => { btn.textContent = 'Copy'; btn.classList.remove('copied'); }, 2000);
    }).catch(() => {
      btn.textContent = 'Copy failed';
      setTimeout(() => { btn.textContent = 'Copy'; }, 2000);
    });
  }

  /* ────────────────────────────────
     Anonymous toggle
  ──────────────────────────────── */
  document.getElementById('anon-check')?.addEventListener('change', function() {
    const track = document.getElementById('anon-track');
    const thumb = document.getElementById('anon-thumb');
    if (this.checked) {
      track.style.background = 'var(--cl-gold)';
      thumb.style.transform  = 'translateX(20px)';
    } else {
      track.style.background = '#E5E7EB';
      thumb.style.transform  = 'translateX(0)';
    }
  });
</script>


<?php include './includes/footer.php'; ?>