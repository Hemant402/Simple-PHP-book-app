<!DOCTYPE html>
<html>
<head>
	<title>A4U Note | Home</title>
	<?php include 'style.php' ?>
	<?php include 'links.php' ?>
</head>
<body>
	<section id="header">
		<div class="container">
			<img src="image/logo1.png" class="logo">
			<div class="header-text">
				<h1>We are providing a best <br>quality notes to the student</h1>
				<span class="square" style="height: 12px;width: 12px;display: inline-block;background: #f67c92;
margin: 10px 0;"></span>
				<p class="para">since 2015 to know we are providing maintain notes <br>and text books to the student who are unable to read.</p>
				<button type="button" class="btn btn-outline-primary" style="padding: 8px 20px;">Read more</button>
				<div class="line">
					<span class="line-1" style="height: 12px;width: 12px;display: inline-block;background: #f67c92;margin-top: 15px;"></span><br>
					<span class="line-2" style="height: 1px;width: 80px;display: inline-block;background: #f67c92;margin: 0;"></span><br>
					<span class="line-2" style="height: 1px;width: 60px;display: inline-block;background: #f67c92;margin: 0;"></span>
				</div>
			</div>
		</div>
	</section>

	<nav id="sidenav">
		<ul>
			<li class="active"><a href="#"><i class="fa fa-home"></i>Home</a></li>
			<li><a href="#">Programme</a></li>
			<li><a href="#">Syllabus</a></li>
			<li><a href="#">Services</a></li>
			<li><a href="#">Contact Us</a></li>
		</ul>
	</nav>
<img src="image/menu.png" id="menubtn" style="float: right;"> 
<script>
var menubtn = document.getElementById("menubtn");
var sidenav = document.getElementById("sidenav");

sidenav.style.top = "-300px";
menubtn.onclick = function(){
if(sidenav.style.top == "-300px"){
    sidenav.style.top = "0";
}
else{
	sidenav.style.top = "-300px"
}
}
</script>

<hr class="my-4">
<!--Tranding notice--->
<div class="page-wrapper">
<div class="post-slider">
	<h1 class="slider-title" style="text-align: center;">Trending Posts</h1>
	<i class="#"></i>
	<i class="#"></i>

	<div class="post-wrapper">
		<div class="post">
			<img src="img/trending/google1.jpg" class="slider-image" alt="">
			<div class="post-info">
				<h4><a href="trending.html">Google won't reopen offices till July 2021</a></h4>
				<p><i class="material-icons" style="font-size: 20px;">&#xe916;</i>Jul 23, 2020</p>
			</div>
		</div>
		<div class="post">
			<img src="img/trending/tiktok3.jpg" class="slider-image" alt="">
			<div class="post-info">
				<h4><a href="#">Is America also going to ban a tiktok.</a></h4>
				<p><i class="material-icons" style="font-size: 20px;">&#xe916;</i>Aug 1, 2020</p>
			</div>
		</div>
		<div class="post">
			<img src="img/trending/VPN1.jpg" class="slider-image" alt="">
			<div class="post-info">
				<h4><a href="#">Best VPN service in the year 2020.</a></h4>
				<p><i class="material-icons" style="font-size: 20px;">&#xe916;</i>Mar 8, 2020</p>
			</div>
		</div>
		<div class="post">
			<img src="img/trending/twitter2.jpg" class="slider-image" alt="">
			<div class="post-info">
				<h4><a href="#">Twitter says massive hack in this month</a></h4>
				<p><i class="material-icons" style="font-size: 20px;">&#xe916;</i>Mar 8, 2020</p>
			</div>
		</div>
		<div class="post">
			<img src="img/trending/huawei.jpg" class="slider-image" alt="">
			<div class="post-info">
				<h4><a href="#">Is Huawei becomes the world's No.1 phone maker.</a></h4>
				<p><i class="material-icons" style="font-size: 20px;">&#xe916;</i>Mar 8, 2020</p>
			</div>
		</div>
	</div>
