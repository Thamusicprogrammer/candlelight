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

  /* ── Role cards ── */
  .role-card {
    transition: transform 0.4s cubic-bezier(0.22,1,0.36,1), box-shadow 0.4s ease;
    cursor: pointer;
  }
  .role-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 32px 64px -16px rgba(26,35,126,.2);
  }

  /* ── Benefit cards ── */
  .benefit-card {
    transition: transform 0.35s ease, box-shadow 0.35s ease;
  }
  .benefit-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 24px 48px -8px rgba(26,35,126,.15);
  }

  /* ── Form inputs ── */
  .form-input, .form-select, .form-textarea {
    width: 100%;
    padding: 0.875rem 1.125rem;
    border: 2px solid #E5E7EB;
    border-radius: 1rem;
    font-size: 0.9375rem;
    color: #1e293b;
    background: #fff;
    transition: border-color .25s, box-shadow .25s, background .25s;
    outline: none;
    font-family: inherit;
    appearance: none;
    -webkit-appearance: none;
  }
  .form-input::placeholder, .form-textarea::placeholder { color: #9CA3AF; }
  .form-input:focus, .form-select:focus, .form-textarea:focus {
    border-color: var(--cl-gold);
    box-shadow: 0 0 0 4px rgba(255,167,38,.12);
    background: #FFFBF5;
  }
  .form-input.error, .form-select.error, .form-textarea.error {
    border-color: #EF4444;
    box-shadow: 0 0 0 4px rgba(239,68,68,.1);
  }

  /* Custom select arrow */
  .form-select {
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20' fill='%239CA3AF'%3E%3Cpath fill-rule='evenodd' d='M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z' clip-rule='evenodd'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 1rem center;
    background-size: 1.25rem;
    padding-right: 2.5rem;
    cursor: pointer;
  }

  .form-group label {
    display: block;
    font-size: 0.8125rem;
    font-weight: 700;
    color: #374151;
    margin-bottom: 0.5rem;
    letter-spacing: 0.025em;
    text-transform: uppercase;
  }
  .form-group .error-msg {
    font-size: 0.75rem;
    color: #EF4444;
    margin-top: 0.375rem;
    display: none;
  }
  .form-group.has-error .error-msg { display: block; }

  /* ── Submit button ── */
  .btn-submit {
    background: linear-gradient(135deg, var(--cl-gold) 0%, var(--cl-gold-d) 100%);
    color: white;
    font-weight: 700;
    padding: 1rem 2.5rem;
    border-radius: 9999px;
    border: none;
    cursor: pointer;
    font-size: 1rem;
    font-family: inherit;
    transition: transform 0.3s ease, box-shadow 0.3s ease, opacity 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 0.625rem;
    box-shadow: 0 8px 24px rgba(255,167,38,.35);
  }
  .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 14px 32px rgba(255,167,38,.45); }
  .btn-submit:active { transform: translateY(0); }
  .btn-submit:disabled { opacity: .65; cursor: not-allowed; transform: none; }

  /* ── Success modal ── */
  #success-overlay {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(15,23,42,.7);
    backdrop-filter: blur(6px);
    z-index: 999;
    align-items: center;
    justify-content: center;
  }
  #success-overlay.show { display: flex; }

  /* ── Stat counter ── */
  .stat-num { font-variant-numeric: tabular-nums; }

  /* ── Pulse heart ── */
  @keyframes heartbeat {
    0%, 100% { transform: scale(1); }
    14%       { transform: scale(1.2); }
    28%       { transform: scale(1); }
    42%       { transform: scale(1.12); }
    70%       { transform: scale(1); }
  }
  .heartbeat { animation: heartbeat 2s ease-in-out infinite; display: inline-block; }

  /* ── Reveal ── */
  .reveal { opacity: 0; transform: translateY(28px); transition: opacity .65s ease, transform .65s ease; }
  .reveal.visible { opacity: 1; transform: none; }

  /* ── Time commitment pills ── */
  .time-pill {
    transition: all 0.25s ease;
    cursor: pointer;
  }
  .time-pill.selected {
    background: var(--cl-navy);
    color: white;
    border-color: transparent;
  }

  /* ── Skill checkboxes (custom) ── */
  .skill-check {
    appearance: none;
    -webkit-appearance: none;
    width: 1.25rem;
    height: 1.25rem;
    border: 2px solid #D1D5DB;
    border-radius: 0.375rem;
    cursor: pointer;
    transition: all 0.2s ease;
    position: relative;
    flex-shrink: 0;
  }
  .skill-check:checked {
    background: linear-gradient(135deg, var(--cl-gold), var(--cl-gold-d));
    border-color: var(--cl-gold);
  }
  .skill-check:checked::after {
    content: '✓';
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    color: white;
    font-size: 0.875rem;
    font-weight: 700;
  }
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

      <!-- Left -->
      <div>
        <span class="hero-eye inline-flex items-center gap-2 px-4 py-2 rounded-full bg-candlelight-500/15 border border-candlelight-500/30 text-candlelight-300 text-sm font-semibold mb-6 opacity-0">
          <span class="heartbeat">🤝</span>
          Join Our Mission
        </span>
        <h1 class="hero-h1 font-display font-bold text-5xl md:text-6xl lg:text-7xl text-white leading-[1.05] mb-6 opacity-0">
          Volunteer &<br/><span class="gold-text">Transform Lives</span>
        </h1>
        <p class="hero-p text-xl text-gray-300 leading-relaxed max-w-xl mb-10 opacity-0">
          Whether you have a few hours a month or want to commit long-term, your time and talents make a real difference for children with special needs and their families.
        </p>
        <div class="hero-stats grid grid-cols-3 gap-4 opacity-0">
          <div class="text-center">
            <div class="font-display font-bold text-3xl text-candlelight-400 stat-num" data-target="150">0</div>
            <div class="text-gray-400 text-xs mt-1">Active Volunteers</div>
          </div>
          <div class="text-center border-x border-white/10">
            <div class="font-display font-bold text-3xl text-candlelight-400 stat-num" data-target="12">0</div>
            <div class="text-gray-400 text-xs mt-1">Volunteer Roles</div>
          </div>
          <div class="text-center">
            <div class="font-display font-bold text-3xl text-candlelight-400 stat-num" data-target="4800">0</div>
            <div class="text-gray-400 text-xs mt-1">Hours in 2024</div>
          </div>
        </div>
      </div>

      <!-- Right: testimonial card -->
      <div class="hero-card opacity-0">
        <div class="bg-white/8 backdrop-blur-md border border-white/15 rounded-3xl p-8">
          <i class="fas fa-quote-left text-candlelight-500 text-2xl mb-4 block"></i>
          <p class="text-gray-300 leading-relaxed mb-6 italic">
            "Volunteering with Candlelight has been the most rewarding experience of my life. Seeing the children make progress every week reminds me why this work matters."
          </p>
          <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-full bg-candlelight-500/20 flex items-center justify-center text-candlelight-400 font-bold">
              A
            </div>
            <div>
              <div class="font-bold text-white">Amara Okonkwo</div>
              <div class="text-gray-400 text-sm">Volunteer Tutor, Lagos</div>
            </div>
          </div>
          <div class="mt-6 pt-6 border-t border-white/10">
            <a href="#volunteer-form" class="block text-center w-full py-4 rounded-2xl bg-gradient-to-r from-candlelight-500 to-candlelight-700 text-white font-bold hover:shadow-xl hover:shadow-candlelight-500/30 hover:-translate-y-0.5 transition-all duration-300">
              Apply to Volunteer &darr;
            </a>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ════════════════════════════════════════════
     VOLUNTEER ROLES
