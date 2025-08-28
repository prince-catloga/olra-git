<?php
define( 'WP_CACHE', true );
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
define( 'DB_NAME', 'olrabathware_wordpress' );

/** Database username */
define( 'DB_USER', 'olrabathware_user' );

/** Database password */
define( 'DB_PASSWORD', 'M1!Ui266gu;(' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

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
define( 'AUTH_KEY',         ')AHY9LlEzz#g+dt`Z5T<LRnU8]xsK[qs+=jp9^@&tNF)3_ o<9$4balco*b+bxro' );
define( 'SECURE_AUTH_KEY',  '|cG[yEZuiQ`q)9{PJ176|[&UIjbp,.lP;}A[,9IE72UJI/)/0S~z.v#GJdc;*>4_' );
define( 'LOGGED_IN_KEY',    'vdP.5]]9}JnyDyT4Qa{DG-Q[jKV$|t@dkreDy}S)5hUa:C)2R0AwBxh/.n<X44Vv' );
define( 'NONCE_KEY',        'oQ-iS-+!|^0mNf_c_D8ok2h{p^(YhBLq/g(s_N;Z4W+YKmUb$JL!N9r/l~,2^1e}' );
define( 'AUTH_SALT',        ':gp}Cm2 -ZsWz5npp@8(:e=*,j1tM=}cxu93{nI%e!ShriSPRa|A&6Z8nh0D)N!Z' );
define( 'SECURE_AUTH_SALT', 'yj,Z;%WFNPOHvuPweyF)D?dy6p_Pq?6ZRP9?:{DFN;0{0l5sqy0h;:q%j>0]6/m*' );
define( 'LOGGED_IN_SALT',   'vx&&?+c}&w #WS?(zy{ZKm0r$wv8_9keR.E;`(WIeGoQr(WVP&3j,m9!c6K7@q{s' );
define( 'NONCE_SALT',       'x1A2L}1=R6pU-F:/! rxg09s8vs1>V!5h/.<0gOYA>o:Do[gzCAo6)*gXZ_^F#cL' );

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
