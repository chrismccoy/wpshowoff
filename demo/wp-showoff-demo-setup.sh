#!/usr/bin/env bash
#
# WP Showoff — demo site setup.

set -euo pipefail

WP_ARGS=()
WITH_GALLERIES=0

for ARG in "$@"; do
	if [ "$ARG" = "--with-galleries" ]; then
		WITH_GALLERIES=1
	else
		WP_ARGS+=("$ARG")
	fi
done

wpcli() {
	if [ ${#WP_ARGS[@]} -eq 0 ]; then
		wp "$@"
	else
		wp "${WP_ARGS[@]}" "$@"
	fi
}

say() {
	printf '\n\033[1m%s\033[0m\n' "$1"
}

if ! command -v wp >/dev/null 2>&1; then
	echo "WP-CLI is not installed or not on PATH. See https://wp-cli.org/" >&2
	exit 1
fi

if ! wpcli core is-installed >/dev/null 2>&1; then
	echo "No WordPress install found. Pass --path=/path/to/wordpress." >&2
	exit 1
fi

THEME_DIR=$(wpcli theme list --field=name --status=active)

if [ "$THEME_DIR" = "" ]; then
	echo "No active theme." >&2
	exit 1
fi

say "Active theme: $THEME_DIR"

THEMES_CAT=$(wpcli term list category --slug=themes --field=term_id 2>/dev/null || true)
PLUGINS_CAT=$(wpcli term list category --slug=plugins --field=term_id 2>/dev/null || true)

if [ -z "$THEMES_CAT" ] || [ -z "$PLUGINS_CAT" ]; then
	echo "The Themes and Plugins categories are missing." >&2
	echo "Import wp-showoff-demo-content.xml first." >&2
	exit 1
fi

CONTACT_ID=$(wpcli post list --post_type=page --name=contact --field=ID)
SUPPORT_ID=$(wpcli post list --post_type=page --name=support --field=ID)
RELEASES_ID=$(wpcli post list --post_type=page --name=releases --field=ID)

say "Reading settings"

HOME_ID=$(wpcli post list --post_type=page --name=home --field=ID)

if [ -z "$HOME_ID" ]; then
	HOME_ID=$(wpcli post create \
		--post_type=page \
		--post_title='Home' \
		--post_name='home' \
		--post_status=publish \
		--porcelain)
	echo "Created the Home page (#$HOME_ID)."
fi

wpcli option update show_on_front page
wpcli option update page_on_front "$HOME_ID"

if [ -n "$RELEASES_ID" ]; then
	wpcli option update page_for_posts "$RELEASES_ID"
	echo "Releases (#$RELEASES_ID) is now the posts page."

	wpcli post meta update "$RELEASES_ID" _wp_page_template 'template-pages/template-releases.php' >/dev/null
	echo "Release Index template assigned as a fallback."
fi

wpcli option update posts_per_page 10
wpcli rewrite structure '/%postname%/' --hard >/dev/null
wpcli rewrite flush --hard >/dev/null

say "Site identity"

wpcli option update blogname 'fris'
wpcli option update blogdescription 'Block themes and plugins for WordPress, built to be handed over.'

say "Customizer values"

set_mod() {
	wpcli theme mod set "$1" "$2" >/dev/null
	printf '  %s\n' "$1"
}

set_mod wp_showoff_navbar_title 'style.css  /  fris'
set_mod wp_showoff_footer_note 'GPL-2.0-or-later &nbsp;·&nbsp; every plugin and theme, no exceptions'
set_mod wp_showoff_footer_email 'fris@example.com'

set_mod wp_showoff_hero_name 'fris'
set_mod wp_showoff_hero_desc 'Block themes and plugins for WordPress, built to be <em>handed over</em> — not maintained by me forever.'
set_mod wp_showoff_hero_author 'fris'
set_mod wp_showoff_hero_author_email 'fris@example.com'
set_mod wp_showoff_hero_author_uri 'https://example.com'
set_mod wp_showoff_hero_text_domain 'fris'
set_mod wp_showoff_hero_license 'GPL-2.0-or-later'
set_mod wp_showoff_hero_stat_1 'Requires at least <b>WP 6.4</b>'
set_mod wp_showoff_hero_stat_2 'Tested up to <b>6.8</b>'
set_mod wp_showoff_hero_stat_3 'Requires PHP <b>8.1</b>'
set_mod wp_showoff_hero_stat_4 'Shipping since <b>2016</b>'

set_mod wp_showoff_themes_category "$THEMES_CAT"
set_mod wp_showoff_plugins_category "$PLUGINS_CAT"
set_mod wp_showoff_band_count 4

set_mod wp_showoff_support_heading 'Support'
set_mod wp_showoff_support_1_title 'Updates'
set_mod wp_showoff_support_1_body 'Delivered through the WordPress updater, same as anything from the directory. No separate licence server to go down.'
set_mod wp_showoff_support_2_title 'Compatibility'
set_mod wp_showoff_support_2_body 'Tested against the last three major releases and both supported PHP versions before every tag.'
set_mod wp_showoff_support_3_title 'Questions'
set_mod wp_showoff_support_3_body 'Write to <a href="mailto:fris@example.com">fris@example.com</a>. Replies inside two business days, from the person who wrote the code.'

if [ -n "$CONTACT_ID" ]; then
	set_mod wp_showoff_contact_page "$CONTACT_ID"
fi

if [ -n "$SUPPORT_ID" ]; then
	set_mod wp_showoff_support_page "$SUPPORT_ID"
fi

set_mod wp_showoff_archive_lede 'Every tag, newest first. Version numbers mean what they say: patch fixes, minor adds, major breaks something.'
set_mod wp_showoff_category_lede 'One job each. If a plugin here needs a second settings page, it should have been <em>two plugins</em>.'
set_mod wp_showoff_tag_lede 'Releases that exist because of this tag, or that had to change when it did.'
set_mod wp_showoff_search_lede 'Searching product names, descriptions, and every changelog line.'

set_mod wp_showoff_contact_recipient 'fris@example.com'
set_mod wp_showoff_contact_email 'fris@example.com'
set_mod wp_showoff_contact_security_email 'security@example.com'
set_mod wp_showoff_contact_reply_time '2 days'
set_mod wp_showoff_contact_hours 'Mon–Thu'
set_mod wp_showoff_contact_timezone 'UTC+1'
set_mod wp_showoff_contact_scope 'GPL products'

say "Primary menu"

if ! wpcli menu list --field=slug | grep -qx 'primary'; then
	wpcli menu create 'Primary' >/dev/null
	echo "  Created the Primary menu."
fi

for ITEM in $(wpcli menu item list primary --field=db_id 2>/dev/null || true); do
	wpcli menu item delete "$ITEM" >/dev/null
done

wpcli menu item add-custom primary 'Home' '/' >/dev/null

if [ -n "$RELEASES_ID" ]; then
	wpcli menu item add-post primary "$RELEASES_ID" >/dev/null
fi

if [ -n "$SUPPORT_ID" ]; then
	wpcli menu item add-post primary "$SUPPORT_ID" >/dev/null
fi

if [ -n "$CONTACT_ID" ]; then
	wpcli menu item add-post primary "$CONTACT_ID" >/dev/null
fi

wpcli menu location assign primary primary >/dev/null
echo "  Assigned to the Primary location."

if [ -n "$CONTACT_ID" ]; then
	say "Contact page template"
	wpcli post meta update "$CONTACT_ID" _wp_page_template 'template-pages/template-contact.php' >/dev/null
	echo "  Assigned."
fi

if [ "$WITH_GALLERIES" = "1" ]; then

	say "Gallery placeholders"

	if ! command -v magick >/dev/null 2>&1 && ! command -v convert >/dev/null 2>&1; then
		echo "  ImageMagick not found; skipping. Galleries will render nothing." >&2
	else
		MAGICK=$(command -v magick || command -v convert)
		TMP=$(mktemp -d)
		COUNT=0
		FAILED=0

		draw_placeholder() {
			local out="$1" n="$2"
			local side=$(( 2 + n % 3 ))
			local fields=$(( 1 + n % 3 ))
			local args=(-size 1600x1000 "xc:#37322e")
			local y i

			args+=(-fill "#3f3a35" -draw "rectangle 60,60 400,940")

			y=110
			for i in $(seq 1 "$side"); do
				if [ "$i" = 1 ]; then
					args+=(-fill "#c7a589")
				else
					args+=(-fill "#59524c")
				fi
				args+=(-draw "rectangle 100,$y 360,$(( y + 26 ))")
				y=$(( y + 70 ))
			done

			args+=(-fill "#59524c" -draw "rectangle 460,60 1000,110")

			y=180
			for i in $(seq 1 "$fields"); do
				args+=(-fill none -stroke "#59524c" -strokewidth 3)
				args+=(-draw "rectangle 460,$y 1540,$(( y + 90 ))")
				y=$(( y + 130 ))
			done

			args+=(-stroke none -fill "#3f3a35" -draw "rectangle 460,$y 1540,860")
			args+=(-fill "#c7a589" -draw "rectangle 460,890 820,940")

			"$MAGICK" "${args[@]}" "$out"
		}

		for POST_ID in $(wpcli post list --post_type=post --posts_per_page=20 --field=ID); do

			TITLE=$(wpcli post get "$POST_ID" --field=post_title)

			for N in 1 2 3 4 5 6; do
				FILE="$TMP/screenshot-$N.png"
				rm -f "$FILE"

				if ! draw_placeholder "$FILE" "$N" || [ ! -s "$FILE" ]; then
					FAILED=$(( FAILED + 1 ))
					continue
				fi

				wpcli media import "$FILE" \
					--post_id="$POST_ID" \
					--title="screenshot-$N.png" \
					--caption="Interface detail $N" \
					--alt="Screenshot $N of $TITLE" >/dev/null
			done

			COUNT=$(( COUNT + 1 ))
		done

		rm -rf "$TMP"

		if [ "$FAILED" -gt 0 ]; then
			echo "  $FAILED images could not be drawn; ImageMagick refused them." >&2
		fi

		echo "  Generated galleries for $COUNT products."
	fi
fi

say "Done"

wpcli option get home
echo
echo "Check these:"
echo "  /                      the showcase"
echo "  /releases/             the release listing, paginated"
echo "  /category/plugins/     a category archive with its term note"
echo "  /tag/security/         a tag archive"
echo "  /search/cache/         search results with marked hits"
echo "  /contact/              the contact form"
echo "  /nothing-here/         the 404"
