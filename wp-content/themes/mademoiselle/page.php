<?php
get_header();
?>
<main>
    <?php
    //Include Lead Section
    get_template_part('/template-parts/lead-section');
    ?>

</main>
<?php
if (have_posts()) {
    while (have_posts()) {
        the_post();
        ?>
        <section class="about">
            <div class="container">
                <div class="row">
                    <div class="col-12 col-md-5 col-lg-4">
                        <article class="h-100 about-description">
                            <?php the_content(); ?>
                        </article>
                    </div>
                </div>
            </div>
        </section>
        <?php
    }
}
?>
<?php
get_footer();
