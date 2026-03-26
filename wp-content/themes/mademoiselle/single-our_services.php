<?php
get_header();
?>


<main>
    <section class="single-service my-8 my-md-10">
        <div class="container">
            <div class="row justify-content-md-between">
                <div class="col-12 col-lg-6 mb-6 mb-lg-0 animation" data-animation="slideRight">
                    <figure class="single-service-img d-block h-100 mb-0">
                        <img src="<?php echo get_the_post_thumbnail_url(get_the_ID(), 'full'); ?>" alt=""/>
                    </figure>
                </div>
                <div class="col-12 col-lg-5 animation" data-animation="slideLeft">
                    <article class="single-service-info h-100">
                        <h2><?php the_title(); ?></h2>
                        <div class="single-service-desciption">
                            <?php the_content(); ?>
                        </div>
                    </article>
                </div>
            </div>
        </div>
    </section>
    <!-- News Section ovo nije dobro, naslov se ne ispisuje, a gore greska kod velicine slike -->
    <section class="news mb-6 mb-md-8 mb-lg-10"><!-- News start -->
        <div class="container">
           
                 <?php get_template_part('template-parts/homepage-news'); ?> 
        </div>
    </section>
</main>
<?php
get_footer();
