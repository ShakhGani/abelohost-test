<?php
/**
 * Функции для работы с шаблонами
 */

defined('ABSPATH') || exit;

/**
 * Отображение таблицы городов с температурой
 */
function storefront_child_display_cities_table() {
    // Поисковой запрос (если есть)
    $search_query = isset($_GET['city_search']) ? sanitize_text_field($_GET['city_search']) : '';
    
    // Хук перед таблицей
    do_action('storefront_child_before_cities_table_content');
    ?>
    
    <div class="cities-table-container">
        <h2><?php esc_html_e('Cities Temperature Table', 'storefront-child'); ?></h2>
        
        <!-- Форма поиска -->
        <form id="city-search-form" class="city-search-form" method="get" action="<?php echo esc_url(get_permalink()); ?>">
            <input type="text" name="city_search" id="city-search-input" 
                   placeholder="<?php esc_attr_e('Search cities...', 'storefront-child'); ?>" 
                   value="<?php echo esc_attr($search_query); ?>">
            <button type="submit"><?php esc_html_e('Search', 'storefront-child'); ?></button>
            <div id="city-search-results" class="search-results"></div>
        </form>
        
        <?php
        // Получаем данные для таблицы
        $cities_data = storefront_child_get_cities_table_data($search_query);
        
        if (!empty($cities_data)) : ?>
            <table class="cities-table">
                <thead>
                    <tr>
                        <th><?php esc_html_e('Country', 'storefront-child'); ?></th>
                        <th><?php esc_html_e('City', 'storefront-child'); ?></th>
                        <th><?php esc_html_e('Temperature (°C)', 'storefront-child'); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cities_data as $city) : ?>
                        <tr>
                            <td><?php echo esc_html($city['country']); ?></td>
                            <td><?php echo esc_html($city['city']); ?></td>
                            <td><?php echo esc_html($city['temperature']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else : ?>
            <p><?php esc_html_e('No cities found.', 'storefront-child'); ?></p>
        <?php endif; ?>
    </div>
    
    <?php
    // Хук после таблицы
    do_action('storefront_child_after_cities_table_content');
}

/**
 * Получение данных для таблицы городов
 */
function storefront_child_get_cities_table_data($search_query = '') {
    $args = array(
        'post_type' => 'cities',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'orderby' => 'title',
        'order' => 'ASC'
    );
    
    if (!empty($search_query)) {
        $args['s'] = $search_query;
    }
    
    $query = new WP_Query($args);
    $cities_data = array();
    
    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            $city_id = get_the_ID();
            $countries = wp_get_post_terms($city_id, 'countries', array('fields' => 'names'));
            
            $latitude = get_post_meta($city_id, '_latitude', true);
            $longitude = get_post_meta($city_id, '_longitude', true);
            $temperature = storefront_child_get_city_temperature_from_api($city_id, $latitude, $longitude);
            
            $cities_data[] = array(
                'country' => !empty($countries) ? implode(', ', $countries) : __('N/A', 'storefront-child'),
                'city' => get_the_title(),
                'temperature' => $temperature !== false ? round($temperature, 1) . '°C' : __('N/A', 'storefront-child')
            );
        }
        wp_reset_postdata();
    }
    
    return $cities_data;
}

/**
 * Получение температуры города через API
 */
function storefront_child_get_city_temperature_from_api($city_id, $latitude, $longitude) {
    if (empty($latitude) || empty($longitude)) {
        return false;
    }

    // API ключ для OpenWeatherMap (в реальном проекте нужно хранить в настройках)
    $api_key = 'be380f8ad2aeb86c2902f90c251e5941';
    $api_url = "https://api.openweathermap.org/data/2.5/weather?lat={$latitude}&lon={$longitude}&units=metric&appid={$api_key}";
    
    // Кэшируем запросы на 30 минут
    $transient_key = 'city_temp_' . md5($latitude . $longitude);
    $data = get_transient($transient_key);
    
    if (false === $data) {
        $response = wp_remote_get($api_url);
        
        if (is_wp_error($response)) {
            return false;
        }
        
        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body, true);
        
        if (isset($data['main']['temp'])) {
            set_transient($transient_key, $data, 30 * MINUTE_IN_SECONDS);
        } else {
            return false;
        }
    }
    
    return isset($data['main']['temp']) ? round($data['main']['temp'], 1) : false;
}