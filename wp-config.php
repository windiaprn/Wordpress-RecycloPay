<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the website, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'wordpress' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication unique keys and salts.
 *
 * Change these to different unique phrases! You can generate these using
 * the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}.
 *
 * You can change these at any point in time to invalidate all existing cookies.
 * This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         'EKd+Ao8ud:Ipbx6+|$]&.I$}=y:Y6>~ipeT~&DwV,mmYyN#>be6e#{GTxk9,d,3C' );
define( 'SECURE_AUTH_KEY',  '|WN5d6_v:!+uJyMNSW`[s3UqjsluUmZ_75`tnR@93Tr9<:O~pH8px^={WWedY$,?' );
define( 'LOGGED_IN_KEY',    '~OaH~:VVY ihR|a9}?CZhdz$}DX|=Lu&8r6A7@PBKiN9%0|35b2GCEmWmqW,<LzF' );
define( 'NONCE_KEY',        'f^!x3vY-o)wsS^i!xxW+:0Ob$19S)otKbn#4BwBD1_Lz:.sN=zyxJzk5-1qcZ;>n' );
define( 'AUTH_SALT',        '>sCh+}bD 7IC]%Wfx3xigy@-,DGP1x8EA)^#24eOGXMCo8@_@u}TAqh]kJqlT29o' );
define( 'SECURE_AUTH_SALT', 't5a>!r]&;kjf9spaQ^qirpi}UsvRf3@@h~DdQ3Ps}=[nvJsC8g9qMxp#P+8wIf#>' );
define( 'LOGGED_IN_SALT',   'JjMJuUS/xBK&-LrAcV7UI8:iWhl)batVFn#@$_{,(;^BI^pB2`XAO_^70%nje<u,' );
define( 'NONCE_SALT',       'Fc!j|ZF]fX}ORE+^ H6I+#X*=aUlzOg3*U#J5=XVN|$oE?c@n8VP)V2AD _5NXCe' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 *
 * At the installation time, database tables are created with the specified prefix.
 * Changing this value after WordPress is installed will make your site think
 * it has not been installed.
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/#table-prefix
 */
$table_prefix = 'wp_';

/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the documentation.
 *
 * @link https://developer.wordpress.org/advanced-administration/debug/debug-wordpress/
 */
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
