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
define( 'DB_NAME', 'wordpress' );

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
define( 'AUTH_KEY',         'QOo,*)w8e,GDku[G_K=X9&E`{kH/aTr+xs.:$WsVP%ivvcW7.VbL||%;cFUx6mN3' );
define( 'SECURE_AUTH_KEY',  '@bTSjzp]a1=@likM+1Q4`{M>~TRaVO3}LK(LCuWWs8tvWu>*jLhS=ycRib@tsUMB' );
define( 'LOGGED_IN_KEY',    ']#, Ko){7_]PX!QY9CvIgwJZ@!12sN`}:,-3,!:|Dte_v4=(9bLSVrSbcir&-G4T' );
define( 'NONCE_KEY',        'e[OE8K{Y(A?oI~DxIXKEH#t[x#kq# 5bY#NF{U[}I#dSCr=&n$mOHK5aZ!3-!GX*' );
define( 'AUTH_SALT',        'skA:`M4S 7WbWbR7OH[Hvn8~;_u>/q6dPe+jfVR%5:@7Rql4wL&y]J@=x59yigUK' );
define( 'SECURE_AUTH_SALT', 'f$Z)ik?z>E.Juy,B0dj(!L00:<$L$}l|n_qq40{?(8R.})VIdG#i} _5?cRJV9-&' );
define( 'LOGGED_IN_SALT',   'x |7!(c|P9P<v1&<C$6xAE(08)(~?MRS!F#|]T_M.kuLACi9*~LK5UiaL74),v> ' );
define( 'NONCE_SALT',       'Tqt(G-DciHG$2>y=%4lJKXnQCncr$wgy/50ug3wvW]Gr/E6+J~1UAnr<v&=SanWQ' );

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
$table_prefix = 'wp2025_';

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
