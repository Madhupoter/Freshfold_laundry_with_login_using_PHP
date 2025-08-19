<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Multi-Step Modal</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google reCAPTCHA -->
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    
    <style>
        /* PerspectiveRightIn Animation */
        @keyframes perspectiveRightIn {
            0% {
                transform: perspective(800px) rotateY(-60deg);
                opacity: 0;
            }
            100% {
                transform: perspective(800px) rotateY(0deg);
                opacity: 1;
            }
        }
        
        .perspective-right-in {
            animation: perspectiveRightIn 0.6s ease-out forwards;
        }
        
        /* Modal Styles */
        .modal-dialog {
            max-width: 400px;
            margin: 1.75rem auto;
        }
        
        .modal-content {
            border: none;
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }
        
        .modal-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px 15px 0 0;
            border: none;
        }
        
        /* Progress Steps */
        .progress-container {
            margin: 30px 0;
        }
        
        .step {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background-color: #e9ecef;
            color: transparent;
            font-weight: bold;
            position: relative;
            z-index: 1;
        }
        
        .step.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: transparent;
        }
        
        .step.completed {
            background-color: #28a745;
            color: transparent;
        }
        
        .step-connector {
            flex: 1;
            height: 2px;
            background-color: #e9ecef;
            margin: 0 10px;
        }
        
        .step-connector.active {
            background-color: #28a745;
        }
        
        /* Form Styles */
        .form-step {
            display: none;
            animation: perspectiveRightIn 0.5s ease-out;
        }
        
        .form-step.active {
            display: block;
        }
        
        .form-label {
            font-weight: 600;
            color: #495057;
            margin-bottom: 8px;
        }
        
        .form-control, .form-select {
            border-radius: 10px;
            border: 2px solid #e9ecef;
            padding: 12px 15px;
            transition: all 0.3s ease;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        
        /* Radio Button Styles */
        .radio-option {
            background: #f8f9fa;
            border: 2px solid #e9ecef;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .radio-option:hover {
            border-color: #667eea;
            background: #f0f3ff;
        }
        
        .radio-option.selected {
            border-color: #667eea;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
        }
        
        .radio-option input[type="radio"] {
            margin-right: 12px;
            transform: scale(1.2);
        }
        
        /* Date Time Selection */
        .datetime-container {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-top: 20px;
            border: 2px solid #e9ecef;
        }
        
        /* Buttons */
        .btn-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            padding: 12px 30px;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
            color: white;
        }
        
        .btn-outline-gradient {
            border: 2px solid #667eea;
            color: #667eea;
            background: transparent;
            padding: 12px 30px;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-outline-gradient:hover {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-color: transparent;
        }
        
        /* Confirmation Step */
        .confirmation-item {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
            border-left: 4px solid #667eea;
        }
        
        .confirmation-label {
            font-weight: 600;
            color: #495057;
            margin-bottom: 5px;
        }
        
        .confirmation-value {
            color: #6c757d;
        }
        
        /* Checkbox Styles */
        .form-check-input:checked {
            background-color: #667eea;
            border-color: #667eea;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .modal-dialog {
                margin: 10px;
                max-width: calc(100vw - 20px);
            }
            
            .step {
                width: 10px;
                height: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="text-center">
            <button type="button" class="btn btn-gradient btn-lg" data-bs-toggle="modal" data-bs-target="#multiStepModal">
                <i class="fas fa-plus me-2"></i>Open Multi-Step Form
            </button>
        </div>
    </div>

    <!-- Multi-Step Modal -->
    <div class="modal fade" id="multiStepModal" tabindex="-1" aria-labelledby="multiStepModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content perspective-right-in">
                <div class="modal-header">
                    <h5 class="modal-title" id="multiStepModalLabel">
                        <i class="fas fa-clipboard-list me-2"></i>Multi-Step Registration
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Progress Steps -->
                    <div class="progress-container">
                        <div class="d-flex align-items-center justify-content-center">
                            <div class="step active" id="step1"></div>
                            <div class="step-connector" id="connector1"></div>
                            <div class="step" id="step2"></div>
                            <div class="step-connector" id="connector2"></div>
                            <div class="step" id="step3"></div>
                        </div>
                        <div class="d-flex justify-content-between mt-2">
                            <small class="text-muted">Personal Info</small>
                            <small class="text-muted">Drop-out Mode</small>
                            <small class="text-muted">Confirmation</small>
                        </div>
                    </div>

                    <form id="multiStepForm">
                        <!-- Step 1: Personal Information -->
                        <div class="form-step active" id="formStep1">
                            <h4 class="mb-4 text-center">Personal Information</h4>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="fullName" class="form-label">
                                        <i class="fas fa-user me-1"></i>Full Name *
                                    </label>
                                    <input type="text" class="form-control" id="fullName" name="fullName" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="mobileNumber" class="form-label">
                                        <i class="fas fa-phone me-1"></i>Mobile Number *
                                    </label>
                                    <input type="tel" class="form-control" id="mobileNumber" name="mobileNumber" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">
                                    <i class="fas fa-envelope me-1"></i>Email Address *
                                </label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                        </div>

                        <!-- Step 2: Drop-out Mode Selection -->
                        <div class="form-step" id="formStep2">
                            <h4 class="mb-4 text-center">Drop-out Mode Selection</h4>
                            <div class="mb-4">
                                <label class="form-label">
                                    <i class="fas fa-truck me-1"></i>Please select your preferred drop-out mode:
                                </label>
                                
                                <div class="radio-option" onclick="selectDropMode('self')">
                                    <input type="radio" id="selfDrop" name="dropMode" value="self">
                                    <label for="selfDrop" class="mb-0">
                                        <strong><i class="fas fa-walking me-2"></i>Self Drop</strong>
                                        <br><small class="text-muted">You will drop off the item yourself</small>
                                    </label>
                                </div>
                                
                                <div class="radio-option" onclick="selectDropMode('pickup')">
                                    <input type="radio" id="pickupByBoy" name="dropMode" value="pickup">
                                    <label for="pickupByBoy" class="mb-0">
                                        <strong><i class="fas fa-motorcycle me-2"></i>Pickup by Delivery Boy</strong>
                                        <br><small class="text-muted">Our delivery boy will pick up from your location</small>
                                    </label>
                                </div>
                            </div>

                            <!-- Date Time Selection (Hidden by default) -->
                            <div class="datetime-container" id="dateTimeSelection" style="display: none;">
                                <h5 class="mb-3">
                                    <i class="fas fa-calendar-alt me-2"></i>Schedule Pickup
                                </h5>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="pickupDate" class="form-label">Pickup Date *</label>
                                        <input type="date" class="form-control" id="pickupDate" name="pickupDate">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="pickupTime" class="form-label">Pickup Time *</label>
                                        <select class="form-select" id="pickupTime" name="pickupTime">
                                            <option value="">Select Time</option>
                                            <option value="09:00">09:00 AM</option>
                                            <option value="10:00">10:00 AM</option>
                                            <option value="11:00">11:00 AM</option>
                                            <option value="12:00">12:00 PM</option>
                                            <option value="13:00">01:00 PM</option>
                                            <option value="14:00">02:00 PM</option>
                                            <option value="15:00">03:00 PM</option>
                                            <option value="16:00">04:00 PM</option>
                                            <option value="17:00">05:00 PM</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Step 3: Confirmation -->
                        <div class="form-step" id="formStep3">
                            <h4 class="mb-4 text-center">Confirmation</h4>
                            
                            <div id="confirmationDetails">
                                <!-- Details will be populated by JavaScript -->
                            </div>

                            <!-- Google reCAPTCHA -->
                            <div class="text-center mb-4">
                                <div class="g-recaptcha" data-sitekey="6LeIxAcTAAAAAJcZVRqyHh71UMIEGNQ_MXjiZKhI"></div>
                            </div>

                            <!-- Terms and Conditions -->
                            <div class="form-check mb-4">
                                <input class="form-check-input" type="checkbox" id="termsCheck" required>
                                <label class="form-check-label" for="termsCheck">
                                    I agree to the <a href="#" class="text-decoration-none">Terms and Conditions</a> and <a href="#" class="text-decoration-none">Privacy Policy</a>
                                </label>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-gradient" id="prevBtn" onclick="changeStep(-1)" style="display: none;">
                        <i class="fas fa-arrow-left me-2"></i>Previous
                    </button>
                    <button type="button" class="btn btn-gradient" id="nextBtn" onclick="changeStep(1)">
                        Next<i class="fas fa-arrow-right ms-2"></i>
                    </button>
                    <button type="button" class="btn btn-gradient" id="submitBtn" onclick="submitForm()" style="display: none;">
                        <i class="fas fa-check me-2"></i>Submit
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        let currentStep = 1;
        const totalSteps = 3;

        // Set minimum date to today
        document.addEventListener('DOMContentLoaded', function() {
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('pickupDate').setAttribute('min', today);
        });

        function changeStep(direction) {
            if (direction === 1 && !validateCurrentStep()) {
                return;
            }

            const currentStepElement = document.getElementById(`formStep${currentStep}`);
            const currentStepIndicator = document.getElementById(`step${currentStep}`);

            if (direction === 1 && currentStep < totalSteps) {
                currentStep++;
            } else if (direction === -1 && currentStep > 1) {
                currentStep--;
            }

            updateStepDisplay();
            if (currentStep === 3) {
                updateConfirmationDetails();
            }
        }

        function updateStepDisplay() {
            // Hide all steps
            for (let i = 1; i <= totalSteps; i++) {
                document.getElementById(`formStep${i}`).classList.remove('active');
                document.getElementById(`step${i}`).classList.remove('active', 'completed');
            }

            // Show current step
            document.getElementById(`formStep${currentStep}`).classList.add('active');
            document.getElementById(`step${currentStep}`).classList.add('active');

            // Mark completed steps
            for (let i = 1; i < currentStep; i++) {
                document.getElementById(`step${i}`).classList.add('completed');
                document.getElementById(`connector${i}`).classList.add('active');
            }

            // Update buttons
            document.getElementById('prevBtn').style.display = currentStep > 1 ? 'block' : 'none';
            document.getElementById('nextBtn').style.display = currentStep < totalSteps ? 'block' : 'none';
            document.getElementById('submitBtn').style.display = currentStep === totalSteps ? 'block' : 'none';
        }

        function validateCurrentStep() {
            let errors = [];

            if (currentStep === 1) {
                const requiredFields = [
                    { id: 'fullName', name: 'Full Name' },
                    { id: 'mobileNumber', name: 'Mobile Number' },
                    { id: 'email', name: 'Email Address' }
                ];
                
                // Check required fields
                requiredFields.forEach(field => {
                    const element = document.getElementById(field.id);
                    if (!element.value.trim()) {
                        errors.push(`• ${field.name} is required`);
                        element.classList.add('is-invalid');
                    } else {
                        element.classList.remove('is-invalid');
                    }
                });

                // Email validation
                const email = document.getElementById('email');
                if (email.value && !isValidEmail(email.value)) {
                    errors.push('• Please enter a valid email address');
                    email.classList.add('is-invalid');
                }

                // Mobile validation
                const mobile = document.getElementById('mobileNumber');
                if (mobile.value && !isValidMobile(mobile.value)) {
                    errors.push('• Please enter a valid 10-digit mobile number');
                    mobile.classList.add('is-invalid');
                }

                if (errors.length > 0) {
                    alert('Please fix the following errors:\n\n' + errors.join('\n'));
                    return false;
                }
            }

            if (currentStep === 2) {
                const dropMode = document.querySelector('input[name="dropMode"]:checked');
                if (!dropMode) {
                    errors.push('• Please select a drop-out mode');
                } else if (dropMode.value === 'pickup') {
                    const pickupDate = document.getElementById('pickupDate');
                    const pickupTime = document.getElementById('pickupTime');
                    
                    if (!pickupDate.value) {
                        errors.push('• Please select pickup date');
                        pickupDate.classList.add('is-invalid');
                    } else {
                        pickupDate.classList.remove('is-invalid');
                    }
                    
                    if (!pickupTime.value) {
                        errors.push('• Please select pickup time');
                        pickupTime.classList.add('is-invalid');
                    } else {
                        pickupTime.classList.remove('is-invalid');
                    }
                }

                if (errors.length > 0) {
                    alert('Please fix the following errors:\n\n' + errors.join('\n'));
                    return false;
                }
            }

            return true;
        }

        function isValidEmail(email) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return emailRegex.test(email);
        }

        function isValidMobile(mobile) {
            const mobileRegex = /^[0-9]{10}$/;
            return mobileRegex.test(mobile.replace(/\D/g, ''));
        }

        function selectDropMode(mode) {
            // Remove selected class from all options
            document.querySelectorAll('.radio-option').forEach(option => {
                option.classList.remove('selected');
            });

            // Add selected class to clicked option
            document.querySelector(`input[value="${mode}"]`).closest('.radio-option').classList.add('selected');
            
            // Check the radio button
            document.querySelector(`input[value="${mode}"]`).checked = true;

            // Show/hide date time selection
            const dateTimeSelection = document.getElementById('dateTimeSelection');
            if (mode === 'pickup') {
                dateTimeSelection.style.display = 'block';
                dateTimeSelection.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            } else {
                dateTimeSelection.style.display = 'none';
            }
        }

        function updateConfirmationDetails() {
            const fullName = document.getElementById('fullName').value;
            const mobile = document.getElementById('mobileNumber').value;
            const email = document.getElementById('email').value;
            const dropMode = document.querySelector('input[name="dropMode"]:checked').value;
            const pickupDate = document.getElementById('pickupDate').value;
            const pickupTime = document.getElementById('pickupTime').value;

            let confirmationHTML = `
                <div class="confirmation-item">
                    <div class="confirmation-label">Full Name</div>
                    <div class="confirmation-value">${fullName}</div>
                </div>
                <div class="confirmation-item">
                    <div class="confirmation-label">Mobile Number</div>
                    <div class="confirmation-value">${mobile}</div>
                </div>
                <div class="confirmation-item">
                    <div class="confirmation-label">Email Address</div>
                    <div class="confirmation-value">${email}</div>
                </div>
                <div class="confirmation-item">
                    <div class="confirmation-label">Drop-out Mode</div>
                    <div class="confirmation-value">${dropMode === 'self' ? 'Self Drop' : 'Pickup by Delivery Boy'}</div>
                </div>
            `;

            if (dropMode === 'pickup' && pickupDate && pickupTime) {
                const formattedDate = new Date(pickupDate).toLocaleDateString('en-US', {
                    weekday: 'long',
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                });
                
                confirmationHTML += `
                    <div class="confirmation-item">
                        <div class="confirmation-label">Pickup Date</div>
                        <div class="confirmation-value">${formattedDate}</div>
                    </div>
                    <div class="confirmation-item">
                        <div class="confirmation-label">Pickup Time</div>
                        <div class="confirmation-value">${pickupTime}</div>
                    </div>
                `;
            }

            document.getElementById('confirmationDetails').innerHTML = confirmationHTML;
        }

        function submitForm() {
            let errors = [];
            
            const termsCheck = document.getElementById('termsCheck');
            if (!termsCheck.checked) {
                errors.push('• Please accept the terms and conditions');
            }

            // Check reCAPTCHA (Note: This is a test key, replace with your actual key)
            const recaptchaResponse = grecaptcha.getResponse();
            if (!recaptchaResponse) {
                errors.push('• Please complete the reCAPTCHA verification');
            }

            if (errors.length > 0) {
                alert('Please fix the following errors:\n\n' + errors.join('\n'));
                return;
            }

            // Simulate form submission
            const submitBtn = document.getElementById('submitBtn');
            const originalText = submitBtn.innerHTML;
            
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Submitting...';
            submitBtn.disabled = true;

            setTimeout(() => {
                alert('Form submitted successfully!');
                const modal = bootstrap.Modal.getInstance(document.getElementById('multiStepModal'));
                modal.hide();
                resetForm();
            }, 2000);
        }

        function resetForm() {
            currentStep = 1;
            document.getElementById('multiStepForm').reset();
            updateStepDisplay();
            
            // Reset UI elements
            document.querySelectorAll('.radio-option').forEach(option => {
                option.classList.remove('selected');
            });
            document.getElementById('dateTimeSelection').style.display = 'none';
            document.querySelectorAll('.form-control').forEach(field => {
                field.classList.remove('is-invalid');
            });
            
            // Reset submit button
            const submitBtn = document.getElementById('submitBtn');
            submitBtn.innerHTML = '<i class="fas fa-check me-2"></i>Submit';
            submitBtn.disabled = false;
            
            // Reset reCAPTCHA
            grecaptcha.reset();
        }

        // Modal event listeners
        document.getElementById('multiStepModal').addEventListener('show.bs.modal', function (e) {
            this.querySelector('.modal-content').classList.add('perspective-right-in');
        });

        document.getElementById('multiStepModal').addEventListener('hidden.bs.modal', function (e) {
            resetForm();
        });
    </script>
</body>
</html>