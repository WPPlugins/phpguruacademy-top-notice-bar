=== PHPGuruAcademy Top Notice Bar ===
Contributors: diptiwork21
Donate link: https://phpguruacademy.com/
Tags: notice banner, top bar, announcement, homepage notice, working hours
Requires at least: 5.8
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A lightweight and beginner-friendly WordPress plugin to display a customizable notice banner (such as Working Hours) at the top of your homepage.

== Description ==

**PHPGuruAcademy Top Notice Bar** allows you to easily display an announcement or company working hours bar right at the top of your website's front page without editing any theme files.

Built with clean, secure WordPress coding standards, this plugin adds a simple settings page inside your WordPress dashboard so you can update the notice message anytime.

### Key Features:
* **Homepage Specific:** Automatically displays only on the front page (`is_front_page()`).
* **Easy Dashboard Control:** Change the notice text directly from **Settings > Top Notice**.
* **Lightweight & Fast:** Loads CSS strictly on the front page so the rest of your site stays fast.
* **Clean & Secure:** Uses WordPress Settings API, proper data sanitization, and clean uninstall support.

Learn more PHP and WordPress development tutorials at [PHPGuruAcademy](https://phpguruacademy.com/).

== Installation ==

1. Upload the `phpguruacademy-top-notice-bar` folder to the `/wp-content/plugins/` directory, or upload the `.zip` file via **Plugins > Add New > Upload Plugin** in your WordPress dashboard.
2. Activate the plugin through the **Plugins** menu in WordPress.
3. Go to **Settings > Top Notice** to enter and save your custom notice text.
4. Visit your website's homepage to see the top notice banner in action.

== Frequently Asked Questions ==

= Does this notice appear on all pages? =
No, by default it is designed to appear only on the main front page (homepage) of your website.

= How do I change the banner colors or font size? =
You can customize the styling by editing the `assets/css/style.css` file inside the plugin folder or by adding custom CSS in **Appearance > Customize > Additional CSS** using the `.top-notice-banner-block` class.

= Does it clean up database data when uninstalled? =
Yes, deleting the plugin from the WordPress dashboard automatically removes its saved settings from the `wp_options` table.

== Screenshots ==

1. PHPGuruAcademy Top Notice Bar displayed at the top of the homepage.
2. Simple settings page under Settings > PHPGuruAcademy Top Notice Bar in the WordPress admin dashboard.

== Changelog ==

= 1.0.0 =
* Initial release.
* Added front-page notice banner display using `wp_body_open`.
* Added WordPress Admin Settings page to customize notice text.
* Added clean uninstall support.

== Upgrade Notice ==

= 1.0.0 =
Initial release of PHPGuruAcademy Top Notice Bar.
