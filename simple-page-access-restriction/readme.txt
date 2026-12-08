=== Simple Page Access Restriction ===

Author URI: https://profiles.wordpress.org/pluginsandsnippets/
Plugin URI: https://wordpress.org/plugins/simple-page-access-restriction/
Contributors: pluginsandsnippets
Tags: page restrict, access restriction, page restriction, page redirect, page access restriction
Requires at least: 4.4
Tested up to: 7.1
Requires PHP: 5.6
Stable Tag: 1.0.37
License: GPL v2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
This plugin offers a simple way to restrict visits to select pages only to logged-in users and allows for page redirection to an existing login page.


== Description ==

Did you ever require to show certain pages to logged-in users only? You might have found a variety of WordPress Plugins to do this, but most of them are too complicated and too complex to use. What you might have preferred is a simple and easy-to-use plugin that allows you to restrict access to select WordPress pages to logged-in users only. Look no more; the **Simple Page Access Restriction Plugin** is what you need!

= Restricting Access to Select WordPress Pages =

**This plugin offers a simple way to restrict visits to select pages only to logged-in users and allows for page redirection to a defined (login) page of your choice.**

The plugin focuses on simplicity and is straightforward to use.


= Defining a Page for Redirection =

Simply define a (login) page, or a specified URL, in the plugin's settings where guest users should be redirected to in case they are not logged in upon visiting select pages.

Guest users visiting those pages will be redirected to the defined Login Redirect Page – as per the plugin’s setting.


= Access Restrictions for logged-in Users Only =

To restrict access to your pages to logged-in users only, simply open the respective page(s) in edit modus in WordPress. You will find a new Meta box inserted by our plugin where you can select to limit access to logged-in users only. This way, you have immediate clarity on which pages should only be visible to logged-in users.

The Simple Page Access Restriction Plugin allows you to easily restrict access to certain pages of your users' account, like a purchase history page, license or download pages to logged-in users only.

