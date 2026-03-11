<?php
define('WP_CACHE', true); // WP-Optimize Cache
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
define( 'DB_NAME', 'wp' );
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
define( 'AUTH_KEY',         '!HI.LVY*7E&XvKy$vkOlsR.5?|xOTBa/@VsmX)$>(2s2/6&,!#Jc)AjANEWB_clf' );
define( 'SECURE_AUTH_KEY',  ';Hh{~rYgin:=DB2lg+(+T6y7x)%PaXfc?1A!YkCtL},->deKY_k+3zU<kyS0:~Gc' );
define( 'LOGGED_IN_KEY',    'P`B`EiS7LcU;_Cf[jdf,R4l6 &.$XU~`[W<ypwj,i|GlX6khu%&k)1gRmc?K.M?+' );
define( 'NONCE_KEY',        '{MB~-dX&#IlHiuR. -L@KxD,44>(_jFpns#C{4*LIt]HGU9PM%`gGP;^q[qLi=1r' );
define( 'AUTH_SALT',        'GbuLGNOT6!>Qn}:F-8|JQd{v*R_ErLa:bM ~9vzZ)yT1$mbq7N?WqUpuH{E@T),u' );
define( 'SECURE_AUTH_SALT', '3;p5mV`:!k9Lx*>@qmUE8O&wto/A3m{HH!{%gK~:30 ~u^:?NOlnP6J?x$9tJgRM' );
define( 'LOGGED_IN_SALT',   'xT[|XvQ#FGI&,?S[*=Ag#!922#TSe;MT6!5p@8p9Yj 3{-B=V97vy.&,n.lkYros' );
define( 'NONCE_SALT',       '}e{;# <,]2CA]Mi1V#bI75> 0i1A@aC7Q?iMsas_L4ktYz)Oz]I#ve=|aI<7-S;]' );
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
require_once ABSPATH . 'wp-settings.php';//Disable File Edits
if (!defined('DISALLOW_FILE_EDIT')) { define('DISALLOW_FILE_EDIT', true); }