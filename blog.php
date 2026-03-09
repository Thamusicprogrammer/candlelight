<?php include './includes/header.php'; ?>

<style>
  /* ── Design tokens ── */
  :root {
    --cl-gold:     #FFA726;
    --cl-gold-d:   #FB8C00;
    --cl-navy:     #1A237E;
    --cl-navy-m:   #283593;
    --cl-navy-l:   #3949AB;
  }

  .gold-text {
    background: linear-gradient(135deg, var(--cl-gold) 0%, var(--cl-gold-d) 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
  }

  /* ── Featured post tilt card ── */
  .featured-card {
    transition: transform 0.5s cubic-bezier(0.22,1,0.36,1), box-shadow 0.5s ease;
  }
  .featured-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 40px 80px -20px rgba(26,35,126,.25);
  }

  /* ── Blog grid cards ── */
  .blog-card {
    transition: transform 0.4s cubic-bezier(0.22,1,0.36,1), box-shadow 0.4s ease;
  }
  .blog-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 30px 60px -12px rgba(26,35,126,.18);
  }
  .blog-card .card-img {
    transition: transform 0.6s cubic-bezier(0.22,1,0.36,1);
    overflow: hidden;
  }
  .blog-card:hover .card-img img {
    transform: scale(1.06);
  }
  .blog-card .read-more-arrow {
    transition: transform 0.3s ease;
  }
  .blog-card:hover .read-more-arrow {
    transform: translateX(6px);
  }

  /* ── Category pill ── */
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

  /* ── Sidebar topic card ── */
  .topic-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }
  .topic-card:hover {
    transform: translateX(6px);
    box-shadow: -4px 0 0 0 var(--cl-gold);
  }

  /* ── Newsletter input glow ── */
  .newsletter-input:focus {
    outline: none;
    box-shadow: 0 0 0 3px rgba(255,167,38,.3);
  }

  /* ── Scroll reveal ── */
  .reveal {
    opacity: 0;
    transform: translateY(28px);
    transition: opacity .65s ease, transform .65s ease;
  }
  .reveal.visible {
    opacity: 1;
    transform: none;
  }

  /* ── Pagination ── */
  .page-btn {
    transition: all 0.25s ease;
  }
  .page-btn.active,
  .page-btn:hover {
    background: linear-gradient(135deg, var(--cl-gold), var(--cl-gold-d));
    color: white;
    border-color: transparent;
  }

  /* ── Progress bar on hero ── */
  @keyframes progressBar {
    from { width: 0%; }
    to   { width: 100%; }
  }

  /* ── Skeleton loading ── */
  @keyframes shimmer {
    0%   { background-position: -800px 0; }
    100% { background-position: 800px 0;  }
  }
  .skeleton {
    background: linear-gradient(90deg, #f0f0f0 25%, #e8e8e8 50%, #f0f0f0 75%);
    background-size: 800px 100%;
    animation: shimmer 1.5s infinite;
    border-radius: 8px;
  }
</style>

<!-- ════════════════════════════
     HERO
════════════════════════════ -->
<section class="relative pt-32 pb-20 overflow-hidden bg-gradient-to-br from-navy-900 via-navy-800 to-navy-900">

  <!-- BG grid -->
  <div class="absolute inset-0 opacity-5 pointer-events-none"
    style="background-image:linear-gradient(rgba(255,255,255,.4) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.4) 1px,transparent 1px);background-size:60px 60px;"></div>
  <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-candlelight-500/10 rounded-full blur-3xl translate-x-1/3 -translate-y-1/3 pointer-events-none"></div>
  <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-navy-600/30 rounded-full blur-3xl -translate-x-1/4 translate-y-1/4 pointer-events-none"></div>

  <div class="relative max-w-7xl mx-auto px-6">
    <div class="max-w-3xl">
      <span class="hero-eye inline-flex items-center gap-2 px-4 py-2 rounded-full bg-candlelight-500/15 border border-candlelight-500/30 text-candlelight-300 text-sm font-semibold mb-6 opacity-0">
        <span class="w-2 h-2 rounded-full bg-candlelight-400 animate-pulse"></span>
        Knowledge & Stories
      </span>
      <h1 class="hero-h1 font-display font-bold text-5xl md:text-7xl text-white leading-[1.05] mb-5 opacity-0">
        Our <span class="gold-text">Blog</span>
      </h1>
      <p class="hero-p text-xl text-gray-300 leading-relaxed max-w-xl mb-10 opacity-0">
        Insights, guides, and stories to help families, educators, and caregivers support children with special needs.
      </p>

      <!-- Search bar -->
      <div class="hero-search relative max-w-lg opacity-0">
        <input
          type="text"
          id="blog-search"
          placeholder="Search articles..."
          class="w-full pl-5 pr-14 py-4 rounded-2xl bg-white/10 backdrop-blur-sm border border-white/20 text-white placeholder-white/40 text-base focus:outline-none focus:border-candlelight-400 focus:bg-white/15 transition-all duration-300"
        />
        <button class="absolute right-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-xl bg-candlelight-500 hover:bg-candlelight-600 text-white flex items-center justify-center transition-all duration-200">
          <i class="fas fa-search text-sm"></i>
        </button>
      </div>
    </div>
  </div>
</section>

<!-- ════════════════════════════
     FEATURED POST
════════════════════════════ -->
<section class="relative -mt-8 z-10 max-w-7xl mx-auto px-6 mb-4">
  <a href="https://blog.candlelightspecialneeds.org/how-toxins-affect-children-on-the-spectrum/" target="_blank"
     class="featured-card group block bg-navy-900 rounded-3xl overflow-hidden shadow-2xl">
    <div class="grid grid-cols-1 lg:grid-cols-2">

      <!-- Image side -->
      <div class="relative h-72 lg:h-auto overflow-hidden bg-gradient-to-br from-candlelight-800 to-navy-800 flex items-center justify-center min-h-[300px]">
        <div class="absolute inset-0 bg-gradient-to-br from-candlelight-600/30 to-navy-900/60"></div>
        <div class="relative z-10 text-center p-10">
          <div class="w-20 h-20 rounded-full bg-candlelight-500/20 border border-candlelight-500/30 flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-flask text-candlelight-300 text-3xl"></i>
          </div>
          <span class="text-candlelight-300 font-semibold text-sm uppercase tracking-widest">Featured Article</span>
        </div>
        <!-- Decorative circles -->
        <div class="absolute top-8 right-8 w-32 h-32 border border-white/10 rounded-full"></div>
        <div class="absolute bottom-8 left-8 w-20 h-20 border border-candlelight-500/20 rounded-full"></div>
      </div>

      <!-- Content side -->
      <div class="p-10 lg:p-14 flex flex-col justify-center">
        <div class="flex items-center gap-3 mb-4">
          <span class="px-3 py-1 rounded-full bg-candlelight-500/20 text-candlelight-400 text-xs font-bold uppercase tracking-wider">Latest Post</span>
          <span class="text-gray-500 text-sm">January 23, 2026</span>
        </div>
        <h2 class="font-display font-bold text-2xl md:text-3xl text-white mb-4 leading-tight group-hover:text-candlelight-300 transition-colors duration-300">
          How Toxins Affect Children on the Spectrum
        </h2>
        <p class="text-gray-400 leading-relaxed mb-8">
          Environmental toxins found in air, water, food, and household products interfere with normal biological processes. For children on the autism spectrum, even low-level exposure may contribute to challenges with attention, communication, and development.
        </p>
        <div class="flex items-center gap-3 text-candlelight-400 font-semibold">
          Read Full Article
          <i class="fas fa-arrow-right read-more-arrow transition-transform duration-300 group-hover:translate-x-2"></i>
        </div>
      </div>
    </div>
  </a>
</section>

<!-- ════════════════════════════
     CATEGORY FILTER + GRID
════════════════════════════ -->
<section class="relative py-16 bg-white">
  <div class="max-w-7xl mx-auto px-6">

    <!-- Category Pills -->
    <div class="flex flex-wrap gap-3 mb-12 reveal">
      <button class="cat-pill active px-5 py-2 rounded-full border-2 border-gray-200 text-gray-700 text-sm font-semibold" data-cat="all">All Posts</button>
      <button class="cat-pill px-5 py-2 rounded-full border-2 border-gray-200 text-gray-700 text-sm font-semibold" data-cat="autism">Autism</button>
      <button class="cat-pill px-5 py-2 rounded-full border-2 border-gray-200 text-gray-700 text-sm font-semibold" data-cat="adhd">ADHD</button>
      <button class="cat-pill px-5 py-2 rounded-full border-2 border-gray-200 text-gray-700 text-sm font-semibold" data-cat="dyslexia">Dyslexia</button>
      <button class="cat-pill px-5 py-2 rounded-full border-2 border-gray-200 text-gray-700 text-sm font-semibold" data-cat="therapy">Therapy</button>
      <button class="cat-pill px-5 py-2 rounded-full border-2 border-gray-200 text-gray-700 text-sm font-semibold" data-cat="parents">For Parents</button>
      <button class="cat-pill px-5 py-2 rounded-full border-2 border-gray-200 text-gray-700 text-sm font-semibold" data-cat="stories">Stories</button>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

      <!-- ── MAIN BLOG GRID ── -->
      <div class="lg:col-span-2">
        <div id="blog-grid" class="grid grid-cols-1 md:grid-cols-2 gap-6">

          <?php
          $posts = [
            [
              'title'   => 'Practical Support Tips for How Children with Autism, ADHD and Dyslexia Learn',
              'excerpt' => 'No two brains learn the same way. For children with Autism, ADHD, or Dyslexia, learning isn\'t just about sitting still — discover evidence-based techniques that actually work.',
              'date'    => 'Oct 29, 2025',
              'cat'     => 'autism',
              'cat_label' => 'Autism & ADHD',
              'icon'    => 'fa-graduation-cap',
              'color'   => 'from-blue-500/20 to-purple-500/20',
              'icon_bg' => 'bg-blue-500/20',
              'icon_col'=> 'text-blue-300',
              'url'     => 'https://blog.candlelightspecialneeds.org/practical-support-tips-for-how-children-with-autism-adhd-and-dyslexia-learn/',
            ],
            [
              'title'   => 'Sensory Seeking: Understanding and Support Strategies',
              'excerpt' => 'Sensory seeking refers to behaviors where individuals actively pursue intense sensory experiences. Learn how to recognize and support these behaviors effectively.',
              'date'    => 'Sep 2025',
              'cat'     => 'therapy',
              'cat_label' => 'Therapy',
              'icon'    => 'fa-hand-sparkles',
              'color'   => 'from-candlelight-500/20 to-orange-500/20',
              'icon_bg' => 'bg-candlelight-500/20',
              'icon_col'=> 'text-candlelight-300',
              'url'     => 'https://blog.candlelightspecialneeds.org/sensory-seeking-understanding-and-support-strategies/',
            ],
            [
              'title'   => 'Breaking Stigma in Sokoto: Candlelight Foundation\'s 2-Day Awareness Campaign',
              'excerpt' => 'Families travelled for hours — some squeezed into the boot of a bus — just to find hope for their children. The story of our Sokoto outreach campaign.',
              'date'    => 'Sep 8, 2025',
              'cat'     => 'stories',
              'cat_label' => 'Stories',
              'icon'    => 'fa-map-marker-alt',
              'color'   => 'from-green-500/20 to-teal-500/20',
              'icon_bg' => 'bg-green-500/20',
              'icon_col'=> 'text-green-300',
              'url'     => 'https://blog.candlelightspecialneeds.org/breaking-stigma-in-sokoto-candlelight-foundations-2-day-awareness-campaign/',
            ],
            [
              'title'   => 'Transforming Lives Through Therapy: Your Support Lights the Way',
              'excerpt' => 'Through behavioral, occupational, and speech therapy, we are lighting the way for children with special needs — and your support makes it possible.',
              'date'    => 'Aug 13, 2025',
              'cat'     => 'therapy',
              'cat_label' => 'Therapy',
              'icon'    => 'fa-heart',
              'color'   => 'from-rose-500/20 to-pink-500/20',
              'icon_bg' => 'bg-rose-500/20',
              'icon_col'=> 'text-rose-300',
              'url'     => 'https://blog.candlelightspecialneeds.org/transforming-lives-through-therapy-your-support-lights-the-way/',
            ],
            [
              'title'   => 'The Email I Almost Ignored: How One Small Gift Helped Change Lives',
              'excerpt' => 'The email landed in my inbox like so many others. I almost scrolled past. But then a phrase caught my eye: "free therapies for children with special needs."',
              'date'    => 'Jun 12, 2025',
              'cat'     => 'stories',
              'cat_label' => 'Stories',
              'icon'    => 'fa-envelope-open-text',
              'color'   => 'from-violet-500/20 to-indigo-500/20',
              'icon_bg' => 'bg-violet-500/20',
              'icon_col'=> 'text-violet-300',
              'url'     => 'https://blog.candlelightspecialneeds.org/the-email-i-almost-ignored-how-one-small-gift-helped-change-lives/',
            ],
            [
              'title'   => 'Speech & Learning App for Children with Special Needs: Candlelight Voice',
              'excerpt' => 'Introducing the Candlelight Voice App — an interactive tool created to support children with speech challenges and special learning needs using technology.',
              'date'    => 'May 16, 2025',
              'cat'     => 'therapy',
              'cat_label' => 'Technology',
              'icon'    => 'fa-microphone',
              'color'   => 'from-cyan-500/20 to-sky-500/20',
              'icon_bg' => 'bg-cyan-500/20',
              'icon_col'=> 'text-cyan-300',
              'url'     => 'https://blog.candlelightspecialneeds.org/speech-learning-app-for-children-with-special-needs-candlelight-voice/',
            ],
            [
              'title'   => 'How Social Stories Help Children with Autism & ADHD Manage Emotions',
              'excerpt' => 'Social Stories are a simple yet powerful tool that fosters emotional regulation, social understanding, and positive behaviour for children with Autism and ADHD.',
              'date'    => 'Apr 17, 2025',
              'cat'     => 'autism',
              'cat_label' => 'Autism & ADHD',
              'icon'    => 'fa-book-open',
              'color'   => 'from-blue-500/20 to-indigo-500/20',
              'icon_bg' => 'bg-blue-500/20',
              'icon_col'=> 'text-blue-300',
              'url'     => 'https://blog.candlelightspecialneeds.org/how-social-stories-help-children-with-autism-adhd-manage-emotions/',
            ],
            [
              'title'   => 'Understanding and Managing Communication Overload in Children on the Spectrum',
              'excerpt' => 'For children on the spectrum, communication can often feel overwhelming. Recognizing these struggles and providing supportive strategies empowers both children and parents.',
              'date'    => 'Dec 13, 2024',
              'cat'     => 'autism',
              'cat_label' => 'Autism',
              'icon'    => 'fa-comments',
              'color'   => 'from-purple-500/20 to-violet-500/20',
              'icon_bg' => 'bg-purple-500/20',
              'icon_col'=> 'text-purple-300',
              'url'     => 'https://blog.candlelightspecialneeds.org/understanding-and-managing-communication-overload-in-children-on-the-spectrum/',
            ],
            [
              'title'   => 'Managing Challenging Behaviors in Children with Special Needs',
              'excerpt' => 'Understanding triggers is the first step. With the right information and effective strategies, parents can create a more supportive environment for their child.',
              'date'    => 'Nov 12, 2024',
              'cat'     => 'parents',
              'cat_label' => 'For Parents',
              'icon'    => 'fa-child',
              'color'   => 'from-amber-500/20 to-yellow-500/20',
              'icon_bg' => 'bg-amber-500/20',
              'icon_col'=> 'text-amber-300',
              'url'     => 'https://blog.candlelightspecialneeds.org/managing-challenging-behaviors-in-children-with-special-needs-understanding-triggers-and-strategies/',
            ],
            [
              'title'   => 'Demystifying ADHD: A Detailed How-To Guide',
              'excerpt' => 'A comprehensive guide exploring ADHD symptoms, causes, diagnosis, treatment strategies, and practical coping mechanisms for children and families.',
              'date'    => 'Mar 7, 2024',
              'cat'     => 'adhd',
              'cat_label' => 'ADHD',
              'icon'    => 'fa-bolt',
              'color'   => 'from-orange-500/20 to-red-500/20',
              'icon_bg' => 'bg-orange-500/20',
              'icon_col'=> 'text-orange-300',
              'url'     => 'https://blog.candlelightspecialneeds.org/demystifying-adhd-a-detailed-how-to-guide/',
            ],
            [
              'title'   => 'Understanding ADHD: A Guide for Parents',
              'excerpt' => 'One afternoon, Sarah watched her 8-year-old son jump from one activity to another. His energy was endless. Learn what parents really need to know about ADHD.',
              'date'    => 'Oct 24, 2024',
              'cat'     => 'adhd',
              'cat_label' => 'ADHD',
              'icon'    => 'fa-users',
              'color'   => 'from-yellow-500/20 to-amber-500/20',
              'icon_bg' => 'bg-yellow-500/20',
              'icon_col'=> 'text-yellow-300',
              'url'     => 'https://blog.candlelightspecialneeds.org/understanding-adhd-a-guide-for-parents/',
            ],
            [
              'title'   => 'Raising Independent Children on the Autism Spectrum: A Parent\'s Guide',
              'excerpt' => 'When Maya was diagnosed with autism at four, her parents were overwhelmed. Today she\'s flourishing. This is their story and the strategies that made the difference.',
              'date'    => 'Oct 11, 2024',
              'cat'     => 'autism',
              'cat_label' => 'Autism',
              'icon'    => 'fa-star',
              'color'   => 'from-blue-500/20 to-sky-500/20',
              'icon_bg' => 'bg-blue-500/20',
              'icon_col'=> 'text-blue-300',
              'url'     => 'https://blog.candlelightspecialneeds.org/raising-independent-children-on-the-autism-spectrum-a-parents-guide/',
            ],
            [
              'title'   => 'Sensory Overload: Impacts on Individuals with Autism',
              'excerpt' => 'Sensory overload occurs when one or more senses are overstimulated beyond what the brain can process. Your brain functions like a beautiful, complicated computer system.',
              'date'    => 'Sep 23, 2024',
              'cat'     => 'autism',
              'cat_label' => 'Autism',
              'icon'    => 'fa-brain',
              'color'   => 'from-indigo-500/20 to-blue-500/20',
              'icon_bg' => 'bg-indigo-500/20',
              'icon_col'=> 'text-indigo-300',
              'url'     => 'https://blog.candlelightspecialneeds.org/sensory-overload-impacts-of-sensory-overload-on-individuals-with-autism/',
            ],
            [
              'title'   => 'Music Therapy: A Powerful Tool for Speech and Language Development',
              'excerpt' => 'Music, with its distinct blend of sound and rhythm, has long been acknowledged as an effective therapeutic aid. Discover how it helps children develop communication.',
              'date'    => 'Jul 1, 2024',
              'cat'     => 'therapy',
              'cat_label' => 'Therapy',
              'icon'    => 'fa-music',
              'color'   => 'from-pink-500/20 to-rose-500/20',
              'icon_bg' => 'bg-pink-500/20',
              'icon_col'=> 'text-pink-300',
              'url'     => 'https://blog.candlelightspecialneeds.org/music-therapy-a-powerful-tool-for-enhancing-speech-and-language-development/',
            ],
            [
              'title'   => 'Empowering Parents: Understanding and Supporting Children with Autism, ADHD and Dyslexia',
              'excerpt' => 'Parenting is a profound journey. As a parent of a child with autism, ADHD, or dyslexia, these parents have shown incredible strength, resilience, and love.',
              'date'    => 'Jun 4, 2024',
              'cat'     => 'parents',
              'cat_label' => 'For Parents',
              'icon'    => 'fa-hands-holding-heart',
              'color'   => 'from-emerald-500/20 to-green-500/20',
              'icon_bg' => 'bg-emerald-500/20',
              'icon_col'=> 'text-emerald-300',
              'url'     => 'https://blog.candlelightspecialneeds.org/empowering-parents-understanding-and-supporting-children-with-autism-adhd-and-dyslexia/',
            ],
            [
              'title'   => 'How Society Can Support and Empower Children with Special Needs',
              'excerpt' => 'In a world that values diversity, the inclusion of children with special needs is an important but sometimes overlooked part of societal progress.',
              'date'    => 'Jun 13, 2024',
              'cat'     => 'stories',
              'cat_label' => 'Community',
              'icon'    => 'fa-globe',
              'color'   => 'from-teal-500/20 to-cyan-500/20',
              'icon_bg' => 'bg-teal-500/20',
              'icon_col'=> 'text-teal-300',
              'url'     => 'https://blog.candlelightspecialneeds.org/how-society-can-support-and-empower-children-with-special-needs/',
            ],
          ];

          foreach($posts as $i => $p): ?>
          <article
            class="blog-card reveal bg-white rounded-2xl border border-gray-100 overflow-hidden shadow-sm"
            data-cat="<?= $p['cat'] ?>"
            style="transition-delay:<?= min($i * 0.06, 0.4) ?>s"
          >
            <!-- Coloured image area -->
            <div class="card-img relative h-44 bg-navy-900 overflow-hidden">
              <div class="absolute inset-0 bg-gradient-to-br <?= $p['color'] ?>"></div>
              <div class="absolute inset-0 flex items-center justify-center">
                <div class="w-16 h-16 rounded-2xl <?= $p['icon_bg'] ?> flex items-center justify-center">
                  <i class="fas <?= $p['icon'] ?> text-2xl <?= $p['icon_col'] ?>"></i>
                </div>
              </div>
              <!-- Decorative circles -->
              <div class="absolute top-4 right-4 w-16 h-16 border border-white/10 rounded-full"></div>
              <div class="absolute bottom-4 left-4 w-10 h-10 border border-white/10 rounded-full"></div>
              <!-- Category badge -->
              <div class="absolute top-4 left-4">
                <span class="px-3 py-1 rounded-full bg-black/30 backdrop-blur-sm text-white text-xs font-semibold">
                  <?= $p['cat_label'] ?>
                </span>
              </div>
            </div>

            <!-- Content -->
            <div class="p-6">
              <p class="text-xs text-gray-400 mb-2 font-medium"><?= $p['date'] ?></p>
              <h3 class="font-display font-bold text-navy-900 text-base leading-snug mb-3 line-clamp-2">
                <?= $p['title'] ?>
              </h3>
              <p class="text-gray-500 text-sm leading-relaxed mb-5 line-clamp-3">
                <?= $p['excerpt'] ?>
              </p>
              <a href="<?= $p['url'] ?>" target="_blank"
                 class="inline-flex items-center gap-2 text-candlelight-600 font-bold text-sm hover:text-candlelight-700 transition-colors duration-200">
                Read Article
                <i class="fas fa-arrow-right read-more-arrow text-xs"></i>
              </a>
            </div>
          </article>
          <?php endforeach; ?>

        </div><!-- /blog-grid -->

        <!-- No results message -->
        <div id="no-results" class="hidden text-center py-16">
          <div class="w-20 h-20 rounded-full bg-gray-100 flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-search text-gray-400 text-2xl"></i>
          </div>
          <h3 class="font-bold text-gray-700 text-xl mb-2">No articles found</h3>
          <p class="text-gray-400">Try a different category or search term.</p>
        </div>

        <!-- Pagination -->
        <div class="flex items-center justify-center gap-2 mt-12 reveal">
          <a href="https://blog.candlelightspecialneeds.org/" target="_blank"
             class="page-btn active inline-flex items-center justify-center w-11 h-11 rounded-xl border-2 border-gray-200 text-gray-700 font-bold text-sm">
            1
          </a>
          <a href="https://blog.candlelightspecialneeds.org/page/2/" target="_blank"
             class="page-btn inline-flex items-center justify-center w-11 h-11 rounded-xl border-2 border-gray-200 text-gray-700 font-bold text-sm">
            2
          </a>
          <a href="https://blog.candlelightspecialneeds.org/page/3/" target="_blank"
             class="page-btn inline-flex items-center justify-center w-11 h-11 rounded-xl border-2 border-gray-200 text-gray-700 font-bold text-sm">
            3
          </a>
          <a href="https://blog.candlelightspecialneeds.org/page/4/" target="_blank"
             class="page-btn inline-flex items-center justify-center w-11 h-11 rounded-xl border-2 border-gray-200 text-gray-700 font-bold text-sm">
            4
          </a>
          <a href="https://blog.candlelightspecialneeds.org/page/2/" target="_blank"
             class="page-btn inline-flex items-center gap-2 px-5 h-11 rounded-xl border-2 border-gray-200 text-gray-700 font-bold text-sm">
            Next <i class="fas fa-arrow-right text-xs"></i>
          </a>
        </div>

      </div><!-- /main grid -->

      <!-- ── SIDEBAR ── -->
      <aside class="space-y-8">

        <!-- Popular Topics -->
        <div class="reveal bg-gray-50 rounded-2xl p-6 border border-gray-100">
          <h3 class="font-display font-bold text-navy-900 text-lg mb-5 flex items-center gap-2">
            <span class="w-6 h-1 bg-gradient-to-r from-candlelight-500 to-candlelight-700 rounded-full"></span>
            Popular Topics
          </h3>
          <div class="space-y-3">
            <?php
            $topics = [
              ['label'=>'Autism Spectrum','count'=>7,'icon'=>'fa-puzzle-piece','cat'=>'autism'],
              ['label'=>'ADHD','count'=>4,'icon'=>'fa-bolt','cat'=>'adhd'],
              ['label'=>'Therapy Insights','count'=>5,'icon'=>'fa-stethoscope','cat'=>'therapy'],
              ['label'=>'For Parents','count'=>4,'icon'=>'fa-users','cat'=>'parents'],
              ['label'=>'Stories & Impact','count'=>3,'icon'=>'fa-star','cat'=>'stories'],
              ['label'=>'Dyslexia','count'=>2,'icon'=>'fa-book-open','cat'=>'dyslexia'],
            ];
            foreach($topics as $t): ?>
            <button
              onclick="filterByCategory('<?= $t['cat'] ?>')"
              class="topic-card w-full flex items-center justify-between p-3 rounded-xl hover:bg-white bg-transparent transition-all duration-300 text-left border border-transparent hover:border-gray-200">
              <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-candlelight-100 text-candlelight-700 flex items-center justify-center text-sm">
                  <i class="fas <?= $t['icon'] ?>"></i>
                </div>
                <span class="font-semibold text-navy-900 text-sm"><?= $t['label'] ?></span>
              </div>
              <span class="text-xs font-bold text-gray-400 bg-gray-100 px-2 py-0.5 rounded-full"><?= $t['count'] ?></span>
            </button>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Newsletter CTA -->
        <div class="reveal bg-gradient-to-br from-navy-900 to-navy-800 rounded-2xl p-7 relative overflow-hidden border border-navy-700">
          <div class="absolute top-0 right-0 w-32 h-32 bg-candlelight-500/10 rounded-full blur-2xl pointer-events-none"></div>
          <div class="relative">
            <div class="w-12 h-12 rounded-xl bg-candlelight-500/20 text-candlelight-400 flex items-center justify-center text-xl mb-4">
              <i class="fas fa-envelope"></i>
            </div>
            <h3 class="font-display font-bold text-white text-lg mb-2">Stay Updated</h3>
            <p class="text-gray-400 text-sm leading-relaxed mb-5">
              Get the latest articles, tips, and resources delivered straight to your inbox.
            </p>
            <input
              type="email"
              placeholder="Your email address"
              class="newsletter-input w-full px-4 py-3 rounded-xl bg-white/10 border border-white/20 text-white placeholder-white/30 text-sm mb-3 transition-all duration-300"
            />
            <button class="w-full py-3 rounded-xl bg-gradient-to-r from-candlelight-500 to-candlelight-700 text-white font-bold text-sm hover:shadow-lg hover:shadow-candlelight-500/25 transition-all duration-300">
              Subscribe Now
            </button>
            <p class="text-gray-500 text-xs text-center mt-3">No spam. Unsubscribe anytime.</p>
          </div>
        </div>

        <!-- Quick Links -->
        <div class="reveal bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
          <h3 class="font-display font-bold text-navy-900 text-lg mb-5 flex items-center gap-2">
            <span class="w-6 h-1 bg-gradient-to-r from-candlelight-500 to-candlelight-700 rounded-full"></span>
            Learn More
          </h3>
          <div class="space-y-2">
            <?php
            $links = [
              ['label'=>'What is Autism?','url'=>'autism.php','icon'=>'fa-puzzle-piece'],
              ['label'=>'What is ADHD?','url'=>'adhd.php','icon'=>'fa-bolt'],
              ['label'=>'What is Dyslexia?','url'=>'dyslexia.php','icon'=>'fa-book-open'],
              ['label'=>'Our Services','url'=>'what-we-offer.php','icon'=>'fa-hands-helping'],
              ['label'=>'Contact Us','url'=>'contact.php','icon'=>'fa-envelope'],
            ];
            foreach($links as $l): ?>
            <a href="<?= $l['url'] ?>"
               class="flex items-center gap-3 p-3 rounded-xl hover:bg-candlelight-50 transition-all duration-200 group">
              <div class="w-8 h-8 rounded-lg bg-gray-100 group-hover:bg-candlelight-100 text-gray-500 group-hover:text-candlelight-700 flex items-center justify-center text-sm transition-all duration-200">
                <i class="fas <?= $l['icon'] ?>"></i>
              </div>
              <span class="text-sm font-semibold text-gray-700 group-hover:text-navy-900 transition-colors duration-200"><?= $l['label'] ?></span>
              <i class="fas fa-arrow-right text-xs text-gray-300 group-hover:text-candlelight-500 ml-auto transition-all duration-200 group-hover:translate-x-1"></i>
            </a>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Share & Follow -->
        <div class="reveal bg-gray-50 rounded-2xl p-6 border border-gray-100">
          <h3 class="font-display font-bold text-navy-900 text-lg mb-4 flex items-center gap-2">
            <span class="w-6 h-1 bg-gradient-to-r from-candlelight-500 to-candlelight-700 rounded-full"></span>
            Follow Us
          </h3>
          <div class="grid grid-cols-2 gap-3">
            <a href="https://www.facebook.com/share/1DM5CPUhWy/" target="_blank"
               class="flex items-center gap-2 p-3 rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-700 font-semibold text-sm transition-all duration-200">
              <i class="fab fa-facebook-f"></i> Facebook
            </a>
            <a href="https://x.com/candlelight_fsn" target="_blank"
               class="flex items-center gap-2 p-3 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-800 font-semibold text-sm transition-all duration-200">
              <i class="fab fa-x-twitter"></i> Twitter
            </a>
            <a href="https://www.instagram.com/candlelight_specialneeds" target="_blank"
               class="flex items-center gap-2 p-3 rounded-xl bg-pink-50 hover:bg-pink-100 text-pink-600 font-semibold text-sm transition-all duration-200">
              <i class="fab fa-instagram"></i> Instagram
            </a>
            <a href="https://youtube.com/@candlelightspecialneeds" target="_blank"
               class="flex items-center gap-2 p-3 rounded-xl bg-red-50 hover:bg-red-100 text-red-600 font-semibold text-sm transition-all duration-200">
              <i class="fab fa-youtube"></i> YouTube
            </a>
          </div>
        </div>

      </aside><!-- /sidebar -->

    </div>
  </div>
</section>

<!-- ════════════════════════════
     BOTTOM CTA
════════════════════════════ -->
<section class="relative py-24 overflow-hidden bg-gradient-to-br from-navy-900 to-navy-800">
  <div class="absolute inset-0 opacity-5 pointer-events-none"
    style="background-image:radial-gradient(circle,rgba(255,255,255,.4) 1px,transparent 1px);background-size:30px 30px;"></div>
  <div class="absolute top-0 right-0 w-96 h-96 bg-candlelight-500/10 rounded-full blur-3xl pointer-events-none translate-x-1/2 -translate-y-1/2"></div>

  <div class="relative max-w-4xl mx-auto px-6 text-center reveal">
    <h2 class="font-display font-bold text-4xl md:text-5xl text-white mb-5">
      Ready to Make a <span class="gold-text">Difference?</span>
    </h2>
    <p class="text-gray-300 text-xl mb-10 max-w-2xl mx-auto leading-relaxed">
      Whether you're a parent seeking answers, a professional supporting a child, or a donor wanting to help — we're here for you.
    </p>
    <div class="flex flex-wrap justify-center gap-4">
      <a href="contact.php"
         class="inline-flex items-center gap-2 px-8 py-4 rounded-full bg-gradient-to-r from-candlelight-500 to-candlelight-700 text-white font-bold text-lg shadow-lg hover:shadow-candlelight-500/30 hover:scale-105 transition-all duration-300">
        <i class="fas fa-envelope"></i> Contact Us
      </a>
      <a href="donate.php"
         class="inline-flex items-center gap-2 px-8 py-4 rounded-full border-2 border-white/20 text-white font-bold text-lg hover:bg-white/10 transition-all duration-300">
        <i class="fas fa-heart"></i> Support Our Work
      </a>
    </div>
  </div>
</section>

<!-- ════════════════════════════
     SCRIPTS
════════════════════════════ -->
<script>
  /* ── Reveal on scroll ── */
  const observer = new IntersectionObserver(entries => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        e.target.classList.add('visible');
        observer.unobserve(e.target);
      }
    });
  }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });
  document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

  /* ── Hero entrance ── */
  document.addEventListener('DOMContentLoaded', () => {
    const seq = [
      ['.hero-eye',    0  ],
      ['.hero-h1',     120],
      ['.hero-p',      260],
      ['.hero-search', 380],
    ];
    seq.forEach(([sel, delay]) => {
      const el = document.querySelector(sel);
      if (!el) return;
      el.style.transition = 'opacity .8s cubic-bezier(0.22,1,0.36,1), transform .8s cubic-bezier(0.22,1,0.36,1)';
      el.style.transform  = 'translateY(20px)';
      setTimeout(() => {
        el.style.transform = 'translateY(0)';
        el.style.opacity   = '1';
      }, delay);
    });
  });

  /* ── Category filter ── */
  function filterByCategory(cat) {
    // Update pill UI
    document.querySelectorAll('.cat-pill').forEach(p => {
      const match = p.dataset.cat === cat || (cat === 'all' && p.dataset.cat === 'all');
      p.classList.toggle('active', match);
    });

    const cards = document.querySelectorAll('#blog-grid article');
    let visible = 0;
    cards.forEach(card => {
      const show = cat === 'all' || card.dataset.cat === cat;
      card.style.display = show ? '' : 'none';
      if (show) visible++;
    });

    document.getElementById('no-results').classList.toggle('hidden', visible > 0);

    // scroll to grid
    document.getElementById('blog-grid').scrollIntoView({ behavior: 'smooth', block: 'start' });
  }

  document.querySelectorAll('.cat-pill').forEach(pill => {
    pill.addEventListener('click', () => filterByCategory(pill.dataset.cat));
  });

  /* ── Live search ── */
  document.getElementById('blog-search').addEventListener('input', function() {
    const q = this.value.toLowerCase().trim();
    const cards = document.querySelectorAll('#blog-grid article');
    let visible = 0;
    cards.forEach(card => {
      const title   = card.querySelector('h3')?.textContent.toLowerCase() || '';
      const excerpt = card.querySelector('p.text-gray-500')?.textContent.toLowerCase() || '';
      const show = !q || title.includes(q) || excerpt.includes(q);
      card.style.display = show ? '' : 'none';
      if (show) visible++;
    });
    document.getElementById('no-results').classList.toggle('hidden', visible > 0);

    // Reset category pills to neutral when searching
    if (q) {
      document.querySelectorAll('.cat-pill').forEach(p => p.classList.remove('active'));
    } else {
      document.querySelector('.cat-pill[data-cat="all"]')?.classList.add('active');
    }
  });
</script>

<?php include 'includes/footer.php'; ?>