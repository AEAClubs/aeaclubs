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
define( 'AUTH_KEY',         'F1*8@s;{0!lA0+VG#]q;%G;0)@j[Wr@gca{(>XYu;W-!avt`*F2a<DYIOyKG-(}=' );
define( 'SECURE_AUTH_KEY',  'Dzrv%KFYcef#I*=e*j%*;uT)~~>EYQoc5i_B(zMB<_%ch*=>P(H>#xqa@7i,Ry[Q' );
define( 'LOGGED_IN_KEY',    'T_JKE2X~+vRST;[a=r+7Q;y%1EvQeGiuN`xkSa7aPgqYlNb}&>KDx:ZNY2z(Wtg&' );
define( 'NONCE_KEY',        '*|E!sctpb(26qTs;W<M};,L.BL)e5UzkF&P:G ;zn |x2zk$NQM`d]vn[ymo3u@n' );
define( 'AUTH_SALT',        'fte]xLe{>K!yT:[AeKfSRZB5p$X,[x8L+#*oKE0Q4-Ba^ewW$<x8%)H.IzsKm 9M' );
define( 'SECURE_AUTH_SALT', '?,Y6S7VO!m*1$SuGuVlRdJ:I_/beOPEPQdTh^Cry!s(#5:&3d@?^>CZuDTw)g0wI' );
define( 'LOGGED_IN_SALT',   'v],Fl?b/{%vcu+B1Yi6YEhgyM]{sMp?~yY&Pko9e2oXuRqt5P]w7j=Q#kAR}}j<i' );
define( 'NONCE_SALT',       '`X0p:3Iw:ff!MCbNi96$Sgn%#4ntBM.F}R-~(|b(&Gk~`OV*KB,c-V8OVF20=3@3' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_skiandboard';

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
