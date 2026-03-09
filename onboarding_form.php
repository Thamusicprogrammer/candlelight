<?php
require 'vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // [All your existing POST variable sanitization remains exactly the same]
    // ... [keeping all 200+ lines of htmlspecialchars(trim($_POST[...])) exactly as provided] ...

    $mail = new PHPMailer(true);
    
    $mail->isSMTP();
    $mail->Host = 'smtp.office365.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'mailing@candlelightspecialneeds.org';
    $mail->Password = 'CLSN+023Mail@';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    $mail->setFrom('mailing@candlelightspecialneeds.org');
    $mail->addAddress('info@candlelightspecialneeds.org');
    $mail->isHTML(true);
    
    $mail->Subject = "NEW SUBMISSION FROM $childsname";
    // [Your existing HTML email body remains exactly the same]
    $mail->Body = "<!DOCTYPE html>
<html>
<head>
<style>
    table { width: 100%; border-collapse: collapse; margin: 20px 0; font-family: 'Garamond', serif; background-color: #faf3ef; }
    th { background-color: #f2f2f2; color: #333; text-align: left; padding: 12px 15px; border: 2px solid #ddd; font-size: 16px; width: 40%; }
    td { padding: 12px 15px; text-align: left; border: 2px solid #ddd; font-size: 15px; }
    table, th, td { border-radius: 6px; }
    tr:hover { background-color: #f9f9f9; }
    h2 { font-family: 'Garamond', serif; color: #4b4b4b; text-align: center; margin-top: 30px; }
</style>
</head>
<body>
<h2>Childs Information</h2>
<table style='width:100%'>
  <tr><th>Child's Name</th><td>$childsname</td></tr>
  <tr><th>Child's Birthday</th><td>$childs_birthday</td></tr>
  <tr><th>Child's Gender</th><td>$childs_gender</td></tr>
  <tr><th>Child's Address</th><td>$childs_address</td></tr>
  <tr><th>Child's Age</th><td>$childs_age</td></tr>
  <tr><th>Child's City</th><td>$childs_city</td></tr>
  <tr><th>Child's State</th><td>$childs_state</td></tr>
  <tr><th>Child's Residential Zip Code</th><td>$childs_residential_zip_code</td></tr>
  <tr><th>Child's Guardian's Phone Number</th><td>$childs_guardians_phone_number</td></tr>
  <tr><th>Child's Type</th><td>$childs_type</td></tr>
</table>
<!-- [All other tables remain exactly as in your original code] -->
</body>
</html>";

    $mail->send();
    echo "<script>document.location.href = 'thankyou.html';</script>";
}
?>

<?php include './includes/header.php'; ?>

<style>
/* Multi-step Form Styles */
.intake-form-container {
    max-width: 900px;
    margin: 0 auto;
    padding: 2rem;
}

/* Progress Steps */
.form-progress {
    display: flex;
    justify-content: space-between;
    margin-bottom: 3rem;
    position: relative;
}

.form-progress::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 0;
    right: 0;
    height: 4px;
    background: #E5E7EB;
    transform: translateY(-50%);
    z-index: 0;
}

.progress-step {
    position: relative;
    z-index: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.5rem;
}

.step-number {
    width: 3rem;
    height: 3rem;
    border-radius: 50%;
    background: white;
    border: 3px solid #E5E7EB;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    color: #9CA3AF;
    transition: all 0.3s ease;
}

.progress-step.active .step-number {
    background: linear-gradient(135deg, #FFA726 0%, #FB8C00 100%);
    border-color: #FFA726;
    color: white;
    box-shadow: 0 10px 25px rgba(255, 167, 38, 0.3);
}

.progress-step.completed .step-number {
    background: #1A237E;
    border-color: #1A237E;
    color: white;
}

.step-label {
    font-size: 0.875rem;
    font-weight: 600;
    color: #6B7280;
    text-align: center;
    max-width: 100px;
}

.progress-step.active .step-label {
    color: #1A237E;
}

/* Form Steps */
.form-step {
    display: none;
    animation: fadeIn 0.5s ease;
}

.form-step.active {
    display: block;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

/* Form Groups */
.form-group {
    margin-bottom: 1.5rem;
}

.form-label {
    display: block;
    font-size: 0.875rem;
    font-weight: 600;
    color: #374151;
    margin-bottom: 0.5rem;
}

.form-label .required {
    color: #EF4444;
    margin-left: 0.25rem;
}

/* Input Styles */
.form-input,
.form-select,
.form-textarea {
    width: 100%;
    padding: 0.875rem 1rem;
    border: 2px solid #E5E7EB;
    border-radius: 0.75rem;
    font-size: 1rem;
    transition: all 0.3s ease;
    background: white;
}

.form-input:focus,
.form-select:focus,
.form-textarea:focus {
    outline: none;
    border-color: #FFA726;
    box-shadow: 0 0 0 4px rgba(255, 167, 38, 0.1);
}

.form-input.error,
.form-select.error,
.form-textarea.error {
    border-color: #EF4444;
    box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.1);
}

.form-textarea {
    min-height: 120px;
    resize: vertical;
}

/* Radio and Checkbox Groups */
.radio-group,
.checkbox-group {
    display: flex;
    flex-wrap: wrap;
    gap: 1rem;
    margin-top: 0.5rem;
}

.radio-label,
.checkbox-label {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.75rem 1.25rem;
    background: #F3F4F6;
    border-radius: 0.5rem;
    cursor: pointer;
    transition: all 0.2s ease;
    font-size: 0.875rem;
    font-weight: 500;
    color: #4B5563;
    border: 2px solid transparent;
}

.radio-label:hover,
.checkbox-label:hover {
    background: #E5E7EB;
}

.radio-label input,
.checkbox-label input {
    display: none;
}

.radio-label:has(input:checked),
.checkbox-label:has(input:checked) {
    background: linear-gradient(135deg, #FFA726 0%, #FB8C00 100%);
    color: white;
    border-color: #FFA726;
}

/* Grid Layouts */
.form-grid-2 {
    display: grid;
    grid-template-columns: 1fr;
    gap: 1.5rem;
}

@media (min-width: 768px) {
    .form-grid-2 {
        grid-template-columns: 1fr 1fr;
    }
}

.form-grid-3 {
    display: grid;
    grid-template-columns: 1fr;
    gap: 1.5rem;
}

@media (min-width: 768px) {
    .form-grid-3 {
        grid-template-columns: repeat(3, 1fr);
    }
}

/* Section Cards */
.form-section-card {
    background: white;
    border-radius: 1.5rem;
    padding: 2rem;
    margin-bottom: 2rem;
    border: 1px solid #E5E7EB;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
}

.form-section-title {
    font-family: 'Playfair Display', serif;
    font-size: 1.5rem;
    font-weight: 700;
    color: #1A237E;
    margin-bottom: 0.5rem;
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.form-section-icon {
    width: 2.5rem;
    height: 2.5rem;
    background: linear-gradient(135deg, #FFA726 0%, #FB8C00 100%);
    border-radius: 0.75rem;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.25rem;
}

.form-section-subtitle {
    color: #6B7280;
    font-size: 0.875rem;
    margin-bottom: 1.5rem;
    padding-left: 3.25rem;
}

/* Navigation Buttons */
.form-navigation {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 3rem;
    padding-top: 2rem;
    border-top: 2px solid #E5E7EB;
}

.btn-nav {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 1rem 2rem;
    border-radius: 9999px;
    font-weight: 600;
    transition: all 0.3s ease;
    cursor: pointer;
    border: none;
    font-size: 1rem;
}

.btn-prev {
    background: #F3F4F6;
    color: #4B5563;
}

.btn-prev:hover {
    background: #E5E7EB;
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

/* Helper Text */
.helper-text {
    font-size: 0.75rem;
    color: #6B7280;
    margin-top: 0.375rem;
    display: flex;
    align-items: center;
    gap: 0.375rem;
}

/* Error Messages */
.error-message {
    color: #EF4444;
    font-size: 0.875rem;
    margin-top: 0.5rem;
    display: none;
}

.form-group.has-error .error-message {
    display: block;
}

/* Info Banner */
.info-banner {
    background: linear-gradient(135deg, #FEF3C7 0%, #FDE68A 100%);
    border: 1px solid #F59E0B;
    border-radius: 1rem;
    padding: 1.5rem;
    margin-bottom: 2rem;
    display: flex;
    gap: 1rem;
    align-items: flex-start;
}

.info-banner-icon {
    width: 2.5rem;
    height: 2.5rem;
    background: #F59E0B;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    flex-shrink: 0;
}

.info-banner-content h3 {
    font-weight: 700;
    color: #92400E;
    margin-bottom: 0.25rem;
}

.info-banner-content p {
    color: #92400E;
    font-size: 0.875rem;
    line-height: 1.5;
}

/* Yes/No with Comment Pattern */
.yes-no-comment {
    display: grid;
    gap: 1rem;
}

.yes-no-options {
    display: flex;
    gap: 1rem;
}

.comment-field {
    display: none;
}

.comment-field.show {
    display: block;
    animation: slideDown 0.3s ease;
}

@keyframes slideDown {
    from { opacity: 0; max-height: 0; }
    to { opacity: 1; max-height: 200px; }
}

/* Responsive */
@media (max-width: 768px) {
    .intake-form-container {
        padding: 1rem;
    }
    
    .form-progress {
        flex-wrap: wrap;
        gap: 1rem;
    }
    
    .form-progress::before {
        display: none;
    }
    
    .step-label {
        font-size: 0.75rem;
    }
    
    .form-section-card {
        padding: 1.5rem;
    }
}
</style>

<!-- Hero Section -->
<section class="relative py-24 bg-gradient-to-br from-navy-900 via-navy-800 to-navy-900 overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-candlelight-500 rounded-full blur-3xl"></div>
    </div>
    
    <div class="container mx-auto px-6 relative z-10">
        <div class="max-w-3xl mx-auto text-center">
            <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-candlelight-500/20 border border-candlelight-400/30 text-candlelight-300 text-sm font-semibold mb-6">
                <i class="fas fa-clipboard-list"></i>
                Intake Process
            </span>
            <h1 class="font-display text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6">
                Child Intake <span class="text-candlelight-400">Questionnaire</span>
            </h1>
            <p class="text-xl text-gray-300 leading-relaxed">
                Please complete all sections to help us create the most effective treatment plan for your child.
            </p>
        </div>
    </div>
</section>

<!-- Form Section -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-6">
        <div class="intake-form-container">
            
            <!-- Info Banner -->
            <div class="info-banner reveal">
                <div class="info-banner-icon">
                    <i class="fas fa-info"></i>
                </div>
                <div class="info-banner-content">
                    <h3>Important Notice</h3>
                    <p>This form is to be completed by the child's parent or legal guardian. All information is strictly confidential and will only be released in accordance with HIPAA guidelines and as mandated by law. Please fill out all required fields (marked with *) before proceeding.</p>
                </div>
            </div>

            <!-- Progress Steps -->
            <div class="form-progress reveal">
                <div class="progress-step active" data-step="1">
                    <div class="step-number">1</div>
                    <span class="step-label">Child & Family</span>
                </div>
                <div class="progress-step" data-step="2">
                    <div class="step-number">2</div>
                    <span class="step-label">Development</span>
                </div>
                <div class="progress-step" data-step="3">
                    <div class="step-number">3</div>
                    <span class="step-label">Health & Behavior</span>
                </div>
                <div class="progress-step" data-step="4">
                    <div class="step-number">4</div>
                    <span class="step-label">Consent</span>
                </div>
            </div>

            <form id="intake-form" method="POST" action="" novalidate>
                
                <!-- STEP 1: Child & Family Information -->
                <div class="form-step active" data-step="1">
                    
                    <!-- Child Information -->
                    <div class="form-section-card reveal">
                        <div class="form-section-title">
                            <div class="form-section-icon"><i class="fas fa-child"></i></div>
                            Child Information
                        </div>
                        <p class="form-section-subtitle">Basic information about your child</p>
                        
                        <div class="form-group">
                            <label class="form-label">Child's Full Name <span class="required">*</span></label>
                            <input type="text" name="childsname" class="form-input" required id="childsname">
                            <span class="error-message">Please enter the child's name</span>
                        </div>

                        <div class="form-grid-2">
                            <div class="form-group">
                                <label class="form-label">Birthday <span class="required">*</span></label>
                                <input type="date" name="childs_birthday" class="form-input" required id="childs_birthday">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Gender <span class="required">*</span></label>
                                <div class="radio-group">
                                    <label class="radio-label">
                                        <input type="radio" name="childs_gender" value="Male" checked>
                                        Male
                                    </label>
                                    <label class="radio-label">
                                        <input type="radio" name="childs_gender" value="Female">
                                        Female
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Address <span class="required">*</span></label>
                            <input type="text" name="childs_address" class="form-input" required id="childs_address">
                        </div>

                        <div class="form-grid-3">
                            <div class="form-group">
                                <label class="form-label">Age <span class="required">*</span></label>
                                <input type="text" name="childs_age" class="form-input" required id="childs_age">
                            </div>
                            <div class="form-group">
                                <label class="form-label">City <span class="required">*</span></label>
                                <input type="text" name="childs_city" class="form-input" required id="childs_city">
                            </div>
                            <div class="form-group">
                                <label class="form-label">State <span class="required">*</span></label>
                                <input type="text" name="childs_state" class="form-input" required id="childs_state">
                            </div>
                        </div>

                        <div class="form-grid-2">
                            <div class="form-group">
                                <label class="form-label">Zip Code <span class="required">*</span></label>
                                <input type="text" name="childs_residential_zip_code" class="form-input" required id="childs_residential_zip_code">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Guardian's Phone <span class="required">*</span></label>
                                <input type="tel" name="childs_guardians_phone_number" class="form-input" required id="childs_guardians_phone_number">
                            </div>
                        </div>
                    </div>

                    <!-- School Information -->
                    <div class="form-section-card reveal" style="transition-delay: 0.1s;">
                        <div class="form-section-title">
                            <div class="form-section-icon"><i class="fas fa-school"></i></div>
                            School Information
                        </div>
                        <p class="form-section-subtitle">Current educational placement</p>

                        <div class="form-group">
                            <label class="form-label">School Name <span class="required">*</span></label>
                            <input type="text" name="childs_school_name" class="form-input" required id="childs_school_name">
                        </div>

                        <div class="form-grid-2">
                            <div class="form-group">
                                <label class="form-label">Date Enrolled <span class="required">*</span></label>
                                <input type="date" name="childs_date_of_school_enrollment" class="form-input" required id="childs_date_of_school_enrollment">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Grade <span class="required">*</span></label>
                                <input type="text" name="childs_grade" class="form-input" required id="childs_grade">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Days and Times of Attendance</label>
                            <input type="text" name="childs_date_and_times_of_attendance" class="form-input">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Teacher's Name</label>
                            <input type="text" name="childs_teachers_name" class="form-input">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Teacher Contact Information</label>
                            <input type="text" name="childs_teacher_contact_information" class="form-input">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Did the teacher report any problems?</label>
                            <input type="text" name="did_the_teacher_report_any_other_problems" class="form-input" placeholder="If yes, please explain">
                        </div>
                    </div>

                    <!-- Family Information -->
                    <div class="form-section-card reveal" style="transition-delay: 0.2s;">
                        <div class="form-section-title">
                            <div class="form-section-icon"><i class="fas fa-users"></i></div>
                            Family Information
                        </div>
                        <p class="form-section-subtitle">Parent/Guardian details</p>

                        <!-- Mother -->
                        <div class="mb-8">
                            <h4 class="font-bold text-navy-900 mb-4 text-lg">Mother/Guardian</h4>
                            <div class="form-group">
                                <label class="form-label">Full Name <span class="required">*</span></label>
                                <input type="text" name="mothers_name" class="form-input" required id="mothers_name">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Address (if different from child)</label>
                                <input type="text" name="mothers_address" class="form-input">
                            </div>
                            <div class="form-grid-2">
                                <div class="form-group">
                                    <label class="form-label">Occupation <span class="required">*</span></label>
                                    <input type="text" name="mothers_occupation" class="form-input" required id="mothers_occupation">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Phone <span class="required">*</span></label>
                                    <input type="tel" name="mothers_phone_number" class="form-input" required id="mothers_phone_number">
                                </div>
                            </div>
                            <div class="form-grid-2">
                                <div class="form-group">
                                    <label class="form-label">Email <span class="required">*</span></label>
                                    <input type="email" name="mothers_email_address" class="form-input" required id="mothers_email_address">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">State/City/Zip</label>
                                    <div class="form-grid-3">
                                        <input type="text" name="mothers_state" placeholder="State" class="form-input">
                                        <input type="text" name="mothers_city" placeholder="City" class="form-input">
                                        <input type="text" name="mothers_zip_code" placeholder="Zip" class="form-input">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Father -->
                        <div class="mb-8">
                            <h4 class="font-bold text-navy-900 mb-4 text-lg">Father/Guardian</h4>
                            <div class="form-group">
                                <label class="form-label">Full Name <span class="required">*</span></label>
                                <input type="text" name="fathers_name" class="form-input" required id="fathers_name">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Address (if different from child)</label>
                                <input type="text" name="fathers_Address" class="form-input">
                            </div>
                            <div class="form-grid-2">
                                <div class="form-group">
                                    <label class="form-label">Occupation <span class="required">*</span></label>
                                    <input type="text" name="fathers_occupation" class="form-input" required id="fathers_occupation">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Phone <span class="required">*</span></label>
                                    <input type="tel" name="fathers_phone_number" class="form-input" required id="fathers_phone_number">
                                </div>
                            </div>
                            <div class="form-grid-2">
                                <div class="form-group">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="fathers_email_address" class="form-input">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">State/City/Zip</label>
                                    <div class="form-grid-3">
                                        <input type="text" name="fathers_state" placeholder="State" class="form-input">
                                        <input type="text" name="fathers_city" placeholder="City" class="form-input">
                                        <input type="text" name="fathers_zip_code" placeholder="Zip" class="form-input">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Additional Family Info -->
                        <div class="form-group">
                            <label class="form-label">Marital Status of Parents</label>
                            <div class="radio-group">
                                <label class="radio-label"><input type="radio" name="marital_status_of_parents" value="Married" checked> Married</label>
                                <label class="radio-label"><input type="radio" name="marital_status_of_parents" value="Divorced"> Divorced</label>
                                <label class="radio-label"><input type="radio" name="marital_status_of_parents" value="Single"> Single</label>
                                <label class="radio-label"><input type="radio" name="marital_status_of_parents" value="Separated"> Separated</label>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Parent with Custody <span class="required">*</span></label>
                            <input type="text" name="parent_with_custody_of_the_child" class="form-input" required id="parentWithCustody">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Was the Child Adopted?</label>
                            <div class="radio-group">
                                <label class="radio-label"><input type="radio" name="was_the_child_adopted" value="Yes"> Yes</label>
                                <label class="radio-label"><input type="radio" name="was_the_child_adopted" value="No" checked> No</label>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Referred By</label>
                            <input type="text" name="referred_by" class="form-input">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Program of Interest (select all that apply)</label>
                            <div class="checkbox-group">
                                <label class="checkbox-label"><input type="checkbox" name="program_of_interest_Centrebased_aba" value="Yes"> Centre-based ABA</label>
                                <label class="checkbox-label"><input type="checkbox" name="program_of_interest_Homebased_aba" value="Yes"> Home-based ABA</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-navigation">
                        <div></div>
                        <button type="button" class="btn-nav btn-next" onclick="nextStep(1)">
                            Next Step <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </div>

                <!-- STEP 2: Development Information -->
                <div class="form-step" data-step="2">
                    
                    <!-- Development Milestones -->
                    <div class="form-section-card reveal">
                        <div class="form-section-title">
                            <div class="form-section-icon"><i class="fas fa-chart-line"></i></div>
                            Development Milestones
                        </div>
                        <p class="form-section-subtitle">Please indicate the age at which your child achieved these milestones</p>

                        <div class="form-grid-2">
                            <?php
                            $milestones = [
                                ['Rolled over consistently', 'age_child_rolled_over'],
                                ['Sat up unsupported', 'age_child_sat_up_unsupported'],
                                ['Stood', 'age_child_stood'],
                                ['Crawled', 'age_child_crawled'],
                                ['Walked unassisted', 'age_child_walked_unassisted'],
                                ['Said first word intelligibly', 'age_child_said_first_word'],
                                ['Said 2-3 word phrases', 'age_child_said_two_three_word_phrases'],
                                ['Used sentences regularly', 'age_child_used_sentences_regularly'],
                                ['Toilet trained (day)', 'age_child_toilet_trained'],
                                ['Dry through night (6+ months)', 'age_child_dried_through_the_night'],
                                ['Dressed self', 'age_child_dressed_self'],
                                ['Fed self', 'age_child_fed_self'],
                                ['Colored', 'age_child_colored']
                            ];
                            foreach($milestones as $milestone):
                            ?>
                            <div class="form-group">
                                <label class="form-label"><?php echo $milestone[0]; ?></label>
                                <input type="text" name="<?php echo $milestone[1]; ?>" class="form-input" placeholder="Age (e.g., 12 months)">
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Social Skills Assessment -->
                    <div class="form-section-card reveal" style="transition-delay: 0.1s;">
                        <div class="form-section-title">
                            <div class="form-section-icon"><i class="fas fa-users"></i></div>
                            Social Skills Assessment
                        </div>
                        <p class="form-section-subtitle">Please indicate if your child is experiencing any of the following</p>

                        <?php
                        $social_skills = [
                            ['Plays independently', 'does_child_play_independently', 'comment_on_how_child_plays_independently'],
                            ['Plays with toys appropriately', 'does_child_play_with_toys_appropriately', 'comment_on_how_child_plays_with_toys'],
                            ['Attempts to involve others in play', 'does_child_attempt_to_involve_others_in_play', 'comment_on_how_child_plays_with_others'],
                            ['Engages in interactive play with peers', 'does_child_engage_in_interactive_play_with_peers', 'comment_on_how_child_engages_in_interactive_play_with_peers'],
                            ['Engages in pretend play', 'does_child_engage_in_interactive_play', 'comment_on_how_child_engages_in_pretend_play'],
                            ['Spontaneous vocalization/language', 'does_child_vocalize_spontaneously', 'comment_on_childs_vocalization'],
                            ['Imitates sounds/words/phrases', 'does_child_imitate_sounds_words_and_phrases', 'school_name'],
                            ['Communicates wants/needs', 'does_child_communicate_words_and_needs', 'comment_on_how_the_child_communicates'],
                            ['Follows simple directions', 'does_child_follow_simple_direction', 'comment_on_how_child_follows_instructions'],
                            ['Labels items/events/actions', 'does_child_label_items_events_or_actions', 'comment_on_how_child_labels_items'],
                            ['Answers WH questions', 'does_child_answer_wh_questions', 'comment_on_how_child_answers_wh_questions'],
                            ['Engages in verbal exchanges', 'does_child_engage_in_verbal_exchanges_with_others', 'comment_on_how_child_engages_in_verbal_exchage_with_others'],
                            ['Imitates simple gestures (fine motor)', 'does_child_imitate_simple_gestures', 'comment_on_how_child_imitates_simple_gestures'],
                            ['Imitates gestures with objects', 'does_child_imitate_simple_gestures_with_others', 'comment_on_how_child_imitates_simple_gestures_with_objects'],
                            ['Imitates gross motor skills', 'does_child_imitate_gross_motor_skills', 'comment_on_how_child_imitates_gross_motor_skills'],
                            ['Problems making/keeping friends', 'does_child_have_problems_making_or_keeping_friends', 'comment_on_how_child_makes_or_keeps_friends'],
                            ['Problems sleeping', 'does_child_have_problems_getting_to_or_staying_asleep', 'comment_on_how_whether_child_has_problems_staying_asleep'],
                            ['Problems controlling temper', 'does_child_control_temper', 'comment_on_whether_child_controls_temper'],
                            ['Problems with authority', 'does_child_have_problems_with_authority', 'comment_on_whether_child_has_problems_with_authority'],
                            ['Anxiety', 'does_child_experience_anxiety', 'comment_on_childs_anxiety'],
                            ['Unmotivated', 'is_child_unmotivated', 'comment_on_whether_child_is_unmotivated'],
                            ['Concentration difficulties', 'is_child_having_concentration_difficulties', 'comment_on_whether_child_is_having_concentration_difficulties']
                        ];
                        
                        foreach($social_skills as $skill):
                        ?>
                        <div class="form-group yes-no-comment mb-6">
                            <label class="form-label"><?php echo $skill[0]; ?></label>
                            <div class="yes-no-options">
                                <label class="radio-label" onclick="toggleComment('<?php echo $skill[2]; ?>_wrap', true)">
                                    <input type="radio" name="<?php echo $skill[1]; ?>" value="Yes"> Yes
                                </label>
                                <label class="radio-label" onclick="toggleComment('<?php echo $skill[2]; ?>_wrap', false)">
                                    <input type="radio" name="<?php echo $skill[1]; ?>" value="No" checked> No
                                </label>
                            </div>
                            <div id="<?php echo $skill[2]; ?>_wrap" class="comment-field">
                                <input type="text" name="<?php echo $skill[2]; ?>" class="form-input mt-2" placeholder="Please comment">
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Self-Care Skills -->
                    <div class="form-section-card reveal" style="transition-delay: 0.2s;">
                        <div class="form-section-title">
                            <div class="form-section-icon"><i class="fas fa-hand-holding-heart"></i></div>
                            Self-Care Skills
                        </div>
                        <p class="form-section-subtitle">How well does your child complete each activity?</p>

                        <?php
                        $self_care = [
                            ['Dressing', 'how_well_does_child_dress'],
                            ['Eating', 'how_well_does_child_eat'],
                            ['Drinking', 'how_well_does_child_drink'],
                            ['Toileting', 'how_well_is_childs_toileting'],
                            ['Brushing teeth', 'how_well_is_childs_teethbrushing'],
                            ['Washing hands', 'how_well_is_childs_hand_washing']
                        ];
                        foreach($self_care as $care):
                        ?>
                        <div class="form-group mb-4">
                            <label class="form-label"><?php echo $care[0]; ?></label>
                            <div class="radio-group">
                                <label class="radio-label"><input type="radio" name="<?php echo $care[1]; ?>" value="Independent" checked> Independent</label>
                                <label class="radio-label"><input type="radio" name="<?php echo $care[1]; ?>" value="Some help"> Some help</label>
                                <label class="radio-label"><input type="radio" name="<?php echo $care[1]; ?>" value="Fully assisted"> Fully assisted</label>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="form-navigation">
                        <button type="button" class="btn-nav btn-prev" onclick="prevStep(2)">
                            <i class="fas fa-arrow-left"></i> Previous
                        </button>
                        <button type="button" class="btn-nav btn-next" onclick="nextStep(2)">
                            Next Step <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </div>

                <!-- STEP 3: Health & Behavior -->
                <div class="form-step" data-step="3">
                    
                    <!-- Daily Routines -->
                    <div class="form-section-card reveal">
                        <div class="form-section-title">
                            <div class="form-section-icon"><i class="fas fa-clock"></i></div>
                            Daily Routines
                        </div>
                        <p class="form-section-subtitle">Describe your child's basic daily routine (include times for wake up, naps, bedtime, meals, school, etc.)</p>

                        <?php
                        $routines = [
                            ['Morning', 'morning_daily_routine'],
                            ['Afternoon', 'afternoon_daily_routine'],
                            ['Early Evening', 'early_evening_routine'],
                            ['Night', 'night_daily_routine']
                        ];
                        foreach($routines as $routine):
                        ?>
                        <div class="form-group">
                            <label class="form-label"><?php echo $routine[0]; ?></label>
                            <input type="text" name="<?php echo $routine[1]; ?>" class="form-input" placeholder="Describe routine...">
                        </div>
                        <?php endforeach; ?>

                        <div class="form-group mt-6">
                            <label class="form-label">Serious operations, illnesses, injuries, hospitalizations, allergies, ear infections, or other special conditions</label>
                            <textarea name="serious_operations_serious_illnesses_injuries" class="form-textarea" placeholder="List any relevant medical history..."></textarea>
                        </div>
                    </div>

                    <!-- Medical Conditions -->
                    <div class="form-section-card reveal" style="transition-delay: 0.1s;">
                        <div class="form-section-title">
                            <div class="form-section-icon"><i class="fas fa-allergies"></i></div>
                            Medical Conditions
                        </div>
                        <p class="form-section-subtitle">Please select any conditions your child has experienced</p>

                        <div class="checkbox-group">
                            <?php
                            $conditions = [
                                'Allergic reactions', 'Ear infections', 'Seizures', 'Diabetes',
                                'Earaches', 'Itchy eyes', 'Dehydration', 'Hemorrhoids',
                                'Hives', 'Constipation', 'Heart problems', 'UTI',
                                'Eczema', 'Broken bones', 'Other conditions'
                            ];
                            $field_names = [
                                'allergic_reactions', 'ear_infections', 'seizures', 'diabetes',
                                'earaches', 'itchy_eyes', 'dehydration', 'hemorrhoids',
                                'hives', 'constipation', 'heart_problems', 'uTI',
                                'eczema', 'broken_bones', 'other_conditions'
                            ];
                            foreach($conditions as $index => $condition):
                            ?>
                            <label class="checkbox-label">
                                <input type="checkbox" name="<?php echo $field_names[$index]; ?>" value="Yes">
                                <?php echo $condition; ?>
                            </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Medications & Health -->
                    <div class="form-section-card reveal" style="transition-delay: 0.2s;">
                        <div class="form-section-title">
                            <div class="form-section-icon"><i class="fas fa-pills"></i></div>
                            Medications & Health
                        </div>

                        <div class="form-group">
                            <label class="form-label">Current Medications</label>
                            <textarea name="childs_medication_info" class="form-textarea" placeholder="List any medications your child is currently taking or has taken for extended periods..."></textarea>
                        </div>

                        <div class="form-group yes-no-comment">
                            <label class="form-label">Is your child on a special diet?</label>
                            <div class="yes-no-options">
                                <label class="radio-label" onclick="toggleComment('diet_comment', true)">
                                    <input type="radio" name="is_the_child_on_a_special_diet" value="Yes"> Yes
                                </label>
                                <label class="radio-label" onclick="toggleComment('diet_comment', false)">
                                    <input type="radio" name="is_the_child_on_a_special_diet" value="No" checked> No
                                </label>
                            </div>
                            <div id="diet_comment" class="comment-field">
                                <textarea name="comment_on_childs_special_diet" class="form-textarea mt-2" placeholder="Please explain the special diet..."></textarea>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Hand Dominance</label>
                            <div class="radio-group">
                                <label class="radio-label"><input type="radio" name="which_hand_does_the_child_write_with" value="Right" checked> Right</label>
                                <label class="radio-label"><input type="radio" name="which_hand_does_the_child_write_with" value="Left"> Left</label>
                                <label class="radio-label"><input type="radio" name="which_hand_does_the_child_write_with" value="No dominance"> No dominance</label>
                            </div>
                        </div>

                        <div class="form-grid-2">
                            <div class="form-group yes-no-comment">
                                <label class="form-label">Vision Problems?</label>
                                <div class="yes-no-options">
                                    <label class="radio-label" onclick="toggleComment('vision_comment', true)">
                                        <input type="radio" name="does_child_have_any_vision_problems" value="Yes"> Yes
                                    </label>
                                    <label class="radio-label" onclick="toggleComment('vision_comment', false)">
                                        <input type="radio" name="does_child_have_any_vision_problems" value="No" checked> No
                                    </label>
                                </div>
                                <div id="vision_comment" class="comment-field">
                                    <input type="text" name="date_of_last_test_and_who_performed_it" class="form-input mt-2" placeholder="Date of last test and who performed it">
                                </div>
                            </div>

                            <div class="form-group yes-no-comment">
                                <label class="form-label">Hearing Problems?</label>
                                <div class="yes-no-options">
                                    <label class="radio-label" onclick="toggleComment('hearing_comment', true)">
                                        <input type="radio" name="does_child_have_any_hearing_problems" value="Yes"> Yes
                                    </label>
                                    <label class="radio-label" onclick="toggleComment('hearing_comment', false)">
                                        <input type="radio" name="does_child_have_any_hearing_problems" value="No" checked> No
                                    </label>
                                </div>
                                <div id="hearing_comment" class="comment-field">
                                    <input type="text" name="date_of_last_hearing_test_and_who_performed_it" class="form-input mt-2" placeholder="Date of last test and who performed it">
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Physician Information</label>
                            <div class="form-grid-2">
                                <input type="text" name="name_of_childs_physician" class="form-input" placeholder="Physician Name">
                                <input type="text" name="physicians_practice_name" class="form-input" placeholder="Practice Name">
                            </div>
                            <div class="form-grid-2 mt-3">
                                <input type="text" name="physicians_address" class="form-input" placeholder="Address">
                                <input type="tel" name="physicians_phone_number" class="form-input" placeholder="Phone Number">
                            </div>
                        </div>
                    </div>

                    <!-- Behaviors of Concern -->
                    <div class="form-section-card reveal" style="transition-delay: 0.3s;">
                        <div class="form-section-title">
                            <div class="form-section-icon"><i class="fas fa-exclamation-triangle"></i></div>
                            Behaviors of Concern
                        </div>

                        <?php
                        $behaviors = [
                            ['Self-stimulatory behaviors (vocal, flapping, lining up objects)', 'is_your_child_exhibiting_self_stimulating_behaviors', 'comment_on_Childs_self_stimulating_behaviors'],
                            ['Self-injurious behaviors (head banging, eye poking, biting self)', 'is_your_child_exhibiting_self_injurious_behaviors', 'comment_on_childs_self_injurious_behaviors'],
                            ['Unsafe behaviors to self (running away, climbing)', 'is_your_child_showing_unsafe_behaviors_to_self', 'comment_on_childs_unsafe_behaviors_to_self'],
                            ['Unsafe behaviors to others (hitting, throwing objects)', 'is_your_child_showing_unsafe_behaviors_to_others', 'comment_on_childs_unsafe_behaviors_to_others'],
                            ['Ritualistic/obsessive behaviors (same clothes, one topic)', 'is_your_child_showing_ritualistic_obsessive_behaviors', 'comment_on_childs_ritualistic_obsessive_behaviors'],
                            ['Concerns with accepting no/transitions', 'is_your_child_showing_concerns_with_accepting_no_or_transitions', 'comment_on_child_showing_concerns_with_accepting_no_or_transitions']
                        ];
                        foreach($behaviors as $behavior):
                        ?>
                        <div class="form-group yes-no-comment mb-6">
                            <label class="form-label"><?php echo $behavior[0]; ?></label>
                            <div class="yes-no-options">
                                <label class="radio-label" onclick="toggleComment('<?php echo $behavior[2]; ?>_wrap', true)">
                                    <input type="radio" name="<?php echo $behavior[1]; ?>" value="Yes"> Yes
                                </label>
                                <label class="radio-label" onclick="toggleComment('<?php echo $behavior[2]; ?>_wrap', false)">
                                    <input type="radio" name="<?php echo $behavior[1]; ?>" value="No" checked> No
                                </label>
                            </div>
                            <div id="<?php echo $behavior[2]; ?>_wrap" class="comment-field">
                                <input type="text" name="<?php echo $behavior[2]; ?>" class="form-input mt-2" placeholder="If yes, please comment">
                            </div>
                        </div>
                        <?php endforeach; ?>

                        <div class="mt-8 pt-6 border-t border-gray-200">
                            <h4 class="font-bold text-navy-900 mb-4">Additional Behavior Details</h4>
                            
                            <?php
                            $behavior_details = [
                                ['Details on concerning behaviors', 'details_on_concerning_behaviors'],
                                ['How often does it happen? (Daily/Weekly/Monthly)', 'how_often_does_the_behavior_last'],
                                ['How long does it usually last?', 'how_long_does_the_behavior_usually_last'],
                                ['What kind of damage does it cause?', 'what_kind_of_damage_does_the_behavior_cause'],
                                ['What would guarantee I see the behavior?', 'what_could_you_do_that_would_guarantee_that_i_would_see_the_behavior'],
                                ['What would likely make it stop?', 'what_would_you_do_that_would_likely_make_the_behavior_stop']
                            ];
                            foreach($behavior_details as $detail):
                            ?>
                            <div class="form-group">
                                <label class="form-label"><?php echo $detail[0]; ?></label>
                                <input type="text" name="<?php echo $detail[1]; ?>" class="form-input">
                            </div>
                            <?php endforeach; ?>

                            <div class="form-group">
                                <label class="form-label">Fears or non-preferred items/activities</label>
                                <input type="text" name="list_any_fears_or_nonpreffered_items_or_activities_the_child_may_have" class="form-input">
                            </div>

                            <div class="form-group">
                                <label class="form-label">Reinforcers (motivators)</label>
                                <input type="text" name="list_any_reinforcers_the_child_has" class="form-input">
                            </div>
                        </div>
                    </div>

                    <!-- Extra-Curricular -->
                    <div class="form-section-card reveal" style="transition-delay: 0.4s;">
                        <div class="form-section-title">
                            <div class="form-section-icon"><i class="fas fa-running"></i></div>
                            Extra-Curricular Activities
                        </div>

                        <div class="checkbox-group">
                            <?php
                            $activities = [
                                'Football', 'Baseball', 'Karate', 'Basketball',
                                'Piano', 'Scouts', 'Soccer', 'Dance',
                                'Music', 'Gymnastics', 'Other'
                            ];
                            $activity_fields = [
                                'football', 'baseball', 'karate', 'basketball',
                                'piano', 'scouts', 'soccer', 'dance_type',
                                'music', 'gymnastics', 'other_sports'
                            ];
                            foreach($activities as $index => $activity):
                            ?>
                            <label class="checkbox-label">
                                <input type="checkbox" name="<?php echo $activity_fields[$index]; ?>" value="Yes">
                                <?php echo $activity; ?>
                            </label>
                            <?php endforeach; ?>
                        </div>

                        <div class="form-group mt-6">
                            <label class="form-label">Any other useful information</label>
                            <textarea name="any_other_useful_information" class="form-textarea"></textarea>
                        </div>
                    </div>

                    <!-- Related Services -->
                    <div class="form-section-card reveal" style="transition-delay: 0.5s;">
                        <div class="form-section-title">
                            <div class="form-section-icon"><i class="fas fa-hands-helping"></i></div>
                            Related Services
                        </div>

                        <div class="form-grid-2">
                            <div class="form-group">
                                <label class="form-label">Service/Therapy</label>
                                <input type="text" name="related_service_or_therapy" class="form-input">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Provider</label>
                                <input type="text" name="provider_of_related_service" class="form-input">
                            </div>
                        </div>
                        <div class="form-grid-2">
                            <div class="form-group">
                                <label class="form-label">Address</label>
                                <input type="text" name="address_of_related_service_giver" class="form-input">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Dates of Service</label>
                                <input type="text" name="dates_of_service" class="form-input" placeholder="From - To">
                            </div>
                        </div>
                        <div class="form-grid-3">
                            <div class="form-group">
                                <label class="form-label">Phone</label>
                                <input type="tel" name="phone_number_of_service" class="form-input">
                            </div>
                            <div class="form-group">
                                <label class="form-label">May we contact?</label>
                                <input type="text" name="may_we_contact_the_service" class="form-input">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Hours per week</label>
                                <input type="text" name="hours_of_taking_service_per_week" class="form-input">
                            </div>
                        </div>
                    </div>

                    <div class="form-navigation">
                        <button type="button" class="btn-nav btn-prev" onclick="prevStep(3)">
                            <i class="fas fa-arrow-left"></i> Previous
                        </button>
                        <button type="button" class="btn-nav btn-next" onclick="nextStep(3)">
                            Next Step <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </div>

                <!-- STEP 4: Consent -->
                <div class="form-step" data-step="4">
                    
                    <div class="form-section-card reveal">
                        <div class="form-section-title">
                            <div class="form-section-icon"><i class="fas fa-file-signature"></i></div>
                            Consent & Submission
                        </div>
                        
                        <div class="bg-candlelight-50 border border-candlelight-200 rounded-xl p-6 mb-8">
                            <p class="text-gray-700 leading-relaxed mb-4">
                                Inputting your name and date below indicates that you have read the information in this form and agree to be bound by its terms, and that you have received the HIPAA notice or have been offered a copy and declined.
                            </p>
                            <p class="text-gray-700 leading-relaxed font-semibold">
                                Consent by all parents/legal guardians (those with legal custody) is required.
                            </p>
                        </div>

                        <div class="form-grid-2">
                            <div class="form-group">
                                <label class="form-label">Your Name <span class="required">*</span></label>
                                <input type="text" name="name_of_form_filler" class="form-input" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Today's Date <span class="required">*</span></label>
                                <input type="date" name="date_of_filling_form" class="form-input" required>
                            </div>
                        </div>

                        <input type="hidden" name="_cc" value="uchenna@candlelightspecialneeds.org">
                        <input type="hidden" name="_template" value="box">
                    </div>

                    <div class="form-navigation">
                        <button type="button" class="btn-nav btn-prev" onclick="prevStep(4)">
                            <i class="fas fa-arrow-left"></i> Previous
                        </button>
                        <button type="submit" name="send" class="btn-nav btn-submit">
                            <i class="fas fa-paper-plane"></i> Submit Application
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>
</section>

<script>
// Form Navigation
let currentStep = 1;
const totalSteps = 4;

function updateProgress() {
    document.querySelectorAll('.progress-step').forEach((step, index) => {
        const stepNum = index + 1;
        step.classList.remove('active', 'completed');
        
        if (stepNum === currentStep) {
            step.classList.add('active');
        } else if (stepNum < currentStep) {
            step.classList.add('completed');
        }
    });
}

function showStep(step) {
    document.querySelectorAll('.form-step').forEach(s => {
        s.classList.remove('active');
    });
    document.querySelector(`.form-step[data-step="${step}"]`).classList.add('active');
    
    // Scroll to top of form
    document.querySelector('.intake-form-container').scrollIntoView({ behavior: 'smooth', block: 'start' });
}

function validateStep(step) {
    const currentStepEl = document.querySelector(`.form-step[data-step="${step}"]`);
    const requiredFields = currentStepEl.querySelectorAll('[required]');
    let isValid = true;
    
    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            isValid = false;
            field.classList.add('error');
            field.closest('.form-group')?.classList.add('has-error');
        } else {
            field.classList.remove('error');
            field.closest('.form-group')?.classList.remove('has-error');
        }
    });
    
    return isValid;
}

function nextStep(current) {
    if (!validateStep(current)) {
        // Show error notification
        const errorDiv = document.createElement('div');
        errorDiv.className = 'fixed top-4 right-4 bg-red-500 text-white px-6 py-4 rounded-lg shadow-xl z-50 animate-bounce';
        errorDiv.innerHTML = '<i class="fas fa-exclamation-circle mr-2"></i> Please fill all required fields';
        document.body.appendChild(errorDiv);
        setTimeout(() => errorDiv.remove(), 3000);
        return;
    }
    
    if (current < totalSteps) {
        currentStep = current + 1;
        updateProgress();
        showStep(currentStep);
    }
}

function prevStep(current) {
    if (current > 1) {
        currentStep = current - 1;
        updateProgress();
        showStep(currentStep);
    }
}

function toggleComment(id, show) {
    const el = document.getElementById(id);
    if (el) {
        if (show) {
            el.classList.add('show');
        } else {
            el.classList.remove('show');
            // Clear the input when hiding
            const input = el.querySelector('input, textarea');
            if (input) input.value = '';
        }
    }
}

// Real-time validation removal
document.querySelectorAll('.form-input, .form-textarea').forEach(input => {
    input.addEventListener('input', function() {
        this.classList.remove('error');
        this.closest('.form-group')?.classList.remove('has-error');
    });
});

// Reveal animations
const revealElements = document.querySelectorAll('.reveal');
const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
            revealObserver.unobserve(entry.target);
        }
    });
}, { threshold: 0.1 });

revealElements.forEach(el => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(20px)';
    el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
    revealObserver.observe(el);
});

// Prevent form submission if validation fails
document.getElementById('intake-form').addEventListener('submit', function(e) {
    if (!validateStep(currentStep)) {
        e.preventDefault();
    }
});
</script>

<?php include './includes/footer.php'; ?>