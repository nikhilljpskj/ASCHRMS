<?php
define( 'WP_CACHE', false /* Modified by NitroPack */ );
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
define( 'DB_NAME', 'aschrmsuser_wp_qt7al' );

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
define('AUTH_KEY', 'jtAIfi94rol/zw)t4UK+1B#Cqb;-/@6HrVJA)5N586~vM(di84%&)22BSupOM3#A');
define('SECURE_AUTH_KEY', 'A71u#2[Dc5ILV&a/54kQ+K*Kql3fpR]_@VxA0529-picCd:813E%i@7g3)c%i)-n');
define('LOGGED_IN_KEY', 'E!IB)OMgk024[:XhyTdB)y7kBF/(02M00Om8W@)[2Ae5/[9!o[*UU(:-9q!qB3O5');
define('NONCE_KEY', 'cDY3w#t1G9QlHn54859+o|01AYF)9MhKWE~%k3YEU[S0[|cm~G3lXP!F5Pdn_#_*');
define('AUTH_SALT', '-N0qr[m+EI8)p/uF0|M_iZy~4v0VxD)+FgW#vgfY4_W*y77;_X)ey8x6%P|co(hr');
define('SECURE_AUTH_SALT', ';T0Ne4b[8H]]MsZ~8LP0zBfR]%qE-bo(6PW(9#5Nr2N|MXMh8g56W5lb3ADg)qr9');
define('LOGGED_IN_SALT', 'o5GMOL|Nzh6X]xf09eOQ9wC@C!12*/9/~4dA!Y#8v%gebkJ%0Bu9j+BMaK[2kv99');
define('NONCE_SALT', '85!58#wrt&F4s[s;y@@q71X[0@6|:SP_9k5E8%ZOda13m+!5(gw88aL0[/xf9(@W');


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'H0sLiW_';


/* Add any custom values between this line and the "stop editing" line. */


define('WP_ALLOW_MULTISITE', false);
define('WP_MEMORY_LIMIT', '512M');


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

define('WP_HOME', 'http://localhost/aschrms-mig');  // or http://127.0.0.1
define('WP_SITEURL', 'http://localhost/aschrms-mig');


/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';








