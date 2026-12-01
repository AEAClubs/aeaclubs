<?php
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
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define('DB_NAME', 'ipw_aeac_wordpressdb_001');

/** Database username */
define( 'DB_USER', 'rackets' );

/** Database password */
define( 'DB_PASSWORD', '1likePickelBall!' );

/** Database hostname */
define( 'DB_HOST', 'aeaclubs.ipowermysql.com' );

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
define( 'AUTH_KEY',         'CF &JR*H<m10g/jS6+2T%{9:nprJrO^kq(&)hgTogHY1l{wwq(73Fx,PF>3^Pdh-' );
define( 'SECURE_AUTH_KEY',  'tnoLM<}hV^[k_fx=C?Ivx<P7[jvn3{tY|=.x&mvsBhqG~8_b5D;ULj3w+!(zcabn' );
define( 'LOGGED_IN_KEY',    'mu%|Nv]S+0fHGTQvEh0zE~ZUpW2),s_{TFcff?#X2/v<7[@]9c.Or%H:J<*XqKpx' );
define( 'NONCE_KEY',        ']h<wF}$HvZ>d`D-pIjA+Ah1m>5upj*X/1f:pZp3U4pL&5&fPGuZq=rk8HoUPM4-I' );
define( 'AUTH_SALT',        '}iC1h/JB Ni7Udl>YoS4k5N>aQRCu.k*,7|Z7&G]kPpb_l`5EGlz0z9R@G]e:jWi' );
define( 'SECURE_AUTH_SALT', '-,Z>o$R#E[b 3a#$x6~6@BvI`AGm{E$wEN3w~bKAKk~Q($!yJC5Vczq=(Imc%kUL' );
define( 'LOGGED_IN_SALT',   'Mk7?}J!ZfunhOYc{FF+X]00j()qpFomo-Hj!~VZqM?v&^>jA6n~Fnm)E{UPg-x{#' );
define( 'NONCE_SALT',       'Np$X4mpw1%[S:%9!w>*8~jedSRZ(rc)#!F%=_OgW[lE/i}4oT=:d_=]Xl=/SNdul' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_outdoorsclubcos';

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
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
