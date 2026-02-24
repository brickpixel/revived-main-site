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
define( 'AUTH_KEY',          'B#8]_h,KV]B{L^+A=Z&cHb{kqE:oIop=[VP,DUYyxV|%9=KQoK?fu:T9O*zOtBqh' );
define( 'SECURE_AUTH_KEY',   'c#H{082o`>yi@;+4j%K-A~HQ`/BlzP.I]o:-~XY=M<tZ 7[:.k}E@{SbKr%67iI}' );
define( 'LOGGED_IN_KEY',     '?V{^E&:;!D8fTBtu[Fobvc6HraGftE]~3=>hes(O81eU6kUu+kI.p43}T@+8:8w$' );
define( 'NONCE_KEY',         ',h)@gj#P3x$ yMly,+4lb`h3tv/mLdTcJ,<Caso>J`P),wfJwUlZ t`LrckjlZOW' );
define( 'AUTH_SALT',         'n4+RkZg97uP0p=[|NIo)/7~A~?vpp}8&.O>:HxvyfP7*h1SL=bjTIz3K]/XShF$<' );
define( 'SECURE_AUTH_SALT',  '5Zz0F _IkS+/Q6</<`Y(U0kqmLR6gG?PbZUD<T$ie{zd`.N&%Gn5&Qa]ECX]Y)td' );
define( 'LOGGED_IN_SALT',    '<AyDP)jOzu-_2}2r[!kr!t}/;y_v^:@_A!*2q<qK}ryzdk?f>6ULs%#noTUfqL^#' );
define( 'NONCE_SALT',        'bJK%v<Jx>?An/|et5e_J>9j!MP+f<P-V>;}ABys~,~zT{VIxo==O>}SF,^3M30D_' );
define( 'WP_CACHE_KEY_SALT', '!JM,7kS?D7InEt@S>lBCtJR/i;$|rUi]3F=;GZny:ak*L6.y1I}86gUCRAho?7j)' );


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
