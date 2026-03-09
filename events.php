<?php include './includes/header.php'; ?>

<!-- ═══════════════════════════════════════════════════════════════
     EVENTS PAGE - CANDLELIGHT FOUNDATION
     Design System: Navy/Gold + Glass Morphism + Scroll Animations
════════════════════════════════════════════════════════════════ -->

<style>
  /* Events Page Specific Styles */
  .events-hero-gradient {
    background: linear-gradient(135deg, rgba(26, 35, 126, 0.95) 0%, rgba(63, 81, 181, 0.9) 50%, rgba(255, 167, 38, 0.85) 100%);
  }
  
  .event-card {
    transition: all 0.5s cubic-bezier(0.22, 1, 0.36, 1);
  }
  
  .event-card:hover {
    transform: translateY(-8px);
  }
  
  .event-card:hover .event-image {
    transform: scale(1.05);
  }
  
  .event-image {
    transition: transform 0.6s ease;
  }
  
  .date-badge {
    background: linear-gradient(135deg, #FFA726 0%, #FB8C00 100%);
  }
  
  .past-event-overlay {
    background: linear-gradient(to top, rgba(26, 35, 126, 0.9), transparent);
  }
  
  .support-pillar {
    transition: all 0.4s ease;
  }
  
  .support-pillar:hover {
    transform: translateY(-10px);
  }
  
  .support-pillar:hover .pillar-icon {
    transform: scale(1.1) rotate(5deg);
  }
  
  .pillar-icon {
    transition: all 0.4s ease;
  }
  
  /* Empty state animation */
  @keyframes pulse-soft {
    0%, 100% { opacity: 0.6; }
    50% { opacity: 1; }
  }
  
  .empty-state {
    animation: pulse-soft 2s ease-in-out infinite;
  }
</style>

<!-- ═══════════════════════════════════════════════════════════════
     HERO SECTION
════════════════════════════════════════════════════════════════ -->
<section class="relative min-h-[50vh] flex items-center justify-center overflow-hidden">
  <!-- Background -->
  <div class="absolute inset-0">
    <div class="absolute inset-0 events-hero-gradient"></div>
    <!-- Decorative Elements -->
    <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-candlelight-500/20 rounded-full blur-3xl translate-x-1/3 -translate-y-1/3"></div>
    <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-navy-600/30 rounded-full blur-3xl -translate-x-1/4 translate-y-1/4"></div>
    <!-- Grid Pattern -->
    <div class="absolute inset-0 opacity-5" style="background-image: linear-gradient(rgba(255,255,255,.3) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.3) 1px, transparent 1px); background-size: 60px 60px;"></div>
  </div>

  <div class="relative z-10 max-w-7xl mx-auto px-6 py-24 text-center">
    <!-- Breadcrumb -->
    <nav class="mb-6 reveal">
      <ol class="flex items-center justify-center gap-2 text-sm text-white/70">
        <li><a href="index.php" class="hover:text-white transition-colors">Home</a></li>
        <li><i class="fas fa-chevron-right text-xs"></i></li>
        <li class="text-white">Events</li>
      </ol>
    </nav>

    <h1 class="text-5xl md:text-6xl lg:text-7xl font-display font-bold text-white mb-6 reveal">
      Upcoming <span class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-300 via-orange-400 to-orange-500">Events</span>
    </h1>
    
    <p class="text-xl text-gray-200 max-w-2xl mx-auto reveal">
      Join us for workshops, training sessions, community gatherings, and special programs designed to support children with special needs and their families.
    </p>

    <!-- Decorative Shapes -->
    <div class="absolute top-20 left-10 w-20 h-20 border-2 border-white/10 rounded-full animate-float hidden lg:block"></div>
    <div class="absolute bottom-20 right-10 w-32 h-32 border-2 border-white/10 rounded-full animate-float hidden lg:block" style="animation-delay: 1s;"></div>
  </div>
</section>

<!-- ═══════════════════════════════════════════════════════════════
     EVENTS FILTER BAR
════════════════════════════════════════════════════════════════ -->
<section class="py-8 bg-white border-b border-gray-100 sticky top-0 z-40 shadow-sm">
  <div class="max-w-7xl mx-auto px-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
      <div class="flex items-center gap-2 text-gray-600 reveal">
        <i class="fas fa-filter text-candlelight-500"></i>
        <span class="font-semibold">Filter Events:</span>
      </div>
      
      <div class="flex flex-wrap gap-3 reveal">
        <button class="px-6 py-2 rounded-full bg-navy-900 text-white font-medium text-sm hover:bg-navy-800 transition-all active" data-filter="all">
          All Events
        </button>
        <button class="px-6 py-2 rounded-full bg-gray-100 text-gray-700 font-medium text-sm hover:bg-candlelight-100 hover:text-candlelight-700 transition-all" data-filter="workshop">
          Workshops
        </button>
        <button class="px-6 py-2 rounded-full bg-gray-100 text-gray-700 font-medium text-sm hover:bg-candlelight-100 hover:text-candlelight-700 transition-all" data-filter="training">
          Training
        </button>
        <button class="px-6 py-2 rounded-full bg-gray-100 text-gray-700 font-medium text-sm hover:bg-candlelight-100 hover:text-candlelight-700 transition-all" data-filter="community">
          Community
        </button>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════════════════════════
     UPCOMING EVENTS SECTION
════════════════════════════════════════════════════════════════ -->
<section class="py-24 bg-gray-50 relative overflow-hidden">
  <!-- Decorative -->
  <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-candlelight-100 rounded-full blur-3xl opacity-30 -mr-48"></div>
  <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-navy-100 rounded-full blur-3xl opacity-20 -ml-48"></div>

  <div class="max-w-7xl mx-auto px-6 relative z-10">
    
    <!-- Section Header -->
    <div class="text-center max-w-3xl mx-auto mb-16">
      <span class="inline-block px-4 py-2 bg-candlelight-100 rounded-full text-candlelight-700 font-semibold text-sm mb-4 reveal">
        <i class="fas fa-calendar-star mr-2"></i> Mark Your Calendar
      </span>
      <h2 class="text-4xl md:text-5xl font-display font-bold text-navy-900 mb-6 reveal">
        Discover Our <span class="text-candlelight-600">Upcoming Events</span>
      </h2>
      <p class="text-lg text-gray-600 reveal">
        From parent training workshops to therapeutic sessions and community celebrations—there's something for everyone.
      </p>
    </div>

    <!-- Events Grid -->
    <div class="grid lg:grid-cols-2 gap-8 mb-16" id="events-container">
      
      <!-- Event Card 1: Featured -->
      <div class="event-card group bg-white rounded-3xl overflow-hidden shadow-xl border border-gray-100 lg:col-span-2 reveal" data-category="workshop">
        <div class="grid md:grid-cols-2">
          <!-- Image Side -->
          <div class="relative h-64 md:h-auto overflow-hidden">
            <img src="https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?w=800&h=600&fit=crop" 
                 alt="Parent Workshop" 
                 class="event-image w-full h-full object-cover">
            <div class="absolute top-4 left-4">
              <span class="px-4 py-1 bg-candlelight-500 text-white text-xs font-bold rounded-full uppercase tracking-wide">
                Featured
              </span>
            </div>
            <div class="absolute bottom-4 left-4 date-badge text-white px-6 py-3 rounded-2xl shadow-lg">
              <div class="text-3xl font-bold">15</div>
              <div class="text-sm uppercase">Mar 2025</div>
            </div>
          </div>
          
          <!-- Content Side -->
          <div class="p-8 flex flex-col justify-center">
            <div class="flex items-center gap-4 mb-4 text-sm text-gray-500">
              <span class="flex items-center gap-1"><i class="fas fa-clock text-candlelight-500"></i> 9:00 AM - 4:00 PM</span>
              <span class="flex items-center gap-1"><i class="fas fa-map-marker-alt text-candlelight-500"></i> Lekki, Lagos</span>
            </div>
            
            <h3 class="text-2xl md:text-3xl font-display font-bold text-navy-900 mb-4 group-hover:text-candlelight-600 transition-colors">
              Parent Training Workshop: Understanding Autism Spectrum
            </h3>
            
            <p class="text-gray-600 mb-6 leading-relaxed">
              A comprehensive one-day workshop for parents and caregivers. Learn evidence-based strategies for supporting children with autism, including communication techniques, behavioral management, and creating supportive home environments.
            </p>
            
            <div class="flex flex-wrap gap-2 mb-6">
              <span class="px-3 py-1 bg-navy-50 text-navy-700 text-xs font-semibold rounded-full">Parent Support</span>
              <span class="px-3 py-1 bg-candlelight-50 text-candlelight-700 text-xs font-semibold rounded-full">Autism</span>
              <span class="px-3 py-1 bg-green-50 text-green-700 text-xs font-semibold rounded-full">Free Entry</span>
            </div>
            
            <div class="flex items-center justify-between pt-4 border-t border-gray-100">
              <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-candlelight-500 to-candlelight-700 flex items-center justify-center text-white">
                  <i class="fas fa-user-tie"></i>
                </div>
                <div>
                  <p class="text-sm font-bold text-navy-900">Dr. Sarah Adeyemi</p>
                  <p class="text-xs text-gray-500">Board Certified Specialist</p>
                </div>
              </div>
              <a href="#" class="inline-flex items-center gap-2 px-6 py-3 bg-navy-900 text-white rounded-full font-semibold hover:bg-navy-800 transition-all group-hover:gap-3">
                Register Now <i class="fas fa-arrow-right"></i>
              </a>
            </div>
          </div>
        </div>
      </div>

      <!-- Event Card 2 -->
      <div class="event-card group bg-white rounded-3xl overflow-hidden shadow-lg border border-gray-100 reveal" data-category="training">
        <div class="relative h-48 overflow-hidden">
          <img src="https://images.unsplash.com/photo-1524178232363-1fb2b075b655?w=600&h=400&fit=crop" 
               alt="RBT Training" 
               class="event-image w-full h-full object-cover">
          <div class="absolute top-4 left-4 date-badge text-white px-4 py-2 rounded-xl shadow-lg">
            <div class="text-2xl font-bold">22</div>
            <div class="text-xs uppercase">Mar</div>
          </div>
        </div>
        
        <div class="p-6">
          <div class="flex items-center gap-3 mb-3 text-xs text-gray-500">
            <span><i class="fas fa-clock text-candlelight-500 mr-1"></i> 2:00 PM - 5:00 PM</span>
            <span><i class="fas fa-video text-candlelight-500 mr-1"></i> Online</span>
          </div>
          
          <h3 class="text-xl font-display font-bold text-navy-900 mb-3 group-hover:text-candlelight-600 transition-colors">
            RBT Certification Prep Course
          </h3>
          
          <p class="text-gray-600 text-sm mb-4 line-clamp-2">
            Intensive preparation course for Registered Behavior Technician certification. Includes practice exams, study materials, and mentorship.
          </p>
          
          <div class="flex items-center justify-between pt-4 border-t border-gray-100">
            <span class="px-3 py-1 bg-candlelight-100 text-candlelight-700 text-xs font-bold rounded-full">Training</span>
            <a href="#" class="text-candlelight-600 font-bold text-sm hover:text-candlelight-700 flex items-center gap-1 group-hover:gap-2 transition-all">
              Details <i class="fas fa-arrow-right text-xs"></i>
            </a>
          </div>
        </div>
      </div>

      <!-- Event Card 3 -->
      <div class="event-card group bg-white rounded-3xl overflow-hidden shadow-lg border border-gray-100 reveal" data-category="community">
        <div class="relative h-48 overflow-hidden">
          <img src="https://images.unsplash.com/photo-1511632765486-a01980e01a18?w=800&h=400&fit=crop" 
               alt="Community Gathering" 
               class="event-image w-full h-full object-cover">
          <div class="absolute top-4 left-4 date-badge text-white px-4 py-2 rounded-xl shadow-lg">
            <div class="text-2xl font-bold">05</div>
            <div class="text-xs uppercase">Apr</div>
          </div>
        </div>
        
        <div class="p-6">
          <div class="flex items-center gap-3 mb-3 text-xs text-gray-500">
            <span><i class="fas fa-clock text-candlelight-500 mr-1"></i> 10:00 AM - 2:00 PM</span>
            <span><i class="fas fa-map-marker-alt text-candlelight-500 mr-1"></i> Lekki, Lagos</span>
          </div>
          
          <h3 class="text-xl font-display font-bold text-navy-900 mb-3 group-hover:text-candlelight-600 transition-colors">
            Special Needs Family Fun Day
          </h3>
          
          <p class="text-gray-600 text-sm mb-4 line-clamp-2">
            A joyful community gathering featuring sensory-friendly activities, art stations, music therapy sessions, and networking for families.
          </p>
          
          <div class="flex items-center justify-between pt-4 border-t border-gray-100">
            <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-bold rounded-full">Free</span>
            <a href="#" class="text-candlelight-600 font-bold text-sm hover:text-candlelight-700 flex items-center gap-1 group-hover:gap-2 transition-all">
              Details <i class="fas fa-arrow-right text-xs"></i>
            </a>
          </div>
        </div>
      </div>

      <!-- Event Card 4 -->
      <div class="event-card group bg-white rounded-3xl overflow-hidden shadow-lg border border-gray-100 reveal" data-category="workshop">
        <div class="relative h-48 overflow-hidden">
          <img src="https://images.unsplash.com/photo-1503676260728-1c00da094a0b?w=800&h=400&fit=crop" 
               alt="Dyslexia Workshop" 
               class="event-image w-full h-full object-cover">
          <div class="absolute top-4 left-4 date-badge text-white px-4 py-2 rounded-xl shadow-lg">
            <div class="text-2xl font-bold">12</div>
            <div class="text-xs uppercase">Apr</div>
          </div>
        </div>
        
        <div class="p-6">
          <div class="flex items-center gap-3 mb-3 text-xs text-gray-500">
            <span><i class="fas fa-clock text-candlelight-500 mr-1"></i> 11:00 AM - 3:00 PM</span>
            <span><i class="fas fa-map-marker-alt text-candlelight-500 mr-1"></i> Hybrid</span>
          </div>
          
          <h3 class="text-xl font-display font-bold text-navy-900 mb-3 group-hover:text-candlelight-600 transition-colors">
            Dyslexia Support Strategies Workshop
          </h3>
          
          <p class="text-gray-600 text-sm mb-4 line-clamp-2">
            Learn multisensory teaching techniques and assistive technology tools to support children with dyslexia in reading and learning.
          </p>
          
          <div class="flex items-center justify-between pt-4 border-t border-gray-100">
            <span class="px-3 py-1 bg-navy-100 text-navy-700 text-xs font-bold rounded-full">Education</span>
            <a href="#" class="text-candlelight-600 font-bold text-sm hover:text-candlelight-700 flex items-center gap-1 group-hover:gap-2 transition-all">
              Details <i class="fas fa-arrow-right text-xs"></i>
            </a>
          </div>
        </div>
      </div>

      <!-- Event Card 5 -->
      <div class="event-card group bg-white rounded-3xl overflow-hidden shadow-lg border border-gray-100 reveal" data-category="training">
        <div class="relative h-48 overflow-hidden">
          <img src="https://images.unsplash.com/photo-1571260899304-425eee4c7efc?w=800&h=400&fit=crop" 
               alt="Teacher Training" 
               class="event-image w-full h-full object-cover">
          <div class="absolute top-4 left-4 date-badge text-white px-4 py-2 rounded-xl shadow-lg">
            <div class="text-2xl font-bold">18</div>
            <div class="text-xs uppercase">Apr</div>
          </div>
        </div>
        
        <div class="p-6">
          <div class="flex items-center gap-3 mb-3 text-xs text-gray-500">
            <span><i class="fas fa-clock text-candlelight-500 mr-1"></i> 9:00 AM - 1:00 PM</span>
            <span><i class="fas fa-video text-candlelight-500 mr-1"></i> Online</span>
          </div>
          
          <h3 class="text-xl font-display font-bold text-navy-900 mb-3 group-hover:text-candlelight-600 transition-colors">
            Inclusive Classroom Strategies for Educators
          </h3>
          
          <p class="text-gray-600 text-sm mb-4 line-clamp-2">
            Professional development training for teachers on creating inclusive learning environments and adapting curriculum for diverse learners.
          </p>
          
          <div class="flex items-center justify-between pt-4 border-t border-gray-100">
            <span class="px-3 py-1 bg-candlelight-100 text-candlelight-700 text-xs font-bold rounded-full">Professional</span>
            <a href="#" class="text-candlelight-600 font-bold text-sm hover:text-candlelight-700 flex items-center gap-1 group-hover:gap-2 transition-all">
              Details <i class="fas fa-arrow-right text-xs"></i>
            </a>
          </div>
        </div>
      </div>

    </div>

    <!-- Empty State (Hidden by default, shown when no events) -->
    <div class="hidden text-center py-20" id="empty-state">
      <div class="w-24 h-24 mx-auto mb-6 bg-gray-100 rounded-full flex items-center justify-center empty-state">
        <i class="fas fa-calendar-xmark text-4xl text-gray-400"></i>
      </div>
      <h3 class="text-2xl font-display font-bold text-navy-900 mb-3">No Events Found</h3>
      <p class="text-gray-600 mb-6">There are currently no events in this category. Check back soon!</p>
      <button onclick="filterEvents('all')" class="px-6 py-3 bg-candlelight-500 text-white rounded-full font-semibold hover:bg-candlelight-600 transition-all">
        View All Events
      </button>
    </div>

    <!-- Load More -->
    <div class="text-center reveal">
      <button class="px-8 py-4 border-2 border-navy-900 text-navy-900 rounded-full font-semibold hover:bg-navy-900 hover:text-white transition-all inline-flex items-center gap-2">
        <i class="fas fa-spinner"></i>
        Load More Events
      </button>
    </div>

  </div>
</section>

<!-- ═══════════════════════════════════════════════════════════════
     PAST EVENTS HIGHLIGHT
════════════════════════════════════════════════════════════════ -->
<section class="py-24 bg-navy-900 relative overflow-hidden">
  <!-- Background Pattern -->
  <div class="absolute inset-0 opacity-5">
    <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'1\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
  </div>
  
  <div class="max-w-7xl mx-auto px-6 relative z-10">
    
    <div class="text-center mb-16">
      <span class="inline-block px-4 py-2 bg-white/10 rounded-full text-candlelight-300 font-semibold text-sm mb-4 reveal">
        <i class="fas fa-history mr-2"></i> Looking Back
      </span>
      <h2 class="text-4xl md:text-5xl font-display font-bold text-white mb-6 reveal">
        Past <span class="text-candlelight-400">Event Highlights</span>
      </h2>
      <p class="text-lg text-gray-300 max-w-2xl mx-auto reveal">
        Relive the moments from our recent gatherings and see the impact we've made together.
      </p>
    </div>

    <!-- Past Events Grid -->
    <div class="grid md:grid-cols-3 gap-6">
      
      <!-- Past Event 1 -->
      <div class="group relative rounded-2xl overflow-hidden aspect-[4/3] reveal">
        <img src="https://images.unsplash.com/photo-1544928147-79a2dbc1f389?w=600&h=400&fit=crop" 
             alt="World Autism Day" 
             class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
        <div class="absolute inset-0 past-event-overlay opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-6">
          <span class="text-candlelight-400 text-sm font-semibold mb-2">April 2024</span>
          <h3 class="text-white font-bold text-xl">World Autism Awareness Day Celebration</h3>
          <p class="text-gray-300 text-sm mt-2">Community walk and awareness campaign</p>
        </div>
        <div class="absolute top-4 right-4 bg-white/20 backdrop-blur-md text-white px-3 py-1 rounded-full text-xs font-semibold">
          <i class="fas fa-check-circle mr-1"></i> Completed
        </div>
      </div>

      <!-- Past Event 2 -->
      <div class="group relative rounded-2xl overflow-hidden aspect-[4/3] reveal" style="transition-delay: 100ms;">
        <img src="https://images.unsplash.com/photo-1517048676732-d65bc937f952?w=600&h=400&fit=crop" 
             alt="Parent Support Group" 
             class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
        <div class="absolute inset-0 past-event-overlay opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-6">
          <span class="text-candlelight-400 text-sm font-semibold mb-2">March 2024</span>
          <h3 class="text-white font-bold text-xl">Parent Support Group Launch</h3>
          <p class="text-gray-300 text-sm mt-2">Monthly support network inauguration</p>
        </div>
        <div class="absolute top-4 right-4 bg-white/20 backdrop-blur-md text-white px-3 py-1 rounded-full text-xs font-semibold">
          <i class="fas fa-check-circle mr-1"></i> Completed
        </div>
      </div>

      <!-- Past Event 3 -->
      <div class="group relative rounded-2xl overflow-hidden aspect-[4/3] reveal" style="transition-delay: 200ms;">
        <img src="https://images.unsplash.com/photo-1524178232363-1fb2b075b655?w=600&h=400&fit=crop" 
             alt="Therapy Training" 
             class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
        <div class="absolute inset-0 past-event-overlay opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-6">
          <span class="text-candlelight-400 text-sm font-semibold mb-2">February 2024</span>
          <h3 class="text-white font-bold text-xl">Sensory Integration Therapy Workshop</h3>
          <p class="text-gray-300 text-sm mt-2">Hands-on training for therapists</p>
        </div>
        <div class="absolute top-4 right-4 bg-white/20 backdrop-blur-md text-white px-3 py-1 rounded-full text-xs font-semibold">
          <i class="fas fa-check-circle mr-1"></i> Completed
        </div>
      </div>

    </div>

    <!-- View Gallery CTA -->
    <div class="text-center mt-12 reveal">
      <a href="#" class="inline-flex items-center gap-3 px-8 py-4 bg-white/10 backdrop-blur-md border border-white/20 text-white rounded-full font-semibold hover:bg-white/20 transition-all">
        <i class="fas fa-images"></i>
        View Full Gallery
      </a>
    </div>

  </div>
</section>

<!-- ═══════════════════════════════════════════════════════════════
     SUPPORT PILLARS SECTION
════════════════════════════════════════════════════════════════ -->
<section class="py-24 bg-white relative overflow-hidden">
  <div class="absolute top-0 left-0 w-full h-px bg-gradient-to-r from-transparent via-gray-200 to-transparent"></div>
  
  <div class="max-w-7xl mx-auto px-6">
    
    <div class="text-center max-w-3xl mx-auto mb-16">
      <span class="inline-block px-4 py-2 bg-candlelight-100 rounded-full text-candlelight-700 font-semibold text-sm mb-4 reveal">
        <i class="fas fa-hands-holding-circle mr-2"></i> Our Commitment
      </span>
      <h2 class="text-4xl md:text-5xl font-display font-bold text-navy-900 mb-6 reveal">
        The Pillars of Our <span class="text-candlelight-600">Support System</span>
      </h2>
    </div>

    <div class="grid md:grid-cols-5 gap-6">
      
      <!-- Pillar 1 -->
      <div class="support-pillar bg-gray-50 rounded-2xl p-6 text-center border border-gray-100 hover:border-candlelight-300 hover:shadow-xl reveal">
        <div class="pillar-icon w-16 h-16 mx-auto mb-4 rounded-2xl bg-gradient-to-br from-candlelight-500 to-candlelight-700 flex items-center justify-center text-white text-2xl shadow-lg shadow-candlelight-500/30">
          <i class="fas fa-graduation-cap"></i>
        </div>
        <h4 class="font-bold text-navy-900 text-sm leading-tight">Educational<br>Programs</h4>
      </div>

      <!-- Pillar 2 -->
      <div class="support-pillar bg-gray-50 rounded-2xl p-6 text-center border border-gray-100 hover:border-navy-300 hover:shadow-xl reveal" style="transition-delay: 50ms;">
        <div class="pillar-icon w-16 h-16 mx-auto mb-4 rounded-2xl bg-gradient-to-br from-navy-600 to-navy-800 flex items-center justify-center text-white text-2xl shadow-lg shadow-navy-900/30">
          <i class="fas fa-heart-circle-check"></i>
        </div>
        <h4 class="font-bold text-navy-900 text-sm leading-tight">Supportive<br>Resources</h4>
      </div>

      <!-- Pillar 3 -->
      <div class="support-pillar bg-gray-50 rounded-2xl p-6 text-center border border-gray-100 hover:border-candlelight-300 hover:shadow-xl reveal" style="transition-delay: 100ms;">
        <div class="pillar-icon w-16 h-16 mx-auto mb-4 rounded-2xl bg-gradient-to-br from-candlelight-500 to-candlelight-700 flex items-center justify-center text-white text-2xl shadow-lg shadow-candlelight-500/30">
          <i class="fas fa-people-group"></i>
        </div>
        <h4 class="font-bold text-navy-900 text-sm leading-tight">Care<br>Community</h4>
      </div>

      <!-- Pillar 4 -->
      <div class="support-pillar bg-gray-50 rounded-2xl p-6 text-center border border-gray-100 hover:border-navy-300 hover:shadow-xl reveal" style="transition-delay: 150ms;">
        <div class="pillar-icon w-16 h-16 mx-auto mb-4 rounded-2xl bg-gradient-to-br from-navy-600 to-navy-800 flex items-center justify-center text-white text-2xl shadow-lg shadow-navy-900/30">
          <i class="fas fa-handshake"></i>
        </div>
        <h4 class="font-bold text-navy-900 text-sm leading-tight">Collaborative<br>Partnerships</h4>
      </div>

      <!-- Pillar 5 -->
      <div class="support-pillar bg-gray-50 rounded-2xl p-6 text-center border border-gray-100 hover:border-candlelight-300 hover:shadow-xl reveal" style="transition-delay: 200ms;">
        <div class="pillar-icon w-16 h-16 mx-auto mb-4 rounded-2xl bg-gradient-to-br from-candlelight-500 to-candlelight-700 flex items-center justify-center text-white text-2xl shadow-lg shadow-candlelight-500/30">
          <i class="fas fa-bullhorn"></i>
        </div>
        <h4 class="font-bold text-navy-900 text-sm leading-tight">Increased<br>Awareness</h4>
      </div>

    </div>

  </div>
</section>

<!-- ═══════════════════════════════════════════════════════════════
     NEWSLETTER CTA SECTION
════════════════════════════════════════════════════════════════ -->
<section class="py-24 bg-gradient-to-br from-candlelight-500 via-candlelight-600 to-candlelight-700 relative overflow-hidden">
  <!-- Decorative -->
  <div class="absolute top-0 right-0 w-96 h-96 bg-white/10 rounded-full blur-3xl translate-x-1/2 -translate-y-1/2"></div>
  <div class="absolute bottom-0 left-0 w-96 h-96 bg-navy-900/20 rounded-full blur-3xl -translate-x-1/2 translate-y-1/2"></div>
  
  <div class="max-w-4xl mx-auto px-6 text-center relative z-10">
    <div class="w-20 h-20 mx-auto mb-8 bg-white/20 rounded-full flex items-center justify-center text-white text-3xl reveal">
      <i class="fas fa-bell"></i>
    </div>
    
    <h2 class="text-4xl md:text-5xl font-display font-bold text-white mb-6 reveal">
      Never Miss an Event
    </h2>
    
    <p class="text-xl text-candlelight-100 mb-10 reveal">
      Subscribe to our newsletter and be the first to know about upcoming workshops, training sessions, and community gatherings.
    </p>
    
    <form class="flex flex-col sm:flex-row gap-4 max-w-lg mx-auto reveal">
      <input type="email" placeholder="Enter your email address" 
             class="flex-1 px-6 py-4 rounded-full bg-white/20 backdrop-blur-md border border-white/30 text-white placeholder-white/70 focus:outline-none focus:bg-white/30 transition-all">
      <button type="submit" class="px-8 py-4 bg-white text-candlelight-600 rounded-full font-bold hover:bg-gray-100 transition-all shadow-xl hover:scale-105">
        Subscribe
      </button>
    </form>
    
    <p class="text-sm text-candlelight-100 mt-6 reveal">
      <i class="fas fa-shield-alt mr-2"></i> We respect your privacy. Unsubscribe anytime.
    </p>
  </div>
</section>

<!-- Page-specific JavaScript -->
<script>
  // Filter functionality
  function filterEvents(category) {
    const events = document.querySelectorAll('.event-card');
    const buttons = document.querySelectorAll('[data-filter]');
    const emptyState = document.getElementById('empty-state');
    let visibleCount = 0;
    
    // Update active button
    buttons.forEach(btn => {
      if (btn.dataset.filter === category) {
        btn.classList.remove('bg-gray-100', 'text-gray-700');
        btn.classList.add('bg-navy-900', 'text-white');
      } else {
        btn.classList.add('bg-gray-100', 'text-gray-700');
        btn.classList.remove('bg-navy-900', 'text-white');
      }
    });
    
    // Filter events
    events.forEach(event => {
      if (category === 'all' || event.dataset.category === category) {
        event.style.display = 'block';
        visibleCount++;
      } else {
        event.style.display = 'none';
      }
    });
    
    // Show/hide empty state
    if (visibleCount === 0) {
      emptyState.classList.remove('hidden');
    } else {
      emptyState.classList.add('hidden');
    }
  }
  
  // Attach filter listeners
  document.querySelectorAll('[data-filter]').forEach(btn => {
    btn.addEventListener('click', () => filterEvents(btn.dataset.filter));
  });
  
  // Intersection Observer for reveals
  const revealObs = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
        revealObs.unobserve(entry.target);
      }
    });
  }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });
  
  document.querySelectorAll('.reveal').forEach(el => revealObs.observe(el));
</script>

<?php include './includes/footer.php'; ?>