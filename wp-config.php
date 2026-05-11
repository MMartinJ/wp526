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
define('WP_CACHE', true);
define( 'WPCACHEHOME', 'C:\Users\Marina\Documents\curswp\app\public\wp-content\plugins\wp-super-cache/' );
define( 'DB_NAME', 'local' );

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
define( 'AUTH_KEY',          'F1TZJ Y[2HGMza)n@z$Y[+}_u5nD%Nq|D(Mf[JyBOFyDl=GmT]YqPJ+=fDh+QDRO' );
define( 'SECURE_AUTH_KEY',   'E1%fxta-=Kdjl}9$~rpcQt*ptJwL(XvY&Pf+Cqw?%.N:Yo.BZv8mo#9X6KktI{,Q' );
define( 'LOGGED_IN_KEY',     '+28(Ltvrld*Sg3{<mi5|$cXF|<ab*&ROuMkJe4[uYvC~fW(s{`vksti qNLAM]gz' );
define( 'NONCE_KEY',         '(ve2X{)I?>Hs$0zhp%07aVSFzz48$zo186rpl[h@0d|S5t|5^u|jA+f_gC?y40SL' );
define( 'AUTH_SALT',         'f0E&^,q)Uei}R%Lh{Snm%BSSuZ+DV_k><{<Z)FJ*t6[n8In))sa<e50FH)b~r:Jo' );
define( 'SECURE_AUTH_SALT',  'g7XxxhU byMJKLLt_XICJaw?oJF5K/OcZYs*1~2)AXY+HXNlSSV[59fNK@hJ:&xg' );
define( 'LOGGED_IN_SALT',    'G&I;+rNRu(F9b:a(<=9[NW-;nH6oNL7c6 TFWo/`Z6*<7TOQgmm8!JQa6]&1?ix`' );
define( 'NONCE_SALT',        'K2j^%21zPrUB`0o:B?}%PsF3!=FvfN=?cid7B%eFKk$[{Eb8)/E:1NNz,IN]WZbk' );
define( 'WP_CACHE_KEY_SALT', ',X&]`(A>,Fvk8%.^BU|iWbGa_#mX/Z@&fEekomeoF|6zucwZbQzd-/H99oMh$7yO' );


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

define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
