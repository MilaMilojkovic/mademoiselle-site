<!DOCTYPE html>
<!--
To change this license header, choose License Headers in Project Properties.
To change this template file, choose Tools | Templates
and open the template in the editor.
-->
<html lang="<?php bloginfo('language'); ?>">
    <head>
        <title>
            <?php
            bloginfo('name');
            wp_title('|', true, 'left');
            ?>
        </title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="author" content="Mila Milojkovic">
        <meta name="description" content="Mademoiselle web page">
        <meta name="keywords" content="hair, fashion, makeup">


        <!--ios compatibility-->
        <meta name="apple-mobile-web-app-capable" content="yes">
        <meta name="apple-mobile-web-app-title" content='<?php bloginfo('name'); ?>'>
        <link rel="apple-touch-icon" href="<?php echo get_template_directory_uri(); ?>/frontend/apple-icon-180x180.png">


        <!--Android compatibility-->
        <meta name="mobile-web-app-capable" content="yes">
        <meta name="application-name" content='<?php bloginfo('name'); ?>'>
        <link rel="icon" type="image/png" href="<?php echo get_template_directory_uri(); ?>/frontend/android-icon-192x192.png">
        <?php
        //include default wordPress style
        wp_head();
        ?>
    </head>

    <body <?php body_class(); ?>>


        <header>
            <nav class="navbar navbar-expand-md bg-white py-2 py-lg-6">
                <div class="container">
                    <?php
                    if (has_custom_logo()) {
                        the_custom_logo();
                    } else {
                        ?>
                        <a class="navbar-brand" href="<?php echo home_url(); ?>">
                            <img src="<?php echo get_template_directory_uri(); ?>/frontend/img/logo.png" alt=""/>
                        </a>
                        <?php
                    }
                    ?>

                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#main-menu" aria-controls="main-menu" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="main-menu">
                        <?php
                        $menuLocations = get_nav_menu_locations();
                        $mainMenuId = $menuLocations['main-menu'];
                        $topMenuItems = wp_get_nav_menu_items($mainMenuId);

                        if ($topMenuItems) {
                            ?>
                            <ul class="navbar-nav ms-auto mb-2 mb-md-0">
                                <?php
                                foreach ($topMenuItems as $topMenuItem) {
                                    //active class
                                    $active_class = '';
                                    if ($topMenuItem->url == get_permalink()) {
                                        $active_class = 'active';
                                    }
                                    //Top Menu 
                                    if ($topMenuItem->menu_item_parent == 0) {
                                        $topItemId = $topMenuItem->ID;
                                        //Sub Menu
                                        $subMenuItems = array();
                                        foreach ($topMenuItems as $subMenuItem) {
                                            if ($subMenuItem->menu_item_parent == $topItemId) {
                                                $subMenuItems[] = $subMenuItem;

                                                //active class
                                                if ($subMenuItem->url == get_permalink()) {
                                                    $active_class = 'active';
                                                }
                                            }
                                        }
                                        ?>
                                        <li class="nav-item">
                                            <a class="nav-link <?php echo $active_class; ?>" aria-current="page" href="<?php echo $topMenuItem->url; ?>"><?php echo $topMenuItem->title; ?></a>
                                            <?php
                                            if (!empty($subMenuItems)) {
                                                ?>
                                                <ul class="submenu list-unstyled>
                                                <?php
                                                foreach ($subMenuItems as $subitem) {
                                                    $sub_active = ($subitem->url == get_permalink()) ? 'active' : '';
                                                    ?>
                                                        <li>      
                                                        <a class="<?php echo $sub_active; ?>" href="<?php echo $subitem->url; ?>"><?php echo $subitem->title; ?></a>
                                                </li>
                                                <?php
                                            }
                                            ?>
                                        </ul> 
                                        <?php
                                    }
                                    ?>
                                    </li>
                                    <?php
                                }
                            }
                            ?>
                            </ul>
                            <?php
                        }
                        ?>
                    </div>
                </div>
            </nav>
        </header>