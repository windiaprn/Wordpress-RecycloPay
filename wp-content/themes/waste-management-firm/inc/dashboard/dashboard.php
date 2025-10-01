<?php

add_action( 'admin_menu', 'waste_management_firm_gettingstarted' );
function waste_management_firm_gettingstarted() {
	add_theme_page( esc_html__('Begin Installation', 'waste-management-firm'), esc_html__('Begin Installation', 'waste-management-firm'), 'edit_theme_options', 'waste-management-firm-guide-page', 'waste_management_firm_guide');
}

if ( ! defined( 'WASTE_MANAGEMENT_FIRM_SUPPORT' ) ) {
define('WASTE_MANAGEMENT_FIRM_SUPPORT',__('https://wordpress.org/support/theme/waste-management-firm/','waste-management-firm'));
}
if ( ! defined( 'WASTE_MANAGEMENT_FIRM_REVIEW' ) ) {
define('WASTE_MANAGEMENT_FIRM_REVIEW',__('https://wordpress.org/support/theme/waste-management-firm/reviews/','waste-management-firm'));
}
if ( ! defined( 'WASTE_MANAGEMENT_FIRM_LIVE_DEMO' ) ) {
define('WASTE_MANAGEMENT_FIRM_LIVE_DEMO',__('https://trial.ovationthemes.com/recycling-energy/','waste-management-firm'));
}
if ( ! defined( 'WASTE_MANAGEMENT_FIRM_BUY_PRO' ) ) {
define('WASTE_MANAGEMENT_FIRM_BUY_PRO',__('https://www.ovationthemes.com/products/recycling-energy-wordpress-theme','waste-management-firm'));
}
if ( ! defined( 'WASTE_MANAGEMENT_FIRM_PRO_DOC' ) ) {
define('WASTE_MANAGEMENT_FIRM_PRO_DOC',__('https://trial.ovationthemes.com/docs/ot-recycling-energy-pro-doc/','waste-management-firm'));
}
if ( ! defined( 'WASTE_MANAGEMENT_FIRM_FREE_DOC' ) ) {
define('WASTE_MANAGEMENT_FIRM_FREE_DOC',__('https://trial.ovationthemes.com/docs/waste-management-firm-free-doc/','waste-management-firm'));
}
if ( ! defined( 'WASTE_MANAGEMENT_FIRM_THEME_NAME' ) ) {
define('WASTE_MANAGEMENT_FIRM_THEME_NAME',__('Premium Waste Management Firm Theme','waste-management-firm'));
}
if ( ! defined( 'WASTE_MANAGEMENT_FIRM_BUNDLE_LINK' ) ) {
define('WASTE_MANAGEMENT_FIRM_BUNDLE_LINK',__('https://www.ovationthemes.com/products/wordpress-bundle','waste-management-firm'));
}
/**
 * Theme Info Page
 */
function waste_management_firm_guide() {

	// Theme info
	$return = add_query_arg( array()) ;
	$theme = wp_get_theme( '' ); ?>

	<div class="getting-started__header">
		<div class="header-box-left">
			<h2><?php echo esc_html( $theme ); ?></h2>
			<p><?php esc_html_e('Version: ', 'waste-management-firm'); ?><?php echo esc_html($theme['Version']);?></p>
		</div>
		<div class="header-box-right">
			<div class="btn_box">
				<a class="button-primary" href="<?php echo esc_url( WASTE_MANAGEMENT_FIRM_FREE_DOC ); ?>" target="_blank"><?php esc_html_e('Documentation', 'waste-management-firm'); ?></a>
				<a class="button-primary" href="<?php echo esc_url( WASTE_MANAGEMENT_FIRM_SUPPORT ); ?>" target="_blank"><?php esc_html_e('Support', 'waste-management-firm'); ?></a>
				<a class="button-primary" href="<?php echo esc_url( WASTE_MANAGEMENT_FIRM_REVIEW ); ?>" target="_blank"><?php esc_html_e('Review', 'waste-management-firm'); ?></a>
			</div>
		</div>
	</div>

	<div class="wrap getting-started">
		<div class="box-container">
			<div class="box-left-main">
				<div class="leftbox">
					<h3><?php esc_html_e('Documentation','waste-management-firm'); ?></h3>
					<p><?php $theme = wp_get_theme(); 
						echo wp_kses_post( apply_filters( 'description', esc_html( $theme->get( 'Description' ) ) ) );
					?></p>

					<h4><?php esc_html_e('Edit Your Site','waste-management-firm'); ?></h4>
					<p><?php esc_html_e('Now create your website with easy drag and drop powered by gutenburg.','waste-management-firm'); ?></p>
					<a class="button-primary" href="<?php echo esc_url( admin_url() . 'site-editor.php' ); ?>" target="_blank"><?php esc_html_e('Edit Your Site','waste-management-firm'); ?></a>

					<h4><?php esc_html_e('Visit Your Site','waste-management-firm'); ?></h4>
					<p><?php esc_html_e('To check your website click here','waste-management-firm'); ?></p>
					<a class="button-primary" href="<?php echo esc_url( home_url() ); ?>" target="_blank"><?php esc_html_e('Visit Your Site','waste-management-firm'); ?></a>

					<h4><?php esc_html_e('Theme Documentation','waste-management-firm'); ?></h4>
					<p><?php esc_html_e('Check the theme documentation to easily set up your website.','waste-management-firm'); ?></p>
					<a class="button-primary" href="<?php echo esc_url( WASTE_MANAGEMENT_FIRM_FREE_DOC ); ?>" target="_blank"><?php esc_html_e('Documentation','waste-management-firm'); ?></a>
				</div>
       	</div>
			<div class="box-right-main">
				<h3><?php echo esc_html(WASTE_MANAGEMENT_FIRM_THEME_NAME); ?></h3>
				<img class="waste_management_firm_img_responsive" style="width: 100%;" src="<?php echo esc_url( $theme->get_screenshot() ); ?>" />
				<div class="pro-links">
					<div class="pro-links-inner">
						<a class="button-primary livedemo" href="<?php echo esc_url( WASTE_MANAGEMENT_FIRM_LIVE_DEMO ); ?>" target="_blank"><?php esc_html_e('Live Demo', 'waste-management-firm'); ?></a>
						<a class="button-primary buynow" href="<?php echo esc_url( WASTE_MANAGEMENT_FIRM_BUY_PRO ); ?>" target="_blank"><?php esc_html_e('Buy Now', 'waste-management-firm'); ?></a>
						<a class="button-primary docs" href="<?php echo esc_url( WASTE_MANAGEMENT_FIRM_PRO_DOC ); ?>" target="_blank"><?php esc_html_e('Documentation', 'waste-management-firm'); ?></a>
					</div>
						<a class="button-primary bundle-btn" href="<?php echo esc_url( WASTE_MANAGEMENT_FIRM_BUNDLE_LINK ); ?>" target="_blank"><?php esc_html_e('WordPress Theme Bundle (120+ Themes at Just $89)', 'waste-management-firm'); ?></a>
				</div>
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
		</div>
	</div>

<?php }?>