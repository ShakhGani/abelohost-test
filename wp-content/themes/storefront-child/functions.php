<?php
/**
 * Storefront Child Theme functions and definitions
 *
 * @package storefront-child
 */

// Безопасность: предотвращаем прямой доступ к файлу
defined('ABSPATH') || exit;

/**
 * Инициализация дочерней темы
 */
function storefront_child_setup() {
    load_child_theme_textdomain('storefront-child', get_stylesheet_directory() . '/languages');
}
add_action('after_setup_theme', 'storefront_child_setup');

/**
 * Подключаем стили дочерней темы
 */
function storefront_child_enqueue_styles() {
    $parent_style = 'storefront-style';
    
    wp_enqueue_style(
        $parent_style,
        get_template_directory_uri() . '/style.css'
    );
    
    wp_enqueue_style(
        'storefront-child-style',
        get_stylesheet_directory_uri() . '/style.css',
        array($parent_style),
        wp_get_theme()->get('Version')
    );
}
add_action('wp_enqueue_scripts', 'storefront_child_enqueue_styles');

/**
 * Регистрация хуков для таблицы городов
 */
function storefront_child_register_table_hooks() {
    // Хук перед таблицей
    add_action('storefront_child_before_cities_table_content', function() {
        echo '<div class="before-cities-table-hook">';
        echo esc_html__('Custom content before cities table', 'storefront-child');
        echo '</div>';
    });
    
    // Хук после таблицы
    add_action('storefront_child_after_cities_table_content', function() {
        echo '<div class="after-cities-table-hook">';
        echo esc_html__('Custom content after cities table', 'storefront-child');
        echo '</div>';
    });
}
add_action('init', 'storefront_child_register_table_hooks');

/**
 * Создаем страницу с таблицей городов при активации темы
 */
function storefront_child_create_cities_table_page() {
    // Проверяем, существует ли уже страница
    $page = get_page_by_path('cities-table');
    
    if (!$page) {
        $page_data = array(
            'post_title'    => __('Cities Table', 'storefront-child'),
            'post_name'     => 'cities-table',
            'post_content'  => '',
            'post_status'   => 'publish',
            'post_type'     => 'page',
            'page_template' => 'template-cities-table.php'
        );
        
        wp_insert_post($page_data);
    }
}
add_action('after_switch_theme', 'storefront_child_create_cities_table_page');

// Подключаем файлы с функционалом
require_once get_stylesheet_directory() . '/inc/custom-post-types.php';
require_once get_stylesheet_directory() . '/inc/custom-taxonomies.php';
require_once get_stylesheet_directory() . '/inc/meta-boxes.php';
require_once get_stylesheet_directory() . '/inc/widgets.php';
require_once get_stylesheet_directory() . '/inc/ajax-handlers.php';
require_once get_stylesheet_directory() . '/inc/template-functions.php';