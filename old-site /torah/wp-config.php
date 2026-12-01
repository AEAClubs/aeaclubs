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
define( 'DB_NAME', 'ss_dbname_4aodgg3mdb' );

/** Database username */
define( 'DB_USER', 'aeaclubs_wrd' );

/** Database password */
define( 'DB_PASSWORD', 'aeaclubs_wrd' );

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
define( 'AUTH_KEY',         '2Z2-P.IO`uX92zX)%9Qg2Ly(I?=~Z7CcVwjWFzWyyvhuLSLg5WZcIH.XtBK>@^ZY' );
define( 'SECURE_AUTH_KEY',  'F8B>;jJ8}tVWe/Tqvt7807b99D%vQ:cNO;oSuh^c2UQLE.{#ES%mU~b58W]%v1)0' );
define( 'LOGGED_IN_KEY',    '<W+?$4=xw:sz84E3J7LYbfg;4=XkH#n!mP*#h:6E%o@wx>ogB~2JNWjjqEusnHSX' );
define( 'NONCE_KEY',        'NKF?Q12uL X~bTSZy[0mF;qE+LGmfz<RW+GRlRR{2|OAww!r|(5~m84%{ke--Ut9' );
define( 'AUTH_SALT',        'a:fa4:4h0Z`5Qudu]*C|ENSw -Cay;U`~E;-reS_hcJCA}#_2]c3YQC7Q8Z.I}K%' );
define( 'SECURE_AUTH_SALT', '(H#0}v1aYBa7wKsxn.ZNdvYLtg=l7.mG,EsJ()UI,Vf|WbG2S*vS24>904R8YZD?' );
define( 'LOGGED_IN_SALT',   '-87hgu/6@fB ycSsssv54UH,Z0|{tV:f0!%WOBHQK`ku`[zUs[`umH5n_UZ}i]:&' );
define( 'NONCE_SALT',       'gqs ,RNktd7:3A;j-4)Aj0h_2eSxm17fz|,l,h7MBv9YK4/0&egaVnv)$9Yi9Ae3' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wpnew_';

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
