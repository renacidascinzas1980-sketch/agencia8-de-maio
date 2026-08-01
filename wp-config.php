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
define( 'AUTH_KEY',          'AWweo>`-.q6zTnHXD{ YBI ?&Ug5V@@M^YJ02[A2W?zjt[4eN1P*]uVp4aW#<{,J' );
define( 'SECURE_AUTH_KEY',   ' 98v,N.nfbCn,RH-yGDhs`,`STrq&DRGWwq`G@mn[}w_pt^asd,?D<JboSTIc5_=' );
define( 'LOGGED_IN_KEY',     'UMTEJsc_bl}uh7m&S@pS7EN 8)&##jkA/,-4(gYh81%&!kJJj@v)nMndzV;x]ZQ:' );
define( 'NONCE_KEY',         ')#LT2_)*n35:)jhGkQ}jw8kS*)5K5.:@Aq{S}z<!.dtm`9_uM+jE;-2-mpMMOCYn' );
define( 'AUTH_SALT',         '$37Tg5+FC9=GB9;Bk%l{{P->cmmq[B3q%R(I/ic,}20ZYj?R&zw)i(!B@6up%O,;' );
define( 'SECURE_AUTH_SALT',  'jYNq$&5lz!yUf.pY@}2kw&n7)wT}u>FvdfF6kG}HHV-M{~S*IxFNdV<ubE&XUP8;' );
define( 'LOGGED_IN_SALT',    'iD:d`HIpJe<ov*Z6V^:dY}0!7Vq14i<P,X]qRs(C~=Kl(FH<3d j~@w1]Pw=neyz' );
define( 'NONCE_SALT',        'Agx^D],HhwA:<U7%Zx86KOZ_$)&`<Y;j1%-^}:3cpn3f-&Xw >iNreC>s,i3{hMR' );
define( 'WP_CACHE_KEY_SALT', 'sP,#S5<+JFgyPmoo::lX`&TC;Pn%`!uj:KWy@^Pv=qg 1=)wR9O-^@XWv>MiGY+G' );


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
