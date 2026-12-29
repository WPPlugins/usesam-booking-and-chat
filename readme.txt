=== UseSam Booking and Chat ===
Contributors: usesam
Tags: booking, appointments, online booking, chat, calendar
Requires at least: 6.4
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 0.1.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Let visitors book you online from any page, with a free UseSam booking page. Add UseSam's website chat on paid plans.

== Description ==

UseSam helps small businesses answer every enquiry: an AI receptionist, a website, online booking and invoice reminders. This plugin puts your UseSam booking page on your WordPress site.

**Free with any UseSam account, including the Free plan:**

* Your booking page on any post or page, with the "UseSam booking" block or the `[usesam_booking]` shortcode
* Or a button that opens it: `[usesam_booking button="1"]`
* An optional floating "Book now" button on every page
* Unlimited bookings, straight into your UseSam calendar (and Google Calendar if you connect it)

**With UseSam Starter and above:**

* UseSam's website chat, which answers visitors' questions from your own services, prices and hours

You need a UseSam account. [Start free at usesam.com](https://usesam.com/?utm_source=wordpress&utm_medium=readme).

== External services ==

This plugin connects to UseSam, an online service run by UseSam at usesam.com. Nothing is sent when the plugin is installed or activated.

* **Booking page.** When a page shows the booking block or shortcode, the visitor's browser loads `https://usesam.com/book/{your handle}` in a frame. When a visitor books, the details they enter (name, email, phone and any answers you ask for) are sent to UseSam to create the booking.
* **Floating button and booking button.** These are links to the same booking page; nothing is loaded until a visitor clicks.
* **Website chat.** If you add a chat key, every page loads `https://usesam.com/chat.js`. The chat sends the messages a visitor types to UseSam to answer them. On plans without website chat, the script shows nothing.

UseSam's [Terms](https://usesam.com/terms/) and [Privacy policy](https://usesam.com/privacy/).

== Installation ==

1. Install and activate the plugin.
2. In UseSam, open Settings → WordPress and copy your connect code.
3. In WordPress, go to Settings → UseSam, paste the code and save. It fills in your booking page, and website chat if your plan includes it.
4. Add the "UseSam booking" block to a page, or turn on the floating button.

== Frequently Asked Questions ==

= Is it free? =

The plugin is free, and online booking works on UseSam's Free plan with unlimited bookings. Website chat is a UseSam service included with Starter and above.

= What is UseSam? =

An online service for small businesses: an AI receptionist that answers your calls, a website, online booking and automatic invoice reminders. See usesam.com.

= What data does the plugin send? =

See "External services" above. The plugin stores your handle, button settings and chat key in one WordPress option and removes it when you delete the plugin.

= Where do I find my connect code? =

In UseSam, under Settings → WordPress. You can also type your booking handle yourself: the last part of usesam.com/book/your-handle.

== Screenshots ==

1. The UseSam booking block in the editor.
2. The booking page on a phone.
3. Settings → UseSam.

== Changelog ==

= 0.1.1 =
* Unique prefix (usesambc) for all names; shortcode is now [usesam_booking].

= 0.1.0 =
* First release: booking block and shortcode, floating Book now button, website chat.
