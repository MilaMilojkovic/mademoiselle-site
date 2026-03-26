<?php
get_header()
?>
<main>
    <?php
    if (have_posts()) {
        while (have_posts()) {
            the_post();
            ?>
            <section class="single-blog-header my-8 my-md-10">
                <div class="container">
                    <div class="row align-items-center justify-content-md-between">
                        <div class="col-12 col-lg-5 animation" data-animation="slideRight">
                            <article class="single-service-info h-100">
                                <div class="single-blog-info d-flex align-items-center mb-4">
                                    <div class="single-blog-category">
                                        <?php
                                        $postCategories = get_the_category(get_the_ID());
                                        foreach ($postCategories as $postCategory) {
                                            ?>
                                            <a href="<?php echo get_category_link($postCategory->term_id) ?>">
                                                <?php echo $postCategory->name; ?>
                                            </a>    
                                            <?php
                                        } //end foreach
                                        ?>
                                    </div>

                                    <p class="single-blog-date ms-3 mb-0">|<?php echo get_the_date('j/m/Y'); ?></p> 
                                </div>
                                <h1>
                                    <?php the_title(); ?>
                                </h1>
                                <div class="single-service-desciption">
                                    <?php the_excerpt(); ?>
                                </div>
                            </article>
                        </div>
                        <div class="col-12 col-lg-6 mb-6 mb-lg-0 animation" data-animation="slideLeft">
                            <figure class="single-service-img d-block h-100 mb-0">
                                <img src="<?php echo get_the_post_thumbnail_url(null, 'single-blog-thumb'); ?>" alt=""/>
                            </figure>
                        </div>
                    </div>
                </div>
            </section>

            <section class="single-blog-body pb-6 pb-md-8 mb-6 mb-md-8 mb-lg-10">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-12 col-md-8">
                            <div class="h-100 single-blog-data">
                                <?php
                                the_content();
                                ?>

                                <div class="tags-wrapper pt-3">
                                    <p class="mb-4 tags-label text-capitalize">tags:</p>
                                    <div class="tags-list d-flex">
                                        <?php
                                        $tags = get_the_tags();
                                        if ($tags) {
                                            foreach ($tags as $tag) {
                                                ?>
                                                <a href="<?php echo get_tag_link($tag->term_id); ?>" 
                                                   class="btn btn-secondary py-0 px-5 rounded-0">
                                                    <?php echo $tag->name; ?>
                                                </a>
                                                <?php
                                            }
                                        }
                                        ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <?php
        }
        wp_reset_postdata();
    }
    ?>
</main>
<?php
get_footer();


