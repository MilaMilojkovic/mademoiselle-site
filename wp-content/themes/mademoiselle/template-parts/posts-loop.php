<main
<?php
// Pagination support
$paged = get_query_var('paged') ? get_query_var('paged') : 1;
$args = array(
    'posts_per_page' => 4,
    'post_type' => 'post',
    'order' => 'DESC',
    'orderby' => 'date',
    'paged' => $paged
);
$blogNews = new WP_Query($args);
if ($blogNews->have_posts()) {
    ?>
        <div class="container">
        <div class="row animation" data-animation="slideRight">
            <?php
            while ($blogNews->have_posts()) {
                $blogNews->the_post();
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
        </div><!--.row-->
    </div>
    <!--Pagination start-->
    <section class="blog-pagination mb-5 text-center d-inline">
        <div class="container">
            <?php
           echo paginate_links(array(
                'total' => $blogNews->max_num_pages,
                'current' => max(1, get_query_var('paged')),
                'mid_size' => 3,
                'prev_text' => '&lang;&lang;',
                'next_text' => '&rang;&rang;'
            ));
            ?>
        </div>
    </section>
    <?php
} else {
    ?>
    <section class="news-item">
        <div class="jumbotron">
            <h3>There is no Posts to show.</h3>
        </div>
    </section>
    <?php
}
?>
</main>
<?php
get_footer();
