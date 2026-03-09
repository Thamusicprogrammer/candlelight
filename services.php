<?php include './includes/header.php'; ?>
<body class="antialiased bg-[#FAFAFA]">

  <!-- HERO HEADER -->
  <section class="relative py-20 bg-white overflow-hidden">
    <div class="services-bg-blob absolute -top-20 -left-40 w-[400px] h-[400px] bg-brand-green/10 rounded-full blur-3xl"></div>
    
    <div class="relative max-w-7xl mx-auto px-6 text-center">
      <span class="section-eyebrow inline-block text-sm font-medium tracking-wide text-brand-green mb-4 opacity-0">
        How We Can Help
      </span>
      <h1 class="section-title text-4xl md:text-5xl lg:text-6xl font-bold text-slate-900 mb-6 opacity-0">
        Supporting Children with <span class="text-brand-amber">Special Needs</span>
      </h1>
      <p class="section-subtitle text-lg text-slate-600 max-w-3xl mx-auto opacity-0">
        We offer a variety of services focusing on specialized therapies, tailored educational programs, and comprehensive family support.
      </p>
    </div>
  </section>

  <!-- EXPANDABLE CARDS SECTION -->
  <section class="relative py-20 bg-[#FAFAFA]">
    <div class="services-bg-blob absolute top-20 -left-40 w-[400px] h-[400px] bg-brand-green/10 rounded-full blur-3xl"></div>
    
    <div class="relative max-w-7xl mx-auto px-6">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        
        <!-- Card 1: Parent & Caregiver Training -->
        <div class="service-card group relative bg-white rounded-3xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-500 opacity-0">
          <div class="relative h-48 bg-gradient-to-br from-pink-400/30 to-rose-400/30 flex items-center justify-center">
            <div class="w-20 h-20 rounded-2xl bg-white/90 backdrop-blur-sm flex items-center justify-center">
              <svg class="w-12 h-12 text-brand-amber" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
              </svg>
            </div>
          </div>
          
          <div class="p-8">
            <h3 class="text-2xl font-bold text-slate-900 mb-3">Parent & Caregiver Training</h3>
            <p class="text-slate-600 mb-6">
              Comprehensive training programs to equip parents and caregivers with the knowledge and skills they need to better support their children.
            </p>
            <button class="know-more-btn inline-flex items-center gap-2 text-brand-amber font-semibold group-hover:gap-3 transition-all">
              Know more 
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
              </svg>
            </button>
          </div>
          
          <div class="expanded-section hidden px-8 pb-8">
            <div class="border-t border-slate-200 pt-6 space-y-3 text-slate-700">
              <p class="font-semibold text-slate-900 mb-4">Our training includes:</p>
              <ul class="space-y-2">
                <li class="flex items-start gap-2">
                  <span class="text-brand-green mt-1">✓</span>
                  <span>Workshops on understanding the specific exceptionalities, such as Autism, ADHD, and Dyslexia.</span>
                </li>
                <li class="flex items-start gap-2">
                  <span class="text-brand-green mt-1">✓</span>
                  <span>Strategies for effective communication and interaction with children with special needs.</span>
                </li>
                <li class="flex items-start gap-2">
                  <span class="text-brand-green mt-1">✓</span>
                  <span>Guidance on creating a supportive and inclusive home environment.</span>
                </li>
                <li class="flex items-start gap-2">
                  <span class="text-brand-green mt-1">✓</span>
                  <span>Emotional and psychological support for parents and caregivers, helping them navigate the unique challenges they may face.</span>
                </li>
              </ul>
            </div>
          </div>
        </div>

        <!-- Card 2: Health & Wellness Coaching -->
        <div class="service-card group relative bg-white rounded-3xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-500 opacity-0">
          <div class="relative h-48 bg-gradient-to-br from-brand-green/30 to-emerald-400/30 flex items-center justify-center">
            <div class="w-20 h-20 rounded-2xl bg-white/90 backdrop-blur-sm flex items-center justify-center">
              <svg class="w-12 h-12 text-brand-amber" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
              </svg>
            </div>
          </div>
          
          <div class="p-8">
            <h3 class="text-2xl font-bold text-slate-900 mb-3">Health & Wellness Coaching</h3>
            <p class="text-slate-600 mb-6">
              We provide health and wellness coaching services to both children and parents or caregivers, offering guidance on maintaining their overall well-being.
            </p>
            <button class="know-more-btn inline-flex items-center gap-2 text-brand-amber font-semibold group-hover:gap-3 transition-all">
              Know more 
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
              </svg>
            </button>
          </div>
          
          <div class="expanded-section hidden px-8 pb-8">
            <div class="border-t border-slate-200 pt-6 space-y-3 text-slate-700">
              <p class="font-semibold text-slate-900 mb-4">Our coaching includes:</p>
              <ul class="space-y-2">
                <li class="flex items-start gap-2">
                  <span class="text-brand-green mt-1">✓</span>
                  <span>Nutritional advice and meal planning to ensure that families maintain a healthy lifestyle.</span>
                </li>
                <li class="flex items-start gap-2">
                  <span class="text-brand-green mt-1">✓</span>
                  <span>Stress management and self-care strategies to help children, parents, and caregivers balance their responsibilities.</span>
                </li>
                <li class="flex items-start gap-2">
                  <span class="text-brand-green mt-1">✓</span>
                  <span>Guidance on accessing healthcare resources and services.</span>
                </li>
              </ul>
            </div>
          </div>
        </div>

        <!-- Card 3: Mental Health Counselling -->
        <div class="service-card group relative bg-white rounded-3xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-500 opacity-0">
          <div class="relative h-48 bg-gradient-to-br from-blue-400/30 to-purple-400/30 flex items-center justify-center">
            <div class="w-20 h-20 rounded-2xl bg-white/90 backdrop-blur-sm flex items-center justify-center">
              <svg class="w-12 h-12 text-brand-amber" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
              </svg>
            </div>
          </div>
          
          <div class="p-8">
            <h3 class="text-2xl font-bold text-slate-900 mb-3">Mental Health Counselling</h3>
            <p class="text-slate-600 mb-6">
              Recognizing the emotional challenges faced by both children and their parents or caregivers, we offer mental health counseling services to support their well-being.
            </p>
            <button class="know-more-btn inline-flex items-center gap-2 text-brand-amber font-semibold group-hover:gap-3 transition-all">
              Know more 
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
              </svg>
            </button>
          </div>
          
          <div class="expanded-section hidden px-8 pb-8">
            <div class="border-t border-slate-200 pt-6 space-y-3 text-slate-700">
              <p class="font-semibold text-slate-900 mb-4">Our counseling includes:</p>
              <ul class="space-y-2">
                <li class="flex items-start gap-2">
                  <span class="text-brand-green mt-1">✓</span>
                  <span>Professional guidance and support for managing stress, anxiety, and emotional well-being.</span>
                </li>
                <li class="flex items-start gap-2">
                  <span class="text-brand-green mt-1">✓</span>
                  <span>Strategies for coping with the unique demands of caring for children with special needs.</span>
                </li>
                <li class="flex items-start gap-2">
                  <span class="text-brand-green mt-1">✓</span>
                  <span>A safe and supportive space for open and confidential discussions.</span>
                </li>
              </ul>
              <div class="mt-6 p-4 bg-gradient-to-r from-brand-amber/10 to-brand-green/10 rounded-xl text-sm">
                <p>We believe in the potential of every child and in the importance of supporting their families. Our foundation strives to provide holistic support that encompasses education, therapy, emotional well-being, and community engagement.</p>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ACCORDION SECTIONS -->
  <section class="relative py-16 bg-white">
    <div class="services-bg-blob absolute bottom-0 -right-40 w-[500px] h-[500px] bg-brand-amber/10 rounded-full blur-3xl"></div>
    
    <div class="relative max-w-5xl mx-auto px-6 space-y-6">
      
      <!-- Accordion 1: Specialized Therapies -->
      <div class="accordion-item bg-white rounded-3xl shadow-lg overflow-hidden border border-slate-100 opacity-0">
        <button class="accordion-header w-full flex items-center justify-between p-8 text-left hover:bg-slate-50 transition-colors">
          <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-blue-500 to-purple-500 flex items-center justify-center text-2xl">
              💉
            </div>
            <h2 class="text-2xl md:text-3xl font-bold text-slate-900">Specialized Therapies</h2>
          </div>
          <svg class="accordion-arrow w-6 h-6 text-brand-amber transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
          </svg>
        </button>
        
        <div class="accordion-content hidden">
          <div class="p-8 pt-0 space-y-6">
            <div class="space-y-4 text-slate-700 leading-relaxed">
              <div class="pl-4 border-l-4 border-brand-amber">
                <h3 class="font-bold text-slate-900 mb-2">Behavioral Therapy</h3>
                <p>Our behavioral interventions are designed to help children improve their social skills and manage their behavior. Using evidence-based approaches like Applied Behavior Analysis (ABA), we aim to encourage positive behavior and mitigate the challenges associated with Autism and ADHD.</p>
              </div>
              
              <div class="pl-4 border-l-4 border-brand-green">
                <h3 class="font-bold text-slate-900 mb-2">Speech Therapy</h3>
                <p>Our speech therapists work closely with children who have speech dyslexia, focusing on enhancing their speech and language skills. We offer personalized therapy sessions to improve articulation, fluency, and voice regulation, thus enabling better communication.</p>
              </div>
              
              <div class="pl-4 border-l-4 border-blue-500">
                <h3 class="font-bold text-slate-900 mb-2">Feeding Therapy</h3>
                <p>For children who struggle with eating and feeding, we offer specialized feeding therapy. Our therapists work with children to address issues related to food textures, tastes, and swallowing, aiming to develop a positive relationship with food and safe eating habits.</p>
              </div>
              
              <div class="pl-4 border-l-4 border-purple-500">
                <h3 class="font-bold text-slate-900 mb-2">Cognitive Therapy</h3>
                <p>We offer cognitive therapy to children with Autism and ADHD, recognizing the potential cognitive challenges they may face. Our therapists engage children in activities and exercises designed to stimulate and improve cognitive functions like attention, memory, and problem-solving skills.</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Accordion 2: Educational Programs -->
      <div class="accordion-item bg-white rounded-3xl shadow-lg overflow-hidden border border-slate-100 opacity-0">
        <button class="accordion-header w-full flex items-center justify-between p-8 text-left hover:bg-slate-50 transition-colors">
          <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-brand-green to-emerald-400 flex items-center justify-center text-2xl">
              📚
            </div>
            <h2 class="text-2xl md:text-3xl font-bold text-slate-900">Specialized Educational Programs</h2>
          </div>
          <svg class="accordion-arrow w-6 h-6 text-brand-amber transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
          </svg>
        </button>
        
        <div class="accordion-content hidden">
          <div class="p-8 pt-0 space-y-6">
            <p class="text-slate-700 leading-relaxed mb-6">
              We offer individualized educational programs, tailored specifically to meet each child's unique needs. These programs support children's learning and development, considering their strengths and areas that need improvement.
            </p>
            
            <div class="space-y-4 text-slate-700 leading-relaxed">
              <div class="pl-4 border-l-4 border-brand-amber">
                <h3 class="font-bold text-slate-900 mb-2">Individualized Learning Plans</h3>
                <p>Our educators create personalized learning plans for each child, focusing on their specific learning style and pace. We incorporate adaptive learning materials and techniques to ensure an effective learning experience.</p>
              </div>
              
              <div class="pl-4 border-l-4 border-brand-green">
                <h3 class="font-bold text-slate-900 mb-2">Skill Development</h3>
                <p>Our programs are designed to develop both academic and life skills. We aim to improve children's literacy and numeracy skills, while simultaneously enhancing daily living skills such as self-care and social interaction.</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Accordion 3: Supportive Resources -->
      <div class="accordion-item bg-white rounded-3xl shadow-lg overflow-hidden border border-slate-100 opacity-0">
        <button class="accordion-header w-full flex items-center justify-between p-8 text-left hover:bg-slate-50 transition-colors">
          <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-brand-amber to-orange-400 flex items-center justify-center text-2xl">
              🛠️
            </div>
            <h2 class="text-2xl md:text-3xl font-bold text-slate-900">Supportive Resources and Services</h2>
          </div>
          <svg class="accordion-arrow w-6 h-6 text-brand-amber transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
          </svg>
        </button>
        
        <div class="accordion-content hidden">
          <div class="p-8 pt-0 space-y-6">
            <p class="text-slate-700 leading-relaxed mb-6">
              We provide a range of supportive resources and services to enhance the overall development of children with Autism, ADHD, and speech dyslexia.
            </p>
            
            <div class="space-y-4 text-slate-700 leading-relaxed">
              <div class="pl-4 border-l-4 border-blue-500">
                <h3 class="font-bold text-slate-900 mb-2">Assistive Technology</h3>
                <p>We incorporate assistive devices and technology to support children's learning and communication. These tools aid speech and language, support learning, and assist with daily tasks.</p>
              </div>
              
              <div class="pl-4 border-l-4 border-purple-500">
                <h3 class="font-bold text-slate-900 mb-2">Social and Emotional Support</h3>
                <p>We offer counseling and support groups to help children navigate their emotions and social relationships. Our counselors provide a safe and supportive environment for children to express their feelings and learn effective coping strategies.</p>
              </div>
              
              <div class="pl-4 border-l-4 border-pink-500">
                <h3 class="font-bold text-slate-900 mb-2">Physical and Occupational Therapy</h3>
                <p>For children experiencing physical challenges or difficulties with fine motor skills, our physical and occupational therapists provide targeted interventions. These therapies aim to improve strength, balance, coordination, and the skills necessary for daily tasks.</p>
              </div>
            </div>
            
            <div class="mt-8 p-6 bg-gradient-to-r from-brand-amber/10 to-brand-green/10 rounded-2xl">
              <p class="text-slate-700 leading-relaxed">
                Through these comprehensive services, we aim to support the holistic development of children with Autism, ADHD, and speech dyslexia, empowering them to reach their full potential and lead fulfilling lives.
              </p>
            </div>
          </div>
        </div>
      </div>

    </div>
  </section>

  

  <!-- BOTTOM FEATURE GRID -->
  <section class="relative py-20 bg-white">
    <div class="services-bg-blob absolute bottom-0 right-0 w-[500px] h-[500px] bg-brand-amber/10 rounded-full blur-3xl"></div>
    
    <div class="relative max-w-7xl mx-auto px-6">
      <div class="text-center mb-16">
        <span class="inline-block text-sm font-medium tracking-wide text-brand-green mb-4">What we do</span>
        <h2 class="text-4xl md:text-5xl font-bold text-slate-900 mb-6">
          Supporting Children With <span class="text-brand-amber">Special Needs</span>
        </h2>
        <p class="text-lg text-slate-600 max-w-3xl mx-auto">
          We aim to create a nurturing environment that fosters the individual potential of these children, allowing them to shine brightly and thrive.
        </p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="feature-item bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 opacity-0">
          <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-brand-green to-emerald-400 flex items-center justify-center mb-4">
            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
            </svg>
          </div>
          <h3 class="text-lg font-bold text-slate-900 mb-2">Educational Programs</h3>
          <p class="text-sm text-slate-600">Specialized educational programs tailored to each child's unique needs.</p>
        </div>

        <div class="feature-item bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 opacity-0">
          <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-brand-amber to-orange-400 flex items-center justify-center mb-4">
            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>
            </svg>
          </div>
          <h3 class="text-lg font-bold text-slate-900 mb-2">Supportive Resources</h3>
          <p class="text-sm text-slate-600">Comprehensive resources to enhance overall child development.</p>
        </div>

        <div class="feature-item bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 opacity-0">
          <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-blue-500 to-purple-500 flex items-center justify-center mb-4">
            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
          </div>
          <h3 class="text-lg font-bold text-slate-900 mb-2">Care Community</h3>
          <p class="text-sm text-slate-600">Building a supportive network for families and children.</p>
        </div>

        <div class="feature-item bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 opacity-0">
          <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-pink-500 to-rose-500 flex items-center justify-center mb-4">
            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
            </svg>
          </div>
          <h3 class="text-lg font-bold text-slate-900 mb-2">Increased Awareness</h3>
          <p class="text-sm text-slate-600">Promoting understanding and inclusivity in communities.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- JAVASCRIPT -->
  <script>
    document.addEventListener("DOMContentLoaded", () => {
      const prefersReducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

      /* ===== ENTRANCE ANIMATIONS ===== */
      if (!prefersReducedMotion) {
        // Hero section
        anime.timeline({ easing: "cubicBezier(0.22, 1, 0.36, 1)" })
          .add({ targets: ".section-eyebrow", opacity: [0, 1], translateY: [12, 0], duration: 800 })
          .add({ targets: ".section-title", opacity: [0, 1], translateY: [40, 0], duration: 1000 }, "-=400")
          .add({ targets: ".section-subtitle", opacity: [0, 1], translateY: [20, 0], duration: 800 }, "-=600");

        // Scroll-triggered animations
        const observerOptions = { threshold: 0.15, rootMargin: "0px 0px -100px 0px" };
        
        const observer = new IntersectionObserver((entries) => {
          entries.forEach(entry => {
            if (entry.isIntersecting && !entry.target.classList.contains('animated')) {
              entry.target.classList.add('animated');
              
              if (entry.target.classList.contains('accordion-item')) {
                anime({
                  targets: entry.target,
                  opacity: [0, 1],
                  translateY: [40, 0],
                  duration: 800,
                  easing: "cubicBezier(0.22, 1, 0.36, 1)"
                });
              }
              
              if (entry.target.classList.contains('service-card') || entry.target.classList.contains('feature-item')) {
                const items = entry.target.parentElement.querySelectorAll('.service-card, .feature-item');
                anime({
                  targets: items,
                  opacity: [0, 1],
                  translateY: [40, 0],
                  scale: [0.95, 1],
                  duration: 800,
                  delay: anime.stagger(120),
                  easing: "cubicBezier(0.22, 1, 0.36, 1)"
                });
              }
            }
          });
        }, observerOptions);

        document.querySelectorAll('.accordion-item, .service-card, .feature-item').forEach(el => observer.observe(el));

        // Background blob breathing
        anime({
          targets: ".services-bg-blob",
          scale: [1, 1.1],
          duration: 7000,
          easing: "easeInOutSine",
          direction: "alternate",
          loop: true,
        });
      }

      /* ===== ACCORDION FUNCTIONALITY ===== */
      document.querySelectorAll('.accordion-header').forEach(header => {
        header.addEventListener('click', () => {
          const item = header.parentElement;
          const content = item.querySelector('.accordion-content');
          const arrow = header.querySelector('.accordion-arrow');
          const isOpen = !content.classList.contains('hidden');

          if (isOpen) {
            // Close
            if (!prefersReducedMotion) {
              anime({
                targets: content,
                maxHeight: [content.scrollHeight, 0],
                opacity: [1, 0],
                duration: 400,
                easing: 'easeInQuad',
                complete: () => content.classList.add('hidden')
              });
              anime({ targets: arrow, rotate: '0deg', duration: 300 });
            } else {
              content.classList.add('hidden');
            }
          } else {
            // Open
            content.classList.remove('hidden');
            if (!prefersReducedMotion) {
              anime({
                targets: content,
                maxHeight: [0, content.scrollHeight],
                opacity: [0, 1],
                duration: 500,
                easing: 'easeOutQuad'
              });
              anime({ targets: arrow, rotate: '180deg', duration: 300 });
            }
          }
        });
      });

      /* ===== EXPANDABLE CARDS FUNCTIONALITY ===== */
      document.querySelectorAll('.know-more-btn').forEach(btn => {
        btn.addEventListener('click', (e) => {
          e.stopPropagation();
          const card = btn.closest('.service-card');
          const section = card.querySelector('.expanded-section');
          const isExpanded = !section.classList.contains('hidden');

          if (isExpanded) {
            // Collapse
            if (!prefersReducedMotion) {
              anime({
                targets: section,
                maxHeight: [section.scrollHeight, 0],
                opacity: [1, 0],
                duration: 400,
                easing: 'easeInQuad',
                complete: () => section.classList.add('hidden')
              });
              anime({ targets: btn.querySelector('svg'), rotate: '0deg', duration: 300 });
            } else {
              section.classList.add('hidden');
            }
            btn.innerHTML = `Know more <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>`;
          } else {
            // Expand
            section.classList.remove('hidden');
            if (!prefersReducedMotion) {
              anime({
                targets: section,
                maxHeight: [0, section.scrollHeight],
                opacity: [0, 1],
                duration: 500,
                easing: 'easeOutQuad'
              });
              anime({ targets: btn.querySelector('svg'), rotate: '180deg', duration: 300 });
            }
            btn.innerHTML = `Close <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>`;
          }
        });
      });
    });
  </script>
<?php include './includes/footer.php'; ?>