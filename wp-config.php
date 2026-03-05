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
define( 'DB_NAME', 'investk2_wp_4wymk' );

/** Database username */
define( 'DB_USER', 'inves_wp_wsacb' );

/** Database password */
define( 'DB_PASSWORD', '9t!D4X_K6?@$Ph1E' );

/** Database hostname */
define( 'DB_HOST', 'localhost:3306' );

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
define('AUTH_KEY', 'jTEHl&j9%10]4ooN83gX2)/a))~(F22Q7jTp)Y2T_2*:+%LxAx2;36m6or7TyNVk');
define('SECURE_AUTH_KEY', '3X|:14Kpg75Q2chYj84T-M[4@2&/Stil0R52y0;:3ZNKlXmsl73*74xv+U|-q~04');
define('LOGGED_IN_KEY', '9%sN3:!*bd2QEI-/6h7:#xDlKM])Z4bF2kWsR81V(392cI@6Z_non5:;Uvrm8Wf8');
define('NONCE_KEY', '(AD9t]!~uAEP@2a5Jk@+13/k)q@6ksm75PWuUe4~z1:5s5+g7R;aA~hL+Q&-!-9K');
define('AUTH_SALT', 'MuVbF)%%egV2-yaN|40t(nNo]gWY*36Snsn3~e(7)+2jmCG4mx0y35F@*CH84;Ma');
define('SECURE_AUTH_SALT', 'tbdp;!26-(YiS;~m~JI-34:4ABmh:51z+x06[+&#uB&E)hf7bFE80(/f#R9N~h&9');
define('LOGGED_IN_SALT', '7AL(Tqr+)[7370Oe4a&!o2175_T*MM%28QX255|*I0B#3U!ZufSm3~QdUmguUm0U');
define('NONCE_SALT', '*qEd#tVjt8&~y5+&~XY3-p8(kx~49l3L26H4bJhFc1tr*79o336)|v]zHPOIfp7I');


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'KtPHGbNJN_';


/* Add any custom values between this line and the "stop editing" line. */

define('WP_ALLOW_MULTISITE', true);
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

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
