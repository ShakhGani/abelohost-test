<?php
/**
 * Обработчики AJAX запросов
 */

defined('ABSPATH') || exit;

/**
 * AJAX обработчик для поиска городов
 */
function storefront_child_city_search_ajax_handler() {
    check_ajax_referer('city_search_nonce', 'security');
    
    $search_term = isset($_POST['search_term']) ? sanitize_text_field($_POST['search_term']) : '';
    
    if (empty($search_term)) {
        wp_send_json_error(__('Search term is empty', 'storefront-child'));
    }
    
    $args = array(
        'post_type' => 'cities',
        'post_status' => 'publish',
        'posts_per_page' => 10,
        's' => $search_term,
        'orderby' => 'title',
        'order' => 'ASC'
    );
    
    $query = new WP_Query($args);
    $results = array();
    
    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            $results[] = array(
                'id' => get_the_ID(),
                'title' => get_the_title()
            );
        }
        wp_reset_postdata();
    }
    
    wp_send_json_success($results);
}
add_action('wp_ajax_city_search', 'storefront_child_city_search_ajax_handler');
add_action('wp_ajax_nopriv_city_search', 'storefront_child_city_search_ajax_handler');

/**
 * Подключение скриптов для AJAX
 */
function storefront_child_enqueue_ajax_scripts() {
    wp_enqueue_script(
        'city-search-ajax',
        get_stylesheet_directory_uri() . '/js/cities-search.js',
        array('jquery'),
        filemtime(get_stylesheet_directory() . '/js/cities-search.js'),
        true
    );
    
    wp_localize_script(
        'city-search-ajax',
        'citySearchAjax',
        array(
            'ajaxurl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('city_search_nonce')
        )
    );
}
add_action('wp_enqueue_scripts', 'storefront_child_enqueue_ajax_scripts');