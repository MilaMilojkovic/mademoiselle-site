<?php
get_header();
?>
<main>
    <section class="error-section text-white text-center" style="background-image: linear-gradient(180deg, rgba(0,0,0,0.45) 0%, rgba(0,0,0,0) 100%), url('<?php echo get_template_directory_uri(); ?>/frontend/img/hero/error.png')">
        <div class="container">
            <h2 class="display-1 error-section-title">
                Error 404 Page not found
            </h2>
            <a href="<?php echo home_url(); ?>" class="btn btn-outline-primary text-uppercase error-btn">
                back to home
            </a>
        </div>
    </section>
</main>
<?php
get_footer();
