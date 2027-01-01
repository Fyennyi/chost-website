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
<html lang="ru">
	<head>
		<meta charset="UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1">

		<meta name="description" content="Бесплатная регистрация хостинг-аккаунта CHOST.">
		<meta property="og:title" content="Зарегистрироваться - Бесплатный хостинг - CHOST">
		<meta property="og:type" content="Бесплатная регистрация хостинг-аккаунта CHOST. Хостинг от CHOST">
		<meta property="og:image" content="/images/socialbanner.png">

		<title>Зарегистрироваться - Chost.pp.ua</title>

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

			<h1 class="sr-only">Зарегистрироваться</h1>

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
								<li><a href="/ru/">Домашняя страница</a></li>
								<li><a href="/ru/support/">Поддержка</a></li>
								<li><a href="/ru/whyus/">Почему мы?</a></li>
								<li class="active"><a href="/ru/signup/">Регистрация</a></li>
								<li><a href="/ru/login/">Войти</a></li>
							</ul>
						</div>
					</div>
				</nav>

				<section class="row page-cover" data-slide="/assets/images/slide1.jpg">
					<div class="container">
						<h2 class="this-title">Зарегистрироваться</h2>
						<ol class="breadcrumb">
							<li><a href="/">Домашняя</a></li>
							<li class="active">Зарегистрироваться</li>
						</ol>
					</div>
				</section>

			</header>

			<main id="contents" class="site-contnts">

				<section class="row contact-form-section">
					<div class="container">
						<div class="row">
							<div class="col-sm-6 contact-form-box contact-box">
								<h2 class="cb-title">Зарегистрироваться на <strong>хостинге</strong></h2>
								<p>Зарегистрируйте хостинг CHOST, чтобы получить бесплатный сайт.</p>
								<form id="contactForm" method="post" action="https://ifastnet.com/register.php" name="signup" class="contact-form">
									<div class="form-group">
										<label for="mod_signup_username">Имя пользователя</label>
										<input type="text" name="username" id="mod_signup_username" placeholder="имя-пользователя.<?echo $yourdomain; ?>" size="30" value="" maxlength="16" onkeyup="return ismaxlength(this)" class="form-control">
									</div>
									<div class="form-group">
										<label for="password-input">Пароль</label>
										<div class="password"><input class="form-control" type="password" name="password" size="30" maxlength="24" onkeyup="return ismaxlength(this)" id="password-input"><a href="#" class="password-control" onclick="return show_hide_password(this);"></a></div>
									</div>
									<div class="form-group">
										<label for="mod_signup_email">E-mail</label>
										<input type="email" name="email" id="mod_signup_email" placeholder=" " size="30" value="" class="form-control">
									</div>
									<div class="form-group">
										<label for="mod_login_plan_name">Тарифный план</label>
										<select name="plan_name" id="mod_login_plan_name" rows="10" size="1" class="form-control">
											<option value="Eco Chost">Эко-хостинг Chost</option>
											<option value="Unlimited Chost">Безлимитный Chost</option>
										</select>
									</div>
									<div class="form-group">
										<label for="mod_login_website_category">Категория сайта</label>
										<select name="website_category" id="mod_login_website_category" rows="10" size="1" class="form-control">
											<option>Персональный</option>
											<option>Бизнес</option>
											<option>Хобби</option>
											<option>Медиа</option>
											<option>Форум</option>
											<option>Для взрослых</option>
											<option>Знакомства</option>
											<option>Игры</option>
											<option>Программное обеспечение</option>
											<option>Тестовый</option>
										</select>
									</div>
									<div class="form-group">
										<label for="mod_login_website_language">Язык сайта</label>
										<select name="website_language" id="mod_login_website_language" rows="10" size="1" class="form-control">
											<option>Украинский</option>
											<option>Русский</option>
											<option>Английский</option>
											<option>Мультиязычный</option>
											<option>Другой</option>
										</select>
									</div>
									<div class="form-group">
										<label for="mod_signup_seckey">Защитный код</label>
										<input type="hidden" name="id" value="<?php echo $id; ?>">
										<div class="captcha"><img width=200px; height=90px; src="https://ifastnet.com/image.php?id=<?php echo $id; ?>" alt="Изображение с защитным кодом"></div>
									</div>
									<div class="form-group">
										<label for="mod_signup_seckey_number">Введите защитный код</label>
										<input class="form-control" type=text name=number size=30 id="mod_signup_seckey_number">
									</div>
									<div class="form-group">
										<p>Регистрируясь на хостинге Вы соглашаетесь с нашей <a href="https://cssm-group.orgfree.com/licenses/CPLFS_CHOST/" target="_blank">Политикой конфиденциальности</a> и <a href="https://byet.host/terms-of-service/" target="_blank">Условиями использования</a></p>
									</div>
									<input type="submit" name="submit" target="_blank" value="ЗАРЕГИСТРИРОВАТЬСЯ" class="btn btn-primary">
								</form>
							</div>
							<div class="col-sm-6 contact-info-box contact-box">
								<div class="row contact-ibox">
									<h2 class="cb-title">Полезная <strong>инфа</strong></h2>
									<ul class="media-list contact-infolist">
										<li class="media">
											<div class="media-body"><p>У вас есть аккаунт?</p></div>
											<div class="media-body">Если у вас есть аккаунт, то войдите в него <u><a href="/ru/login/">здесь</a></u>.</div>
										</li>
										<li class="media">
											<div class="media-body"><p>Для использования собственного доменного имени.</p></div>
											<div class="media-body">Если вы хотите использовать свое собственное доменное имя от третьих лиц (бесплатное или платное), пожалуйста, не забудьте заменить серверы доменных имен на наши:<br /><b>ns1.<?echo $yourdomain; ?></b><br /><b>ns2.<?echo $yourdomain; ?></b>
