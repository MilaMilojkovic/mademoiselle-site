<?php 
get_header();
?>
<main>

    <?php
    //include Lead Section
    get_template_part('/template-parts/lead-section');
  ?>
    <?php 
            get_template_part('/template-parts/posts-loop');
    ?>


</main>
<?php
get_footer();

