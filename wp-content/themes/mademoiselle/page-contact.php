<?php

/*

 Template Name: Contact Page
   
  */

 get_header();
 ?>
     <main>
            <section class="contact-header my-6 my-md-8 my-lg-10 position-relative">
                <div class="container">
                    <div class="row justify-content-between">
                        <div class="col-12 col-lg-6 mb-6 mb-lg-0">
                               
                                <h2 class="contact-form-title text-uppercase mb-7">
                                    <?php echo apply_filters('the_content', get_the_content()); ?>
                                </h2>
                                   <?php echo do_shortcode(get_field('contact_page_form')); ?>
                        </div
                        <div class="col-12 col-lg-5">
                           <figure class="contact-map ratio ratio-map mb-0 h-100 animation" data-animation="slideLeft">
                               <?php echo do_shortcode(get_field('contact_page_map')); ?>
                           </figure>
                        </div>
                    </div>
                </div>
            </section>
            <section class="contact-info mb-6 mb-md-8 mb-lg-9">
                <div class="container">
                 <?php get_template_part('/template-parts/contact-info'); ?>
                </div>
            </section>
        </main>
<?php
 get_footer();