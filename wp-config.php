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
define( 'DB_NAME', 'wordpressdb' );

/** Database username */
define( 'DB_USER', 'wpuser' );

/** Database password */
define( 'DB_PASSWORD', 'wp1234' );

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
define( 'AUTH_KEY',         '{O Ld!z%kI|OY%7z|eMiU7hVt4EJkv0DQ;9$LrzA0#Avyq_g}4EuPNw.J-!rn+]8' );
define( 'SECURE_AUTH_KEY',  'F;7}Jh;8F[zz^PG~DDJ> NQiQ$`qNxWB?:a_S4/|zq^h_#F5H09rb(&@%}K@yx_<' );
define( 'LOGGED_IN_KEY',    'i>4^jnOuoZ:},5f:qRXd14V>#o;eZ| iaUEgb5#2m?km,a8n(1&v`=n@RO:*W n)' );
define( 'NONCE_KEY',        ', X5pZnlY7>:cnUw7!+a (ziV|%ECm/F89{-)R^rJZ-`.yoAYF#eZZ/+ 6,Ss1`U' );
define( 'AUTH_SALT',        '{&1q|:o.-OON}Svk2;!hTBWBsr!6]lO_@tQ/$~ML-(:HkU,mI-kg/4*E.a!]JBLU' );
define( 'SECURE_AUTH_SALT', 'Qtiqanku;(PA g$G2CcGnVSim.FD)Jq7`8=kJB!abN7tyPgHBThj`b?uLj1=k[*h' );
define( 'LOGGED_IN_SALT',   '&RGz2isdkTL6X8a!joysK>iaEYC)<};PqB]d^vW9wFTsx{y@bL+t`}=-<g*IUQ>)' );
define( 'NONCE_SALT',       '$DUdu3pra8[0_{Q<w }RvdHNkp,qB3o5?FGlt$hY/EU(MFjh>c!)*8>!d#^@?00S' );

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
