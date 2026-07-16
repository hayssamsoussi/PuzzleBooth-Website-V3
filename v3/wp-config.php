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

define( 'WP_HOME', 'https://puzzleslb.com/v3');
define( 'WP_SITEURL', 'https://puzzleslb.com/v3');
// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'wp_puzzl_db1' );

/** Database username */
define( 'DB_USER', 'wp_puzzl_1' );

/** Database password */
define( 'DB_PASSWORD', 'eg967NciLd3KLh5Z' );

/** Database hostname */
define( 'DB_HOST', 'sql203.your-server.de' );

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
define( 'AUTH_KEY',         '.Jn34l.Fvlxrq81lyG.8EXDB/px6XB4BiFnq544cIdFXbVpoWvH.YZc4Dc23bhMG' );
define( 'SECURE_AUTH_KEY',  'l6zvC71WFOPMgw8ie59zQkgZ3OaUi8jYKpIMRzdy7PWuNLQa1G0s1CKKr9xj6nTJ' );
define( 'LOGGED_IN_KEY',    '3j8mWGrtzIe0PA8V3uFsiw66MJ3us222H9JHPeImkUP0MUyq5bzqy6MhumoTxhSG' );
define( 'NONCE_KEY',        'yvoiaSI2402UTIJmi2o78j1j3FqPYtyawRmggawa37tN/mwJ13XnYZjQgHhPI781' );
define( 'AUTH_SALT',        'mKICRgbftB9j00Blhbez1PLjopRtEf3H1./lI5ZoKo7ZglGMlEaO5U3NuEF32UO/' );
define( 'SECURE_AUTH_SALT', '2YTC0Db6wcd0v.uOyPTcPPor01IYgi.j2XWQ/YEcjRQtsxIg5AEWgdiHMqey1PXf' );
define( 'LOGGED_IN_SALT',   '0UKRzp.t0NlyXb81qB.Skhz3zCpWxL.UxTMl7DanKMNfAq8JWvippaHOnJTdy/L/' );
define( 'NONCE_SALT',       'wKvgzpL/KSdGpouzxH9/m2VWm0hves7nyoVIVR/OJdrOzYRuHe5he4MCXnpMdx9n' );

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
