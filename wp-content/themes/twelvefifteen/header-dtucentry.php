<!DOCTYPE html>
<?php // Variables
$entry_id = $post->ID;
$entry_designer = get_post_meta(get_the_ID(), 'Designer', true);
$hasogimage = false;
if(has_post_thumbnail()){
  $hasogimage = true;
  $ogimagearray = wp_get_attachment_image_src(get_post_thumbnail_id($post->ID), "full");
  $ogimageurl = $ogimagearray[0];
  $ogimagewidth = $ogimagearray[1];
  $ogimageheight = $ogimagearray[2];
} ?>
<html <?php language_attributes(); ?>>
<head>
<meta http-equiv="content-type" content="<?php bloginfo('html_type'); ?>; charset=<?php bloginfo('charset'); ?>" />
<meta name="description" content="<?php echo the_title() . ", designed for New York City by " . $entry_designer; ?>" />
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
<link rel="shortcut icon" type="image/icon" href="<?php echo get_template_directory_uri(); ?>/favicon.ico" />
<meta property="og:url" content="<?php echo get_permalink($post->ID); ?>" />
<meta property="og:type" content="website" />
<meta property="og:title" content="<?php echo the_title(); ?>" />
<meta property="og:description" content="A design for London by <?php echo $entry_designer; ?>" />
<meta property="og:site_name" content="<?php bloginfo("name") ?>"/>
<?php if($hasogimage) { ?>
<meta property="og:image" content="<?php echo $ogimageurl; ?>" />
<meta property="og:image:width" content="<?php echo $ogimagewidth; ?>" />
<meta property="og:image:height" content="<?php echo $ogimageheight; ?>" />
<?php } wp_head(); ?>
<!--
<script type="text/javascript" src="http://code.jquery.com/jquery-1.10.1.min.js"></script>
<script type="text/javascript" src="<?php echo get_template_directory_uri(); ?>/js/pointer_events_polyfill.js"></script>
-->
</head>
<body <?php body_class(); ?> >
<!-- <div id="wrapper" class="hfeed"> -->
<div id="overlay"></div>
<div id="bodysuit">
<div id="ankleandup">
<header><h2 id="title">ENTRY #<?php the_ID(); ?></h2></header>
<div id="torso">
<?php wp_nav_menu(array(
	'theme_location' => 'leftnav',
	'container' => 'nav',
	'container_id' => 'leftnav',
	'menu_class' => 'navmenu',
)); ?>
<!--
    <div id="left">
      <a class="nav green" href="/">HOME</a>
      <a class="nav" href="/details/">DETAILS</a>
      <a class="nav" href="#">JURY</a>
      <a class="nav" href="#">CONTACT</a>
      <a class="nav" href="#">SUBMIT</a>
      <a class="nav"><span class="countdown">999</span> DAYS REMAINING</a>
    </div>
-->