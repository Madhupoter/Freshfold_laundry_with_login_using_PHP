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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />


</head>

<body>




    <div id="preloader">
        <div class="bubbles">
            <span></span>
            <span></span>
            <span></span>
        </div>
        <p class="loading-text">Washing Up...</p>
    </div>



    <?php include 'header.php'; ?>

    <section class="banner">
        <div class="container py-5">
            <div class="row align-items-end justify-content-center">

                <div class="col-lg-8">
                    <div class="hero-section">
                        <div class="hero-overlay">


                            <div>
                                <h1 class="hero-title">Leave the Laundry to Us <br> <span>We Bring Back the
                                        Freshness</span> </h1>
                                <p class="hero-subtitle">Enjoy premium laundry care at your doorstep. <br>
                                    At <strong>Fresh Fold</strong> , we blend technology, hygiene and
                                    a touch of luxury <br> to bring your clothes back cleaner, fresher, and perfectly
                                    folded.
                                </p>
                                <a href="About_Us.php" class="btn-animated">Know More <i class="fas fa-arrow-right arrow-icon"></i>
                                </a>
                            </div>

                        </div>
                        <div class="d-block d-md-none">
                            <img src="Assets/Images/Girl_smelling_clothes_mob.webp" alt="" class="img-fluid">
                        </div>
                        <div class="feature-section">
                            <div class="grid-container">
                                <div class="grid-item">
                                    <div class="icon">
                                        <i class="fa-solid fa-indian-rupee-sign"></i>
                                    </div>
                                    <h3 class="fatitle">Affordable Pricing</h3>
                                </div>

                                <div class="grid-item">
                                    <div class="icon">
                                        <i class="fas fa-home"></i>
                                    </div>
                                    <h3 class="fatitle">Doorstep Service</h3>
                                </div>

                                <div class="grid-item">
                                    <div class="icon">
                                        <i class="fas fa-headset"></i>
                                    </div>
                                    <h3 class="fatitle">24×7 Support</h3>
                                </div>
                            </div>
                        </div>
                    </div>


                </div>

                <div class="col-lg-4">
                     
                </div>

            </div>
        </div>
    </section>


    <?php include 'services.php'; ?>

    <?php include 'Franchise.php'; ?>
    <?php include 'faq.php'; ?>
    <?php include 'about.php'; ?>
    <?php include 'footer.php'; ?>

    <!-- Bootstrap JS and reCAPTCHA -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="Assets/JS/bootstrap.bundle.min.js"></script>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <script src="Assets/JS/Script.js" async defer></script>



    <script>
        document.addEventListener("DOMContentLoaded", function () {
            var myModal = new bootstrap.Modal(document.getElementById('imageModal'), {
                keyboard: false
            });
            myModal.show();
        });
    </script>



</body>

</html>