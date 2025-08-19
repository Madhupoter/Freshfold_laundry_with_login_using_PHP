<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0">
    <meta property="og:title" content=" Premium Laundry Services at affordable price " />
    <link rel="canonical" href="http://freshfold.co.in/" />
    <meta name="description" content="Fresh Fold - Making Your 'Let's Get Dressed' Effortless">
    <meta name="author" content="Fresh Fold Premium Laundry ">
    <meta property="og:image" content="http://freshfold.co.in/Assets/Images/icon.webp">
    <meta property="og:url" content="http://freshfold.co.in/">
    <meta property="og:description" content="Fresh Fold - Making Your 'Let's Get Dressed' Effortless">
    <link href="Assets/Images/icon.webp" rel="icon">
    <link href="Assets/Images/icon.webp" rel="apple-touch-icon">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
    <link rel="stylesheet" href="Assets/CSS/Bootstrap.css">
    <link rel="stylesheet" href="Assets/CSS/Menu.css">
    <link rel="stylesheet" href="Assets/CSS/style.css">
 
 

 

    <style>
        .error-container {
            min-height: 80vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 2rem;
        }

        .error-heading {
            color: #07637b;
            font-size: 8rem;
            font-weight: bold;
            margin-bottom: 1rem;
        }

        .error-message {
            font-size: 2.5rem;
            color: #2c2d37;
            font-weight: 600;
            margin-bottom: 2rem;
        }

        .home-button {
            background-color: #ff5722;
            color: white;
            padding: 1rem 2rem;
            border: none;
            border-radius: 5px;
            font-size: 1.2rem;
            text-decoration: none;
            transition: background-color 0.3s;
        }

        .home-button:hover {
            background-color: #07637b;
            color: white;
        }

        .error-icon {
            font-size: 5rem;
            color: #07637b;
            margin-bottom: 2rem;
        }
    </style>


</head>

<body>

    <div class="sub-banner">
        <?php  include 'header.php' ?>
    </div>
    
 
    <section>
        <!-- 404 Error Content -->
        <div class="container">
            <div class="error-container">
                <i class="fas fa-home error-icon"></i>
                <!-- <h1 class="error-heading">404</h1> -->
                <p class="error-message"> The page you’re looking for can’t be found. </p>
                <a href="./" class="home-button">
                    <i class="fas fa-arrow-left"></i> Back to Home
                </a>
            </div>
        </div>
    </section>
 
 
    <?php include 'footer.php' ?>


    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="Assets/JS/Bootstrap.js"></script>
    <script src="Assets/JS/Custom.js"></script>
    <script src="Assets/JS/slick.min.js"></script> 
  
</body>

</html>