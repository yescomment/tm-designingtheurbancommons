<?php

add_theme_support( 'post-thumbnails' );

global $content_width;
if ( ! isset( $content_width ) ) $content_width = 640;

register_nav_menus(array(
	'leftnav' => 'Left-side Navigation Stack'
));

if ( function_exists( 'add_image_size' ) ) { 
	add_image_size( 'gallery-thumb', 216, 290, true ); // Crop to 216x290 thumbs for gallery
}

if ( function_exists( 'add_image_size' ) ) { 
	add_image_size( 'entry-banner', 700, 9999, false ); // Resize to 700 wide (no cropping) for entry banner (formerly 900)
}

function nbspify ( $string ) {
	if (substr_count($string, " ") == 1)
		return $string;
	else
		$nbsppos = stripos($string, " ");
		return substr_replace($string, "&nbsp;", $nbsppos, 1);
}

?>