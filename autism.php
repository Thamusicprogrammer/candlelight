<?php include 'includes/header.php'; ?>

  <!-- Custom Brand Color Definitions for Autism Page -->
  <style>
    :root {
      --brand-blue: #3B82F6;
      --brand-green: #10B981;
      --brand-amber: #F59E0B;
    }
    
    .text-brand-blue { color: var(--brand-blue); }
    .bg-brand-blue { background-color: var(--brand-blue); }
    .border-brand-blue { border-color: var(--brand-blue); }
    
    .text-brand-green { color: var(--brand-green); }
    .bg-brand-green { background-color: var(--brand-green); }
    .border-brand-green { border-color: var(--brand-green); }
    
    .text-brand-amber { color: var(--brand-amber); }
    .bg-brand-amber { background-color: var(--brand-amber); }
    .border-brand-amber { border-color: var(--brand-amber); }

    .bg-brand-blue\/10 { background-color: rgba(59, 130, 246, 0.1); }
    
    /* Tab Styling */
    .tab-btn {
      background: #f1f5f9;
      color: #64748b;
    }
    
    .tab-btn.active {
      background: linear-gradient(135deg, #3B82F6 0%, #8B5CF6 100%);
      color: white;
      box-shadow: 0 4px 6px -1px rgba(59, 130, 246, 0.3);
    }
    
    .tab-content {
      display: none;
    }
    
    .tab-content.active {
      display: block;
    }
  </style>

  <!-- HERO SECTION -->
  <section class="relative min-h-[70vh] overflow-hidden bg-gradient-to-br from-blue-50 via-white to-purple-50">
    <div class="hero-bg-blob absolute -top-40 -left-40 w-[600px] h-[600px] bg-brand-blue/10 rounded-full blur-3xl"></div>
    <div class="hero-bg-blob absolute top-1/2 -right-40 w-[500px] h-[500px] bg-purple-400/10 rounded-full blur-3xl"></div>
    
    <div class="relative max-w-7xl mx-auto px-6 pt-32 pb-20">
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
        
        <!-- Left Content -->
        <div class="space-y-8">
          <span class="hero-eyebrow inline-block text-sm font-medium tracking-wide text-brand-blue uppercase opacity-0">
            Understanding Neurodiversity
          </span>
          
          <h1 class="hero-title text-5xl md:text-6xl lg:text-7xl font-bold leading-tight text-slate-900 opacity-0">
            What is <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-purple-600">Autism?</span>
          </h1>
          
          <p class="hero-subtitle text-xl text-slate-600 leading-relaxed opacity-0">
            Autism spectrum disorder is a diverse group of conditions related to brain development, affecting approximately <span class="font-bold text-brand-blue">1 in 100 children</span> worldwide.
          </p>
          
          <div class="hero-ctas flex flex-wrap gap-4 opacity-0">
            <a href="#key-facts" class="inline-flex items-center justify-center px-8 py-4 rounded-full bg-gradient-to-r from-blue-600 to-purple-600 text-white font-semibold shadow-lg hover:shadow-xl transition">
              Learn Key Facts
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
              src="images/boy-having-fun-507031927.webp" 
              alt="Child with autism" 
              class="w-full h-[500px] object-cover"
            />
            <div class="absolute inset-0 bg-gradient-to-t from-blue-900/50 to-transparent"></div>
          </div>
          
          <!-- Floating Stats Card -->
          <div class="absolute -bottom-8 -left-8 bg-white/90 backdrop-blur-lg rounded-2xl p-6 shadow-xl">
            <div class="flex items-center gap-4">
              <div class="w-16 h-16 rounded-xl bg-gradient-to-br from-blue-500 to-purple-500 flex items-center justify-center">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
              </div>
              <div>
                <p class="text-2xl font-bold text-slate-900">~1 in 100</p>
                <p class="text-sm text-slate-600">Children affected globally</p>
              </div>
            </div>
          </div>
        </div>
        
      </div>
    </div>
  </section>

  <!-- QUICK STATS BAR -->
  <section class="relative py-8 bg-white border-y border-slate-200">
    <div class="max-w-7xl mx-auto px-6">
      <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
        <div class="stat-item opacity-0">
          <div class="text-3xl font-bold text-brand-blue mb-1">1 in 100</div>
          <div class="text-sm text-slate-600">Children worldwide</div>
        </div>
        <div class="stat-item opacity-0">
          <div class="text-3xl font-bold text-purple-600 mb-1">Early</div>
          <div class="text-sm text-slate-600">Detection possible</div>
        </div>
        <div class="stat-item opacity-0">
          <div class="text-3xl font-bold text-brand-green mb-1">Evidence-Based</div>
          <div class="text-sm text-slate-600">Interventions work</div>
        </div>
        <div class="stat-item opacity-0">
          <div class="text-3xl font-bold text-brand-amber mb-1">Lifelong</div>
          <div class="text-sm text-slate-600">Support available</div>
        </div>
      </div>
    </div>
  </section>

  <!-- KEY FACTS SECTION -->
  <section id="key-facts" class="relative py-24 bg-gradient-to-br from-slate-50 to-blue-50">
    <div class="services-bg-blob absolute top-20 -right-40 w-[500px] h-[500px] bg-brand-blue/10 rounded-full blur-3xl"></div>
    
    <div class="relative max-w-7xl mx-auto px-6">
      <div class="text-center mb-16">
        <span class="section-eyebrow inline-block text-sm font-medium tracking-wide text-brand-blue mb-4 opacity-0">
          Essential Information
        </span>
        <h2 class="section-title text-4xl md:text-5xl font-bold text-slate-900 mb-6 opacity-0">
          Key Facts About <span class="text-brand-blue">Autism</span>
        </h2>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        
        <!-- Fact Card 1 -->
        <div class="fact-card group bg-white rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 opacity-0">
          <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-blue-500 to-purple-500 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
            </svg>
          </div>
          <h3 class="text-xl font-bold text-slate-900 mb-3">Diverse Spectrum</h3>
          <p class="text-slate-600 leading-relaxed">
            Autism spectrum disorder constitutes a diverse group of conditions related to development of the brain, with varying abilities and characteristics.
          </p>
        </div>

        <!-- Fact Card 2 -->
        <div class="fact-card group bg-white rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 opacity-0">
          <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-brand-green to-emerald-400 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
          </div>
          <h3 class="text-xl font-bold text-slate-900 mb-3">Early Detection</h3>
          <p class="text-slate-600 leading-relaxed">
            Characteristics may be detected in early childhood, though autism is often not diagnosed until later. Early intervention is key.
          </p>
        </div>

        <!-- Fact Card 3 -->
        <div class="fact-card group bg-white rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 opacity-0">
          <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-purple-500 to-pink-500 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
          </div>
          <h3 class="text-xl font-bold text-slate-900 mb-3">Varying Needs</h3>
          <p class="text-slate-600 leading-relaxed">
            While some people with autism can live independently, others have severe disabilities and require lifelong care and support.
          </p>
        </div>

        <!-- Fact Card 4 -->
        <div class="fact-card group bg-white rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 opacity-0">
          <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-brand-amber to-orange-400 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
            </svg>
          </div>
          <h3 class="text-xl font-bold text-slate-900 mb-3">Evidence-Based Care</h3>
          <p class="text-slate-600 leading-relaxed">
            Psychosocial interventions can improve communication and social skills, positively impacting well-being and quality of life.
          </p>
        </div>

        <!-- Fact Card 5 -->
        <div class="fact-card group bg-white rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 opacity-0">
          <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-teal-500 to-cyan-500 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
          </div>
          <h3 class="text-xl font-bold text-slate-900 mb-3">Community Support</h3>
          <p class="text-slate-600 leading-relaxed">
            Care needs to be accompanied by actions at community and societal levels for greater accessibility and inclusivity.
          </p>
        </div>

        <!-- Fact Card 6 -->
        <div class="fact-card group bg-white rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 opacity-0">
          <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-rose-500 to-pink-500 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
            </svg>
          </div>
          <h3 class="text-xl font-bold text-slate-900 mb-3">Family Impact</h3>
          <p class="text-slate-600 leading-relaxed">
            Demands on families providing care can be significant. Societal attitudes and support systems are crucial for quality of life.
          </p>
        </div>

      </div>
    </div>
  </section>

  <!-- OVERVIEW SECTION WITH TABS -->
  <section class="relative py-24 bg-white">
    <div class="services-bg-blob absolute bottom-0 -left-40 w-[500px] h-[500px] bg-purple-400/10 rounded-full blur-3xl"></div>
    
    <div class="relative max-w-6xl mx-auto px-6">
      
      <div class="text-center mb-12">
        <h2 class="section-title-2 text-4xl md:text-5xl font-bold text-slate-900 mb-6 opacity-0">
          Understanding Autism <span class="text-brand-blue">In-Depth</span>
        </h2>
      </div>

      <!-- Tab Navigation -->
      <div class="tabs-nav flex flex-wrap justify-center gap-4 mb-12 opacity-0">
        <button class="tab-btn active px-6 py-3 rounded-full font-semibold transition-all" data-tab="overview">
          Overview
        </button>
        <button class="tab-btn px-6 py-3 rounded-full font-semibold transition-all" data-tab="causes">
          Causes
        </button>
        <button class="tab-btn px-6 py-3 rounded-full font-semibold transition-all" data-tab="epidemiology">
          Epidemiology
        </button>
        <button class="tab-btn px-6 py-3 rounded-full font-semibold transition-all" data-tab="care">
          Assessment & Care
        </button>
      </div>

      <!-- Tab Content -->
      <div class="tab-content-wrapper">
        
        <!-- Overview Tab -->
        <div class="tab-content active" data-content="overview">
          <div class="bg-gradient-to-br from-blue-50 to-purple-50 rounded-3xl p-8 md:p-12">
            <h3 class="text-2xl font-bold text-slate-900 mb-6">What is Autism Spectrum Disorder?</h3>
            <div class="space-y-4 text-slate-700 leading-relaxed">
              <p>
                Autism spectrum disorders (ASD) are a diverse group of conditions characterized by some degree of difficulty with social interaction and communication. Other characteristics include atypical patterns of activities and behaviours, such as difficulty with transition from one activity to another, a focus on details and unusual reactions to sensations.
              </p>
              <p>
                The abilities and needs of autistic people vary and can evolve over time. While some people with autism can live independently, others have severe disabilities and require lifelong care and support. Autism often has an impact on education and employment opportunities.
              </p>
              <p>
                In addition, the demands on families providing care and support can be significant. Societal attitudes and the level of support provided by local and national authorities are important factors determining the quality of life of people with autism.
              </p>
              <p>
                Characteristics of autism may be detected in early childhood, but autism is often not diagnosed until much later. People with autism often have co-occurring conditions, including epilepsy, depression, anxiety and attention deficit hyperactivity disorder as well as challenging behaviours such as difficulty sleeping and self-injury.
              </p>
              <p class="font-semibold text-brand-blue">
                The level of intellectual functioning among autistic people varies widely, extending from profound impairment to superior levels.
              </p>
            </div>
          </div>
        </div>

        <!-- Causes Tab -->
        <div class="tab-content hidden" data-content="causes">
          <div class="bg-gradient-to-br from-purple-50 to-pink-50 rounded-3xl p-8 md:p-12">
            <h3 class="text-2xl font-bold text-slate-900 mb-6">What Causes Autism?</h3>
            <div class="space-y-6">
              <div class="space-y-4 text-slate-700 leading-relaxed">
                <p>
                  Available scientific evidence suggests that there are probably many factors that make a child more likely to have autism, including <span class="font-semibold text-purple-600">environmental and genetic factors</span>.
                </p>
              </div>

              <!-- Myth Buster Box -->
              <div class="bg-white rounded-2xl p-6 border-l-4 border-red-500">
                <div class="flex items-start gap-4">
                  <div class="w-12 h-12 rounded-xl bg-red-100 flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                  </div>
                  <div>
                    <h4 class="font-bold text-slate-900 mb-2">Vaccine Myth Debunked</h4>
                    <p class="text-slate-700 leading-relaxed">
                      Extensive research using various methods conducted over many years has demonstrated that the measles, mumps and rubella (MMR) vaccine <span class="font-bold">does not cause autism</span>. Studies that were interpreted as indicating any such link were flawed, and some authors had undeclared biases.
                    </p>
                    <p class="text-slate-700 leading-relaxed mt-3">
                      Evidence also shows that other childhood vaccines do not increase the risk of autism. Extensive research into preservatives like thiomersal and additives like aluminium in vaccines strongly concluded these do not increase autism risk.
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Epidemiology Tab -->
        <div class="tab-content hidden" data-content="epidemiology">
          <div class="bg-gradient-to-br from-green-50 to-teal-50 rounded-3xl p-8 md:p-12">
            <h3 class="text-2xl font-bold text-slate-900 mb-6">Autism Prevalence Worldwide</h3>
            <div class="space-y-6">
              <div class="text-slate-700 leading-relaxed space-y-4">
                <p>
                  It is estimated that worldwide about <span class="text-3xl font-bold text-brand-green">1 in 100</span> children has autism. This estimate represents an average figure, and reported prevalence varies substantially across studies.
                </p>
                <p>
                  Some well-controlled studies have reported figures that are substantially higher. The prevalence of autism in many low- and middle-income countries is unknown.
                </p>
              </div>

              <!-- Visual Stats -->
              <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
                <div class="bg-white rounded-2xl p-6 text-center shadow-lg">
                  <div class="text-4xl font-bold text-brand-green mb-2">~1%</div>
                  <div class="text-sm text-slate-600">Global prevalence rate</div>
                </div>
                <div class="bg-white rounded-2xl p-6 text-center shadow-lg">
                  <div class="text-4xl font-bold text-blue-600 mb-2">Varies</div>
                  <div class="text-sm text-slate-600">Across regions</div>
                </div>
                <div class="bg-white rounded-2xl p-6 text-center shadow-lg">
                  <div class="text-4xl font-bold text-purple-600 mb-2">Unknown</div>
                  <div class="text-sm text-slate-600">In many LMICs</div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Care Tab -->
        <div class="tab-content hidden" data-content="care">
          <div class="bg-gradient-to-br from-amber-50 to-orange-50 rounded-3xl p-8 md:p-12">
            <h3 class="text-2xl font-bold text-slate-900 mb-6">Assessment & Care</h3>
            <div class="space-y-6 text-slate-700 leading-relaxed">
              <p>
                A broad range of interventions, from early childhood and across the life span, can optimize the development, health, well-being and quality of life of autistic people.
              </p>
              
              <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white rounded-2xl p-6 border-l-4 border-brand-amber">
                  <h4 class="font-bold text-slate-900 mb-3">Early Intervention</h4>
                  <p class="text-slate-600">
                    Timely access to early evidence-based psychosocial interventions can improve the ability of autistic children to communicate effectively and interact socially.
                  </p>
                </div>
                
                <div class="bg-white rounded-2xl p-6 border-l-4 border-brand-green">
                  <h4 class="font-bold text-slate-900 mb-3">Routine Monitoring</h4>
                  <p class="text-slate-600">
                    Monitoring of child development as part of routine maternal and child health care is recommended for early detection.
                  </p>
                </div>
                
                <div class="bg-white rounded-2xl p-6 border-l-4 border-blue-600">
                  <h4 class="font-bold text-slate-900 mb-3">Comprehensive Support</h4>
                  <p class="text-slate-600">
                    Once diagnosed, children and families should receive relevant information, services, referrals, and practical support according to individual needs.
                  </p>
                </div>
                
                <div class="bg-white rounded-2xl p-6 border-l-4 border-purple-600">
                  <h4 class="font-bold text-slate-900 mb-3">Integrated Services</h4>
                  <p class="text-slate-600">
                    Healthcare needs require integrated services including health promotion, care and rehabilitation, with collaboration across sectors.
                  </p>
                </div>
              </div>

              <div class="bg-white rounded-2xl p-6 mt-6">
                <p class="font-semibold text-brand-blue mb-3">Key Principles:</p>
                <ul class="space-y-2">
                  <li class="flex items-start gap-2">
                    <span class="text-brand-green mt-1">✓</span>
                    <span>Interventions should be designed with participation of people with autism</span>
                  </li>
                  <li class="flex items-start gap-2">
                    <span class="text-brand-green mt-1">✓</span>
                    <span>Care must be accompanied by community and societal level actions</span>
                  </li>
                  <li class="flex items-start gap-2">
                    <span class="text-brand-green mt-1">✓</span>
                    <span>Focus on greater accessibility, inclusivity and support</span>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- CTA SECTION -->
  <section id="support" class="relative py-24 bg-gradient-to-br from-blue-600 to-purple-600 overflow-hidden">
    <div class="hero-bg-blob absolute -top-20 -right-40 w-[500px] h-[500px] bg-white/10 rounded-full blur-3xl"></div>
    
    <div class="relative max-w-4xl mx-auto px-6 text-center">
      <h2 class="cta-title text-4xl md:text-5xl font-bold text-white mb-6 opacity-0">
        Need Support or Have Questions?
      </h2>
      <p class="cta-subtitle text-xl text-blue-100 mb-10 opacity-0">
        Our team is here to provide guidance, resources, and compassionate care for children with autism and their families.
      </p>
      <div class="cta-buttons flex flex-wrap justify-center gap-4 opacity-0">
        <a href="/contact" class="inline-flex items-center justify-center px-8 py-4 rounded-full bg-white text-blue-600 font-semibold shadow-lg hover:shadow-xl transition">
          Contact Us Today
        </a>
        <a href="/what-we-offer" class="inline-flex items-center justify-center px-8 py-4 rounded-full border-2 border-white text-white hover:bg-white/10 transition">
          Our Services
        </a>
      </div>

      <!-- Attribution -->
      <div class="mt-16 pt-8 border-t border-white/20">
        <p class="text-sm text-blue-100">
          Information sourced from: 
          <a href="https://www.who.int/news-room/fact-sheets/detail/autism-spectrum-disorders" target="_blank" rel="noopener" class="underline hover:text-white transition">
            World Health Organization
          </a>
        </p>
      </div>
    </div>
  </section>

  <!-- Anime.js for advanced animations -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/animejs/3.2.1/anime.min.js"></script>

  <!-- JAVASCRIPT -->
  <script>
    document.addEventListener("DOMContentLoaded", () => {
      const prefersReducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

      /* ===== TAB FUNCTIONALITY ===== */
      const tabBtns = document.querySelectorAll('.tab-btn');
      const tabContents = document.querySelectorAll('.tab-content');
      
      tabBtns.forEach(btn => {
        btn.addEventListener('click', () => {
          const targetTab = btn.getAttribute('data-tab');
          
          // Remove active class from all tabs
          tabBtns.forEach(b => b.classList.remove('active'));
          tabContents.forEach(c => {
            c.classList.remove('active');
            c.classList.add('hidden');
          });
          
          // Add active class to clicked tab
          btn.classList.add('active');
          const targetContent = document.querySelector(`[data-content="${targetTab}"]`);
          targetContent.classList.remove('hidden');
          targetContent.classList.add('active');
        });
      });

      /* ===== HERO ANIMATIONS ===== */
      if (!prefersReducedMotion) {
        anime.timeline({ easing: "cubicBezier(0.22, 1, 0.36, 1)" })
          .add({ targets: ".hero-eyebrow", opacity: [0, 1], translateY: [12, 0], duration: 800 })
          .add({ targets: ".hero-title", opacity: [0, 1], translateY: [60, 0], duration: 1000 }, "-=400")
          .add({ targets: ".hero-subtitle", opacity: [0, 1], translateY: [30, 0], duration: 800 }, "-=600")
          .add({ targets: ".hero-ctas", opacity: [0, 1], scale: [0.95, 1], duration: 600 }, "-=400")
          .add({ targets: ".hero-visual", opacity: [0, 1], scale: [0.96, 1], duration: 1000 }, "-=800");

        // Stats bar
        const statsObserver = new IntersectionObserver((entries) => {
          entries.forEach(entry => {
            if (entry.isIntersecting && !entry.target.classList.contains('animated')) {
              entry.target.classList.add('animated');
              const items = entry.target.querySelectorAll('.stat-item');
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

        document.querySelectorAll('.stat-item').forEach(item => {
          statsObserver.observe(item.parentElement);
        });

        // Key facts section
        const factsObserver = new IntersectionObserver((entries) => {
          entries.forEach(entry => {
            if (entry.isIntersecting && !entry.target.classList.contains('animated')) {
              entry.target.classList.add('animated');
              
              anime({
                targets: ".section-eyebrow",
                opacity: [0, 1],
                translateY: [12, 0],
                duration: 600,
                easing: "cubicBezier(0.22, 1, 0.36, 1)"
              });
              
              anime({
                targets: ".section-title",
                opacity: [0, 1],
                translateY: [30, 0],
                duration: 800,
                easing: "cubicBezier(0.22, 1, 0.36, 1)"
              });
              
              anime({
                targets: ".fact-card",
                opacity: [0, 1],
                translateY: [40, 0],
                scale: [0.95, 1],
                duration: 800,
                delay: anime.stagger(100),
                easing: "cubicBezier(0.22, 1, 0.36, 1)"
              });
            }
          });
        }, { threshold: 0.15 });

        factsObserver.observe(document.querySelector('#key-facts'));

        // Tabs section
        const tabsObserver = new IntersectionObserver((entries) => {
          entries.forEach(entry => {
            if (entry.isIntersecting && !entry.target.classList.contains('animated')) {
              entry.target.classList.add('animated');
              
              anime({
                targets: ".section-title-2",
                opacity: [0, 1],
                translateY: [30, 0],
                duration: 800,
                easing: "cubicBezier(0.22, 1, 0.36, 1)"
              });
              
              anime({
                targets: ".tabs-nav",
                opacity: [0, 1],
                translateY: [20, 0],
                duration: 600,
                easing: "cubicBezier(0.22, 1, 0.36, 1)"
              });
            }
          });
        }, { threshold: 0.2 });

        const tabSection = document.querySelector('.tabs-nav');
        if (tabSection) tabsObserver.observe(tabSection.parentElement);

        // CTA section
        const ctaObserver = new IntersectionObserver((entries) => {
          entries.forEach(entry => {
            if (entry.isIntersecting && !entry.target.classList.contains('animated')) {
              entry.target.classList.add('animated');
              
              anime.timeline({ easing: "cubicBezier(0.22, 1, 0.36, 1)" })
                .add({ targets: ".cta-title", opacity: [0, 1], translateY: [30, 0], duration: 800 })
                .add({ targets: ".cta-subtitle", opacity: [0, 1], translateY: [20, 0], duration: 600 }, "-=400")
                .add({ targets: ".cta-buttons", opacity: [0, 1], scale: [0.95, 1], duration: 600 }, "-=300");
            }
          });
        }, { threshold: 0.3 });

        const ctaSection = document.querySelector('#support');
        if (ctaSection) ctaObserver.observe(ctaSection);
      }
    });
  </script>

<?php include 'includes/footer.php'; ?>