════════════════════════════════════════════ -->
<section class="relative py-24 bg-white overflow-hidden">
  <div class="absolute top-0 right-0 w-96 h-96 bg-candlelight-50 rounded-full blur-3xl opacity-70 translate-x-1/2 -translate-y-1/2 pointer-events-none"></div>

  <div class="relative max-w-7xl mx-auto px-6">
    <div class="text-center mb-14 reveal">
      <span class="inline-block text-xs font-bold uppercase tracking-widest text-candlelight-600 mb-3">Ways to Help</span>
      <h2 class="font-display font-bold text-4xl md:text-5xl text-navy-900 mb-4">
        Find Your <span class="gold-text">Perfect Role</span>
      </h2>
      <p class="text-gray-500 text-lg max-w-2xl mx-auto">We have opportunities for every skill set, schedule, and interest — from hands-on work with children to behind-the-scenes support.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <?php
      $roles = [
        ['title'=>'Therapy Assistant','icon'=>'fa-hands-helping','color'=>'bg-blue-50 border-blue-100','icon_bg'=>'bg-blue-100 text-blue-600','desc'=>'Support our therapists during ABA, speech, or OT sessions. Help with activities and provide one-on-one attention to children.','time'=>'4-8 hrs/week'],
        ['title'=>'Educational Tutor','icon'=>'fa-chalkboard-teacher','color'=>'bg-green-50 border-green-100','icon_bg'=>'bg-green-100 text-green-600','desc'=>'Assist with literacy, numeracy, or specialized learning programs. Work with children individually or in small groups.','time'=>'3-6 hrs/week'],
        ['title'=>'Event Support','icon'=>'fa-calendar-alt','color'=>'bg-purple-50 border-purple-100','icon_bg'=>'bg-purple-100 text-purple-600','desc'=>'Help organize and run awareness campaigns, fundraisers, and community events across Nigeria.','time'=>'Flexible / Event-based'],
        ['title'=>'Administrative Support','icon'=>'fa-laptop','color'=>'bg-amber-50 border-amber-100','icon_bg'=>'bg-amber-100 text-amber-600','desc'=>'Assist with data entry, scheduling, donor communications, or social media management — work remotely.','time'=>'2-5 hrs/week'],
        ['title'=>'Parent Mentor','icon'=>'fa-user-friends','color'=>'bg-pink-50 border-pink-100','icon_bg'=>'bg-pink-100 text-pink-600','desc'=>'Share your experience as a parent or caregiver to support families who are new to the special needs journey.','time'=>'2-4 hrs/week'],
        ['title'=>'Fundraising Ambassador','icon'=>'fa-bullhorn','color'=>'bg-indigo-50 border-indigo-100','icon_bg'=>'bg-indigo-100 text-indigo-600','desc'=>'Help spread the word about our mission, recruit donors, and organize local fundraising initiatives.','time'=>'Flexible'],
        ['title'=>'Skills Trainer','icon'=>'fa-tools','color'=>'bg-teal-50 border-teal-100','icon_bg'=>'bg-teal-100 text-teal-600','desc'=>'Teach life skills like cooking, hygiene, or basic tech to older children and young adults with special needs.','time'=>'3-5 hrs/week'],
        ['title'=>'Transport Volunteer','icon'=>'fa-car','color'=>'bg-yellow-50 border-yellow-100','icon_bg'=>'bg-yellow-100 text-yellow-600','desc'=>'Provide safe transportation for children to therapy sessions or events (must have valid license and vehicle).','time'=>'Flexible'],
        ['title'=>'Creative Arts Facilitator','icon'=>'fa-palette','color'=>'bg-rose-50 border-rose-100','icon_bg'=>'bg-rose-100 text-rose-600','desc'=>'Lead art, music, dance, or drama sessions that support sensory development and self-expression.','time'=>'2-4 hrs/week'],
      ];
      foreach($roles as $i => $r): ?>
      <div class="role-card reveal rounded-3xl p-7 border-2 <?= $r['color'] ?>"
           style="transition-delay:<?= $i*0.05 ?>s">
        <div class="w-14 h-14 rounded-2xl <?= $r['icon_bg'] ?> flex items-center justify-center text-2xl mb-5">
          <i class="fas <?= $r['icon'] ?>"></i>
        </div>
        <h3 class="font-display font-bold text-xl text-navy-900 mb-2"><?= $r['title'] ?></h3>
        <p class="text-gray-600 text-sm leading-relaxed mb-4"><?= $r['desc'] ?></p>
        <div class="flex items-center gap-2 text-sm">
          <i class="fas fa-clock text-candlelight-600"></i>
          <span class="text-gray-500 font-semibold"><?= $r['time'] ?></span>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ════════════════════════════════════════════
     WHY VOLUNTEER
