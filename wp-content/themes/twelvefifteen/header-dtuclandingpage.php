<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta http-equiv="content-type" content="<?php bloginfo('html_type'); ?>; charset=<?php bloginfo('charset'); ?>" />
<meta name="description" content="<?php bloginfo("description") ?>">
<title><?php bloginfo('name'); ?> <?php wp_title('/', true, 'left'); ?></title>
<link rel="stylesheet" type="text/css" href="<?php echo get_stylesheet_uri(); ?>" />
<!--[if !IE 7]>
	<style type="text/css">
		#wrap {display:table;height:100%}
	</style>
<![endif]-->
<!--[if IE]>
	<style type="text/css">
		div#overlay {display:none;}
	</style>
<![endif]-->
<link rel="shortcut icon" type="image/icon" href="<?php echo get_template_directory_uri(); ?>/favicon.ico">
<meta property="og:url" content="<?php bloginfo("url") ?>"/>
<meta property="og:type" content="website" />
<meta property="og:site_name" content="<?php bloginfo("name") ?>"/>
<meta property="og:description" content="<?php bloginfo("description") ?>" />
<meta property="og:image" content="<?php echo get_template_directory_uri(); ?>/images/ogimage.jpg" />
<meta property="og:image:width" content="1500" />
<meta property="og:image:height" content="1500" />
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?> >
<!-- <div id="wrapper" class="hfeed"> -->
<div id="overlay"></div>
<div id="bodysuit">
<div id="ankleandup">
<header><h2 id="title">COMMONS.</h2></header>
	<!--<div id="heroish"></div>-->
<div id="torso">
<!-- No menu on landing page
<?php wp_nav_menu(array(
	'theme_location' => 'leftnav',
	'container' => 'nav',
	'container_id' => 'leftnav',
	'menu_class' => 'navmenu',
)); ?>
-->