</div>
										</li>
										<li class="media">
											<div class="media-body"><p>Не можете найти подтверждение электронной почты?</p></div>
											<div class="media-body">Если вы не можете найти подтверждение электронной почты, то проверьте папку "Спам" (другие сервисы почты подписывают по-другому) в электронной почте.</div>
										</li>
										<li class="media">
											<div class="media-body"><p>Обратите внимание!</p></div>
											<div class="media-body">Следующие шаги "подтверждение" электронной почты будут на английском языке.</div>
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
									<p>Компания CHOST Ukraine. Дизайн и разработка <a href="https://bootstrapmart.com/">BootstrapMart</a></p>
									<p><a href="https://cssm-group.orgfree.com/licenses/CPLFS_CHOST/">Политика конфиденциальности</a> и <a href="https://cssm-group.orgfree.com/licenses/CPLFS_CHOST/">Правила использования</a></p>
									<p>При поддержке <a href="https://www.ifastnet.com/">iFastNet</a></p>
								</div>
							</div>
						</div>
					</div>
				</section>

				<section class="row site-footer-bottom">
					<div class="container">
						<div class="row">
							<div class="col-sm-4 widget-footer">
								<h4 class="widget-title">Быстрые ссылки</h4>
								<div class="row widget-content">
									<ul class="menu">
										<li><a href="/ru/">Домашняя страница</a></li>
										<li><a href="/blog.html">Блог</a></li>
										<li><a href="/contact.html">Контакты</a></li>
										<li><a href="/ru/support/">Поддержка</a></li>
										<li><a href="/help/knowledgebase.php">База знаний</a></li>
										<li><a href="/ru/whyus/">Почему мы?</a></li>
										<li><a href="/ru/signup/">Зарегистрироваться</a></li>
										<li><a href="/ru/login/">Войти</a></li>
										<li><a href="https://ifastnet.com/portal/sharedhosting.php">Виртуальный хостинг</a></li>
										<li><a href="https://ifastnet.com/portal/vpshosting.php">VPS-хостинг</a></li>
										<li><a href="https://ifastnet.com/portal/dedicatedserver.php">Выделенные серверы</a></li>
									</ul>
								</div>
							</div>
							<div class="col-sm-3 widget-footer">
								<h4 class="widget-title">Оставайтесь на связи</h4>
								<div class="row widget-content">
									<p>Следите за страницами в соцсетях, чтобы не пропустить обновления</p>
									<ul class="list-unstyled fsocial">
										<li><a href="https://www.facebook.com/chostukraine/"><i class="fa fa-facebook"></i></a></li>
										<li><a href="https://www.instagram.com/chost.ukraine"><i class="fa fa-instagram"></i></a></li>
										<li><a href="https://www.twitter.com/chost_ukraine/"><i class="fa fa-twitter"></i></a></li>
										<li><a href="https://www.vk.com/chostukraine/"><i class="fa fa-vk"></i></a></li>
									</ul>
								</div>
							</div>
							<div class="col-sm-3 widget-footer">
								<h4 class="widget-title">Язык сайта</h4>
								<div class="row widget-content">
									<p>Выберите язык, на котором будет отображаться сайт</p>
									<ul class="list-unstyled fsocial">
										<li><select onchange="window.location.href = this.options[this.selectedIndex].value" class="form-control">
											<option value="/ru/signup/" hidden>Автоматически: Русский</option>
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

		<script type="text/javascript" id="cookieinfo" src="/assets/js/cookiealert.min.js" data-bg="#645862" data-fg="#FFFFFF" data-link="#F1D600" data-cookie="CookieInfoScript" data-text-align="left" data-close-text="Хорошо!" data-message="Мы используем файлы cookie для улучшения предоставления услуг с нашего веб-сайта. Продолжая посещать этот сайт, вы соглашаетесь на использование нами файлов cookie." data-linkmsg="Больше информации" data-moreinfo="https://ru.m.wikipedia.org/wiki/Cookie"></script>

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
