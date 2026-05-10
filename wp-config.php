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
define( 'DB_NAME', 'cherry_db' );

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
define( 'AUTH_KEY',         '.ry`BW<f#%X@WI^}z;!A:l169zZ08G,Jp[wz$,2.lm0pl*+pi~TO,HchyWz?V;iS' );
define( 'SECURE_AUTH_KEY',  'o*25gl6Wlk![2lxk X^?o FQRYV<gk[n6TSu+KZjCxRPkt=*6.eudaHT@Nl`e-jB' );
define( 'LOGGED_IN_KEY',    'aatWuJLpV0p@7d#/=t9&hqpsV].Oph:@RoN|O7oAj&IZe`bm2<PKu-1uwL2)=LwO' );
define( 'NONCE_KEY',        '*,Aj)M~8RptS;CYeFo!S]gLdsNVeqkE)^y}HBUHs&F9<TZ/A:#A7<Tq3W&*^$o3+' );
define( 'AUTH_SALT',        'Ns(}YR?Xla~b;!sp?|ux@t:s,iMoiKxsWA_LdB%$i<8@P(%)JA%:vFBE]X7I4?zc' );
define( 'SECURE_AUTH_SALT', 'F!!qY_-JJM[AZ4k+lGlX=!L3JMK]PP{~a{vJCffp`GX c:m}`8i,ziwN_4}_i#Ni' );
define( 'LOGGED_IN_SALT',   'J,?1P<#!ArY^o$*NSCX`p<rlpVBI]FQEu$T+XS~-ngdeGak;$7/shnKybQ`&V,^~' );
define( 'NONCE_SALT',       'Tp7#7);*sPZYmhMU-s|88z:+`]E6_y{^#Ma93&TCF#Cne6UK:~_{ivc!5]_ox(ay' );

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
