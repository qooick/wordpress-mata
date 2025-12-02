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
define( 'DB_NAME', 'wp_mata' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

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
define( 'AUTH_KEY',         '[JQ11TEa-FkswL/YV(GWI;4P9GtcX8$/jwQL9ys+y9AKaAfL`C#fIy,oZ6GzPi~i' );
define( 'SECURE_AUTH_KEY',  'HB|3bu$LCX8DgvreOUX)=#PVkNZk4tK6 e:*_z--J-)yxUubjZXy7x)^: xy*bBT' );
define( 'LOGGED_IN_KEY',    '`&:#`ksnsFEfX:+083a ZYQ8bl~A!,Mc+<4?0?rvF)]>XDTn1y ;sx/8%)PjR.>z' );
define( 'NONCE_KEY',        'FD:#DD%*qBiG=3;d~0z|D9]4ndIvl}U0ON?y)Jyg^ZQl{~)n?uF_36EhEZ&p G!Y' );
define( 'AUTH_SALT',        '+i,u)[)|WR#l`!4)kr_)YKa^&p#^Z)m4|)X;<yPeC5ipGE|o4Bz<+K9f^RGCFiAd' );
define( 'SECURE_AUTH_SALT', 'j<{Dc3T^{4}!uN~AUj4*y`>RcY@_,u_xVu>SeaA!lf!)J.|q>GRIL*+9}JjD.k]O' );
define( 'LOGGED_IN_SALT',   'P4YgXc (Orh7w{]-$K1D&2M&i1G?Qa~#3mg2BU=tTr71{^&6FZ~^H5}V8{L^YDU4' );
define( 'NONCE_SALT',       '8F])I<uj$6FUvK(E5)=i0Epzc%N5^}8Da<V+x^9VGUAJ+IUWC%nDX<9M;^1$;ttI' );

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
