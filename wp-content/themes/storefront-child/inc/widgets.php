<?php
/**
 * Пользовательские виджеты для темы
 */

defined('ABSPATH') || exit;

/**
 * Виджет для отображения температуры города
 */
class City_Temperature_Widget extends WP_Widget {

    /**
     * Инициализация виджета
     */
    public function __construct() {
        parent::__construct(
            'city_temperature_widget',
            __('City Temperature', 'storefront-child'),
            array('description' => __('Display current temperature for a selected city', 'storefront-child'))
        );
    }

    /**
     * Вывод виджета на фронтенде
     */
    public function widget($args, $instance) {
        if (!isset($instance['city_id']) || empty($instance['city_id'])) {
            return;
        }

        $city_id = (int) $instance['city_id'];
        $city = get_post($city_id);

        if (!$city || $city->post_type !== 'cities') {
            return;
        }

        $temperature = $this->get_city_temperature($city_id);

        echo $args['before_widget'];
        
        if (!empty($instance['title'])) {
            echo $args['before_title'] . apply_filters('widget_title', $instance['title']) . $args['after_title'];
        }

        echo '<div class="city-temperature-widget">';
        echo '<h3>' . esc_html($city->post_title) . '</h3>';
        
        if ($temperature !== false) {
            echo '<p>' . __('Current temperature:', 'storefront-child') . ' ' . esc_html($temperature) . '°C</p>';
        } else {
            echo '<p>' . __('Temperature data not available', 'storefront-child') . '</p>';
        }
        
        echo '</div>';
        echo $args['after_widget'];
    }

    /**
     * Форма настройки виджета в админке
     */
    public function form($instance) {
        $title = !empty($instance['title']) ? $instance['title'] : '';
        $city_id = !empty($instance['city_id']) ? $instance['city_id'] : '';
        
        // Получаем все города
        $cities = get_posts(array(
            'post_type' => 'cities',
            'numberposts' => -1,
            'orderby' => 'title',
            'order' => 'ASC'
        ));
        ?>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('title')); ?>"><?php esc_html_e('Title:', 'storefront-child'); ?></label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>" 
                   name="<?php echo esc_attr($this->get_field_name('title')); ?>" 
                   type="text" value="<?php echo esc_attr($title); ?>">
        </p>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('city_id')); ?>"><?php esc_html_e('Select City:', 'storefront-child'); ?></label>
            <select class="widefat" id="<?php echo esc_attr($this->get_field_id('city_id')); ?>" 
                    name="<?php echo esc_attr($this->get_field_name('city_id')); ?>">
                <option value=""><?php esc_html_e('-- Select City --', 'storefront-child'); ?></option>
                <?php foreach ($cities as $city) : ?>
                    <option value="<?php echo esc_attr($city->ID); ?>" <?php selected($city_id, $city->ID); ?>>
                        <?php echo esc_html($city->post_title); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>
        <?php
    }

    /**
     * Сохранение настроек виджета
     */
    public function update($new_instance, $old_instance) {
        $instance = array();
        $instance['title'] = (!empty($new_instance['title'])) ? sanitize_text_field($new_instance['title']) : '';
        $instance['city_id'] = (!empty($new_instance['city_id'])) ? (int) $new_instance['city_id'] : 0;
        
        return $instance;
    }

    /**
     * Получение температуры города через API OpenWeatherMap
     */
    private function get_city_temperature($city_id) {
        $latitude = get_post_meta($city_id, '_latitude', true);
        $longitude = get_post_meta($city_id, '_longitude', true);
        
        if (empty($latitude) || empty($longitude)) {
            return false;
        }

        // API ключ для OpenWeatherMap
        $api_key = 'be380f8ad2aeb86c2902f90c251e5941';
        $api_url = "https://api.openweathermap.org/data/2.5/weather?lat={$latitude}&lon={$longitude}&units=metric&appid={$api_key}";
        
        // Кэшируем запросы на 30 минут для уменьшения нагрузки на API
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
}

/**
 * Регистрация виджета
 */
function storefront_child_register_widgets() {
    register_widget('City_Temperature_Widget');
}
add_action('widgets_init', 'storefront_child_register_widgets');