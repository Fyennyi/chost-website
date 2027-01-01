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
<html lang="uk">
	<head>
		<meta charset="UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1">

		<meta name="description" content="Безкоштовна реєстрація хостинг-акаунта CHOST.">
		<meta property="og:title" content="Зареєструватися - Безкоштовний хостинг - CHOST">
		<meta property="og:type" content="Безкоштовна реєстрація хостинг-акаунта CHOST. Хостинг від CHOST">
		<meta property="og:image" content="/images/socialbanner.png">

		<title>Зареєструватися - Chost.pp.ua</title>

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

			<h1 class="sr-only">Зареєструватися</h1>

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
								<li><a href="/uk/">Домашня сторінка</a></li>
								<li><a href="/uk/support/">Підтримка</a></li>
								<li><a href="/uk/whyus/">Чому ми?</a></li>
								<li class="active"><a href="/uk/signup/">Реєстрація</a></li>
								<li><a href="/uk/login/">Увійти</a></li>
							</ul>
						</div>
					</div>
				</nav>

				<section class="row page-cover" data-slide="/assets/images/slide1.jpg">
					<div class="container">
						<h2 class="this-title">Зареєструватися</h2>
						<ol class="breadcrumb">
							<li><a href="/">Домашня</a></li>
							<li class="active">Зареєструватися</li>
						</ol>
					</div>
				</section>

			</header>

			<main id="contents" class="site-contnts">

				<section class="row contact-form-section">
					<div class="container">
						<div class="row">
							<div class="col-sm-6 contact-form-box contact-box">
								<h2 class="cb-title">Зареєструватися на <strong>хостингу</strong></h2>
								<p>Зареєструйте акаунт CHOST, щоб отримати безкоштовний сайт.</p>
								<form id="contactForm" method="post" action="https://ifastnet.com/register.php" name="signup" class="contact-form">
									<div class="form-group">
										<label for="mod_signup_username">Ім'я користувача</label>
										<input class="form-control" type="text" name="username" id="mod_signup_username" placeholder="ім'я користувача" size=30 maxlength=16 onkeyup="return ismaxlength(this)">
									</div>
									<div class="form-group">
										<label for="password-input">Пароль</label>
										<div class="password"><input class="form-control" type="password" name="password" id="password-input" placeholder="пароль" size=30 maxlength=24 onkeyup="return ismaxlength(this)"><a href="#" class="password-control" onclick="return show_hide_password(this);"></a></div>
									</div>
									<div class="form-group">
										<label for="mod_signup_email">Електронна адреса</label>
										<input class="form-control" type="email" name="email" id="mod_signup_email" placeholder="електронна адреса" size=30>
									</div>
									<div class="form-group">
										<label for="mod_login_plan_name">Тарифний план</label>
										<select name="plan_name" id="mod_login_plan_name" rows=10 size=1 class="form-control">
											<option value="Eco Chost">Еко-хостинг Chost</option>
											<option value="Unlimited Chost">Безліміт Chost</option>
										</select>
									</div>
									<div class="form-group">
										<label for="mod_login_website_category">Категорія сайту</label>
										<select class="form-control" name="website_category" id="mod_login_website_category" rows=10 size=1>
											<option>Персональний</option>
											<option>Бізнес</option>
											<option>Хобі</option>
											<option>Медіа</option>
											<option>Форум</option>
											<option>Для дорослих</option>
											<option>Знайомства</option>
											<option>Ігри</option>
											<option>Програмне забезпечення</option>
											<option>Тестовий</option>
										</select>
									</div>
									<div class="form-group">
										<label for="mod_login_website_language">Мова сайту</label>
										<select class="form-control" name="website_language" id="mod_login_website_language" rows=10 size=1>
											<option>Українська</option>
											<option>Російська</option>
											<option>Англійська</option>
											<option>Багатомовний</option>
											<option>Інша</option>
										</select>
									</div>
									<div class="form-group">
										<label for="mod_signup_seckey">Захисний код</label>
										<input type="hidden" name="id" value="<?php echo $id; ?>">
										<div class="captcha"><img width=200px; height=90px; src="https://ifastnet.com/image.php?id=<?php echo $id; ?>" alt="Зображення із захисним кодом"></div>
									</div>
									<div class="form-group">
										<label for="mod_signup_seckey_number">Введіть захисний код</label>
										<input class="form-control" type=text name=number id="mod_signup_seckey_number" placeholder="захисний код" size=30 autocomplete="off">
									</div>
									<div class="form-group">
										<p>Натискаючи кнопку «Зареєструватися», Ви погоджуєтесь із нашої <a href="https://cssm-group.orgfree.com/licenses/CPLFS_CHOST/" target="_blank">Політикою конфіденційності</a> і <a href="https://byet.host/terms-of-service/" target="_blank">Угодою про використання</a></p>
									</div>
									<input class="btn btn-primary" type="submit" name="submit" value="ЗАРЕЄСТРУВАТИСЯ" target="_blank">
								</form>
							</div>
							<div class="col-sm-6 contact-info-box contact-box">
								<div class="row contact-ibox">
									<h2 class="cb-title">Корисне <strong>інфо</strong></h2>
									<ul class="media-list contact-infolist">
										<li class="media">
											<div class="media-body"><p>У вас є акаунт?</p></div>
											<div class="media-body">Якщо у вас є акаунт, то ввійдіть у нього <u><a href="/uk/login/">тут</a></u>.</div>
										</li>
										<li class="media">
											<div class="media-body"><p>Для використання власного домену.</p></div>
											<div class="media-body">Якщо ви хочете використовувати своє власне доменне ім’я від третіх осіб (безкоштовне або куплене за гроші), будь ласка, не забудьте замінити сервери доменних імен на наші:<br /><b>ns1.<?echo $yourdomain; ?></b><br /><b>ns2.<?echo $yourdomain; ?></b></div>
										</li>
										<li class="media">
											<div class="media-body"><p>Не можете знайти підтвердження електронної пошти?</p></div>
											<div class="media-body">Якщо ви не можете знайти підтвердження електронної пошти, то перевірте папку "Спам" (інші сервіси пошти підписують по-іншому) в електронній пошті.</div>
										</li>
										<li class="media">
											<div class="media-body"><p>Зверніть увагу!</p></div>
											<div class="media-body">Наступні кроки "підтвердження" електронної пошти будуть виключно англійською мовою.</div>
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
									<p>Компанія CHOST Ukraine. Дизайн та розробка <a href="https://bootstrapmart.com/">BootstrapMart</a></p>
									<p><a href="https://cssm-group.orgfree.com/licenses/CPLFS_CHOST/">Політика конфіденційності</a> і <a href="https://cssm-group.orgfree.com/licenses/CPLFS_CHOST/">Правила використання</a></p>
									<p>За підтримки <a href="https://www.ifastnet.com/">iFastNet</a></p>
								</div>
							</div>
						</div>
					</div>
				</section>

				<section class="row site-footer-bottom">
					<div class="container">
						<div class="row">
							<div class="col-sm-4 widget-footer">
								<h4 class="widget-title">Швидкі посилання</h4>
								<div class="row widget-content">
									<ul class="menu">
										<li><a href="/uk/">Домашня сторінка</a></li>
										<li><a href="/contact.html">Контакти</a></li>
										<li><a href="/uk/support/">Підтримка</a></li>
										<li><a href="/help/knowledgebase.php">База знань</a></li>
										<li><a href="/uk/whyus/">Чому ми?</a></li>
										<li><a href="/uk/signup/">Зареєструватися</a></li>
										<li><a href="/uk/login/">Увійти</a></li>
										<li><a href="https://ifastnet.com/portal/sharedhosting.php">Віртуальний хостинг</a></li>
										<li><a href="https://ifastnet.com/portal/vpshosting.php">Хостинг VPS</a></li>
										<li><a href="https://ifastnet.com/portal/dedicatedserver.php">Виділені сервери</a></li>
									</ul>
								</div>
							</div>
							<div class="col-sm-3 widget-footer">
								<h4 class="widget-title">Залишайтеся на зв'язку</h4>
								<div class="row widget-content">
									<p>Стежте за сторінками у соцмережах, щоб не пропустити оновлень</p>
									<ul class="list-unstyled fsocial">
										<li><a href="https://www.facebook.com/chostukraine/"><i class="fa fa-facebook"></i></a></li>
										<li><a href="https://www.instagram.com/chost.ukraine"><i class="fa fa-instagram"></i></a></li>
										<li><a href="https://www.twitter.com/chost_ukraine/"><i class="fa fa-twitter"></i></a></li>
										<li><a href="https://www.vk.com/chostukraine/"><i class="fa fa-vk"></i></a></li>
									</ul>
								</div>
							</div>
							<div class="col-sm-3 widget-footer">
								<h4 class="widget-title">Мова сайту</h4>
								<div class="row widget-content">
									<p>Виберіть мову, якою буде відображатися сайт</p>
									<ul class="list-unstyled fsocial">
										<li><select onchange="window.location.href = this.options[this.selectedIndex].value" class="form-control">
											<option value="/uk/signup/" hidden>Автоматично: Українська</option>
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

		<script type="text/javascript" id="cookieinfo" src="/assets/js/cookiealert.min.js" data-bg="#645862" data-fg="#FFFFFF" data-link="#F1D600" data-cookie="CookieInfoScript" data-text-align="left" data-close-text="Гаразд!" data-message="Ми використовуємо файли cookie для покращення надання послуг з нашого вебсайту Вам. Продовжуючи відвідувати цей сайт, ви погоджуєтесь на використання нами файлів cookie." data-linkmsg="Більше інформації" data-moreinfo="https://uk.m.wikipedia.org/wiki/%D0%9A%D1%83%D0%BA%D0%B8"></script>

		<script src="/assets/js/passwordview.js"></script>
		<script src="/vendors/jquery-2.2.0.min.js"></script>
		<script src="/bootstrap/js/bootstrap.min.js"></script>
		<script src="/vendors/owl/owl.carousel.min.js"></script>
		<script src="/vendors/mcustomscrollbar/jquery.mCustomScrollbar.concat.min.js"></script>
		<script src="/vendors/isotope.pkgd.min.js"></script>
		<script src="/vendors/imagesloaded.pkgd.min.js"></script>
		<script src="/assets/js/hostpro.js"></script>
	</body>
</html>
