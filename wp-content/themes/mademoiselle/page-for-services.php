<?php
/*
 * 
 * Template Name: Services Page
 *  
 */

get_header();
?>

<main>
    <?php get_template_part('/template-parts/lead-section'); ?> <!-- hero-section service-hero ? -->
 
    <section class="services mb-7 mb-md-9"><!-- Services start -->
        <div class="container">  
 <?php
    $args = array(
        'post_type' => 'our_services',
        'posts_per_page' => -1,
        'order' => 'ASC'
    );
    $services = new WP_Query($args);
            if ($services->have_posts()) {
                while ($services->have_posts()) {
                    $services->the_post();
                    ?>
                    <article class="services-item animation" data-animation="slideRight"><!-- Services item 1 start -->
                        <div class="row g-0 align-items-md-center">
                            <div class="col-12 col-md-6 services-item-img">
                                <a href="<?php echo get_permalink(); ?>" class="h-100 ratio ratio-services">
                                    <img src="<?php echo get_the_post_thumbnail_url(get_the_ID(), 'team-thumb'); ?>" alt=""/>
                                </a> 
                            </div>
                            <div class="col-12 col-md-6 services-item-data p-7 p-lg-0">
                                <article class="services-item-data-wrapper h-100 animation" data-animation="slideRight" data-delay='0.4s'>
                                    <h4 class="services-item-data-title text-uppercase mb-7">
                                        <a href="<?php the_permalink(); ?>">
                                            <?php the_title(); ?>
                                        </a>
                                    </h4>
                                    <a href="<?php the_permalink(); ?>" class="btn btn-outline-info text-uppercase">
                                        learn more
                                    </a>
                                </article>
                            </div>
                        </div>
                    </article><!-- Services item 1 end -->
                    <?php
                }
            } else {
                ?>
                <div class="jumbotron">
                    <h3>There Is No Services To Show.</h3>
                </div>
                <?php
            }
              wp_reset_postdata();
            ?>

        </div>
    </section>

</main>


<?php
get_footer();
