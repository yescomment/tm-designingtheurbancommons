<div class="clear"></div>
</div><!-- #torso -->
</div><!-- #ankleandup -->
</div><!-- #bodysuit -->
<div id="footer">
<a href="http://theatrum-mundi.org" title="Theatrum Mundi"><div class="imgframe" id="sponsors"></div></a>
<div class="imgframe" id="infobox"></div>
</div>
<?php wp_footer(); ?>
<!--
<script>
     $("#voteForm").submit(function(event) 
     {
         /* stop form from submitting normally */
         event.preventDefault();

         /* get some values from elements on the page: */
         var $form = $( this ),
             $submit = $form.find( 'input[type="submit"]' ),
             entry_id = $form.find( 'input[name="entryid"]' ).val(),
             entry_title = $form.find( 'input[name="entrytitle"]' ).val(),
             entry_designer = $form.find( 'input[name="entrydesigner"]' ).val(),
             entry_url = $form.find( 'input[name="entryurl"]' ).val(),
             url = $form.attr('action');

         /* Send the data using post */
         var posting = $.post( url, { 
                           entryid: entry_id,
                           entrytitle: entry_title,
                           entrydesigner: entry_designer,
                           entryurl: entry_url
                       });
         $submit.val('→ Democracy in Action');

         posting.done(function( data )
         {
             /* Change the button text and color. */
             $submit.css('color', '#7ed181');
             $submit.val('→ Vote Recorded');

             /* Disable the button. */
             $submit.attr("disabled", true);
         });
    });
</script>
-->
</body>
</html>