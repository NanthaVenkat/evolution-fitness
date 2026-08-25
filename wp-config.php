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
define( 'DB_NAME', 'evolution_fitness' );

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
define( 'AUTH_KEY',         'T Vq16)gQ/2%T@*ImXd,;?m[E&%YrayI}jz<bKKIJC8+z)@gv5KPfB!zd*rXoHC;' );
define( 'SECURE_AUTH_KEY',  '{~7|g]N0v#iSytDB`kh5LSNs )X:R=&#y%gCf<[.(oi[#,:|u`C|{s|Z0ke1.>$5' );
define( 'LOGGED_IN_KEY',    '>)wSc#Q1R.y-mNu12/F[zYI.P^~Az!pCvSGAD@5eCE<tpGC<r;_F#Ah~B$8#%pI%' );
define( 'NONCE_KEY',        'zUzEI@H@_;L?`/LwEMF|a:!_D|a!2v}py@%3^iWEv_M5H1Fi*<x`Bj* 5fV?=HS%' );
define( 'AUTH_SALT',        'ayF@m4$tZ`X[#YJNfslK[Hg4I;xbqg_>35l{] hHFZSF+6)^5h7G6<|q9.I@&E[j' );
define( 'SECURE_AUTH_SALT', ',v9)j!A4{r%641!duhP:j-LJ-&gsRm`N%(5v/h=A#9,A@I|JA#:<jlX)BYp^Mktw' );
define( 'LOGGED_IN_SALT',   '3i0`do52j0lgdC:s4hLf%yMV%h}/Px[-H(ech$S},L<l~]ctcx+j/::0vcYSv<aE' );
define( 'NONCE_SALT',       'q+>xF26t68)kcY?3l$E;ZZ=#>WQcst0dB]E6&]8HE>vA_eenuVn;xh e)^5uTLS3' );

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
