<?php
	
load_template( get_template_directory() . '/inc/TGM/class-tgm-plugin-activation.php' );

/**
 * Recommended plugins.
 */
function waste_management_firm_register_recommended_plugins() {
	$plugins = array(
		array(
			'name'             => __( 'Ovation Elements', 'waste-management-firm' ),
			'slug'             => 'ovation-elements',
			'required'         => false,
			'force_activation' => false,
		)
	);
	$config = array();
	waste_management_firm_tgmpa( $plugins, $config );
}
add_action( 'tgmpa_register', 'waste_management_firm_register_recommended_plugins' );