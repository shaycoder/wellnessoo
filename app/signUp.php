<?php 
require_once("includes/config.php"); 
require_once("includes/classes/Account.php");
require_once("includes/classes/Constants.php"); 
require_once("includes/classes/FormSanitizer.php"); 

$account = new Account($con);

if(isset($_POST["submitButton"])) {
    $name = FormSanitizer::sanitizeFormString($_POST["name"]);
    $email = FormSanitizer::sanitizeFormEmail($_POST["email"]);
    $phone = FormSanitizer::sanitizeFormEmail($_POST["phone"]);
    $package = FormSanitizer::sanitizeFormEmail($_POST["package"]);
    $username = FormSanitizer::sanitizeFormUsername($_POST["username"]);
    $password = FormSanitizer::sanitizeFormPassword($_POST["password"]);
    $password2 = FormSanitizer::sanitizeFormPassword($_POST["password2"]);
    
    $wasSuccessful = $account->register($name, $email, $phone, $package, $username, $password, $password2);

    if($wasSuccessful) {
        $_SESSION["userLoggedIn"] = $username;
        header("Location: services.html");
    }

}

function getInputValue($name) {
    if(isset($_POST[$name])) {
        echo $_POST[$name];
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Register - Wellnessoo</title>
    <meta name="description" content="Your health is our priority, and we look forward to assisting you at Wellnessoo">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans&family=Nunito+Sans&family=Roboto&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">

    <link rel="icon" type="image/png" sizes="64x64" href="assets/images/favicon.png">

    <script src="https://kit.fontawesome.com/0febe8b076.js" crossorigin="anonymous"></script>
</head>
<body>
    <header class="site-header">
        <h1>Wellnessoo</h1>
        <nav class="site-header__nav">
            <ul>
                <li><a class="menu-element" href="index.html">Home</a></li>
                <li><a class="menu-element" href="about.html">About us</a></li>
                <li><a class="menu-element" href="services.html">Services</a></li>
                <li><a class="menu-element" href="contact.html">Contact Us</a></li>
            </ul>
        </nav>
        
        <div class="site-header__menu-icon">
            <div class="site-header__menu-icon__middle"></div>
        </div>
    </header>

    <section class="contact-section wrapper">        
        <form action="signUp.php" method="POST">
            <div class="contact wrapper-wider"> 
                <h2 data-aos="zoom-out-down" data-aos-easing="linear" data-aos-delay="300"><span class="gradColor">Join Wellnessoo | </span> Quality Healthcare to everyone</h2>
                <p data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1500"><q>Become a member today to prioritize your health and well-being.</q></p>
                <div class="contact__two-layout">
                    <div>                                  
                        <div class="contact-item">
                            <label data-aos="fade-right" data-aos-easing="linear" data-aos-duration="1500">Your Name</label>
                            <input type="text" class="contact-item__input" name="name" required>
                        </div>
                        <div class="contact-item">
                            <label data-aos="fade-right" data-aos-easing="linear" data-aos-duration="1500">Your Email</label>
                            <input type="email" class="contact-item__input" name="email" required>
                        </div>
                        <div class="contact-item">
                            <label data-aos="fade-right" data-aos-easing="linear" data-aos-duration="1500">Your Phone No.</label>
                            <input type="text" class="contact-item__input" name="phone" required>
                        </div>
                        <div class="contact-item">
                            <label data-aos="fade-right" data-aos-easing="linear" data-aos-duration="1500">Package</label>
                            <select class="contact-item__input" name="title" id="title" aria-label="Select Title">
                                <option selected value="">Select your Package</option>
                                <option value="solitaire">Solitaire</option>
                                <option value="platinum">Platinum</option>
                                <option value="gold">Gold</option>
                                <option value="silver">Silver</option>
                              </select>
                        </div>
                        <?php echo $account->getError(Constants::$usernameCharacters); ?>
                        <?php echo $account->getError(Constants::$usernameTaken); ?>
                        <div class="contact-item">
                            <label data-aos="fade-right" data-aos-easing="linear" data-aos-duration="1500">Username</label>
                            <input type="text" class="contact-item__input" name="username" required>
                        </div>
                        <?php echo $account->getError(Constants::$passwordsDoNotMatch); ?>
                        <?php echo $account->getError(Constants::$passwordNotAlphanumeric); ?>
                        <?php echo $account->getError(Constants::$passwordLength); ?>
                        <div class="contact-item">
                            <label data-aos="fade-right" data-aos-easing="linear" data-aos-duration="1500">Password</label>
                            <input type="password" class="contact-item__input" name="password" required>
                        </div>
                        <div class="contact-item">
                            <label data-aos="fade-right" data-aos-easing="linear" data-aos-duration="1500">Confirm Password</label>
                            <input type="password" class="contact-item__input" name="password2" required>
                        </div>
                        <div class="contact-item">
                            <input type="submit" name="submit" class="contact-item__btn who-btn" value="Register">
                            <small>Login to Wellnessoo now - <a href="login.html">Click here</a></small>
                        </div>
                    </div>
                    <div>
                        <img src="assets/images/doctor.webp" alt="">
                    </div>
                </div>
            </div>
        </form>
    </section> 

    <footer>
        <div class="footer wrapper">
            <div class="footer__top">
                    <h2>Wellnessoo</h2>
                    <p data-aos="fade-right">Indulge in your pursuit of well-being and satisfy your health requirements with Wellnessoo. Wellnessoo is dedicated to providing comprehensive support for a healthier, happier life.</p>
            </div>
            <div class="footer__info">
                <div>
                    <span><i class="fa-solid fa-location-dot fa-clr"></i></span>
                    <p data-aos="zoom-out-right">
                        Wellnessoo <br>
                        Business Bay, Dubai UAE
                    </p>
                </div>                

                <div>
                    <span><i class="fa-solid fa-mobile fa-clr"></i></span>
                    <p data-aos="zoom-out-left">
                        Landline: 048347465 <br>
                        Mobile: +971 54 888 3700
                    </p>
                </div>
                
                <div>
                    <span><i class="fa-solid fa-envelope fa-clr"></i></span>
                    <p data-aos="zoom-out-right">info@wellnessoo.com</p>
                </div>           
            </div>         
        </div>
        <div class="footer-text"><p>Copyright &copy; 2023. All Rights Reserved by <span class="text-bold">Wellnessoo</span></p></div>
    </footer>
</body>
</html>