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
/*
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);
*/

define('WP_HOME', 'https://es:8890');
define('WP_SITEURL', 'https://es:8890');


define( 'DB_NAME', 'tickgdpr_es_local' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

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
define( 'AUTH_KEY',          'p1W2!ApC0B5aLiQpnJH}9+t:3jP]>9+Kc2-LE}^u3#w}jDU<I)!E:T~<$yZF_Lmt' );
define( 'SECURE_AUTH_KEY',   'is>M{gdn)kvLbA7rP2SfZ0nv7D f>Xip{UVb(K]aq<:!gbn%%*N@q[+qCV>g&OEF' );
define( 'LOGGED_IN_KEY',     '>f=.:c6z.>KY`#s=zG,bbCE]j-Os2<Zmp<BHu%.kjKPkYQx2f.PWLLuRv]YuKR!D' );
define( 'NONCE_KEY',         '^Cw80;cyB[@-1}XZ/TP0WqT_u5bF_a-^;x9*)-ANWsZL+;,~G$4oXJ2XJ|eO#K/#' );
define( 'AUTH_SALT',         '^)+9@,4(6VDg+?G$;z#kq^gdhTG3Igo,^Z!W3@DH!{+;[s-m|1G,,wa&.TFh525r' );
define( 'SECURE_AUTH_SALT',  '>7z,c.-Hi78%W/@[T.;}iq(:/AD()m!u1ve7#]$V!+!v.=R(z4oU!?q_jr(Fi62I' );
define( 'LOGGED_IN_SALT',    'z=l35kVv`7JSEA;yv nIHVex`dg+;O0a9ZP~2DMk6R}WN@mvQwS;e<~?z9sk-])a' );
define( 'NONCE_SALT',        'mZ4wUF/]GdkUR[`nw4bV#[T.nFT|8G#q76>j`*d| CmeH2<w|Z(!?QkzRza5qVw)' );
define( 'WP_CACHE_KEY_SALT', '2Vut=%X=F99^;<<eNtTb*N6lrIb:5?Bf482Q6wAUj1K)qbcgDF<Ko],NDyTX`7Gq' );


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
	define( 'WP_DEBUG', false );
}

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