════════════════════════════════════════════ -->
<section class="relative py-24 bg-gradient-to-br from-navy-900 to-navy-800 overflow-hidden">
  <div class="absolute inset-0 opacity-5 pointer-events-none"
    style="background-image:radial-gradient(circle,rgba(255,255,255,.4) 1px,transparent 1px);background-size:30px 30px;"></div>
  <div class="absolute top-0 left-0 w-96 h-96 bg-candlelight-500/10 rounded-full blur-3xl -translate-x-1/2 -translate-y-1/2 pointer-events-none"></div>

  <div class="relative max-w-7xl mx-auto px-6">
    <div class="text-center mb-14 reveal">
      <span class="inline-block text-xs font-bold uppercase tracking-widest text-candlelight-400 mb-3">Benefits</span>
      <h2 class="font-display font-bold text-4xl md:text-5xl text-white mb-4">
        What You'll <span class="gold-text">Gain</span>
      </h2>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
      <?php
      $benefits = [
        ['icon'=>'fa-certificate','title'=>'Free Training','desc'=>'Get certified training in special needs support, ABA basics, and child development.'],
        ['icon'=>'fa-users','title'=>'Community','desc'=>'Join a passionate network of volunteers, professionals, and families making a difference.'],
        ['icon'=>'fa-award','title'=>'Recognition','desc'=>'Receive certificates of service, volunteer hours tracking, and references for future opportunities.'],
        ['icon'=>'fa-heart','title'=>'Real Impact','desc'=>'See the direct results of your work as children reach milestones and families find hope.'],
      ];
      foreach($benefits as $i => $b): ?>
      <div class="benefit-card reveal bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-7 text-center hover:bg-white/10 transition-all duration-300"
           style="transition-delay:<?= $i*0.1 ?>s">
        <div class="w-14 h-14 rounded-2xl bg-candlelight-500/20 text-candlelight-400 flex items-center justify-center text-2xl mx-auto mb-5">
          <i class="fas <?= $b['icon'] ?>"></i>
        </div>
        <h3 class="font-bold text-white text-lg mb-2"><?= $b['title'] ?></h3>
        <p class="text-gray-400 text-sm leading-relaxed"><?= $b['desc'] ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ════════════════════════════════════════════
     VOLUNTEER APPLICATION FORM
