<?php
/*
Template Name: DtUC Standard Page
*/
?>

<?php get_header('dtuc'); ?>

<!--I always forget the HTML comment syntax, so I put this here for quick reference.-->

<!--
<head>
  <meta http-equiv="content-type" content="text/html; charset=utf-8">

  <meta name="Keywords" content="Jacob Ford, porfolio, Unit of Creativity">
  <meta name="Description" content="Welcome to the portfolio of Jacob Ford: coming soon since 2009.">
  <title>Unit of Creativity</title>
  <link rel="shortcut icon" href="images/favicon.ico"> 
  <link rel="apple-touch-icon" href="images/touch.png">
  <link rel="image_src" href="images/thumby.png">

  <link rel="stylesheet" type="text/css" href="design4.css">
</head>
-->
      <article id="content">
      <?php the_post(); ?>
      <div class="entry-content">
      <?php the_content(); ?>
      <!-- <?php wp_link_pages('before=<div class="page-link">' . __( 'Pages:', 'blankslate' ) . '&after=</div>') ?> -->
      <?php edit_post_link( __( 'Edit', 'blankslate' ), '<div class="edit-link">', '</div>' ) ?>
      </div>
      </article>
    </div>
  </div>
      <?php get_footer('dtuc'); ?>