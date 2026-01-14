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
define( 'DB_NAME', 'violenciadomesticasite' );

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
define( 'AUTH_KEY',         'd^/+;~Wf^ul=Xw8PMVsr~@( sk81n5~%/JMn0&V|jK,AI2Yl[Xod3[Q!+#BXX}db' );
define( 'SECURE_AUTH_KEY',  'J{_,@E42u$/vo3|K/64h9.p2N@S5)Ku!#z;zJ<~+4f4gcb,4~q/%.xFe{I@,2%E5' );
define( 'LOGGED_IN_KEY',    '}}#[S5x@W/lhKl[ir8a-&^@qcYqA8K5@0P{zebg;;csL]qGq=T3:x!;r!_gyK $v' );
define( 'NONCE_KEY',        'n~JO_r=puf4IdY_E*-M;~o|@R%@~$DKOjT$:_epn07%Pk-6VqE[W);E2_g<un#m<' );
define( 'AUTH_SALT',        'f9N!yvDHgK05I+;lbErF],ZEMEUD<3q<j/l=V=l)##XS)huk<xQg.X~/tvPok219' );
define( 'SECURE_AUTH_SALT', '^|#,yJg{@{AfMID/Gfs3u]8Pq3VK>C#7Uwb`am<|aIj_}8;we-&]nzSpa&%v= i;' );
define( 'LOGGED_IN_SALT',   ']g7c!XcUl;4}o4M-XZTeQ!j{OQtnIVe*+MO{lh XLIp?GnQ(WC>z65vH>FG[p,<,' );
define( 'NONCE_SALT',       '_VpGWp?-![&wZ}w`%Ix3p0C+wBR^2$Bf`qG4YlF){+N9^xf~UT;zWS+t+YE:Lr%h' );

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
