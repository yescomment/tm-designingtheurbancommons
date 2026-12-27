<?php
/*
Template Name: DtUC Voting Gallery
*/
?>

<?php // Variables
$this_page_id = $post->ID;
$entryi = 1;
?>

<?php get_header('dtuc'); ?>

<!--I always forget the HTML comment syntax, so I put this here for quick reference.-->
      <article id="content">
      <?php the_post(); ?>
      <div class="entry-content">
      <?php the_content(); ?>
      <div id="gallerygrid">
<?php query_posts(array(
        'showposts' => 999,
        'post_parent' => $this_page_id,
        'post_type' => 'page',
		'orderby' => 'rand'));
      while ( have_posts() ) {
        the_post();
        /* Inner Loop Variables */
        $gallery_thumb_src = wp_get_attachment_image_src(get_post_thumbnail_id($post->ID), 'gallery-thumb', false); // Set featured image src variable.
        $entry_designer = get_post_meta($post->ID, 'Designer', true);
        ?>
        <a href="<?php the_permalink() ?>">
        <div class="galleryentry<?php if($entryi % 4 == 0) echo " rightedge"?>" style="background-image: url(<?php echo $gallery_thumb_src['0']; ?>);">
          <?php $flagtext = get_post_meta($post->ID, 'Flag', true);
          if($flagtext != '') {
          	echo "<div class=\"galleryflag\">$flagtext</div>";
          } ?>
          <div class="galleryhoverframe"></div>
          <div class="gallerymeta">
            <h3 class="entrytitle"><?php the_title(); ?></h3>
            <h5 class="entrydesigner"><?php echo $entry_designer; ?></h5>
          </div>
        </div>
        </a>

        <?php
        $entryi = $entryi+1;
      }
        ?>
      </div>
      <?php wp_link_pages('before=<div class="page-link">' . __( 'Pages:', 'blankslate' ) . '&after=</div>') ?>
      <?php edit_post_link( __( 'Edit', 'blankslate' ), '<div class="edit-link">', '</div>' ) ?>
      </div>
      </article>
    </div>
  </div>
      <?php get_footer('dtuc'); ?>