════════════════════════════════════════════ -->
<section id="volunteer-form" class="relative py-24 bg-gray-50">
  <div class="max-w-5xl mx-auto px-6">

    <div class="text-center mb-12 reveal">
      <span class="inline-block text-xs font-bold uppercase tracking-widest text-candlelight-600 mb-3">Join Us</span>
      <h2 class="font-display font-bold text-4xl md:text-5xl text-navy-900 mb-4">
        Become a <span class="gold-text">Volunteer</span>
      </h2>
      <p class="text-gray-500 text-lg max-w-2xl mx-auto">Fill out the form below and our volunteer coordinator will get in touch within 48 hours to discuss next steps.</p>
    </div>

    <div class="reveal bg-white rounded-3xl shadow-xl border border-gray-100 p-8 md:p-12">

      <form id="volunteer-form-el" novalidate>

        <!-- Name row -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-5">
          <div class="form-group" id="fg-firstname">
            <label for="firstname">First Name <span class="text-red-500">*</span></label>
            <input type="text" id="firstname" name="firstname" class="form-input" placeholder="e.g. Chinedu">
            <p class="error-msg">Please enter your first name.</p>
          </div>
          <div class="form-group" id="fg-lastname">
            <label for="lastname">Last Name <span class="text-red-500">*</span></label>
            <input type="text" id="lastname" name="lastname" class="form-input" placeholder="e.g. Adeyemi">
            <p class="error-msg">Please enter your last name.</p>
          </div>
        </div>

        <!-- Email + Phone -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-5">
          <div class="form-group" id="fg-email">
            <label for="email">Email Address <span class="text-red-500">*</span></label>
            <input type="email" id="email" name="email" class="form-input" placeholder="you@example.com">
            <p class="error-msg">Please enter a valid email address.</p>
          </div>
          <div class="form-group" id="fg-phone">
            <label for="phone">Phone Number <span class="text-red-500">*</span></label>
            <input type="tel" id="phone" name="phone" class="form-input" placeholder="+234 000 000 0000">
            <p class="error-msg">Please enter your phone number.</p>
          </div>
        </div>

        <!-- Location -->
        <div class="form-group mb-5" id="fg-location">
          <label for="location">Your State / Location <span class="text-red-500">*</span></label>
          <select id="location" name="location" class="form-select">
            <option value="">— Select your state —</option>
            <?php
            $states = ['Abia','Adamawa','Akwa Ibom','Anambra','Bauchi','Bayelsa','Benue','Borno','Cross River','Delta','Ebonyi','Edo','Ekiti','Enugu','Federal Capital Territory','Gombe','Imo','Jigawa','Kaduna','Kano','Katsina','Kebbi','Kogi','Kwara','Lagos','Nasarawa','Niger','Ogun','Ondo','Osun','Oyo','Plateau','Rivers','Sokoto','Taraba','Yobe','Zamfara','International'];
            foreach($states as $s) echo "<option value=\"$s\">$s</option>";
            ?>
          </select>
          <p class="error-msg">Please select your location.</p>
        </div>

        <!-- Time commitment -->
        <div class="mb-6">
          <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-3">Time Commitment <span class="text-red-500">*</span></label>
          <div class="flex flex-wrap gap-3">
            <?php foreach(['A few hours/month','2-5 hours/week','5-10 hours/week','10+ hours/week','Event-based (flexible)'] as $tc): ?>
            <button type="button" class="time-pill px-5 py-2.5 rounded-full border-2 border-gray-200 text-gray-700 font-semibold text-sm"
              onclick="selectTime(this, '<?= $tc ?>')">
              <?= $tc ?>
            </button>
            <?php endforeach; ?>
          </div>
          <input type="hidden" id="time-commitment" name="time-commitment">
          <p class="error-msg text-xs mt-2 hidden" id="time-error">Please select your time commitment.</p>
        </div>

        <!-- Areas of interest -->
        <div class="mb-6">
          <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-3">Areas of Interest <span class="text-gray-400 text-[10px]">(select all that apply)</span></label>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <?php
            $areas = [
              'Therapy Assistance','Educational Tutoring','Event Support','Administrative/Remote Work',
              'Parent Mentoring','Fundraising','Skills Training','Transport','Creative Arts','Other'
            ];
            foreach($areas as $a): ?>
            <label class="flex items-center gap-3 p-3 rounded-xl border border-gray-200 hover:border-candlelight-300 hover:bg-candlelight-50/30 cursor-pointer transition-all">
              <input type="checkbox" class="skill-check" name="areas[]" value="<?= $a ?>">
              <span class="text-sm font-medium text-gray-700"><?= $a ?></span>
            </label>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Skills/Experience -->
        <div class="form-group mb-5">
          <label for="skills">Relevant Skills or Experience</label>
          <textarea id="skills" name="skills" rows="3" class="form-textarea" placeholder="E.g., Special education background, childcare experience, event planning, social media skills..."></textarea>
        </div>

        <!-- Why volunteer -->
        <div class="form-group mb-8" id="fg-why">
          <label for="why">Why do you want to volunteer with us? <span class="text-red-500">*</span></label>
          <textarea id="why" name="why" rows="4" class="form-textarea" placeholder="Tell us what motivates you to join our mission..."></textarea>
          <p class="error-msg">Please share why you want to volunteer (at least 20 characters).</p>
        </div>

        <!-- Submit -->
        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4">
          <button type="submit" class="btn-submit" id="submit-btn">
            <i class="fas fa-paper-plane"></i>
            <span id="submit-text">Submit Application</span>
          </button>
          <p class="text-xs text-gray-400 leading-relaxed max-w-sm">
            By submitting you agree to our
            <a href="privacy-policy.php" class="text-candlelight-600 hover:underline">Privacy Policy</a>.
            We'll contact you within 48 hours.
          </p>
        </div>

      </form>

    </div>
  </div>
