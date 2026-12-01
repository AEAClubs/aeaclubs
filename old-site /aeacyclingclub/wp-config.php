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
define( 'AUTH_KEY',         'OqI)ZSs]8G&PeNz!mQF#QQVx!wI{=4*=@@msQQ?7ZrW=D]lS$lfVM-[X`?oaj<1!' );
define( 'SECURE_AUTH_KEY',  '5W[TQ-V]Z-1FYFFIr{xCry%7D:z6hS2}(#e*6MG3~Sv|/Z7ZO{-^I8Ff6+ 3s5M_' );
define( 'LOGGED_IN_KEY',    'y1#DDT.xYYU3Qiv,Y<T#1`J/h#dq(n6,y;8>8N{nH`^h7IJgQFb/rFZFer9yCfsg' );
define( 'NONCE_KEY',        '-U&y&ed$Yk]:0%$$(Dd+`A^le0HFs !=n.56bCR`-~N8B[7]nfa<PSv+G478WH#f' );
define( 'AUTH_SALT',        '9h(oiKlQ&8AZ>-B{AsfNB3VzrLp7e=^@D o(x h;K=_HM. p29AcjJBk:7)#+JMq' );
define( 'SECURE_AUTH_SALT', '2aknTcd4*!P,WDB5XA99ea~SPpcG8QUUSps:DU_5tc=8ibK5pf>wZBWQ&u5=nwd[' );
define( 'LOGGED_IN_SALT',   'Nv._?KB+,k(-:g-55BR[/,-ISL@vpToIK^ClLTT`*0]?RSh?@deotxMr*-e]AFYY' );
define( 'NONCE_SALT',       's<oOJX:OyLbh]ZzPnk!1S1zD~u2-Wzt4tJ+lZ6) (IFFXK,0&s}G:G.K%Y<ZLO9{' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_cycling';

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
