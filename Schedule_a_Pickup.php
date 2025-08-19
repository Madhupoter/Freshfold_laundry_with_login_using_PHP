<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Premium Laundry Services at affordable price</title>

    <meta property="og:title" content=" Premium Laundry Services at affordable price " />
    <link rel="canonical" href="http://freshfold.co.in/" />
    <meta name="description" content="Fresh Fold - Making Your 'Let's Get Dressed' Effortless">
    <meta name="author" content="Fresh Fold Premium Laundry ">
    <meta property="og:image" content="http://freshfold.co.in/Assets/Images/icon.webp">
    <meta property="og:url" content="http://freshfold.co.in/">
    <meta property="og:description" content="Fresh Fold - Making Your 'Let's Get Dressed' Effortless">
    <link href="Assets/Images/icon.webp" rel="icon">
    <link href="Assets/Images/icon.webp" rel="apple-touch-icon">
    <link rel="stylesheet" href="Assets/CSS/Bootstrap.css">
    <link rel="stylesheet" href="Assets/CSS/Menu.css">
    <link rel="stylesheet" href="Assets/CSS/style.css">
    <link rel="stylesheet" href="Assets/CSS/modal.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />

    <script>
    // Enhanced cookie setting for ModSecurity
    document.cookie = "humans_21909=1; path=/; SameSite=Lax; Secure";
</script>
    <script src="Assets/JS/pickup.js"></script>
</head>

<body>
 


    <?php include 'header.php'; ?>



    <div class="container multistep_model" id="laundryModal">
        <div class="row">
            <div class="col-lg-12">
                <div class="modal-header">
                    <h5 class="modal-title" id="laundryModalLabel"><i class="bi bi-box-seam"></i> Schedule Your Laundry Pickup </h5>
                    <!-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> -->
                </div>
                <form action="process_booking.php" method="POST" id="laundryForm">
                    <input type="hidden" name="csrf_token" value="<?php echo bin2hex(random_bytes(32)); ?>">
                    <div class="modal-body">
                        <div class="progress">
                            <div class="progress-bar" id="progressBar" role="progressbar" style="width: 33%;"
                                aria-valuenow="33" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>

                        <div id="step1" class="step-content active">
                            <div class="row ">
                                <div class="col-lg-6 mb-3 form-group"><label for="name"><i class="fas fa-user me-1"></i>  Full Name</label><input type="text" pattern="[A-Za-z\s]+" class="form-control" name="name" id="name" required>  </div>
                                <div class="col-lg-6 mb-3 form-group"><label for="email"><i class="fas fa-envelope me-1"></i>Email address</label> <input type="email" class="form-control" name="email" id="email" required> </div>
                                <div class="col-lg-6 mb-3 form-group"><label for="phone"><i class="fas fa-phone me-1"></i>  Phone Number</label> <input type="tel" pattern="[0-9]{10,15}" class="form-control" name="phone" id="phone" required> </div>
                                <div class="col-lg-6 mb-3 form-group"><label for="address"><i class="fa-solid fa-map-pin me-1"></i> Full  Address</label><textarea class="form-control" name="address" id="address" rows="3"  required></textarea></div>
                            </div>
                        </div>

                        <div id="step2" class="step-content">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group input-group-wrapper"
                                        onclick="document.getElementById('pickupDate').showPicker()">
                                        <label for="pickupDate">Pickup Date</label>
                                        <input type="date" class="form-control" name="pickupDate" id="pickupDate" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group input-group-wrapper"
                                        onclick="document.getElementById('pickupTime').focus()">
                                        <label for="pickupTime">Pickup Time</label>
                                        <select class="form-select" name="pickupTime" id="pickupTime" required>
                                            <option selected disabled value="">Choose a time...</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="service-tabs">
                                <ul class="nav nav-tabs" id="serviceTab" role="tablist"></ul>
                                <div class="tab-content" id="serviceTabContent"
                                    style="border: 1px solid #dee2e6; border-top: none; padding: 1.5rem; border-radius: 0 0 0.25rem 0.25rem;">
                                </div>
                            </div>
                            <h4 class="mt-4 text-end">Estimated Total: ₹<span id="totalPrice">0.00</span>
                            </h4>
                        </div>

                        <div id="step3" class="step-content">
                            <div id="summary" class="summary-card"></div>
                            <div class="my-3 form-check"><input type="checkbox" class="form-check-input" id="terms"
                                    required><label class="form-check-label" for="terms">I accept
                                    the <a href="#">Terms &
                                        Conditions</a></label></div>
                            <div class="d-flex ">
                            <div class="g-recaptcha" data-sitekey="6LcfoakrAAAAAGvUWb6PYcLsdH7AaY_th2GEA8qS"></div>
                        </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" id="prevBtn" style="display: none;"> <i
                                class="fas fa-arrow-left me-2"></i> Previous</button>
                        <button type="button" class="btn btn-primary" id="nextBtn">Next <i
                                class="fas fa-arrow-right ms-2"></i></button>
                        <button type="button" class="btn btn-success" id="submitBtn" style="display: none;"><i
                                class="bi bi-check-lg"></i> Confirm &
                            Schedule</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <?php include 'footer.php'; ?>


    <!-- Bootstrap JS and reCAPTCHA -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="Assets/JS/bootstrap.bundle.min.js"></script>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <script src="Assets/JS/Script.js" async defer></script>




</body>

</html>