</section>

<!-- ════════════════════════════════════════════
     FAQ SECTION
════════════════════════════════════════════ -->
<section class="relative py-20 bg-white">
  <div class="max-w-4xl mx-auto px-6">
    <div class="text-center mb-12 reveal">
      <span class="inline-block text-xs font-bold uppercase tracking-widest text-candlelight-600 mb-3">Common Questions</span>
      <h2 class="font-display font-bold text-3xl md:text-4xl text-navy-900">
        Volunteer <span class="gold-text">FAQs</span>
      </h2>
    </div>

    <div class="space-y-4 reveal">
      <?php
      $faqs = [
        ['q'=>'Do I need prior experience with special needs children?','a'=>'No! We provide comprehensive training to all volunteers. What matters most is your commitment, patience, and willingness to learn.'],
        ['q'=>'What\'s the minimum time commitment?','a'=>'This varies by role. Some positions need a regular weekly commitment, while others (like event support) are flexible. Choose what works for your schedule.'],
        ['q'=>'Can I volunteer remotely?','a'=>'Yes! We have administrative, social media, fundraising, and content creation roles that can be done entirely from home.'],
        ['q'=>'Will I receive a certificate?','a'=>'Absolutely. All volunteers receive a certificate of service, and we track your hours for future reference or school/work requirements.'],
        ['q'=>'What if I\'m under 18?','a'=>'Volunteers aged 16-17 are welcome with parental consent. We have roles suitable for younger volunteers when supervised.'],
        ['q'=>'How do I get started after applying?','a'=>'Our volunteer coordinator will contact you within 48 hours to schedule an interview, provide training details, and match you with the right role.'],
      ];
      foreach($faqs as $f): ?>
      <div class="bg-gray-50 rounded-2xl p-6 border border-gray-100 hover:shadow-md transition-all duration-300">
        <div class="flex items-start gap-4">
          <div class="w-8 h-8 rounded-lg bg-candlelight-100 text-candlelight-700 flex items-center justify-center text-sm flex-shrink-0 font-bold">
            <i class="fas fa-question"></i>
          </div>
          <div>
            <h3 class="font-bold text-navy-900 mb-2"><?= $f['q'] ?></h3>
            <p class="text-gray-600 text-sm leading-relaxed"><?= $f['a'] ?></p>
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
      <span class="heartbeat">🤝</span>
    </div>
    <h2 class="font-display font-bold text-4xl md:text-6xl text-navy-900 mb-6 leading-tight">
      Your Time Can<br/>Change Everything
    </h2>
    <p class="text-navy-800/80 text-xl max-w-2xl mx-auto mb-12">
      Join 150+ volunteers making a difference every day. Whether you have two hours or twenty, there's a place for you.
    </p>
    <div class="flex flex-wrap justify-center gap-4">
      <a href="#volunteer-form"
         class="inline-flex items-center gap-2 px-10 py-5 rounded-full bg-navy-900 text-white font-bold text-lg hover:bg-navy-800 transition-all duration-300 shadow-xl">
        <i class="fas fa-hand-paper"></i> Apply Now
      </a>
      <a href="contact.php"
         class="inline-flex items-center gap-2 px-10 py-5 rounded-full border-2 border-navy-900 text-navy-900 font-bold text-lg hover:bg-navy-900 hover:text-white transition-all duration-300">
        <i class="fas fa-comments"></i> Ask Questions First
      </a>
    </div>
  </div>
