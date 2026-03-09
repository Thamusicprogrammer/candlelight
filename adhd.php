<?php include './includes/header.php'; ?>
<body class="antialiased bg-[#FAFAFA]">

  <!-- HERO SECTION -->
  <section class="relative min-h-[70vh] overflow-hidden bg-gradient-to-br from-orange-50 via-white to-amber-50">
    <div class="hero-bg-blob absolute -top-40 -left-40 w-[600px] h-[600px] bg-brand-orange/10 rounded-full blur-3xl"></div>
    <div class="hero-bg-blob absolute top-1/2 -right-40 w-[500px] h-[500px] bg-brand-amber/20 rounded-full blur-3xl"></div>
    
    <div class="relative max-w-7xl mx-auto px-6 pt-32 pb-20">
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
        
        <!-- Left Content -->
        <div class="space-y-8">
          <span class="hero-eyebrow inline-block text-sm font-medium tracking-wide text-brand-orange uppercase opacity-0">
            Attention Deficit Hyperactivity Disorder
          </span>
          
          <h1 class="hero-title text-5xl md:text-6xl lg:text-7xl font-bold leading-tight text-slate-900 opacity-0">
            What is <span class="text-transparent bg-clip-text bg-gradient-to-r from-orange-600 to-amber-600">ADHD?</span>
          </h1>
          
          <p class="hero-subtitle text-xl text-slate-600 leading-relaxed opacity-0">
            One of the most common neurodevelopmental disorders of childhood, ADHD is usually first diagnosed in childhood and often lasts into adulthood.
          </p>
          
          <div class="hero-ctas flex flex-wrap gap-4 opacity-0">
            <a href="#symptoms" class="inline-flex items-center justify-center px-8 py-4 rounded-full bg-gradient-to-r from-orange-600 to-amber-600 text-white font-semibold shadow-lg hover:shadow-xl transition">
              Recognize Symptoms
            </a>
            <a href="#support" class="inline-flex items-center justify-center px-8 py-4 rounded-full border-2 border-slate-300 text-slate-800 hover:bg-slate-100 transition">
              Get Support
            </a>
          </div>
        </div>
        
        <!-- Right Visual -->
        <div class="hero-visual relative opacity-0">
          <div class="relative rounded-3xl overflow-hidden shadow-2xl">
            <img 
              src="images/adhd.webp" 
              alt="Child with ADHD" 
              class="w-full h-[550px] object-cover"
            />
            <div class="absolute inset-0 bg-gradient-to-t from-orange-900/50 to-transparent"></div>
          </div>
          
          <!-- Floating Info Card -->
          <div class="absolute -bottom-8 -left-8 bg-white/90 backdrop-blur-lg rounded-2xl p-6 shadow-xl">
            <div class="flex items-center gap-4">
              <div class="w-16 h-16 rounded-xl bg-gradient-to-br from-orange-500 to-amber-500 flex items-center justify-center">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
              </div>
              <div>
                <p class="text-2xl font-bold text-slate-900">Most Common</p>
                <p class="text-sm text-slate-600">Childhood neurodevelopmental disorder</p>
              </div>
            </div>
          </div>
        </div>
        
      </div>
    </div>
  </section>

  <!-- QUICK OVERVIEW BAR -->
  <section class="relative py-8 bg-white border-y border-slate-200">
    <div class="max-w-7xl mx-auto px-6">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="overview-item flex items-start gap-4 opacity-0">
          <div class="w-12 h-12 rounded-xl bg-orange-100 flex items-center justify-center flex-shrink-0">
            <svg class="w-6 h-6 text-brand-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
            </svg>
          </div>
          <div>
            <h3 class="font-bold text-slate-900 mb-1">Difficulty with Attention</h3>
            <p class="text-sm text-slate-600">Trouble focusing and completing tasks</p>
          </div>
        </div>

        <div class="overview-item flex items-start gap-4 opacity-0">
          <div class="w-12 h-12 rounded-xl bg-amber-100 flex items-center justify-center flex-shrink-0">
            <svg class="w-6 h-6 text-brand-amber" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
            </svg>
          </div>
          <div>
            <h3 class="font-bold text-slate-900 mb-1">Hyperactive Behavior</h3>
            <p class="text-sm text-slate-600">Excessive movement and restlessness</p>
          </div>
        </div>

        <div class="overview-item flex items-start gap-4 opacity-0">
          <div class="w-12 h-12 rounded-xl bg-red-100 flex items-center justify-center flex-shrink-0">
            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
          </div>
          <div>
            <h3 class="font-bold text-slate-900 mb-1">Impulsive Actions</h3>
            <p class="text-sm text-slate-600">Acting without thinking about consequences</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- SIGNS AND SYMPTOMS SECTION -->
  <section id="symptoms" class="relative py-24 bg-gradient-to-br from-slate-50 to-orange-50">
    <div class="services-bg-blob absolute top-20 -right-40 w-[500px] h-[500px] bg-brand-orange/10 rounded-full blur-3xl"></div>
    
    <div class="relative max-w-7xl mx-auto px-6">
      <div class="text-center mb-16">
        <span class="section-eyebrow inline-block text-sm font-medium tracking-wide text-brand-orange mb-4 opacity-0">
          Early Recognition
        </span>
        <h2 class="section-title text-4xl md:text-5xl font-bold text-slate-900 mb-6 opacity-0">
          Signs and <span class="text-brand-orange">Symptoms</span>
        </h2>
        <p class="section-subtitle text-lg text-slate-600 max-w-3xl mx-auto opacity-0">
          It is normal for children to have trouble focusing and behaving at times. However, children with ADHD do not just grow out of these behaviors. The symptoms continue, can be severe, and can cause difficulty at school, at home, or with friends.
        </p>
      </div>

      <!-- Symptoms Grid -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        
        <div class="symptom-card bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 opacity-0">
          <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-orange-500 to-red-500 flex items-center justify-center mb-4">
            <span class="text-3xl">💭</span>
          </div>
          <h3 class="text-lg font-bold text-slate-900 mb-2">Daydreams A Lot</h3>
          <p class="text-sm text-slate-600">Frequently lost in thought and disconnected from surroundings</p>
        </div>

        <div class="symptom-card bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 opacity-0">
          <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-amber-500 to-yellow-500 flex items-center justify-center mb-4">
            <span class="text-3xl">🔍</span>
          </div>
          <h3 class="text-lg font-bold text-slate-900 mb-2">Forgets or Loses Things</h3>
          <p class="text-sm text-slate-600">Regularly misplaces belongings and forgets daily tasks</p>
        </div>

        <div class="symptom-card bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 opacity-0">
          <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-blue-500 to-purple-500 flex items-center justify-center mb-4">
            <span class="text-3xl">🪑</span>
          </div>
          <h3 class="text-lg font-bold text-slate-900 mb-2">Squirms or Fidgets</h3>
          <p class="text-sm text-slate-600">Difficulty sitting still and constantly moving</p>
        </div>

        <div class="symptom-card bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 opacity-0">
          <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-pink-500 to-rose-500 flex items-center justify-center mb-4">
            <span class="text-3xl">💬</span>
          </div>
          <h3 class="text-lg font-bold text-slate-900 mb-2">Talks Too Much</h3>
          <p class="text-sm text-slate-600">Excessive talking and difficulty staying quiet</p>
        </div>

        <div class="symptom-card bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 opacity-0">
          <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-red-500 to-orange-500 flex items-center justify-center mb-4">
            <span class="text-3xl">⚠️</span>
          </div>
          <h3 class="text-lg font-bold text-slate-900 mb-2">Makes Careless Mistakes</h3>
          <p class="text-sm text-slate-600">Takes unnecessary risks without considering consequences</p>
        </div>

        <div class="symptom-card bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 opacity-0">
          <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-purple-500 to-indigo-500 flex items-center justify-center mb-4">
            <span class="text-3xl">🍭</span>
          </div>
          <h3 class="text-lg font-bold text-slate-900 mb-2">Hard to Resist Temptation</h3>
          <p class="text-sm text-slate-600">Struggles with self-control and delaying gratification</p>
        </div>

        <div class="symptom-card bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 opacity-0">
          <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-green-500 to-emerald-500 flex items-center justify-center mb-4">
            <span class="text-3xl">🔄</span>
          </div>
          <h3 class="text-lg font-bold text-slate-900 mb-2">Trouble Taking Turns</h3>
          <p class="text-sm text-slate-600">Difficulty waiting and interrupting others frequently</p>
        </div>

        <div class="symptom-card bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 opacity-0">
          <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-teal-500 to-cyan-500 flex items-center justify-center mb-4">
            <span class="text-3xl">👥</span>
          </div>
          <h3 class="text-lg font-bold text-slate-900 mb-2">Difficulty with Others</h3>
          <p class="text-sm text-slate-600">Challenges getting along with peers and social interactions</p>
        </div>

      </div>
    </div>
  </section>

  <!-- TYPES SECTION -->
  <section class="relative py-24 bg-white">
    <div class="services-bg-blob absolute bottom-0 -left-40 w-[500px] h-[500px] bg-brand-amber/10 rounded-full blur-3xl"></div>
    
    <div class="relative max-w-6xl mx-auto px-6">
      <div class="text-center mb-16">
        <span class="types-eyebrow inline-block text-sm font-medium tracking-wide text-brand-orange mb-4 opacity-0">
          Three Presentations
        </span>
        <h2 class="types-title text-4xl md:text-5xl font-bold text-slate-900 mb-6 opacity-0">
          Types of <span class="text-brand-orange">ADHD</span>
        </h2>
        <p class="types-subtitle text-lg text-slate-600 max-w-3xl mx-auto opacity-0">
          ADHD presents differently depending on which symptoms are strongest. The presentation may change over time as symptoms evolve.
        </p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        
        <!-- Type 1: Inattentive -->
        <div class="type-card group bg-gradient-to-br from-blue-50 to-purple-50 rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 opacity-0">
          <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-blue-500 to-purple-500 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
            </svg>
          </div>
          <h3 class="text-2xl font-bold text-slate-900 mb-4">Predominantly Inattentive</h3>
          <ul class="space-y-2 text-slate-700">
            <li class="flex items-start gap-2">
              <span class="text-blue-600 mt-1">•</span>
              <span>Hard to organize or finish tasks</span>
            </li>
            <li class="flex items-start gap-2">
              <span class="text-blue-600 mt-1">•</span>
              <span>Difficulty paying attention to details</span>
            </li>
            <li class="flex items-start gap-2">
              <span class="text-blue-600 mt-1">•</span>
              <span>Trouble following instructions or conversations</span>
            </li>
            <li class="flex items-start gap-2">
              <span class="text-blue-600 mt-1">•</span>
              <span>Easily distracted</span>
            </li>
            <li class="flex items-start gap-2">
              <span class="text-blue-600 mt-1">•</span>
              <span>Forgets details of daily routines</span>
            </li>
          </ul>
        </div>

        <!-- Type 2: Hyperactive-Impulsive -->
        <div class="type-card group bg-gradient-to-br from-orange-50 to-red-50 rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 opacity-0">
          <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-orange-500 to-red-500 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
            </svg>
          </div>
          <h3 class="text-2xl font-bold text-slate-900 mb-4">Predominantly Hyperactive-Impulsive</h3>
          <ul class="space-y-2 text-slate-700">
            <li class="flex items-start gap-2">
              <span class="text-orange-600 mt-1">•</span>
              <span>Fidgets and talks a lot</span>
            </li>
            <li class="flex items-start gap-2">
              <span class="text-orange-600 mt-1">•</span>
              <span>Hard to sit still for long periods</span>
            </li>
            <li class="flex items-start gap-2">
              <span class="text-orange-600 mt-1">•</span>
              <span>Constant running, jumping, or climbing (in children)</span>
            </li>
            <li class="flex items-start gap-2">
              <span class="text-orange-600 mt-1">•</span>
              <span>Feels restless</span>
            </li>
            <li class="flex items-start gap-2">
              <span class="text-orange-600 mt-1">•</span>
              <span>Interrupts others frequently</span>
            </li>
            <li class="flex items-start gap-2">
              <span class="text-orange-600 mt-1">•</span>
              <span>More accidents and injuries than others</span>
            </li>
          </ul>
        </div>

        <!-- Type 3: Combined -->
        <div class="type-card group bg-gradient-to-br from-amber-50 to-yellow-50 rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 opacity-0">
          <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-amber-500 to-yellow-500 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
            </svg>
          </div>
          <h3 class="text-2xl font-bold text-slate-900 mb-4">Combined Presentation</h3>
          <div class="space-y-4 text-slate-700">
            <p class="font-semibold">Symptoms of both inattentive and hyperactive-impulsive types are equally present.</p>
            <p class="text-sm">This is the most common type of ADHD, where individuals experience a combination of attention difficulties and hyperactive or impulsive behaviors.</p>
            <div class="mt-4 p-4 bg-white rounded-xl">
              <p class="text-sm text-slate-600">
                <strong>Note:</strong> Because symptoms can change over time, the presentation may change over time as well.
              </p>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- CAUSES SECTION -->
  <section class="relative py-24 bg-gradient-to-br from-slate-50 to-orange-50">
    <div class="services-bg-blob absolute top-20 -right-40 w-[500px] h-[500px] bg-brand-orange/10 rounded-full blur-3xl"></div>
    
    <div class="relative max-w-6xl mx-auto px-6">
      <div class="text-center mb-12">
        <span class="causes-eyebrow inline-block text-sm font-medium tracking-wide text-brand-orange mb-4 opacity-0">
          Understanding the Origins
        </span>
        <h2 class="causes-title text-4xl md:text-5xl font-bold text-slate-900 mb-6 opacity-0">
          Causes of <span class="text-brand-orange">ADHD</span>
        </h2>
      </div>

      <div class="causes-content bg-white rounded-3xl p-8 md:p-12 shadow-xl opacity-0">
        <div class="space-y-6 text-slate-700 leading-relaxed mb-8">
          <p>
            Scientists are studying causes and risk factors to find better ways to manage and reduce the chances of a person having ADHD. The exact causes are unknown, but current research shows that <span class="font-bold text-brand-orange">genetics plays an important role</span>.
          </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
          <div class="bg-gradient-to-br from-orange-50 to-amber-50 rounded-2xl p-6 border-l-4 border-brand-orange">
            <h4 class="font-bold text-slate-900 mb-3 flex items-center gap-2">
              <svg class="w-5 h-5 text-brand-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
              </svg>
              Possible Risk Factors
            </h4>
            <ul class="space-y-2 text-slate-600">
              <li>• Brain injury</li>
              <li>• Environmental exposure (e.g., lead) during pregnancy or young age</li>
              <li>• Alcohol and tobacco use during pregnancy</li>
              <li>• Premature delivery</li>
              <li>• Low birth weight</li>
            </ul>
          </div>

          <div class="bg-gradient-to-br from-red-50 to-pink-50 rounded-2xl p-6 border-l-4 border-red-500">
            <h4 class="font-bold text-slate-900 mb-3 flex items-center gap-2">
              <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
              </svg>
              Common Myths (NOT causes)
            </h4>
            <ul class="space-y-2 text-slate-600">
              <li>✗ Eating too much sugar</li>
              <li>✗ Watching too much television</li>
              <li>✗ Poor parenting</li>
              <li>✗ Poverty or family chaos</li>
            </ul>
            <p class="text-xs mt-3 text-slate-500 italic">
              *These may worsen symptoms in some people but are not main causes
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- DIAGNOSIS & TREATMENT SECTION -->
  <section class="relative py-24 bg-white">
    <div class="services-bg-blob absolute bottom-0 right-0 w-[500px] h-[500px] bg-brand-amber/10 rounded-full blur-3xl"></div>
    
    <div class="relative max-w-6xl mx-auto px-6">
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
        
        <!-- Diagnosis -->
        <div class="diagnosis-section opacity-0">
          <span class="inline-block text-sm font-medium tracking-wide text-brand-orange mb-4">
            Assessment Process
          </span>
          <h2 class="text-4xl font-bold text-slate-900 mb-6">
            Diagnosis
          </h2>
          <div class="bg-gradient-to-br from-blue-50 to-purple-50 rounded-3xl p-8">
            <div class="space-y-4 text-slate-700 leading-relaxed">
              <p>
                Deciding if a child has ADHD is a process with several steps. <span class="font-semibold text-blue-600">There is no single test</span> to diagnose ADHD.
              </p>
              
              <div class="bg-white rounded-2xl p-6 space-y-3">
                <h4 class="font-bold text-slate-900 mb-3">The Process Includes:</h4>
                <div class="flex items-start gap-3">
                  <div class="w-8 h-8 rounded-lg bg-blue-100 flex items-center justify-center flex-shrink-0">
                    <span class="text-blue-600 font-bold">1</span>
                  </div>
                  <p>Medical exam (including hearing and vision tests)</p>
                </div>
                <div class="flex items-start gap-3">
                  <div class="w-8 h-8 rounded-lg bg-blue-100 flex items-center justify-center flex-shrink-0">
                    <span class="text-blue-600 font-bold">2</span>
                  </div>
                  <p>Checklist for rating ADHD symptoms</p>
                </div>
                <div class="flex items-start gap-3">
                  <div class="w-8 h-8 rounded-lg bg-blue-100 flex items-center justify-center flex-shrink-0">
                    <span class="text-blue-600 font-bold">3</span>
                  </div>
                  <p>History from parents, teachers, and sometimes the child</p>
                </div>
              </div>

              <p class="text-sm text-slate-600 italic mt-4">
                Many other problems like anxiety, depression, sleep issues, and learning disabilities can have similar symptoms and must be ruled out.
              </p>
            </div>
          </div>
        </div>

        <!-- Treatment -->
        <div class="treatment-section opacity-0">
          <span class="inline-block text-sm font-medium tracking-wide text-brand-orange mb-4">
            Effective Management
          </span>
          <h2 class="text-4xl font-bold text-slate-900 mb-6">
            Treatments
          </h2>
          <div class="bg-gradient-to-br from-orange-50 to-amber-50 rounded-3xl p-8">
            <div class="space-y-4 text-slate-700 leading-relaxed">
              <p class="font-semibold text-brand-orange">
                In most cases, ADHD is best treated with a combination of behavior therapy and medication.
              </p>
              
              <div class="bg-white rounded-2xl p-6">
                <h4 class="font-bold text-slate-900 mb-3">Treatment Approach:</h4>
                <ul class="space-y-2">
                  <li class="flex items-start gap-2">
                    <span class="text-brand-orange mt-1">✓</span>
                    <span><strong>Ages 4-5:</strong> Behavior therapy (especially parent training) recommended first</span>
                  </li>
                  <li class="flex items-start gap-2">
                    <span class="text-brand-orange mt-1">✓</span>
                    <span><strong>School-age:</strong> Combination of therapy and medication often works best</span>
                  </li>
                  <li class="flex items-start gap-2">
                    <span class="text-brand-orange mt-1">✓</span>
                    <span>Treatment plans should include close monitoring</span>
                  </li>
                  <li class="flex items-start gap-2">
                    <span class="text-brand-orange mt-1">✓</span>
                    <span>Regular follow-ups and adjustments as needed</span>
                  </li>
                </ul>
              </div>

              <div class="p-4 bg-brand-amber/10 rounded-xl">
                <p class="text-sm">
                  <strong>Important:</strong> What works best can depend on the child and family. Treatment should be tailored to individual needs.
                </p>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- CTA SECTION -->
  <section id="support" class="relative py-24 bg-gradient-to-br from-orange-600 to-amber-600 overflow-hidden">
    <div class="hero-bg-blob absolute -top-20 -right-40 w-[500px] h-[500px] bg-white/10 rounded-full blur-3xl"></div>
    
    <div class="relative max-w-4xl mx-auto px-6 text-center">
      <h2 class="cta-title text-4xl md:text-5xl font-bold text-white mb-6 opacity-0">
        Need Support for ADHD?
      </h2>
      <p class="cta-subtitle text-xl text-orange-100 mb-10 opacity-0">
        Our team provides comprehensive support, therapy, and resources for children with ADHD and their families.
      </p>
      <div class="cta-buttons flex flex-wrap justify-center gap-4 opacity-0">
        <a href="/contact" class="inline-flex items-center justify-center px-8 py-4 rounded-full bg-white text-orange-600 font-semibold shadow-lg hover:shadow-xl transition">
          Contact Us Today
        </a>
        <a href="/what-we-offer" class="inline-flex items-center justify-center px-8 py-4 rounded-full border-2 border-white text-white hover:bg-white/10 transition">
          Our Services
        </a>
      </div>

      <!-- Attribution -->
      <div class="mt-16 pt-8 border-t border-white/20">
        <p class="text-sm text-orange-100">
          Information sourced from: 
          <a href="https://www.cdc.gov/ncbddd/adhd/facts.html" target="_blank" rel="noopener" class="underline hover:text-white transition">
            Centers for Disease Control and Prevention (CDC)
          </a>
        </p>
      </div>
    </div>
  </section>

  <!-- JAVASCRIPT -->
  <script>
    document.addEventListener("DOMContentLoaded", () => {
      const prefersReducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

      /* ===== HERO ANIMATIONS ===== */
      if (!prefersReducedMotion) {
        anime.timeline({ easing: "cubicBezier(0.22, 1, 0.36, 1)" })
          .add({ targets: ".hero-eyebrow", opacity: [0, 1], translateY: [12, 0], duration: 800 })
          .add({ targets: ".hero-title", opacity: [0, 1], translateY: [60, 0], duration: 1000 }, "-=400")
          .add({ targets: ".hero-subtitle", opacity: [0, 1], translateY: [30, 0], duration: 800 }, "-=600")
          .add({ targets: ".hero-ctas", opacity: [0, 1], scale: [0.95, 1], duration: 600 }, "-=400")
          .add({ targets: ".hero-visual", opacity: [0, 1], scale: [0.96, 1], duration: 1000 }, "-=800");

        // Overview bar
        const overviewObserver = new IntersectionObserver((entries) => {
          entries.forEach(entry => {
            if (entry.isIntersecting && !entry.target.classList.contains('animated')) {
              entry.target.classList.add('animated');
              const items = entry.target.querySelectorAll('.overview-item');
              anime({
                targets: items,
                opacity: [0, 1],
                translateY: [20, 0],
                duration: 600,
                delay: anime.stagger(100),
                easing: "cubicBezier(0.22, 1, 0.36, 1)"
              });
            }
          });
        }, { threshold: 0.5 });

        const overviewSection = document.querySelector('.overview-item');
        if (overviewSection) overviewObserver.observe(overviewSection.parentElement.parentElement);

        // Symptoms section
        const symptomsObserver = new IntersectionObserver((entries) => {
          entries.forEach(entry => {
            if (entry.isIntersecting && !entry.target.classList.contains('animated')) {
              entry.target.classList.add('animated');
              
              anime.timeline({ easing: "cubicBezier(0.22, 1, 0.36, 1)" })
                .add({ targets: ".section-eyebrow", opacity: [0, 1], translateY: [12, 0], duration: 600 })
                .add({ targets: ".section-title", opacity: [0, 1], translateY: [30, 0], duration: 800 }, "-=300")
                .add({ targets: ".section-subtitle", opacity: [0, 1], translateY: [20, 0], duration: 600 }, "-=400")
                .add({
                  targets: ".symptom-card",
                  opacity: [0, 1],
                  translateY: [40, 0],
                  scale: [0.95, 1],
                  duration: 600,
                  delay: anime.stagger(80)
                }, "-=200");
            }
          });
        }, { threshold: 0.15 });

        symptomsObserver.observe(document.querySelector('#symptoms'));

        // Types section
        const typesObserver = new IntersectionObserver((entries) => {
          entries.forEach(entry => {
            if (entry.isIntersecting && !entry.target.classList.contains('animated')) {
              entry.target.classList.add('animated');
              
              anime.timeline({ easing: "cubicBezier(0.22, 1, 0.36, 1)" })
                .add({ targets: ".types-eyebrow", opacity: [0, 1], translateY: [12, 0], duration: 600 })
                .add({ targets: ".types-title", opacity: [0, 1], translateY: [30, 0], duration: 800 }, "-=300")
                .add({ targets: ".types-subtitle", opacity: [0, 1], translateY: [20, 0], duration: 600 }, "-=400")
                .add({
                  targets: ".type-card",
                  opacity: [0, 1],
                  translateY: [40, 0],
                  scale: [0.95, 1],
                  duration: 800,
                  delay: anime.stagger(150)
                }, "-=200");
            }
          });
        }, { threshold: 0.2 });

        const typesSection = document.querySelector('.types-eyebrow');
        if (typesSection) typesObserver.observe(typesSection.parentElement.parentElement);

        // Causes section
        const causesObserver = new IntersectionObserver((entries) => {
          entries.forEach(entry => {
            if (entry.isIntersecting && !entry.target.classList.contains('animated')) {
              entry.target.classList.add('animated');
              
              anime.timeline({ easing: "cubicBezier(0.22, 1, 0.36, 1)" })
                .add({ targets: ".causes-eyebrow", opacity: [0, 1], translateY: [12, 0], duration: 600 })
                .add({ targets: ".causes-title", opacity: [0, 1], translateY: [30, 0], duration: 800 }, "-=300")
                .add({ targets: ".causes-content", opacity: [0, 1], translateY: [40, 0], duration: 800 }, "-=400");
            }
          });
        }, { threshold: 0.2 });

        const causesSection = document.querySelector('.causes-eyebrow');
        if (causesSection) causesObserver.observe(causesSection.parentElement);

        // Diagnosis & Treatment
        const diagnosisObserver = new IntersectionObserver((entries) => {
          entries.forEach(entry => {
            if (entry.isIntersecting && !entry.target.classList.contains('animated')) {
              entry.target.classList.add('animated');
              
              anime({
                targets: [".diagnosis-section", ".treatment-section"],
                opacity: [0, 1],
                translateY: [40, 0],
                duration: 800,
                delay: anime.stagger(200),
                easing: "cubicBezier(0.22, 1, 0.36, 1)"
              });
            }
          });
        }, { threshold: 0.2 });

        const diagnosisSection = document.querySelector('.diagnosis-section');
        if (diagnosisSection) diagnosisObserver.observe(diagnosisSection.parentElement);

        // CTA section
        const ctaObserver = new IntersectionObserver((entries) => {
          entries.forEach(entry => {
            if (entry.isIntersecting && !entry.target.classList.contains('animated')) {
              entry.target.classList.add('animated');
              
              anime.timeline({ easing: "cubicBezier(0.22, 1, 0.36, 1)" })
                .add({ targets: ".cta-title", opacity: [0, 1], translateY: [30, 0], duration: 800 })
                .add({ targets: ".cta-subtitle", opacity: [0, 1], translateY: [20, 0], duration: 600 }, "-=400")
                .add({ targets: ".cta-buttons", opacity: [0, 1], scale: [0.95, 1], duration: 600 }, "-=200");
            }
          });
        }, { threshold: 0.3 });

        ctaObserver.observe(document.querySelector('#support'));

        // Background blobs
        anime({
          targets: ".hero-bg-blob",
          scale: [1, 1.1],
          duration: 8000,
          easing: "easeInOutSine",
          direction: "alternate",
          loop: true,
        });

        anime({
          targets: ".services-bg-blob",
          scale: [1, 1.08],
          duration: 7000,
          easing: "easeInOutSine",
          direction: "alternate",
          loop: true,
        });
      }
    });
  </script>

<?php include './includes/footer.php'; ?>