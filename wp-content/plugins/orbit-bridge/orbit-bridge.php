<?php
/**
 * Plugin Name: ORBIT Bridge
 * Description: Connects the ORBIT WordPress marketing site to the protected ORBIT PHP app.
 * Version: 0.1.0
 * Author: ORBIT
 * Requires at least: 6.8
 * Requires PHP: 8.4
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

define('ORBIT_BRIDGE_VERSION', '0.1.0');
define('ORBIT_BRIDGE_OPTION_APP_URL', 'orbit_bridge_app_url');

add_action('admin_menu', static function (): void {
    add_options_page(
        'ORBIT Bridge',
        'ORBIT Bridge',
        'manage_options',
        'orbit-bridge',
        'orbit_bridge_render_settings_page'
    );
});

add_action('admin_init', static function (): void {
    register_setting('orbit_bridge_settings', ORBIT_BRIDGE_OPTION_APP_URL, [
        'type' => 'string',
        'sanitize_callback' => 'esc_url_raw',
        'default' => 'https://app.example.com',
    ]);
});

function orbit_bridge_render_settings_page(): void
{
    if (!current_user_can('manage_options')) {
        return;
    }

    ?>
    <div class="wrap">
        <h1>ORBIT Bridge</h1>
        <form method="post" action="options.php">
            <?php settings_fields('orbit_bridge_settings'); ?>
            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row"><label for="orbit_bridge_app_url">App URL</label></th>
                    <td>
                        <input name="<?php echo esc_attr(ORBIT_BRIDGE_OPTION_APP_URL); ?>" id="orbit_bridge_app_url" type="url" class="regular-text" value="<?php echo esc_attr(get_option(ORBIT_BRIDGE_OPTION_APP_URL, 'https://app.example.com')); ?>">
                        <p class="description">Example: https://app.yourdomain.com</p>
                    </td>
                </tr>
            </table>
            <?php submit_button(); ?>
        </form>
    </div>
    <?php
}

add_shortcode('orbit_cta', static function (array $atts = []): string {
    $atts = shortcode_atts([
        'text' => 'Find Your People',
        'path' => '/register',
        'class' => 'orbit-cta',
    ], $atts, 'orbit_cta');

    $baseUrl = rtrim((string) get_option(ORBIT_BRIDGE_OPTION_APP_URL, 'https://app.example.com'), '/');
    $path = '/' . ltrim((string) $atts['path'], '/');
    $url = esc_url($baseUrl . $path);
    $text = esc_html((string) $atts['text']);
    $class = esc_attr((string) $atts['class']);

    return sprintf('<a class="%s" href="%s">%s</a>', $class, $url, $text);
});
