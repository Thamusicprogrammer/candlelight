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

  /* ── Category pills ── */
  .cat-pill {
    transition: all 0.25s ease;
    cursor: pointer;
  }
  .cat-pill.active,
  .cat-pill:hover {
    background: linear-gradient(135deg, var(--cl-gold), var(--cl-gold-d));
    color: white;
    border-color: transparent;
    box-shadow: 0 4px 12px rgba(255,167,38,.35);
  }

  /* ── Resource cards ── */
  .resource-card {
    transition: transform 0.4s cubic-bezier(0.22,1,0.36,1), box-shadow 0.4s ease;
  }
  .resource-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 24px 48px -8px rgba(26,35,126,.18);
  }

  /* ── Tool cards ── */
  .tool-card {
    transition: transform 0.35s ease, box-shadow 0.35s ease;
  }
  .tool-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 20px 40px -8px rgba(26,35,126,.15);
  }

  /* ── Search input ── */
  .search-input {
    transition: all 0.25s ease;
  }
  .search-input:focus {
    border-color: var(--cl-gold);
    box-shadow: 0 0 0 4px rgba(255,167,38,.12);
    background: #FFFBF5;
  }

  /* ── Reveal ── */
  .reveal { opacity: 0; transform: translateY(28px); transition: opacity .65s ease, transform .65s ease; }
  .reveal.visible { opacity: 1; transform: none; }
</style>

<!-- ════════════════════════════════════════════
     HERO
════════════════════════════════════════════ -->
<section class="relative pt-32 pb-20 overflow-hidden bg-gradient-to-br from-navy-900 via-navy-800 to-navy-900">
  <!-- Grid texture -->
  <div class="absolute inset-0 opacity-5 pointer-events-none"
    style="background-image:linear-gradient(rgba(255,255,255,.4) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.4) 1px,transparent 1px);background-size:60px 60px;"></div>
  <div class="absolute top-0 right-0 w-[700px] h-[700px] bg-candlelight-500/10 rounded-full blur-3xl translate-x-1/3 -translate-y-1/3 pointer-events-none"></div>
  <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-navy-600/30 rounded-full blur-3xl -translate-x-1/4 translate-y-1/4 pointer-events-none"></div>

  <div class="relative max-w-7xl mx-auto px-6">
    <div class="max-w-3xl mx-auto text-center">
      <span class="hero-eye inline-flex items-center gap-2 px-4 py-2 rounded-full bg-candlelight-500/15 border border-candlelight-500/30 text-candlelight-300 text-sm font-semibold mb-6 opacity-0">
        <span class="w-2 h-2 rounded-full bg-candlelight-400 animate-pulse"></span>
        Resources & Support
      </span>
      <h1 class="hero-h1 font-display font-bold text-5xl md:text-7xl text-white leading-[1.05] mb-6 opacity-0">
        Help & <span class="gold-text">Information</span>
      </h1>
      <p class="hero-p text-xl text-gray-300 leading-relaxed mb-10 opacity-0">
        Expert guides, practical tools, and evidence-based resources to help you support children with Autism, ADHD, and Dyslexia.
      </p>

      <!-- Search bar -->
      <div class="hero-search relative max-w-2xl mx-auto opacity-0">
        <input
          type="text"
          id="resource-search"
          placeholder="Search resources, guides, or topics..."
          class="search-input w-full pl-5 pr-14 py-4 rounded-2xl bg-white/10 backdrop-blur-sm border border-white/20 text-white placeholder-white/40 text-base outline-none transition-all duration-300"
        />
        <button class="absolute right-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-xl bg-candlelight-500 hover:bg-candlelight-600 text-white flex items-center justify-center transition-all duration-200">
          <i class="fas fa-search text-sm"></i>
        </button>
      </div>
    </div>
  </div>
</section>

<!-- ════════════════════════════════════════════
     CATEGORY FILTER