</section>

<!-- ════════════════════════════════════════════
     SUCCESS MODAL
════════════════════════════════════════════ -->
<div id="success-overlay" role="dialog" aria-modal="true">
  <div class="bg-white rounded-3xl p-12 max-w-md w-full mx-4 text-center shadow-2xl">
    <div class="w-20 h-20 rounded-full bg-green-100 flex items-center justify-center mx-auto mb-6">
      <i class="fas fa-check text-green-500 text-3xl"></i>
    </div>
    <h3 class="font-display font-bold text-2xl text-navy-900 mb-3">Application Submitted!</h3>
    <p class="text-gray-500 leading-relaxed mb-8">
      Thank you for applying to volunteer! Our team will review your application and get back to you within <strong>48 hours</strong>. We're excited to have you join us.
    </p>
    <div class="flex flex-col sm:flex-row gap-3 justify-center">
      <button onclick="closeSuccess()"
         class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-candlelight-500 text-white font-bold hover:bg-candlelight-600 transition-all">
        Perfect, Thanks!
      </button>
      <a href="what-we-offer.php"
         class="inline-flex items-center gap-2 px-6 py-3 rounded-full border-2 border-gray-200 text-gray-700 font-bold hover:border-gray-400 transition-all">
        Learn About Our Programs
      </a>
    </div>
  </div>
