<?php
/**
 * Plugin Name: Hilom Site
 * Description: Site-specific code for the Hilom Studio sample site: security hardening, JSON-LD structured data and the booking form's spam checks. Kept out of the theme so it survives a theme change.
 * Version:     1.0.0
 * Author:      Paolo Espero
 * License:     GPL-2.0-or-later
 * Text Domain: hilom-site
 *
 * @package HilomSite
 */

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/schema.php';
require_once __DIR__ . '/includes/contact.php';
