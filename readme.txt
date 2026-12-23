=== QueSalio Resultados de Quiniela ===
Contributors: quesalio
Tags: quiniela, loteria, resultados, widget, argentina
Requires at least: 6.3
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Today's quiniela results (the "cabezas") of an Argentine province and of the Nacional, updated on their own. Free, no ads, no cookies.

== Description ==

Stop typing the results by hand. QueSalio Resultados de Quiniela shows today's first-prize numbers ("cabezas") of the Argentine quiniela you choose, and of the Nacional, on your site. Each number appears on its own as soon as its draw is out; before a draw, the widget shows its time.

It is made by QueSalio.com.ar, an independent results site for Argentina's quinielas, not affiliated with any lottery, and it is the same widget radio stations and local news sites already embed by pasting its code.

* Free, with no sign-up.
* No ads, ever.
* Adds no cookies or scripts to your site: the widget is a fixed-height iframe that never shifts the rest of the page.
* A block for the editor and the widget areas, a classic widget and a shortcode.
* Its height follows the widget when it changes, with nothing for you to update.

Quinielas available today, and new ones appear on their own: Nacional (Ciudad), Provincia de Buenos Aires, Córdoba, Santa Fe, Mendoza, Entre Ríos, Tucumán, San Juan, San Luis, Catamarca, Río Negro and Neuquén.

The widget only reports results: if there is a difference, each lottery's official extract prevails. It carries the warning "Jugar compulsivamente es perjudicial para la salud" (compulsive gambling harms your health) and Argentina's free helpline, Línea 141 (Sedronar). The widget and the plugin's settings are in Spanish, the language of their users.

== Installation ==

1. Install the plugin from Plugins › Add Plugin, searching for "QueSalio Resultados de Quiniela", and activate it.
2. Add the "QueSalio Resultados de Quiniela" block where you want it: in a post, a page or a widget area (Appearance › Widgets).
3. Choose the quiniela in the block's settings.

With the Classic Widgets plugin or an older theme, add the "QueSalio Resultados de Quiniela" widget in Appearance › Widgets. Anywhere else, use the shortcode:

`[quesalio_widget quiniela="cordoba"]`

The `quiniela` attribute is the quiniela's name in QueSalio.com.ar's address, for example `ciudad-buenos-aires`, `buenos-aires`, `cordoba`, `santa-fe`, `mendoza`, `entre-rios`, `tucuman`, `san-juan`, `san-luis`, `catamarca`, `rio-negro` or `neuquen`. Add `credito="si"` to show the credit line.

== Frequently Asked Questions ==

= Is it affiliated with a lottery? =

No. QueSalio is an independent results site, not affiliated with, sponsored by or endorsed by any lottery or its operators. "Quiniela" is used here only as the common name, in Argentina, of the number game its provincial lotteries draw.

= Is it free? =

Yes, with no sign-up and no payment.

= Does it show ads? =

No, and it never will: it only shows the results, a link to the draw's 20 numbers and the warning about compulsive gambling.

= What is the "Datos: QueSalio.com.ar" credit? =

A line under the widget linking to QueSalio.com.ar. It is off by default; if you want to help keep the widget free, turn it on in the block's or the widget's settings.

= What happens if QueSalio.com.ar doesn't answer? =

The plugin keeps showing the widget with the last list of quinielas it received, or with the copy it ships with. It never shows an error on your site.

= Can I change its design? =

No: the widget looks the same on every site. It fits the available width up to 420 px and reads well from 300 px.

== External services ==

This plugin shows an external service, the results widget of QueSalio.com.ar (https://quesalio.com.ar), and doesn't work without it. No account is needed.

* **The widget:** each time a visitor opens a page with the widget, their browser loads https://quesalio.com.ar/widget/quiniela/<quiniela>. The block's preview in the editor loads the same page in the editor's browser, so you see what visitors get. As with any web page, that request carries the visitor's IP address and the address of the site showing the widget. QueSalio.com.ar keeps only the name of the site that shows it and the days it did, never data about its visitors. The widget uses no cookies or scripts.
* **The list of quinielas:** your site's server requests https://quesalio.com.ar/api/widgets, the list of quinielas with each widget's height, at most once every 12 hours, or once an hour while QueSalio.com.ar doesn't answer. That request carries your site's address, as every request WordPress makes does.

Terms of use: https://quesalio.com.ar/widget-de-quiniela#condiciones
Privacy policy: https://quesalio.com.ar/privacidad

== Screenshots ==

1. The widget in a news site's sidebar: the province's heads, then the Nacional's.
2. The block in the editor: the widget's live preview and its settings, the quiniela and the credit.
3. The block just added: choosing the quiniela.

== Changelog ==

= 1.0.0 =
* First release: block, classic widget and shortcode.