</div>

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
  });

  /* ────────────────────────────────
     Stat counters
  ──────────────────────────────── */
  function animateCounters() {
    document.querySelectorAll('.stat-num[data-target]').forEach(el => {
      const target = parseInt(el.dataset.target);
      let current  = 0;
      const step   = target / 60;
      const timer  = setInterval(() => {
        current += step;
        if (current >= target) { current = target; clearInterval(timer); }
        el.textContent = Math.floor(current).toLocaleString() + (target >= 100 ? '+' : '');
      }, 20);
    });
  }

  /* ────────────────────────────────
     Time commitment selection
  ──────────────────────────────── */
  let selectedTime = '';
  function selectTime(btn, time) {
    document.querySelectorAll('.time-pill').forEach(p => p.classList.remove('selected'));
    btn.classList.add('selected');
    selectedTime = time;
    document.getElementById('time-commitment').value = time;
    document.getElementById('time-error').classList.add('hidden');
  }

  /* ────────────────────────────────
     Form validation
  ──────────────────────────────── */
  function validateField(id, rule) {
    const el  = document.getElementById(id);
    const fg  = document.getElementById('fg-' + id);
    if (!el || !fg) return true;
    const ok = rule(el.value.trim());
    el.classList.toggle('error', !ok);
    fg.classList.toggle('has-error', !ok);
    return ok;
  }

  function validateAll() {
    const r1 = validateField('firstname', v => v.length > 0);
    const r2 = validateField('lastname',  v => v.length > 0);
    const r3 = validateField('email',     v => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v));
    const r4 = validateField('phone',     v => v.length > 0);
    const r5 = validateField('location',  v => v.length > 0);
    const r6 = validateField('why',       v => v.length >= 20);

    // Time commitment
    const timeOk = selectedTime.length > 0;
    document.getElementById('time-error').classList.toggle('hidden', timeOk);

    return r1 && r2 && r3 && r4 && r5 && r6 && timeOk;
  }

  // Real-time validation on blur
  ['firstname','lastname','email','phone','location','why'].forEach(id => {
    const el = document.getElementById(id);
    if (!el) return;
    el.addEventListener('blur', () => {
      if (id === 'email')   validateField(id, v => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v));
      else if (id === 'why') validateField(id, v => v.length >= 20);
      else                  validateField(id, v => v.length > 0);
    });
    el.addEventListener('input', () => {
      el.classList.remove('error');
      document.getElementById('fg-' + id)?.classList.remove('has-error');
    });
  });

  /* ────────────────────────────────
     Form submit
  ──────────────────────────────── */
  document.getElementById('volunteer-form-el').addEventListener('submit', function(e) {
    e.preventDefault();
    if (!validateAll()) {
      const firstErr = this.querySelector('.error');
      if (firstErr) firstErr.scrollIntoView({ behavior: 'smooth', block: 'center' });
      return;
    }

    // Simulate sending
    const btn  = document.getElementById('submit-btn');
    const text = document.getElementById('submit-text');
    btn.disabled = true;
    text.textContent = 'Submitting...';
    btn.querySelector('i').className = 'fas fa-spinner fa-spin';

    setTimeout(() => {
      btn.disabled = false;
      text.textContent = 'Submit Application';
      btn.querySelector('i').className = 'fas fa-paper-plane';
      this.reset();
      selectedTime = '';
      document.querySelectorAll('.time-pill').forEach(p => p.classList.remove('selected'));
      document.getElementById('success-overlay').classList.add('show');
    }, 1800);
  });

  function closeSuccess() {
    document.getElementById('success-overlay').classList.remove('show');
  }

  document.getElementById('success-overlay').addEventListener('click', function(e) {
    if (e.target === this) closeSuccess();
  });

  document.addEventListener('keydown', e => { if (e.key === 'Escape') closeSuccess(); });
</script>



<?php include './includes/footer.php'; ?>