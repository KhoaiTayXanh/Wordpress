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
define( 'DB_NAME', 'portfolio' );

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
define( 'AUTH_KEY',         '|@jys+b})OGuos]`wu>NG>5wB8]$?nSO7/Lc+D^T-AXJRh!gUI>6#P][fRVR!WAe' );
define( 'SECURE_AUTH_KEY',  '^w[y|ze41i ,,A}gJj_@u@9v*j1?s0!=8zYL!Z8KKmFJh~Q<MS>%d_k@[G1)1_>D' );
define( 'LOGGED_IN_KEY',    ',!%.=IT^VJ! >IpHnk4~fcf;b)<77(`@<D+O{uNd5Y6a#@f18[MphJ;G<.5#a b}' );
define( 'NONCE_KEY',        '+m*<%:& 1!EKfLf~=a;x83 A|T<=|@wK-c.&ALIjn.Qi5r(Y@mL,SQZ<KhU>XVS3' );
define( 'AUTH_SALT',        'Zh~`0:EiyD+Mh3IR8JKfq8:s81~T5lc@zIR}{d4!CG}5h?~Ht>b(kO]lPvs<1Tj&' );
define( 'SECURE_AUTH_SALT', ']&l/+RruL>Uctr${?p$95>Vo0,:~>I17kj>VTFr+F:W,42IVlS3a-bnZm|^N0N1o' );
define( 'LOGGED_IN_SALT',   'E200x95+vCqUYe [|q;M)Jf;;f=vZdgLYS0nh3KLNXR| =P#}6$$gUsB3_=TE,yB' );
define( 'NONCE_SALT',       'CF35dE>no1EaR{Rfo7=PM/0G0QRQ$zDP,lzt<.e|6!ab+%xL_<rrM~=&As6J(|S,' );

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
