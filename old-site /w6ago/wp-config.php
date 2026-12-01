<?php
define('WP_MEMORY_LIMIT', '64M');



// ** MySQL settings ** //
/** The name of the database for WordPress */
define('DB_NAME', 'aeaclubs_y8ud_bohdqoddoftxmahbol');

/** MySQL database username */
define('DB_USER', 'clynagtghedabkqt');

/** MySQL database password */
define('DB_PASSWORD', 'ReIhiXdZ214A8sX');

/** MySQL hostname */
define('DB_HOST', 'aeaclubs.ipowermysql.com');

/** Database Charset to use in creating database tables. */
define('DB_CHARSET', 'utf8');

/** The Database Collate type. Don't change this if in doubt. */
define('DB_COLLATE', '');

define('AUTH_KEY',         '9bIgaN+;2=#|j(jD8qS7@j-+*3xkMLWP`+,%z/L#X*^kZ#5l](z|MB6)*3mVFhXi');
define('SECURE_AUTH_KEY',  'mh3h:uOsle;/+]6$%z@0s-i_k(m#>w*DicPcU-K+w&8O(H2tN^HNjfYG6:E:RdFI');
define('LOGGED_IN_KEY',    '<o5$#lXTrOBlA0Aen-2+Ta.!vD=vgF%`2RRC}3*d2Q#^X[_:di>4_loPZnW!z54&');
define('NONCE_KEY',        '9-?BL:}b_;Ez,Io2aE9yP?*roG]J%2^3603^~Aq*?(O`1oIp+L?ElL1o?QpH 7Iq');
define('AUTH_SALT',        '-lOTQR[w3!#iuO;!lS3HatldCO@X^b6@08#(io+HjKFc~yd+//|bCCAM/zQ4fGu+');
define('SECURE_AUTH_SALT', 'D0?A2T+EQy>=U1_E6`-D5+wtUuLJcK|@n)ahb;ZmFR=P-4y@=xMM+RqZ@-!gUI*>');
define('LOGGED_IN_SALT',   '&PG+B$C51]Db}-f@]TB=P -ysudZZ}+OIVQ+dKo6CEi3_R* ]w815A>zhN]F%%hd');
define('NONCE_SALT',       'x)><^hR%~E-V+!dg_J_dl;Bt_xL!{q]TlD0S-6`|_6H/YF|Y*,f`yJ0z^h-{??KO');


$table_prefix = 'y8ud_';

define('WPLANG', '');




/* That's all, stop editing! Happy blogging. */

/** Absolute path to the WordPress directory. */
if ( !defined('ABSPATH') )
	define('ABSPATH', dirname(__FILE__) . '/');

/** Sets up WordPress vars and included files. */
require_once(ABSPATH . 'wp-settings.php');
define('FS_METHOD', 'direct');