</div>
</div>
<hr class="my-4">
<!--Recent Post-->
<div class="homeWrap">
		<div class="container">
            <div class="row">
                <div class="col-md-9" style="border: none;">
                    <h6><span>Recent Posts</span></h6>
                    <div class="shadow p-3 mb-5 bg-white rounded">
                    <div class="card mb-3" style="max-width: 950px;border: none;">
                        <div class="container-fluid" id="home-articles">
                            <div class="row no-gutters">
    <div class="col-md-4 col-sm-4 col-xs-12">
        <figure>
            <a href="#"><img src="img/article/lg2.jpg"></a>
        </figure>
    </div>
    <div class="col-md-8 col-sm-8 col-xs-12">
        <h3><a href="article1.html">LG’s philosophy revolves around people, sincerity, and sticking to the fundamentals.</a></h3>
        <p> LG Electronics has unveiled many new products, applied new technologies in the form of mobile devices and digital TVs in the 21st century and continues to reinforce its status as a global company.</p>
        <p class="card-text"><small class="text-muted">10th June 2020</small></p>
    </div>
</div>

<div class="row">
    <div class="col-md-4 col-sm-4 col-xs-12">
        <figure>
            <a href="#"><img src="img/article/ford2.jpg"></a>
        </figure>
    </div>
    <div class="col-md-8 col-sm-8 col-xs-12">
        <h3><a href="article2.html">Ford is touting the new F-150 encased high-strength steel frame, with an aluminum-alloy</a></h3>
        <p>When the new Ford F-150 was unveiled in 2015, it was the world's first aluminum pickup truck, an innovation that General Motors and Ram still haven't caught up with which Combined with a pair of twin-turbocharged V-6 engines, Ford's perennial.</p>
        <p class="card-text"><small class="text-muted">10th June 2020</small></p>
    </div>
</div>

<div class="row">
    <div class="col-md-4 col-sm-4 col-xs-12">
        <figure>
            <a href="#"><img src="img/article/ferrari2.jpg"></a>
        </figure>
    </div>
    <div class="col-md-8 col-sm-8 col-xs-12">
        <h3><a href="article3.html">Do you know about Ferrari Daytona 365GTB/4 vehicle.</a></h3>
        <p> The Ferrari Daytona, officially designated the Ferrari 365 GTB/4, is a two-seat grand tourer produced by Ferrari from 1968 to 1973. It was introduced at the Paris Auto Salon in 1968 to replace the 275 GTB/4</p>
        <p class="card-text"><small class="text-muted">10th June 2020</small></p>
    </div>
</div>

<div class="row">
    <div class="col-md-4 col-sm-4 col-xs-12">
        <figure>
            <a href="#"><img src="img/article/kia1.jpg"></a>
        </figure>
    </div>
    <div class="col-md-8 col-sm-8 col-xs-12">
        <h3><a href="article4.html">Introduction of the Kia Motors of South-korea</a></h3>
        <p> According to Kia Motors, the name “Kia” derives from the Sino-Korean words ki (“to come out”) and a (which stands for Asia), it is roughly translated as “arise or come up out of Asia” or “rising out of Asia”.</p>
        <p class="card-text"><small class="text-muted">10th June 2020</small></p>
    </div>
</div>

<div class="row">
    <div class="col-md-4 col-sm-4 col-xs-12">
        <figure>
            <a href="#"><img src="img/article/tesla1.jpg"></a>
        </figure>
    </div>
    <div class="col-md-8 col-sm-8 col-xs-12">
        <h3><a href="#">Telsa goal is accelerate the world's with an sustainable energy.</a></h3>
        <p> Today, Tesla builds not only all-electric vehicles but also infinitely scalable clean energy generation and storage products. Tesla believes the faster the world stops relying on fossil fuels and moves towards a zero-emission future, the better.</p>
        <p class="card-text"><small class="text-muted">10th June 2020</small></p>
    </div>
</div>

<div class="row">
    <div class="col-md-4 col-sm-4 col-xs-12">
        <figure>
            <a href="#"><img src="img/article/5G.jpg"></a>
        </figure>
    </div>
    <div class="col-md-8 col-sm-8 col-xs-12">
        <h3><a href="#">5th Generation mobile network in the world</a></h3>
        <p> 5G wireless technology is meant to deliver higher multi-Gbps peak data speeds, ultra low latency, more reliability, massive network capacity, increased availability, and a more uniform user experience to more users.</p>
        <p class="card-text"><small class="text-muted">10th June 2020</small></p>
    </div>
