# Wordpresstemplate

A custom wordpress template focusing on content.
Wordpress posts can be used to be displayed as future appointments.

In the Customizer, use **Startseiten-Banner** to edit the hero text, image and
button. To replace the entire banner with a slider, install and activate Smart
Slider 3, create a slider with its own text and images, and enter its numeric ID
under **Startseiten-Banner → Smart Slider ID**. Set the ID to 0 or leave it empty
to use the original banner. The original banner also remains visible if the
plugin is inactive.

Assign menus to **Hauptnavigation** and **Footernavigation**. Set a logo
and site icon in WordPress's site identity settings; the legacy logo and
favicon settings remain available and are used until their replacements are set.

Appointments are displayed in publication-date order, using the site's timezone
and each post's first category. A group
page must have the corresponding category; the agenda links to a page with the
category's slug when one exists, otherwise to the category archive.