════════════════════════════════════════════ -->
<section class="relative -mt-8 z-10 max-w-7xl mx-auto px-6 mb-4">
  <div class="bg-white rounded-3xl shadow-2xl border border-gray-100 p-6">
    <div class="flex flex-wrap gap-3 justify-center">
      <button class="cat-pill active px-5 py-2.5 rounded-full border-2 border-gray-200 text-gray-700 text-sm font-semibold" data-cat="all">
        All Resources
      </button>
      <button class="cat-pill px-5 py-2.5 rounded-full border-2 border-gray-200 text-gray-700 text-sm font-semibold" data-cat="autism">
        Autism
      </button>
      <button class="cat-pill px-5 py-2.5 rounded-full border-2 border-gray-200 text-gray-700 text-sm font-semibold" data-cat="adhd">
        ADHD
      </button>
      <button class="cat-pill px-5 py-2.5 rounded-full border-2 border-gray-200 text-gray-700 text-sm font-semibold" data-cat="dyslexia">
        Dyslexia
      </button>
      <button class="cat-pill px-5 py-2.5 rounded-full border-2 border-gray-200 text-gray-700 text-sm font-semibold" data-cat="parents">
        For Parents
      </button>
      <button class="cat-pill px-5 py-2.5 rounded-full border-2 border-gray-200 text-gray-700 text-sm font-semibold" data-cat="therapy">
        Therapy Guides
      </button>
      <button class="cat-pill px-5 py-2.5 rounded-full border-2 border-gray-200 text-gray-700 text-sm font-semibold" data-cat="education">
        Education
      </button>
    </div>
  </div>
</section>

<!-- ════════════════════════════════════════════
     QUICK TOOLS
════════════════════════════════════════════ -->
<section class="relative py-16 bg-white">
  <div class="max-w-7xl mx-auto px-6">

    <div class="text-center mb-12 reveal">
      <span class="inline-block text-xs font-bold uppercase tracking-widest text-candlelight-600 mb-3">Quick Access</span>
      <h2 class="font-display font-bold text-4xl md:text-5xl text-navy-900 mb-4">
        Tools & <span class="gold-text">Assessments</span>
      </h2>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
      <?php
      $tools = [
        ['title'=>'Autism Screening Checklist','icon'=>'fa-clipboard-check','color'=>'from-blue-500 to-blue-700','desc'=>'Early signs checklist by age group','link'=>'#autism-signs'],
        ['title'=>'ADHD Symptom Tracker','icon'=>'fa-tasks','color'=>'from-orange-500 to-orange-700','desc'=>'Track behaviors and patterns','link'=>'#adhd-resources'],
        ['title'=>'Dyslexia Red Flags','icon'=>'fa-flag','color'=>'from-green-500 to-green-700','desc'=>'Recognize reading difficulties','link'=>'#dyslexia-resources'],
        ['title'=>'IEP Guide','icon'=>'fa-file-alt','color'=>'from-purple-500 to-purple-700','desc'=>'Navigating special education plans','link'=>'#education-resources'],
      ];
      foreach($tools as $i => $t): ?>
      <a href="<?= $t['link'] ?>" class="tool-card reveal block bg-gradient-to-br <?= $t['color'] ?> rounded-2xl p-7 text-white group"
         style="transition-delay:<?= $i*0.08 ?>s">
        <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center text-2xl mb-4 group-hover:bg-white/30 transition-all duration-300">
          <i class="fas <?= $t['icon'] ?>"></i>
        </div>
        <h3 class="font-bold text-lg mb-2"><?= $t['title'] ?></h3>
        <p class="text-white/80 text-sm mb-4"><?= $t['desc'] ?></p>
        <div class="flex items-center gap-2 text-sm font-semibold">
          Access Tool <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform duration-300"></i>
        </div>
      </a>
      <?php endforeach; ?>
    </div>

  </div>
</section>

<!-- ════════════════════════════════════════════
     RESOURCES GRID
