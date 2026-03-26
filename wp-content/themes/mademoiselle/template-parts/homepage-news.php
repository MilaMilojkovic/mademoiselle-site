
<section class="news mb-6 mb-md-8 mb-lg-10"><!-- News start -->
    <div class="container">
        <h2 class="news-title homepage-title mb-5 mb-md-7 mb-lg-9 text-center text-lg-start">
            Stay Up with the Latest Beauty Trends 
        </h2>
        <?php
        $args = array(
            'posts_per_page' => 3,
            'post_type' => 'post',
            'order' => 'DESC',
            'orderby' => 'date'
        );
        $homepageNews = new WP_Query($args);
        if ($homepageNews->have_posts()) {
            ?>
            <div class="row animation" data-animation="slideRight">
                <?php
                while ($homepageNews->have_posts()) {
                    $homepageNews->the_post();
                    ?>
                    <div class="col-12 col-md-6 col-lg-4 mb-4 mb-md-6 animation" data-animation="slideRight" data-delay="0.2s"><!-- News item 1 start -->
                        <article class="news-item h-100">
                            <a href="<?php the_permalink(); ?>" class="news-item-img ratio ratio-4x3">
                                <?php if (has_post_thumbnail()) {
                                    ?>
                                    <img src="<?php echo get_the_post_thumbnail_url(get_the_ID(), 'news-thumb'); ?>" alt=""/>
                                    <?php
                                } else {
                                    ?>
                                    <img src="<?php echo get_template_directory_uri(); ?>/frontend/img/news/news-04.png" alt=""/>
                                    <?php
                                }
                                ?>
                            </a>
                            <div class="news-item-data text-center">
                                <p class="news-item-data-date"><?php echo get_the_date('j/m/Y'); ?></p>
                                <h4 class="news-item-data-title text-uppercase">
                                    <a href="<?php the_permalink(); ?>" class="d-block">
                                        <?php the_title(); ?>
                                    </a>
                                </h4>
                            </div>
                        </article>
                    </div><!-- News item end -->
                    <?php
                }
                ?>
            </div><!-- Row end -->
            <?php
            wp_reset_postdata();
        }//end if
        ?>
    </div>
</section>

