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
define( 'AUTH_KEY',          '1r5[HJ~*6tRSt(oWISPt-{/cQjXE0c/!DoHp7ik!-ho3k2Xk<zo$1G@,MI$<vtEP' );
define( 'SECURE_AUTH_KEY',   'nw=7t`C`V E^IT MNv</$%wTBq*>q~nOU5;bJh!3U) @A)GJ]~Y]53#jcrx},8W0' );
define( 'LOGGED_IN_KEY',     'j@>]hTn5jQQu$FKf<qI[8@]#aVR}-RHL*2Oh43t<NlKm|Jmf[:~q7b+Lfa,u3G5c' );
define( 'NONCE_KEY',         'pp{G3G HC?MvCptXR_f5>R?_4@DT#N<M<?Ll/]|&!KLp8o-+U$.^KRn8x0{Iw$;;' );
define( 'AUTH_SALT',         '{/+S6Q_*J{7,x&1 *wYkKG7q} ]_/YOp&v&%lk>q*d&*.njstm1 e#PE|JDuIU1T' );
define( 'SECURE_AUTH_SALT',  'L*D&x[~ @ zxe3<>&Knn]N`~]{6<J!lIyviI<mZ~,P,dNQ{U9QMlm~z1T?/d:t8~' );
define( 'LOGGED_IN_SALT',    'a/DMT)i9GT=ucB;c|M8o&>![&Err:RJ?Q?<N3RtZ]E$h^hQNE,zj?n_o9-4DDs,p' );
define( 'NONCE_SALT',        '7NB=G({J/xEH:Nk+qS24liCO3T![w7RCLPn]Uex`TQBOu~C-|Vj?$!H/jzz)u 2[' );
define( 'WP_CACHE_KEY_SALT', '*(W}MA9]m_0k)H9d!TK(_m)]llX[G1z=xEQpan.Fe #vr^^Z3`PhK5Yei`m%]gB]' );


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