════════════════════════════════════════════ -->
<section class="relative py-20 bg-gray-50">
  <div class="max-w-7xl mx-auto px-6">

    <div class="text-center mb-12 reveal">
      <span class="inline-block text-xs font-bold uppercase tracking-widest text-candlelight-600 mb-3">Resource Library</span>
      <h2 class="font-display font-bold text-4xl md:text-5xl text-navy-900 mb-4">
        Browse by <span class="gold-text">Topic</span>
      </h2>
    </div>

    <div id="resources-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <?php
      $resources = [
        // Autism resources
        ['title'=>'Early Signs of Autism','cat'=>'autism','cat_label'=>'Autism','icon'=>'fa-baby','desc'=>'Learn the developmental milestones and early warning signs from 6 months to 24 months.','link'=>'#autism-signs','color'=>'bg-blue-50 border-blue-100','icon_bg'=>'bg-blue-100 text-blue-600'],
        ['title'=>'Understanding ABA Therapy','cat'=>'autism','cat_label'=>'Autism','icon'=>'fa-brain','desc'=>'What Applied Behavior Analysis is and how it helps children with autism develop skills.','link'=>'autism.php','color'=>'bg-blue-50 border-blue-100','icon_bg'=>'bg-blue-100 text-blue-600'],
        ['title'=>'Sensory Processing Issues','cat'=>'autism','cat_label'=>'Autism','icon'=>'fa-hand-sparkles','desc'=>'Recognizing and managing sensory overload, seeking, and avoidance behaviors.','link'=>'https://blog.candlelightspecialneeds.org/sensory-overload-impacts-of-sensory-overload-on-individuals-with-autism/','color'=>'bg-blue-50 border-blue-100','icon_bg'=>'bg-blue-100 text-blue-600'],
        
        // ADHD resources
        ['title'=>'ADHD Symptom Guide','cat'=>'adhd','cat_label'=>'ADHD','icon'=>'fa-bolt','desc'=>'Complete breakdown of inattentive, hyperactive, and combined ADHD presentations.','link'=>'https://blog.candlelightspecialneeds.org/demystifying-adhd-a-detailed-how-to-guide/','color'=>'bg-orange-50 border-orange-100','icon_bg'=>'bg-orange-100 text-orange-600'],
        ['title'=>'Managing Challenging Behaviors','cat'=>'adhd','cat_label'=>'ADHD','icon'=>'fa-child','desc'=>'Practical strategies for handling impulsivity, defiance, and emotional dysregulation.','link'=>'https://blog.candlelightspecialneeds.org/managing-challenging-behaviors-in-children-with-special-needs-understanding-triggers-and-strategies/','color'=>'bg-orange-50 border-orange-100','icon_bg'=>'bg-orange-100 text-orange-600'],
        ['title'=>'Social Stories for Emotion Regulation','cat'=>'adhd','cat_label'=>'ADHD','icon'=>'fa-book-open','desc'=>'Using social stories to teach emotional understanding and appropriate responses.','link'=>'https://blog.candlelightspecialneeds.org/how-social-stories-help-children-with-autism-adhd-manage-emotions/','color'=>'bg-orange-50 border-orange-100','icon_bg'=>'bg-orange-100 text-orange-600'],
        
        // Dyslexia resources
        ['title'=>'Signs of Dyslexia by Age','cat'=>'dyslexia','cat_label'=>'Dyslexia','icon'=>'fa-book-reader','desc'=>'Age-specific indicators from preschool through teens and adults.','link'=>'dyslexia.php','color'=>'bg-green-50 border-green-100','icon_bg'=>'bg-green-100 text-green-600'],
        ['title'=>'Reading Intervention Strategies','cat'=>'dyslexia','cat_label'=>'Dyslexia','icon'=>'fa-graduation-cap','desc'=>'Evidence-based techniques to support reading development and comprehension.','link'=>'dyslexia.php','color'=>'bg-green-50 border-green-100','icon_bg'=>'bg-green-100 text-green-600'],
        ['title'=>'Assistive Technology for Dyslexia','cat'=>'dyslexia','cat_label'=>'Dyslexia','icon'=>'fa-laptop','desc'=>'Digital tools, apps, and software that help children with reading challenges.','link'=>'dyslexia.php','color'=>'bg-green-50 border-green-100','icon_bg'=>'bg-green-100 text-green-600'],
        
        // Parent resources
        ['title'=>'Parenting Guide for Special Needs','cat'=>'parents','cat_label'=>'For Parents','icon'=>'fa-users','desc'=>'Essential strategies, self-care tips, and emotional support for parents and caregivers.','link'=>'https://blog.candlelightspecialneeds.org/empowering-parents-understanding-and-supporting-children-with-autism-adhd-and-dyslexia/','color'=>'bg-purple-50 border-purple-100','icon_bg'=>'bg-purple-100 text-purple-600'],
        ['title'=>'Building Independence','cat'=>'parents','cat_label'=>'For Parents','icon'=>'fa-star','desc'=>'Teaching life skills, self-advocacy, and promoting autonomy at every age.','link'=>'https://blog.candlelightspecialneeds.org/raising-independent-children-on-the-autism-spectrum-a-parents-guide/','color'=>'bg-purple-50 border-purple-100','icon_bg'=>'bg-purple-100 text-purple-600'],
        ['title'=>'Communication Strategies','cat'=>'parents','cat_label'=>'For Parents','icon'=>'fa-comments','desc'=>'Techniques to reduce communication overload and improve connection.','link'=>'https://blog.candlelightspecialneeds.org/understanding-and-managing-communication-overload-in-children-on-the-spectrum/','color'=>'bg-purple-50 border-purple-100','icon_bg'=>'bg-purple-100 text-purple-600'],
        
        // Therapy resources
        ['title'=>'Music Therapy Benefits','cat'=>'therapy','cat_label'=>'Therapy','icon'=>'fa-music','desc'=>'How music supports speech, language, and emotional development.','link'=>'https://blog.candlelightspecialneeds.org/music-therapy-a-powerful-tool-for-enhancing-speech-and-language-development/','color'=>'bg-pink-50 border-pink-100','icon_bg'=>'bg-pink-100 text-pink-600'],
        ['title'=>'Understanding Joint Attention','cat'=>'therapy','cat_label'=>'Therapy','icon'=>'fa-eye','desc'=>'The foundation of social communication and how to build it.','link'=>'https://blog.candlelightspecialneeds.org/joint-attention/','color'=>'bg-pink-50 border-pink-100','icon_bg'=>'bg-pink-100 text-pink-600'],
        ['title'=>'Sensory Seeking Support','cat'=>'therapy','cat_label'=>'Therapy','icon'=>'fa-hands','desc'=>'Strategies to support children who actively pursue sensory input.','link'=>'https://blog.candlelightspecialneeds.org/sensory-seeking-understanding-and-support-strategies/','color'=>'bg-pink-50 border-pink-100','icon_bg'=>'bg-pink-100 text-pink-600'],
        
        // Education resources
        ['title'=>'IEP Development Guide','cat'=>'education','cat_label'=>'Education','icon'=>'fa-file-contract','desc'=>'Step-by-step guide to creating effective Individualized Education Programs.','link'=>'what-we-offer.php','color'=>'bg-indigo-50 border-indigo-100','icon_bg'=>'bg-indigo-100 text-indigo-600'],
        ['title'=>'Classroom Accommodations','cat'=>'education','cat_label'=>'Education','icon'=>'fa-chalkboard','desc'=>'Common accommodations and modifications for different learning needs.','link'=>'what-we-offer.php','color'=>'bg-indigo-50 border-indigo-100','icon_bg'=>'bg-indigo-100 text-indigo-600'],
        ['title'=>'Learning Support Tips','cat'=>'education','cat_label'=>'Education','icon'=>'fa-lightbulb','desc'=>'Practical techniques for supporting different learning styles at home and school.','link'=>'https://blog.candlelightspecialneeds.org/practical-support-tips-for-how-children-with-autism-adhd-and-dyslexia-learn/','color'=>'bg-indigo-50 border-indigo-100','icon_bg'=>'bg-indigo-100 text-indigo-600'],
      ];

      foreach($resources as $i => $r): ?>
      <article class="resource-card reveal bg-white rounded-2xl border-2 <?= $r['color'] ?> overflow-hidden"
               data-cat="<?= $r['cat'] ?>"
               style="transition-delay:<?= min($i * 0.05, 0.5) ?>s">
        <div class="p-6">
          <div class="flex items-start justify-between mb-4">
            <div class="w-12 h-12 rounded-xl <?= $r['icon_bg'] ?> flex items-center justify-center text-xl">
              <i class="fas <?= $r['icon'] ?>"></i>
            </div>
            <span class="px-3 py-1 rounded-full bg-gray-100 text-gray-600 text-xs font-bold uppercase"><?= $r['cat_label'] ?></span>
          </div>
          <h3 class="font-display font-bold text-xl text-navy-900 mb-3 leading-snug"><?= $r['title'] ?></h3>
          <p class="text-gray-600 text-sm leading-relaxed mb-5"><?= $r['desc'] ?></p>
          <a href="<?= $r['link'] ?>" target="<?= strpos($r['link'],'http')===0 ? '_blank' : '_self' ?>"
             class="inline-flex items-center gap-2 text-candlelight-600 font-bold text-sm hover:text-candlelight-700 transition-colors group">
            Read More <i class="fas fa-arrow-right text-xs group-hover:translate-x-1 transition-transform duration-300"></i>
          </a>
        </div>
      </article>
      <?php endforeach; ?>
    </div>

    <!-- No results -->
    <div id="no-results" class="hidden text-center py-16">
      <div class="w-20 h-20 rounded-full bg-gray-100 flex items-center justify-center mx-auto mb-4">
        <i class="fas fa-search text-gray-400 text-2xl"></i>
      </div>
      <h3 class="font-bold text-gray-700 text-xl mb-2">No resources found</h3>
      <p class="text-gray-400">Try a different category or search term.</p>
    </div>

  </div>
