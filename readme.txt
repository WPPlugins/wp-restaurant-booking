=== ilGhera Restaurant Booking for WordPress ===
Contributors: ghera74
Tags: booking, ticket, reservation, restaurant, bar
Version: 1.3.1
Stable tag: 1.3.1
Requires at least: 5.0
Tested up to: 7.1
License: GPLv2

**ilGhera Restaurant Booking for WordPress** is a feature-rich and easy to use reservation system for bars and restaurants.

== Description ==

**ilGhera Restaurant Booking for WordPress** is a feature-rich and easy to use reservation system for bars and restaurants.

**AVAILABLE FUNCTIONALITIES**

* Activate/deactivate the booking function in a click.
* Booking widget position, even using the shortcode *[booking-button]*.
* Customizable widget colors (background and text color).
* Set a number of bookable seats for each day of the week, with a minimum and a maximum bookable.
* Multiple bookable time slots for each day (for example lunch and dinner), with the interval between one time and the next.
* Closing days: days of the week and closing periods on specific dates (holidays).
* Set a time limit within which to book a table.
* Set an average time of the customer at the table, useful for calculating availability.
* Assign a table to each reservation.
* Change reservation status in a click.
* Set an expiration time to consider a reservation as expired.
* Admin and user email notifications.

**PREMIUM VERSION**

The premium version of **ilGhera Restaurant Booking for WordPress** adds the following functionalities:

* Outdoor seats, with availability calculated separately.
* Last minute tables.
* Multiple rooms, each with its own number of tables.
* HTML email templates with custom header and footer.
* Inline booking form using the shortcode *[booking-form]*.

https://www.ilghera.com/product/wp-restaurant-booking-premium/

https://youtu.be/fAk2Hzm2E7k

== Installation ==

* Download ilGhera Restaurant Booking for WordPress
* Upload the 'wp-restaurant-booking’ directory to your '/wp-content/plugins/' directory, using your favorite method (ftp, sftp, scp, etc...)
* Activate ilGhera Restaurant Booking for WordPress from your Plugins page.
    * Once Activated, go to **Restaurant Booking for WP** menu and set you preferences.

**From your WordPress dashboard**

* Visit *Plugins > Add New*
* Search for *ilGhera Restaurant Booking for WordPress* and download it.
* Activate ilGhera Restaurant Booking for WordPress from your Plugins page.
* Once Activated, go to **WPRB** menu and set you preferences.

== Screenshots ==

1. Select the date and the number of people
2. Select the booking time
3. Add your data
4. The reservation was completed
5. General settings, with the booking widget colors
6. Bookable seats for each day of the week
7. Bookable time slots, more than one for each day
8. Closing days and closing periods
9. Admin and user email notifications
10. Admin reservations
11. Edit single reservation
12. The functionalities available in the premium version


== Changelog ==

= 1.3.1 =
Release Date: 19 November 2026

    * Bug Fix: link al premium nella lingua dell'utente, con tracciamento


= 1.3.0 =
Release Date: 7 September 2026

    * New: multiple bookable time slots for each day, now included in the free version.
    * New: closing days, both weekdays and closing periods on specific dates, now included in the free version.
    * New: customizable booking widget colors (background and text color).
    * New: Premium tab with the list of the features available in the premium version.
    * Tweak: settings pages cleaned up, the options reserved to the premium version are no longer shown as disabled fields.
    * Fix: the confirmation email was never sent to the customer, and the User notifications switch was not saved.
    * Fix: the Chosen library used by the multiple selects was enqueued but not included in the package, so both files returned a 404.
    * Fix: the link to the premium version pointed to a page that no longer exists.


= 1.2.4 =
Release Date: 20 August 2026

    * Compatibility: WordPress 7.1


= 1.2.3 =
Release Date: 13 August 2026

    * Compatibility: WordPress 7.0


= 1.2.2 =
Release Date: 8 October 2025

    * Bug: Fixed security vulnerability allowing botnets to bypass mandatory reservation fields (Date, Time, People)
    * Bug: Corrected missing icons in the booking widget by ensuring Font Awesome 5 compatibility
    * Bug: Resolved issue with reservation archive and single reservation posts being visible in front-end (preventing Google indexing)
    * Update: (Premium) Plugin Update Checker (PUC)
    * Update: (Premium) ilGhera Notice
    * Update: Minor code cleanup
    * Update: Translations


= 1.2.1 = 
Release Date: 23 June 2025

    * Enhancement: WordPress 6.8 support 
    * Update: (Premium) Plugin Update Checker


= 1.2.0 = 
Release Date: 28 November 2024

    * Enhancement: Select the minimum number of bookable seats for each day of the week
    * Update: (Premium) Plugin Update Checker


= 1.1.9 = 
Release Date: 13 October 2023

    * Enhancement: In-Outdoor reserversion specified in admin email message
    * Enhancement: (Premium) In-Outdoor reserversion specified in user email message
    * Update: (Premium) Plugin Update Checker 
    * Update: Translations
    * Update: Tooltipster 


= 1.1.8 = 
Release Date: 2 August 2023

    * Enhancement: (Premium) New admin notification for license expiration 
    * Update: (Premium) Plugin Update Checker
    * Update: Translations 


= 1.1.7 = 
Release Date: 26 November 2022

    * Enhancement: Style implementation in hours settings 
    * Enhancement: Translation updated 
    * Bug fix: Incorrect text in the widget during the first stage of the booking process


= 1.1.6 = 
Release Date: 10 November 2022

    * Enhancement: WordPress 6.1 support 
    * Bug Fix: Time set possible only from 12:00


= 1.1.5 =
Release Date: 6 November 2021

    * Bug Fix: Possible bad time format in reservations


= 1.1.4 = 
Release Date: 29 July 2021

    * Enhancement: Calendar language set automatically according to the WordPress locale
    * Bug Fix: Date missed in saved reservations


= 1.1.3 = 
Release Date: 25 May 2021

    * Enhancement: Privacy policy option
    * Bug Fix: (Premium) Reservation saved in back-end even without accepting only external table


= 1.1.2 = 
Release Date: 04 March 2021

    * Bug Fix: Booking button show on top left even with custom position selected with logged in users 
    * Bug Fix: Bad layout of booking widget in front-end


= 1.1.1 = 
Release Date: 22 May 2020

    * Bug Fix: Duplicate reservations by clicking the send button several times


= 1.1.0 = 
Release Date: 03 March 2020

    * Enhancement: New booking tables management system
    * Bug Fix: Previously entered data not deleted at the change of booking date by the user 
    * Bug Fix: Reservation without numer of people possible with iOS 


= 1.0.0 = 
Release Date: 28 January 2020

    * Enhancement: Set the hours available for every single day of the week
    * Enhancement: Calendar tool improved in back-end
    * Enhancement: New tooltip system for last-minute reservations
    * Enhancement: Set days and closing periods (Premium)
    * Bug Fix: Hour not highlighted in single booking
    * Bug Fix: Past reservations not callable with the filter in back-end
    * Bug Fix: Translation missed in reservation widget
    * Bug Fix: Tooltip not available on mobile


= 0.9.0 = 
Release Date: 18 December 2019

    * First release