If you face any problem installing and bringing this plugin to work, please reach out in the [WordPress.org support forum](https://wordpress.org/support/plugin/simple-page-access-restriction/).

= What can the plugin be used for? =

**Building My Account Pages**: When you try to build My Account Pages, you might have noticed some pages using specific shortcodes (e.g. for Purchase History, Subscriptions, etc.) can still be accessed by Unauthorized Visitors. The pages typically show titles but empty Information below. This looks a bit strange and should not be allowed.

Simple Page Access Restriction Plugin can easily restrict select My Account Pages by redirecting visitors to a specified login page instead.

**Limiting Access for Visitors**: This plugin is very useful in restricting visitors on those web pages that must only be reserved for registered and logged-in users. Now with this plugin, you can select any page to restrict and redirect them to a specified login page very easily!


**Like this plugin?** Consider leaving a [5 star review](https://wordpress.org/support/plugin/simple-page-access-restriction/reviews/).


== Installation ==

1. Download the plugin zip file, then install and activate it on your WordPress website.

2. In the admin area, locate the plugin’s menu page “Simple Page Access Restriction”. Here you can see all the settings you can configure for this plugin.

3. Set a “Login Redirect Page”, where guest users will be redirected to, after trying to access a restricted page. Then Save Changes.

4. Then, you have to select the individual page(s)/post(s) you want to restrict for logged-in users only. Open the page(s)/post(s) individually in Edit modus, and in the metabox added by Simple Page Access Restriction Plugin on the right side tick the checkbox “For Logged-In Users Only”. Then Update the page.

5. Try to visit the restricted page on the frontend as a guest user, and it will automatically redirect you to the Login Redirect Page previously set on the Settings Page.

== Frequently Asked Questions ==


= How difficult is it to configure this plugin? =

The settings are intentionally kept very simple. All you have to do is to define the page to redirect to, and then simply use the metabox on each page, blog or custom post type to choose whether to redirect or not for guest users.


= Can I define a specific page to redirect guest users upon visiting selected pages? =

Yes, simply click on the "Simple Page Access Restriction" menu on the WordPress Admin Menu in order to open the Settings page to define this specific page.


= Can I define a specific URL to redirect guest users upon visiting selected pages? =

Yes, with the new plugin update, we now added a settings that allows users to enter a specified URL to set as a redirect page.


= How can I define a selected page to only allow logged in visitors? =

Simply open your page on WP-Admin and check the "For Logged-In Users Only" field that is inside the "Simple Page Access Restriction" box.


= What are the supported post types of this plugin? =

You can use this plugin on different post types, such as: Posts, Pages, Downloads, Support and Documentation and Testimonials.


= Can I remove all data from this plugin in case I need to remove the plugin? =

Yes, you can define this on the Settings page before removing this plugin. But don't worry, you won't need it, as this plugin will be extremely useful for you.


= Where can I ask for help? =

You may post a topic in the [WordPress.org support forum](https://wordpress.org/support/plugin/simple-page-access-restriction/) at any time.


== Changelog ==
= Version 1.0.37 - December 8, 2026 =
* Fix: Return valid JSON payload on 403 REST API responses for restricted posts

= Version 1.0.36 - December 6, 2026 =
* Fix: Prevent exclude_restricted_posts() from restricting non-search REST queries or overwriting existing meta_query clauses
* Fix: Allow logged-in users to see restricted posts in search results
* Fix: Load plugin textdomain on init for WordPress 6.7+ compatibility
* Fix: Harden review notice dismissal with nonce and capability checks, and dismiss when clicking Post Review
* Fix: Add capability check on metabox save and resolve PHP 8.x warnings on the Settings page
* New: Add Access Restriction status column and filter dropdown on supported post type list tables
* Cleanup: Remove deprecated website links, promo cards, newsletter signup box, and deactivation feedback modal
* Test: WordPress version 7.1

= Version 1.0.35 - February 17 2026 =
* Fix: Refactor restriction functions
* New: Add noindex and nofollow directives
* Test: WordPress version 6.9

= Version 1.0.34 - January 15, 2026 =
* Fix: Restriction of standard post taxonomies

= Version 1.0.33 - August 23, 2025 =
* Security: Fix CSRF issues

= Version 1.0.32 - May 24, 2025 =
* Security: Add nonce validation to settings and metabox handling

= Version 1.0.31 - April 16, 2025 =
* Test: WordPress version 6.8

= Version 1.0.30 - December 12, 2024 =
* Fix: Exclude restricted posts from GET and REST search queries

= Version 1.0.29 - July 31, 2024 =
* Fix: Allow query parameters in the redirect URL

= Version 1.0.28 - July 15, 2024 =
* Fix: Rating notice
* Fix: General bugs

= Version 1.0.27 - June 20, 2024 =
* Fix: General bugs

= Version 1.0.26 - June 19, 2024 =
* New: Taxonomy Restrictions
* New: Bulk Edit
* Fix: General bugs

= Version 1.0.25 - March 22, 2024 =
* Fix: WooCommerce Shop page support

= Version 1.0.24 - February 29, 2024 =
* Fix: Add nocache headers for the redirect response

= Version 1.0.23 - January 31, 2024 =
* Fix: Prevent unauthorized access to restricted posts via Rest API
* New: "Redirect To" parameter on Settings

= Version 1.0.21 - January 11, 2024 =
* Test: WordPress version 6.4

= Version 1.0.20 - September 22, 2023 =
* Capability to restrict all new posts
* Fix uninstall notifications not working correctly

= Version 1.0.19 - August 11, 2023 =
* Update Tested up to WordPress version

= Version 1.0.18 - August 1, 2023 =
* Add option to redirect to a custom URL
* General bug fixes

= Version 1.0.17 - July 31, 2023 =
* Fix issue with deactivation email not getting sent

= Version 1.0.16 - June 18, 2023 =
* Add support for custom post types

= Version 1.0.15 - December 28, 2022 =
* Disable the settings metabox (checkbox) on the selected Login Redirect Page

= Version 1.0.14 - December 9, 2022 =
* Improved WordPress Coding Standards

= Version 1.0.9 - October 10, 2022 =
* Removed unused source code

= Version 1.0.8 - August 24, 2022 =
* Fixed variable sanitization further

= Version 1.0.6 - August 22, 2022 =
* Fixed variable sanitization issues
* Fixed variable validation issues
* Fixed variable escaping issues
* Removed unused classes

= Version 1.0.5 - August 09, 2022 =
* Fixed uninstall process

= Version 1.0.3 - August 09, 2022 =
* Fixed plugin row meta
* Fixed plugin action links
* Fixed the Settings page layout
* Fixed setting description
* Fixed error log entry
* Removed license link
* Created readme.txt file

= Version 1.0.2 - May 04, 2022 =
* Separate License Page
* Separate Settings Page
* Fixed WP Standard

= Version 1.0.1 - June 05, 2021 =
* Bug Fix

= Version 1.0.0 - June 05, 2020 =
* Initial release