</section>

<!-- ════════════════════════════════════════════
     FEATURED: AUTISM SIGNS (from original content)
════════════════════════════════════════════ -->
<section id="autism-signs" class="relative py-24 bg-white">
  <div class="max-w-4xl mx-auto px-6">

    <div class="reveal mb-12">
      <span class="inline-block px-4 py-2 rounded-full bg-blue-100 text-blue-700 text-xs font-bold uppercase tracking-wider mb-4">Featured Guide</span>
      <h2 class="font-display font-bold text-4xl md:text-5xl text-navy-900 mb-4">
        Learn the Early <span class="gold-text">Signs of Autism</span>
      </h2>
      <p class="text-gray-500 text-lg leading-relaxed">
        One of the most important things you can do as a parent or caregiver is to learn the early signs of autism and become familiar with the typical developmental milestones that your child should be reaching.
      </p>
    </div>

    <div class="reveal space-y-8">

      <!-- Age groups -->
      <div class="bg-blue-50 rounded-2xl p-8 border border-blue-100">
        <h3 class="font-bold text-navy-900 text-xl mb-6 flex items-center gap-3">
          <span class="w-10 h-10 rounded-xl bg-blue-600 text-white flex items-center justify-center text-sm font-bold">6m</span>
          By 6 Months
        </h3>
        <ul class="space-y-3">
          <li class="flex items-start gap-3">
            <i class="fas fa-exclamation-circle text-blue-600 mt-0.5 flex-shrink-0"></i>
            <span class="text-gray-700">Few or no big smiles or other warm, joyful and engaging expressions</span>
          </li>
          <li class="flex items-start gap-3">
            <i class="fas fa-exclamation-circle text-blue-600 mt-0.5 flex-shrink-0"></i>
            <span class="text-gray-700">Limited or no eye contact</span>
          </li>
        </ul>
      </div>

      <div class="bg-blue-50 rounded-2xl p-8 border border-blue-100">
        <h3 class="font-bold text-navy-900 text-xl mb-6 flex items-center gap-3">
          <span class="w-10 h-10 rounded-xl bg-blue-600 text-white flex items-center justify-center text-sm font-bold">9m</span>
          By 9 Months
        </h3>
        <ul class="space-y-3">
          <li class="flex items-start gap-3">
            <i class="fas fa-exclamation-circle text-blue-600 mt-0.5 flex-shrink-0"></i>
            <span class="text-gray-700">Little or no back-and-forth sharing of sounds, smiles or other facial expressions</span>
          </li>
        </ul>
      </div>

      <div class="bg-blue-50 rounded-2xl p-8 border border-blue-100">
        <h3 class="font-bold text-navy-900 text-xl mb-6 flex items-center gap-3">
          <span class="w-10 h-10 rounded-xl bg-blue-600 text-white flex items-center justify-center text-sm font-bold">12m</span>
          By 12 Months
        </h3>
        <ul class="space-y-3">
          <li class="flex items-start gap-3">
            <i class="fas fa-exclamation-circle text-blue-600 mt-0.5 flex-shrink-0"></i>
            <span class="text-gray-700">Little or no babbling</span>
          </li>
          <li class="flex items-start gap-3">
            <i class="fas fa-exclamation-circle text-blue-600 mt-0.5 flex-shrink-0"></i>
            <span class="text-gray-700">Little or no back-and-forth gestures such as pointing, showing, reaching or waving</span>
          </li>
          <li class="flex items-start gap-3">
            <i class="fas fa-exclamation-circle text-blue-600 mt-0.5 flex-shrink-0"></i>
            <span class="text-gray-700">Little or no response to name</span>
          </li>
        </ul>
      </div>

      <div class="bg-blue-50 rounded-2xl p-8 border border-blue-100">
        <h3 class="font-bold text-navy-900 text-xl mb-6 flex items-center gap-3">
          <span class="w-10 h-10 rounded-xl bg-blue-600 text-white flex items-center justify-center text-sm font-bold">16m</span>
          By 16 Months
        </h3>
        <ul class="space-y-3">
          <li class="flex items-start gap-3">
            <i class="fas fa-exclamation-circle text-blue-600 mt-0.5 flex-shrink-0"></i>
            <span class="text-gray-700">Very few or no words</span>
          </li>
        </ul>
      </div>

      <div class="bg-blue-50 rounded-2xl p-8 border border-blue-100">
        <h3 class="font-bold text-navy-900 text-xl mb-6 flex items-center gap-3">
          <span class="w-10 h-10 rounded-xl bg-blue-600 text-white flex items-center justify-center text-sm font-bold">24m</span>
          By 24 Months
        </h3>
        <ul class="space-y-3">
          <li class="flex items-start gap-3">
            <i class="fas fa-exclamation-circle text-blue-600 mt-0.5 flex-shrink-0"></i>
            <span class="text-gray-700">Very few or no meaningful, two-word phrases (not including imitating or repeating)</span>
          </li>
        </ul>
      </div>

      <div class="bg-red-50 rounded-2xl p-8 border border-red-200">
        <h3 class="font-bold text-navy-900 text-xl mb-6 flex items-center gap-3">
          <i class="fas fa-exclamation-triangle text-red-600 text-lg"></i>
          At Any Age — Red Flags
        </h3>
        <ul class="space-y-3">
          <?php
          $redflags = [
            'Loss of previously acquired speech, babbling or social skills',
            'Avoidance of eye contact',
            'Persistent preference for solitude',
            'Difficulty understanding other people\'s feelings',
            'Delayed language development',
            'Persistent repetition of words or phrases (echolalia)',
            'Resistance to minor changes in routine or surroundings',
            'Restricted interests',
            'Repetitive behaviors (flapping, rocking, spinning, etc.)',
            'Unusual and intense reactions to sounds, smells, tastes, textures, lights and/or colors',
          ];
          foreach($redflags as $flag): ?>
          <li class="flex items-start gap-3">
            <i class="fas fa-flag text-red-600 mt-0.5 flex-shrink-0"></i>
            <span class="text-gray-700"><?= $flag ?></span>
          </li>
          <?php endforeach; ?>
        </ul>
      </div>

      <!-- Important note -->
      <div class="bg-navy-900 rounded-2xl p-8 text-white">
        <div class="flex items-start gap-4">
          <div class="w-12 h-12 rounded-xl bg-candlelight-500 flex items-center justify-center flex-shrink-0">
            <i class="fas fa-info text-white text-xl"></i>
          </div>
          <div>
            <h3 class="font-bold text-xl mb-3">Important to Remember</h3>
            <p class="text-gray-300 leading-relaxed mb-4">
              Not all children with autism show all the signs. Many children who <em>don\'t</em> have autism show a few. <strong class="text-white">That\'s why professional evaluation is crucial.</strong>
            </p>
            <p class="text-gray-300 leading-relaxed">
              Recent research confirms that appropriate screening can determine whether a child is at risk for autism as young as one year. While every child develops differently, we also know that <strong class="text-candlelight-400">early treatment improves outcomes, often dramatically</strong>.
            </p>
          </div>
        </div>
      </div>

    </div>

  </div>
