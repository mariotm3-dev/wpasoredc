<?php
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
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'wp_asoredc' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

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
define( 'AUTH_KEY',         'GIL`|NC2&0aE[vvkZCB~}mCEu;^nqJ1V<}CPbm>HjLq,CKB7{MYw_kJ>0h,;O;Gx' );
define( 'SECURE_AUTH_KEY',  '3+f8!n>it*%n[6()0+BPf#>R)Gg7@W])kl7sUu?s2y$}ElWgH)e1E=iRC4JO?rV!' );
define( 'LOGGED_IN_KEY',    'Dh-h$,H$0f.a>BleZwP%ZPRz>0v#4^9:),iI/MKx.w~y<kZ^f}n|X9WyJQSWFn8.' );
define( 'NONCE_KEY',        '{}U#;;|O,YQ<Cm.vlAIfOS3,zo&,|]_ZBia.ESP2/3|D^zEnMkL9*/8cQLnUCWYh' );
define( 'AUTH_SALT',        'mSYkl>5],}~zU4x7.y)2zVo[]_B1?ImC[2-P,iEbLUv26v`$)J,IkRj`K0f0O>gc' );
define( 'SECURE_AUTH_SALT', '7 [N]=%-d+(Gv4AS.$5/sD*<jh(]=>q@2DkQ&Wo?1e&!>ZaRL{V)@P14jTj_Xr!G' );
define( 'LOGGED_IN_SALT',   '0?f:N^|Qm{6MteW jO-CG ZqE`8Tx=Hmj&qLSFX;m!eNDZc{XlF19tvGZH>>&{WO' );
define( 'NONCE_SALT',       'MQ;]j<O/(m+2=Y7ui{>BFvpjF<%.D-JZwE2T4O!_i??=BL[I_NKCSo$]#uE:Uml^' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 *
 * At the installation time, database tables are created with the specified prefix.
 * Changing this value after WordPress is installed will make your site think
 * it has not been installed.
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/#table-prefix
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
 * @link https://developer.wordpress.org/advanced-administration/debug/debug-wordpress/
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
