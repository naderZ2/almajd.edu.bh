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
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'u100521341_1x6cu' );

/** Database username */
define( 'DB_USER', 'u100521341_8Zf1H' );

/** Database password */
define( 'DB_PASSWORD', 'EfH3LYa4dl' );

/** Database hostname */
define( 'DB_HOST', '127.0.0.1' );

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
define( 'AUTH_KEY',          'OO#V)&sWY~V?;Q3B7C4x$=Q QGE#8Jb&TmbydzaN4H>6s?1S|efmh`w^v|4ah,Nr' );
define( 'SECURE_AUTH_KEY',   'Y^dynh|rw+7<=Ddg9{*|g*YT6VHtUp{m<oEbmr8Z8iXs(vgA05,:=veY@jbR*n9w' );
define( 'LOGGED_IN_KEY',     '`*`]JQfS`YB`|t?EqR4sLQ7^d!z^z{a<DQh,#{[Y@ac*_=tZA.>${>|Bl_X{1UB<' );
define( 'NONCE_KEY',         ';fx/O/W.lX.8C+k49b4h7#8w^e6mXK=dN0`Kw,Wn=**oH}K&=L-lRSiXd&7OB:$O' );
define( 'AUTH_SALT',         '}j+3_@?4q5XV;OIdl0)^%FXg?tutJJ(<h^k~$Qo:hoq{6TZu},dTV2n/S2T>yIaX' );
define( 'SECURE_AUTH_SALT',  '*Bz<8?,+OPR{}`foSSFb4539sp4`HuO5]TOjVE@oAYhf36m!_A-(HM<T FJa-4a;' );
define( 'LOGGED_IN_SALT',    ']W=J[3$MhF{`Jf^4Q=9j(!V5jHKP]0aK*0@F+gPq(29;EFDUdVl9X bFM0Me%(.j' );
define( 'NONCE_SALT',        ';(5OD=R9~5E,PDc~Akr=MV4qwLa8+nN-s? (9*k?j+q0~o[[L&S`tL xHi%8=ry.' );
define( 'WP_CACHE_KEY_SALT', '?9>$KW75nuyIeh>S6<m-l:bfytP^m+dfn2Cj}3<MxTY4#Ark;&$<*F[_h0j%?-Z~' );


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
	define( 'WP_DEBUG', false);
}

define( 'FS_METHOD', 'direct' );
define( 'COOKIEHASH', '220ef4bb8699d6722159a987ef888e3b' );
define( 'WP_AUTO_UPDATE_CORE', 'minor' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
