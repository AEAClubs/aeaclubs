<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the
 * installation. You don't have to use the web site, you can
 * copy this file to "wp-config.php" and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * MySQL settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://codex.wordpress.org/Editing_wp-config.php
 *
 * @package WordPress
 */

// ** MySQL settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define('DB_NAME', 'ss_dbname_4aodgg3mdb');

/** MySQL database username */
define('DB_USER', 'arC6832QDt9YD43');

/** MySQL database password */
define('DB_PASSWORD', 'hdAhiTRl8xjGLL7Y');

/** MySQL hostname */
define('DB_HOST', 'aeaclubs.ipowermysql.com');

/** Database Charset to use in creating database tables. */
define('DB_CHARSET', 'utf8');

/** The Database Collate type. Don't change this if in doubt. */
define('DB_COLLATE', '');

/**#@+
 * Authentication Unique Keys and Salts.
 *
 * Change these to different unique phrases!
 * You can generate these using the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}
 * You can change these at any point in time to invalidate all existing cookies. This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define('AUTH_KEY', 'LLgq;]OXHi|=siw$aSOa+JHOvfZTElzHOzbq]xj)=Y%y]wrHqmuC|JhtUGLGDGQRJCgg(CAMRX/k%adkCl-LqGrGH[T&[lR/_U!rGzNq^?<tn^c_Jwtc?EaX+d;nZ$u/');
define('SECURE_AUTH_KEY', '|Y]F&Bp!V?eiD]d&s@-B[+Bhg{J)QFQVXwn!RN*L[)a%]Vaeq_Q_AVZqBn}mznP+$*$x|[XWLR&([al![O;=zv%ONa*dM{D|b<|;>rNFNfEY^TYfJ!mG||?tQas(QL$y');
define('LOGGED_IN_KEY', 'C+%qO^i(hp(!gMi)ixeHsBedTZ;G_[lufdIpYlBFWVB={P@xAb[KCBjjRR+^dChCtvq!aYQ*/ZwnEgRoPZkH{m%AIrQ_/DU$nLUJ&@Q}C>_[gke$aUJa!FNb&}Co)hP_');
define('NONCE_KEY', 'z&eBcczb=<HzXCouzhypt;Sf-v&iqnB;/)/lC[B(N?-_s>DQQ^)xffu>*-*%n>QpYU)WG$|upN$}JsAeZZ^fVkJ?zR%/^hU>bdQ}uQSMC/<Y+azXDC>VRx&&z;Nx&+<e');
define('AUTH_SALT', 'Jbjo(=F|(EYsTP]!TVlrJ/pWhok|LFXsR*cPUk>O%OpMb?Zy}L;A<^Ko&kvQ(S({dU+CIzKDjzgOpI?O%gdZ>tol|erWe(dvDAKUld+]s]WCgI-k)aa$)}uibrcoxA_S');
define('SECURE_AUTH_SALT', 'Pj?NJ*E^zSnF/ALNW^dglN-tb]yjHYsSGJArE-T|YNGtP$KuL$?EBSu!qLu-Fo*nMnW;jax|ngtJaSlImJeJPy]S(jG^n{z{IDs@(RaY|Pdl<KPum{P?i!$AMCbW=NJf');
define('LOGGED_IN_SALT', '*h^)XsxJwYR%<v;xORWwYm[(DJH&Bh$xn{D^b!T%]LyuOx^G$SEt;ax-_mrA-rNfA>nax@RhYH$Ubt/TM{%><|-Up(ItWq-KZqLkLs!-uOGc]Gsz-I]dRq@pjxkcx&>A');
define('NONCE_SALT', '+>(jVwPxq{xApf$Z;gfnbCCez-DzycBcK%_;MmrhJ{{EzjdgSx|;^lUnJ=fcUqLXxgQMenVS{nF$<ggWjW/rq]on@AeOl}cTrxD^DZz}Sr!hU@h^pQk|vLNY^E}$cK;;');

/**#@-*/

/**
 * WordPress Database Table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_rhzi_';

/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the Codex.
 *
 * @link https://codex.wordpress.org/Debugging_in_WordPress
 */
define('WP_DEBUG', false);

/* That's all, stop editing! Happy blogging. */

/** Absolute path to the WordPress directory. */
if ( !defined('ABSPATH') )
	define('ABSPATH', dirname(__FILE__) . '/');

/** Sets up WordPress vars and included files. */
require_once(ABSPATH . 'wp-settings.php');
