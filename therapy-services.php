<?php include './includes/header.php'; ?>

<style>
/* Therapy Services Page Specific Styles */
:root {
    --therapy-navy: #1A237E;
    --therapy-navy-light: #283593;
    --therapy-gold: #FFA726;
    --therapy-gold-dark: #FB8C00;
}

/* Hero Section */
.therapy-hero {
    position: relative;
    min-height: 70vh;
    background: linear-gradient(135deg, rgba(26, 35, 126, 0.95) 0%, rgba(40, 53, 147, 0.9) 100%);
    overflow: hidden;
}

.therapy-hero::before {
    content: '';
    position: absolute;
    inset: 0;
    background: url('images/hero-therapy.webp') center/cover no-repeat;
    opacity: 0.3;
}

.therapy-hero-content {
    position: relative;
    z-index: 10;
}

/* Service Cards */
.service-type-card {
    background: white;
    border-radius: 1.5rem;
    padding: 2.5rem;
    border: 2px solid #E5E7EB;
    transition: all 0.4s cubic-bezier(0.22, 1, 0.36, 1);
    height: 100%;
}

.service-type-card:hover {
    border-color: var(--therapy-gold);
    transform: translateY(-8px);
    box-shadow: 0 25px 50px -12px rgba(255, 167, 38, 0.25);
}

.service-icon-wrap {
    width: 4rem;
    height: 4rem;
    background: linear-gradient(135deg, #FFA726 0%, #FB8C00 100%);
    border-radius: 1rem;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 1.5rem;
    transition: transform 0.3s ease;
}

.service-type-card:hover .service-icon-wrap {
    transform: scale(1.1) rotate(5deg);
}

/* Assessment Cards */
.assessment-card {
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    border-radius: 1.5rem;
    padding: 2rem;
    border-left: 4px solid #FFA726;
    transition: all 0.3s ease;
}

.assessment-card:hover {
    background: white;
    box-shadow: 0 20px 40px -15px rgba(26, 35, 126, 0.15);
    transform: translateX(8px);
}

/* Policy Sections */
.policy-section {
    background: white;
    border-radius: 2rem;
    padding: 3rem;
    margin-bottom: 2rem;
    border: 1px solid #E5E7EB;
    transition: all 0.3s ease;
}

.policy-section:hover {
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.1);
}

.policy-header {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 1.5rem;
    padding-bottom: 1rem;
    border-bottom: 2px solid #F3F4F6;
}

.policy-number {
    width: 3rem;
    height: 3rem;
    background: linear-gradient(135deg, #1A237E 0%, #283593 100%);
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    flex-shrink: 0;
}

/* Custom List Styles */
.therapy-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.therapy-list li {
    position: relative;
    padding-left: 2rem;
    padding-bottom: 1rem;
    color: #4B5563;
    line-height: 1.7;
}

.therapy-list li::before {
    content: '\f058';
    font-family: 'Font Awesome 6 Free';
    font-weight: 400;
    position: absolute;
    left: 0;
    top: 0.25rem;
    color: #FFA726;
    font-size: 1.1rem;
}

/* CTA Button Styles */
.btn-therapy-primary {
    display: inline-flex;
    align-items: center;
    gap: 0.75rem;
    padding: 1rem 2.5rem;
    background: linear-gradient(135deg, #FFA726 0%, #FB8C00 100%);
    color: white;
    font-weight: 700;
    border-radius: 9999px;
    transition: all 0.3s ease;
    box-shadow: 0 10px 30px -5px rgba(255, 167, 38, 0.4);
}

.btn-therapy-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 20px 40px -5px rgba(255, 167, 38, 0.5);
}

.btn-therapy-outline {
    display: inline-flex;
    align-items: center;
    gap: 0.75rem;
    padding: 1rem 2.5rem;
    border: 2px solid #1A237E;
    color: #1A237E;
    font-weight: 700;
    border-radius: 9999px;
    transition: all 0.3s ease;
}

.btn-therapy-outline:hover {
    background: #1A237E;
    color: white;
    transform: translateY(-3px);
}

/* Info Badge */
.info-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    background: #FEF3C7;
    color: #92400E;
    border-radius: 9999px;
    font-size: 0.875rem;
    font-weight: 600;
}

/* Floating Contact Bar */
.therapy-contact-bar {
    position: fixed;
    bottom: 2rem;
    right: 2rem;
    z-index: 50;
    background: white;
    padding: 1rem 1.5rem;
    border-radius: 1rem;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
    border: 1px solid #E5E7EB;
    display: flex;
    align-items: center;
    gap: 1rem;
    animation: slideInRight 0.6s ease-out;
}

