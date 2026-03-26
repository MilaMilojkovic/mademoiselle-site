<?php
get_header();
?>
<main>
    <?php
    //include Lead Section
    get_template_part('/template-parts/lead-section');
    get_template_part('/template-parts/homepage-news');
    get_template_part('/template-parts/homepage-services');
    get_template_part('/template-parts/homepage-testimonials');
    ?>
</main>

<?php
get_footer();
