# WP Showoff

This is a WordPress theme for developers who want to present the themes and plugins they make. Each post becomes a release page with version details, requirements, a download button, and a changelog, styled after a WordPress readme file. It suits a solo author or small shop that wants a portfolio, a release index, and a contact page in one place.

## Release Pages

- A release details panel on each post for the version number, minimum WordPress version, tested up to version, and minimum PHP version.
- Fields for active install count and license, shown in the sidebar card on the release page.
- A download link field that adds a download button labeled with the current version, and hides the button when left empty.
- An install path shown above the release title, with the folder part dimmed so the file name stands out.
- A short intro field that appears under the release title.
- A beta checkbox that adds a beta marker beside the release title wherever it is listed.
- A changelog editor on the post screen where you add or remove release rows, each with a version, a date, and one change per line.
- A changelog timeline on the release page, with the newest release marked as current.
- A "Read the changelog first" link in the sidebar card whenever a changelog exists.
- A details row under the title showing the release date, author, categories, tags, version, and estimated reading time.
- A last updated date that appears when a release was edited more than a day after it was published.
- Top bar links that jump to each linked section heading in a release.
- Section headings styled with readme style equals marks.
- Support for password protected posts and posts split across several pages.

## Browsing and Listings

- A Release Index page template that shows every category as its own grid, largest category first, up to twelve categories.
- Jump buttons at the top of the Release Index that scroll to each category and show its release count.
- A "see all" link on any grid that holds more releases than it shows, leading to that category's page.
- The main posts page uses the same category grid layout as the Release Index.
- Category and tag pages that show the number of releases and an intro sentence.
- An archive note you can write on any category or tag, shown above its listing.
- Filter buttons on listing pages for categories and tags, each with a count and the current one highlighted, plus an Everything button to clear the filter.
- List entries that show the version, release date, category, and install count.
- Page numbers with a "Page 1 of 5" style label, an older releases link, and a link back to all releases on the last page.
- Friendly empty pages that point visitors to the full release list and to your contact page.
- A 404 page with a search box and tips for finding a missing release.
- Archive titles shown without the "Category:" or "Tag:" prefix.

## Contact Page

- A Contact page template with a form asking for name, email, site address, topic, product, and message.
- A topic menu with five choices: bug report, feature question, pre purchase question, custom work, and something else.
- A product menu listing up to thirty of your published releases.
- Messages send without reloading the page, and the form still works when JavaScript is turned off.
- Spam protection using a hidden trap field and a check that ignores forms filled in too fast.
- A limit of five messages per hour from any one visitor.
- Clear error messages for a missing name, email address, or message.
- Messages are emailed to an address you choose, falling back to the site admin email, and replies go straight to the sender.
- Email subjects that include the site name, the chosen topic, and the sender's name.
- A sidebar card with your email, security email, reply time, hours, timezone, and support scope, plus an email button and a link to your support page.
- The reply time and email address shown under the page title.
- The contact page is kept out of page caches so the form always works.

## Front Page

- A header block laid out like a theme file header, with name, description, author, author email, author website, text domain, and license lines.
- Up to four short statistics shown under the header block.
- Two product grids, each pulling releases from a category you choose.
- A setting for how many products each front page grid shows.
- Grid headings and notes taken from the category name and description, along with the category's release count.
- Product cards showing the install path, title, summary, version, tested up to version, and install count.
- A Support section with a heading and up to three columns, where leaving a column title empty removes that column.
- Empty lines in the header block are skipped automatically.

## Customization Options

- 26 color schemes to choose from, including the default Coffee scheme, each one repainting the whole site.
- Child themes can replace any color scheme with their own version.
- An editable top bar title shown on the front page.
- An editable footer note and footer email address.
- Editable intro sentences for the main archive, category, tag, and search pages.
- A setting for how many products each Release Index grid shows, up to 96.
- A choice of which page is your contact page and which is your support page, used for links across the site.
- Category and tag descriptions replace the default intro sentence on their own pages.

## Menus and Navigation

- One main menu location in the top bar.
- When no menu is set, your top level pages appear in the top bar automatically, up to six.
- A back link at the start of the top bar that returns to all releases from posts and archives, or to the home page from other pages.
- Breadcrumb trails with small icons on posts, pages, categories, and tags, including parent categories and parent pages.
- A back to top button that appears once a visitor scrolls far enough down a long page.
- A sidebar on pages with an "On this page" contents list when the page has two or more sections.
- An "Ask a question" button in the page sidebar when a contact page is set.

## Accessibility

- A skip to content link at the top of every page.
- Visible focus outlines for keyboard users.
- Scroll animations and smooth scrolling turned off for visitors who prefer reduced motion.
- The search window and image viewer keep keyboard focus inside while open and return it when closed.
- Hidden labels on icons so screen readers announce dates, authors, and versions.
- The current page is marked for screen readers in menus, filters, breadcrumbs, and page numbers.
- Form messages are announced to screen readers when they appear.

## Search

- A search window that opens from the icon in the top bar, with browse buttons for categories and tags.
- Filter buttons on the results page that narrow results by category, with a count for each.
- Search words highlighted in each result summary.
- Clean search addresses such as /search/keyword/, with older style search links redirected to them.
- Tracking tags from ads and newsletters removed from search addresses.
- Result pages that end with a link to browse all releases.

## Media and Images

- Post galleries shown as a numbered grid of screenshot tiles, with captions built from the file name and caption.
- Clicking a tile opens a full size viewer with previous and next buttons, arrow key support, and a position counter.
- A drawn placeholder frame for gallery items that are not images.
- A 16:10 screenshot image size you can pick in the media library.
- Large galleries stop at 200 items and show a note saying so.
- Gallery images load only as the visitor scrolls to them.

## Site Settings

- Comments and pingbacks turned off across the site and removed from the editor.
- Feeds turned off, with feed addresses sending visitors to the matching page.
- Ready for translation into other languages.
- A sample content file you can import to see the theme filled with example releases.
- A setup script that configures the front page, menu, and theme settings to match the demo, run from the command line.
- A script that adds placeholder screenshot galleries to sample releases, run from the command line.

## Search Engines

- Search engine details describing your site, and you as its publisher, on the home page.
- Breadcrumb details on posts, pages, categories, and tags.
- Article details on each post, including its summary and tags.
- Software details on releases that have a version, including requirements, license, and download link.
- The WordPress version number hidden from the page source.

## Performance and Speed

- Unused WordPress extras removed from every page, including emoji scripts, block editor styles, and extra header links.
- Fonts served from your own site, with the two main fonts loaded early.
- Scripts for the contact form, gallery viewer, and jump links load only on pages that use them.
- Listings, filter counts, and reading times are saved and reused, then cleared automatically when you edit content.

## Layout and Design

- A look modeled on WordPress readme files, with equals marks around headings and monospaced detail text.
- A mobile first layout that adapts from phones up to wide screens.
- Items that fade in as the visitor scrolls.
- Three bundled typefaces: Bricolage Grotesque, Newsreader, and IBM Plex Mono.
