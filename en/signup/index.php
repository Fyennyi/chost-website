<?php
$id = md5(rand(6000, PHP_INT_MAX));
include('../../geturl.php');
?>
<script type="text/javascript">
  function ismaxlength(obj){
    var mlength=obj.getAttribute? parseInt(obj.getAttribute("maxlength")) : ""
    if (obj.getAttribute && obj.value.length>mlength)
      obj.value=obj.value.substring(0,mlength)
  }
</script>
<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1">

		<meta name="description" content="Free registration of CHOST hosting account.">
		<meta property="og:title" content="Signup - Free hosting - CHOST">
		<meta property="og:type" content="Free registration of CHOST hosting account. Hosting from CHOST">
		<meta property="og:image" content="/images/socialbanner.png">

		<title>Signup - Chost.pp.ua</title>

		<link rel="shortcut icon" href="/favicon.ico" type="image/x-icon">
		<!--
		<link rel="apple-touch-icon" sizes="60x60" href="/assets/favicon/apple-touch-icon.png">
		<link rel="icon" type="image/png" href="/assets/favicon/favicon-32x32.png" sizes="32x32">
		<link rel="icon" type="image/png" href="/assets/favicon/favicon-16x16.png" sizes="16x16">
		<link rel="manifest" href="/assets/favicon/manifest.json">
		<link rel="mask-icon" href="/assets/favicon/safari-pinned-tab.svg" color="#5bbad5">
		<link rel="shortcut icon" href="/assets/favicon/favicon.ico">
		-->
		<meta name="msapplication-config" content="/assets/favicon/browserconfig.xml">
		<meta name="msapplication-TileColor" content="#36424D">
		<meta name="theme-color" content="#36424D">

		<link rel="stylesheet" href="/bootstrap/css/bootstrap.min.css">
		<link rel="stylesheet" href="/vendors/fontawesome/css/font-awesome.min.css">
		<link rel="stylesheet" href="/vendors/owl/owl.carousel.css">
		<link rel="stylesheet" href="/vendors/magnific/magnific-popup.css">

		<link rel="stylesheet" href="/assets/css/styles.css">

		<!--[if lt IE 9]>
			<script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
			<script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
		<![endif]-->
	</head>
	<body>

		<div id="page" class="site row">

			<h1 class="sr-only">Signup</h1>

			<header id="header" class="site-header">

				<nav class="navbar navbar-defatult navbar-fixed-top fluid-navbar navbar-style1">
					<div class="container-fluid">
						<div class="navbar-header">
							<a href="/" class="navbar-brand"><img src="/assets/icons/logo-white.png" alt="CHOST" class="logo-img"></a>
							<button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#main-nav" aria-expanded="false">
								<span class="sr-only">Nav Opener</span>
								<span class="icon-bar"></span>
								<span class="icon-bar"></span>
								<span class="icon-bar"></span>
							</button>
						</div>
						<div class="collapse navbar-collapse" id="main-nav">
							<ul class="navbar-nav nav navbar-right">
								<li><a href="/en/">Homepage</a></li>
								<li><a href="/en/support/">Support</a></li>
								<li><a href="/en/whyus/">Why us?</a></li>
								<li class="active"><a href="/en/signup/">Signup</a></li>
								<li><a href="/en/login/">Login</a></li>
							</ul>
						</div>
					</div>
				</nav>

				<section class="row page-cover" data-slide="/assets/images/slide1.jpg">
					<div class="container">
						<h2 class="this-title">Signup</h2>
						<ol class="breadcrumb">
							<li><a href="/">Homepage</a></li>
							<li class="active">Signup</li>
						</ol>
					</div>
				</section>

			</header>

			<main id="contents" class="site-contnts">

				<section class="row contact-form-section">
					<div class="container">
						<div class="row">
							<div class="col-sm-6 contact-form-box contact-box">
								<h2 class="cb-title">Register for <strong>hosting</strong></h2>
								<p>Register hosting CHOST to get a free site.</p>
								<form id="contactForm" method="post" action="https://ifastnet.com/register.php" name="signup" class="contact-form">
									<div class="form-group">
										<label for="mod_signup_username">Username</label>
										<input type="text" name="username" id="mod_signup_username" placeholder="user-name.<?echo $yourdomain; ?>" size="30" value="" maxlength="16" onkeyup="return ismaxlength(this)" class="form-control">
									</div>
									<div class="form-group">
										<label for="password-input">Password</label>
										<div class="password"><input class="form-control" type="password" name="password" size="30" maxlength="24" onkeyup="return ismaxlength(this)" id="password-input"><a href="#" class="password-control" onclick="return show_hide_password(this);"></a></div>
									</div>
									<div class="form-group">
										<label for="mod_signup_email">Email</label>
										<input type="email" name="email" id="mod_signup_email" placeholder=" " size="30" value="" class="form-control">
									</div>
									<div class="form-group">
										<label for="mod_login_plan_name">Tariff plan</label>
										<select name="plan_name" id="mod_login_plan_name" rows="10" size="1" class="form-control">
											<option value="Eco Chost">Eco Chost</option>
											<option value="Unlimited Chost">Unlimited Chost</option>
										</select>
									</div>
									<div class="form-group">
										<label for="mod_login_website_category">Site category</label>
										<select name="website_category" id="mod_login_website_category" rows="10" size="1" class="form-control">
											<option>Personal</option>
											<option>Business</option>
											<option>Hobby</option>
											<option>Media</option>
											<option>Forum</option>
											<option>Adult</option>
											<option>Dating</option>
											<option>Games</option>
											<option>Software</option>
											<option>Test</option>
										</select>
									</div>
									<div class="form-group">
										<label for="mod_login_website_language">Site language</label>
										<select name="website_language" id="mod_login_website_language" rows="10" size="1" class="form-control">
											<option>Ukrainian</option>
											<option>Russian</option>
											<option>English</option>
											<option>Multilingual</option>
											<option>Another</option>
										</select>
									</div>
									<div class="form-group">
										<label for="mod_signup_seckey">Security code</label>
										<input type="hidden" name="id" value="<?php echo $id; ?>">
										<div class="captcha"><img width=200px; height=90px; src="https://ifastnet.com/image.php?id=<?php echo $id; ?>" alt="Image with security code"></div>
									</div>
									<div class="form-group">
										<label for="mod_signup_seckey_number">Enter the security code</label>
										<input class="form-control" type=text name=number size=30 id="mod_signup_seckey_number">
									</div>
									<div class="form-group">
										<p>By clicking the "Register" button, you agree to our <a href="https://cssm-group.orgfree.com/licenses/CPLFS_CHOST/" target="_blank">Privacy Policy</a> and <a href="https://byet.host/terms-of-service/" target="_blank">Term of Use</a></p>
									</div>
									<input type="submit" name="submit" target="_blank" value="REGISTER" class="btn btn-primary">
								</form>
							</div>
							<div class="col-sm-6 contact-info-box contact-box">
								<div class="row contact-ibox">
									<h2 class="cb-title">Useful <strong>info</strong></h2>
									<ul class="media-list contact-infolist">
										<li class="media">
											<div class="media-body"><p>Do you have an account?</p></div>
											<div class="media-body">If you have an account, log in <u><a href="/en/login/">here</a></u>.</div>
										</li>
										<li class="media">
											<div class="media-body"><p>To use your own domain.</p></div>
											<div class="media-body">If you want to use your own domain name from third parties (free or purchased for money), please do not forget to replace the domain name servers with ours:<br /><b>ns1.<?echo $yourdomain; ?></b><br /><b>ns2.<?echo $yourdomain; ?></b></div>
										</li>
										<li class="media">
											<div class="media-body"><p>Can't find the email confirmation?</p></div>
											<div class="media-body">If you can't find the email confirmation, check the "Spam" folder (other mail services sign differently) in the email.</div>
										</li>
									</ul>
								</div>
							</div>
						</div>
					</div>
				</section>

			</main>
			<footer id="footer" class="site-footer">

				<section class="row site-footer-top">
					<div class="container">
						<div class="row">
							<div class="media">
								<div class="col-sm-3 media-left">
									<a href="/" class="media-object"><img src="/assets/icons/logo-color.png" class="logo-img" alt="CHOST Ukraine">&copy; 2020 - <script type='text/javascript'>var mdate = new Date();document.write(mdate.getFullYear());</script></a>
								</div>
								<div class="col-sm-9 media-body">
									<p>CHOST Ukraine company. Design and development <a href="https://bootstrapmart.com/">BootstrapMart</a></p>
									<p><a href="https://cssm-group.orgfree.com/licenses/CPLFS_CHOST/">Privacy policy</a> і <a href="https://cssm-group.orgfree.com/licenses/CPLFS_CHOST/">Terms of use</a></p>
									<p>Powered by <a href="https://www.ifastnet.com/">iFastNet</a></p>
								</div>
							</div>
						</div>
					</div>
				</section>

				<section class="row site-footer-bottom">
					<div class="container">
						<div class="row">
							<div class="col-sm-4 widget-footer">
								<h4 class="widget-title">Quick links</h4>
								<div class="row widget-content">
									<ul class="menu">
										<li><a href="/en/">Homepage</a></li>
										<li><a href="/blog.html">Blog</a></li>
										<li><a href="/contact.html">Contacts</a></li>
										<li><a href="/en/support/">Support</a></li>
										<li><a href="/help/knowledgebase.php">Knowledge base</a></li>
										<li><a href="/en/whyus/">Why us?</a></li>
										<li><a href="/en/signup/">Signup</a></li>
										<li><a href="/en/login/">Login</a></li>
										<li><a href="https://ifastnet.com/portal/sharedhosting.php">Shared hosting</a></li>
										<li><a href="https://ifastnet.com/portal/vpshosting.php">VPS hosting</a></li>
										<li><a href="https://ifastnet.com/portal/dedicatedserver.php">Dedicated servers</a></li>
									</ul>
								</div>
							</div>
							<div class="col-sm-3 widget-footer">
								<h4 class="widget-title">Stay in touch</h4>
								<div class="row widget-content">
									<p>Follow the pages on social networks so as not to miss updates</p>
									<ul class="list-unstyled fsocial">
										<li><a href="https://www.facebook.com/chostukraine/"><i class="fa fa-facebook"></i></a></li>
										<li><a href="https://www.instagram.com/chost.ukraine"><i class="fa fa-instagram"></i></a></li>
										<li><a href="https://www.twitter.com/chost_ukraine/"><i class="fa fa-twitter"></i></a></li>
										<li><a href="https://www.vk.com/chostukraine/"><i class="fa fa-vk"></i></a></li>
									</ul>
								</div>
							</div>
							<div class="col-sm-3 widget-footer">
								<h4 class="widget-title">Site language</h4>
								<div class="row widget-content">
									<p>Select the language in which the site will be displayed</p>
									<ul class="list-unstyled fsocial">
										<li><select onchange="window.location.href = this.options[this.selectedIndex].value" class="form-control">
											<option value="/en/signup/" hidden>Automatic: English</option>
											<option value="/uk/signup/">Українська</option>
											<option value="/ru/signup/">Русский</option>
											<option value="/en/signup/">English</option>
										</select></li>
									</ul>
								</div>
							</div>
						</div>
					</div>
				</section>

			</footer>

		</div>

		<script type="text/javascript">
