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

  /* ── Policy sections ── */
  .policy-section {
    scroll-margin-top: 100px;
  }

  /* ── Table of contents ── */
  .toc-link {
    transition: all 0.25s ease;
  }
  .toc-link:hover {
    transform: translateX(8px);
    color: var(--cl-gold);
  }
  .toc-link.active {
    color: var(--cl-gold);
    font-weight: 700;
  }

  /* ── Sticky TOC ── */
  .sticky-toc {
    position: sticky;
    top: 120px;
  }

  /* ── Reveal ── */
  .reveal { opacity: 0; transform: translateY(28px); transition: opacity .65s ease, transform .65s ease; }
  .reveal.visible { opacity: 1; transform: none; }
</style>

<!-- ════════════════════════════════════════════
     HERO
════════════════════════════════════════════ -->
<section class="relative pt-32 pb-20 overflow-hidden bg-gradient-to-br from-navy-900 via-navy-800 to-navy-900">
  <div class="absolute inset-0 opacity-5 pointer-events-none"
    style="background-image:linear-gradient(rgba(255,255,255,.4) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.4) 1px,transparent 1px);background-size:60px 60px;"></div>
  <div class="absolute top-0 right-0 w-[700px] h-[700px] bg-candlelight-500/10 rounded-full blur-3xl translate-x-1/3 -translate-y-1/3 pointer-events-none"></div>

  <div class="relative max-w-4xl mx-auto px-6 text-center">
    <span class="hero-eye inline-flex items-center gap-2 px-4 py-2 rounded-full bg-candlelight-500/15 border border-candlelight-500/30 text-candlelight-300 text-sm font-semibold mb-6 opacity-0">
      <i class="fas fa-shield-alt"></i>
      Legal Information
    </span>
    <h1 class="hero-h1 font-display font-bold text-5xl md:text-6xl text-white leading-tight mb-6 opacity-0">
      Privacy Policy
    </h1>
    <p class="hero-p text-lg text-gray-300 leading-relaxed mb-4 opacity-0">
      Candlelight Foundation for Children with Special Needs
    </p>
    <p class="hero-date text-sm text-gray-400 opacity-0">
      <i class="fas fa-calendar-alt mr-2"></i>Last Revised: Sunday, January 20, 2024
    </p>
  </div>
</section>

<!-- ════════════════════════════════════════════
     CONTENT
