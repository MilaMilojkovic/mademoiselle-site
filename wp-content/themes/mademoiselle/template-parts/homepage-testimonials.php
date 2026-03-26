<section class="team pb-8 pb-md-10"><!-- Team start -->
    <div class="container">
        <h2 class="services-title homepage-title mb-5 mb-md-7 mb-lg-9 text-center text-lg-start">
          <?php  the_field('homepage_team_title'); ?>
        </h2>

        <?php
        $args = array(
            'posts_per_page' => -1,
            'post_type'      => 'our_testimonials',
            'order'          => 'ASC'
        );
        $testimonialsTeam = new WP_Query($args);

        if ($testimonialsTeam->have_posts()) {
            echo '<div class="team-wrapper py-7 py-md-9 px-2 px-md-0">';
            echo '<div class="team-slider owl-carousel owl-theme">';

            while ($testimonialsTeam->have_posts()) {
                $testimonialsTeam->the_post();
                ?>
                <article class="team-member"><!-- Team member start -->
                    <div class="row">
                        <div class="col-12 col-md-5 offset-md-1 col-lg-4 mb-5 mb-md-0">
                            <figure class="team-member-img h-100 ratio ratio-1x1">
                                <img src="<?php echo get_the_post_thumbnail_url(get_the_ID(), 'team-thumb'); ?>" alt=""/>
                            </figure>
                        </div>
                        <div class="col-12 col-md-5 offset-lg-1 col-lg-4">
                            <div class="team-member-info ms-md-3 ms-lg-0 h-100">
                                <h3 class="team-member-name text-uppercase mb-7">
                                    <?php the_title(); ?>
                                </h3>
                                <p class="team-member-about mb-0">
                                    <?php the_content(); ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </article><!-- Team member end -->
                <?php
            } //  while end

            echo '</div><!-- owl carousel end -->';
            echo '</div><!-- Team wrapper end -->';

            wp_reset_postdata();
        } //  if end
        ?>
    </div><!-- container end -->
</section><!-- Team end -->
