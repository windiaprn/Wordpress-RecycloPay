<?php 

function waste_management_firm_add_admin_menu() {
    add_menu_page(
        'Theme Settings', // Page title
        'Theme Settings', // Menu title
        'manage_options', // Capability
        'waste-management-firm-theme-settings', // Menu slug
        'waste_management_firm_settings_page' // Function to display the page
    );
}
add_action( 'admin_menu', 'waste_management_firm_add_admin_menu' );

function waste_management_firm_settings_page() {
    ?>
    <div class="wrap">
        <h1><?php esc_html_e( 'Theme Settings', 'waste-management-firm' ); ?></h1>
        <form action="options.php" method="post">
            <?php
            settings_fields( 'waste_management_firm_settings_group' );
            do_settings_sections( 'waste-management-firm-theme-settings' );
            submit_button();
            ?>
        </form>
    </div>
    <?php
}

function waste_management_firm_register_settings() {
    register_setting( 'waste_management_firm_settings_group', 'waste_management_firm_enable_animations' );

    add_settings_section(
        'waste_management_firm_settings_section',
        __( 'Animation Settings', 'waste-management-firm' ),
        null,
        'waste-management-firm-theme-settings'
    );

    add_settings_field(
        'waste_management_firm_enable_animations',
        __( 'Enable Animations', 'waste-management-firm' ),
        'waste_management_firm_enable_animations_callback',
        'waste-management-firm-theme-settings',
        'waste_management_firm_settings_section'
    );
}
add_action( 'admin_init', 'waste_management_firm_register_settings' );

function waste_management_firm_enable_animations_callback() {
    $checked = get_option( 'waste_management_firm_enable_animations', true );
    ?>
    <input type="checkbox" name="waste_management_firm_enable_animations" value="1" <?php checked( 1, $checked ); ?> />
    <?php
}

