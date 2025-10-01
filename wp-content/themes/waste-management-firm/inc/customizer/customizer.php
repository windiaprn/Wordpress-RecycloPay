<?php
/**
 * Waste Management Firm: Customizer
 *
 * @subpackage Waste Management Firm
 * @since 1.0
 */

function waste_management_firm_customize_register( $wp_customize ) {

	wp_enqueue_style('customizercustom_css', esc_url( get_template_directory_uri() ). '/inc/customizer/customizer.css');

	// Pro Section
 	$wp_customize->add_section('waste_management_firm_pro', array(
        'title'    => __('WASTE MANAGEMENT FIRM PREMIUM', 'waste-management-firm'),
        'priority' => 1,
    ));
    $wp_customize->add_setting('waste_management_firm_pro', array(
        'default'           => null,
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control(new Waste_Management_Firm_Pro_Control($wp_customize, 'waste_management_firm_pro', array(
        'label'    => __('WASTE MANAGEMENT FIRM PREMIUM', 'waste-management-firm'),
        'section'  => 'waste_management_firm_pro',
        'settings' => 'waste_management_firm_pro',
        'priority' => 1,
    )));
}
add_action( 'customize_register', 'waste_management_firm_customize_register' );


define('WASTE_MANAGEMENT_FIRM_PRO_LINK',__('https://www.ovationthemes.com/products/recycling-energy-wordpress-theme','waste-management-firm'));

define('WASTE_MANAGEMENT_FIRM_BUNDLE_BTN',__('https://www.ovationthemes.com/products/wordpress-bundle','waste-management-firm'));

/* Pro control */
if (class_exists('WP_Customize_Control') && !class_exists('Waste_Management_Firm_Pro_Control')):
    class Waste_Management_Firm_Pro_Control extends WP_Customize_Control{

    public function render_content(){?>
        <label style="overflow: hidden; zoom: 1;">
	        <div class="col-md upsell-btn">
                <a href="<?php echo esc_url( WASTE_MANAGEMENT_FIRM_PRO_LINK ); ?>" target="blank" class="btn btn-success btn"><?php esc_html_e('UPGRADE WASTE MANAGEMENT FIRM PREMIUM','waste-management-firm');?> </a>
	        </div>
            <div class="col-md">
                <img class="waste_management_firm_img_responsive " src="<?php echo esc_url(get_template_directory_uri()); ?>/screenshot.png">
            </div>
	        <div class="col-md">
                <ul style="padding-top:10px">
                    <li class="upsell-waste_management_firm"> <div class="dashicons dashicons-yes"></div> <?php esc_html_e('Responsive Design', 'waste-management-firm');?> </li>                 
                    <li class="upsell-waste_management_firm"> <div class="dashicons dashicons-yes"></div> <?php esc_html_e('Demo Importer', 'waste-management-firm');?> </li>
                    <li class="upsell-waste_management_firm"> <div class="dashicons dashicons-yes"></div> <?php esc_html_e('Section Reordering', 'waste-management-firm');?> </li>
                    <li class="upsell-waste_management_firm"> <div class="dashicons dashicons-yes"></div> <?php esc_html_e('Contact Page Template', 'waste-management-firm');?> </li>
                    <li class="upsell-waste_management_firm"> <div class="dashicons dashicons-yes"></div> <?php esc_html_e('Multiple Blog Layouts', 'waste-management-firm');?> </li>
                    <li class="upsell-waste_management_firm"> <div class="dashicons dashicons-yes"></div> <?php esc_html_e('Unlimited Color Options', 'waste-management-firm');?> </li>
                    <li class="upsell-waste_management_firm"> <div class="dashicons dashicons-yes"></div> <?php esc_html_e('Cross Browser Support', 'waste-management-firm');?> </li>
                    <li class="upsell-waste_management_firm"> <div class="dashicons dashicons-yes"></div> <?php esc_html_e('Detailed Documentation Included', 'waste-management-firm');?> </li>
                    <li class="upsell-waste_management_firm"> <div class="dashicons dashicons-yes"></div> <?php esc_html_e('WPML Compatible (Translation Ready)', 'waste-management-firm');?> </li>
                    <li class="upsell-waste_management_firm"> <div class="dashicons dashicons-yes"></div> <?php esc_html_e('Woo-commerce Compatible', 'waste-management-firm');?> </li>
                    <li class="upsell-waste_management_firm"> <div class="dashicons dashicons-yes"></div> <?php esc_html_e('Full Support', 'waste-management-firm');?> </li>
                    <li class="upsell-waste_management_firm"> <div class="dashicons dashicons-yes"></div> <?php esc_html_e('10+ Sections', 'waste-management-firm');?> </li>
                    <li class="upsell-waste_management_firm"> <div class="dashicons dashicons-yes"></div> <?php esc_html_e('SEO Friendly', 'waste-management-firm');?> </li>
                    <li class="upsell-waste_management_firm"> <div class="dashicons dashicons-yes"></div> <?php esc_html_e('Supper Fast', 'waste-management-firm');?> </li>
                </ul>
        	</div>
            <div class="col-md upsell-btn upsell-btn-bottom">
                <a href="<?php echo esc_url( WASTE_MANAGEMENT_FIRM_BUNDLE_BTN ); ?>" target="blank" class="btn btn-success btn"><?php esc_html_e('WP Theme Bundle (120+ Themes)','waste-management-firm');?> </a>
            </div>
        </label>
    <?php } }
endif;