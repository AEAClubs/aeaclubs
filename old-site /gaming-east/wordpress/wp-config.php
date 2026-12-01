<?php
/** Enable W3 Total Cache */
define('WP_CACHE', true); // Added by W3 Total Cache



// ** MySQL settings ** //
/** The name of the database for WordPress */
define('DB_NAME', 'aeaclubs_ordj_yioenabhvfxeiefklc');

/** MySQL database username */
define('DB_USER', 'fqovtuuqrusidnch');

/** MySQL database password */
define('DB_PASSWORD', 'De2Ph3rmJXD501U');

/** MySQL hostname */
define('DB_HOST', 'aeaclubs.ipowermysql.com');

/** Database Charset to use in creating database tables. */
define('DB_CHARSET', 'utf8');

/** The Database Collate type. Don't change this if in doubt. */
define('DB_COLLATE', '');

define('AUTH_KEY',         'E&:PYys39Gu 4TBPd5DGrpSjj;7]i[:>--t.x+7r n}yw_Qc+):NseJt20Pm>ScR');
define('SECURE_AUTH_KEY',  'Y-}A`C(%-Vbb++;3lQ=Hrp(gOTUe2H}P9$wr,O?9U7`-.0kBdpeTLi+8Eo}&E$pV');
define('LOGGED_IN_KEY',    'zJX@#f~?}/jgn+PHE|!t;2AlCqD2xE7;%-Ynng@);FiZU.Q38s_`m8[|LHr||V:6');
define('NONCE_KEY',        'NM9>1`#U/i+^Tq@x5-j&h|l.IWguOs/*Xoa+e=9$:Ph4Mv;[Q+[R|.=(My#.O9+>');
define('AUTH_SALT',        ']dRc,?9u69X4Qtl=TNybD+mtS. 49h[/]7y4@JouE_|!]Tm mGb8MJ=3EqNlW!<4');
define('SECURE_AUTH_SALT', ';_d%7z2_u)x3=k} yRG4d=dt+[2F`# B4IT-O>|yEN?/?Ys,H-$:|RN=5SkG?>|O');
define('LOGGED_IN_SALT',   'j56#C8^HG123e<3|}<W-p>JQb]=>S_qXPlX@L-_~3._NA93mvLpm2|0Cc.9*X0 =');
define('NONCE_SALT',       '&1C6ro7qWk|-qq@x?C<Gj>orP#|{t-^UFqnt[2gX+6p^-K^(VSp8|Gz`[a@3(O#G');


$table_prefix = 'ordj_';

define('WPLANG', '');




/* That's all, stop editing! Happy blogging. */

/** Absolute path to the WordPress directory. */
if ( !defined('ABSPATH') )
	define('ABSPATH', dirname(__FILE__) . '/');

/** Sets up WordPress vars and included files. */
require_once(ABSPATH . 'wp-settings.php');
define('FS_METHOD', 'direct');