</section>

<!-- ════════════════════════════════════════════
     CTA SECTION
════════════════════════════════════════════ -->
<section class="relative py-24 overflow-hidden bg-gradient-to-br from-candlelight-500 via-candlelight-600 to-candlelight-700">
  <div class="absolute inset-0 opacity-10"
    style="background-image:url(\'data:image/svg+xml,%3Csvg viewBox=\'0 0 256 256\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cfilter id=\'n\'%3E%3CfeTurbulence type=\'fractalNoise\' baseFrequency=\'0.9\' numOctaves=\'4\' stitchTiles=\'stitch\'/%3E%3C/filter%3E%3Crect width=\'100%25\' height=\'100%25\' filter=\'url(%23n)\' opacity=\'1\'/%3E%3C/svg%3E\');"></div>

  <div class="relative max-w-4xl mx-auto px-6 text-center reveal">
    <h2 class="font-display font-bold text-4xl md:text-6xl text-navy-900 mb-6 leading-tight">
      Need Personalized<br/>Guidance?
    </h2>
    <p class="text-navy-800/80 text-xl max-w-2xl mx-auto mb-12">
      Our team of specialists is here to help you navigate your child\'s unique journey. Get in touch for a free consultation.
    </p>
    <div class="flex flex-wrap justify-center gap-4">
      <a href="contact.php"
         class="inline-flex items-center gap-2 px-10 py-5 rounded-full bg-navy-900 text-white font-bold text-lg hover:bg-navy-800 transition-all duration-300 shadow-xl">
        <i class="fas fa-phone-alt"></i> Contact Our Team
      </a>
      <a href="what-we-offer.php"
         class="inline-flex items-center gap-2 px-10 py-5 rounded-full border-2 border-navy-900 text-navy-900 font-bold text-lg hover:bg-navy-900 hover:text-white transition-all duration-300">
        <i class="fas fa-hands-helping"></i> Our Services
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
    entries.forEach(e => {
      if (e.isIntersecting) {
        e.target.classList.add('visible');
        revObs.unobserve(e.target);
      }
    });
  }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });

  document.querySelectorAll('.reveal').forEach(el => revObs.observe(el));

  /* ── Hero entrance ── */
  document.addEventListener('DOMContentLoaded', () => {
    [['.hero-eye',0],['.hero-h1',140],['.hero-p',280],['.hero-search',420]].forEach(([sel, d]) => {
      const el = document.querySelector(sel);
      if (!el) return;
      el.style.transition = 'opacity .85s cubic-bezier(0.22,1,0.36,1), transform .85s cubic-bezier(0.22,1,0.36,1)';
      el.style.transform  = 'translateY(22px)';
      setTimeout(() => {
        el.style.transform = 'translateY(0)';
        el.style.opacity = '1';
      }, d);
    });
  });

  /* ── Category filter ── */
  document.querySelectorAll('.cat-pill').forEach(pill => {
    pill.addEventListener('click', () => {
      const cat = pill.dataset.cat;

      document.querySelectorAll('.cat-pill').forEach(p => p.classList.remove('active'));
      pill.classList.add('active');

      const cards = document.querySelectorAll('#resources-grid article');
      let visible = 0;

      cards.forEach(card => {
        const show = cat === 'all' || card.dataset.cat === cat;
        card.style.display = show ? '' : 'none';
        if (show) visible++;
      });

      document.getElementById('no-results').classList.toggle('hidden', visible > 0);
      document.getElementById('resources-grid').scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
  });

  /* ── Search ── */
  const searchInput = document.getElementById('resource-search');
  if (searchInput) {
    searchInput.addEventListener('input', function() {
      const q = this.value.toLowerCase().trim();
      const cards = document.querySelectorAll('#resources-grid article');
      let visible = 0;

      cards.forEach(card => {
        const title = card.querySelector('h3')?.textContent.toLowerCase() || '';
        const desc  = card.querySelector('p')?.textContent.toLowerCase() || '';
        const show  = !q || title.includes(q) || desc.includes(q);

        card.style.display = show ? '' : 'none';
        if (show) visible++;
      });

      document.getElementById('no-results').classList.toggle('hidden', visible > 0);

      if (q) {
        document.querySelectorAll('.cat-pill').forEach(p => p.classList.remove('active'));
      } else {
        document.querySelector('.cat-pill[data-cat="all"]')?.classList.add('active');
      }
    });
  }
</script>

<?php include './includes/footer.php'; ?>