</div>

<div class="row">
    <div class="col-md-4 col-sm-4 col-xs-12">
        <figure>
            <a href="#"><img src="img/article/patha1.jpg"></a>
        </figure>
    </div>
    <div class="col-md-8 col-sm-8 col-xs-12">
        <h3><a href="#">Is Pathao providing better services to the customer?</a></h3>
        <p>It has established itself well in the Nepali market and is also highly trusted by its users. The number of people using its services has been ever-growing. With such goodwill and popularity gained it was inevitable that they would introduce their ever so popular Pathao Food and Pathao Car services</p>
        <p class="card-text"><small class="text-muted">10th June 2020</small></p>
    </div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
<!--- Fixed background -->
<figure>
	<div class="fixed-wrap">
		<div id="fixed">
		</div>
	</div>
</figure>
<hr class="my-4">
<!--- Two Column Section -->
<div class="container-fluid padding">
<div class="row padding">
	<div class="col-lg-6">
		<h2>Our Philosophy</h2>
		<p style="text-align: justify;">Nowadays large number of internet user looking for product information before they make major purchase and the main focus of this website is to improve your experiences and to provide personalized service to you.</p>
		<p style="text-align: justify;">The main aim of this website is to make people aware about the prize, comparison, prons & crons of the smartphone's & Gadgets before they purchase and help them to make best decision in the shortest time period. So, that many people doesn't get dissopointed after purchase smartphones.</p>
		<br>
	</div>
	<div class="col-lg-6">
		<img src="image/bulb2.png" class="img-fluid">
	</div>
</div>
</div>
<!--- Footer -->
<footer>
<div class="container-fluid padding">
<div class="row text-center">
	<div class="col-md-4">
		<img src="image/logo1.png">
		<hr class="light">
		<h5>About Us</h5>
		<p>We are extremely providing reviews, latest articles and price tag of available products or gadgets in nepali market. People should be aware of buying their products with known features. Customer's always aware of buying good products neither the bad ones.</p>
<!--Social-icons-->
<div class="social_icons">
	<a href=""><img src="image/facebook.png"></a>
	<a href=""><img src="image/instagram.png"></a>
	<a href=""><img src="image/twitter.png"></a>
	<a href=""><img src="image/linkedin.png"></a>
</div>
	</div>
	<div class="col-md-4">
		<hr class="light">
		<h5>Address</h5>
		<hr class="light">
	<div class="place">
		<span class="fas fa-map-marker-alt" style="margin: 3px 10px;"></span>
		<span class="text" style="margin: 3px 10px;display: block;">Butwal, Rupandehi.</span>
	</div>
	<div class="phone">
		<span class="fas fa-phone" style="margin: 0px 5px;"></span>
		<span class="text" style="margin: 3px 10px;display: block;">9821497987</span>
	</div>
	<div class="email">
		<span class="fas fa-envelope" style="margin: 3px 10px;"></span>
		<span class="text" style="margin: 3px 10px;display: block;">notea4u448@gmail.com</span>
	</div>
	</div>
	<div class="col-md-4">
        <hr class="light">
        <h5>Designed By:</h5>
        <p>bcagroup</p>
        <hr class="light">
        <div class="content">
            <form action="#">
              <div class="email">
                <div class="text">Email *</div>
<input type="email" required>
              </div>
<div class="msg">
                <div class="text">Message *</div>
<textarea id=".msgForm" rows="2" cols="25" required></textarea><br>
<div class="btn">
<button type="submit">Send</button>
              </div>
          </div>
          </form>
      </div>
      </div>
      <div class="col-12">
        <hr class="light-100">
        <h5>Copyright&copy; A4U Note.com.np</h5>
      </div>  
</div>
</div>
</footer>


<!--slick carousel-->
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
<?php include 'javascript/script.php'?>
</body>
</html>
