<?php
/**
 * Регистрация Custom Taxonomies для темы
 */

defined('ABSPATH') || exit;

/**
 * Регистрация таксономии 'Countries'
 */
function storefront_child_register_countries_taxonomy() {
    $labels = array(
        'name'                       => _x('Countries', 'Taxonomy General Name', 'storefront-child'),
        'singular_name'              => _x('Country', 'Taxonomy Singular Name', 'storefront-child'),
        'menu_name'                  => __('Countries', 'storefront-child'),
        'all_items'                  => __('All Countries', 'storefront-child'),
        'parent_item'                => __('Parent Country', 'storefront-child'),
        'parent_item_colon'          => __('Parent Country:', 'storefront-child'),
        'new_item_name'             => __('New Country Name', 'storefront-child'),
        'add_new_item'              => __('Add New Country', 'storefront-child'),
        'edit_item'                  => __('Edit Country', 'storefront-child'),
        'update_item'                => __('Update Country', 'storefront-child'),
        'view_item'                  => __('View Country', 'storefront-child'),
        'separate_items_with_commas' => __('Separate countries with commas', 'storefront-child'),
        'add_or_remove_items'        => __('Add or remove countries', 'storefront-child'),
        'choose_from_most_used'      => __('Choose from the most used', 'storefront-child'),
        'popular_items'              => __('Popular Countries', 'storefront-child'),
        'search_items'               => __('Search Countries', 'storefront-child'),
        'not_found'                  => __('Not Found', 'storefront-child'),
        'no_terms'                   => __('No countries', 'storefront-child'),
        'items_list'                 => __('Countries list', 'storefront-child'),
        'items_list_navigation'      => __('Countries list navigation', 'storefront-child'),
    );

    $args = array(
        'labels'                     => $labels,
        'hierarchical'               => true,
        'public'                     => true,
        'show_ui'                    => true,
        'show_admin_column'          => true,
        'show_in_nav_menus'          => true,
        'show_tagcloud'              => true,
        'show_in_rest'               => true,
    );

    register_taxonomy('countries', array('cities'), $args);
}
add_action('init', 'storefront_child_register_countries_taxonomy', 0);