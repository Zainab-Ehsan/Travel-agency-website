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
define( 'AUTH_KEY',          '2qCaPwKxbbg`i9>,y5J6,4xs+Gy`6kR,m4=h&g8<Cj*3XP=_la9[0q}}i=S@v}?7' );
define( 'SECURE_AUTH_KEY',   '5u{Bls-m4(r>H1/%srFts!swjRaCFnZhbuv8H)0rFmXjc (Z! tnRD.>U6TywTdo' );
define( 'LOGGED_IN_KEY',     '+tOt+TXmms*_`EO~tF$3Svs56m2z }IO[Jg8R>re6l9]r?(x2S;?A^!AMaZwU7<}' );
define( 'NONCE_KEY',         'vhe,`Ly;Ytif{ipG3xA]6=-abVRU>p2t[54D^nN`e{Td9H15- ,A-E`s#4xt4IC~' );
define( 'AUTH_SALT',         ';r4{iZy16o95l=6K%Fp^z*?<+{DmD`_HHLV,hDuOXgb9R|zBuWA)_-Dc)m.z1Gfr' );
define( 'SECURE_AUTH_SALT',  'OUUv]-G7})}*Hk)N[l5=-cF<q87ivccx~;37:B?kGlq<!w?rM%2rQCDH>dL*pdS9' );
define( 'LOGGED_IN_SALT',    '6DR.0KOqUTSC]&.):BH?q4FGFp4i_[SUpS&U>4)(?WTm!)oBlU*XRxu)5BO6_U!J' );
define( 'NONCE_SALT',        'tY0p:WrY><5[X`ujy(uVsfhU|fQQV@Gb#*XKI^p>J#UF|S5zba7>jsP>RYCtI5w|' );
define( 'WP_CACHE_KEY_SALT', '/>[3_A1w%+8jIz*,YLd_+Kdn8K4%AJu<q^$e=P`{^C:+k%m[<l|;ue@ucgRnaT]]' );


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
