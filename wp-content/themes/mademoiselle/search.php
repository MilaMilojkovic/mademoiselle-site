<?php get_header(); ?>
<main>
    <section class="hero-section text-white text-center mb-8 mb-md-10" 
             style="background-image: url('<?php echo esc_url( get_bloginfo('url') . '/wp-content/uploads/2025/11/search.jpg' ); ?>');">
        <div class="container">
            <h2 class="display-1 hero-section-title mb-0 animation" data-animation="slideDown">
                <span class="text-uppercase">Search <br> results for: <br></span>
                <?php echo esc_html(get_search_query()); ?>
            </h2>
        </div>
    </section><!-- Hero end -->    

    <section class="search-section">
        <div class="container">

            <?php get_template_part('/template-parts/search-form');?>

            <div class="row">
                <div class="col-12 col-md-8 mx-auto text-center">
                    <?php
                    if (have_posts()) {
                        ?>
                        <section class="news mb-6 mb-md-8 mb-lg-10">
                            <div class="row">
                                <?php
                                while (have_posts()) {
                                    the_post();
                                    ?>
                                    <div class="col-12 mb-4">
                                        <article class="news-item h-100">
                                            <a href="<?php the_permalink(); ?>" class="news-item-img ratio ratio-4x3">
                                                <?php if (has_post_thumbnail()) { ?>
                                                    <img src="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'news-thumb')); ?>" alt=""/>
                                                <?php } else { ?>
                                                    <img src="<?php echo esc_url(get_template_directory_uri() . '/frontend/img/news/news-04.png'); ?>" alt=""/>
                                                <?php } ?>
                                            </a>

                                            <div class="news-item-data text-center">
                                                <p class="news-item-data-date">
                                                    <?php echo esc_html(get_the_date('j/m/Y')); ?>
                                                </p>

                                                <h4 class="news-item-data-title text-uppercase">
                                                    <a href="<?php the_permalink(); ?>" class="d-block">
                                                        <?php the_title(); ?>
                                                    </a>
                                                </h4>
                                            </div>
                                        </article>
                                    </div>
                                    <?php
                                }
                                ?>
                            </div>
                        </section>
                        <?php
                    } else {
                        ?>
                        <div class="jumbotron">
                            <h3>
                                No results found for "<?php echo esc_html(get_search_query()); ?>"
                            </h3>
                        </div>
                        <?php
                    }
                    ?>
                </div>
            </div>
        </div>
    </section>
</main>
<?php get_footer(); ?>