<!doctype html>
<html lang="en">

<?php 
//header('location: https://'.$_SERVER["HTTP_HOST"].'');
if($_GET['signup']=="successful") { 
    // Initialize the session
session_start();
 
// Unset all of the session variables
$_SESSION = array();
 
// Destroy the session.
session_destroy();
 

?>
<head>
    <title>Successful Sign-Up - Welcome to Panic Study!</title>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Mobland - Mobile App Landing Page Template">
    <meta name="keywords" content="HTML5, bootstrap, mobile, app, landing, ios, android, responsive">

    <!-- Font -->
    <link rel="dns-prefetch" href="//fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css?family=Rubik:300,400,500" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <!-- Themify Icons -->
    <link rel="stylesheet" href="css/themify-icons.css">
    <!-- Owl carousel -->
    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <!-- Main css -->
    <link href="css/style.css" rel="stylesheet">
</head>

<body data-spy="scroll" data-target="#navbar" data-offset="30">

    <!-- Nav Menu -->

    <div class="nav-menu fixed-top">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <nav class="navbar navbar-dark navbar-expand-lg">
                        <a class="navbar-brand" href="index.html"><img src="https://github.com/rps-Panic Study/assets/img/logo/logo.png" class="img-fluid" alt="logo"></a> <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbar" aria-controls="navbar" aria-expanded="false" aria-label="Toggle navigation"> <span class="navbar-toggler-icon"></span> </button>
                        <div class="collapse navbar-collapse" id="navbar">
                            <ul class="navbar-nav ml-auto">
                                <li class="nav-item"> <a class="nav-link active" href="#home">TOP <span class="sr-only">(current)</span></a> </li>
                                <li class="nav-item"> <a class="nav-link" href="#features">FEATURES</a> </li>
                                <li class="nav-item"> <a class="nav-link" href="#pricing">RANKS</a> </li>
                                <li class="nav-item"> <a class="nav-link" href="#contact">CONTACT</a> </li>
                                <li class="nav-item"><a href="#" class="btn btn-outline-light my-3 my-sm-0 ml-lg-3">Panic Study >></a></li>
                            </ul>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </div>


    <header class="bg-gradient" id="home">
        <div class="container mt-5">
            <h1>Successful Registration</h1>
            <p class="tagline">Thanks for signing up. Welcome to Panic Study!<b style="color:lightblue; font-size: 28px;"><br>Please click the link sent to your email to verify your account.</b> </p>
            
        </div>
        <div class="img-holder mt-3"><img src="images/iphonex.png" alt="Heres a pupper for your day :)" class="img-fluid"></div>
        <br>
<br>
<br>
<br>
<br>
<br>
    </header>

    <div class="client-logos my-5">
        <div class="container text-center">

        </div>
    </div>

    <div class="section light-bg" id="features">


        <div class="container">

            <div class="section-title">
                <small>FEATURES</small>
                <h3>What did I sign up for?</h3>
            </div>


            <div class="row">
                <div class="col-12 col-lg-4">
                    <div class="card features">
                        <div class="card-body">
                            <div class="media">
                                <span class="ti-face-smile gradient-fill ti-3x mr-3"></span>
                                <div class="media-body">
                                    <h4 class="card-title">Social</h4>
                                    <p class="card-text">Command Book's social networking apps are designed to tie its users together at strictly permissible timeframes.  </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-lg-4">
                    <div class="card features">
                        <div class="card-body">
                            <div class="media">
                                <span class="ti-settings gradient-fill ti-3x mr-3"></span>
                                <div class="media-body">
                                    <h4 class="card-title">Tools</h4>
                                    <p class="card-text">Informational tools such as Bell Ninja might just save some time from your precious day and get you back on track.  </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-lg-4">
                    <div class="card features">
                        <div class="card-body">
                            <div class="media">
                                <span class="ti-lock gradient-fill ti-3x mr-3"></span>
                                <div class="media-body">
                                    <h4 class="card-title">Data</h4>
                                    <p class="card-text">We take extensive measures to secure your data. Because Panic Study's services are not essential, please don't save sensitive information.  </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>



    </div>
    <?php } else { ?>


        <head>
            <title>Panic Study - Onboarding</title>
            <!-- Required meta tags -->
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
            <meta name="description" content="Mobland - Mobile App Landing Page Template">
            <meta name="keywords" content="HTML5, bootstrap, mobile, app, landing, ios, android, responsive">
        
            <!-- Font -->
            <link rel="dns-prefetch" href="//fonts.googleapis.com">
            <link href="https://fonts.googleapis.com/css?family=Rubik:300,400,500" rel="stylesheet">
        
            <!-- Bootstrap CSS -->
            <link rel="stylesheet" href="css/bootstrap.min.css">
            <!-- Themify Icons -->
            <link rel="stylesheet" href="css/themify-icons.css">
            <!-- Owl carousel -->
            <link rel="stylesheet" href="css/owl.carousel.min.css">
            <!-- Main css -->
            <link href="css/style.css" rel="stylesheet">
        </head>
        
        <body data-spy="scroll" data-target="#navbar" data-offset="30">
        
            <!-- Nav Menu -->
        
            <div class="nav-menu fixed-top">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <nav class="navbar navbar-dark navbar-expand-lg">
                                <a class="navbar-brand" href="index.html"><img src="https://github.com/rps-Panic Study/assets/img/logo/logo.png" class="img-fluid" alt="logo"></a> <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbar" aria-controls="navbar" aria-expanded="false" aria-label="Toggle navigation"> <span class="navbar-toggler-icon"></span> </button>
                                <div class="collapse navbar-collapse" id="navbar">
                                    <ul class="navbar-nav ml-auto">
                                        <li class="nav-item"> <a class="nav-link active" href="#home">TOP <span class="sr-only">(current)</span></a> </li>
                                        <li class="nav-item"> <a class="nav-link" href="#features">FEATURES</a> </li>
                                        <li class="nav-item"> <a class="nav-link" href="#pricing">RANKS</a> </li>
                                        <li class="nav-item"> <a class="nav-link" href="https://bell.ninja/contact">CONTACT</a> </li>
                                        <li class="nav-item"><a href="#" class="btn btn-outline-light my-3 my-sm-0 ml-lg-3">Panic Study >></a></li>
                                    </ul>
                                </div>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        
        
            <header class="bg-gradient" id="home">
                <div class="container mt-5">
                    <h1>Welcome to Panic Study</h1>
                    <p class="tagline">Panic Study is a parent site for it's many projects. </p>
                </div>
                <div class="img-holder mt-3"><img src="images/iphonex.png" alt="Heres a pupper for your day :)" class="img-fluid"></div>
            </header>
        
            <div class="client-logos my-5">
                <div class="container text-center">
        
                </div>
            </div>
        
            <div class="section light-bg" id="features">
        
        
                <div class="container">
        
                    <div class="section-title">
                        <small>FEATURES</small>
                        <h3>Why should I sign up?</h3>
                    </div>
        
        
                    <div class="row">
                        <div class="col-12 col-lg-4">
                            <div class="card features">
                                <div class="card-body">
                                    <div class="media">
                                        <span class="ti-face-smile gradient-fill ti-3x mr-3"></span>
                                        <div class="media-body">
                                            <h4 class="card-title">Social</h4>
                                            <p class="card-text">Command Book's social networking apps are designed to tie its users together at strictly permissible timeframes.  </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-lg-4">
                            <div class="card features">
                                <div class="card-body">
                                    <div class="media">
                                        <span class="ti-settings gradient-fill ti-3x mr-3"></span>
                                        <div class="media-body">
                                            <h4 class="card-title">Tools</h4>
                                            <p class="card-text">Informational tools such as Bell Ninja might just save some time from your precious day and get you back on track.  </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-lg-4">
                            <div class="card features">
                                <div class="card-body">
                                    <div class="media">
                                        <span class="ti-lock gradient-fill ti-3x mr-3"></span>
                                        <div class="media-body">
                                            <h4 class="card-title">Data</h4>
                                            <p class="card-text">We take extensive measures to secure your data. As Panic Study's services are not essential, please dont save sensitive information.  </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
        
                </div>
        
        
        
            </div>

            <?php } ?>
    <!-- // end .section -->
    <!--div class="section">

        <div class="container">
            <div class="row">
                <div class="col-lg-6 offset-lg-6">
                    <div class="box-icon"><span class="ti-mobile gradient-fill ti-3x"></span></div>
                    <h2>Discover our App</h2>
                    <p class="mb-4">Lorem ipsum dolor sit amet consectetur, adipisicing elit. Obcaecati vel exercitationem eveniet vero maxime ratione </p>
                    <a href="#" class="btn btn-primary">Read more</a>
                </div>
            </div>
            <div class="perspective-phone">
                <img src="images/perspective.png" alt="perspective phone" class="img-fluid">
            </div>
        </div>

    </div>
    < // end .section -->


    <div class="section light-bg">
        <div class="container">
            <div class="section-title">
                <small>SERVICES DETAILS</small>
                <h3>Do more with a Panic Study account</h3>
            </div>

            <ul class="nav nav-tabs nav-justified" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" data-toggle="tab" href="#communication">Communication</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-toggle="tab" href="#schedule">Tools</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-toggle="tab" href="#messages">Learn</a>
                </li>
            </ul>
            <div class="tab-content">
                <div class="tab-pane fade show active" id="communication">
                    <div class="d-flex flex-column flex-lg-row">
                        <img src="images/graphic.png" alt="graphic" class="img-fluid rounded align-self-start mr-lg-5 mb-5 mb-lg-0">
                        <div>

                            <h2>Communicate with reason</h2>
                            <p class="lead">Some of Panic Study's services allows for socialization at permissible times. </p>
                            <p>By restricting several services at specific times, we hope that our applications and projects serves as a useful tool, instead of a distraction.
                            </p>
                            <p> 
                            </p>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="schedule">
                    <div class="d-flex flex-column flex-lg-row">
                        <div>
                            <h2>Tools</h2>
                            <p class="lead">Time-saving tools when you need them. </p>
                            <p>Panic Study's online services allows for time-saving convienience features to be implemented into easily accessed websites.
                            </p>
                            <p>
                            </p>
                        </div>
                        <img src="https://image.flaticon.com/icons/svg/2099/2099058.svg" style="length: 300px; height: 300px;" alt="graphic" class="img-fluid rounded align-self-start mr-lg-5 mb-5 mb-lg-0">
                    </div>
                </div>
                <div class="tab-pane fade" id="messages">
                    <div class="d-flex flex-column flex-lg-row">
                        <img src="images/graphic.png" alt="graphic" class="img-fluid rounded align-self-start mr-lg-5 mb-5 mb-lg-0">
                        <div>
                            <h2>Learn with us!</h2>
                            <p class="lead">Join Panic Study! </p>
                            <p>Panic Study is open to anyone willing to learn and program with us. Insane coding skills are never needed. A short and basic online course on any programming language will be great for project contribution. Of course, anyone is welcome to join to learn, with skills or not.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="livechat">
                    <div class="d-flex flex-column flex-lg-row">
                        <div>
                            <h2>Live chat when you needed</h2>
                            <p class="lead">Uniquely underwhelm premium outsourcing with proactive leadership skills. </p>
                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer rutrum, urna eu pellentesque pretium, nisi nisi fermentum enim, et sagittis dolor nulla vel sapien. Vestibulum sit amet mattis ante. Ut placerat dui eu nulla
                                congue tincidunt ac a nibh. Mauris accumsan pulvinar lorem placerat volutpat. Praesent quis facilisis elit. Sed condimentum neque quis ex porttitor,
                            </p>
                            <p> malesuada faucibus augue aliquet. Sed elit est, eleifend sed dapibus a, semper a eros. Vestibulum blandit vulputate pharetra. Phasellus lobortis leo a nisl euismod, eu faucibus justo sollicitudin. Mauris consectetur, tortor
                                sed tempor malesuada, sem nunc porta augue, in dictum arcu tortor id turpis. Proin aliquet vulputate aliquam.
                            </p>
                        </div>
                        <img src="images/graphic.png" alt="graphic" class="img-fluid rounded align-self-start mr-lg-5 mb-5 mb-lg-0">
                    </div>
                </div>
            </div>


        </div>
    </div>
    <!-- // end .section -->

    <!--div class="section">

        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <img src="images/dualphone.png" alt="dual phone" class="img-fluid">
                </div>
                <div class="col-md-6 d-flex align-items-center">
                    <div>
                        <div class="box-icon"><span class="ti-rocket gradient-fill ti-3x"></span></div>
                        <h2>Launch your App</h2>
                        <p class="mb-4">Lorem ipsum dolor sit amet consectetur, adipisicing elit. Obcaecati vel exercitationem eveniet vero maxime ratione </p>
                        <a href="#" class="btn btn-primary">Read more</a></div>
                </div>
            </div>

        </div>

    </div-->
    <!-- // end .section -->


    <!--div class="section light-bg">

        <div class="container">
            <div class="row">
                <div class="col-md-8 d-flex align-items-center">
                    <ul class="list-unstyled ui-steps">
                        <li class="media">
                            <div class="circle-icon mr-4">1</div>
                            <div class="media-body">
                                <h5>Create an Account</h5>
                                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer rutrum, urna eu pellentesque pretium obcaecati vel exercitationem </p>
                            </div>
                        </li>
                        <li class="media my-4">
                            <div class="circle-icon mr-4">2</div>
                            <div class="media-body">
                                <h5>Share with friends</h5>
                                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer rutrum, urna eu pellentesque pretium obcaecati vel exercitationem eveniet</p>
                            </div>
                        </li>
                        <li class="media">
                            <div class="circle-icon mr-4">3</div>
                            <div class="media-body">
                                <h5>Enjoy your life</h5>
                                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer rutrum, urna eu pellentesque pretium obcaecati vel exercitationem </p>
                            </div>
                        </li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <img src="images/iphonex.png" alt="iphone" class="img-fluid">
                </div>

            </div>

        </div>

    </div-->
    <!-- // end .section -->


    <!--div class="section">
        <div class="container">
            <div class="section-title">
                <small>TESTIMONIALS</small>
                <h3>What our Customers Says</h3>
            </div>

            <div class="testimonials owl-carousel">
                <div class="testimonials-single">
                    <img src="images/client.png" alt="client" class="client-img">
                    <blockquote class="blockquote">Uniquely streamline highly efficient scenarios and 24/7 initiatives. Conveniently embrace multifunctional ideas through proactive customer service. Distinctively conceptualize 2.0 intellectual capital via user-centric partnerships.</blockquote>
                    <h5 class="mt-4 mb-2">Crystal Gordon</h5>
                    <p class="text-primary">United States</p>
                </div>
                <div class="testimonials-single">
                    <img src="images/client.png" alt="client" class="client-img">
                    <blockquote class="blockquote">Uniquely streamline highly efficient scenarios and 24/7 initiatives. Conveniently embrace multifunctional ideas through proactive customer service. Distinctively conceptualize 2.0 intellectual capital via user-centric partnerships.</blockquote>
                    <h5 class="mt-4 mb-2">Crystal Gordon</h5>
                    <p class="text-primary">United States</p>
                </div>
                <div class="testimonials-single">
                    <img src="images/client.png" alt="client" class="client-img">
                    <blockquote class="blockquote">Uniquely streamline highly efficient scenarios and 24/7 initiatives. Conveniently embrace multifunctional ideas through proactive customer service. Distinctively conceptualize 2.0 intellectual capital via user-centric partnerships.</blockquote>
                    <h5 class="mt-4 mb-2">Crystal Gordon</h5>
                    <p class="text-primary">United States</p>
                </div>
            </div>

        </div>

    </div-->
    <!-- // end .section -->


    <!--div class="section light-bg" id="gallery">
        <div class="container">
            <div class="section-title">
                <small>GALLERY</small>
                <h3>App Screenshots</h3>
            </div>

            <div class="img-gallery owl-carousel owl-theme">
                <img src="images/screen1.jpg" alt="image">
                <img src="images/screen2.jpg" alt="image">
                <img src="images/screen3.jpg" alt="image">
                <img src="images/screen1.jpg" alt="image">
            </div>

        </div>

    </div-->
    <!-- // end .section -->





    <div class="section" id="pricing">
        <div class="container">
            <div class="section-title">
                <small>RANKS</small>
                <h3>- All ranks are free -  </h3>
            </div>

            <div class="card-deck">
                <div class="card pricing">
                    <div class="card-head">
                        <small class="text-primary">INCLUDED</small>
                        <span class="price">Member<sub></sub></span>
                    </div>
                    <ul class="list-group list-group-flush">
                        <div class="list-group-item">Access to Panic Study</div>
                        <div class="list-group-item">Acess to socialization features</div>
                        <div class="list-group-item">Priority Support</div>
                        <div class="list-group-item"><del>Access to early projects</del></div>
                        <div class="list-group-item"><del>Access to chat commands</del></div>
                    </ul>
                    <div class="card-body">
                        <?php if($_GET['signup']=='successful') { ?>
                        <a href="#" class="btn btn-primary btn-lg btn-block" style="opacity: 0.5;" disabled>Already Member</a>
                        <?php } else { ?>
                        <a href="https://bell.ninja/register" class="btn btn-primary btn-lg btn-block">Sign Up Today</a>
                        <?php } ?>
                    </div>
                </div>
                <div class="card pricing popular">
                    <div class="card-head">
                        <small class="text-primary">DISABLE ADBLOCK</small>
                        <span class="price">Supporter<sub></sub></span>
                    </div>
                    <ul class="list-group list-group-flush">
                        <div class="list-group-item">Access to chat commands</div>
                        <div class="list-group-item">Access to early projects</div>
                        <div class="list-group-item">Priority Support</div>
                        <div class="list-group-item">Profile tags</div>
                        <div class="list-group-item">
                        <br>
                        </div>
                        <!--div class="list-group-item"></div-->
                    </ul>
                    <div class="card-body">
                        <a href="https://github.com/rps-Panic Study/adblock?intention=supporter" class="btn btn-primary btn-lg btn-block" target="blank">Help me get this</a>
                    </div>
                </div>
                <div class="card pricing">
                    <div class="card-head">
                        <small class="text-primary">STAY ACTIVE FOR ONE YEAR</small>
                        <span class="price">PRO<sub></sub></span>
                    </div>
                    <ul class="list-group list-group-flush">
                        <div class="list-group-item">A Special Nametag</div>
                        <div class="list-group-item">One monthly giveaway **</div>
                        <div class="list-group-item">Everything from supporter</div>
                        <div class="list-group-item"></div>
                        <div class="list-group-item"></div>
                        <div class="list-group-item">
                        <br>
                        <br>
                        </div>
                    </ul>
                    <div class="card-body">
                        <a href="https://github.com/rps-Panic Study/r/anks?intention=pro" class="btn btn-primary btn-lg btn-block" target="_blank">Help me get this</a>
                    </div>
                </div>
            </div>
            <!-- // end .pricing -->


        </div>

    </div>
    <!-- // end .section -->


    <!--div class="section pt-0">
        <div class="container">
            <div class="section-title">
                <small>FAQ</small>
                <h3>Frequently Asked Questions</h3>
            </div>

            <div class="row pt-4">
                <div class="col-md-6">
                    <h4 class="mb-3">Can I try before I buy?</h4>
                    <p class="light-font mb-5">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer rutrum, urna eu pellentesque pretium, nisi nisi fermentum enim, et sagittis dolor nulla vel sapien. Vestibulum sit amet mattis ante. </p>
                    <h4 class="mb-3">What payment methods do you accept?</h4>
                    <p class="light-font mb-5">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer rutrum, urna eu pellentesque pretium, nisi nisi fermentum enim, et sagittis dolor nulla vel sapien. Vestibulum sit amet mattis ante. </p>

                </div>
                <div class="col-md-6">
                    <h4 class="mb-3">Can I change my plan later?</h4>
                    <p class="light-font mb-5">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer rutrum, urna eu pellentesque pretium, nisi nisi fermentum enim, et sagittis dolor nulla vel sapien. Vestibulum sit amet mattis ante. </p>
                    <h4 class="mb-3">Do you have a contract?</h4>
                    <p class="light-font mb-5">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer rutrum, urna eu pellentesque pretium, nisi nisi fermentum enim, et sagittis dolor nulla vel sapien. Vestibulum sit amet mattis ante. </p>

                </div>
            </div>
        </div>

    </div-->
    <!-- // end .section -->



    <!--div class="section bg-gradient">
        <div class="container">
            <div class="call-to-action">

                <div class="box-icon"><span class="ti-mobile gradient-fill ti-3x"></span></div>
                <h2>Download Anywhere</h2>
                <p class="tagline">Available for all major mobile and desktop platforms. Rapidiously visualize optimal ROI rather than enterprise-wide methods of empowerment. </p>
                <div class="my-4">

                    <a href="#" class="btn btn-light"><img src="images/appleicon.png" alt="icon"> App Store</a>
                    <a href="#" class="btn btn-light"><img src="images/playicon.png" alt="icon"> Google play</a>
                </div>
                <p class="text-primary"><small><i>*Works on iOS 10.0.5+, Android Kitkat and above. </i></small></p>
            </div>
        </div>

    </div-->
    <!-- // end .section -->

    <div class="light-bg py-5" id="contact">
        <div class="container">
            <div class="row">
                **One free monthly giveaway entry worth upwards of 100 coins. While supplies last.
                <div class="col-lg-6 text-center text-lg-left">
                <br>
                <br>
                    <p class="mb-2"> <span class="ti-location-pin mr-2"></span> School</p>
                    <div class=" d-block d-sm-inline-block">
                        <p class="mb-2">
                            <span class="ti-email mr-2"></span> <a class="mr-4" href="mailto:jack@bell.ninja">jack@bell.ninja</a>
                        </p>
                    </div>
                    <!--div class="d-block d-sm-inline-block">
                        <p class="mb-0">
                            <span class="ti-headphone-alt mr-2"></span> <a href="tel:51836362800">518-3636-2800</a>
                        </p>
                    </div-->

                </div>
                <!--div class="col-lg-6">
                    <div class="social-icons">
                        <a href="#"><span class="ti-facebook"></span></a>
                        <a href="#"><span class="ti-twitter-alt"></span></a>
                        <a href="#"><span class="ti-instagram"></span></a>
                    </div>
                </div-->
            </div>

        </div>

    </div>
    <!-- // end .section -->
    <footer class="my-5 text-center">
        <p class="mb-2"><small>COPYRIGHT © 2020. ALL RIGHTS RESERVED. Panic Study</small></p>
                            
        <small>
            <a href="https://github.com/rps-Panic Study/terms" class="m-2">TERMS</a>
            <a href="https://github.com/rps-Panic Study/privacy" class="m-2">PRIVACY</a>
        </small>
    </footer>

    <!-- jQuery and Bootstrap -->
    <script src="js/jquery-3.2.1.min.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
    <!-- Plugins JS -->
    <script src="js/owl.carousel.min.js"></script>
    <!-- Custom JS -->
    <script src="js/script.js"></script>

</body>

</html>