var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
(function(){
var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
s1.async=true;
s1.src='https://embed.tawk.to/5fea35b8df060f156a9147c9/1eqle4m1j';
s1.charset='UTF-8';
s1.setAttribute('crossorigin','*');
s0.parentNode.insertBefore(s1,s0);
})();
		</script>

		<script type="text/javascript" id="cookieinfo" src="/assets/js/cookiealert.min.js" data-bg="#645862" data-fg="#FFFFFF" data-link="#F1D600" data-cookie="CookieInfoScript" data-text-align="left" data-close-text="Got it!" data-message="We use cookies to improve our website's service to you. By continuing to visit this site, you agree to our use of cookies." data-linkmsg="More info" data-moreinfo="https://en.wikipedia.org/wiki/HTTP_cookie"></script>

		<script src="/assets/js/passwordview.js"></script>
		<script src="/vendors/jquery-2.2.0.min.js"></script>
		<script src="/bootstrap/js/bootstrap.min.js"></script>
		<script src="/vendors/owl/owl.carousel.min.js"></script>
		<script src="/vendors/mcustomscrollbar/jquery.mCustomScrollbar.concat.min.js"></script>
		<script src="/vendors/magnific/jquery.magnific-popup.min.js"></script>
		<script src="/vendors/isotope.pkgd.min.js"></script>
		<script src="/vendors/imagesloaded.pkgd.min.js"></script>
		<script src="/vendors/form-validator/jquery.form.js"></script>
		<script src="/vendors/form-validator/jquery.validate.min.js"></script>
		<script src="/assets/js/hostpro.js"></script>
	</body>
</html>
