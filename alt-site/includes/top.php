<!DOCTYPE html>
<html lang="de">
	<head>
		<meta charset="utf-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1.0" />
		<link rel="stylesheet" href="/stylesheet.css">
		<link rel="icon" type="image/x-icon" href="/favicon.png" sizes="32x32">
		<title>GBS Landesverband Baden-Württemberg</title>
	</head>
	<body id="top">
		<header>
			<div id="slogan">Aufklärung im 21. Jahrhundert</div>
			<div id="logos">
				<img id="logolv" src="rsc/logo-lv.png" alt="LV-Logo" width="114" height="73">
				<div id="gbslogo">
					<img src="rsc/logo-gbs-1.png" alt="GBS-Logo" width="222" height="64">
					<img src="rsc/logo-gbs-2.png" alt="" width="147" height="64">
					<img src="rsc/logo-gbs-3.png" alt="" width="195" height="64">
				</div>
			</div>
		</header>
		<nav> 
			<ul> 
				<?php if ($_SERVER["SCRIPT_NAME"] == "/index.php") : ?>
					<li aria-current="page" class="current">Startseite</li>
				<?php else : ?>
					<li><a href="/index.php">Startseite</a></li>
				<?php endif; ?>

				<li><a href="ix004RuxSuizidbeihilfe.php">Sterbehilfe</a></li> 
				<li><a href="ix003EthikAnGrundschulen.php">Ethikunterricht</a></li> 
				<li><a href="#about">Impressum</a></li> 
			</ul>
			<div><img src="rsc/extlink.png" style="vertical-align:middle;" />&nbsp;<a href="https://www.kirchenaustritt.de/" target="_blank">Kirchenaustritt</a></div>
		</nav>
		<div class="flex-container">
			<main class="flex-item">
