<?php
/**
 * Template Name: Cities Table
 */

get_header(); ?>

<div class="storefront-full-width-content">
    <main id="main" class="site-main" role="main">
        <?php
        do_action('storefront_child_before_cities_table');
        
        // Выводим таблицу городов
        if (function_exists('storefront_child_display_cities_table')) {
            storefront_child_display_cities_table();
        }
        
        do_action('storefront_child_after_cities_table');
        ?>
    </main>
</div>

<?php
get_footer();