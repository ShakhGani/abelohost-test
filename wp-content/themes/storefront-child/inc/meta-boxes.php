<?php
/**
 * Функционал для работы с метаполями
 */

defined('ABSPATH') || exit;

/**
 * Добавляем метабокс для координат города
 */
function storefront_child_add_city_meta_box() {
    add_meta_box(
        'city_coordinates',
        __('City Coordinates', 'storefront-child'),
        'storefront_child_city_coordinates_meta_box_callback',
        'cities',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'storefront_child_add_city_meta_box');

/**
 * Колбек функция для вывода метабокса
 */
function storefront_child_city_coordinates_meta_box_callback($post) {
    // Добавляем nonce для верификации
    wp_nonce_field('storefront_child_save_city_coordinates', 'city_coordinates_nonce');

    // Получаем значения полей, если они есть
    $latitude = get_post_meta($post->ID, '_latitude', true);
    $longitude = get_post_meta($post->ID, '_longitude', true);

    // Выводим форму
    echo '<p><label for="latitude">' . __('Latitude', 'storefront-child') . '</label>';
    echo '<input type="text" id="latitude" name="latitude" value="' . esc_attr($latitude) . '" size="25" /></p>';

    echo '<p><label for="longitude">' . __('Longitude', 'storefront-child') . '</label>';
    echo '<input type="text" id="longitude" name="longitude" value="' . esc_attr($longitude) . '" size="25" /></p>';
}

/**
 * Сохраняем данные метабокса при сохранении поста
 */
function storefront_child_save_city_coordinates($post_id) {
    // Проверяем nonce
    if (!isset($_POST['city_coordinates_nonce']) || 
        !wp_verify_nonce($_POST['city_coordinates_nonce'], 'storefront_child_save_city_coordinates')) {
        return;
    }

    // Проверяем права пользователя
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    // Сохраняем latitude
    if (isset($_POST['latitude'])) {
        update_post_meta(
            $post_id,
            '_latitude',
            sanitize_text_field($_POST['latitude'])
        );
    }

    // Сохраняем longitude
    if (isset($_POST['longitude'])) {
        update_post_meta(
            $post_id,
            '_longitude',
            sanitize_text_field($_POST['longitude'])
        );
    }
}
add_action('save_post', 'storefront_child_save_city_coordinates');