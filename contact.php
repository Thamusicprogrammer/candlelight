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

  /* ── Contact info cards ── */
  .info-card {
    transition: transform 0.35s cubic-bezier(0.22,1,0.36,1), box-shadow 0.35s ease;
  }
  .info-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 24px 48px -8px rgba(26,35,126,.18);
  }

  /* ── Form inputs ── */
  .form-input, .form-select, .form-textarea {
    width: 100%;
    padding: 0.875rem 1.125rem;
    border: 2px solid #E5E7EB;
    border-radius: 1rem;
    font-size: 0.9375rem;
    color: #1e293b;
    background: #ffffff;
    transition: border-color 0.25s ease, box-shadow 0.25s ease, background 0.25s ease;
    outline: none;
    font-family: inherit;
    appearance: none;
    -webkit-appearance: none;
  }
  .form-input::placeholder,
  .form-textarea::placeholder { color: #9CA3AF; }
  .form-input:focus,
  .form-select:focus,
  .form-textarea:focus {
    border-color: var(--cl-gold);
    box-shadow: 0 0 0 4px rgba(255,167,38,.12);
    background: #FFFBF5;
  }
  .form-input.error,
  .form-select.error,
  .form-textarea.error {
    border-color: #EF4444;
    box-shadow: 0 0 0 4px rgba(239,68,68,.1);
  }

  /* custom select arrow */
  .form-select {
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20' fill='%239CA3AF'%3E%3Cpath fill-rule='evenodd' d='M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z' clip-rule='evenodd'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 1rem center;
    background-size: 1.25rem;
    padding-right: 2.5rem;
    cursor: pointer;
  }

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

  /* ── Floating label style for form groups ── */
  .form-group label {
    display: block;
    font-size: 0.8125rem;
    font-weight: 700;
    color: #374151;
    margin-bottom: 0.5rem;
    letter-spacing: 0.025em;
    text-transform: uppercase;
  }
  .form-group .helper { font-size: 0.75rem; color: #9CA3AF; margin-top: 0.375rem; }
  .form-group .error-msg { font-size: 0.75rem; color: #EF4444; margin-top: 0.375rem; display: none; }
  .form-group.has-error .error-msg { display: block; }

  /* ── Success overlay ── */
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

  /* ── Map embed ── */
  .map-container { position: relative; overflow: hidden; border-radius: 1.5rem; }
  .map-container iframe { display: block; }

  /* ── WhatsApp pulse ── */
  @keyframes waPulse {
    0%, 100% { box-shadow: 0 0 0 0 rgba(37,211,102,.5); }
    50%       { box-shadow: 0 0 0 14px rgba(37,211,102,0); }
  }
  .wa-btn { animation: waPulse 2.5s ease-in-out infinite; }

  /* ── Reveal ── */
  .reveal { opacity: 0; transform: translateY(28px); transition: opacity .65s ease, transform .65s ease; }
  .reveal.visible { opacity: 1; transform: none; }
</style>

<!-- ════════════════════════════
     HERO
════════════════════════════ -->
<section class="relative pt-32 pb-24 overflow-hidden bg-gradient-to-br from-navy-900 via-navy-800 to-navy-900">
  <!-- BG grid -->
  <div class="absolute inset-0 opacity-5 pointer-events-none"
    style="background-image:linear-gradient(rgba(255,255,255,.4) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.4) 1px,transparent 1px);background-size:60px 60px;"></div>
  <div class="absolute top-0 right-0 w-[700px] h-[700px] bg-candlelight-500/10 rounded-full blur-3xl translate-x-1/3 -translate-y-1/3 pointer-events-none"></div>
  <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-navy-600/30 rounded-full blur-3xl -translate-x-1/4 translate-y-1/4 pointer-events-none"></div>

  <div class="relative max-w-7xl mx-auto px-6 text-center">
    <span class="hero-eye inline-flex items-center gap-2 px-4 py-2 rounded-full bg-candlelight-500/15 border border-candlelight-500/30 text-candlelight-300 text-sm font-semibold mb-6 opacity-0">
      <span class="w-2 h-2 rounded-full bg-candlelight-400 animate-pulse"></span>
      We're Here to Help
    </span>
    <h1 class="hero-h1 font-display font-bold text-5xl md:text-7xl text-white leading-[1.05] mb-5 opacity-0">
      Get in <span class="gold-text">Touch</span>
    </h1>
    <p class="hero-p text-xl text-gray-300 max-w-2xl mx-auto opacity-0">
      Have a question, need support, or want to refer a child? Our team responds within 24 hours — we'd love to hear from you.
    </p>
  </div>
</section>

<!-- ════════════════════════════
     CONTACT INFO CARDS
════════════════════════════ -->
<section class="relative -mt-10 z-10 max-w-7xl mx-auto px-6 mb-4">
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">

    <!-- Email -->
    <a href="mailto:info@candlelightspecialneeds.org"
       class="info-card reveal bg-white rounded-2xl p-7 shadow-lg border border-gray-100 flex flex-col gap-4">
      <div class="w-13 h-13 w-14 h-14 rounded-xl bg-gradient-to-br from-candlelight-500 to-candlelight-700 flex items-center justify-center text-white text-xl shadow-md shadow-candlelight-500/25">
        <i class="fas fa-envelope"></i>
      </div>
      <div>
        <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-1">Email Us</p>
        <p class="font-bold text-navy-900 text-sm leading-snug">info@candlelightspecialneeds.org</p>
      </div>
      <div class="mt-auto flex items-center gap-1 text-candlelight-600 text-xs font-bold">
        Send Email <i class="fas fa-arrow-right text-xs"></i>
      </div>
    </a>

    <!-- Nigeria Phone -->
    <a href="tel:+2347045320659"
       class="info-card reveal bg-white rounded-2xl p-7 shadow-lg border border-gray-100 flex flex-col gap-4" style="transition-delay:.08s">
      <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-navy-700 to-navy-900 flex items-center justify-center text-white text-xl shadow-md shadow-navy-900/25">
        <i class="fas fa-phone-alt"></i>
      </div>
      <div>
        <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-1">Nigeria Office</p>
        <p class="font-bold text-navy-900 text-sm">+234 704 532 0659</p>
        <p class="text-xs text-gray-500 mt-1">8B Fola Osibo Rd, Lekki Phase 1, Lagos</p>
      </div>
      <div class="mt-auto flex items-center gap-1 text-navy-600 text-xs font-bold">
        Call Now <i class="fas fa-arrow-right text-xs"></i>
      </div>
    </a>

    <!-- USA Phone -->
    <a href="tel:+13072209397"
       class="info-card reveal bg-white rounded-2xl p-7 shadow-lg border border-gray-100 flex flex-col gap-4" style="transition-delay:.16s">
      <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-candlelight-400 to-candlelight-600 flex items-center justify-center text-white text-xl shadow-md shadow-candlelight-500/25">
        <i class="fas fa-globe-americas"></i>
      </div>
      <div>
        <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-1">USA Office</p>
        <p class="font-bold text-navy-900 text-sm">+1 307 220 9397</p>
        <p class="text-xs text-gray-500 mt-1">1603 Capitol Ave Ste 415, Cheyenne, WY</p>
      </div>
      <div class="mt-auto flex items-center gap-1 text-candlelight-600 text-xs font-bold">
        Call Now <i class="fas fa-arrow-right text-xs"></i>
      </div>
    </a>

    <!-- WhatsApp -->
    <a href="https://api.whatsapp.com/send?phone=+2347045320659&text=Hello%20Candlelight%20Foundation%20For%20Children%20With%20Special%20Needs"
       target="_blank"
       class="info-card reveal bg-gradient-to-br from-green-500 to-green-600 rounded-2xl p-7 shadow-lg flex flex-col gap-4" style="transition-delay:.24s">
      <div class="w-14 h-14 rounded-xl bg-white/20 flex items-center justify-center text-white text-xl">
        <i class="fab fa-whatsapp text-2xl"></i>
      </div>
      <div>
        <p class="text-xs font-bold uppercase tracking-widest text-green-100 mb-1">WhatsApp</p>
        <p class="font-bold text-white text-sm">Chat With Us</p>
        <p class="text-xs text-green-100 mt-1">Instant messaging support available</p>
      </div>
      <div class="mt-auto flex items-center gap-1 text-white text-xs font-bold">
        Open WhatsApp <i class="fas fa-arrow-right text-xs"></i>
      </div>
    </a>

  </div>
</section>

<!-- ════════════════════════════
     CONTACT FORM + MAP
════════════════════════════ -->
<section class="relative py-20 bg-white">
  <div class="max-w-7xl mx-auto px-6">

    <div class="grid grid-cols-1 lg:grid-cols-5 gap-12 items-start">

      <!-- ── FORM ── -->
      <div class="lg:col-span-3 reveal">
        <div class="bg-white rounded-3xl border border-gray-100 shadow-xl p-8 md:p-12">

          <!-- Header -->
          <div class="mb-8">
            <span class="inline-block text-xs font-bold uppercase tracking-widest text-candlelight-600 mb-2">Send a Message</span>
            <h2 class="font-display font-bold text-3xl md:text-4xl text-navy-900 mb-2">
              How Can We <span class="gold-text">Help You?</span>
            </h2>
            <p class="text-gray-500">All fields marked <span class="text-red-500 font-bold">*</span> are required. We'll get back to you within 24 hours.</p>
          </div>

          <form id="contact-form" novalidate>

            <!-- Name row -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-5">
              <div class="form-group" id="fg-firstname">
                <label for="firstname">First Name <span class="text-red-500">*</span></label>
                <input type="text" id="firstname" name="firstname" class="form-input" placeholder="e.g. Amara">
                <p class="error-msg">Please enter your first name.</p>
              </div>
              <div class="form-group" id="fg-lastname">
                <label for="lastname">Last Name <span class="text-red-500">*</span></label>
                <input type="text" id="lastname" name="lastname" class="form-input" placeholder="e.g. Okafor">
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
                <label for="phone">Phone Number</label>
                <input type="tel" id="phone" name="phone" class="form-input" placeholder="+234 000 000 0000">
                <p class="helper">Optional — for faster response</p>
              </div>
            </div>

            <!-- Location -->
            <div class="form-group mb-5" id="fg-location">
              <label for="location">Your State / Location <span class="text-red-500">*</span></label>
              <select id="location" name="location" class="form-select">
                <option value="">— Select your state —</option>
                <optgroup label="Nigeria">
                  <?php
                  $states = ['Abia','Adamawa','Akwa Ibom','Anambra','Bauchi','Bayelsa','Benue','Borno','Cross River','Delta','Ebonyi','Edo','Ekiti','Enugu','Federal Capital Territory','Gombe','Imo','Jigawa','Kaduna','Kano','Katsina','Kebbi','Kogi','Kwara','Lagos','Nasarawa','Niger','Ogun','Ondo','Osun','Oyo','Plateau','Rivers','Sokoto','Taraba','Yobe','Zamfara'];
                  foreach($states as $s) echo "<option value=\"$s\">$s</option>";
                  ?>
                </optgroup>
                <optgroup label="International">
                  <option value="USA">United States</option>
                  <option value="UK">United Kingdom</option>
                  <option value="Canada">Canada</option>
                  <option value="Other">Other Country</option>
                </optgroup>
              </select>
              <p class="error-msg">Please select your location.</p>
            </div>

            <!-- Interest -->
            <div class="form-group mb-5" id="fg-interest">
              <label for="interest">I'm Interested In <span class="text-red-500">*</span></label>
              <select id="interest" name="interest" class="form-select">
                <option value="">— Select a service —</option>
                <option value="Parent & Caregiver Training">Parent & Caregiver Training</option>
                <option value="Mental Health Counselling">Mental Health Counselling</option>
                <option value="Health & Wellness Coaching">Health & Wellness Coaching</option>
                <option value="Specialized Therapy">Specialized Therapy (ABA, Speech, OT, etc.)</option>
                <option value="Specialized Education Programs">Specialized Education Programs</option>
                <option value="Enrollment / Referral">Enrollment / Child Referral</option>
                <option value="Volunteering">Volunteering Opportunities</option>
                <option value="Partnership">Partnership / Collaboration</option>
                <option value="Donation">Donation Enquiry</option>
                <option value="Others">Others</option>
              </select>
              <p class="error-msg">Please select your area of interest.</p>
            </div>

            <!-- Message -->
            <div class="form-group mb-8" id="fg-message">
              <label for="message">Your Message <span class="text-red-500">*</span></label>
              <textarea id="message" name="message" rows="5" class="form-textarea" placeholder="Tell us about your child, your situation, or what you'd like to discuss..."></textarea>
              <p class="error-msg">Please write a message (at least 20 characters).</p>
            </div>

            <!-- How did you hear -->
            <div class="form-group mb-8">
              <label for="source">How did you hear about us?</label>
              <select id="source" name="source" class="form-select">
                <option value="">— Select one —</option>
                <option value="Social Media">Social Media</option>
                <option value="Google Search">Google Search</option>
                <option value="Friend / Family">Friend or Family Referral</option>
                <option value="Hospital / Doctor">Hospital or Doctor</option>
                <option value="Event">Event or Campaign</option>
                <option value="Other">Other</option>
              </select>
            </div>

            <!-- Submit row -->
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4">
              <button type="submit" class="btn-submit" id="submit-btn">
                <i class="fas fa-paper-plane"></i>
                <span id="submit-text">Send Message</span>
              </button>
              <p class="text-xs text-gray-400 leading-relaxed max-w-xs">
                By submitting this form you agree to our
                <a href="privacy-policy.php" class="text-candlelight-600 hover:underline">Privacy Policy</a>.
                Your data is safe with us.
              </p>
            </div>

          </form>
        </div>
      </div>

      <!-- ── SIDEBAR ── -->
      <div class="lg:col-span-2 space-y-6 reveal" style="transition-delay:.15s">

        <!-- Enroll CTA -->
        <div class="bg-gradient-to-br from-navy-900 to-navy-800 rounded-2xl p-8 relative overflow-hidden border border-navy-700">
          <div class="absolute top-0 right-0 w-40 h-40 bg-candlelight-500/10 rounded-full blur-2xl pointer-events-none"></div>
          <div class="relative">
            <div class="w-12 h-12 rounded-xl bg-candlelight-500/20 text-candlelight-400 flex items-center justify-center text-xl mb-5">
              <i class="fas fa-clipboard-list"></i>
            </div>
            <h3 class="font-display font-bold text-white text-xl mb-3">Ready to Enroll?</h3>
            <p class="text-gray-400 text-sm leading-relaxed mb-6">
              Interested in our counseling or therapy services? Fill out our quick online form and our team will be in touch shortly.
            </p>
            <a href="https://forms.office.com/r/NxP9ZKEhPM" target="_blank"
               class="inline-flex items-center gap-2 w-full justify-center px-6 py-3.5 rounded-full bg-gradient-to-r from-candlelight-500 to-candlelight-700 text-white font-bold hover:shadow-lg hover:shadow-candlelight-500/30 hover:-translate-y-0.5 transition-all duration-300">
              <i class="fas fa-external-link-alt text-sm"></i>
              Enroll via Online Form
            </a>
          </div>
        </div>

        <!-- Office hours -->
        <div class="bg-white rounded-2xl p-8 border border-gray-100 shadow-sm">
          <h3 class="font-display font-bold text-navy-900 text-lg mb-5 flex items-center gap-2">
            <span class="w-6 h-1 rounded-full bg-gradient-to-r from-candlelight-500 to-candlelight-700"></span>
            Office Hours
          </h3>
          <div class="space-y-3">
            <?php
            $hours = [
              ['day' => 'Monday – Friday', 'time' => '8:00 AM – 5:00 PM'],
              ['day' => 'Saturday',        'time' => '9:00 AM – 2:00 PM'],
              ['day' => 'Sunday',          'time' => 'Closed'],
            ];
            foreach($hours as $h): ?>
            <div class="flex items-center justify-between py-2 border-b border-gray-100 last:border-0">
              <span class="text-sm font-semibold text-gray-700"><?= $h['day'] ?></span>
              <span class="text-sm font-bold <?= $h['time'] === 'Closed' ? 'text-red-400' : 'text-candlelight-600' ?>">
                <?= $h['time'] ?>
              </span>
            </div>
            <?php endforeach; ?>
          </div>
          <div class="mt-4 flex items-center gap-2 p-3 rounded-xl bg-green-50 border border-green-100">
            <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse flex-shrink-0"></span>
            <span class="text-xs font-semibold text-green-700">WhatsApp available 24/7 for urgent enquiries</span>
          </div>
        </div>

        <!-- Social links -->
        <div class="bg-gray-50 rounded-2xl p-8 border border-gray-100">
          <h3 class="font-display font-bold text-navy-900 text-lg mb-5 flex items-center gap-2">
            <span class="w-6 h-1 rounded-full bg-gradient-to-r from-candlelight-500 to-candlelight-700"></span>
            Find Us Online
          </h3>
          <div class="grid grid-cols-2 gap-3">
            <a href="https://www.facebook.com/share/1DM5CPUhWy/" target="_blank"
               class="flex items-center gap-2.5 p-3 rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-700 font-semibold text-sm transition-all duration-200 hover:-translate-y-0.5">
              <i class="fab fa-facebook-f w-4 text-center"></i> Facebook
            </a>
            <a href="https://x.com/candlelight_fsn" target="_blank"
               class="flex items-center gap-2.5 p-3 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-800 font-semibold text-sm transition-all duration-200 hover:-translate-y-0.5">
              <i class="fab fa-x-twitter w-4 text-center"></i> Twitter/X
            </a>
            <a href="https://www.instagram.com/candlelight_specialneeds" target="_blank"
               class="flex items-center gap-2.5 p-3 rounded-xl bg-pink-50 hover:bg-pink-100 text-pink-600 font-semibold text-sm transition-all duration-200 hover:-translate-y-0.5">
              <i class="fab fa-instagram w-4 text-center"></i> Instagram
            </a>
            <a href="https://youtube.com/@candlelightspecialneeds" target="_blank"
               class="flex items-center gap-2.5 p-3 rounded-xl bg-red-50 hover:bg-red-100 text-red-600 font-semibold text-sm transition-all duration-200 hover:-translate-y-0.5">
              <i class="fab fa-youtube w-4 text-center"></i> YouTube
            </a>
          </div>
        </div>

      </div>
    </div>
  </div>
</section>

<!-- ════════════════════════════
     MAP SECTION
════════════════════════════ -->
<section class="relative py-16 bg-gray-50">
  <div class="max-w-7xl mx-auto px-6">

    <div class="text-center mb-10 reveal">
      <span class="inline-block text-xs font-bold uppercase tracking-widest text-candlelight-600 mb-2">Find Us</span>
      <h2 class="font-display font-bold text-3xl md:text-4xl text-navy-900">
        Visit Our <span class="gold-text">Office</span>
      </h2>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 reveal">

      <!-- Nigeria card -->
      <div class="bg-white rounded-2xl p-7 border border-gray-100 shadow-sm hover:shadow-md transition-shadow duration-300">
        <div class="flex items-start gap-4 mb-5">
          <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-candlelight-500 to-candlelight-700 flex items-center justify-center text-white flex-shrink-0">
            <i class="fas fa-map-marker-alt"></i>
          </div>
          <div>
            <p class="font-bold text-navy-900 text-base">Nigeria (Headquarters)</p>
            <p class="text-gray-500 text-sm mt-1">8B Fola Osibo Rd, Lekki Phase 1, Lagos, Nigeria.</p>
          </div>
        </div>
        <a href="https://www.google.com/maps/search/8B+Fola+Osibo+Rd+Lekki+Phase+1+Lagos" target="_blank"
           class="inline-flex items-center gap-2 text-candlelight-600 font-bold text-sm hover:text-candlelight-700 transition-colors">
          <i class="fas fa-directions"></i> Get Directions
        </a>
      </div>

      <!-- USA card -->
      <div class="bg-white rounded-2xl p-7 border border-gray-100 shadow-sm hover:shadow-md transition-shadow duration-300">
        <div class="flex items-start gap-4 mb-5">
          <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-navy-700 to-navy-900 flex items-center justify-center text-white flex-shrink-0">
            <i class="fas fa-flag-usa"></i>
          </div>
          <div>
            <p class="font-bold text-navy-900 text-base">United States</p>
            <p class="text-gray-500 text-sm mt-1">1603 Capitol Ave Ste 415 #187232, Cheyenne, WY 82001, USA.</p>
          </div>
        </div>
        <a href="https://www.google.com/maps/search/1603+Capitol+Ave+Cheyenne+WY+82001" target="_blank"
           class="inline-flex items-center gap-2 text-navy-600 font-bold text-sm hover:text-navy-800 transition-colors">
          <i class="fas fa-directions"></i> Get Directions
        </a>
      </div>

      <!-- Quick contact -->
      <div class="bg-gradient-to-br from-candlelight-500 to-candlelight-700 rounded-2xl p-7 text-navy-900">
        <p class="font-bold text-lg mb-1">Need Immediate Help?</p>
        <p class="text-navy-800 text-sm mb-5">Our WhatsApp line is the fastest way to reach us for urgent enquiries.</p>
        <a href="https://api.whatsapp.com/send?phone=+2347045320659&text=Hello%20Candlelight%20Foundation%20For%20Children%20With%20Special%20Needs"
           target="_blank"
           class="wa-btn inline-flex items-center gap-3 bg-white text-green-600 font-bold px-6 py-3 rounded-full text-sm hover:bg-green-50 transition-all duration-200">
          <i class="fab fa-whatsapp text-xl"></i>
          Chat on WhatsApp
        </a>
      </div>

    </div>

    <!-- Map embed -->
    <div class="mt-8 map-container reveal shadow-xl border border-gray-200">
      <iframe
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3964.7044891066597!2d3.4680!3d6.4421!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNsKwMjYnMzEuNiJOIDPCsDI4JzA0LjgiRQ!5e0!3m2!1sen!2sng!4v1620000000000!5m2!1sen!2sng"
        width="100%"
        height="420"
        style="border:0;"
        allowfullscreen=""
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade"
        title="Candlelight Foundation Office - Lekki Phase 1, Lagos">
      </iframe>
    </div>

  </div>
</section>

<!-- ════════════════════════════
     FAQ TEASER
════════════════════════════ -->





<!-- ════════════════════════════
     SUCCESS MODAL
════════════════════════════ -->
<div id="success-overlay" role="dialog" aria-modal="true">
  <div class="bg-white rounded-3xl p-12 max-w-md w-full mx-4 text-center shadow-2xl">
    <div class="w-20 h-20 rounded-full bg-green-100 flex items-center justify-center mx-auto mb-6">
      <i class="fas fa-check text-green-500 text-3xl"></i>
    </div>
    <h3 class="font-display font-bold text-2xl text-navy-900 mb-3">Message Sent!</h3>
    <p class="text-gray-500 leading-relaxed mb-8">
      Thank you for reaching out. A member of our team will get back to you within <strong>24 hours</strong>. For urgent matters, please chat with us on WhatsApp.
    </p>
    <div class="flex flex-col sm:flex-row gap-3 justify-center">
      <a href="https://api.whatsapp.com/send?phone=+2347045320659"
         target="_blank"
         class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-green-500 text-white font-bold hover:bg-green-600 transition-all">
        <i class="fab fa-whatsapp"></i> WhatsApp Us
      </a>
      <button onclick="closeSuccess()"
         class="inline-flex items-center gap-2 px-6 py-3 rounded-full border-2 border-gray-200 text-gray-700 font-bold hover:border-gray-400 transition-all">
        Close
      </button>
    </div>
  </div>
</div>

<!-- ════════════════════════════
     SCRIPTS
════════════════════════════ -->
<script>
  /* ── Reveal ── */
  const revealObs = new IntersectionObserver(entries => {
    entries.forEach(e => {
      if (e.isIntersecting) { e.target.classList.add('visible'); revealObs.unobserve(e.target); }
    });
  }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });
  document.querySelectorAll('.reveal').forEach(el => revealObs.observe(el));

  /* ── Hero entrance ── */
  document.addEventListener('DOMContentLoaded', () => {
    [
      ['.hero-eye', 0  ],
      ['.hero-h1',  140],
      ['.hero-p',   280],
    ].forEach(([sel, d]) => {
      const el = document.querySelector(sel);
      if (!el) return;
      el.style.transition = 'opacity .8s cubic-bezier(0.22,1,0.36,1), transform .8s cubic-bezier(0.22,1,0.36,1)';
      el.style.transform  = 'translateY(20px)';
      setTimeout(() => { el.style.transform = 'translateY(0)'; el.style.opacity = '1'; }, d);
    });
  });

  /* ── Form validation & submit ── */
  const form = document.getElementById('contact-form');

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
    const r4 = validateField('location',  v => v.length > 0);
    const r5 = validateField('interest',  v => v.length > 0);
    const r6 = validateField('message',   v => v.length >= 20);
    return r1 && r2 && r3 && r4 && r5 && r6;
  }

  // Real-time validation on blur
  ['firstname','lastname','email','location','interest','message'].forEach(id => {
    const el = document.getElementById(id);
    if (!el) return;
    el.addEventListener('blur', () => {
      if (id === 'email')   validateField(id, v => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v));
      else if (id === 'message') validateField(id, v => v.length >= 20);
      else                  validateField(id, v => v.length > 0);
    });
    el.addEventListener('input', () => {
      el.classList.remove('error');
      document.getElementById('fg-' + id)?.classList.remove('has-error');
    });
  });

  form.addEventListener('submit', function(e) {
    e.preventDefault();
    if (!validateAll()) {
      // Scroll to first error
      const firstErr = form.querySelector('.error');
      if (firstErr) firstErr.scrollIntoView({ behavior: 'smooth', block: 'center' });
      return;
    }

    // Simulate sending
    const btn  = document.getElementById('submit-btn');
    const text = document.getElementById('submit-text');
    btn.disabled = true;
    text.textContent = 'Sending...';
    btn.querySelector('i').className = 'fas fa-spinner fa-spin';

    setTimeout(() => {
      btn.disabled = false;
      text.textContent = 'Send Message';
      btn.querySelector('i').className = 'fas fa-paper-plane';
      form.reset();
      document.getElementById('success-overlay').classList.add('show');
    }, 1800);
  });

  function closeSuccess() {
    document.getElementById('success-overlay').classList.remove('show');
  }

  // Close modal on overlay click
  document.getElementById('success-overlay').addEventListener('click', function(e) {
    if (e.target === this) closeSuccess();
  });

  // Escape key closes modal
  document.addEventListener('keydown', e => { if (e.key === 'Escape') closeSuccess(); });
</script>

<?php include './includes/footer.php'; ?>