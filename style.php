<!DOCTYPE html>
<html>
<head>
	<title></title>
	<style type="text/css">
	@import url('https://fonts.googleapis.com/css?family=Poppins:400,500,700');
	*{
			margin: 0;
			padding: 0;
			font-family: 'Poppins', sans-serif;
		}
		#header{
			height: 100vh;
			background-image: url('image/background.png');
			background-position: center;
			background-size: cover;
		}
		#container{
			margin-left: 100px;
			margin-right: 100px;
		}
		.header-text h1{
			font-size: 30px;
			color: dodgerblue;
			margin-top: 90px;
		}
		.logo{
			margin-top: 40px;
			width: 200px;
		}
		#header-text{
			max-width: 350px;
			margin-top: 140px;
		}
		p #para{
			font-size: 20px;
			color: red;
		}
		#sidenav{
			width: 1350px;
			height: 20vh;
			position: fixed;
			top: 300px;
			background: #f67c92;
			display: inline-block;
			border-radius: 0px 0px 160px 160px;
			z-index: 2;
			transition: 0.5s;
				}
		#sidenav ul{
			display: inline-block;
		}
		#sidenav ul li{
			display: inline-block;
			list-style: none;
			margin: 40px 80px;
			margin-left: 80px;
			}
		#sidenav ul li a{
		text-decoration: none;
		color: #fff;
			}
		#sidenav ul li a:hover{
		color: dodgerblue;
		}	
		#menubtn{
		right: 80px;
		width: 20px;
		position: fixed;
		top: 40px;
		z-index: 2;
		cursor: pointer;
		}
		/*.sub-menu-1{
			display: none;
		}
		#sidenav ul li:hover .sub-menu-1{
			display:block;
			position: relative;
			background: none;
			margin-top: -5px;
			margin-left: -15px;
		}
		#sidenav ul li:hover .sub-menu-1 ul{
			display: block;
			margin: 0px;
		}
		#sidenav ul li:hover .sub-menu-1 ul li{
			width: 100px;
			margin: 10px;
			padding: 10px;
			border-bottom: 1px dotted #fff;
			background: #f67c92;
			border-radius: none;
			text-align: center;
		}
		.sub-menu-2{
			display: none;
		}
		.sub-menu-1 ul li:hover .sub-menu-2{
			display:inline-block;
			position: relative;
			background: none;
			margin-left: 30px;
		}
		.sub-menu-1 ul li:hover .sub-menu-2 ul{
			display: block;
			margin-top: -10px;
			margin-left: -20px;
		}
		.sub-menu-1 ul li:hover .sub-menu-2 ul li{
			width: 100px;
			margin: 10px;
			padding: 10px;
			background: black;
			border-radius: none;
			text-align: center;
		}*/
		/*--Latest_Post_Section--*/
.homeWrap .container .row .container-fluid{
  border: none;
}
.homeWrap .container h6 span{
  background-color: dodgerblue;
  color: #fff;
  padding: 2px 4px;
  margin-left: 20px;
}
.homeWrap .container .row .container-fluid figure img{
  height: 200px;
  width: 90%
}
.homeWrap .container .row .container-fluid h3 a{
  text-decoration: none;
}
/*--- Fixed Background Image --*/
figure {
  position: relative;
  width: 100%;
  height: 60%;
  margin: 0!important;
}
.fixed-wrap {
  clip: rect(0, auto, auto, 0);
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
}
#fixed {
  background-image: url('image/mac.png');
  position: fixed;
  display: block;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background-size: cover;
  background-position: center center;
  -webkit-transform: translateZ(0);
          transform: translateZ(0);
  will-change: transform;
}
/*--- Bootstrap Padding Fix --*/
[class*="col-"] {
    padding: 1rem;
}
/*footer section*/
footer{
  background-color: #3f3f3f;
  color: #d5d5d5;
  padding-top: 1rem;
}
footer hr .light{
  border-top: 1px solid #d5d5d5;
  width: 75%;
  margin-top: .8rem;
  margin-bottom: 1rem;
}
footer hr .light-100{
  border-top: 1px solid #d5d5d5;
  width: 75%;
  margin-top: .8rem;
  margin-bottom: 1rem;
}
/*social-icons*/
.social_icons{
  display: inline-block;
}
.social_icons img{
  display: inline-block;
  width: 25px;
  margin: 20px 15px;
  cursor: pointer;
}
.social_icons a:hover{
  background-color: dodgerblue;
  height: 40px;
}
/*--Tranding slider--*/
.post-slider{
  position: relative;
  
}
.post-slider .post-wrapper{
  width: 84%;
  height: 350px;
  overflow: hidden;
  padding: 10px 0px 10px 0px;
  margin: 0px auto;
  
}
.post-slider .post-wrapper .post{
  height: 330px;
  width: 300px;
  margin: 0px 8px;
  display: inline-block;
  background: white;
  border-radius: 5px;
  box-shadow: 1rem 1rem 1rem -1rem #a0a0a033;
}
.post-slider .post-wrapper .post .post-info{
  height: 130px;
  padding: 0px 5px;
  
}
.post-slider .post-wrapper .post .post-info p{
  font-size: 15px;
  display: inline-block;
  color: black;
}
.post-slider .post-wrapper .post .post-info h4{
  margin: 5px;
}
.post-slider .post-wrapper .post .post-info a{
  text-decoration: none;
  color: inherit;
}
.post-slider .post-wrapper .post .post-info a:hover{
  color: #006669;
}
.post-slider h1{
  color: #444;
}
.post-slider .post-wrapper .post .slider-image{
  width: 100%;
  height: 200px;
  border-top-left-radius: 5px;
  border-top-right-radius: 5px;
}
@media only screen and (max-width: 675px){
	#header{
			height: 100vh;
			width: 100%;
			background-image: url('image/background.png');
			background-position: center;
			background-size: cover;
	}
	.container{
			margin-left: 50px;
			margin-right: 50px;
		}
		.logo{
			margin-top: 30px;
			width: 200px;
			margin-left: 100px;
		}
		.header-text{
			margin-top: 80px;
		}
		.header-text h1{
			font-size: 30px;
			font-weight: 30;
		}
		p .para{
			font-size: 15px;
			color: red;
		}
		.header-text button{
			margin: 20px 0px;
		}
		#sidenav{
			width: 200px;
			height: 100vh;
			position: fixed;
			left: -300px;
			top: 0;
			background: #f67c92;
			border-radius: 0 10px 10px 0;
			z-index: 2;
			transition: 0.5s;
				}
		#sidenav ul li{
			list-style: none;
			margin: 40px 40px;
			margin-left: 60px;
			}
		#sidenav ul li a{
		text-decoration: none;
		color: #fff;
			}
		#sidenav ul li a:hover{
		color: dodgerblue;
		}	
		#menubtn{
			width: 30px;
			margin-left: -15px;
			margin-top: -5px; 
		}
}

	</style>
</head>
<body>

</body>
</html>