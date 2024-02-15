<?php
include 'header.php';
?>
<section class="breadcrumb_area">
    <div class="breadcrumb_top">
        <div class="container">
            <h2>Contact Us</h2>
        </div>
    </div>
    <div class="breadcrumb_bottom">
        <div class="container">
            <ul class="nav">
                <li><a href="index.php">Home</a></li>
                <li class="active"><a href="contactus.php">Contact Us </a></li>
            </ul>
        </div>
    </div>
</section>
<!--================End Breadcrumb Area =================-->

<!--================Get Touch Area =================-->
<section class="get_touch_form_area contact_page p_100">
    <div class="container">
        <h2 class="single_title">Get in touch with us</h2>
        <div class="row">
            <div class="col-lg-7">
                <form class="row call_back_form" action="#" method="post" id="contactForm" novalidate="novalidate">
                    <div class="form-group col-lg-6">
                        <input type="text" class="form-control" id="name" name="name" placeholder="Username">
                    </div>
                    <div class="form-group col-lg-6">
                        <input type="email" class="form-control" id="email" name="email" placeholder="Email address">
                    </div>
                    <div class="form-group col-md-6">
                        <input type="text" class="form-control" id="number" name="number" placeholder="Phone">
                    </div>
                    <div class="form-group col-md-6">
                        <input type="text" class="form-control" id="company" name="company" placeholder="Company">
                    </div>
                    <div class="form-group col-md-12">
                        <select class="discuss">
                            <option value="1">Subject</option>
                            <option value="2">Subject 02</option>
                            <option value="3">Subject 03</option>
                        </select>
                    </div>
                    <div class="form-group col-md-12">
                        <textarea class="form-control" name="message" id="message" rows="1" placeholder="Message"></textarea>
                    </div>
                    <div class="form-group col-md-4">
                        <button type="submit" value="submit" class="btn submit_btn form-control">Submit Now</button>
                    </div>
                </form>
            </div>
            <div class="col-lg-5">
                <div class="address_area">
                    <address class="address_text">
                        <p class="add">Regd Office:</p>
                        <p>"Shakun", 87, Toshniwal Layout, Murtizapur Road, Akola - 444004</p>
                        <p class="tel">Phone: <a href="tel:9403000998"> +91 - 9403000998</a></p>
                        <p class="tel">email: <a href="mailto:himanshu@growthcompliance.com ">himanshu@growthcompliance.com </a></p>
                    </address>
                 
                </div>
            </div>
        </div>
    </div>
</section>


<?php
include 'footer.php';
?>