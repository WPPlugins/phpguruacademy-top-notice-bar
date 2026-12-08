<?php
/**
 * Plugin Name:       PHPGuruAcademy Top Notice Bar
 * Description:       A plugin to display notice on the homepage.
 * Version:           1.0.0
 * Author:            Dipti Sahay
 * Author URI:        https://phpguruacademy.com/
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       phpguruacademy-top-notice-bar
 */

// Exit if accessed directly to ensure security against unauthorized direct file access
if (!defined('ABSPATH')) {
    exit;
}

require_once plugin_dir_path(__FILE__) . 'admin/settings.php';

/**
 * Displays notice bar on the homepage
 */

function pga_top_notice_homepage() {
    
    if (is_front_page()) {

    $notice_text = get_option('pga_top_notice_text', 'Working Hours of Our Company: (9:00 AM - 6:00 PM)');

        ?>
        <div id="top-notice" class="top-notice-banner-block">
            <p class="top-notice-working-hrs"><?php echo esc_html($notice_text); ?></p>
        </div>
        <?php
    }
}

/**
 * Hook the custom function into the 'wp_body_open' and enqueue style
 */
add_action('wp_body_open', 'pga_top_notice_homepage');


function pga_top_notice_enqueue_styles() {
    if (is_front_page()) {
        wp_enqueue_style(
            'pga-top-notice-style',
            plugin_dir_url(__FILE__) . 'assets/css/style.css',
            array(),
            '1.0.0'
        );
    }
}
add_action('wp_enqueue_scripts', 'pga_top_notice_enqueue_styles');
