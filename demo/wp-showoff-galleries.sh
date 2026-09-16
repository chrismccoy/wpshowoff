#!/usr/bin/env bash
#
# WP Showoff: gallery placeholders.
#
# Generates screenshot placeholders and attaches them to product posts
#
# Usage:
#   ./wp-showoff-galleries.sh                     give 20 products galleries
#   ./wp-showoff-galleries.sh --limit=5           give 5 products galleries
#   ./wp-showoff-galleries.sh --all               every product without one
#   ./wp-showoff-galleries.sh --shots=3           three per product
#   ./wp-showoff-galleries.sh --post=bastion      one product, by slug
#   ./wp-showoff-galleries.sh --force             re-attach even if it has images
#   ./wp-showoff-galleries.sh --dry-run           say what it would do
#   ./wp-showoff-galleries.sh --remove            delete what this script attached

set -euo pipefail

LIMIT=20
SHOTS=6
POST_SLUG=""
FORCE=0
DRY=0
REMOVE=0
WP_ARGS=()

for ARG in "$@"; do
	case "$ARG" in
		--limit=*)  LIMIT="${ARG#*=}" ;;
		--shots=*)  SHOTS="${ARG#*=}" ;;
		--post=*)   POST_SLUG="${ARG#*=}" ;;
		--all)      LIMIT=-1 ;;
		--force)    FORCE=1 ;;
		--dry-run)  DRY=1 ;;
		--remove)   REMOVE=1 ;;
		*)          WP_ARGS+=("$ARG") ;;
	esac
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

MAGICK=""

if command -v magick >/dev/null 2>&1; then
	MAGICK=$(command -v magick)
elif command -v convert >/dev/null 2>&1; then
	MAGICK=$(command -v convert)
fi

if [ -z "$MAGICK" ] && [ "$REMOVE" = "0" ]; then
	echo "ImageMagick not found. Install it, or attach your own images by hand:" >&2
	echo "  brew install imagemagick        # macOS" >&2
	echo "  apt install imagemagick         # Debian, Ubuntu" >&2
	exit 1
fi

if [ -n "$POST_SLUG" ]; then
	POST_IDS=$(wpcli post list --post_type=post --name="$POST_SLUG" --field=ID)

	if [ -z "$POST_IDS" ]; then
		echo "No published post with the slug '$POST_SLUG'." >&2
		exit 1
	fi
else
	POST_IDS=$(wpcli post list --post_type=post --post_status=publish \
		--posts_per_page=-1 --orderby=date --order=DESC --field=ID)
fi

CANDIDATES=$(printf '%s\n' "$POST_IDS" | grep -c . || true)

if [ "$CANDIDATES" = "0" ]; then
	echo "No published posts found. Import the demo content first." >&2
	exit 1
fi

if [ "$LIMIT" = "-1" ] || [ -n "$POST_SLUG" ]; then
	TARGET="$CANDIDATES"
else
	TARGET="$LIMIT"
fi

if [ "$REMOVE" = "1" ]; then
	say "Removing attached images from up to $TARGET products"

	GONE=0
	CLEARED=0

	for POST_ID in $POST_IDS; do

		if [ "$CLEARED" -ge "$TARGET" ]; then
			break
		fi

		ATTACHMENTS=$(wpcli post list --post_type=attachment --post_parent="$POST_ID" --field=ID)

		if [ -z "$ATTACHMENTS" ]; then
			continue
		fi

		for ATTACHMENT in $ATTACHMENTS; do
			if [ "$DRY" = "1" ]; then
				echo "  would delete attachment $ATTACHMENT"
			else
				wpcli post delete "$ATTACHMENT" --force >/dev/null
			fi
			GONE=$(( GONE + 1 ))
		done

		CLEARED=$(( CLEARED + 1 ))
	done

	printf '  %s attachments removed from %s products.\n' "$GONE" "$CLEARED"
	exit 0
fi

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

say "Attaching $SHOTS images to up to $TARGET of $CANDIDATES products"

TMP=$(mktemp -d)
trap 'rm -rf "$TMP"' EXIT

DONE=0
SKIPPED=0
FAILED=0

for POST_ID in $POST_IDS; do

	if [ "$DONE" -ge "$TARGET" ]; then
		break
	fi

	TITLE=$(wpcli post get "$POST_ID" --field=post_title)
	EXISTING=$(wpcli post list --post_type=attachment --post_parent="$POST_ID" --format=count)

	if [ "$EXISTING" != "0" ] && [ "$FORCE" = "0" ]; then
		printf '  skip  %-28s has %s already\n' "$TITLE" "$EXISTING"
		SKIPPED=$(( SKIPPED + 1 ))
		continue
	fi

	if [ "$DRY" = "1" ]; then
		printf '  would attach %s images to %s\n' "$SHOTS" "$TITLE"
		DONE=$(( DONE + 1 ))
		continue
	fi

	for N in $(seq 1 "$SHOTS"); do
		FILE="$TMP/screenshot-$N.png"
		rm -f "$FILE"

		if ! draw_placeholder "$FILE" "$N" 2>/dev/null || [ ! -s "$FILE" ]; then
			FAILED=$(( FAILED + 1 ))
			continue
		fi

		wpcli media import "$FILE" \
			--post_id="$POST_ID" \
			--title="screenshot-$N.png" \
			--caption="Interface detail $N" \
			--alt="Screenshot $N of $TITLE" >/dev/null
	done

	printf '  ok    %-28s %s images\n' "$TITLE" "$SHOTS"
	DONE=$(( DONE + 1 ))
done

say "Done"

printf '  %s products attached, %s already had images\n' "$DONE" "$SKIPPED"

if [ "$FAILED" -gt 0 ]; then
	printf '  %s images could not be drawn. ImageMagick refused them.\n' "$FAILED" >&2
fi

if [ "$DONE" -eq 0 ] && [ "$SKIPPED" -gt 0 ]; then
	echo "  Nothing left to do: every product scanned already has images."
	echo "  Use --force to replace them, or --remove to clear them first."
elif [ "$SKIPPED" -gt 0 ]; then
	echo "  Skipped products already had images. --force replaces them."
fi

if [ "$DONE" -lt "$TARGET" ] && [ "$DONE" -gt 0 ]; then
	printf '  Ran out of products before reaching %s.\n' "$TARGET"
fi

if [ "$DRY" = "0" ] && [ "$DONE" -gt 0 ]; then
	FIRST=$(printf '%s\n' "$POST_IDS" | head -1)
	echo
	echo "  Look at: $(wpcli post get "$FIRST" --field=guid 2>/dev/null || echo 'your newest product')"
fi
