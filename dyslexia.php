<?php include 'includes/header.php'; ?>

  <!-- Custom Brand Color Definitions for Dyslexia Page -->
  <style>
    :root {
      --brand-amber: #F59E0B;
      --brand-green: #10B981;
    }
    
    .text-brand-amber { color: var(--brand-amber); }
    .bg-brand-amber { background-color: var(--brand-amber); }
    .border-brand-amber { border-color: var(--brand-amber); }
    
    .text-brand-green { color: var(--brand-green); }
    .bg-brand-green { background-color: var(--brand-green); }
    .border-brand-green { border-color: var(--brand-green); }

    .bg-brand-amber\/5 { background-color: rgba(245, 158, 11, 0.05); }
    .bg-brand-green\/5 { background-color: rgba(16, 185, 129, 0.05); }
    .bg-brand-amber\/10 { background-color: rgba(245, 158, 11, 0.1); }
    .bg-brand-green\/10 { background-color: rgba(16, 185, 129, 0.1); }
    .bg-brand-amber\/90 { background-color: rgba(245, 158, 11, 0.9); }
    .bg-brand-green\/90 { background-color: rgba(16, 185, 129, 0.9); }
    
    .hover\:bg-brand-amber\/90:hover { background-color: rgba(245, 158, 11, 0.9); }
    .hover\:bg-brand-green\/90:hover { background-color: rgba(16, 185, 129, 0.9); }
    .hover\:text-brand-amber\/80:hover { color: rgba(245, 158, 11, 0.8); }
    
    /* Age Tab Styles */
    .age-tab {
      transition: all 0.3s ease;
    }
    
    .age-tab.active {
      background-color: var(--brand-amber);
      color: white;
      border: none;
    }
    
    .symptoms-content {
      display: none;
    }
    
    .symptoms-content.active {
      display: block;
    }
  </style>
  <br><br>

  <!-- HERO SECTION -->
  <section class="relative py-20 overflow-hidden bg-white">
    <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-brand-amber/5 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-brand-green/5 rounded-full blur-3xl"></div>
    
    <div class="relative max-w-7xl mx-auto px-6">
      <div class="text-center max-w-4xl mx-auto mb-16">
        <span class="hero-eyebrow inline-block text-sm font-medium tracking-wider text-brand-green uppercase mb-4 opacity-0">
          Learning Difference
        </span>
        
        <h1 class="hero-title text-5xl md:text-6xl font-bold leading-tight text-slate-900 mb-6 opacity-0">
          Understanding <span class="text-brand-amber">Dyslexia</span>
        </h1>
        
        <p class="hero-subtitle text-xl text-slate-600 leading-relaxed mb-8 opacity-0">
          A learning disorder involving difficulty reading due to problems identifying speech sounds and learning how they relate to letters and words.
        </p>
        
        <div class="hero-ctas flex flex-wrap justify-center gap-4 opacity-0">
          <a href="#symptoms" class="inline-flex items-center justify-center px-8 py-4 rounded-full bg-brand-amber text-white font-semibold hover:bg-brand-amber/90 transition">
            Recognize Signs
          </a>
          <a href="#support" class="inline-flex items-center justify-center px-8 py-4 rounded-full border-2 border-slate-900 text-slate-900 hover:bg-slate-900 hover:text-white transition">
            Get Support
          </a>
        </div>
      </div>

      <!-- Key Stats -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-5xl mx-auto">
        <div class="stat-card bg-slate-50 rounded-2xl p-6 text-center opacity-0">
          <div class="w-14 h-14 rounded-xl bg-brand-green/10 flex items-center justify-center mx-auto mb-4">
            <svg class="w-7 h-7 text-brand-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
          </div>
          <div class="text-2xl font-bold text-slate-900 mb-1">Not Intelligence</div>
          <div class="text-sm text-slate-600">Unrelated to IQ or capability</div>
        </div>

        <div class="stat-card bg-slate-50 rounded-2xl p-6 text-center opacity-0">
          <div class="w-14 h-14 rounded-xl bg-brand-amber/10 flex items-center justify-center mx-auto mb-4">
            <svg class="w-7 h-7 text-brand-amber" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
            </svg>
          </div>
          <div class="text-2xl font-bold text-slate-900 mb-1">Early Help Works</div>
          <div class="text-sm text-slate-600">Assessment & intervention key</div>
        </div>

        <div class="stat-card bg-slate-50 rounded-2xl p-6 text-center opacity-0">
          <div class="w-14 h-14 rounded-xl bg-brand-green/10 flex items-center justify-center mx-auto mb-4">
            <svg class="w-7 h-7 text-brand-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
            </svg>
          </div>
          <div class="text-2xl font-bold text-slate-900 mb-1">Never Too Late</div>
          <div class="text-sm text-slate-600">Help available at any age</div>
        </div>
      </div>
    </div>
  </section>

  <!-- OVERVIEW SECTION -->
  <section class="relative py-20 bg-slate-50">
    <div class="max-w-6xl mx-auto px-6">
      
      <div class="grid grid-cols-1 lg:grid-cols-5 gap-16">
        
        <div class="lg:col-span-2">
          <div class="sticky top-32">
            <span class="overview-eyebrow inline-block text-sm font-medium tracking-wider text-brand-amber uppercase mb-4 opacity-0">
              The Basics
            </span>

            <h2 class="overview-title text-4xl md:text-5xl font-bold text-slate-900 leading-tight opacity-0">
              What is <span class="text-brand-green">Dyslexia?</span>
            </h2>

            <!-- Added Image Below Heading -->
            <img src="images/dyslexia.webp" 
                alt="Dyslexia illustration" 
                class="mt-6 rounded-lg shadow-lg w-full opacity-0">
                
          </div>
        </div>

        <div class="lg:col-span-3">
          <div class="overview-content space-y-6 text-lg text-slate-700 leading-relaxed opacity-0">
            <p>
              Dyslexia is a learning disorder that involves difficulty reading due to problems identifying speech sounds and learning how they relate to letters and words (decoding). Also called a reading disability, dyslexia is a result of individual differences in areas of the brain that process language.
            </p>
            <p>
              <span class="font-semibold text-brand-green">Dyslexia is not due to problems with intelligence, hearing or vision.</span> Most children with dyslexia can succeed in school with tutoring or a specialized education program. Emotional support also plays an important role.
            </p>
            <p>
              Though there's no cure for dyslexia, <span class="font-semibold text-brand-amber">early assessment and intervention result in the best outcome.</span> Sometimes dyslexia goes undiagnosed for years and isn't recognized until adulthood, but it's never too late to seek help.
            </p>
          </div>

          <div class="overview-highlight bg-white rounded-2xl p-8 mt-8 border-l-4 border-brand-amber opacity-0">
            <h3 class="font-bold text-slate-900 text-xl mb-3">Key Takeaway</h3>
            <p class="text-slate-700 leading-relaxed">
              With proper support and intervention, children with dyslexia can achieve academic success and develop strong reading skills. Early identification and specialized instruction make a significant difference.
            </p>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- SYMPTOMS SECTION -->
  <section id="symptoms" class="relative py-20 bg-white">
    <div class="max-w-7xl mx-auto px-6">
      
      <div class="text-center mb-16">
        <span class="symptoms-eyebrow inline-block text-sm font-medium tracking-wider text-brand-green uppercase mb-4 opacity-0">
          Recognition
        </span>
        <h2 class="symptoms-title text-4xl md:text-5xl font-bold text-slate-900 mb-6 opacity-0">
          Signs of <span class="text-brand-amber">Dyslexia</span>
        </h2>
        <p class="symptoms-subtitle text-lg text-slate-600 max-w-3xl mx-auto opacity-0">
          Signs can be difficult to recognize before school, but some early clues may indicate a problem. Severity varies, but the condition often becomes apparent as a child starts learning to read.
        </p>
      </div>

      <!-- Age Group Tabs -->
      <div class="flex justify-center gap-4 mb-12 flex-wrap">
        <button class="age-tab active px-6 py-3 rounded-full font-semibold transition-all bg-brand-amber text-white" data-age="preschool">
          Before School
        </button>
        <button class="age-tab px-6 py-3 rounded-full font-semibold transition-all border-2 border-slate-300 text-slate-700 hover:border-brand-amber" data-age="school">
          School Age
        </button>
        <button class="age-tab px-6 py-3 rounded-full font-semibold transition-all border-2 border-slate-300 text-slate-700 hover:border-brand-amber" data-age="teen">
          Teens & Adults
        </button>
      </div>

      <!-- Symptoms Content -->
      <div class="symptoms-content-wrapper max-w-5xl mx-auto">
        
        <!-- Preschool Symptoms -->
        <div class="symptoms-content active" data-content="preschool">
          <div class="bg-slate-50 rounded-3xl p-10">
            <h3 class="text-2xl font-bold text-slate-900 mb-8">Signs That a Young Child May Be at Risk:</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div class="symptom-item flex items-start gap-4 bg-white rounded-2xl p-6 border border-slate-200">
                <div class="w-10 h-10 rounded-xl bg-brand-amber/10 flex items-center justify-center flex-shrink-0 mt-1">
                  <span class="text-brand-amber font-bold">1</span>
                </div>
                <div>
                  <div class="font-semibold text-slate-900 mb-2">Late Talking</div>
                  <div class="text-sm text-slate-600">Speech development delayed compared to peers</div>
                </div>
              </div>

              <div class="symptom-item flex items-start gap-4 bg-white rounded-2xl p-6 border border-slate-200">
                <div class="w-10 h-10 rounded-xl bg-brand-amber/10 flex items-center justify-center flex-shrink-0 mt-1">
                  <span class="text-brand-amber font-bold">2</span>
                </div>
                <div>
                  <div class="font-semibold text-slate-900 mb-2">Learning New Words Slowly</div>
                  <div class="text-sm text-slate-600">Difficulty building vocabulary</div>
                </div>
              </div>

              <div class="symptom-item flex items-start gap-4 bg-white rounded-2xl p-6 border border-slate-200">
                <div class="w-10 h-10 rounded-xl bg-brand-amber/10 flex items-center justify-center flex-shrink-0 mt-1">
                  <span class="text-brand-amber font-bold">3</span>
                </div>
                <div>
                  <div class="font-semibold text-slate-900 mb-2">Word Formation Problems</div>
                  <div class="text-sm text-slate-600">Reversing sounds or confusing similar words</div>
                </div>
              </div>

              <div class="symptom-item flex items-start gap-4 bg-white rounded-2xl p-6 border border-slate-200">
                <div class="w-10 h-10 rounded-xl bg-brand-amber/10 flex items-center justify-center flex-shrink-0 mt-1">
                  <span class="text-brand-amber font-bold">4</span>
                </div>
                <div>
                  <div class="font-semibold text-slate-900 mb-2">Memory Issues</div>
                  <div class="text-sm text-slate-600">Problems remembering letters, numbers, colors</div>
                </div>
              </div>

              <div class="symptom-item flex items-start gap-4 bg-white rounded-2xl p-6 border border-slate-200 md:col-span-2">
                <div class="w-10 h-10 rounded-xl bg-brand-amber/10 flex items-center justify-center flex-shrink-0 mt-1">
                  <span class="text-brand-amber font-bold">5</span>
                </div>
                <div>
                  <div class="font-semibold text-slate-900 mb-2">Rhyming Difficulty</div>
                  <div class="text-sm text-slate-600">Trouble learning nursery rhymes or playing rhyming games</div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- School Age Symptoms -->
        <div class="symptoms-content hidden" data-content="school">
          <div class="bg-slate-50 rounded-3xl p-10">
            <h3 class="text-2xl font-bold text-slate-900 mb-8">Symptoms in School-Age Children:</h3>
            <div class="space-y-4">
              <div class="symptom-item flex items-start gap-4 bg-white rounded-2xl p-6 border border-slate-200">
                <div class="w-10 h-10 rounded-xl bg-brand-green/10 flex items-center justify-center flex-shrink-0">
                  <svg class="w-5 h-5 text-brand-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                  </svg>
                </div>
                <div class="flex-1">
                  <div class="font-semibold text-slate-900">Reading well below expected level for age</div>
                </div>
              </div>

              <div class="symptom-item flex items-start gap-4 bg-white rounded-2xl p-6 border border-slate-200">
                <div class="w-10 h-10 rounded-xl bg-brand-green/10 flex items-center justify-center flex-shrink-0">
                  <svg class="w-5 h-5 text-brand-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                  </svg>
                </div>
                <div class="flex-1">
                  <div class="font-semibold text-slate-900">Problems processing and understanding what is heard</div>
                </div>
              </div>

              <div class="symptom-item flex items-start gap-4 bg-white rounded-2xl p-6 border border-slate-200">
                <div class="w-10 h-10 rounded-xl bg-brand-green/10 flex items-center justify-center flex-shrink-0">
                  <svg class="w-5 h-5 text-brand-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                  </svg>
                </div>
                <div class="flex-1">
                  <div class="font-semibold text-slate-900">Difficulty finding the right word or forming answers to questions</div>
                </div>
              </div>

              <div class="symptom-item flex items-start gap-4 bg-white rounded-2xl p-6 border border-slate-200">
                <div class="w-10 h-10 rounded-xl bg-brand-green/10 flex items-center justify-center flex-shrink-0">
                  <svg class="w-5 h-5 text-brand-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                  </svg>
                </div>
                <div class="flex-1">
                  <div class="font-semibold text-slate-900">Difficulty seeing similarities and differences in letters and words</div>
                </div>
              </div>

              <div class="symptom-item flex items-start gap-4 bg-white rounded-2xl p-6 border border-slate-200">
                <div class="w-10 h-10 rounded-xl bg-brand-green/10 flex items-center justify-center flex-shrink-0">
                  <svg class="w-5 h-5 text-brand-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                  </svg>
                </div>
                <div class="flex-1">
                  <div class="font-semibold text-slate-900">Inability to sound out pronunciation of unfamiliar words</div>
                </div>
              </div>

              <div class="symptom-item flex items-start gap-4 bg-white rounded-2xl p-6 border border-slate-200">
                <div class="w-10 h-10 rounded-xl bg-brand-green/10 flex items-center justify-center flex-shrink-0">
                  <svg class="w-5 h-5 text-brand-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                  </svg>
                </div>
                <div class="flex-1">
                  <div class="font-semibold text-slate-900">Spending unusually long time on reading or writing tasks</div>
                </div>
              </div>

              <div class="symptom-item flex items-start gap-4 bg-white rounded-2xl p-6 border border-slate-200">
                <div class="w-10 h-10 rounded-xl bg-brand-green/10 flex items-center justify-center flex-shrink-0">
                  <svg class="w-5 h-5 text-brand-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                  </svg>
                </div>
                <div class="flex-1">
                  <div class="font-semibold text-slate-900">Avoiding activities that involve reading</div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Teen/Adult Symptoms -->
        <div class="symptoms-content hidden" data-content="teen">
          <div class="bg-slate-50 rounded-3xl p-10">
            <h3 class="text-2xl font-bold text-slate-900 mb-8">Symptoms in Teens and Adults:</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div class="symptom-item bg-white rounded-2xl p-6 border border-slate-200">
                <div class="flex items-center gap-3 mb-3">
                  <div class="w-8 h-8 rounded-lg bg-brand-amber/10 flex items-center justify-center">
                    <svg class="w-4 h-4 text-brand-amber" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                  </div>
                  <div class="font-semibold text-slate-900">Reading Difficulties</div>
                </div>
                <div class="text-sm text-slate-600">Difficulty reading, especially aloud</div>
              </div>

              <div class="symptom-item bg-white rounded-2xl p-6 border border-slate-200">
                <div class="flex items-center gap-3 mb-3">
                  <div class="w-8 h-8 rounded-lg bg-brand-amber/10 flex items-center justify-center">
                    <svg class="w-4 h-4 text-brand-amber" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                  </div>
                  <div class="font-semibold text-slate-900">Slow Processing</div>
                </div>
                <div class="text-sm text-slate-600">Labor-intensive reading and writing</div>
              </div>

              <div class="symptom-item bg-white rounded-2xl p-6 border border-slate-200">
                <div class="flex items-center gap-3 mb-3">
                  <div class="w-8 h-8 rounded-lg bg-brand-amber/10 flex items-center justify-center">
                    <svg class="w-4 h-4 text-brand-amber" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                  </div>
                  <div class="font-semibold text-slate-900">Spelling Issues</div>
                </div>
                <div class="text-sm text-slate-600">Persistent spelling problems</div>
              </div>

              <div class="symptom-item bg-white rounded-2xl p-6 border border-slate-200">
                <div class="flex items-center gap-3 mb-3">
                  <div class="w-8 h-8 rounded-lg bg-brand-amber/10 flex items-center justify-center">
                    <svg class="w-4 h-4 text-brand-amber" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                    </svg>
                  </div>
                  <div class="font-semibold text-slate-900">Word Retrieval</div>
                </div>
                <div class="text-sm text-slate-600">Mispronouncing or trouble retrieving words</div>
              </div>

              <div class="symptom-item bg-white rounded-2xl p-6 border border-slate-200">
                <div class="flex items-center gap-3 mb-3">
                  <div class="w-8 h-8 rounded-lg bg-brand-amber/10 flex items-center justify-center">
                    <svg class="w-4 h-4 text-brand-amber" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                  </div>
                  <div class="font-semibold text-slate-900">Summarizing</div>
                </div>
                <div class="text-sm text-slate-600">Difficulty summarizing stories</div>
              </div>

              <div class="symptom-item bg-white rounded-2xl p-6 border border-slate-200">
                <div class="flex items-center gap-3 mb-3">
                  <div class="w-8 h-8 rounded-lg bg-brand-amber/10 flex items-center justify-center">
                    <svg class="w-4 h-4 text-brand-amber" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"/>
                    </svg>
                  </div>
                  <div class="font-semibold text-slate-900">Foreign Languages</div>
                </div>
                <div class="text-sm text-slate-600">Trouble learning new languages</div>
              </div>

            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- SUPPORT CTA -->
  <section id="support" class="relative py-20 bg-slate-900">
    <div class="absolute inset-0 opacity-10">
      <div class="absolute top-20 right-20 w-96 h-96 bg-brand-amber rounded-full blur-3xl"></div>
      <div class="absolute bottom-20 left-20 w-96 h-96 bg-brand-green rounded-full blur-3xl"></div>
    </div>

    <div class="relative max-w-4xl mx-auto px-6 text-center">
      <h2 class="cta-title text-4xl md:text-5xl font-bold text-white mb-6 opacity-0">
        Get Support for Dyslexia
      </h2>
      <p class="cta-subtitle text-xl text-slate-300 mb-10 opacity-0">
        Our specialized programs provide comprehensive support through tutoring, educational interventions, and emotional encouragement for children with dyslexia.
      </p>
      <div class="cta-buttons flex flex-wrap justify-center gap-4 opacity-0">
        <a href="contact.php" class="inline-flex items-center justify-center px-8 py-4 rounded-full bg-brand-amber text-white font-semibold hover:bg-brand-amber/90 transition">
          Contact Us Today
        </a>
        <a href="what-we-offer.php" class="inline-flex items-center justify-center px-8 py-4 rounded-full bg-brand-green text-white font-semibold hover:bg-brand-green/90 transition">
          Our Services
        </a>
      </div>

      <div class="mt-16 pt-8 border-t border-white/20">
        <p class="text-sm text-slate-400">
          Information sourced from: 
          <a href="https://www.mayoclinic.org/diseases-conditions/dyslexia/symptoms-causes/syc-20353552" target="_blank" rel="noopener" class="text-brand-amber hover:text-brand-amber/80 transition">
            Mayo Clinic
          </a>
        </p>
      </div>
    </div>
  </section>

  <!-- Anime.js -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/animejs/3.2.1/anime.min.js"></script>

  <!-- JAVASCRIPT -->
  <script>
    document.addEventListener("DOMContentLoaded", () => {
      const prefersReducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

      if (!prefersReducedMotion) {
        // Hero
        anime.timeline({ easing: "cubicBezier(0.22, 1, 0.36, 1)" })
          .add({ targets: ".hero-eyebrow", opacity: [0, 1], translateY: [10, 0], duration: 600 })
          .add({ targets: ".hero-title", opacity: [0, 1], translateY: [30, 0], duration: 800 }, "-=300")
          .add({ targets: ".hero-subtitle", opacity: [0, 1], translateY: [20, 0], duration: 600 }, "-=400")
          .add({ targets: ".hero-ctas", opacity: [0, 1], scale: [0.95, 1], duration: 600 }, "-=300")
          .add({ targets: ".stat-card", opacity: [0, 1], translateY: [30, 0], duration: 600, delay: anime.stagger(100) }, "-=400");

        const observerOptions = { threshold: 0.15, rootMargin: "0px 0px -100px 0px" };
        
        const observer = new IntersectionObserver((entries) => {
          entries.forEach(entry => {
            if (entry.isIntersecting && !entry.target.classList.contains('animated')) {
              entry.target.classList.add('animated');
              
              if (entry.target.classList.contains('overview-eyebrow')) {
                anime.timeline({ easing: "cubicBezier(0.22, 1, 0.36, 1)" })
                  .add({ targets: ".overview-eyebrow", opacity: [0, 1], translateY: [10, 0], duration: 600 })
                  .add({ targets: ".overview-title", opacity: [0, 1], translateY: [20, 0], duration: 800 }, "-=300")
                  .add({ targets: ".overview-content", opacity: [0, 1], translateY: [30, 0], duration: 800 }, "-=400")
                  .add({ targets: ".overview-highlight", opacity: [0, 1], translateY: [30, 0], duration: 600 }, "-=300");
              }

              if (entry.target.classList.contains('symptoms-eyebrow')) {
                anime.timeline({ easing: "cubicBezier(0.22, 1, 0.36, 1)" })
                  .add({ targets: ".symptoms-eyebrow", opacity: [0, 1], translateY: [10, 0], duration: 600 })
                  .add({ targets: ".symptoms-title", opacity: [0, 1], translateY: [20, 0], duration: 800 }, "-=300")
                  .add({ targets: ".symptoms-subtitle", opacity: [0, 1], translateY: [15, 0], duration: 600 }, "-=400");
              }

              if (entry.target.classList.contains('cta-title')) {
                anime.timeline({ easing: "cubicBezier(0.22, 1, 0.36, 1)" })
                  .add({ targets: ".cta-title", opacity: [0, 1], translateY: [30, 0], duration: 800 })
                  .add({ targets: ".cta-subtitle", opacity: [0, 1], translateY: [20, 0], duration: 600 }, "-=400")
                  .add({ targets: ".cta-buttons", opacity: [0, 1], scale: [0.95, 1], duration: 600 }, "-=200");
              }
            }
          });
        }, observerOptions);

        document.querySelectorAll('.overview-eyebrow, .symptoms-eyebrow, .cta-title').forEach(el => observer.observe(el));
      }

      // Tab functionality
      const tabs = document.querySelectorAll('.age-tab');
      const contents = document.querySelectorAll('.symptoms-content');

      tabs.forEach(tab => {
        tab.addEventListener('click', () => {
          const targetAge = tab.getAttribute('data-age');
          
          tabs.forEach(t => {
            t.classList.remove('active', 'bg-brand-amber', 'text-white');
            t.classList.add('border-2', 'border-slate-300', 'text-slate-700');
          });
          
          tab.classList.remove('border-2', 'border-slate-300', 'text-slate-700');
          tab.classList.add('active', 'bg-brand-amber', 'text-white');
          
          contents.forEach(content => {
            if (content.getAttribute('data-content') === targetAge) {
              content.classList.remove('hidden');
              content.classList.add('active');
              
              if (!prefersReducedMotion) {
                anime({
                  targets: content,
                  opacity: [0, 1],
                  translateY: [20, 0],
                  duration: 500,
                  easing: "easeOutQuad"
                });
              }
            } else {
              content.classList.add('hidden');
              content.classList.remove('active');
            }
          });
        });
      });
    });
  </script>

<?php include 'includes/footer.php'; ?>