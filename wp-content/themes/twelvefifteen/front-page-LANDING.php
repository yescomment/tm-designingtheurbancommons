<?php
/*
Template Name: DtUC Temporary Landing Page
*/
?>

<?php get_header( 'dtuclandingpage'); ?>

      <?php the_post(); ?>
      <div id="landingpagecopy">
      <?php the_content(); ?>
      <?php edit_post_link( __( 'Edit', 'blankslate' ), '<div class="edit-link">', '</div>' ) ?>
      </div>

<?php get_footer('dtuclandingpage'); ?>