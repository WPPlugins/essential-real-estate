Changelog
=========
### 5.3.9 - November 30, 2026
* Security: Fix reflected DOM-based Cross-Site Scripting in the bundled VR View viewer (public/assets/packages/vr-view) via the url and image query parameters, reported via Patchstack. Error messages are now written as plain text and no longer include the requested URL
* Security: VR View only loads url, image, video, object, preview and audio parameters that are http(s) URLs. Scene label and button text is written as plain text
* Security: VR View page now sends a Content Security Policy (script-src 'self') and the unused inline script was removed
* Security: The 360 image preview in the front-end property form builds its iframe with an encoded image URL instead of concatenated HTML
* Note: Please clear your page cache / CDN cache after updating so visitors load the new vrview.js and ere-property.js

### 5.3.8 - November 25, 2026
* Security: Fix stored DOM-based Cross-Site Scripting via Owl Carousel options (data-plugin-options, e.g. navElement) injected into the front-end property description by users with the ere_customer role, reported via Wordfence
* Security: HTML submitted from the front-end (property description, custom textarea fields, floor plans, other contact description, property reviews) no longer keeps data-* attributes or the class names used by plugin/theme scripts (ere__*, ere-*, g5plus__*, owl-*). Other HTML (text formatting, links, images, style, other classes) is kept as before. Editing from wp-admin is not affected
* Security: Carousels (.ere__owl-carousel) ignore unsafe options read from data-plugin-options: navElement, itemElement, stageElement, responsiveBaseElement, dotsData. navContainer/dotsContainer only accept a simple selector (.class or #id), navText only accepts plain text or an empty `<i class="..."></i>` / `<span class="..."></span>` icon, other text options only accept letters, numbers and basic punctuation
* Security: Review star rating ignores HTML options (filledStar, emptyStar, clearButton, captions, theme) read from data-options
* Note: Existing properties are not modified. Administrators should check existing properties for injected markup (search property content and custom fields for "plugin-options", "ere__owl-carousel" or "onerror") and check the Users list for unknown administrator accounts
* Note: If you customized carousel options through the ere_*_owl_options filters or template overrides, check that they still apply. Custom navText HTML (other than an icon tag), dotsData and the *Element options are now ignored
* Note: Please clear your page cache / CDN cache after updating so visitors load the new ere-carousel.js and ere-main.js
* Developer: New functions ere_kses_user_content(), ere_filter_user_content_kses(), ere_sanitize_filter_user_content_kses(), filters ere_user_content_allowed_html, ere_user_content_reserved_class_pattern and JS method ERE_Carousel.sanitizeOptions()

### 5.3.7
* Security: Fix stored Cross-Site Scripting via property title in property listing images and single property gallery (alt/title attributes), reported via Wordfence
* Security: Escape property title in map popups, search map results and Google Maps directions
* Note: Themes overriding loop/property-image.php or single-property/gallery.php should replace the_title() with the_title_attribute() in alt/title attributes

### 5.3.6
* Security: Fix incomplete patch for arbitrary email sending in contact agent form - the recipient is now resolved server-side from the property, agent or agency (CVE-2026-90964 bypass, reported by Aabideen Bangash via WPScan)
* Security: Contact messages for properties using "Other contact" by non-privileged authors are sent to the author's account email. To keep sending to the "Other contact" email, use the filter ere_trust_property_other_contact_mail
* Security: Changing the account email from the front-end profile now requires confirmation from the new address
* Security: When "Enable password" is on, new accounts must be activated from the link sent to their email before they can log in. Administrators can activate accounts manually from Users list. Accounts never activated within 48 hours are removed when someone registers the same username or email
* Security: Fix non-admin users overwriting any agent's details from the wp-admin profile page
* Security: Rate limit contact form submissions (10 per 10 minutes per visitor IP and recipient, filter: ere_contact_agent_rate_limit)
* Note: Themes overriding global/contact-form.php or single-property/contact-agent.php must replace the target_email hidden field with contact_type and contact_id
* Note: Please clear your page cache after updating so contact forms use the new fields

### 5.3.5
* Security: Fix unauthenticated disclosure of unpublished properties in print property
* Security: Fix unauthenticated disclosure of unpublished property images in gallery and compare
* Security: Fix arbitrary email sending in contact agent form
* Security: Fix free package activation for paid packages
* Security: Fix missing authorization in print invoice
* Security: Fix arbitrary attachment deletion in property form
* Security: Fix missing authorization when editing property from front-end form

### 5.3.4
* Security: Fix authenticated PHP Object Injection in saved search (reported by Wordfence)
* Security: Escape saved search parameters output

### 5.3.3 - June 01, 2026
* Fix Missing Authorization in function property feature

### 5.3.2 - April 20, 2026
* Fix agent position in single property

### 5.3.1 - April 14, 2026
* Fix get_posts when using wpml in smart-framework

### 5.3.0 - April 09, 2026
* Fix shortcode in gutenberg editor

### 5.2.9 - March 30, 2026
* Fix missing fontawesome

### 5.2.8 - March 25, 2026
* Add social profile tiktok for agent and angency
* Update fontawesome version 6.6.0

### 5.2.7 - March 20, 2026
* Fix function ere_get_format_number

### 5.2.6 - February 03, 2026
* Fix shortcode compare

### 5.2.5 - January 29, 2026
* Fix missing icon wishlist

### 5.2.4 - January 28, 2026
* Fix authorization to authenticated in plugin option

### 5.2.3 - January 27, 2026
* Fix font management

### 5.2.2 - July 02, 2025
* Fix widget ERE Listing Property Taxonomy
* Fix vulnerable to Local File Inclusion

### 5.2.1 - March  10, 2025
* Fix vulnerable to Local File Inclusion

### 5.2.0 - March  03, 2025
* Fix widget mortgage calculator

### 5.1.9 - January  07, 2025
* Fix error CSRF in setup pages

### 5.1.8 - December 20, 2024
* Fix query property by features

### 5.1.7 - December 09, 2024
* Fix capabilities for post_types: "trans_log", "invoice" and "user_package"

### 5.1.6 - November 29, 2024
* Fix error verify captcha register user

### 5.1.5 - November 14, 2024
* Fix save meta-box in smart-framework

### 5.1.4 - November 12, 2024
* Fix Quick edit in custom post type

### 5.1.3 - October 21, 2024
* Fix function Additional details in property page

### 5.1.2 - October 15, 2024
* Fix issue send mail

### 5.1.1 - October 14, 2024
* Fix function Additional details in property page

### 5.1.0 - October 02, 2024
* Fix function 'ere_image_resize_url'

### 5.0.9 - September 27, 2024
* Fix qr code in property print page

### 5.0.8 - September 16, 2024
* Fix enqueue js select2 in shortcode property search map

### 5.0.7 - September 12, 2024
* Add option enable/disable status tab in advanced search form

### 5.0.6 - September 12, 2024
* Update shortcode search map

### 5.0.5 - August 27, 2024
* Remove link author property

### 5.0.4 - August 21, 2024
* Fix: issue don't display action hidden in page my-property

### 5.0.3 - August 09, 2024
* Fix: issue template single property feature

### 5.0.2 - August 09, 2024
* Fix error template single property feature

### 5.0.1 - July 29, 2024
* Fix: Update ere customer role

### 5.0.0 - July 22, 2024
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

### 4.4.5 - July 01, 2024
* Fix: Security issue remove attachment in submit property shortcode
* Fix: Adding capability checks
* Update: Ere Customer Role
* Add: function ere_is_cap_customer

### 4.4.4 - June 24, 2024
* Fix: Security issue remove attachment in submit property shortcode
* Add filter: ere_get_measurement_units
* Add filer: ere_get_measurement_units_land_area

### 4.4.3 - June 04,2024
* Add action: ere_update_profile_ajax_success
* Add action: ere_relist_per_package_done
* Add filter: ere_check_edit_property_for_per_package
* Update: issue send mail in mailer background process
* Fix: Security issue remove attachment in submit property shortcode
* Fix: XSS security issue in property map shortcode

### 4.4.2 - December 21,2023
* Fix don't display additional fields in single property

### 4.4.1 - December 15,2023
* improve template single property features tab

### 4.4.0 - December 14,2023
* Fixed: Prevent users with limited privileges on the site, like subscribers, from momentarily uploading malicious PHP files disguised as ZIP archives, which may lead to remote code execution.
* Fixed: Apply proper capability checks on its AJAX actions, which among other things, don't allow attackers with a subscriber account to conduct Stored XSS attacks.
* Fixed: apply proper capability checks on its AJAX actions, which among other things, don't allow attackers with a subscriber account to conduct Denial of Service attacks.

### 4.3.5 - December 04,2023
* Fix template property title

### 4.3.4 - November 30,2023
* Add template ere_template_loop_property_price, ere_template_loop_property_title, ere_template_loop_property_location
* Fix style property tabs

### 4.3.2 - November 13,2023
* Fix page payment redirect to homepage

### 4.3.1 - November 01,2023
* Check package is visible

### 4.3.0 - October 24,2023
* Fix display property feature in single property page

### 4.2.9 - October 18,2023
* Fix error javascript in compare page

### 4.2.8 - October 13,2023
* Fix display duplicate Captcha at login form

### 4.2.7 - October 10,2023
* Remove option "enable_social_login"
* Change css to scss file main.css

### 4.2.6 - September 21,2023
* Fix error of registering as agent multiple times

### 4.2.5 - August 16,2023
* Fix auto height gallery property

### 4.2.4 - August 03,2023
* Fix error action view gallery of property
* Fix style property label

### 4.2.3 - June 13,2023
* Update template socialshare

### 4.2.2 - June 12,2023
* Add method set_messsage for class ERE_Shortcodes

### 4.2.1 - June 09,2023
* Add filter: ere_user_package_available
* Add action: ere_submit_property_done
* Add payment type in payment completed page

### 4.2.0 - May 29,2023
* Fix edit link in field selectize smart framework

### 4.1.9 - May 24,2023
* Add action hook: ere_register_user_success
* Change class: ERE_Profile

### 4.1.8 - May 15,2023
* Fix translation text in file ere-property.js

### 4.1.7 - May 10,2023
* Fix save post meta when preview change

### 4.1.6 - May 10,2023
* Fix error remove property price when preview change

### 4.1.5 - April 27,2023
* Add function remove featured of property in my property page

### 4.1.4 - April 05,2023
* Add: Action ere_include_library
* Add: Filter ere_invoice_total_money
* Add: Filter ere_get_invoice_payment_type
* Add: Filter ere_trans_log_total_money

### 4.1.3 - December 19,2022
* Fix issue background field

### 4.1.2 - December 15,2022
* Update field typography

### 4.1.1 - December 14,2022
* Fix issue sanitizes text data

### 4.1.0 - December 12,2022
* Update google font

### 4.0.9 - December 08,2022
* Fix display single property floor

### 4.0.8 - December 08,2022
* Fix issue sanitize panel value and repeater value

### 4.0.7 - December 05,2022
* Fix sanitize_url payment return link

### 4.0.6 - December 02,2022
* Fix: issue single property tab (overview, featured, ect...)

### 4.0.5 - November 30,2022
* Fix: issue sanitize_text_field for html content

### 4.0.4 - November 29,2022
* Fix: render html attr boolean type

### 4.0.3 - November 26,2022
* Fix: issue taxonomy metabox in property page

### 4.0.2 - November 25,2022
* Fix: owl responsive issue

### 4.0.1 - November 24,2022
* Add filter wp_kses_allowed_html: allow svg tag
* Fix: condition issue in theSelected and theChecked
* Add new action: ere_insert_user_package

### 4.0.0 - November 21,2022
* Fix Reflected Cross-Site Scripting issue.
* Update: out of date libraries
* Remove: Libraries that are no longer maintained are not permitted
* Remove: Calling files remotely
* Fix: Variables and options must be escaped when echo'd
* Don't use calls like // phpcs:ignore and // WPCS: XSS ok."

### 3.9.6 - November 17,2022
* Fix Reflected Cross-Site Scripting issue.
* encodeURIComponent property search

### 3.9.5 - October 06,2022
* Fix widget top agent order by total property in elementor editor

### 3.9.4 - October 04,2022
* Fix widget top agent order by total property

### 3.9.3 - August 24,2022
* Fix warning empty property location

### 3.9.2 - July 21,2022
* Fix display Property Media in submit property page

### 3.9.1 - July 13,2022
* Fix function ere_is_agent

### 3.9.0 - May 04,2022
* Update function make property feature in property list admin

### 3.8.9 - April 22,2022
* Change register google map assets

### 3.8.8 - April 19,2022
* Fix tooltip

### 3.8.7 - April 02,2022
* Fix ajax shortocde property

### 3.8.6 - April 02,2022
* Fix ajax shortocde property gallery

### 3.8.5 - April 02,2022
* Fix don't display map in shortcode property search

### 3.8.4 - March 28,2022
* Fix enqueue script in shortcode Property Slider

### 3.8.3 - March 28,2022
* Fix enqueue script in shortcode Property Carousel

### 3.8.2 - March 25,2022
* Update filter css field for shortcode Property Search

### 3.8.1 - March 24,2022
* Fix enqueue script in shortcode Property Search
* Fix enqueue script in shortcode Property Gallery
* Fix enqueue script in shortcode Property Featured
* Fix enqueue script in shortcode Property Advanced Search

### 3.8.0 - March 22,2022
* Fix enqueue script in shortcode Property Search Map

### 3.7.9 - February 08,2022
* Fix display custom field in search form

### 3.7.8 - January 20,2022
* Fix shortcode property search

### 3.7.7 - January 20,2022
* Add filter: ere_property_vars
* Add filter: ere_main_vars

### 3.7.6 - January 06, 2022
* Update 10 icon file type in property attachment

### 3.7.5 - December 23, 2021
* Fix show single property video with domain "https://youtu.be/"

### 3.7.4 - November 22, 2021
* Fix error show property price when change config Decimal Separator

### 3.7.3 - November 17, 2021
* Fix show additional fields in advanced search form

### 3.7.2 - November 08, 2021
* Fix not display property_status in function print property

### 3.7.1 - November 02, 2021
* Fix autoplaytimeout in shortcode property_gallery

### 3.7.0 - September 30, 2021
* Fix redirect loop when login page same home page

### 3.6.9 - August 16, 2021
* Fix order by menu order when show property featured top list

### 3.6.8 - August 05, 2021
* Update shortcode property, property carousel

### 3.6.7 - August 03, 2021
* Fix widget "ERE Listing Property Taxonomy" for WordPress 5.8

### 3.6.6 - August 02, 2021
* Fix change font

### 3.6.5 - June 29, 2021
* Compatible with WordPress 5.8

### 3.6.4 - June 16, 2021
* Fix translation addition fields width wpml in backend

### 3.6.3 - June 08, 2021
* Fix search with language Greek
* Fix upload image with wpml

### 3.6.2 - June 05, 2021
* Disable scroll when search ajax
* Fix function ere_get_format_number

### 3.6.1 - June 02, 2021
* Add field room to search form
* Fix view galley property when search ajax

### 3.6.0 - June 01, 2021
* Fix get current language when ajax wpml

### 3.5.9 - May 31, 2021
* Fix display googlemap coordinate default in frontend submit

### 3.5.8 - May 17, 2021
* Replace function wp_print_styles to wp_enqueue_style in shortcodes

### 3.5.7 - May 13, 2021
* Fix warning in template pagination.php with query_var is array

### 3.5.6 - May 11, 2021
* Update function ere_get_format_money
* Update key in file wpml-config

### 3.5.5 - April 16, 2021
* Fix order by property featured

### 3.5.4 - April 13, 2021
* Add additional fields to required filed in submit property page

### 3.5.3 - April 08, 2021
* Fix missing template loading, alert

### 3.5.2 - April 05, 2021
* Fix login use email

### 3.5.1 - April 03, 2021
* Hide modal login when user logged

### 3.5.0 - April 02, 2021
* Fix delete property gallery when delete property

### 3.4.9 - March 25, 2021
* Fix shortcode property search map

### 3.4.8 - March 17, 2021
* Add country South Sudan

#### 3.4.7 - March 04, 2021
* Fix function format number

#### 3.4.6 - February 22, 2021
* Turn on property feature parent

#### 3.4.5 - February 17, 2021
* Fix OwlCarousel auto play on mobile

#### 3.4.4 - February 04, 2021
* Fix error when active plugin

#### 3.4.3 - February 03, 2021
* Fix missing options

#### 3.4.2 - January 29, 2021
* Redirect when the user is logged go to the login page

#### 3.4.1 - January 27, 2021
* Improve upload property image gallery

#### 3.4.0 - January 27, 2021
* Update required fields in page submit property

#### 3.3.9 - January 25, 2021
* Update search custom fields

#### 3.3.8 - January 15, 2021
* Change config register post type trans_log, invoice, user_package, package

#### 3.3.7 - January 15, 2021
* Fix get my listing in page agent detail

#### 3.3.6 - January 04, 2021
* Update setup admin page

#### 3.3.5 - January 04, 2021
* Fix order by most viewed property

#### 3.3.4 - December 30, 2020
* Fix style button next and prev owl-carousel 2.3.4

#### 3.3.3 - December 29, 2020
* Fix output shortcode submit property

#### 3.3.2 - December 25, 2020
* Fix filter shortcode property gallery

#### 3.3.1 - December 22, 2020
* Fix error javascript with jquery 3.0 in file ere-property-steps.js

#### 3.3.0 - December 18, 2020
* Update owl-carousel version 2.3.4
* Fix error javascript with jquery 3.0

#### 3.2.9 - December 11, 2020
* Update Invoice_ID and Invoice Price when send mail activated package

#### 3.2.8 - December 09, 2020
* Update variable the_query in template "public/templates/property/my-properties.php"

#### 3.2.7 - December 04, 2020
* Fix property rating

#### 3.2.6 - December 02, 2020
* Update script contact agent form

#### 3.2.5 - November 30, 2020
* Update share property on whatsapp
* Fix compare, add to wishlist on ajax
* Fix check email when register account

#### 3.2.4 - October 13, 2020
* Update widget ERE Listing Property Taxonomy
* Add action hook: ere_property_edited

#### 3.2.3 - October 10, 2020
* Fix ajax property in agent page

#### 3.2.2 - October 01, 2020
* Add action hook: ere_single_property_action
* Add action hook: ere_dashboard_navbar

#### 3.2.1 - September 19, 2020
* Fix display country, state and neighborhood in admin property

#### 3.2.0 - September 19, 2020
* Remove Taxonomy Parent for property status, property label, property feature

#### 3.1.9 - September 10, 2020
* Fix save empty value in smart-framework

#### 3.1.8 - August 27, 2020
* Fix error script color picker alpha in WordPress 5.5

#### 3.1.7 - August 25, 2020
* Fix: error display format number in search field size and land area

#### 3.1.6 - August 19, 2020
* Fix: order by listing by most viewed

#### 3.1.5 - August 18, 2020
* Update: field keyword in search form

#### 3.1.4 - August 15, 2020
* Update: Display multi level for property type

#### 3.1.3 - August 14, 2020
* Fix: error query property

#### 3.1.2 - August 12, 2020
* Update: update order by property featured

#### 3.1.1 - August 11, 2020
* Update: fix url close info-box with https

#### 3.1.0 - August 10, 2020
* Update: fix display currency in search field price slider

#### 3.0.9 - August 08, 2020
* Update: add required field property status when submit property

#### 3.0.8 - August 07, 2020
* Update: config min, max price for search form

#### 3.0.7 - August 06, 2020
* Fix: remove package of user when delete user package in backend
* Fix: api rest and loopback error when click site health
* Fix: layout meta package and agency
* Fix: field switch and checkbox in smart-framework

#### 3.0.6 - July 17, 2020
* Fix: enqueue resource light gallery

#### 3.0.5 - July 10, 2020
* Fix: warning addition detail

#### 3.0.4 - Jun 20, 2020
* Fix: archive agent data missing

#### 3.0.3 - Jun 20, 2020
* Fix: missing additional features data

#### 3.0.2 - Jun 18, 2020
* Update: languages for smart framework

#### 3.0.1 - Jun 16, 2020
* Remove missing file smart framework old version

#### 3.0.0 - Jun 15, 2020
* Update: smart framework new version
* Update: Add ID field in Additional Fields
* Fix: Change translates and retrieves the singular or plural form based on the supplied number.

#### 2.0.9 - May 21, 2020
* Fix conflict jquery-ui and bootstrap-button plugins.

#### 2.0.8 - May 04, 2020
* Update google captcha for login form default

#### 2.0.7 - April 28, 2020
* Fix schedule set listing expire

#### 2.0.6 - April 16, 2020
* Update load  price slider for all status

#### 2.0.5 - April 15, 2020
* Update ajax change price on status change for all status

#### 2.0.4 - April 09, 2020
* Fix display more than one property on same place

#### 2.0.3 - April 09, 2020
* Fix upload gallery in frontend submit
* Fix allow zoom map on mobile

#### 2.0.2 - April 07, 2020
* Update display agent description in shortcode allow html

#### 2.0.1 - April 03, 2020
* Update display agent description allow html

#### 2.0.0 - March 23, 2020
* Fix display property size format decimals

#### 1.9.9 - March 19, 2020
* Fix submit property with Woocommerce Membership plugin

#### 1.9.8 - March 18, 2020
* Fix advanced search with other features

#### 1.9.7 - March 11, 2020
* Fix settings show paging in shortcode property, agent and agency

#### 1.9.6 - February 29, 2020
* Update allow html for agent description
* Update allow multi choices for property type, property status and property label.

#### 1.9.5 - February 04, 2020
* Update: add options sets the number of decimal points shown in displayed prices.

#### 1.9.4 - December 27, 2019
* Fix: Drag slider of the price search on mobile

#### 1.9.3 - December 12, 2019
* Update: add hook ere_select_payment_method for update payment method

#### 1.9.2 - November 23, 2019
* Update: add option all status with status field in search form

#### 1.9.1 - November 16, 2019
* Update: add setting set default location when add new property
* Update: add setting on/off send mail

#### 1.9.0 - November 05, 2019
* Fix: Error Session start in compare
* Fix: shortcode compare when empty property

#### 1.8.9 - October 24, 2019
* Update: Allow display html for measurement units for land area

#### 1.8.8 - October 23, 2019
* Update: Allow display html for measurement units

#### 1.8.7 - October 22, 2019
* Fix: default location on edit property page

#### 1.8.6 - October 21, 2019
* Fix: display information agent when change status

#### 1.8.5 - October 19, 2019
* Fix: default location on add new property page

#### 1.8.4 - October 14, 2019
* Fix: Change status comment of agent and property

#### 1.8.3 - September 19, 2019
* Fix: Find location on add new property page

#### 1.8.2 - August 31, 2019
* Fix: Display content on infoBox google map

#### 1.8.1 - August 27, 2019
* Fix: Schedule send email save search

#### 1.8.0 - August 01, 2019
* Fix: Additional Fields duplicate meta box property

#### 1.7.9 - July 26, 2019
* Fix: warning when empty avatar in page agency detail

#### 1.7.8 - July 19, 2019
* Fix: error save "Additional Fields" in options

#### 1.7.7 - July 11, 2019
* Fix: error upload file

#### 1.7.6 - July 09, 2019
* Fix: payment with paypal method

#### 1.7.5 - July 09, 2019
* Fix: error edit property

#### 1.7.4 - July 09, 2019
* Fix: error get ajax Province / State, City / Town, Neighborhood
* Update: Remove google plus social
#### 1.7.3 - July 04, 2019
* Update bootstrap to version 3.4.1
#### 1.7.2 - July 03, 2019
* Fix: Reflected XSS
* Fix: Payment Stripe
* Fix: Remove CURL code
* Fix: Remove javascript jquery-ui
* Update: javascript isotope to version 3.0.6
#### 1.7.1 - June 29, 2019
* Fix: Reflected XSS
#### 1.7.0 - April 1, 2019
* Fix: Email content, agency description, thankyou page content... not respecting line break
* New: Allow to Input and Display Wire Transfer payment Information
* New: Allow to change the currency text: Ex: Thousand -> K, Million -> M, Billion -> B
* New: Shortcode Property Search Map -> Allow to change the Image Size of Marker Property

#### 1.6.9 - March 16, 2019
* Fix: Compare properties with Property Feature field
* Fix: Filter Country, States, City, Neighborhood on Submit property page

#### 1.6.8 - March 07, 2019
* New: Display the total number of views of property via Backend
* New: Widget: ERE Recent Properties, ERE Featured Properties: Allow to Filter by agent if current page is Single Agent page
* Fix: Total number properties of agency

#### 1.6.7 - February 11, 2019
* Fix: Filter provinces, cities to only show the provinces, cities linked to a selected country, selected state when create city, neighborhood

#### 1.6.6 - January 25, 2019
* New: Allow to change the image size for all property layout styles (grid, list, carousel, ziczac)
* New: When not logged in, to perform the Saved Search feature, the Login window must appear first
* Fix: Remove PHP notices

#### 1.6.5 - January 22, 2019
* New: Allow to Show/Hide the empty features on single property page

#### 1.6.4 - December 22, 2018
* Fix: Support WPML for send email
* Fix: Allow to enter the Arabic characters for first name, last name on the Update profile form
* New: Allow to validate phone number on the Update profile form

#### 1.6.3 - December 11, 2018
* New: Allow to override templates: All templates on single property, single agent, archive property, archive agent page

#### 1.6.2 - December 04, 2018
* New: Allow to show/hide Create Date, View Count on single property page
* Fix: Multiple select agency doesn't work on Real Estate Options page (backend)

#### 1.6.1 - November 19, 2018
* Fix: Broke Widgets page

#### 1.6.0 - November 16, 2018
* New: Allow to filter country, filter city, filter neighborhood on submit property page (backend, frontend) and on search forms
* Fix: Category Filter by Isotope on Property Shortcode
* Fix: Allow back to set "none" value for Property Label, Property Type on submit property page (frontend)
* Fix: Remove unused function: Choose parent Property Status, Type, Label, Feature

#### 1.5.9 - October 10, 2018
* New: Allow to choose a list of countries (submit property, search form, input province/state, input city, input neighborhood)
* New: Allow to filter by country, by province/state, by city on input city and neighborhood (backend)

#### 1.5.8 - September 20, 2018
* New: Change the html structure for easy customization and optimize SEO

#### 1.5.7 - August 15, 2018
* New: Optimize code, Update print layout, target blank on download file attachments
* New: New Add-on: ERE Recently Viewed, ERE Similar Properties

#### 1.5.6 - July 26, 2018
* Fix: "For development purposes only" problem of property map on admin dashboard
* New: Allow to update all user information via admin dashboard

#### 1.5.5 - July 13, 2018
* Fix: Duplicate email sent to admin when registering new user

#### 1.5.4 - June 29, 2018
* New: Allow to change the measurement units for Land Area

#### 1.5.3 - June 27, 2018
* New: Allow to change the order display of agent, property by set the order attribute on admin dashboard
* New: On/Off: Show featured properties at the top of the list
* New: Improve: Filter and sort properties on archive page
* Fix: Problems: Only display the featured listing on the archive page (If submit property via frontend)

#### 1.5.2 - June 25, 2018
* Fix: Ajax paging, contact agent, contact agency
* New: Allow to compare with Additional Fields
* New: Improve Home Map

#### 1.5.1 - June 15, 2018
* New: Improve system performance: add autoloader, push sending mail process to queue and send by background
* New: Allow to enqueue resources by CDN: Bootstrap Script, Bootstrap Stylesheet, Font Awesome
* New: Make Featured Properties always on the top list

#### 1.5.0 - May 28, 2018
* New: Responsive: tabs to accordion on mobile
* Fix: Shortcode Property Featured: Wrong Property Identity

#### 1.4.9 - May 07, 2018
* New: Add the Agency link on single agent page
* Fix: Search with Land Area field problem
* Fix: RTL style

#### 1.4.8 - March 30, 2018
* Fix: Some words can not translate
* Fix: Remove html tag on Compare page
* New: Format number for Property Land, Property Size

#### 1.4.7 - March 21, 2018
* Fix: Google Map Zoom

#### 1.4.6 - February 28, 2018
* Fix: Nearby Place problems

#### 1.4.5 - January 10, 2018
* New: Add button allows to view Photo gallery in the list of properties
* New: Remove the Social Share button in the list of properties, only show in each single property
* New: Allow to change the Image Size for ShortCode Property Featured

#### 1.4.4 - December 28, 2017
* New: Allow to Show/Hide User Information Fields in My Profile page

#### 1.4.3 - December 21, 2017
* New Feature: Ratings & Reviews for Property and Agent

#### 1.4.2 - December 13, 2017
* New: Allow to upload file documents (Config file size, file type, maximum number of files in Real Estate Option)
* Fix: Google Map partially grey on load Edit Property page via frontend

#### 1.4.1 - December 07, 2017
* New: Validation input data by jquery in Login, Register and Update Profile form.
* Fix: Upload image from iphone safari & Geocoding and Places Autocomplete problems

#### 1.4.0 - December 06, 2017
* New: Submit Property by Steps
* New: Change the layout of User Dashboard
* New: Allow to delete unwanted Invoices, Transaction Logs, User Packages

#### 1.3.9 - November 20, 2017
* Fix: Hide The Color Picker on Wordpress 4.9

#### 1.3.8 - October 29, 2017
* Fix: Fix paging problem on property shortcode when filter with the Label field
* New: Allow to required fields with Property Type, Property Label

#### 1.3.7 - October 11, 2017
* Fix: Allow to show all categories that don't have any posts attached to them for all dropdown list
* Fix: Problem of Search Agency

#### 1.3.6 - October 6, 2017
* New: Allow to display sidebar for Archive, Single page

#### 1.3.5 - October 4, 2017
* New: Allow add custom field for property: Text, Textarea, Dropdown, CheckboxList, RadioList

#### 1.3.4 - October 2, 2017
* Fix: Prevent form resubmission when page is refreshed after submit or edit property via frontend
* New: Allow search agents by ajax on submit property form in backend
* New: Add number of Property, Invoice, Favorite, Saved Search for Login menu widget

#### 1.3.3 - September 27, 2017
* New: Allow to view the property author detail
* New: Allow display Property Features as category (Submit Property page, Single Property page, Search form)
* New: Add Widget: Featured Properties
* Fix: Sort column in backend

#### 1.3.2 - September 15, 2017
* New: Allow to search for Agency
* Fix: Reset paging after filter Property, Agent, My Properties, My Invoices

#### 1.3.1 - September 12, 2017
* New: Make link between country, state, city, neighborhood via backend
* Fix: Fixed problems with submit Property via frontend on version 1.3

#### 1.3 - September 11, 2017
* New: Enable/Disable features: "Price Number in Short Scale"
* New: Add field "Price On Call" on Property submit form

#### 1.2.9 - September 06, 2017
* New: Allow to input, search, display property price with Price Number in Short Scale (ex: $5 million)
* New: Allow to config Enable/Disable Comments Property, Comments Agent

#### 1.2.8 - August 30, 2017
* New: Add new Property Field: Before Price Label,  Number Of Rooms, Private Note
* New: Allow to Submit Property as free with the option "Pay Per listing" at "Price Per Listing Submission" = 0
* New: Allow to Make Listing Featured as free with the option "Pay Per listing" at "Price To Make Listing Featured" = 0
* New: Change Print layout
* New: Remove the garage icon and number from the most important place of properties list layout

#### 1.2.7 - August 25, 2017
* New: Change input layout in backend: Type, status, features, labels, City, State, Neighborhood
* New: Allow to config Enable/Disable Agent Rating, Property Rating
* New: Allow to config Enable/Disable Social Login

#### 1.2.6 - August 21, 2017
* New: Allow to config all users can submit property or only agent
* New: Allow to config submit property via frontend or only via backend
* New: Enable/Disable: Automatically publish the edited property
* New: Enable/Disable: Automatically approve Reactivating property request

#### 1.2.5 - August 15, 2017
* New: Allow to sending mail as html form created by the editor tool
* New: Moved the description tab and address tab out of the tabs in property detail page
* New: Add new Shortcode Property Search Map to allow create home map
* New: Allow to set "No Image" for property in My Properties Page
* Fix: Remove auto search by ID after delete a property
* Fix: Update RTL css, responsive search box, ...

#### 1.2.4 - August 7, 2017
* New: Allow to Arrange value of Property Status field
* New: Allow to choose "No Image" for property image and for User/Agent avatar
* New: After Register goto Login page / Tab Login (Popup)
* New: Optimization layout style of Property listing, Contact agent/author
* New: Allow to config Image size on Archive Property Page and shortcode Property Gallery
* New: Allow to hide "My Invoices" menu if paid submission type as free submit
* Fix: Problems with paging ajax

#### 1.2.3 - July 31, 2017
* New: Enable/Disable Google Captcha
* New: Allow to config Marker icon, MapStyle with google map on New Property page

#### 1.2.2 - July 25, 2017
* New: Allow to custom Measurement units
* Fix: Problem with WPML plugin
* New: Change style

#### 1.2.1 - July 22, 2017
* New: Show/Hide/Arrange Search Fields
* New: Support Slider/Dropdown layout for Price, Size, Land Area Search Field
* New: Add new Shortcode Property Advanced Search
* New: Allow to config Bedrooms List, Bathrooms List, Garage List on Search Field
* New: Allow to Show/Hide Search Form in Advanced Search page and Archive Property page

#### 1.2 - July 06, 2017
* Fix: Problems with upload image via backend and Optimize crop image function
* New: Add-ons ERE Colors
* New: Allow to disable/enable Add Shortcode tool for editor

#### 1.1.9 - July 03, 2017
* New: Allow to search by Property Status, Property ID via "My Properties" (user dashboard)
* New: Allow to click image to view detail; Show Property Status, Price, ID,  via "My Properties" (user dashboard)
* New: Move Video URL field from Property Details group to Property Images and Video group via "Add New Property"
* Fix: Missing some text domain for translate language

#### 1.1.8 - June 24, 2017
* New: Allow to Enable/Disable Favorite Property
* New: Allow to Enable/Disable Social Share
* New: Allow to Enable/Disable Print Property, Print Invoice

#### 1.1.7 - June 23, 2017
* New: Make link between country, state, neighborhood
* New: Add neighborhood search field
* New: Move country search field, state search field, neighborhood search field to main search (not advanced search)
* New: Make the same style and zoom for all google map
* New: Allow to show the hidden property

#### 1.1.6 - June 15, 2017
* Fix: Allow to edit property when current package has only 1 listing remain

#### 1.1.5 - June 10, 2017
* New: Allow to config add/remove search field (Advanced Search Page and Archive Property Page)
* New: Allow to change default icon marker (Google Map Directions and Nearby Places)
* New: Validations when user buy the same package with curently package
* New: Allow to search property id via backend, allow config decimal separator for "Get Directions","Nearby Places"
* Fix: Contact with Skype problems

#### 1.1.4 - May 23, 2017
* Fix: Allow to upload image with Safari on mobile and ipad
* Add notification email to admin and user when user post a new property
* Fix: nearby places with calculator mile

#### 1.1.3 - May 15, 2017
* Fix: Missing Year Built via Backend; Problem Search country; Widget Listing Property Taxonomy not show with Neighborhood Taxonomy
* Allow to edit property if it belongs to an expired package
* Allow to click the image to view single property page not only title

#### 1.1.2 - May 05, 2017
* New feature: Allow to input Property ID,
* New: Add property url via mail from contact information, Add New Field: Agent Licenses
* Fix: Correct some typos

#### 1.1.1 - May 03, 2017
* Allow to enter virtual tour embeded code
* New feature: Allow to hidden listing property
* Fix: Search Map, Submit property with location dropdowns, Package information on payment free package

#### 1.1 - April 25, 2017
* Improved filtering function in backend: Property, Agent, Invoice, Transaction Log, User Packages
* Allow to filter feature property for all property shortcode
* New feature: Total Views count

#### 1.0.9 - April 20, 2017
* New feature: Property Image 360
* Allow to zoom image gallery, image floor on single property page
* Allow to config show/hide register tab on Login & Register popup

#### 1.0.8 - April 12, 2017
* New search layot: Mini Search layout
* Add option: Show/Hide Contact information if user not login (single property page)

#### 1.0.7 - April 8, 2017
* Fix: upload image and allow sort image via frontend

#### 1.0.6 - April 7, 2017
* Allow to input float number of property area, size,... via backend
* Fix mising property status field on feature add shortcode from editor, fix empty address when edit property via frontend

#### 1.0.5 - March 27, 2017
* Change search layout
* Change default location with Google Maps on New Property page
* Format number slider bar

#### 1.0.4 - March 23, 2017

* New Feature: Walk Score

#### 1.0.3 - March 11, 2017

* Support RTL

#### 1.0.2 - March 6, 2017

* Optimize performance

#### 1.0.1 - March 2, 2017

* Support add shortcode from editor without page builder

#### 1.0.0 - February 25, 2017

* Inital Version* 
