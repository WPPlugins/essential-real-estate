=== Essential Real Estate ===
Contributors: g5theme
Donate link: https://www.paypal.com/cgi-bin/webscr?cmd=_s-xclick&hosted_button_id=RC62AS34KU8WY
Tags: real estate, agency, agent, realtor, property
Requires at least: 4.5
Tested up to: 7.1
Stable tag: 5.3.9
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Completely plugins Real Estate. Management system which allows you to own and maintain a real estate marketplace, intro website.

== Description ==

[Main Site](http://plugins.g5plus.net/ere/?utm_source=wp&utm_medium=ere_description&utm_content=website_introduction) | [Docs](http://document.g5plus.net/essential-real-estate/) | [Add-ons](http://plugins.g5plus.net/ere/add-ons/?utm_source=wp&utm_medium=ere_description&utm_content=ere_colors#ere_colors) | [Premium Theme](https://themeforest.net/item/homeid-real-estate-wordpress-theme/30203159&utm_source=wp&utm_medium=ere_description_premium_theme_menu&utm_content=view_demo_homeid)

There are full features needed for a real estate website, easy to customize and overwrite templates. Allow to manage property listings and submit property via back-end and front-end. Supported global payment, build market, agent management,...etc.
FREE plugins but already all PREMIUM FEATURES.

= Demo with premium theme =
* Click [Create Demo](http://sandbox.g5plus.net/beyot/) to create temporary website.

> You can [View demo or buy Homeid WP theme](https://themeforest.net/item/homeid-real-estate-wordpress-theme/30203159?utm_source=wp&utm_medium=ere_description&utm_content=view_demo_homeid).
> You can [View demo or buy Beyot WP theme](https://themeforest.net/item/beyot-wordpress-real-estate-theme/19514964?utm_source=wp&utm_medium=ere_description&utm_content=view_demo_beyot).
> You can [View demo or buy Benaa WP theme](https://themeforest.net/item/benaa-real-estate-wordpress-theme/21413304?utm_source=wp&utm_medium=ere_description&utm_content=view_demo_benaa).

= Sample Data Demo =
* Download xml file: [sample-data.xml](http://document.g5plus.net/essential-real-estate/sample-data.xml)
* Download zip file: [sample-data.zip](http://document.g5plus.net/essential-real-estate/sample-data.zip)

== Add-ons ==
* [ERE Download - Addons Free](https://plugins.g5plus.net/ere/add-ons/?utm_source=wp&utm_medium=ere_description&utm_content=ere_download#ere_download)
* [ERE Colors - Addons Free](http://plugins.g5plus.net/ere/add-ons/?utm_source=wp&utm_medium=ere_description&utm_content=ere_colors#ere_colors)
* [ERE Recently Viewed - Addons Free](http://plugins.g5plus.net/ere/add-ons/?utm_source=wp&utm_medium=ere_description&utm_content=ere_recently_viewed#ere_recently_viewed)
* [ERE Similar Properties - Addons Free](http://plugins.g5plus.net/ere/add-ons/?utm_source=wp&utm_medium=ere_description&utm_content=ere_similar_properties#ere_similar_properties)


#### Video how to
[youtube https://www.youtube.com/playlist?list=PL_DzVbdOfv7EJSkMOf84gpYGzZqvrwv4H&utm_source=wp&utm_medium=ere_description&utm_content=video_howto]

= Features =

* Already define pages for Real Estate website like: Search Page, Listing Properties, Listing Agent, Agency, Payment, Profile,...
* Submit property via Back-End and Front-End
* Manage property listings via Back-End and Front-End
* Can add custom fields for property
* Easy to customize
* Flexible Search
* Favorite Properties
* Saved Searches Properties
* Compare Properties
* Print Properties
* Nearby Place
* Membership Packages
* Management invoices, User Profiles,...
* Listing Expiration Date
* Paid Submission Type: Free, Pay per Package, Pay per Listing
* Payment Method: Paypal, Stripe, Wire Transfer
* Email Listing Alerts
* Featured Listings
* Related Listing
* Google Suggestions, Geo Location Search, Map Directions
* Supported Google Captcha
* Social Login, Social Share
* Multiple Listing Layouts
* Fully Responsive
* Gallery, Video, 360 Virtual Tour, ...
* Contact Agent
* Private Note
* Compatible With Visual Composer plugin
* Compatible With WPML plugin

== Installation ==

Do follow to install plugins:

1. Upload the plugin files to the `/wp-content/plugins/plugin-name` directory, or install the plugin through the WordPress plugins screen directly.
1. Activate the plugin through the 'Plugins' screen in WordPress
1. Go to menu Essential Real Estate -> Real Estate Options screen to configure the plugin


== Frequently Asked Questions ==

= Is Essential Real Esate Free? =
Yes! it's always will be free.

== Screenshots ==

1. Essential Real Esate Options: all features of plugin, where user can use to setting.
2. Add New Property screenshot on backend
3. Manage Agents: display how to manage Agents on backend
4. Approve Property: screenshot show how to approved a Property(when setting need Approved mode) on backend
5. Invoice for print when user payment
6. Add new Property on frontend
7. User management features on frontend
8. Payment method already supported
9. My profile of user on frontend management
10. Listing properties with features on frontend

== Upgrade Notice ==

= 5.3.8 =
Security release (stored XSS via carousel options in front-end property submissions). Existing content is not changed: check existing properties and admin accounts. Custom carousel navText/dotsData options may be ignored. Clear page/CDN cache after updating.

== Changelog ==
= 5.3.9 =
* Security: Fix reflected DOM-based Cross-Site Scripting in the bundled VR View viewer (public/assets/packages/vr-view) via the url and image query parameters, reported via Patchstack. Error messages are now written as plain text and no longer include the requested URL
* Security: VR View only loads url, image, video, object, preview and audio parameters that are http(s) URLs. Scene label and button text is written as plain text
* Security: VR View page now sends a Content Security Policy (script-src 'self') and the unused inline script was removed
* Security: The 360 image preview in the front-end property form builds its iframe with an encoded image URL instead of concatenated HTML
* Note: Please clear your page cache / CDN cache after updating so visitors load the new vrview.js and ere-property.js

= 5.3.8 =
* Security: Fix stored DOM-based Cross-Site Scripting via Owl Carousel options (data-plugin-options, e.g. navElement) injected into the front-end property description by users with the ere_customer role, reported via Wordfence
* Security: HTML submitted from the front-end (property description, custom textarea fields, floor plans, other contact description, property reviews) no longer keeps data-* attributes or the class names used by plugin/theme scripts (ere__*, ere-*, g5plus__*, owl-*). Other HTML (text formatting, links, images, style, other classes) is kept as before. Editing from wp-admin is not affected
* Security: Carousels (.ere__owl-carousel) ignore unsafe options read from data-plugin-options: navElement, itemElement, stageElement, responsiveBaseElement, dotsData. navContainer/dotsContainer only accept a simple selector (.class or #id), navText only accepts plain text or an empty <i class="..."></i> / <span class="..."></span> icon, other text options only accept letters, numbers and basic punctuation
* Security: Review star rating ignores HTML options (filledStar, emptyStar, clearButton, captions, theme) read from data-options
* Note: Existing properties are not modified. Administrators should check existing properties for injected markup (search property content and custom fields for "plugin-options", "ere__owl-carousel" or "onerror") and check the Users list for unknown administrator accounts
* Note: If you customized carousel options through the ere_*_owl_options filters or template overrides, check that they still apply. Custom navText HTML (other than an icon tag), dotsData and the *Element options are now ignored
* Note: Please clear your page cache / CDN cache after updating so visitors load the new ere-carousel.js and ere-main.js
* Developer: New functions ere_kses_user_content(), ere_filter_user_content_kses(), ere_sanitize_filter_user_content_kses(), filters ere_user_content_allowed_html, ere_user_content_reserved_class_pattern and JS method ERE_Carousel.sanitizeOptions()

= 5.3.7 =
* Security: Fix stored Cross-Site Scripting via property title in property listing images and single property gallery (alt/title attributes), reported via Wordfence
* Security: Escape property title in map popups, search map results and Google Maps directions
* Note: Themes overriding loop/property-image.php or single-property/gallery.php should replace the_title() with the_title_attribute() in alt/title attributes

= 5.3.6 =
* Security: Fix incomplete patch for arbitrary email sending in contact agent form - the recipient is now resolved server-side from the property, agent or agency (CVE-2026-90964 bypass, reported by Aabideen Bangash via WPScan)
* Security: Contact messages for properties using "Other contact" by non-privileged authors are sent to the author's account email. To keep sending to the "Other contact" email, use the filter ere_trust_property_other_contact_mail
* Security: Changing the account email from the front-end profile now requires confirmation from the new address
* Security: When "Enable password" is on, new accounts must be activated from the link sent to their email before they can log in. Administrators can activate accounts manually from Users list. Accounts never activated within 48 hours are removed when someone registers the same username or email
* Security: Fix non-admin users overwriting any agent's details from the wp-admin profile page
* Security: Rate limit contact form submissions (10 per 10 minutes per visitor IP and recipient, filter: ere_contact_agent_rate_limit)
* Note: Themes overriding global/contact-form.php or single-property/contact-agent.php must replace the target_email hidden field with contact_type and contact_id
* Note: Please clear your page cache after updating so contact forms use the new fields

= 5.3.5 =
* Security: Fix unauthenticated disclosure of unpublished properties in print property
* Security: Fix unauthenticated disclosure of unpublished property images in gallery and compare
* Security: Fix arbitrary email sending in contact agent form
* Security: Fix free package activation for paid packages
* Security: Fix missing authorization in print invoice
* Security: Fix arbitrary attachment deletion in property form
* Security: Fix missing authorization when editing property from front-end form

= 5.3.4 =
* Security: Fix authenticated PHP Object Injection in saved search (reported by Wordfence)
* Security: Escape saved search parameters output

= 5.3.3=
* Fix Missing Authorization in function property feature

= 5.3.2=
* Fix agent position in single property

= 5.3.1=
* Fix get_posts when using wpml in smart-framework

= 5.3.0 =
* Fix shortcode in gutenberg editor

= 5.2.9 =
* Fix missing fontawesome

= 5.2.8 =
* Add social profile tiktok for agent and angency
* Update fontawesome version 6.6.0

= 5.2.7 =
* Fix function ere_get_format_number

= 5.2.6 =
* Fix shortcode compare

= 5.2.5 =
* Fix missing icon wishlist

= 5.2.4 =
* Fix authorization to authenticated in plugin option

= 5.2.3 =
* Fix font management

= 5.2.2 =
* Fix widget ERE Listing Property Taxonomy
* Fix vulnerable to Local File Inclusion


= 5.2.1 =
* Fix vulnerable to Local File Inclusion

= 5.2.0 =
* Fix widget mortgage calculator

= 5.1.9 =
* Fix error CSRF in setup pages

= 5.1.8 =
* Fix query property by features

= 5.1.7 =
* Fix capabilities for post_types: "trans_log", "invoice" and "user_package"
= 5.1.6 =

* Fix error verify captcha register user

= 5.1.5 =
* Fix save meta-box in smart-framework

= 5.1.4 =
* Fix Quick edit in custom post type

= 5.1.3 =
* Fix function Additional details in property page

= 5.1.2 =
* Fix issue send mail

= 5.1.1 =
* Fix function Additional details in property page

= 5.1.0 =
* Fix function 'ere_image_resize_url'

= 5.0.9 =
* Fix qr code in property print page

= 5.0.8 =
* Fix enqueue js select2 in shortcode property search map

= 5.0.7 =
* Add option enable/disable status tab in advanced search form

= 5.0.6 =
* Update shortcode search map

= 5.0.5 =
* Remove link author property

= 5.0.4 =
* Fix: issue don't display action hidden in page my-property

= 5.0.3 =
* Fix: issue template single property feature

= 5.0.2 =
* Fix error template single property feature

= 5.0.1 =
* Fix: Update ere customer role

= 5.0.0 =
* Improved property search form in shortcode property-search, property-advanced-search, property-search-map
* Improved css shortcode property-search, property-advanced-search, property-search-map
* Improved query property in archive property and shortcode property-search, property-advanced-search, property-search-map
* Improved property search field
* Improved archive property
* Fix title popup save-search-modal
* Improved css dashboard pages
* Improved css package item
* Add filters in my favorites pages
* Add hook 'ere_update_profile_ajax_success'
* Improved shortcode property
* Add template heading
* Add hook 'ere_loop_property_heading', 'ere_after_loop_property_heading' in template loop/property.php
* Add filter 'ere_loop_property_image_size_default'
* Improved shortcode property-carousel
* Improved css page archive property
* Fix shortcode agency error when logo is empty
* Improved shortcode property-mini-search
* Change action 'ere_advanced_search_before_main_content' to action 'ere_before_advanced_search'
* Improved shortcode property gallery
* Improved shortcode property slider
* Improved shortcode property type
* Improved css shortcode agent
* Improved shortcode property featured
* Improved css single agent page
* Improved review in single agent page and single agent page
* Improved css widget agent
* Improved single property page
* Update widget mortgage-calculator
* Update widget listing-property-taxonomy
* Update shortcode agency
* Update single agency page
* Update my property page
* Update css submit property page
* Update login, register page
* Update rtl css
* Add shortcode nearby place
* Update shortcode property map
* Add filter 'ere_get_measurement_units_land_area', 'ere_get_measurement_units'

= 4.4.5 =
* Fix: Security issue remove attachment in submit property shortcode
* Fix: Adding capability checks
* Update: Ere Customer Role
* Add: function ere_is_cap_customer

= 4.4.4 =
* Fix: Security issue remove attachment in submit property shortcode
* Add filter: ere_get_measurement_units
* Add filer: ere_get_measurement_units_land_area

= 4.4.3 =
* Add action: ere_update_profile_ajax_success
* Add action: ere_relist_per_package_done
* Add filter: ere_check_edit_property_for_per_package
* Update: issue send mail in mailer background process
* Fix: Security issue remove attachment in submit property shortcode
* Fix: XSS security issue in property map shortcode

= 4.4.2 =
* Fix don't display additional fields in single property

= 4.4.1 =
* improve template single property features tab

= 4.4.0 =
* Fixed: Prevent users with limited privileges on the site, like subscribers, from momentarily uploading malicious PHP files disguised as ZIP archives, which may lead to remote code execution.
* Fixed: Apply proper capability checks on its AJAX actions, which among other things, don't allow attackers with a subscriber account to conduct Stored XSS attacks.
* Fixed: apply proper capability checks on its AJAX actions, which among other things, don't allow attackers with a subscriber account to conduct Denial of Service attacks.

= 4.3.5 =
* Fix template property title

= 4.3.4 =
* Add template ere_template_loop_property_price, ere_template_loop_property_title, ere_template_loop_property_location
* Fix style property tabs

= 4.3.3 =
* Fix function user_package_available

= 4.3.2 =
* Fix page payment redirect to homepage

= 4.3.1 =
* Check package is visible

= 4.3.0 =
* Fix display property feature in single property page

= 4.2.9 =
* Fix error javascript in compare page

= 4.2.8 =
* Fix display duplicate Captcha at login form

= 4.2.7 =
* Remove option "enable_social_login"
* Remove option "enable_social_login"

= 4.2.6 =
* Fix error of registering as agent multiple times

= 4.2.5 =
* Fix auto height gallery property

= 4.2.4 =
* Fix error action view gallery of property
* Fix style property label

= 4.2.3 =
* Update template socialshare

= 4.2.2 =
* Add method set_messsage for class ERE_Shortcodes

= 4.2.1 =
* Add filter: ere_user_package_available
* Add action: ere_submit_property_done
* Add payment type in payment completed page

= 4.2.0 =
* Fix edit link in field selectize smart framework

= 4.1.9 =
* Add action hook: ere_register_user_success
* Change class: ERE_Profile

= 4.1.8 =
* Fix translation text in file ere-property.js

= 4.1.7 =
* Fix save post meta when preview change

= 4.1.6 =
* Fix error remove property price when preview change

= 4.1.5 =
* Add: function remove featured of property in my property page

= 4.1.4 =
* Add: Action ere_include_library
* Add: Filter ere_invoice_total_money
* Add: Filter ere_get_invoice_payment_type
* Add: Filter ere_trans_log_total_money

= 4.1.3 =
* Fix: issue background field

= 4.1.2 =
* Update typography field

= 4.1.1 =
* Fix issue sanitizes text data

= 4.1.0 =
* Update google font

= 4.0.9 =
* Fix display single property floor

= 4.0.8 =
* Fix issue sanitize panel value and repeater value

= 4.0.7 =
* Fix sanitize_url payment return link

= 4.0.6 =
* Fix: issue single property tab (overview, featured, ect...)

= 4.0.5 =
* Fix: issue sanitize_text_field for html content

= 4.0.4 =
* Fix: render html attr boolean type

= 4.0.3 =
* Fix: issue taxonomy metabox in property page

= 4.0.2 =
* Fix: owl responsive issue

= 4.0.1 =
* Add filter wp_kses_allowed_html: allow svg tag
* Fix: condition issue in theSelected and theChecked
* Add new action: ere_insert_user_package

= 4.0.0 =
* Fix Reflected Cross-Site Scripting issue.
* Update: out of date libraries
* Remove: Libraries that are no longer maintained are not permitted
* Remove: Calling files remotely
* Fix: Variables and options must be escaped when echo'd
* Don't use calls like // phpcs:ignore and // WPCS: XSS ok."

= Older versions =
* See the full changelog: https://plugins.svn.wordpress.org/essential-real-estate/trunk/changelog.txt
