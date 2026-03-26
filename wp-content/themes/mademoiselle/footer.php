

<footer class="text-center my-5 mt-lg-10">
  <div class="container">
    <?php
    $menuLocations = get_nav_menu_locations();
    $footerMenuId = $menuLocations['footer-menu'];
    $footerMenuItems = wp_get_nav_menu_items($footerMenuId);

    if ($footerMenuItems) {
        ?>
    <div class="social mb-3">
        <?php 
                foreach ($footerMenuItems as $footerItem){
                    if($footerItem->menu_item_parent == 0){
                       ?>
         <a href="<?php echo $footerItem->url ?>" target="_blank" class="social-icon text-light fab fa-<?php echo strtolower($footerItem->title);
         if($footerItem->title == 'Facebook'){
             echo '-f';
         }?>"></a>
        <?php
                    }
                }
        ?>
    </div>
        <?php
    }
    ?>
  
      <p class="copyright mb-0">Copyright &COPY; <?php echo date('Y'); ?> <a href="<?php echo home_url(); ?>"><?php bloginfo('name');?></a></p>
    </div>
</footer>




<?php
//include default wordPress js files
wp_footer();
?>

</body>

</html>


