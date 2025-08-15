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
define( 'DB_NAME', 'abelo' );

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
define( 'AUTH_KEY',         'DZ%PjtkgyX$VRBqrh~TC)pT+3mNj7MK52rpy=&0X[LIJ+{Lnl63g!~;`5Fgwl}, ' );
define( 'SECURE_AUTH_KEY',  'ycb@$`rT0wBd?~Q<{o+21tiDCvqC~jYbGI$(VUkqx.|zN(sGY1xbzay$n<9EF*hj' );
define( 'LOGGED_IN_KEY',    '1M.WVJYWeh@KXQ;E37rCuB.G)TeEE!GEyQrz5LV:{10*lLX/ER*IP.=vA7|DsmY7' );
define( 'NONCE_KEY',        'RfXXp N@1_&>>QthPWG@dd6u##]B9Jp4/Vl(NWmgG)6UI,a]K1Z?[cpbd|U;xSG&' );
define( 'AUTH_SALT',        'YrcIt%rEk/J0SS)g=@sS{j9#6pvS#loFAu#ZA#x_%TB:>r0[k#>w9=IF0bC:bFV%' );
define( 'SECURE_AUTH_SALT', 'qdg[m8>!XL+7so?!!>iP0/Pw*8 MN7q4_Zze)Ju=v^Za*?c^.)$zD8^X*YfUW|5Q' );
define( 'LOGGED_IN_SALT',   '=)ld@W9:ZRp{=6GQF}.o-x3Ay81M90jQvCc32nO&;dFt-:Ys| ?E;h>i}X_H*1rk' );
define( 'NONCE_SALT',       ';8_qtOE|t)!!=gCNN&3;t+Q$N%W;DaS)&&!9t 1L%W6s>08l91j?7gqWTFeaD7Vy' );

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
