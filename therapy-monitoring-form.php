

<?php include './includes/header.php'; ?>

<style>
/* Monitoring Form Specific Styles */
.monitoring-container {
    max-width: 1000px;
    margin: 0 auto;
    padding: 2rem;
}

/* Progress Tracker */
.progress-tracker {
    display: flex;
    justify-content: space-between;
    margin-bottom: 3rem;
    position: relative;
    padding: 0 1rem;
}

.progress-tracker::before {
    content: '';
    position: absolute;
    top: 20px;
    left: 50px;
    right: 50px;
    height: 4px;
    background: #E5E7EB;
    z-index: 0;
}

.progress-tracker::after {
    content: '';
    position: absolute;
    top: 20px;
    left: 50px;
    height: 4px;
    background: linear-gradient(90deg, #FFA726 0%, #FB8C00 100%);
    z-index: 0;
    transition: width 0.5s ease;
    width: 0%;
}

.progress-tracker.step-1::after { width: 0%; }
.progress-tracker.step-2::after { width: 25%; }
.progress-tracker.step-3::after { width: 50%; }
.progress-tracker.step-4::after { width: 75%; }
.progress-tracker.step-5::after { width: 100%; }

.tracker-step {
    position: relative;
    z-index: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.5rem;
    cursor: pointer;
    transition: all 0.3s ease;
}

.tracker-dot {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background: white;
    border: 3px solid #E5E7EB;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    color: #9CA3AF;
    transition: all 0.4s cubic-bezier(0.22, 1, 0.36, 1);
}

.tracker-step.active .tracker-dot {
    background: linear-gradient(135deg, #FFA726 0%, #FB8C00 100%);
    border-color: #FFA726;
    color: white;
    box-shadow: 0 10px 25px rgba(255, 167, 38, 0.3);
    transform: scale(1.1);
}

.tracker-step.completed .tracker-dot {
    background: #1A237E;
    border-color: #1A237E;
    color: white;
}

.tracker-step.completed .tracker-dot::after {
    content: '\f00c';
    font-family: 'Font Awesome 6 Free';
    font-weight: 900;
    font-size: 1.2rem;
}

.tracker-label {
    font-size: 0.875rem;
    font-weight: 600;
    color: #6B7280;
    text-align: center;
    max-width: 120px;
    transition: all 0.3s ease;
}

.tracker-step.active .tracker-label {
    color: #1A237E;
    transform: translateY(-2px);
}

/* Form Sections */
.monitoring-form {
    background: white;
    border-radius: 2rem;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.1);
    overflow: hidden;
}

.form-section {
    display: none;
    padding: 3rem;
    animation: fadeInUp 0.5s ease;
}

.form-section.active {
    display: block;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.section-header {
    text-align: center;
    margin-bottom: 3rem;
}

.section-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #FFA726 0%, #FB8C00 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1.5rem;
    color: white;
    font-size: 2.5rem;
    box-shadow: 0 15px 35px rgba(255, 167, 38, 0.3);
}

.section-title {
    font-family: 'Playfair Display', serif;
    font-size: 2.25rem;
    font-weight: 700;
    color: #1A237E;
    margin-bottom: 0.75rem;
}

.section-subtitle {
    color: #6B7280;
    font-size: 1.125rem;
    max-width: 600px;
    margin: 0 auto;
    line-height: 1.6;
}

/* Question Cards */
.question-card {
    background: #F9FAFB;
    border: 2px solid #E5E7EB;
    border-radius: 1.5rem;
    padding: 2rem;
    margin-bottom: 1.5rem;
    transition: all 0.3s ease;
}

.question-card:hover {
    border-color: #FFA726;
    box-shadow: 0 10px 30px rgba(255, 167, 38, 0.1);
    transform: translateY(-2px);
}

.question-card:focus-within {
    border-color: #FFA726;
    box-shadow: 0 0 0 4px rgba(255, 167, 38, 0.1);
}

.question-label {
    display: block;
    font-size: 1.125rem;
    font-weight: 600;
    color: #1A237E;
    margin-bottom: 1rem;
    line-height: 1.5;
}

.question-label .optional {
    font-size: 0.875rem;
    color: #9CA3AF;
    font-weight: 500;
    margin-left: 0.5rem;
}

.question-input {
    width: 100%;
    padding: 1rem 1.25rem;
    border: 2px solid #D1D5DB;
    border-radius: 1rem;
    font-size: 1rem;
    transition: all 0.3s ease;
    background: white;
    font-family: inherit;
    resize: vertical;
    min-height: 120px;
}

.question-input:focus {
    outline: none;
    border-color: #FFA726;
    box-shadow: 0 0 0 4px rgba(255, 167, 38, 0.1);
}

/* Quick Info Grid */
.quick-info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.info-field {
    background: white;
    border: 2px solid #E5E7EB;
    border-radius: 1rem;
    padding: 1.5rem;
    transition: all 0.3s ease;
}

.info-field:focus-within {
    border-color: #FFA726;
    box-shadow: 0 0 0 4px rgba(255, 167, 38, 0.1);
}

.info-label {
    display: block;
    font-size: 0.875rem;
    font-weight: 600;
    color: #6B7280;
    margin-bottom: 0.5rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.info-input {
    width: 100%;
    padding: 0.75rem 0;
    border: none;
    border-bottom: 2px solid #E5E7EB;
    font-size: 1.125rem;
    font-weight: 600;
    color: #1A237E;
    background: transparent;
    transition: all 0.3s ease;
}

.info-input:focus {
    outline: none;
    border-bottom-color: #FFA726;
}

/* Navigation */
.form-nav {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 2rem 3rem;
    background: #F9FAFB;
    border-top: 2px solid #E5E7EB;
}

.btn-form-nav {
    display: inline-flex;
    align-items: center;
    gap: 0.75rem;
    padding: 1rem 2.5rem;
    border-radius: 9999px;
    font-weight: 700;
    font-size: 1rem;
    transition: all 0.3s ease;
    cursor: pointer;
    border: none;
}

.btn-prev {
    background: white;
    color: #4B5563;
    border: 2px solid #E5E7EB;
}

.btn-prev:hover {
    border-color: #1A237E;
    color: #1A237E;
    transform: translateX(-4px);
}

.btn-next {
    background: linear-gradient(135deg, #FFA726 0%, #FB8C00 100%);
    color: white;
    box-shadow: 0 10px 25px rgba(255, 167, 38, 0.3);
}

.btn-next:hover {
    transform: translateX(4px);
    box-shadow: 0 15px 35px rgba(255, 167, 38, 0.4);
}

.btn-submit {
    background: linear-gradient(135deg, #1A237E 0%, #283593 100%);
    color: white;
    box-shadow: 0 10px 25px rgba(26, 35, 126, 0.3);
}

.btn-submit:hover {
    transform: translateX(4px);
    box-shadow: 0 15px 35px rgba(26, 35, 126, 0.4);
}

/* Success Message */
.success-overlay {
    position: fixed;
    inset: 0;
    background: rgba(26, 35, 126, 0.9);
    backdrop-filter: blur(10px);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 100;
    opacity: 0;
    transition: opacity 0.5s ease;
}

.success-overlay.show {
    display: flex;
    opacity: 1;
}

.success-card {
    background: white;
    padding: 4rem;
    border-radius: 2rem;
    text-align: center;
    max-width: 500px;
    animation: scaleIn 0.5s ease;
}

@keyframes scaleIn {
    from { transform: scale(0.9); opacity: 0; }
    to { transform: scale(1); opacity: 1; }
}

.success-icon {
    width: 100px;
    height: 100px;
    background: linear-gradient(135deg, #10B981 0%, #059669 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 2rem;
    color: white;
    font-size: 3rem;
}

/* Responsive */
@media (max-width: 768px) {
    .monitoring-container {
        padding: 1rem;
    }
    
    .form-section {
        padding: 1.5rem;
    }
    
    .section-title {
        font-size: 1.75rem;
    }
    
    .progress-tracker {
        display: none;
    }
    
    .question-card {
        padding: 1.25rem;
    }
    
    .form-nav {
        padding: 1.5rem;
        flex-direction: column-reverse;
        gap: 1rem;
    }
    
    .btn-form-nav {
        width: 100%;
        justify-content: center;
    }
}
</style>

<!-- Hero Section -->
<section class="relative py-20 bg-gradient-to-br from-navy-900 via-navy-800 to-navy-900 overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-candlelight-500 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-navy-600 rounded-full blur-3xl"></div>
    </div>
    
    <div class="container mx-auto px-6 relative z-10">
        <div class="max-w-3xl mx-auto text-center">
            <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-candlelight-500/20 border border-candlelight-400/30 text-candlelight-300 text-sm font-semibold mb-6">
                <i class="fas fa-chart-line"></i>
                Progress Tracking
            </span>
            <h1 class="font-display text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6">
                Therapy <span class="text-candlelight-400">Monitoring</span> Form
            </h1>
            <p class="text-xl text-gray-300 leading-relaxed">
                Help us track your child's progress over the past three months. Your feedback is essential for optimizing their therapy plan.
            </p>
        </div>
    </div>
</section>

<!-- Form Section -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-6">
        <div class="monitoring-container">
            
            <?php if (isset($success_message)): ?>
            <div class="success-overlay show" id="successModal">
                <div class="success-card">
                    <div class="success-icon">
                        <i class="fas fa-check"></i>
                    </div>
                    <h2 class="font-display text-3xl font-bold text-navy-900 mb-4">Thank You!</h2>
                    <p class="text-gray-600 mb-8">Your monitoring form has been submitted successfully. Our team will review your feedback and update your child's therapy plan accordingly.</p>
                    <a href="index.php" class="inline-flex items-center gap-2 px-8 py-4 bg-gradient-to-r from-candlelight-500 to-candlelight-600 text-white rounded-full font-bold hover:shadow-lg transition-all">
                        <i class="fas fa-home"></i>
                        Return to Homepage
                    </a>
                </div>
            </div>
            <?php endif; ?>

            <?php if (isset($error_message)): ?>
            <div class="bg-red-50 border border-red-200 rounded-2xl p-6 mb-8 text-center">
                <i class="fas fa-exclamation-circle text-red-500 text-3xl mb-3"></i>
                <p class="text-red-700 font-semibold">Error sending form: <?php echo $error_message; ?></p>
                <p class="text-red-600 text-sm mt-2">Please try again or contact us directly.</p>
            </div>
            <?php endif; ?>

            <!-- Progress Tracker -->
            <div class="progress-tracker step-1" id="progressTracker">
                <div class="tracker-step active" data-step="1" onclick="goToStep(1)">
                    <div class="tracker-dot">1</div>
                    <span class="tracker-label">General Info</span>
                </div>
                <div class="tracker-step" data-step="2" onclick="goToStep(2)">
                    <div class="tracker-dot">2</div>
                    <span class="tracker-label">Communication</span>
                </div>
                <div class="tracker-step" data-step="3" onclick="goToStep(3)">
                    <div class="tracker-dot">3</div>
                    <span class="tracker-label">Behavior & Skills</span>
                </div>
                <div class="tracker-step" data-step="4" onclick="goToStep(4)">
                    <div class="tracker-dot">4</div>
                    <span class="tracker-label">Health</span>
                </div>
                <div class="tracker-step" data-step="5" onclick="goToStep(5)">
                    <div class="tracker-dot">5</div>
                    <span class="tracker-label">Feedback</span>
                </div>
            </div>

            <form method="POST" class="monitoring-form" id="monitoringForm">
                
                <!-- SECTION 1: General Information -->
                <div class="form-section active" data-section="1">
                    <div class="section-header">
                        <div class="section-icon">
                            <i class="fas fa-user-child"></i>
                        </div>
                        <h2 class="section-title">General Information</h2>
                        <p class="section-subtitle">Basic details about your child and their baseline status before joining our program</p>
                    </div>

                    <div class="quick-info-grid">
                        <div class="info-field">
                            <label class="info-label">Child's Full Name</label>
                            <input type="text" name="child_name" class="info-input" placeholder="Enter name" required>
                        </div>
                        <div class="info-field">
                            <label class="info-label">Date of Birth</label>
                            <input type="date" name="birth_date" class="info-input" required>
                        </div>
                        <div class="info-field">
                            <label class="info-label">Parent/Guardian Name</label>
                            <input type="text" name="parent_name" class="info-input" placeholder="Enter name" required>
                        </div>
                        <div class="info-field">
                            <label class="info-label">Contact Information</label>
                            <input type="text" name="contact_info" class="info-input" placeholder="Phone or Email" required>
                        </div>
                    </div>

                    <div class="question-card">
                        <label class="question-label">
                            Can you describe your child's behavior, abilities, and challenges before joining our foundation?
                        </label>
                        <textarea name="behavior_description" class="question-input" placeholder="Please provide a detailed description of your child's baseline status..."></textarea>
                    </div>
                </div>

                <!-- SECTION 2: Communication & Social -->
                <div class="form-section" data-section="2">
                    <div class="section-header">
                        <div class="section-icon">
                            <i class="fas fa-comments"></i>
                        </div>
                        <h2 class="section-title">Communication & Social Interaction</h2>
                        <p class="section-subtitle">Track improvements in how your child communicates and interacts with others</p>
                    </div>

                    <?php
                    $communication_questions = [
                        ['verbal_communication', "Has your child's verbal communication improved over the past three months? Please describe specific examples."],
                        ['non_verbal_communication', "Is your child using more non-verbal communication (gestures, sign language)? If yes, provide examples."],
                        ['verbal_instructions', "How well is your child following and understanding verbal instructions?"],
                        ['peer_interaction', "How does your child interact with peers and adults? Any changes noticed?"],
                        ['cooperative_play', "Is your child engaging in more cooperative play with peers? Please describe."],
                        ['making_friends', "Does your child show more interest in making friends or socializing?"],
                        ['initiate_play', "Does your child initiate play with peers? Please describe."]
                    ];
                    
                    foreach($communication_questions as $q):
                    ?>
                    <div class="question-card">
                        <label class="question-label"><?php echo $q[1]; ?></label>
                        <textarea name="<?php echo $q[0]; ?>" class="question-input" placeholder="Share your observations..."></textarea>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- SECTION 3: Behavioral & Learning Skills -->
                <div class="form-section" data-section="3">
                    <div class="section-header">
                        <div class="section-icon">
                            <i class="fas fa-brain"></i>
                        </div>
                        <h2 class="section-title">Behavioral, Adaptive & Learning Skills</h2>
                        <p class="section-subtitle">Monitor changes in behavior, daily living skills, and learning engagement</p>
                    </div>

                    <?php
                    $behavioral_questions = [
                        ['behavior_changes', "Have there been any changes in challenging behaviors (tantrums, aggression)? If yes, please describe."],
                        ['behavior_triggers', "What situations or stimuli seem to trigger these behaviors?"],
                        ['behavior_strategies', "Which behavior management strategies have been effective? (verbal praise, stickers, redirection, quiet time)"],
                        ['daily_living_skills', "For ages 4-25: Have you noticed improvements in daily living skills (dressing, feeding, toileting)?"],
                        ['routines_transitions', "How well does your child follow routines and transitions between activities?"],
                        ['child_notice_and_response', "Does your child notice and respond to what's happening around them? If yes, please describe."],
                        ['notice_response_in_child_learning_and_thinking', "Have you noticed progress in learning or thinking skills? Please provide examples."],
                        ['child_more_engaged_in_activities', "Is your child more engaged during learning activities?"],
                        ['sensory_changes', "Any changes in sensory preferences or sensitivities (sound, smell, touch, taste)? Please provide examples."]
                    ];
                    
                    foreach($behavioral_questions as $q):
                    ?>
                    <div class="question-card">
                        <label class="question-label"><?php echo $q[1]; ?></label>
                        <textarea name="<?php echo $q[0]; ?>" class="question-input" placeholder="Describe any changes you've observed..."></textarea>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- SECTION 4: Health & Well-Being -->
                <div class="form-section" data-section="4">
                    <div class="section-header">
                        <div class="section-icon">
                            <i class="fas fa-heartbeat"></i>
                        </div>
                        <h2 class="section-title">Health & Well-Being</h2>
                        <p class="section-subtitle">Update us on your child's physical health and any medical interventions</p>
                    </div>

                    <?php
                    $health_questions = [
                        ['health_status', "How is your child's overall health?"],
                        ['child_taking_supplements', "If taking prescribed supplements, have you noticed any improvements? (Skip if not applicable)"],
                        ['any_health_concerns', "Any new health concerns?"],
                        ['child_receiving_phsiotherapy', "If receiving physiotherapy, have you noticed improvements? (Skip if not applicable)"],
                        ['child_improvement_on_directed_diet_plan', "If following a prescribed diet plan, have you noticed improvement? (Skip if not applicable)"]
                    ];
                    
                    foreach($health_questions as $q):
                    ?>
                    <div class="question-card">
                        <label class="question-label">
                            <?php echo $q[1]; ?>
                            <?php if (strpos($q[1], 'Skip') !== false): ?>
                                <span class="optional">(Optional)</span>
                            <?php endif; ?>
                        </label>
                        <textarea name="<?php echo $q[0]; ?>" class="question-input" placeholder="<?php echo strpos($q[1], 'Skip') !== false ? 'Enter N/A or skip if not applicable...' : 'Provide details...'; ?>"></textarea>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- SECTION 5: Additional Feedback -->
                <div class="form-section" data-section="5">
                    <div class="section-header">
                        <div class="section-icon">
                            <i class="fas fa-clipboard-check"></i>
                        </div>
                        <h2 class="section-title">Additional Feedback</h2>
                        <p class="section-subtitle">Final thoughts on therapy progress and future support needs</p>
                    </div>

                    <?php
                    $feedback_questions = [
                        ['new_challenges_or_concerns_in_the_last_three_months', "Are there any new challenges or concerns that have arisen in the past three months?"],
                        ['therapy_feedback', "How do you feel about the therapy received? (Satisfactory, Excellent, Exceptional - please explain)"],
                        ['additional_support', "What additional support or resources does your child need to continue progressing?"]
                    ];
                    
                    foreach($feedback_questions as $q):
                    ?>
                    <div class="question-card">
                        <label class="question-label"><?php echo $q[1]; ?></label>
                        <textarea name="<?php echo $q[0]; ?>" class="question-input" placeholder="Share your thoughts..."></textarea>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Navigation -->
                <div class="form-nav">
                    <button type="button" class="btn-form-nav btn-prev" id="prevBtn" onclick="changeStep(-1)" style="visibility: hidden;">
                        <i class="fas fa-arrow-left"></i>
                        Previous
                    </button>
                    <div class="text-gray-500 font-medium" id="stepIndicator">Step 1 of 5</div>
                    <button type="button" class="btn-form-nav btn-next" id="nextBtn" onclick="changeStep(1)">
                        Next
                        <i class="fas fa-arrow-right"></i>
                    </button>
                    <button type="submit" class="btn-form-nav btn-submit" id="submitBtn" style="display: none;">
                        <i class="fas fa-paper-plane"></i>
                        Submit Form
                    </button>
                </div>

            </form>
        </div>
    </div>
</section>

<script>
let currentSection = 1;
const totalSections = 5;

function updateProgress() {
    const tracker = document.getElementById('progressTracker');
    tracker.className = `progress-tracker step-${currentSection}`;
    
    document.querySelectorAll('.tracker-step').forEach((step, index) => {
        const stepNum = index + 1;
        step.classList.remove('active', 'completed');
        
        if (stepNum === currentSection) {
            step.classList.add('active');
        } else if (stepNum < currentSection) {
            step.classList.add('completed');
        }
    });
    
    // Update indicator text
    document.getElementById('stepIndicator').textContent = `Step ${currentSection} of ${totalSections}`;
    
    // Show/hide buttons
    document.getElementById('prevBtn').style.visibility = currentSection === 1 ? 'hidden' : 'visible';
    
    if (currentSection === totalSections) {
        document.getElementById('nextBtn').style.display = 'none';
        document.getElementById('submitBtn').style.display = 'inline-flex';
    } else {
        document.getElementById('nextBtn').style.display = 'inline-flex';
        document.getElementById('submitBtn').style.display = 'none';
    }
}

function showSection(section) {
    document.querySelectorAll('.form-section').forEach(s => {
        s.classList.remove('active');
    });
    document.querySelector(`.form-section[data-section="${section}"]`).classList.add('active');
    
    // Smooth scroll to top of form
    document.querySelector('.monitoring-form').scrollIntoView({ behavior: 'smooth', block: 'start' });
}

function changeStep(direction) {
    const newSection = currentSection + direction;
    
    if (newSection >= 1 && newSection <= totalSections) {
        currentSection = newSection;
        updateProgress();
        showSection(currentSection);
    }
}

function goToStep(step) {
    // Only allow going to completed steps or current + 1
    if (step <= currentSection + 1 && step <= totalSections) {
        currentSection = step;
        updateProgress();
        showSection(currentSection);
    }
}

// Initialize
updateProgress();

// Auto-resize textareas
document.querySelectorAll('.question-input').forEach(textarea => {
    textarea.addEventListener('input', function() {
        this.style.height = 'auto';
        this.style.height = Math.max(120, this.scrollHeight) + 'px';
    });
});

// Form validation before submit
document.getElementById('monitoringForm').addEventListener('submit', function(e) {
    const currentSectionEl = document.querySelector(`.form-section[data-section="${currentSection}"]`);
    const requiredFields = currentSectionEl.querySelectorAll('[required]');
    let isValid = true;
    
    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            isValid = false;
            field.style.borderColor = '#EF4444';
            field.parentElement.style.animation = 'shake 0.5s';
            setTimeout(() => {
                field.parentElement.style.animation = '';
            }, 500);
        } else {
            field.style.borderColor = '';
        }
    });
    
    if (!isValid) {
        e.preventDefault();
        // Show error toast
        const toast = document.createElement('div');
        toast.className = 'fixed top-4 right-4 bg-red-500 text-white px-6 py-4 rounded-lg shadow-xl z-50 flex items-center gap-2';
        toast.innerHTML = '<i class="fas fa-exclamation-circle"></i> Please fill all required fields';
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 3000);
    }
});

// Add shake animation
const style = document.createElement('style');
style.textContent = `
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-10px); }
        75% { transform: translateX(10px); }
    }
`;
document.head.appendChild(style);

// Reveal animations
const revealElements = document.querySelectorAll('.question-card');
const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
}, { threshold: 0.1 });

revealElements.forEach((el, index) => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(20px)';
    el.style.transition = `opacity 0.6s ease ${index * 0.05}s, transform 0.6s ease ${index * 0.05}s`;
    revealObserver.observe(el);
});
</script>

<?php include './includes/footer.php'; ?>