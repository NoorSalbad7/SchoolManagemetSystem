<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8" />
	<meta http-equiv="X-UA-Compatible" content="IE=edge" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />

	<title>EduSite - Free Online Learning Platform</title>

	<!-- Google font -->
	<link href="https://fonts.googleapis.com/css?family=Lato:700%7CMontserrat:400,600,900" rel="stylesheet" />

	<!-- Bootstrap -->
	<link type="text/css" rel="stylesheet" href="css/bootstrap.min.css" />

	<!-- Font Awesome Icon -->
	<link rel="stylesheet" href="css/font-awesome.min.css" />

	<!-- Custom stylesheet -->
	<link type="text/css" rel="stylesheet" href="css/style.css" />
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />

	<!--[if lt IE 9]>
		<script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
		<script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
	<![endif]-->


  <style>
    .navbar-brand .logo-text {
      color: #2563eb;
      font-family: 'Pacifico', cursive;
      font-weight: normal;
      font-size: 30px;
      user-select: none;
      text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
      letter-spacing: 1.5px;
    }

    .navbar-header {
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .navbar-brand a.logo {
      display: flex;
      align-items: center;
      text-decoration: none;
    }
  </style>

</head>
<body>

  <!-- Header -->
  <header id="header" class="transparent-nav">
    <div class="container">

      <div class="navbar-header">
        <!-- Logo -->
        <div class="navbar-brand">
          <a class="logo" href="index.html">
            <i class="fas fa-graduation-cap" style="color: #EBEBEB;; font-size: 28px; margin-right: 8px;"></i>
            <span class="logo-text">Noon</span>
          </a>
        </div>
        <!-- /Logo -->

        <!-- Mobile toggle -->
        <button class="navbar-toggle">
          <span></span>
        </button>
        <!-- /Mobile toggle -->
      </div>

      <!-- Navigation -->
      <nav id="nav">
        <ul class="main-menu nav navbar-nav navbar-right">
          <li><a href="#home">Home</a></li>
          <li><a href="#about">About Noon</a></li>
          <li><a href="#courses">Courses</a></li>
          <li><a href="#contact-cta">Blog</a></li>
          <li><a href="#bottom-footer">Contact Us</a></li>
        </ul>
      </nav>
      <!-- /Navigation -->

    </div>
  </header>

	<!-- Home -->
	<div id="home" class="hero-area">

		<!-- Background Image -->
		<div class="bg-image bg-parallax overlay" style="background-image:url(./img/home-background.jpg)"></div>
		<!-- /Background Image -->

		<div class="home-wrapper">
			<div class="container">
				<div class="row">
					<div class="col-md-8">
						<h1 class="white-text">Welcome to Noon Educational</h1>
						<p class="lead white-text">
							A free learning platform for students, teachers, and admins.
						</p>
						<a class="main-button icon-button" href="welcomePage.php">Get Started</a>
					</div>
				</div>
			</div>
		</div>

	</div>
	<!-- /Home -->

	<div id="about" class="section">

		<!-- container -->
		<div class="container">

			<!-- row -->
			<div class="row">

				<div class="col-md-6">
					<div class="section-header">
						<h2>Noon Educational Platform</h2>
						<p class="lead">
							A free, high-quality online education hub connecting students, teachers, and administrators in one place.
						</p>
					</div>

					<!-- feature -->
					<div class="feature">
						<i class="feature-icon fas fa-user-graduate"></i>
						<div class="feature-content">
							<h4>For Students</h4>
							<p>
								Access a wide range of courses designed to help you learn at your own pace and achieve your goals.
							</p>
						</div>
					</div>
					<!-- /feature -->

					<!-- feature -->
					<div class="feature">
						<i class="feature-icon fas fa-chalkboard-teacher"></i>
						<div class="feature-content">
							<h4>For Teachers</h4>
							<p>
								Share your knowledge through interactive lessons and engage with students in a dynamic learning environment.
							</p>
						</div>
					</div>
					<!-- /feature -->

					<!-- feature -->
					<div class="feature">
						<i class="feature-icon fas fa-user-shield"></i>
						<div class="feature-content">
							<h4>For Administrators</h4>
							<p>
								Manage courses, monitor progress, and ensure smooth operation of the platform to support all users.
							</p>
						</div>
					</div>
					<!-- /feature -->
				</div>

				<div class="col-md-6">
					<div class="about-img">
						<img src="./img/about.png" alt="About Noon Educational Platform" />
					</div>
				</div>

			</div>
			<!-- /row -->

		</div>
		<!-- /container -->
	</div>
	<!-- /About -->

	<!-- Courses -->
	<div id="courses" class="section">

		<!-- container -->
		<div class="container">

			<!-- row -->
			<div class="row">
				<div class="section-header text-center">
					<h2>Popular Courses on Noon</h2>
					<p class="lead">Explore top courses across various fields like Web Development, Business, Design, and more.</p>
				</div>
			</div>
			<!-- /row -->

			<!-- courses -->
			<div id="courses-wrapper">

				<!-- row -->
				<div class="row">

					<!-- single course -->
					<div class="col-md-4 col-sm-6 col-xs-12">
						<div class="course">
							<a href="#" class="course-img">
								<img src="./img/course01.jpg" alt="Excel for Business & Finance" />
								<i class="course-link-icon fa fa-link"></i>
							</a>
							<a class="course-title" href="#">Excel for Business & Finance</a>
							<div class="course-details">
								<span class="course-category">Business</span>
								<span class="course-price course-free">Free</span>
							</div>
						</div>
					</div>
					<!-- /single course -->

					<!-- single course -->
					<div class="col-md-4 col-sm-6 col-xs-12">
						<div class="course">
							<a href="#" class="course-img">
								<img src="./img/course02.jpg" alt="Introduction to CSS" />
								<i class="course-link-icon fa fa-link"></i>
							</a>
							<a class="course-title" href="#">Introduction to CSS</a>
							<div class="course-details">
								<span class="course-category">Web Design</span>
								<span class="course-price course-premium">Premium</span>
							</div>
						</div>
					</div>
					<!-- /single course -->

					<!-- single course -->
					<div class="col-md-4 col-sm-6 col-xs-12">
						<div class="course">
							<a href="#" class="course-img">
								<img src="./img/course04.jpg" alt="Complete Web Development" />
								<i class="course-link-icon fa fa-link"></i>
							</a>
							<a class="course-title" href="#">Complete Web Development</a>
							<div class="course-details">
								<span class="course-category">Web Development</span>
								<span class="course-price course-free">Free</span>
							</div>
						</div>
					</div>
					<!-- /single course -->

				</div>
				<!-- /row -->

			</div>
			<!-- /courses -->

			<div class="row">
				<div class="center-btn">
					<a class="main-button icon-button" href="#">View All Courses</a>
				</div>
			</div>

		</div>
		<!-- /container -->

	</div>
	<!-- /Courses -->

	<!-- Call To Action -->
	<div id="cta" class="section">

		<!-- Background Image -->
		<div class="bg-image bg-parallax overlay" style="background-image:url(./img/blog01.jpg)"></div>
		<!-- /Background Image -->

		<!-- container -->
		<div class="container">

			<!-- row -->
			<div class="row">

				<div class="col-md-6">
					<h2 class="white-text">Join Thousands of Students and Teachers Learning Together</h2>
					<p class="lead white-text">
						Unlock free access to high-quality courses, interactive materials, and expert guidance to fuel your growth.
					</p>
					<a class="main-button icon-button" href="#courses">Start Learning Today</a>
				</div>

			</div>
			<!-- /row -->

		</div>
		<!-- /container -->

	</div>
	<!-- /Call To Action -->

	<!-- Why us -->
	<div id="why-us" class="section">

		<!-- container -->
		<div class="container">

			<!-- row -->
			<div class="row">
				<div class="section-header text-center">
					<h2>Why Choose EduSite?</h2>
					<p class="lead">A complete learning platform connecting students, teachers, and administrators for seamless education.</p>
				</div>

				<!-- feature -->
				<div class="col-md-4">
					<div class="feature">
						<i class="feature-icon fa fa-user-graduate"></i>
						<div class="feature-content">
							<h4>For Students</h4>
							<p>Access courses anytime, interact with teachers, and join a vibrant community to enhance your learning journey.</p>
						</div>
					</div>
				</div>
				<!-- /feature -->

				<!-- feature -->
				<div class="col-md-4">
					<div class="feature">
						<i class="feature-icon fa fa-chalkboard-teacher"></i>
						<div class="feature-content">
							<h4>For Teachers</h4>
							<p>Create and manage courses easily, track student progress, and share your expertise with a global audience.</p>
						</div>
					</div>
				</div>
				<!-- /feature -->

				<!-- feature -->
				<div class="col-md-4">
					<div class="feature">
						<i class="feature-icon fa fa-cogs"></i>
						<div class="feature-content">
							<h4>For Administrators</h4>
							<p>Manage users, monitor platform activities, and ensure smooth operation of the educational environment.</p>
						</div>
					</div>
				</div>
				<!-- /feature -->

			</div>
			<!-- /row -->

			<hr class="section-hr" />

			<!-- row -->
			<div class="row">

				<div class="col-md-6">
					<h3>Learn at Your Own Pace</h3>
					<p class="lead">Flexible schedules and accessible resources empower everyone to learn anytime, anywhere.</p>
					<p>
						Whether you are a student starting out, a teacher sharing knowledge, or an admin supporting the system, EduSite adapts to your needs.
					</p>
				</div>

				<div class="col-md-5 col-md-offset-1">
					<a class="about-video" href="#">
						<img src="./img/about-video.jpg" alt="Learning Video" />
						<i class="play-icon fa fa-play"></i>
					</a>
				</div>

			</div>
			<!-- /row -->

		</div>
		<!-- /container -->

	</div>
	<!-- /Why us -->

	<!-- Contact CTA -->
	<div id="contact-cta" class="section">

		<!-- Background Image -->
		<div class="bg-image bg-parallax overlay" style="background-image:url(./img/cta2-background.jpg)"></div>
		<!-- Background Image -->

		<!-- container -->
		<div class="container">

			<!-- row -->
			<div class="row">

				<div class="col-md-8 col-md-offset-2 text-center">
					<h2 class="white-text">Need Help or Have Questions?</h2>
					<p class="lead white-text">Our support team is ready to assist you with any inquiries.</p>
					<a class="main-button icon-button" href="contact.html">Contact Support</a>
				</div>

			</div>
			<!-- /row -->

		</div>
		<!-- /container -->

	</div>
	<!-- /Contact CTA -->
<!-- Footer -->
<footer id="footer" class="section">

  <!-- container -->
  <div class="container">

    <!-- row -->
    <div class="row"></div>
    <!-- /row -->

    <!-- row -->
    <div id="bottom-footer" class="row text-center">

      <!-- centered social -->
      <div class="col-md-12">
        <ul class="footer-social">
          <li><a href="#" class="facebook"><i class="fab fa-facebook-f"></i></a></li>
          <li><a href="#" class="twitter"><i class="fab fa-twitter"></i></a></li>
          <li><a href="#" class="google-plus"><i class="fab fa-google-plus-g"></i></a></li>
          <li><a href="#" class="instagram"><i class="fab fa-instagram"></i></a></li>
          <li><a href="#" class="youtube"><i class="fab fa-youtube"></i></a></li>
          <li><a href="#" class="linkedin"><i class="fab fa-linkedin-in"></i></a></li>
        </ul>
      </div>
      <!-- /centered social -->

      <!-- copyright -->
      <div class="col-md-12">
        <p style="margin-top: 20px; font-size: 14px;">
          &copy; <?= date("Y") ?> Noon Educational Site
        </p>
      </div>
      <!-- /copyright -->

    </div>
    <!-- /row -->

  </div>
  <!-- /container -->

</footer>
<!-- /Footer -->

	
	<!-- preloader -->
	<div id="preloader"><div class="preloader"></div></div>
	<!-- /preloader -->

	<!-- jQuery Plugins -->
	<script type="text/javascript" src="js/jquery.min.js"></script>
	<script type="text/javascript" src="js/bootstrap.min.js"></script>
	<script type="text/javascript" src="js/main.js"></script>

</body>
</html>
