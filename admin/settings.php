<?php
if (!defined('ABSPATH')) {
    exit;
}

/*Settings page added*/ 

function pga_top_notice_add_admin_menu() {
    add_options_page(
        'Top Notice Settings',       // Page Title
        'Top Notice',                // Menu Title
        'manage_options',            // Capability 
        'pga_top-notice-settings',       // Menu Slug
        'pga_top_notice_options_page'    // Callback Function
    );
}
add_action('admin_menu', 'pga_top_notice_add_admin_menu');

/* Database setting registered */

function pga_top_notice_settings_init() {
    register_setting(
        'pga_top_notice_group',
        'pga_top_notice_text',
        array(
            'type'              => 'string',
            'sanitize_callback' => 'sanitize_text_field', 
            'default'           => 'Working Hours of Our Company: (9:00 AM - 6:00 PM)'
        )
    );

    add_settings_section(
        'pga_top_notice_section',
        'Homepage Notice Configuration',
        null,
        'pga_top-notice-settings'
    );

    add_settings_field(
        'pga_top_notice_field',
        'Notice Text',
        'pga_pga_top_notice_field_render',
        'pga_top-notice-settings',
        'pga_top_notice_section'
    );
}
add_action('admin_init', 'pga_top_notice_settings_init');

/* Input box  HTML*/ 

function pga_pga_top_notice_field_render() {
    $notice_text = get_option('pga_top_notice_text', 'Working Hours of Our Company: (9:00 AM - 6:00 PM)');
    ?>
    <input type="text" name="pga_top_notice_text" value="<?php echo esc_attr($notice_text); ?>" class="regular-text" style="width: 100%; max-width: 500px;">
    <p class="description">Enter the notice text you want to display on the homepage.</p>
    <?php
}

/* Settings Page layout */ 

function pga_top_notice_options_page() {
    ?>
    <div class="wrap">
        <h1>Top Notice for Homepage Settings</h1>
        <form action="options.php" method="post">
            <?php
            settings_fields('pga_top_notice_group');
            do_settings_sections('pga_top-notice-settings');
            submit_button('Save Notice');
            ?>
        </form>
    </div>
    <?php
}
