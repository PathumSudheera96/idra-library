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
 * * ABSPATH
 *
 * @link https://wordpress.org/documentation/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'idra-library' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

if ( !defined('WP_CLI') ) {
    define( 'WP_SITEURL', $_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['HTTP_HOST'] );
    define( 'WP_HOME',    $_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['HTTP_HOST'] );
}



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
define( 'AUTH_KEY',         'vzQgpQgo5bilhtur08MiC1Wz8D2lYWTQJ4cLMcYKRiVok6b2gOJ9OFkbqM48xgaT' );
define( 'SECURE_AUTH_KEY',  'chAflFQdsZXfl7fm9LD4O9kTFIiGx84iHsAG1h6tooS561NyYJSk2UZEHS2rKgsI' );
define( 'LOGGED_IN_KEY',    'xSAsTm0JfzjAWjqoaVoKpDeOniYE85RM8wJVS25RSz6tguNLnjSic06egda4piwD' );
define( 'NONCE_KEY',        'StzFr5sf30EWxwBrb60q100I6SFBH2GgxASbKL5gnKjRrZMXMTSfnobNQyiG5kzx' );
define( 'AUTH_SALT',        'mdgdY1YN71XgZPXBshFYk21UC9gtxZQm2541Bd2fSI98Hj0LRI8A8sJ9D5yf0ZyB' );
define( 'SECURE_AUTH_SALT', '6LmhitoQxs1LPFW0Tk57G2Y6kljnynFxoXDrdek7pbAmSZEpvuUfe46X0B8l4Hf4' );
define( 'LOGGED_IN_SALT',   '28POqtJllwOq53y3uelO495gdwPlKbaNEfFuBPZMW9HCX1hTJdeeJbggo03YLtEU' );
define( 'NONCE_SALT',       '9smMVl88tvYFVIAGMyVKjuHz6v3MEcFporUDm4NcvfWiyDb7z2r5HvAH7iFmzAmw' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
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
 * @link https://wordpress.org/documentation/article/debugging-in-wordpress/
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
