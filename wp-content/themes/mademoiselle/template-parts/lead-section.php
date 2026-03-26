<?php 
if(is_home()){
    //blog page
   $blog_page_id = get_option('page_for_posts');
?>
<section class="hero-section text-white text-center mb-8 mb-md-10" 
         style="background-image: linear-gradient(180deg, rgba(0,0,0,0.45) 0%, rgba(0,0,0,0) 100%), 
         url('<?php echo get_the_post_thumbnail_url($blog_page_id, 'mademoiselle-thumb'); ?>');"><!-- Hero start -->
    <div class="container">
        <h2 class="display-1 hero-section-title mb-0 animation" data-animation="slideDown">
            <?php echo get_the_title($blog_page_id); ?></h2>
    </div>
</section><!-- Hero end -->
<?php
}else{
    //single pages
    ?>
    <section class="hero-section text-white text-center mb-8 mb-md-10"
         style="background-image: linear-gradient(180deg, rgba(0,0,0,0.45) 0%, rgba(0,0,0,0) 100%),
         url('<?php echo get_the_post_thumbnail_url(get_the_ID(), 'mademoiselle-thumb'); ?>');">
    <div class="container">
        <h2 class="display-1 hero-section-title mb-0 animation" data-animation="slideDown">
            <?php the_title(); ?>
        </h2>
    </div>
</section>
<?php
}


