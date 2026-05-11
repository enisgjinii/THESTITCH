<?php
define( 'WP_CACHE', true );

/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the web site, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'u989225613_xVdVL' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
$wpdb_local_mysql_socket = '/Applications/XAMPP/xamppfiles/var/mysql/mysql.sock';
define( 'DB_HOST', file_exists( $wpdb_local_mysql_socket ) ? '127.0.0.1' : 'localhost' );

$wpdb_request_host = isset( $_SERVER['HTTP_HOST'] ) ? preg_replace( '/:\\d+$/', '', $_SERVER['HTTP_HOST'] ) : '';
if ( in_array( $wpdb_request_host, array( 'localhost', '127.0.0.1' ), true ) ) {
	define( 'WP_HOME', 'http://localhost/THESTITCH' );
	define( 'WP_SITEURL', 'http://localhost/THESTITCH' );
}

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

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
define( 'AUTH_KEY',          '}6fz@Isfar7~B(J.($F3LVsHV;VXgK))ee!L*mpN0gX.0,*An0_g#1;o/#C{B+=1' );
define( 'SECURE_AUTH_KEY',   'QbjvM[f?W@HR>gAju`SA&7s&#!O)u1s:Y]xCs%hm]G?S!TaPcBbYdiy!}hS(J$3_' );
define( 'LOGGED_IN_KEY',     '.pSk>&U7yPw+jDMnc%NsPu)cX1=+<`T3h )qjRf==LghXiO9yqE +jX)%{xv`YVV' );
define( 'NONCE_KEY',         'rfyD?IBAf/lN5XoS:;C_o,8A*y?!A+!!.q^)/uyG6!XuhF_3i;i-|cKl/{/lFxCs' );
define( 'AUTH_SALT',         '<9-IzhWS_NNOc^meE8]8}p5VBa3=*kcvL3/8YQXm6^rJD2L%[7m3&b]BuVx*6]1+' );
define( 'SECURE_AUTH_SALT',  'i3ct`3E.EGgK.{#!_Kyh0$ZJ `H!Oh94Sa_#s&P_5YvY<X-XCfpcm&?P[kzxmW`X' );
define( 'LOGGED_IN_SALT',    'ZO#_8lV&x0j#k}rPJP9FL+~;F:?)A>.i(bD4ryrZyjvUKX~M4rh[>B&}h_MA)N{y' );
define( 'NONCE_SALT',        'TT]Y3;C(hz]U;~GZM=_O.].mU-Hb-2 b1gD(^]%z;3IpTd0VBGO)r_qiP|igk17#' );
define( 'WP_CACHE_KEY_SALT', '+s+dl#+kw.7BoBma$BTD3Qr~qt@<&w;-(fylFlF:p4{*-9_@!g)ha5HKA(@7GoY7' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


/* Add any custom values between this line and the "stop editing" line. */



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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

define( 'FS_METHOD', 'direct' );
define( 'COOKIEHASH', 'e06263be7d810d0aa4d2493cf7357a4d' );
define( 'WP_AUTO_UPDATE_CORE', 'minor' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
