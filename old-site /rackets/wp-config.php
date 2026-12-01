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
define( 'AUTH_KEY',         '7insbYvXF@S_7#ZP~%@?lkyu;; f1JIMzO@e+FATX9;?X~_Gr-N#%N mB^G~e[AL' );
define( 'SECURE_AUTH_KEY',  '/mx9:8xtp/>(E0#8:6!R$B+X$;qbLP{)>P<dB)yJ+L`>=4a).><dYMDckT`M?&dB' );
define( 'LOGGED_IN_KEY',    'z5{WE22)!Qz-?ar$#e`TA`#RLHK:5.j#LrXIF1~*U6ZKhljOly&pcb9k~LOOz^1W' );
define( 'NONCE_KEY',        '|1]6?2IOj.%>-|S=^XNIUD%s@4-S^+tF=:0!:SF~m?I;D?cY?WuJq-K:eVu-F=}v' );
define( 'AUTH_SALT',        'a)6^c54@#1k65wuvr)Z7>Of_0vaJ#dUYRuVa=&9kE<QVs$YI555UR,NjHER]Lo|U' );
define( 'SECURE_AUTH_SALT', '/Mo$=SVPA.-}^Aei5+3deLl7SP#V[zrN2N.>]*.m<_~Do7&%TzXB}g+zWlJICx!=' );
define( 'LOGGED_IN_SALT',   '1n1MwWRTGYfyMUuOhA/)P.+~C J=nBOP.=*TLNkLy0snMv%8bHoh2g]79hGLd>!+' );
define( 'NONCE_SALT',       'TCPoF%TDB>rUJY+Us8x6K]i7;!PLSA,$+$d2$1i8fG)*A-V;CjkL.9@S$c*q{o%v' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_rackets';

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
