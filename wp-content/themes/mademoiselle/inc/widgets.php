<?php

/**
 * Adds Services widget.
 */
class ServicesWidget extends WP_Widget {

    /**
     * Register widget with WordPress.
     */
    public function __construct() {
        parent::__construct(
                'services_widget', // Base ID
                'Mademoiselle Services Widget', // Name
                array('description' => __('Display Mademoiselle Services', 'Mademoiselle')) // Args
        );
    }

    /**
     * Front-end display of widget.
     *
     * @see WP_Widget::widget()
     *
     * @param array $args     Widget arguments.
     * @param array $instance Saved values from database.
     */
    public function widget($args, $instance) {
        extract($args);
        echo $before_widget;
        $queryArgs = array(
            'post_type' => 'post',
            'posts_per_page' => 3,
            'orderby' => 'date',
            'order' => 'DESC'
        );
        $sidebarNews = new WP_Query($queryArgs);
        if ($sidebarNews->have_posts()) {
            while ($sidebarNews->have_posts()) {
                $sidebarNews->the_post();
                ?>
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

                <?php
            }

            wp_reset_postdata();
        }//end if
        echo $after_widget;
    }

    /**
     * Back-end widget form - empty (no title).
     *
     * @see WP_Widget::form()
     *
     * @param array $instance Previously saved values from database.
     */
    public function form($instance){
        //no title
        }
      
   

    /**
     * Sanitize widget form values as they are saved.
     *
     * @see WP_Widget::update()
     *
     * @param array $new_instance Values just sent to be saved.
     * @param array $old_instance Previously saved values from database.
     *
     * @return array Updated safe values to be saved.
     */
    public function update($new_instance, $old_instance) {
        return array();
    }

}

// class ServicesWidget
?>

<?php

// Register Services widget
function mademoiselle_custom_widgets() {
    register_widget('ServicesWidget');
}

add_action('widgets_init', 'mademoiselle_custom_widgets');

