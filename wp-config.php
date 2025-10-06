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
define( 'DB_NAME', 'reactionmotowp' );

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
define( 'AUTH_KEY',         '^ksqmy7&BEM`YYlbX{~Hjy;?e+]|Y_TZ)QR21snhhIF^0H<<C,Voug.@z.Wp(k(j' );
define( 'SECURE_AUTH_KEY',  'n9vXbIC>FXA0tbUAO7+.dr0G`g!wLk(=GB0/u9>U&->$@)/Vpp,nn@u`@%((24jo' );
define( 'LOGGED_IN_KEY',    '6RsM`=5*WiVQ^KQO [OMH|~PvHQ.9N*pk9U$Zpk~./ss%sf-@R%ML$90yYn*!Unm' );
define( 'NONCE_KEY',        '^9:8bFvbEor.A`PsD7/o=n_*66.Z^]X;S8$8NI>2QfQ_,EK72680dVyl&JZxyG>[' );
define( 'AUTH_SALT',        'U^GF4],io]G$6#LtbZeeUFjGI([K83aKUEGRDqBAl#P~Fqn_=BY|2c=a4_H[c,GG' );
define( 'SECURE_AUTH_SALT', 'J|izWEcf>X<y<zo!h3D(eJ9l6C%!H(pDr8d?@[%TQ^H;v-0EE-Ty*2|/6?eZPcPr' );
define( 'LOGGED_IN_SALT',   'Km)@ntD57KnSoWe{InG]2!!z,ZRSz2sL><~2v.ggQb3Vd GH#c8/3sJ{}Vh~FUpe' );
define( 'NONCE_SALT',       '){J *Zbi9`|yFy:*O:9;~U36?3*$@2-Xk*AHC8]Dw(.Bbz/+1%jVstZx46ryot|u' );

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
