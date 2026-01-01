<?php
define( 'WP_CACHE', true );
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
define( 'DB_NAME', 'converge' );

/** Database username */
define( 'DB_USER', 'convergemeet' );

/** Database password */
define( 'DB_PASSWORD', '2j(_JToYIcxag]r2' );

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
define( 'AUTH_KEY',         'n1td4lnv7d2qzwivpwonh2ge5upkwh22gbpkodozaeuqyhfjlpmrpuh1jh71u5ry' );
define( 'SECURE_AUTH_KEY',  '1ssokw1v3uwbfgcuw8kkuuhfm5foqxmqwkawd9ubbgeeiuw9rkiotvepvsrzzi21' );
define( 'LOGGED_IN_KEY',    'qhm5wr7yqrff0wumozxffaneunjlhvkzetktyu9h96w3guszjwt55ea9cfupn8av' );
define( 'NONCE_KEY',        'thp9kyqrwlnfbw6iktkquihgimvzvv43h00deezvsltobcq6lqhsoia8yz5eu7zf' );
define( 'AUTH_SALT',        'w5eoth8pkdfatwbpyjvmvrg4sjh818kabjlqaxaptow889nyoyhrkl9gl6rsq1tu' );
define( 'SECURE_AUTH_SALT', '8ptvle3xkbxqjt6znbuidaqrrfpiqfuqvam8gztwc7k3r7qn8ehleyykuwyone1v' );
define( 'LOGGED_IN_SALT',   'qzczimp33gks7qji8gj8046w9zkggxwavquf0ecgk6jrctrq3mgx4jkflq3wtrgk' );
define( 'NONCE_SALT',       'd6o5qbcr6h6tgyhjkilrx3ayejttfkyyamgekf3n7nbe3dyvimmnjtrqoizlrmoe' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wpl8_';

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
