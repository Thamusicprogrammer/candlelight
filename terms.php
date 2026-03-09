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

  /* ── Terms sections ── */
  .terms-section {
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
      <i class="fas fa-file-contract"></i>
      Legal Agreement
    </span>
    <h1 class="hero-h1 font-display font-bold text-5xl md:text-6xl text-white leading-tight mb-6 opacity-0">
      Terms & Conditions
    </h1>
    <p class="hero-p text-lg text-gray-300 leading-relaxed mb-4 opacity-0">
      Candlelight Foundation for Children with Special Needs
    </p>
    <p class="hero-date text-sm text-gray-400 opacity-0">
      <i class="fas fa-calendar-alt mr-2"></i>Last Updated: January 2024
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
                ['id'=>'about','title'=>'About the Foundation'],
                ['id'=>'acceptance','title'=>'Acceptance of Terms'],
                ['id'=>'use-of-website','title'=>'Use of Website'],
                ['id'=>'user-conduct','title'=>'User Conduct'],
                ['id'=>'intellectual-property','title'=>'Intellectual Property'],
                ['id'=>'donations','title'=>'Donations & Payments'],
                ['id'=>'limitation','title'=>'Limitation of Liability'],
                ['id'=>'external-links','title'=>'External Links'],
                ['id'=>'modifications','title'=>'Modifications'],
                ['id'=>'governing-law','title'=>'Governing Law'],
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

        <!-- About -->
        <section id="about" class="terms-section reveal mb-12">
          <div class="flex items-start gap-4 mb-6">
            <div class="w-12 h-12 rounded-xl bg-candlelight-100 text-candlelight-600 flex items-center justify-center flex-shrink-0">
              <i class="fas fa-info-circle"></i>
            </div>
            <div>
              <h2 class="font-display font-bold text-3xl text-navy-900 mb-3">About the Foundation</h2>
              <div class="h-1 w-16 bg-gradient-to-r from-candlelight-500 to-candlelight-700 rounded-full"></div>
            </div>
          </div>
          <div class="prose max-w-none">
            <p class="text-gray-700 leading-relaxed text-lg">
              The Candlelight Foundation for Children with Special Needs is a non-profit organization dedicated to supporting children with special needs, with a primary focus on <strong>Autism, ADHD, and Dyslexia</strong>, along with their parents and caregivers.
            </p>
            <p class="text-gray-700 leading-relaxed text-lg mt-4">
              We are committed to making a positive impact on the lives of these extraordinary children and their families through therapy, education, advocacy, and community support.
            </p>
          </div>
        </section>

        <!-- Acceptance -->
        <section id="acceptance" class="terms-section reveal mb-12">
          <div class="flex items-start gap-4 mb-6">
            <div class="w-12 h-12 rounded-xl bg-candlelight-100 text-candlelight-600 flex items-center justify-center flex-shrink-0">
              <i class="fas fa-check-circle"></i>
            </div>
            <div>
              <h2 class="font-display font-bold text-3xl text-navy-900 mb-3">Acceptance of Terms</h2>
              <div class="h-1 w-16 bg-gradient-to-r from-candlelight-500 to-candlelight-700 rounded-full"></div>
            </div>
          </div>
          <div class="prose max-w-none">
            <p class="text-gray-700 leading-relaxed mb-4">
              By accessing and using this website, you accept and agree to be bound by the terms and provisions of this agreement. If you do not agree to these terms, please do not use our website.
            </p>
            <div class="bg-candlelight-50 rounded-2xl p-6 border border-candlelight-200">
              <div class="flex items-start gap-3">
                <i class="fas fa-exclamation-triangle text-candlelight-600 text-xl mt-1 flex-shrink-0"></i>
                <p class="text-gray-700 leading-relaxed">
                  <strong>Important:</strong> Your continued use of this website constitutes your acceptance of any changes or modifications to these terms and conditions.
                </p>
              </div>
            </div>
          </div>
        </section>

        <!-- Use of Website -->
        <section id="use-of-website" class="terms-section reveal mb-12">
          <div class="flex items-start gap-4 mb-6">
            <div class="w-12 h-12 rounded-xl bg-candlelight-100 text-candlelight-600 flex items-center justify-center flex-shrink-0">
              <i class="fas fa-globe"></i>
            </div>
            <div>
              <h2 class="font-display font-bold text-3xl text-navy-900 mb-3">Use of Website</h2>
              <div class="h-1 w-16 bg-gradient-to-r from-candlelight-500 to-candlelight-700 rounded-full"></div>
            </div>
          </div>
          <div class="prose max-w-none">
            <p class="text-gray-700 leading-relaxed mb-4">
              By accessing and using our website, users agree to comply with these terms and conditions. Users must be at least 18 years old or have parental consent to use the website.
            </p>
            <div class="bg-gray-50 rounded-2xl p-6 border border-gray-200">
              <h3 class="font-bold text-navy-900 mb-3">You May Use This Website To:</h3>
              <ul class="space-y-2">
                <li class="flex items-start gap-3">
                  <i class="fas fa-check text-candlelight-600 mt-1 flex-shrink-0"></i>
                  <span class="text-gray-700">Learn about our programs and services</span>
                </li>
                <li class="flex items-start gap-3">
                  <i class="fas fa-check text-candlelight-600 mt-1 flex-shrink-0"></i>
                  <span class="text-gray-700">Make donations to support our mission</span>
                </li>
                <li class="flex items-start gap-3">
                  <i class="fas fa-check text-candlelight-600 mt-1 flex-shrink-0"></i>
                  <span class="text-gray-700">Access educational resources and information</span>
                </li>
                <li class="flex items-start gap-3">
                  <i class="fas fa-check text-candlelight-600 mt-1 flex-shrink-0"></i>
                  <span class="text-gray-700">Contact us for support or inquiries</span>
                </li>
                <li class="flex items-start gap-3">
                  <i class="fas fa-check text-candlelight-600 mt-1 flex-shrink-0"></i>
                  <span class="text-gray-700">Register for programs and events</span>
                </li>
              </ul>
            </div>
          </div>
        </section>

        <!-- User Conduct -->
        <section id="user-conduct" class="terms-section reveal mb-12">
          <div class="flex items-start gap-4 mb-6">
            <div class="w-12 h-12 rounded-xl bg-candlelight-100 text-candlelight-600 flex items-center justify-center flex-shrink-0">
              <i class="fas fa-user-shield"></i>
            </div>
            <div>
              <h2 class="font-display font-bold text-3xl text-navy-900 mb-3">User Conduct</h2>
              <div class="h-1 w-16 bg-gradient-to-r from-candlelight-500 to-candlelight-700 rounded-full"></div>
            </div>
          </div>
          <div class="prose max-w-none">
            <p class="text-gray-700 leading-relaxed mb-4">
              Users agree not to engage in any conduct that restricts or inhibits anyone's use or enjoyment of the website, or which may harm the Foundation or users of the website.
            </p>
            <div class="bg-red-50 rounded-2xl p-6 border border-red-200">
              <h3 class="font-bold text-navy-900 mb-3 flex items-center gap-2">
                <i class="fas fa-ban text-red-600"></i>
                Prohibited Activities:
              </h3>
              <ul class="space-y-2">
                <li class="flex items-start gap-3">
                  <i class="fas fa-times text-red-600 mt-1 flex-shrink-0"></i>
                  <span class="text-gray-700">Violating any applicable laws or regulations</span>
                </li>
                <li class="flex items-start gap-3">
                  <i class="fas fa-times text-red-600 mt-1 flex-shrink-0"></i>
                  <span class="text-gray-700">Posting or transmitting harmful, threatening, or abusive content</span>
                </li>
                <li class="flex items-start gap-3">
                  <i class="fas fa-times text-red-600 mt-1 flex-shrink-0"></i>
                  <span class="text-gray-700">Attempting to gain unauthorized access to our systems</span>
                </li>
                <li class="flex items-start gap-3">
                  <i class="fas fa-times text-red-600 mt-1 flex-shrink-0"></i>
                  <span class="text-gray-700">Using the website for any fraudulent or unlawful purpose</span>
                </li>
                <li class="flex items-start gap-3">
                  <i class="fas fa-times text-red-600 mt-1 flex-shrink-0"></i>
                  <span class="text-gray-700">Interfering with the proper working of the website</span>
                </li>
              </ul>
            </div>
          </div>
        </section>

        <!-- Intellectual Property -->
        <section id="intellectual-property" class="terms-section reveal mb-12">
          <div class="flex items-start gap-4 mb-6">
            <div class="w-12 h-12 rounded-xl bg-candlelight-100 text-candlelight-600 flex items-center justify-center flex-shrink-0">
              <i class="fas fa-copyright"></i>
            </div>
            <div>
              <h2 class="font-display font-bold text-3xl text-navy-900 mb-3">Intellectual Property</h2>
              <div class="h-1 w-16 bg-gradient-to-r from-candlelight-500 to-candlelight-700 rounded-full"></div>
            </div>
          </div>
          <div class="prose max-w-none">
            <p class="text-gray-700 leading-relaxed mb-4">
              All content on the website, including text, images, logos, and trademarks, is the property of the Candlelight Foundation for Children with Special Needs and is protected by intellectual property laws.
            </p>
            <p class="text-gray-700 leading-relaxed mb-4">
              <strong>Users may not use, reproduce, or distribute the content without prior written permission.</strong>
            </p>
            <div class="bg-navy-900 rounded-2xl p-6 text-white">
              <p class="text-gray-300 leading-relaxed">
                For permission requests regarding the use of our content, trademarks, or intellectual property, please contact us at <a href="mailto:info@candlelightspecialneeds.org" class="text-candlelight-400 hover:underline">info@candlelightspecialneeds.org</a>
              </p>
            </div>
          </div>
        </section>

        <!-- Donations -->
        <section id="donations" class="terms-section reveal mb-12">
          <div class="flex items-start gap-4 mb-6">
            <div class="w-12 h-12 rounded-xl bg-candlelight-100 text-candlelight-600 flex items-center justify-center flex-shrink-0">
              <i class="fas fa-hand-holding-heart"></i>
            </div>
            <div>
              <h2 class="font-display font-bold text-3xl text-navy-900 mb-3">Donations & Payments</h2>
              <div class="h-1 w-16 bg-gradient-to-r from-candlelight-500 to-candlelight-700 rounded-full"></div>
            </div>
          </div>
          <div class="prose max-w-none">
            <p class="text-gray-700 leading-relaxed mb-4">
              All donations made through this website are voluntary and non-refundable, except as required by law. Donations are used to support our programs and services for children with special needs.
            </p>
            <div class="grid md:grid-cols-2 gap-4">
              <div class="bg-white rounded-xl p-5 border-2 border-gray-200">
                <div class="flex items-center gap-3 mb-2">
                  <i class="fas fa-shield-alt text-candlelight-600 text-xl"></i>
                  <h4 class="font-bold text-navy-900">Secure Processing</h4>
                </div>
                <p class="text-gray-600 text-sm">All payments are processed securely through trusted third-party payment processors</p>
              </div>
              <div class="bg-white rounded-xl p-5 border-2 border-gray-200">
                <div class="flex items-center gap-3 mb-2">
                  <i class="fas fa-receipt text-candlelight-600 text-xl"></i>
                  <h4 class="font-bold text-navy-900">Tax Receipts</h4>
                </div>
                <p class="text-gray-600 text-sm">Tax-deductible donation receipts are provided as per applicable tax laws</p>
              </div>
            </div>
          </div>
        </section>

        <!-- Limitation of Liability -->
        <section id="limitation" class="terms-section reveal mb-12">
          <div class="flex items-start gap-4 mb-6">
            <div class="w-12 h-12 rounded-xl bg-candlelight-100 text-candlelight-600 flex items-center justify-center flex-shrink-0">
              <i class="fas fa-balance-scale"></i>
            </div>
            <div>
              <h2 class="font-display font-bold text-3xl text-navy-900 mb-3">Limitation of Liability</h2>
              <div class="h-1 w-16 bg-gradient-to-r from-candlelight-500 to-candlelight-700 rounded-full"></div>
            </div>
          </div>
          <div class="prose max-w-none">
            <p class="text-gray-700 leading-relaxed mb-4">
              The Candlelight Foundation for Children with Special Needs is not liable for any damages or losses arising from the use of the website or reliance on its content.
            </p>
            <p class="text-gray-700 leading-relaxed mb-4">
              We strive to provide accurate and up-to-date information, but <strong>we do not guarantee its completeness or accuracy</strong>. The website and all information, content, materials, and services are provided "as is" without warranty of any kind.
            </p>
            <div class="bg-blue-50 rounded-2xl p-6 border border-blue-200">
              <div class="flex items-start gap-3">
                <i class="fas fa-info-circle text-blue-600 text-xl mt-1 flex-shrink-0"></i>
                <div>
                  <h4 class="font-bold text-navy-900 mb-2">Disclaimer</h4>
                  <p class="text-gray-700 leading-relaxed">
                    Information provided on this website is for general educational and informational purposes only and should not be considered as professional medical, legal, or financial advice.
                  </p>
                </div>
              </div>
            </div>
          </div>
        </section>

        <!-- External Links -->
        <section id="external-links" class="terms-section reveal mb-12">
          <div class="flex items-start gap-4 mb-6">
            <div class="w-12 h-12 rounded-xl bg-candlelight-100 text-candlelight-600 flex items-center justify-center flex-shrink-0">
              <i class="fas fa-external-link-alt"></i>
            </div>
            <div>
              <h2 class="font-display font-bold text-3xl text-navy-900 mb-3">External Links</h2>
              <div class="h-1 w-16 bg-gradient-to-r from-candlelight-500 to-candlelight-700 rounded-full"></div>
            </div>
          </div>
          <div class="prose max-w-none">
            <p class="text-gray-700 leading-relaxed mb-4">
              Our website may contain links to third-party websites or services. The Candlelight Foundation for Children with Special Needs is not responsible for the content or practices of those websites.
            </p>
            <p class="text-gray-700 leading-relaxed">
              <strong>Users access external links at their own risk.</strong> We encourage you to review the terms and privacy policies of any third-party websites you visit.
            </p>
          </div>
        </section>

        <!-- Modifications -->
        <section id="modifications" class="terms-section reveal mb-12">
          <div class="flex items-start gap-4 mb-6">
            <div class="w-12 h-12 rounded-xl bg-candlelight-100 text-candlelight-600 flex items-center justify-center flex-shrink-0">
              <i class="fas fa-edit"></i>
            </div>
            <div>
              <h2 class="font-display font-bold text-3xl text-navy-900 mb-3">Modifications to Terms</h2>
              <div class="h-1 w-16 bg-gradient-to-r from-candlelight-500 to-candlelight-700 rounded-full"></div>
            </div>
          </div>
          <div class="prose max-w-none">
            <p class="text-gray-700 leading-relaxed mb-4">
              We reserve the right to modify these terms and conditions at any time. Changes will be effective immediately upon posting to the website.
            </p>
            <p class="text-gray-700 leading-relaxed">
              Your continued use of the website following the posting of changes constitutes your acceptance of such changes. We encourage you to review these terms periodically.
            </p>
          </div>
        </section>

        <!-- Governing Law -->
        <section id="governing-law" class="terms-section reveal mb-12">
          <div class="flex items-start gap-4 mb-6">
            <div class="w-12 h-12 rounded-xl bg-candlelight-100 text-candlelight-600 flex items-center justify-center flex-shrink-0">
              <i class="fas fa-gavel"></i>
            </div>
            <div>
              <h2 class="font-display font-bold text-3xl text-navy-900 mb-3">Governing Law</h2>
              <div class="h-1 w-16 bg-gradient-to-r from-candlelight-500 to-candlelight-700 rounded-full"></div>
            </div>
          </div>
          <div class="prose max-w-none">
            <p class="text-gray-700 leading-relaxed mb-4">
              These terms and conditions are governed by and construed in accordance with the laws of the <strong>Federal Republic of Nigeria</strong>.
            </p>
            <p class="text-gray-700 leading-relaxed">
              Any disputes arising from the use of the website shall be subject to the exclusive jurisdiction of the courts in the Federal Republic of Nigeria.
            </p>
          </div>
        </section>

        <!-- Contact -->
        <section id="contact" class="terms-section reveal mb-12">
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
              If you have any questions or concerns regarding these terms and conditions, please contact us:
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
            Questions About These Terms?
          </h3>
          <p class="text-gray-600 mb-6 max-w-2xl mx-auto">
            We're committed to transparency and clarity. If you have any concerns or need clarification, our team is here to help.
          </p>
          <div class="flex flex-wrap justify-center gap-4">
            <a href="contact.php" class="inline-flex items-center gap-2 px-8 py-4 rounded-full bg-gradient-to-r from-candlelight-500 to-candlelight-700 text-white font-bold hover:shadow-xl hover:shadow-candlelight-500/30 hover:-translate-y-0.5 transition-all duration-300">
              <i class="fas fa-comments"></i> Contact Us
            </a>
            <a href="privacy-policy.php" class="inline-flex items-center gap-2 px-8 py-4 rounded-full border-2 border-gray-300 text-gray-700 font-bold hover:border-candlelight-500 hover:text-candlelight-600 transition-all duration-300">
              <i class="fas fa-shield-alt"></i> Privacy Policy
            </a>
          </div>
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

  document.querySelectorAll('.terms-section').forEach(section => tocObserver.observe(section));
</script>

<?php include 'includes/footer.php'; ?>
