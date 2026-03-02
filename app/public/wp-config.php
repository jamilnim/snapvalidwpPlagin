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
define( 'AUTH_KEY',          'a]O`3e {c8A5p(_4g#Q-lAr4_9Q7m:)P0yj_1h! [,thvD R7OC$+(YI(<9qW<x%' );
define( 'SECURE_AUTH_KEY',   '2h-fsSam:LEDn{Cl4wOyqV!eWU~DI*Rj,?(n~O C,+Xj)`XD:R8L,PV!VigCN?Y>' );
define( 'LOGGED_IN_KEY',     'ud-Flh2oG4r!Cfvq@C{,Ci2P1nf$<xW(E4V=knR?bCTfqR08v]pra-Cdgpy,qq O' );
define( 'NONCE_KEY',         '1-rTzU[Q$:t_7c9&7&CP*7J[9bT~-kom=.Lk^1vEGrIHe%UyHd|4<G^S?My(w5Gp' );
define( 'AUTH_SALT',         '~e%N=*uq%6GrJdLX*?=6fYqR}[<@c89B=l-><Ahidg85HIQ;TD*:)7clwAd;U}`&' );
define( 'SECURE_AUTH_SALT',  '`{r}m?%8]-T+Ox@A?Bv9`b=u:Q&W2wAg.bU09rX{lc&N5bW}Y8)TFG{>}@,g3P~j' );
define( 'LOGGED_IN_SALT',    'lqmQ+gog{/:7W>a2;QQsc?8NqL)6UBAVH>mVJPNvsV*`f!OLM.*hP;BVNT@MH5ym' );
define( 'NONCE_SALT',        't:6`<GWR,[|Yq{<v_t qtCN_r>S~owVOyS!lE|9,A<u)EN}*_cG=r$rQ h&JRu1=' );
define( 'WP_CACHE_KEY_SALT', 'Yt7GRGjO%LAFgUT/P/pq{`P?8+=:J.}q-+|jo3d<0Cs3H=SA</`pYdsD<+n ED;R' );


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
