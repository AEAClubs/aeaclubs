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
 * @link https://wordpress.org/documentation/article/editing-wp-config-php/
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
define( 'AUTH_KEY',         '&AmBvEAW3:F`%zkl4+rV]{?(89J(d4)3VS{L2k[q+ie /0~4&-S|v@nI`G1jLv/i' );
define( 'SECURE_AUTH_KEY',  '=]GF)Nb0?@}!:e-orQS?kg#T#V.)Cn?{9%BJ ee#/Y,udREID.ihx+wI2#)Usx]|' );
define( 'LOGGED_IN_KEY',    '90EnIPktnW|Q*akk`=/5XJe4OO0.JR#94JP3+e5XkYG|*@tpwu4R@]boTz#c5O&>' );
define( 'NONCE_KEY',        ':JQ;]Yo6 Fq=@2^zCeAH0N*Zt[H<zg(eANJt2jy.A9599oya84,Rh]PVv=3/D_IQ' );
define( 'AUTH_SALT',        'LodaNmovhFrKVpsX@@B+$DsXBB~34KYKgjNb($<Np(y/O8?Q$S?s9:/5d:.|c6E(' );
define( 'SECURE_AUTH_SALT', '(mrwbTB=W08_t]p}6M84~4GQ=jOr>EGy.0)MmYZANdr96A1x  ;AF_}d9v+]t9qH' );
define( 'LOGGED_IN_SALT',   '>o1vn4b^YXuNQs-+nd}*kmy{P{RIFLcaEvbIw|p$9BB2t#[@a2jJ%xW#LE%zG!=P' );
define( 'NONCE_SALT',       'Gk,G8@H%.=q_^@|Wc%LHN9596cBlfKbx0m2I`M.#4)gpUNv*1m9]u,Mu&]j[9GlU' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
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
 * @link https://wordpress.org/documentation/article/debugging-in-wordpress/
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
