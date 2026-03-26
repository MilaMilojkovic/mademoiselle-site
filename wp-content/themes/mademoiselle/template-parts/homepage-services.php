
<section class="services mb-7 mb-md-9"><!-- Services start -->
    <div class="container">
        <h2 class="services-title homepage-title mb-5 mb-md-7 mb-lg-9 text-center text-lg-start">
            <?php the_field('homepage_services_title'); ?>
        </h2>
        <?php
        $args = array(
            'posts_per_page' => -1,
            'post_type' => 'our_services',
            'order' => 'ASC'
        );
        $homepageServices = new WP_Query($args);
        if ($homepageServices->have_posts()) {
            while ($homepageServices->have_posts()) {
                $homepageServices->the_post();
                ?>
                <article class="services-item animation" data-animation="slideRight"><!-- Services item 1 start -->
                    <div class="row g-0 align-items-md-center">
                        <div class="col-12 col-md-6 services-item-img">
                            <a href="#" class="h-100 ratio ratio-services">
                                <img src="<?php echo get_the_post_thumbnail_url(get_the_ID(), 'team-thumb'); ?>" alt=""/>
                            </a> 
                        </div>
                        <div class="col-12 col-md-6 services-item-data p-7 p-lg-0 animation" data-animation="slideRight" data-delay='0.4s'>
                            <article class="services-item-data-wrapper h-100">
                                <h4 class="services-item-data-title text-uppercase mb-7">
                                    <a href="<?php echo get_permalink(); ?>">
                                        <?php the_title(); ?>
                                    </a>
                                </h4>
                                <a href="<?php echo get_permalink(); ?>" class="btn btn-outline-info text-uppercase">
                                    Learn More

                                </a>
                            </article>
                        </div>
                    </div><!-- row end -->
                </article><!-- services-item end -->
                <?php
            }
        } else {
            ?>
            <div class="jumbotron">
                <h3>Invalid Services.</h3>
            </div>
            <?php
        }


        wp_reset_postdata();

?>
          </div><!-- container end -->
</section><!-- Services end -->