@keyframes slideInRight {
    from {
        opacity: 0;
        transform: translateX(100px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

.wa-pulse {
    animation: waPulse 2s infinite;
}

@keyframes waPulse {
    0%, 100% { box-shadow: 0 0 0 0 rgba(37, 211, 102, 0.4); }
    50% { box-shadow: 0 0 0 10px rgba(37, 211, 102, 0); }
}

/* Dark Section */
.therapy-dark-section {
    background: linear-gradient(135deg, #1A237E 0%, #0D1642 100%);
    position: relative;
    overflow: hidden;
}

.therapy-dark-section::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -20%;
    width: 600px;
    height: 600px;
    background: rgba(255, 167, 38, 0.1);
    border-radius: 50%;
    filter: blur(80px);
}

/* Responsive Adjustments */
@media (max-width: 768px) {
    .policy-section {
        padding: 1.5rem;
    }
    
    .therapy-contact-bar {
        left: 1rem;
        right: 1rem;
        bottom: 1rem;
    }
}
</style>

<!-- Hero Section -->
<section class="therapy-hero relative flex items-center">
    <div class="absolute inset-0 bg-gradient-to-br from-navy-900/95 via-navy-800/90 to-navy-900/95 z-[1]"></div>
    
    <!-- Decorative Elements -->
    <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-candlelight-500/20 rounded-full blur-3xl -translate-y-1/2 translate-x-1/4 z-[2]"></div>
    <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-navy-600/30 rounded-full blur-3xl translate-y-1/4 -translate-x-1/4 z-[2]"></div>
    
    <div class="relative z-10 container mx-auto px-6 py-24">
        <div class="max-w-4xl mx-auto text-center">
            <div class="hero-badge inline-flex items-center gap-2 px-4 py-2 rounded-full bg-candlelight-500/20 border border-candlelight-400/30 text-candlelight-300 text-sm font-semibold mb-8 opacity-0">
                <i class="fas fa-certificate mr-2"></i>
                Board Certified Therapy Services
            </div>
            
            <h1 class="hero-title text-5xl md:text-6xl lg:text-7xl font-display font-bold text-white mb-6 leading-tight opacity-0">
                CLSN <span class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-300 via-orange-400 to-orange-500">Therapy</span> Services
            </h1>
            
            <p class="hero-subtitle text-xl md:text-2xl text-gray-300 mb-12 max-w-3xl mx-auto leading-relaxed opacity-0">
                Evidence-based ABA and Floor-time therapy programs designed to help children with autism and developmental challenges reach their full potential.
            </p>
            
            <div class="hero-ctas flex flex-col sm:flex-row items-center justify-center gap-4 opacity-0">
                <a href="therapy-onboarding-form.php" target="_blank" class="btn-therapy-primary">
                    <i class="fas fa-clipboard-check"></i>
                    Start Intake Process
                </a>
                <a href="what-we-offer.php" class="btn-therapy-outline bg-white/10 backdrop-blur-md border-white/40 text-white hover:bg-white hover:text-navy-900">
                    <i class="fas fa-arrow-down"></i>
                    Explore Services
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Welcome & Introduction -->
<section class="py-24 bg-white relative overflow-hidden">
    <div class="absolute top-0 right-0 w-96 h-96 bg-candlelight-100 rounded-full blur-3xl opacity-30 -mr-48"></div>
    
    <div class="container mx-auto px-6 relative z-10">
        <div class="max-w-4xl mx-auto">
            <div class="text-center mb-16 reveal">
                <span class="inline-block px-4 py-2 bg-candlelight-100 rounded-full text-candlelight-700 font-semibold text-sm mb-4">
                    <i class="fas fa-hand-holding-heart mr-2"></i>
                    Welcome to Our Program
                </span>
                <h2 class="font-display text-4xl md:text-5xl font-bold text-navy-900 mb-6">
                    Your Journey Starts <span class="text-candlelight-600">Here</span>
                </h2>
            </div>
            
            <div class="bg-gradient-to-br from-gray-50 to-white rounded-3xl p-8 md:p-12 border border-gray-200 shadow-lg reveal">
                <p class="text-lg text-gray-700 leading-relaxed mb-6">
                    Thank you for your interest in CLSN Therapy services. We hope that you will find all information helpful and are excited to be a part of your journey. Our primary focus is to provide your child and your family with <span class="font-semibold text-candlelight-600">quality services</span> that are collaborative, innovative and all-encompassing.
                </p>
                <p class="text-lg text-gray-700 leading-relaxed mb-6">
                    <span class="font-semibold text-navy-900">Integrity, safety, and accountability</span> are of the utmost importance. Please review all information attached concerning CLSN Therapy policies and procedures, processes, and services. Fill out all of the attached patient history and background information before the scheduled assessment in order to expedite the process.
                </p>
                <div class="flex items-center gap-4 p-4 bg-candlelight-50 rounded-xl border border-candlelight-200">
                    <i class="fas fa-info-circle text-candlelight-600 text-xl"></i>
                    <p class="text-gray-700">
                        All information will be used to create an appropriate treatment plan that will allow for success now and in the future.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- What is ABA Section -->
<section id="services" class="py-24 bg-gray-50 relative overflow-hidden">
    <div class="container mx-auto px-6">
        <div class="grid lg:grid-cols-2 gap-16 items-start">
            
            <!-- Left: ABA Explanation -->
            <div class="reveal">
                <span class="inline-block px-4 py-2 bg-navy-100 rounded-full text-navy-700 font-semibold text-sm mb-4">
                    <i class="fas fa-brain mr-2"></i>
                    Evidence-Based Approach
                </span>
                <h2 class="font-display text-4xl md:text-5xl font-bold text-navy-900 mb-8">
                    What is <span class="text-candlelight-600">ABA</span>?
                </h2>
                
                <div class="prose prose-lg text-gray-700">
                    <p class="mb-6 leading-relaxed">
                        Applied Behavior Analysis (ABA) is an <span class="font-semibold text-navy-900">evidence-based approach</span> to creating meaningful or socially significant behavior change. New skills and behaviors are taught while existing behaviors are modified.
                    </p>
                    <p class="mb-6 leading-relaxed">
                        ABA focuses on behaviors that are observable and measurable, with respect to their function. This is determined through the collection of data that involves antecedents and consequences, which are events that occur directly before and after the behavior of interest.
                    </p>
                    <p class="mb-8 leading-relaxed">
                        This approach utilizes principles of reinforcement, to increase skills that are functional and socially significant throughout the child's daily life. ABA not only teaches these skills, but also promotes maintenance and generalization.
                    </p>
                </div>
                
                <div class="info-badge mb-4">
                    <i class="fas fa-star"></i>
                    Areas We Focus On
                </div>
            </div>
            
            <!-- Right: Skills Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 reveal" style="transition-delay: 0.2s;">
                <?php
                $skills = [
                    ['icon' => 'fa-comments', 'title' => 'Language & Communication', 'desc' => 'Communicating needs/wants to others', 'color' => 'candlelight'],
                    ['icon' => 'fa-child', 'title' => 'Independent Play', 'desc' => 'Playing alone without assistance', 'color' => 'navy'],
                    ['icon' => 'fa-users', 'title' => 'Social Skills', 'desc' => 'Interacting with others effectively', 'color' => 'candlelight'],
                    ['icon' => 'fa-copy', 'title' => 'Imitation', 'desc' => 'Imitating behaviors of others', 'color' => 'navy'],
                    ['icon' => 'fa-running', 'title' => 'Gross/Fine Motor', 'desc' => 'Balance and body movement control', 'color' => 'candlelight'],
                    ['icon' => 'fa-eye', 'title' => 'Visual/Perceptual', 'desc' => 'Interpreting visual information', 'color' => 'navy'],
                    ['icon' => 'fa-hands', 'title' => 'Self-help Skills', 'desc' => 'Dressing, grooming, feeding, toilet training', 'color' => 'candlelight'],
                    ['icon' => 'fa-brain', 'title' => 'Cognitive Skills', 'desc' => 'Problem solving and reasoning', 'color' => 'navy'],
                ];
                
                foreach($skills as $skill): 
                    $bgClass = $skill['color'] === 'candlelight' ? 'bg-candlelight-100 text-candlelight-600' : 'bg-navy-100 text-navy-600';
                    $borderClass = $skill['color'] === 'candlelight' ? 'hover:border-candlelight-500' : 'hover:border-navy-500';
                ?>
                <div class="bg-white rounded-2xl p-6 border-2 border-gray-100 <?php echo $borderClass; ?> transition-all duration-300 hover:shadow-lg hover:-translate-y-1">
                    <div class="w-12 h-12 rounded-xl <?php echo $bgClass; ?> flex items-center justify-center mb-4">
                        <i class="fas <?php echo $skill['icon']; ?> text-xl"></i>
                    </div>
                    <h3 class="font-bold text-navy-900 mb-2"><?php echo $skill['title']; ?></h3>
                    <p class="text-sm text-gray-600"><?php echo $skill['desc']; ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- Floor-time/Play Therapy Section -->
<section class="py-24 bg-white relative overflow-hidden">
    <div class="absolute bottom-0 left-0 w-96 h-96 bg-navy-100 rounded-full blur-3xl opacity-30 -ml-48"></div>
    
    <div class="container mx-auto px-6 relative z-10">
        <div class="max-w-4xl mx-auto">
            <div class="text-center mb-16 reveal">
                <span class="inline-block px-4 py-2 bg-candlelight-100 rounded-full text-candlelight-700 font-semibold text-sm mb-4">
                    <i class="fas fa-shapes mr-2"></i>
                    Developmental Approach
                </span>
                <h2 class="font-display text-4xl md:text-5xl font-bold text-navy-900 mb-6">
                    What is <span class="text-candlelight-600">Floor-time/Play Therapy</span>?
                </h2>
            </div>
            
            <div class="bg-gradient-to-br from-candlelight-50 to-white rounded-3xl p-8 md:p-12 border border-candlelight-200 shadow-lg mb-12 reveal">
                <p class="text-lg text-gray-700 leading-relaxed mb-6">
                    Floor-time, also known as <span class="font-semibold text-navy-900">Developmental, Individual-differences, Relationship-based (DIR) Floor-time</span>, is an intervention that focuses on promoting emotional and intellectual growth in children with developmental and learning challenges.
                </p>
                <p class="text-lg text-gray-700 leading-relaxed">
                    It is a play-based therapy that aims to help children develop the foundational capacities for relating, communicating, and thinking. Floor-time encourages parents and caregivers to engage with the child in a way that follows the child's lead and interests.
                </p>
            </div>
            
            <div class="grid md:grid-cols-2 gap-8 mb-12">
                <div class="reveal" style="transition-delay: 0.1s;">
                    <h3 class="font-display text-2xl font-bold text-navy-900 mb-6 flex items-center gap-3">
                        <span class="w-10 h-10 rounded-full bg-candlelight-100 flex items-center justify-center">
                            <i class="fas fa-key text-candlelight-600"></i>
                        </span>
                        Key Aspects
                    </h3>
                    <ul class="therapy-list space-y-3">
                        <li><strong class="text-navy-900">Child-Driven Play:</strong> Child takes the lead in interaction, expressing thoughts through play</li>
                        <li><strong class="text-navy-900">Parent Involvement:</strong> Active engagement promoting emotional connections</li>
                        <li><strong class="text-navy-900">Developmental Progression:</strong> Progress at own pace, building on strengths</li>
                        <li><strong class="text-navy-900">Emotional Growth:</strong> Focus on emotional and intellectual development</li>
                    </ul>
                </div>
                
                <div class="reveal" style="transition-delay: 0.2s;">
                    <h3 class="font-display text-2xl font-bold text-navy-900 mb-6 flex items-center gap-3">
                        <span class="w-10 h-10 rounded-full bg-navy-100 flex items-center justify-center">
                            <i class="fas fa-gift text-navy-600"></i>
                        </span>
                        Benefits
                    </h3>
                    <ul class="therapy-list space-y-3">
                        <li><strong class="text-navy-900">Emotional Development:</strong> Encouraging emotional connections and social interactions</li>
                        <li><strong class="text-navy-900">Language Skills:</strong> Natural development of speech and language abilities</li>
                        <li><strong class="text-navy-900">Social Awareness:</strong> Developing communication skills through play</li>
                        <li><strong class="text-navy-900">Cognitive Development:</strong> Learning in a relaxed, enjoyable environment</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Requirements to Start -->
<section class="py-24 bg-navy-900 relative overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-candlelight-500 rounded-full blur-3xl"></div>
    </div>
    
    <div class="container mx-auto px-6 relative z-10">
        <div class="max-w-4xl mx-auto">
            <div class="text-center mb-16 reveal">
                <span class="inline-block px-4 py-2 bg-white/10 rounded-full text-candlelight-300 font-semibold text-sm mb-4 border border-white/20">
                    <i class="fas fa-clipboard-list mr-2"></i>
                    Getting Started
                </span>
                <h2 class="font-display text-4xl md:text-5xl font-bold text-white mb-6">
                    What is Required To Start <span class="text-candlelight-400">Therapy</span>
                </h2>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 reveal">
                <?php
                $requirements = [
                    ['num' => '01', 'title' => 'Completed Intake Packet', 'desc' => 'Include any evaluations or reports'],
                    ['num' => '02', 'title' => 'Intake Interview', 'desc' => 'Initial consultation with our team'],
                    ['num' => '03', 'title' => 'Caregiver Training Access', 'desc' => 'Parents receive training resources'],
                    ['num' => '04', 'title' => 'Assessments', 'desc' => 'Completed by CLSN therapist and parents'],
                    ['num' => '05', 'title' => 'Goal Setting Meeting', 'desc' => 'Discuss treatment goals with Director'],
                    ['num' => '06', 'title' => 'Schedule Arrangement', 'desc' => 'Set up regular therapy sessions'],
                ];
                
                foreach($requirements as $req):
                ?>
                <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl p-6 hover:bg-white/20 transition-all duration-300 group">
                    <div class="text-4xl font-bold text-candlelight-400 mb-4 group-hover:scale-110 transition-transform"><?php echo $req['num']; ?></div>
                    <h3 class="font-bold text-white text-lg mb-2"><?php echo $req['title']; ?></h3>
                    <p class="text-gray-300 text-sm"><?php echo $req['desc']; ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- Types of Services -->
<section class="py-24 bg-gray-50 relative overflow-hidden">
    <div class="container mx-auto px-6">
        <div class="text-center mb-16 reveal">
            <span class="inline-block px-4 py-2 bg-candlelight-100 rounded-full text-candlelight-700 font-semibold text-sm mb-4">
                <i class="fas fa-briefcase-medical mr-2"></i>
                Our Programs
            </span>
            <h2 class="font-display text-4xl md:text-5xl font-bold text-navy-900 mb-6">
                Types of Services <span class="text-candlelight-600">CLSN Provides</span>
            </h2>
        </div>
        
        <div class="grid md:grid-cols-2 gap-8 max-w-5xl mx-auto">
            <!-- Center-based -->
            <div class="service-type-card reveal">
                <div class="service-icon-wrap">
                    <i class="fas fa-building text-white text-2xl"></i>
                </div>
                <h3 class="font-display text-2xl font-bold text-navy-900 mb-4">Center-based Therapy</h3>
                <p class="text-gray-600 leading-relaxed mb-6">
                    Our center-based program focuses on teaching basic skills to enhance learning for each child. Each child participates in a session with a Program therapist or therapist technician, with individual programming created by the Director.
                </p>
                <div class="flex items-center gap-2 text-candlelight-600 font-semibold text-sm">
                    <i class="fas fa-check-circle"></i>
                    <span>Naturopathic services integrated</span>
                </div>
            </div>
            
            <!-- Home-based -->
            <div class="service-type-card reveal" style="transition-delay: 0.1s;">
                <div class="service-icon-wrap">
                    <i class="fas fa-home text-white text-2xl"></i>
                </div>
                <h3 class="font-display text-2xl font-bold text-navy-900 mb-4">Home-based Therapy</h3>
                <p class="text-gray-600 leading-relaxed mb-6">
                    To ensure all skills are generalized, our home-based services include training parents or caregivers to take on the role of the therapist under our supervision. This provides holistic support in natural environments.
                </p>
                <div class="flex items-center gap-2 text-candlelight-600 font-semibold text-sm">
                    <i class="fas fa-check-circle"></i>
                    <span>Family-centered approach</span>
                </div>
            </div>
            
            <!-- FBA -->
            <div class="service-type-card reveal" style="transition-delay: 0.2s;">
                <div class="service-icon-wrap">
                    <i class="fas fa-search text-white text-2xl"></i>
                </div>
                <h3 class="font-display text-2xl font-bold text-navy-900 mb-4">Functional Behavior Analysis (FBA)</h3>
                <p class="text-gray-600 leading-relaxed mb-6">
                    Designed for children with behaviors interfering with learning. Analysis completed via parent interview and direct observation, with naturopathic services integrated for holistic approach.
                </p>
                <div class="flex items-center gap-2 text-candlelight-600 font-semibold text-sm">
                    <i class="fas fa-check-circle"></i>
                    <span>Data-driven interventions</span>
                </div>
            </div>
            
            <!-- Parent Training -->
            <div class="service-type-card reveal" style="transition-delay: 0.3s;">
                <div class="service-icon-wrap">
                    <i class="fas fa-user-graduate text-white text-2xl"></i>
                </div>
                <h3 class="font-display text-2xl font-bold text-navy-900 mb-4">Parent Training</h3>
                <p class="text-gray-600 leading-relaxed mb-6">
                    All therapy services include parent training component. We recognize that parent involvement is crucial for lasting effects. Naturopathic education available for comprehensive support.
                </p>
                <div class="flex items-center gap-2 text-candlelight-600 font-semibold text-sm">
                    <i class="fas fa-check-circle"></i>
                    <span>Required for program success</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Assessments Section -->
<section class="py-24 bg-white relative overflow-hidden">
    <div class="container mx-auto px-6">
        <div class="text-center mb-16 reveal">
            <span class="inline-block px-4 py-2 bg-navy-100 rounded-full text-navy-700 font-semibold text-sm mb-4">
                <i class="fas fa-clipboard-check mr-2"></i>
                Evaluation Tools
            </span>
            <h2 class="font-display text-4xl md:text-5xl font-bold text-navy-900 mb-6">
                Assessments Used For <span class="text-candlelight-600">Client Intake</span>
            </h2>
        </div>
        
        <div class="grid md:grid-cols-2 gap-6 max-w-5xl mx-auto">
            <div class="assessment-card reveal">
                <div class="flex items-start gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-candlelight-100 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-language text-candlelight-600 text-2xl"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-navy-900 text-xl mb-2">ABLLS-R</h3>
                        <p class="text-gray-600 text-sm leading-relaxed mb-2">
                            <span class="font-semibold">Assessment of Basic Language and Learning Skills Revised</span>
                        </p>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            Criterion-referenced assessment for language, academic, self-help, and motor skills. Provides task analysis of skills and individualized curriculum development.
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="assessment-card reveal" style="transition-delay: 0.1s;">
                <div class="flex items-start gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-navy-100 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-chart-line text-navy-600 text-2xl"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-navy-900 text-xl mb-2">FBA</h3>
                        <p class="text-gray-600 text-sm leading-relaxed mb-2">
                            <span class="font-semibold">Functional Behavioral Assessment</span>
                        </p>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            Primary tool to identify and understand behavior. Identifies specific target behaviors and their purpose to develop intervention strategies.
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="assessment-card reveal" style="transition-delay: 0.2s;">
                <div class="flex items-start gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-candlelight-100 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-comments text-candlelight-600 text-2xl"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-navy-900 text-xl mb-2">VB-MAPP</h3>
                        <p class="text-gray-600 text-sm leading-relaxed mb-2">
                            <span class="font-semibold">Verbal Behavior Milestones Assessment</span>
                        </p>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            Criterion-referenced tool for children with autism. Five components: Milestones, Barriers, Transition Assessment, Task Analysis, and Placement/IEP Goals.
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="assessment-card reveal" style="transition-delay: 0.3s;">
                <div class="flex items-start gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-navy-100 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-heart text-navy-600 text-2xl"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-navy-900 text-xl mb-2">FEDL</h3>
                        <p class="text-gray-600 text-sm leading-relaxed mb-2">
                            <span class="font-semibold">Functional Emotional Developmental Levels</span>
                        </p>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            Assesses child's functional emotional development across six DIR levels: Regulation, Engagement, Shared Attention, Two-Way Communication, Symbolic Thinking, and Logical Thinking.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Financial Information -->
<section class="py-24 bg-gradient-to-br from-candlelight-500 via-candlelight-600 to-candlelight-700 relative overflow-hidden">
    <div class="absolute inset-0 opacity-20">
        <div class="absolute top-0 left-0 w-full h-full bg-[url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.4\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')]"></div>
    </div>
    
    <div class="container mx-auto px-6 relative z-10 text-center">
        <div class="max-w-3xl mx-auto reveal">
            <div class="w-20 h-20 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-8 backdrop-blur-sm">
                <i class="fas fa-gift text-white text-3xl"></i>
            </div>
            <h2 class="font-display text-4xl md:text-5xl font-bold text-white mb-6">
                Financial Information
            </h2>
            <p class="text-2xl text-candlelight-100 mb-8">
                All therapy services are <span class="font-bold text-white">FREE</span> and at <span class="font-bold text-white">NO COST</span> to families.
            </p>
            <p class="text-candlelight-100 text-lg">
                Thanks to our donors and partners, we provide comprehensive therapy services without financial burden to families in need.
            </p>
        </div>
    </div>
</section>

<!-- Rules and Regulations -->
<section class="py-24 bg-gray-50 relative overflow-hidden">
    <div class="container mx-auto px-6">
        <div class="text-center mb-16 reveal">
            <span class="inline-block px-4 py-2 bg-navy-100 rounded-full text-navy-700 font-semibold text-sm mb-4">
                <i class="fas fa-gavel mr-2"></i>
                Policies
            </span>
            <h2 class="font-display text-4xl md:text-5xl font-bold text-navy-900 mb-6">
                Rules and <span class="text-candlelight-600">Regulations</span>
            </h2>
        </div>
        
        <div class="max-w-4xl mx-auto space-y-6">
            <!-- Scheduling -->
            <div class="policy-section reveal">
                <div class="policy-header">
                    <div class="policy-number">1</div>
                    <h3 class="font-display text-2xl font-bold text-navy-900">Scheduling And Sessions</h3>
                </div>
                <ul class="therapy-list space-y-3">
                    <li>Sessions typically scheduled in 2-3 hour blocks for optimal skill retention and mastery</li>
                    <li>Parents should arrive 10 minutes prior to session end for consultation with therapist</li>
                    <li>30 days notice required for significant scheduling changes, vacations, or termination</li>
                    <li>Sessions include direct services, material prep, data collection, and parent discussion time</li>
                </ul>
            </div>
            
            <!-- Absences -->
            <div class="policy-section reveal" style="transition-delay: 0.1s;">
                <div class="policy-header">
                    <div class="policy-number">2</div>
                    <h3 class="font-display text-2xl font-bold text-navy-900">Absences, Vacations And Holidays</h3>
                </div>
                <ul class="therapy-list space-y-3">
                    <li>CLSN provides calendar of scheduled vacation days and holidays in advance</li>
                    <li>Leaves of absence or extended vacation require 30 days notice and Director approval</li>
                    <li>Arrangements made on case-by-case basis upon approval</li>
                </ul>
            </div>
            
            <!-- Illness -->
            <div class="policy-section reveal" style="transition-delay: 0.2s;">
                <div class="policy-header">
                    <div class="policy-number">3</div>
                    <h3 class="font-display text-2xl font-bold text-navy-900">Illness Policy</h3>
                </div>
                <ul class="therapy-list space-y-3">
                    <li><strong>Temperature 100°F+:</strong> Child must be picked up immediately and fever-free for 24 hours without medication before returning</li>
                    <li><strong>Diarrhea:</strong> Two+ instances requires pickup; return only after 24 hours symptom-free</li>
                    <li><strong>Vomiting:</strong> One+ instance requires pickup; return only after 24 hours symptom-free</li>
                    <li><strong>Common Cold:</strong> Clear runny nose and slight cough permitted; colored discharge prohibits attendance</li>
                    <li><strong>Rash:</strong> Doctor's note required stating non-contagious status</li>
                    <li><strong>Communicable Diseases:</strong> No attendance for pink eye, impetigo, hepatitis A, scabies, ringworm, chicken pox, strep throat, etc. Doctor's clearance required to return</li>
                </ul>
            </div>
            
            <!-- Observation -->
            <div class="policy-section reveal" style="transition-delay: 0.3s;">
                <div class="policy-header">
                    <div class="policy-number">4</div>
                    <h3 class="font-display text-2xl font-bold text-navy-900">Observation Of Client</h3>
                </div>
                <ul class="therapy-list space-y-3">
                    <li>Video recording may occur for staff training and progress updates; all videos kept confidential</li>
                    <li>Professionals, trainees, and other clients may observe therapy with prior notification</li>
                    <li>Parents may view therapy sessions and may be asked to observe for generalization promotion</li>
                </ul>
            </div>
            
            <!-- Medical -->
            <div class="policy-section reveal" style="transition-delay: 0.4s;">
                <div class="policy-header">
                    <div class="policy-number">5</div>
                    <h3 class="font-display text-2xl font-bold text-navy-900">Medical Information</h3>
                </div>
                <ul class="therapy-list space-y-3">
                    <li>Medical and psychological records release required for treatment planning</li>
                    <li>Permission granted for CLSN to seek emergency medical assistance when necessary</li>
                    <li>Certain medical conditions and medications (e.g., insulin) may require specialized staff; services may be limited if staff cannot safely administer</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Cancellation Policy -->
<section class="py-24 bg-white relative overflow-hidden">
    <div class="container mx-auto px-6">
        <div class="max-w-4xl mx-auto">
            <div class="bg-gradient-to-br from-red-50 to-orange-50 rounded-3xl p-8 md:p-12 border border-red-100 shadow-lg reveal">
                <div class="flex items-start gap-6">
                    <div class="w-16 h-16 rounded-2xl bg-red-100 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-exclamation-triangle text-red-600 text-2xl"></i>
                    </div>
                    <div>
                        <h2 class="font-display text-3xl font-bold text-navy-900 mb-4">Cancellation Policy and Fees</h2>
                        <p class="text-lg text-gray-700 leading-relaxed mb-4">
                            If written notice for cancellation of a session is not received <span class="font-bold text-red-600">24 hours prior</span> to the scheduled session, documentation for a no call/no show will be applied.
                        </p>
                        <p class="text-lg text-gray-700 leading-relaxed">
                            If more than <span class="font-bold text-red-600">3 no call/no shows</span> are documented, the fourth and any cancellation thereafter will result in a <span class="font-bold text-red-600">₦10,000.00 fee</span>. This ensures consistent and quality service are provided to our clients.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Service Agreement -->
<section class="py-24 bg-gray-50 relative overflow-hidden">
    <div class="container mx-auto px-6">
        <div class="text-center mb-16 reveal">
            <span class="inline-block px-4 py-2 bg-navy-100 rounded-full text-navy-700 font-semibold text-sm mb-4">
                <i class="fas fa-file-signature mr-2"></i>
                Legal
            </span>
            <h2 class="font-display text-4xl md:text-5xl font-bold text-navy-900 mb-6">
                Service <span class="text-candlelight-600">Agreement</span>
            </h2>
        </div>
        
        <div class="max-w-4xl mx-auto space-y-8">
            <div class="bg-white rounded-2xl p-8 border border-gray-200 shadow-sm reveal">
                <p class="text-gray-700 leading-relaxed mb-6">
                    This document contains important information about our professional services and business policies. It also contains summary information about the Health Information and Portability and Accountability Act (HIPAA), a federal law that provides privacy protections and client rights.
                </p>
                <p class="text-gray-700 leading-relaxed">
                    Although these documents are long and sometimes complex, it is very important that you read them carefully and that you ask questions you have about the procedures at any time. When you sign this document, it will also represent an agreement between us.
                </p>
            </div>
            
            <div class="grid md:grid-cols-2 gap-6">
                <div class="bg-white rounded-2xl p-6 border border-gray-200 shadow-sm reveal" style="transition-delay: 0.1s;">
                    <h3 class="font-bold text-navy-900 text-lg mb-3 flex items-center gap-2">
                        <i class="fas fa-handshake text-candlelight-600"></i>
                        Services Offered
                    </h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        Individual behavioral and skill assessments, short and long-term therapy service provision to youth in the autism spectrum and related developmental areas.
                    </p>
                </div>
                
                <div class="bg-white rounded-2xl p-6 border border-gray-200 shadow-sm reveal" style="transition-delay: 0.2s;">
                    <h3 class="font-bold text-navy-900 text-lg mb-3 flex items-center gap-2">
                        <i class="fas fa-calendar-check text-candlelight-600"></i>
                        Appointments
                    </h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        Scheduled appointments are important. Please give as much notice as possible for cancellations due to illness or emergency to allow us to offer your time to another person.
                    </p>
                </div>
                
                <div class="bg-white rounded-2xl p-6 border border-gray-200 shadow-sm reveal" style="transition-delay: 0.3s;">
                    <h3 class="font-bold text-navy-900 text-lg mb-3 flex items-center gap-2">
                        <i class="fas fa-lock text-candlelight-600"></i>
                        Confidentiality
                    </h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        All services are confidential except with written authorization or as mandated by Federal Republic of Nigerian law and professional codes of conduct/ethics.
                    </p>
                </div>
                
                <div class="bg-white rounded-2xl p-6 border border-gray-200 shadow-sm reveal" style="transition-delay: 0.4s;">
                    <h3 class="font-bold text-navy-900 text-lg mb-3 flex items-center gap-2">
                        <i class="fas fa-shield-alt text-candlelight-600"></i>
                        Client Protection
                    </h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        Mandatory reporting for suspected abuse of minors, elderly, or disabled persons. Protective actions taken if client threatens serious harm to self or others.
                    </p>
                </div>
            </div>
            
            <div class="bg-navy-900 rounded-2xl p-8 text-white reveal" style="transition-delay: 0.5s;">
                <h3 class="font-bold text-xl mb-4 flex items-center gap-2">
                    <i class="fas fa-phone-alt text-candlelight-400"></i>
                    Contacting Us
                </h3>
                <p class="text-gray-300 leading-relaxed mb-4">
                    Given professional commitments, our professionals are often not immediately available by telephone. If you need to leave a message, we will make every effort to return your call promptly (within 24-48 hours except holidays and weekends).
                </p>
                <p class="text-candlelight-300 font-semibold">
                    We strongly encourage you to send us email for prompt responses.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-24 bg-gradient-to-br from-navy-900 via-navy-800 to-navy-900 relative overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] bg-candlelight-500 rounded-full blur-3xl"></div>
    </div>
    
    <div class="container mx-auto px-6 relative z-10">
        <div class="max-w-4xl mx-auto text-center reveal">
            <h2 class="font-display text-4xl md:text-5xl font-bold text-white mb-6">
                Ready to Begin Your Child's <span class="text-candlelight-400">Journey</span>?
            </h2>
            <p class="text-xl text-gray-300 mb-12 max-w-2xl mx-auto">
                Take the first step toward transformative therapy services. Fill out our intake form or contact us directly to get started.
            </p>
            
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="therapy-monitoring-form.php" target="_blank" class="btn-therapy-primary text-lg px-10 py-5">
                    <i class="fas fa-external-link-alt"></i>
                    Fill Therapy Monitoring Form
                </a>
                <a href="mailto:therapy@candlelightspecialneeds.org" class="inline-flex items-center gap-2 px-8 py-5 rounded-full border-2 border-white/30 text-white font-bold hover:bg-white/10 transition-all">
                    <i class="fas fa-envelope"></i>
                    therapy@candlelightspecialneeds.org
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Floating Contact Bar -->
<div class="therapy-contact-bar hidden md:flex">
    <div class="flex flex-col">
        <span class="text-xs text-gray-500 font-semibold uppercase">Need Help?</span>
        <span class="text-sm font-bold text-navy-900">Chat with us</span>
    </div>
    <a href="https://api.whatsapp.com/send?phone=+2347045320659&text=Hello%20CLSN%20Therapy%20Services" target="_blank" class="wa-pulse w-12 h-12 bg-green-500 rounded-full flex items-center justify-center text-white hover:bg-green-600 transition-colors">
        <i class="fab fa-whatsapp text-2xl"></i>
    </a>
</div>

<!-- Page Specific Scripts -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Reveal animations using IntersectionObserver
    const revealElements = document.querySelectorAll('.reveal');
    
    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                revealObserver.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    });
    
    revealElements.forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(30px)';
        el.style.transition = 'opacity 0.8s cubic-bezier(0.22, 1, 0.36, 1), transform 0.8s cubic-bezier(0.22, 1, 0.36, 1)';
        revealObserver.observe(el);
    });
    
    // Add visible class style
    const style = document.createElement('style');
    style.textContent = `
        .reveal.visible {
            opacity: 1 !important;
            transform: translateY(0) !important;
        }
    `;
    document.head.appendChild(style);
    
    // Hero animations
    const heroElements = document.querySelectorAll('.hero-badge, .hero-title, .hero-subtitle, .hero-ctas');
    heroElements.forEach((el, index) => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(20px)';
        setTimeout(() => {
            el.style.transition = 'opacity 0.8s cubic-bezier(0.22, 1, 0.36, 1), transform 0.8s cubic-bezier(0.22, 1, 0.36, 1)';
            el.style.opacity = '1';
            el.style.transform = 'translateY(0)';
        }, 200 + (index * 150));
    });
    
    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
});
</script>

<?php include './includes/footer.php'; ?>