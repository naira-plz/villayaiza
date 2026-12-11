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
define( 'DB_NAME', 'villayaiza' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'tiger' );

/** Database hostname */
define( 'DB_HOST', 'database' );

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
define( 'AUTH_KEY',         '3:A1yaiVLsA<zdH2qzB11|hi6?3a|<@?YE&|Tx=dfT0+0MG@nOyl|EL#mhez,;YO' );
define( 'SECURE_AUTH_KEY',  'GV0_uRSu0Eu`[#~wL+GD#l.1ytI*.NbgmqTMBycWHRBi05lSJiFbS4wpRx`h05e(' );
define( 'LOGGED_IN_KEY',    '#&^iDR}~MU;/NMZ|WV;KB^s0z:H~gfqx066SB]kfo*,i+k](&K=p!,cQewFy/BHb' );
define( 'NONCE_KEY',        ':%QdnUW{k4E=S,Hnc:j]GDxv5C]Qi,CAw1G%q-)]Q04]5Bfw~P*e+C?i5>nbY,GG' );
define( 'AUTH_SALT',        ')y6s:@J3IK*S2eSx[izmw2_>=IP(]]?2G(85nITu]rf`NXj^vpHgYHnq!8g4X+*N' );
define( 'SECURE_AUTH_SALT', 'oB8jKj#Sya;GE.vA0lwlq1sN]VS?L-9j}_dsraxT?rKP_e<&s9dmA;KY`s-UI[Dr' );
define( 'LOGGED_IN_SALT',   ']u tiUowwpoV{zaOaG*Q?i_E$c9cC+,c6)<= -8?DcJtS!vDsqWQ!t%Yu`Fk-^QA' );
define( 'NONCE_SALT',       '+.|F.2Ikb>QdN+^iw81v*52_0=:)]2wl)50,8w;7I2An~Pl3oL3YXkQrJtI,O>yX' );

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
