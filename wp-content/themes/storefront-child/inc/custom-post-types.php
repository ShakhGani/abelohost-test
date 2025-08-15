<?php
/**
 * Регистрация Custom Post Types для темы
 */

defined('ABSPATH') || exit;

/**
 * Регистрация CPT 'Cities'
 */
function storefront_child_register_cities_cpt() {
    $labels = array(
        'name'                  => _x('Cities', 'Post Type General Name', 'storefront-child'),
        'singular_name'         => _x('City', 'Post Type Singular Name', 'storefront-child'),
        'menu_name'             => __('Cities', 'storefront-child'),
        'name_admin_bar'        => __('City', 'storefront-child'),
        'archives'              => __('City Archives', 'storefront-child'),
        'attributes'            => __('City Attributes', 'storefront-child'),
        'parent_item_colon'     => __('Parent City:', 'storefront-child'),
        'all_items'             => __('All Cities', 'storefront-child'),
        'add_new_item'          => __('Add New City', 'storefront-child'),
        'add_new'               => __('Add New', 'storefront-child'),
        'new_item'              => __('New City', 'storefront-child'),
        'edit_item'             => __('Edit City', 'storefront-child'),
        'update_item'           => __('Update City', 'storefront-child'),
        'view_item'             => __('View City', 'storefront-child'),
        'view_items'            => __('View Cities', 'storefront-child'),
        'search_items'          => __('Search City', 'storefront-child'),
        'not_found'             => __('Not found', 'storefront-child'),
        'not_found_in_trash'    => __('Not found in Trash', 'storefront-child'),
        'featured_image'        => __('City Image', 'storefront-child'),
        'set_featured_image'    => __('Set city image', 'storefront-child'),
        'remove_featured_image' => __('Remove city image', 'storefront-child'),
        'use_featured_image'    => __('Use as city image', 'storefront-child'),
        'insert_into_item'      => __('Insert into city', 'storefront-child'),
        'uploaded_to_this_item' => __('Uploaded to this city', 'storefront-child'),
        'items_list'            => __('Cities list', 'storefront-child'),
        'items_list_navigation' => __('Cities list navigation', 'storefront-child'),
        'filter_items_list'     => __('Filter cities list', 'storefront-child'),
    );

    $args = array(
        'label'                 => __('City', 'storefront-child'),
        'description'           => __('Cities with coordinates', 'storefront-child'),
        'labels'                => $labels,
        'supports'              => array('title', 'editor', 'thumbnail'),
        'taxonomies'            => array('countries'),
        'hierarchical'          => false,
        'public'                => true,
        'show_ui'               => true,
        'show_in_menu'          => true,
        'menu_position'         => 5,
        'menu_icon'             => 'dashicons-location-alt',
        'show_in_admin_bar'     => true,
        'show_in_nav_menus'     => true,
        'can_export'           => true,
        'has_archive'          => true,
        'exclude_from_search'   => false,
        'publicly_queryable'    => true,
        'capability_type'       => 'post',
        'show_in_rest'          => true,
    );

    register_post_type('cities', $args);
}
add_action('init', 'storefront_child_register_cities_cpt', 0);