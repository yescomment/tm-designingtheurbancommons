<?php
/*
Template Name: DtUC Entry
*/
?>

<?php // Variables
$this_page_id = $post->ID;
$entry_designer = get_post_meta(get_the_ID(), 'Designer', true);
$votes = get_post_meta($post->ID, "meta_vote_count", true);
$votes = ($votes == "") ? 0 : $votes;
$nonce = wp_create_nonce("my_user_vote_nonce");
$link = admin_url('admin-ajax.php?action=dtuc_vote&post_id='.$post->ID.'&nonce='.$nonce);
?>

<?php get_header('dtucentry'); ?>
      <article id="content">
      <?php the_post(); ?>
      <div class="entry-content">
      <h2 class="entrytitle"><?php the_title(); ?> <span class="entrytitledesigner"><span class="by">by</span> <?php echo $entry_designer; ?></h2>
      <!-- <h3><?php the_title(); ?></h3> -->
      <?php if(has_post_thumbnail()) { the_post_thumbnail('entry-banner'); } ?>
      <?php the_content(); ?>
      <?php edit_post_link( __( 'Edit', 'blankslate' ), '<div class="edit-link">', '</div>' ) ?>
      </div>
      <div id="actions">
        <?php $pdf_attachments = get_children(array(
            'post_parent' => $this_page_id,
            'post_type' => 'attachment',
            'post_mime_type' => 'application/pdf'
          ));
        if( $pdf_attachments ) {
          foreach ($pdf_attachments as $pdf) { ?>
          <div><a class="download button" href="<?php echo wp_get_attachment_url($pdf->ID); ?>">Download <?php echo $pdf->post_title; ?></a></div>
        <?php }} ?>

        <div class="vote button" style="cursor: default; color: #454545;" href="#">Sorry, Voting is over</div>

        <div class="vote button">Vote for <?php the_title(); ?></div>
      </div>
      </article>
    </div>
  </div>
      <?php get_footer('dtucentry'); ?>