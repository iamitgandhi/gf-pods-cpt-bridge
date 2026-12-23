=== GF PODS CPT Bridge ===
Contributors: iamitgandhi
Tags: gravity-forms, pods, custom-post-types, automation, cpt
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Automatically maps Gravity Forms submissions into Custom Post Types and PODS fields with pending editorial review.

== Description ==

GF PODS CPT Bridge hooks into `gform_after_submission` to create sanitized, `pending` Custom Post Type entries from Gravity Forms submissions, with optional PODS field syncing.

== Installation ==

1. Upload the `gf-pods-cpt-bridge` folder to `/wp-content/plugins/`.
2. Activate the plugin through the **Plugins** menu in WordPress.
3. Configure your form ID and field mapping using the `gf_pods_cpt_bridge_mapping` filter.

== Changelog ==

= 1.0.0 =
* Initial release.