════════════════════════════════════════════ -->
<section class="relative py-16 bg-white">
  <div class="max-w-7xl mx-auto px-6">
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-12">

      <!-- Table of Contents (Sticky Sidebar) -->
      <aside class="lg:col-span-1">
        <div class="sticky-toc reveal">
          <div class="bg-gray-50 rounded-2xl border border-gray-200 p-6">
            <h3 class="font-bold text-navy-900 text-sm uppercase tracking-wider mb-4">Contents</h3>
            <nav class="space-y-2">
              <?php
              $sections = [
                ['id'=>'introduction','title'=>'Introduction'],
                ['id'=>'information-collection','title'=>'Information Collection'],
                ['id'=>'use-of-information','title'=>'Use of Information'],
                ['id'=>'data-security','title'=>'Data Security'],
                ['id'=>'cookies','title'=>'Cookies & Tracking'],
                ['id'=>'third-party','title'=>'Third-Party Links'],
                ['id'=>'childrens-privacy','title'=>'Children\'s Privacy'],
                ['id'=>'changes','title'=>'Policy Changes'],
                ['id'=>'contact','title'=>'Contact Information'],
              ];
              foreach($sections as $s): ?>
              <a href="#<?= $s['id'] ?>" class="toc-link block text-gray-600 text-sm hover:text-candlelight-600 transition-colors">
                <i class="fas fa-chevron-right text-xs mr-2 text-gray-400"></i><?= $s['title'] ?>
              </a>
              <?php endforeach; ?>
            </nav>
          </div>
        </div>
      </aside>

      <!-- Main Content -->
      <main class="lg:col-span-3">

        <!-- Introduction -->
        <section id="introduction" class="policy-section reveal mb-12">
          <div class="flex items-start gap-4 mb-6">
            <div class="w-12 h-12 rounded-xl bg-candlelight-100 text-candlelight-600 flex items-center justify-center flex-shrink-0">
              <i class="fas fa-info-circle"></i>
            </div>
            <div>
              <h2 class="font-display font-bold text-3xl text-navy-900 mb-3">Introduction</h2>
              <div class="h-1 w-16 bg-gradient-to-r from-candlelight-500 to-candlelight-700 rounded-full"></div>
            </div>
          </div>
          <div class="prose max-w-none">
            <p class="text-gray-700 leading-relaxed text-lg">
              The Candlelight Foundation for Children with Special Needs is a dedicated non-profit organization committed to making a meaningful difference in the lives of children with exceptionalities and their families. We understand the unique challenges these children face and the importance of supporting their overall well-being.
            </p>
            <p class="text-gray-700 leading-relaxed text-lg mt-4">
              This Privacy Policy explains how we collect, use, protect, and share information about you when you interact with our website, programs, and services.
            </p>
          </div>
        </section>

        <!-- Information Collection -->
        <section id="information-collection" class="policy-section reveal mb-12">
          <div class="flex items-start gap-4 mb-6">
            <div class="w-12 h-12 rounded-xl bg-candlelight-100 text-candlelight-600 flex items-center justify-center flex-shrink-0">
              <i class="fas fa-database"></i>
            </div>
            <div>
              <h2 class="font-display font-bold text-3xl text-navy-900 mb-3">Information Collection</h2>
              <div class="h-1 w-16 bg-gradient-to-r from-candlelight-500 to-candlelight-700 rounded-full"></div>
            </div>
          </div>
          <div class="prose max-w-none">
            <p class="text-gray-700 leading-relaxed mb-4">
              We collect personal information from users, such as names, email addresses, and phone numbers, <strong>only with their consent and for specific purposes</strong>. We may also collect non-personal information, such as browser type or IP address, for analytical purposes.
            </p>
            <div class="bg-gray-50 rounded-2xl p-6 border border-gray-200">
              <h3 class="font-bold text-navy-900 mb-3">Types of Information We Collect:</h3>
              <ul class="space-y-2">
                <li class="flex items-start gap-3">
                  <i class="fas fa-check text-candlelight-600 mt-1 flex-shrink-0"></i>
                  <span class="text-gray-700"><strong>Personal Information:</strong> Names, email addresses, phone numbers, mailing addresses</span>
                </li>
                <li class="flex items-start gap-3">
                  <i class="fas fa-check text-candlelight-600 mt-1 flex-shrink-0"></i>
                  <span class="text-gray-700"><strong>Child Information:</strong> Information about children receiving services (with parental consent)</span>
                </li>
                <li class="flex items-start gap-3">
                  <i class="fas fa-check text-candlelight-600 mt-1 flex-shrink-0"></i>
                  <span class="text-gray-700"><strong>Payment Information:</strong> Donation and payment processing data (handled securely by third-party processors)</span>
                </li>
                <li class="flex items-start gap-3">
                  <i class="fas fa-check text-candlelight-600 mt-1 flex-shrink-0"></i>
                  <span class="text-gray-700"><strong>Technical Data:</strong> Browser type, IP address, device information, website usage patterns</span>
                </li>
              </ul>
            </div>
          </div>
        </section>

        <!-- Use of Information -->
        <section id="use-of-information" class="policy-section reveal mb-12">
          <div class="flex items-start gap-4 mb-6">
            <div class="w-12 h-12 rounded-xl bg-candlelight-100 text-candlelight-600 flex items-center justify-center flex-shrink-0">
              <i class="fas fa-tasks"></i>
            </div>
            <div>
              <h2 class="font-display font-bold text-3xl text-navy-900 mb-3">Use of Information</h2>
              <div class="h-1 w-16 bg-gradient-to-r from-candlelight-500 to-candlelight-700 rounded-full"></div>
            </div>
          </div>
          <div class="prose max-w-none">
            <p class="text-gray-700 leading-relaxed mb-4">
              The information we collect is used to communicate with users, provide services, and improve website functionality. <strong>We do not sell or share personal information with third parties without explicit consent</strong>, unless required by law.
            </p>
            <div class="bg-candlelight-50 rounded-2xl p-6 border border-candlelight-200">
              <h3 class="font-bold text-navy-900 mb-3">We Use Your Information To:</h3>
              <ul class="space-y-2">
                <li class="flex items-start gap-3">
                  <i class="fas fa-arrow-right text-candlelight-600 mt-1 flex-shrink-0"></i>
                  <span class="text-gray-700">Communicate with you about our programs, services, and events</span>
                </li>
                <li class="flex items-start gap-3">
                  <i class="fas fa-arrow-right text-candlelight-600 mt-1 flex-shrink-0"></i>
                  <span class="text-gray-700">Process donations and maintain donor records</span>
                </li>
                <li class="flex items-start gap-3">
                  <i class="fas fa-arrow-right text-candlelight-600 mt-1 flex-shrink-0"></i>
                  <span class="text-gray-700">Provide therapy, educational, and support services to children and families</span>
                </li>
                <li class="flex items-start gap-3">
                  <i class="fas fa-arrow-right text-candlelight-600 mt-1 flex-shrink-0"></i>
                  <span class="text-gray-700">Improve our website functionality and user experience</span>
                </li>
                <li class="flex items-start gap-3">
                  <i class="fas fa-arrow-right text-candlelight-600 mt-1 flex-shrink-0"></i>
                  <span class="text-gray-700">Send newsletters, updates, and fundraising communications (with your consent)</span>
                </li>
                <li class="flex items-start gap-3">
                  <i class="fas fa-arrow-right text-candlelight-600 mt-1 flex-shrink-0"></i>
                  <span class="text-gray-700">Comply with legal obligations and protect our rights</span>
                </li>
              </ul>
            </div>
          </div>
        </section>

        <!-- Data Security -->
        <section id="data-security" class="policy-section reveal mb-12">
          <div class="flex items-start gap-4 mb-6">
            <div class="w-12 h-12 rounded-xl bg-candlelight-100 text-candlelight-600 flex items-center justify-center flex-shrink-0">
              <i class="fas fa-lock"></i>
            </div>
            <div>
              <h2 class="font-display font-bold text-3xl text-navy-900 mb-3">Data Security</h2>
              <div class="h-1 w-16 bg-gradient-to-r from-candlelight-500 to-candlelight-700 rounded-full"></div>
            </div>
          </div>
          <div class="prose max-w-none">
            <p class="text-gray-700 leading-relaxed mb-4">
              We have implemented security measures, including encryption, firewalls, and regular security audits, to protect user information from unauthorized access, disclosure, or alteration.
            </p>
            <div class="grid md:grid-cols-2 gap-4">
              <div class="bg-white rounded-xl p-5 border-2 border-gray-200">
                <div class="flex items-center gap-3 mb-2">
                  <i class="fas fa-shield-alt text-candlelight-600 text-xl"></i>
                  <h4 class="font-bold text-navy-900">Encryption</h4>
                </div>
                <p class="text-gray-600 text-sm">All sensitive data is encrypted in transit and at rest</p>
              </div>
              <div class="bg-white rounded-xl p-5 border-2 border-gray-200">
                <div class="flex items-center gap-3 mb-2">
                  <i class="fas fa-fire-alt text-candlelight-600 text-xl"></i>
                  <h4 class="font-bold text-navy-900">Firewalls</h4>
                </div>
                <p class="text-gray-600 text-sm">Network security measures prevent unauthorized access</p>
              </div>
              <div class="bg-white rounded-xl p-5 border-2 border-gray-200">
                <div class="flex items-center gap-3 mb-2">
                  <i class="fas fa-search text-candlelight-600 text-xl"></i>
                  <h4 class="font-bold text-navy-900">Regular Audits</h4>
                </div>
                <p class="text-gray-600 text-sm">Periodic security assessments and vulnerability testing</p>
              </div>
              <div class="bg-white rounded-xl p-5 border-2 border-gray-200">
                <div class="flex items-center gap-3 mb-2">
                  <i class="fas fa-user-lock text-candlelight-600 text-xl"></i>
                  <h4 class="font-bold text-navy-900">Access Control</h4>
                </div>
                <p class="text-gray-600 text-sm">Strict internal policies limit data access to authorized personnel</p>
              </div>
            </div>
          </div>
        </section>

        <!-- Cookies -->
        <section id="cookies" class="policy-section reveal mb-12">
          <div class="flex items-start gap-4 mb-6">
            <div class="w-12 h-12 rounded-xl bg-candlelight-100 text-candlelight-600 flex items-center justify-center flex-shrink-0">
              <i class="fas fa-cookie-bite"></i>
            </div>
            <div>
              <h2 class="font-display font-bold text-3xl text-navy-900 mb-3">Cookies and Tracking Technologies</h2>
              <div class="h-1 w-16 bg-gradient-to-r from-candlelight-500 to-candlelight-700 rounded-full"></div>
            </div>
          </div>
          <div class="prose max-w-none">
            <p class="text-gray-700 leading-relaxed mb-4">
              Our website may use cookies and similar tracking technologies to improve user experience and analyze website traffic. Users can manage or disable cookies through their browser settings.
            </p>
            <div class="bg-navy-900 rounded-2xl p-6 text-white">
              <p class="text-gray-300 leading-relaxed mb-3">
                <strong class="text-white">What are cookies?</strong> Cookies are small text files stored on your device that help us remember your preferences and improve your browsing experience.
              </p>
              <p class="text-gray-300 leading-relaxed">
                You can control cookies through your browser settings. Disabling cookies may affect some website functionality.
              </p>
            </div>
          </div>
        </section>

        <!-- Third-Party Links -->
        <section id="third-party" class="policy-section reveal mb-12">
          <div class="flex items-start gap-4 mb-6">
            <div class="w-12 h-12 rounded-xl bg-candlelight-100 text-candlelight-600 flex items-center justify-center flex-shrink-0">
              <i class="fas fa-link"></i>
            </div>
            <div>
              <h2 class="font-display font-bold text-3xl text-navy-900 mb-3">Third-Party Links</h2>
              <div class="h-1 w-16 bg-gradient-to-r from-candlelight-500 to-candlelight-700 rounded-full"></div>
            </div>
          </div>
          <div class="prose max-w-none">
            <p class="text-gray-700 leading-relaxed">
              Our website may contain links to third-party websites or services. We encourage users to review the privacy policies of those websites, as <strong>we are not responsible for their practices</strong>.
            </p>
          </div>
        </section>

        <!-- Children's Privacy -->
        <section id="childrens-privacy" class="policy-section reveal mb-12">
          <div class="flex items-start gap-4 mb-6">
            <div class="w-12 h-12 rounded-xl bg-candlelight-100 text-candlelight-600 flex items-center justify-center flex-shrink-0">
              <i class="fas fa-child"></i>
            </div>
            <div>
              <h2 class="font-display font-bold text-3xl text-navy-900 mb-3">Children's Privacy</h2>
              <div class="h-1 w-16 bg-gradient-to-r from-candlelight-500 to-candlelight-700 rounded-full"></div>
            </div>
          </div>
          <div class="prose max-w-none">
            <p class="text-gray-700 leading-relaxed mb-4">
              We comply with applicable laws, such as the Children's Online Privacy Protection Act (COPPA), when collecting information from children under a certain age. We take measures to protect the privacy of children and obtain parental consent when necessary.
            </p>
            <div class="bg-blue-50 rounded-2xl p-6 border border-blue-200">
              <div class="flex items-start gap-3">
                <i class="fas fa-info-circle text-blue-600 text-xl mt-1 flex-shrink-0"></i>
                <div>
                  <h4 class="font-bold text-navy-900 mb-2">COPPA Compliance</h4>
                  <p class="text-gray-700 leading-relaxed">
                    We do not knowingly collect personal information from children under 13 without verifiable parental consent. If you believe we have inadvertently collected such information, please contact us immediately so we can remove it.
                  </p>
                </div>
              </div>
            </div>
          </div>
        </section>

        <!-- Changes -->
        <section id="changes" class="policy-section reveal mb-12">
          <div class="flex items-start gap-4 mb-6">
            <div class="w-12 h-12 rounded-xl bg-candlelight-100 text-candlelight-600 flex items-center justify-center flex-shrink-0">
              <i class="fas fa-sync-alt"></i>
            </div>
            <div>
              <h2 class="font-display font-bold text-3xl text-navy-900 mb-3">Changes to the Privacy Policy</h2>
              <div class="h-1 w-16 bg-gradient-to-r from-candlelight-500 to-candlelight-700 rounded-full"></div>
            </div>
          </div>
          <div class="prose max-w-none">
            <p class="text-gray-700 leading-relaxed">
              We reserve the right to update or modify this privacy policy at any time. Users will be notified of significant changes to the policy through our website or email. The "Last Revised" date at the top of this page indicates when the policy was last updated.
            </p>
          </div>
        </section>

        <!-- Contact -->
        <section id="contact" class="policy-section reveal mb-12">
          <div class="flex items-start gap-4 mb-6">
            <div class="w-12 h-12 rounded-xl bg-candlelight-100 text-candlelight-600 flex items-center justify-center flex-shrink-0">
              <i class="fas fa-envelope"></i>
            </div>
            <div>
              <h2 class="font-display font-bold text-3xl text-navy-900 mb-3">Contact Information</h2>
              <div class="h-1 w-16 bg-gradient-to-r from-candlelight-500 to-candlelight-700 rounded-full"></div>
            </div>
          </div>
          <div class="prose max-w-none">
            <p class="text-gray-700 leading-relaxed mb-6">
              For any questions or concerns regarding this privacy policy or your personal information, please contact us:
            </p>
            <div class="grid md:grid-cols-2 gap-6">
              <div class="bg-gradient-to-br from-candlelight-500 to-candlelight-700 rounded-2xl p-6 text-white">
                <div class="flex items-center gap-3 mb-4">
                  <i class="fas fa-envelope text-2xl"></i>
                  <h4 class="font-bold text-lg">Email</h4>
                </div>
                <a href="mailto:info@candlelightspecialneeds.org" class="text-white hover:underline">
                  info@candlelightspecialneeds.org
                </a>
              </div>
              <div class="bg-gradient-to-br from-navy-700 to-navy-900 rounded-2xl p-6 text-white">
                <div class="flex items-center gap-3 mb-4">
                  <i class="fas fa-phone text-2xl"></i>
                  <h4 class="font-bold text-lg">Phone</h4>
                </div>
                <a href="tel:+2347045320659" class="text-white hover:underline">
                  +234 704 532 0659
                </a>
              </div>
            </div>
          </div>
        </section>

        <!-- CTA -->
        <div class="reveal mt-12 bg-gradient-to-br from-gray-50 to-white rounded-3xl p-8 border-2 border-gray-200 text-center">
          <h3 class="font-display font-bold text-2xl text-navy-900 mb-4">
            Have Questions About Your Privacy?
          </h3>
          <p class="text-gray-600 mb-6 max-w-2xl mx-auto">
            We're committed to transparency and protecting your information. If you have any concerns, our team is here to help.
          </p>
          <a href="contact.php" class="inline-flex items-center gap-2 px-8 py-4 rounded-full bg-gradient-to-r from-candlelight-500 to-candlelight-700 text-white font-bold hover:shadow-xl hover:shadow-candlelight-500/30 hover:-translate-y-0.5 transition-all duration-300">
            <i class="fas fa-comments"></i> Contact Us
          </a>
        </div>

      </main>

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
    [['.hero-eye',0],['.hero-h1',140],['.hero-p',280],['.hero-date',420]].forEach(([sel, d]) => {
      const el = document.querySelector(sel);
      if (!el) return;
      el.style.transition = 'opacity .85s cubic-bezier(0.22,1,0.36,1), transform .85s cubic-bezier(0.22,1,0.36,1)';
      el.style.transform  = 'translateY(22px)';
      setTimeout(() => { el.style.transform = 'translateY(0)'; el.style.opacity = '1'; }, d);
    });
  });

  /* ── Smooth scroll for TOC ── */
  document.querySelectorAll('.toc-link').forEach(link => {
    link.addEventListener('click', function(e) {
      e.preventDefault();
      const targetId = this.getAttribute('href').substring(1);
      const targetSection = document.getElementById(targetId);
      if (targetSection) {
        targetSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    });
  });

  /* ── Highlight active section in TOC ── */
  const tocObserver = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      const id = entry.target.getAttribute('id');
      const tocLink = document.querySelector(`.toc-link[href="#${id}"]`);
      if (entry.isIntersecting) {
        document.querySelectorAll('.toc-link').forEach(l => l.classList.remove('active'));
        tocLink?.classList.add('active');
      }
    });
  }, { rootMargin: '-100px 0px -80% 0px' });

  document.querySelectorAll('.policy-section').forEach(section => tocObserver.observe(section));
</script>

<?php include 'includes/footer.php'; ?>
