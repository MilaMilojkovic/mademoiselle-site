<?php
//include js and css files
function mademoiselle_style(){
    // Bootstrap CSS
    wp_enqueue_style('Bootstrap', get_template_directory_uri() . '/frontend/css/bootstrap.min.css', array(), '5.0.2');

    // Owl Carousel
    wp_enqueue_style('Owl Carousel', get_template_directory_uri().'/frontend/css/owl.carousel.css', array('Bootstrap'), 'v2.3.4');
    wp_enqueue_style('Owl Carousel Theme', get_template_directory_uri().'/frontend/css/owl.theme.default.css', array('Owl Carousel'), 'v2.3.4');

    // Tema i glavni stil
    wp_enqueue_style('Theme', get_template_directory_uri().'/frontend/css/theme.css', array('Bootstrap'), '1.0');
    wp_enqueue_style('Style', get_template_directory_uri().'/style.css', array('Bootstrap'), '1.0');
 wp_enqueue_style('Font Awesome','https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css', array(), '6.5.1');
    
}
add_action('wp_enqueue_scripts','mademoiselle_style');

function mademoiselle_scripts(){
    wp_enqueue_script('jQuery', get_template_directory_uri().'/frontend/js/jquery.min.js', array(), '3.4.1', true); //$in_footer = true da li zelimo da se promene vrse u footeru, sa true se vrse u footeru, sa false van footera
    wp_enqueue_script('Bootstrap Bundle', get_template_directory_uri().'/frontend/js/bootstrap.bundle.min.js', array('jQuery'), ' 4.3.1', true);    
    wp_enqueue_script('Owl Carousel js', get_template_directory_uri().'/frontend/js/owl.carousel.min.js', array('jQuery'), '2.3.4', true);
    wp_enqueue_script('Main js', get_template_directory_uri().'/frontend/js/main.js', array('jQuery'), '1.0', true);

}
add_action('wp_enqueue_scripts', 'mademoiselle_scripts');

function mademoiselle_support(){
    //add title support
    add_theme_support('title-tag');
    //custom logo support
    add_theme_support('custom-logo', array(
        'height' => 48,
        'width' => 48,
        'flex-width' => false,
        'flex-height' => false
    ));
    //feature image support
    add_theme_support('post-thumbnails');
    //add image support
    add_image_size('mademoiselle-thumb', 1519, 655, true );
    //news
    add_image_size('news-thumb', 370, 246, true);
    //team
    add_image_size('team-thumb', 564, 446, true);
      //blog single
    add_image_size('single-blog-thumb', 748, 465, true);
    //services single
    add_image_size('single-services-thumb', 558, 451, true);
 }
add_action('after_setup_theme', 'mademoiselle_support');

function mademoiselle_menus() {
  register_nav_menus(
    array(
      'main-menu' => __( 'Main-Menu', 'mademoiselle'),
      'footer-menu' => __( 'Footer-Menu', 'mademoiselle')
     )
   );
 }
 add_action( 'init', 'mademoiselle_menus' );
 
 function mademoiselle_create_post_type(){
 //services
     register_post_type('our_services', array(
               'labels' => array(
           'name' => 'Services',
           'singular_name' => 'News Services',
           'all_items' => 'All Services',
           'add_new' => 'Add New Services',
           'add_new_item' => 'Add New Services Item',
           'edit_item' => 'Edit Services Item',
           'view_item' => 'View Services Item',
           'featured_image' => 'Featured Image for Services'
       ),  
         'public' => true,
         'hierarchical' => false,
         'show_in_menu' => true,
         'menu_icon' => 'dashicons-admin-generic',
         'menu-position' => 18,
         'supports' => array('title', 'editor', 'thumbnail')
     ));

     // testimonials
register_post_type('our_testimonials', array(
    'labels' => array(
        'name' => 'Testimonials',
        'singular_name' => 'Testimonial',
        'all_items' => 'All Testimonials',
        'add_new' => 'Add New Testimonial',
        'add_new_item' => 'Add New Testimonial Item',
        'edit_item' => 'Edit Testimonial Item',
        'view_item' => 'View Testimonial Item',
        'featured_image' => 'Featured Image for Testimonial'
    ),
    'public' => true,
    'hierarchical' => false,
    'show_in_menu' => true,
    'menu_icon' => 'dashicons-format-quote',
    'menu_position' => 19,
    'supports' => array('title', 'editor', 'thumbnail')
));
 }
 add_action('init', 'mademoiselle_create_post_type');
 
 function mademoiselle_init_sidebar(){
     register_sidebar(array(
         'name' => _('About Sidebar'),
         'id' => 'about_sidebar',
         'description' => 'About Page Sidebar',
         'before_widget' => '<li id="%1$s" class="widget %2$s mb-4 p-4">',
         'after_widget' => '</li>',
         'before_title' => '<h3 class="widget-title mb-5">', 
         'after_title' => '</h3>'
     ));  
 }
 add_action('widgets_init', 'mademoiselle_init_sidebar');
 
 require get_template_directory() . '/inc/widgets.php';
 require get_template_directory() . '/inc/options.php';