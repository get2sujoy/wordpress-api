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
define( 'DB_NAME', 'testapi' );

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
define( 'AUTH_KEY',         'I3<0_F/3xF.EFPcK(GVlDm1>6^pwd#oG8;(M1jp`[5.W(/G-){Y^yeBV0+LExS<{' );
define( 'SECURE_AUTH_KEY',  '*FsDBU0V+)0bCrSVL.4SW(x+64Vci801bF$&`,2e#b5|2nWPFu#~T!&~jZ+?]Ns@' );
define( 'LOGGED_IN_KEY',    'nJo^@$:`Eo~x;Hwhu oW>3TzY?~n6B8p{QZldU-aBcJ7b_-}<F)y}?9lUQ4[`)6d' );
define( 'NONCE_KEY',        ')b4#eo:BP?S[/^4.Xq^uv6r1&c:|enW,%>n:38iC6V>dkl^_xb6v0i`ZVroWD:Zs' );
define( 'AUTH_SALT',        'wbkP4?;mZg!>pG]u F{S3=g{2b%Y!gQ`5YGl?xSRUN]3~iKOlC$nsH-S>@`hW<D0' );
define( 'SECURE_AUTH_SALT', '96qyOOMP!P==:ypO$|{7W9;uDSYVfZ|<9;skrSaq!~Txmn[B1j.SO.pre|:!U$}x' );
define( 'LOGGED_IN_SALT',   'PM^{sx!oqG5^~9ZcH.AgJn[fr0M9Hf(x,,B/|PRAgOUvV5OXSvcV#9n{K=CA`r[+' );
define( 'NONCE_SALT',       'iaj&Bq8J=sBDe#=5)O5;Y~U{fuTa1SS8Wdu9|1lT!){]vPSeAP0n0_y<g2$EsEiU' );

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
$table_prefix = 'sjr_';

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

// api auth key
define( 'API_AUTH_KEY', 'sujoyroy@#2026%' );

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
