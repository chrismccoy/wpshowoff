# Design System

A design system for a WordPress theme that showcases WordPress themes and plugins.

Everything here is implemented in `style.css`, which is the single source of truth. This document explains the reasoning, so a future change can be made in the same voice rather than in a new one.

---

## 1. The concept

The site borrows exactly one artifact from its own subject matter: the `style.css` header comment block that ships at the top of every WordPress theme.

```css
/**
 * Theme Name: WP Showoff
 * Description: Block themes and plugins for WordPress…
 * Author: Chris McCoy
 * License: GPL-2.0-or-later
 */
```

That block is not decoration and it is not a code sample on the page. It is the layout system:

- The `*` comment gutter becomes a real vertical hairline that draws down on page load.
- The header keys (`Theme Name`, `Description`, `Author`) become mono small-caps labels in a fixed left column.
- The `Theme Name:` value becomes the display line — the largest type on the site.
- A fixed left rail with `*` marks runs the full page height at 60rem and up, so every page reads as a file rather than as a landing page.

Everything else in the system exists to keep that one idea legible: one bold gesture, quiet surroundings.

---

## 2. Colour

The palette is the **wp-admin "Coffee" colour scheme** — the admin theme a WordPress user can already pick in their own profile. It was chosen because it is a real artifact from the subject's world, and because warm brown avoids the two exhausted defaults (cream with terracotta, near-black with acid green).

| Token | Hex | Role |
|---|---|---|
| `--ink-990` | `#241f1c` | Action fill (buttons). Darker than the page so a filled button reads as recessed, not shouted. |
| `--ink-950` | `#2b2724` | Page background. |
| `--ink-900` | `#37322e` | Panels, cards, inputs, table rows. |
| `--ink-850` | `#3f3a35` | Hover state for panels; filler blocks inside screenshot mocks. |
| `--rule` | `#59524c` | Every hairline, border, and inactive marker. |
| `--tan` | `#c7a589` | **Actions and structure.** Links, buttons, keys, active chips, focus-adjacent accents. |
| `--sage` | `#9ea476` | **Status only.** Version numbers, "Tested up to", the current changelog dot, focus ring. |
| `--paper` | `#ede8e3` | Primary text. |
| `--paper-dim` | `#b7ada4` | Secondary text, captions, meta. |

### Colour semantics (the rule that matters)

**Tan is what you can do. Sage is what is true.**

A download button is tan. A version number is sage. This split is why the page never needs a third accent: interaction and state are already distinguishable without one.

Actions are dark-brown fill + 1px tan border + tan text, inverting to tan fill with dark-brown text on hover. A sage-filled button was tried and rejected — sage at button scale reads as a warning colour, not an invitation.

Every text pairing in the table clears WCAG AA at its used size. Sage and tan are never used for body copy, only for short mono strings and headings.

---

## 3. Typography

Three faces, three jobs. None of them is a face you would reach for by default.

| Role | Face | Why |
|---|---|---|
| Display | **Bricolage Grotesque** (variable, `wdth` + `wght`) | A grotesque with odd, slightly industrial details. Fits a subject made of code and file headers better than a literary serif would. |
| Body | **Newsreader** (variable, optical sizing) | Readable serif for long documentation prose, with more character than a system serif. |
| Utility | **IBM Plex Mono** | Every key, version, path, label, and caption. The mono is not for code samples — it *is* the interface voice. |

Display is used with restraint: product names, page titles, and nothing else. The mono carries far more of the page's personality than the display face does.

### Scale

| Use | Size | Settings |
|---|---|---|
| `.name` — hero display | `clamp(2.9rem, 10.5vw, 7rem)` | 700, `wdth 88`, line-height `.88`, tracking `-.025em` |
| `.title-xl` — page title | `clamp(2.6rem, 8vw, 5.5rem)` | 700, `wdth 88`, line-height `.92` |
| `.title-lg` — secondary title | `clamp(2rem, 5vw, 3.25rem)` | 600, `wdth 92` |
| `.item h3` — product card | `clamp(1.6rem, 3.4vw, 2.1rem)` | 600, `wdth 92` |
| `.entry-body h2` — list row | `clamp(1.4rem, 2.6vw, 1.85rem)` | 600, `wdth 92` |
| `.lede` — standfirst | `clamp(1.15rem, 2.1vw, 1.5rem)` | body face, line-height 1.4, max 36ch |
| Body | `1.0625rem` / `1.65` | max 62ch |
| Mono, large | `.875rem` | values in the header block |
| Mono, standard | `.8125rem` | section heads, card values, changelog tags |
| Mono, label | `.75rem` | keys, topbar, meta, pager |
| Mono, fine | `.6875rem` | chips, captions, entry meta |
| Mono, micro | `.625rem` | gallery numbers |

Mono labels are uppercase with `.04em`–`.1em` tracking. Tighter tracking on longer strings, looser on short all-caps labels. Body and display type are never uppercased.

---

## 4. Layout

| Token | Value |
|---|---|
| `--maxw` | `76rem` content column |
| `--pad-x` | `clamp(1.25rem, 4vw, 3.5rem)` |
| `--gutter-w` | `5.5rem` fixed comment rail (≥60rem only) |

Breakpoints, all `min-width`, in rem: **40** (gallery pairs), **44** (header-block two-column, form rows), **48** (list rows three-column), **52** (product grid two-up, support three-up), **60** (comment gutter appears, prose + sticky rail).

### Mobile-first is structural, not a checkbox

Base styles *are* the phone layout. There is not one `max-width` media query in the system. On a phone the header block stacks label-over-value, list rows collapse to a single column, the comment gutter is absent, and the sticky rail becomes a normal block at the end of the prose.

### Vertical rhythm

Sections are `.band` elements with `padding-block: clamp(2.75rem, 6vw, 4.5rem)` and a single `1px` top hairline between them. Spacing is owned by `.band` alone — no element-level margins compete with it, which is what keeps section gaps from doubling or cancelling.

---

## 5. Structure devices

Structural marks encode something true, or they are cut.

**Real, so it stays:**

- **Filesystem paths as eyebrows** — `wp-content/plugins/formcaddy/`. Tells a developer what they are installing and where it lands.
- **`== Section ==` heads** — the actual `readme.txt` section syntax, with the `==` glyphs set in `--rule` so they read as marks rather than as words.
- **`= 2.4.1 =` version markers** — again real `readme.txt` syntax, and the sage colour makes the number scannable down a long list.
- **Header fields as credibility** — `Requires at least`, `Tested up to`, `Requires PHP`, `License`. These are facts a user checks anyway, and they replace the usual invented statistics.
- **Numbering, but only twice** — the changelog (newest first, order is the information) and the screenshot gallery (`screenshot-1.png` … the numbers are the filenames). Nowhere else.

**Rejected:** `01 / 02 / 03` markers on the product grid. Four plugins are not a sequence, so numbering them would be decoration pretending to be information.

---

## 6. Components

### Header block (`.block`, `.row`, `.key`, `.val`)
The signature. Two-column grid at ≥44rem: `11.5rem` mono key column, fluid value column. Baseline-aligned, except the display row which top-aligns the key to the cap height. A tan hairline with `*` marks stands in for the comment gutter.

### Product grid (`.grid`, `.item`)
Two-up at ≥52rem. `gap: 1px` over a `--rule` background creates hairline seams rather than gutters, so the group reads as one table instead of floating cards. Radius `2px` — not zero (which reads as broadsheet), not rounded. Hover lifts the panel to `--ink-850` and wipes a `2.5rem` tan underline beneath the title.

### List rows (`.list`, `.entry`)
The archive form. Three columns at ≥48rem: version + date stamp, title + summary, kind + install count. A `*` in the left margin turns tan and nudges right on hover. Denser than the grid on purpose — an archive is an index, not a showcase.

### Chips (`.chip`)
Term filters. Mono, uppercase, `1px` border, count in `--rule` inside a `<b>`. Current term inverts to tan fill. Used for categories, tags, and result filters — never for decoration.

### Cards and rails (`.cols`, `.rail`, `.card`)
Prose column + `19rem` rail at ≥60rem, rail sticky at `top: 2rem`. The card is a `<dl>` of header fields plus one primary action. Below 60rem it is a normal block after the prose.

### Gallery (`.gallery`, `.tile`, `.lightbox`)
Uniform grid, explicitly **not** masonry: `repeat(auto-fill, minmax(min(100%, 15rem), 1fr))` with hairline seams. Every screenshot gets identical weight because their order, not their size, carries meaning. `16/10` frames, number bottom-right in micro mono, caption in fine mono. Tiles are `<button>`s; the lightbox clones the figure at up to `64rem`, closes on Escape, backdrop click, or the Close button, and returns focus to the tile that opened it.

### Changelog spine (`.log`, `.rel`)
Vertical hairline with a dot per release; the current release's dot is sage-filled. `= version =` tag plus a `<time>` element, then a plain list of changes. Newest first.

### Forms (`.form`, `.field-row`, `.searchform`, `.notice`)
Field rows inherit the header-block rhythm: mono key left, input right, one hairline per row. Inputs are `--ink-900` on `1px --rule`, focusing to a tan border. Selects use a CSS-drawn tan caret rather than the native control. Notices are left-bordered — sage for success, tan for errors — and never apologise.

### Post meta (`.post-meta`)
One wrapping row of Font Awesome 6 icons (tan) with mono values: date, author, category, tags, version, replies. Icons are `aria-hidden`; the text next to them is the label.

### Back to top (`.to-top`)
Bottom right, appears past 1.5 viewport heights, `requestAnimationFrame`-throttled. Styled as a mono line (`↑ TOP`), not a floating circle — the system has no circles apart from the changelog dots.

---

## 7. Motion

One orchestrated moment, then near-silence.

- **Page load** — the header block's rows fade up 4.5px, staggered `60ms` apart from `.20s` to `.58s`, while the gutter rule draws down over `1.4s`. The effect is a file being read line by line. This is the only sequenced animation on the site.
- **Scroll reveal** — `.reveal` elements fade and rise `0.6rem` over `.6s`, staggered by sibling index (`60ms`, capped at 5 to avoid a long tail). One IntersectionObserver, unobserved after firing.
- **Hover** — `.2s`–`.35s` on colour and background only. The one exception is the tan underline wipe under a product title.
- **Easing** — `cubic-bezier(.2, .7, .2, 1)` for anything that moves; plain `ease` for colour.

`prefers-reduced-motion: reduce` collapses every animation and transition to `.001s`, sets `.reveal` to its final state, and disables smooth scrolling. Nothing depends on motion to be readable.

---

## 8. Accessibility floor

- Focus is visible everywhere: `2px` sage outline, `3px` offset, `1px` radius. Never removed.
- Interactive elements are real elements — `<button>` for tiles and the lightbox, `<a>` for navigation, `<label>` bound to every input.
- Current location is marked with `aria-current="page"` in the topbar, chips, and pager, and styled distinctly rather than by colour alone.
- Decorative icons and the comment gutter are `aria-hidden="true"`.
- `.sr-label` is available for text that a screen reader needs and the layout does not.
- Body copy sits at 62ch, ledes at 36ch, list summaries at 56ch.

---

## 9. Voice

Copy is design material. It is written from the reader's side of the screen.

- Plain verbs, sentence case, active voice. A button says what happens: **Send message**, not Submit.
- An action keeps its name through the whole flow: "Publish" produces "Published".
- Specific beats clever. `Tested up to 6.8` is worth more than "battle-tested".
- Say the unflattering thing when it is true: *"No. FormCaddy is blocks only."* Refusing to oversell is the brand.
- Errors explain what happened and what to do next, in the interface's voice. They do not apologise and they are never vague.
- Empty states are invitations, and they suggest the next action.
- Each element does one job. A label labels; a hint demonstrates; nothing does double duty.

---

## 10. Template map

Plain HTML, named after the WordPress template hierarchy so each file ports directly to PHP. All of them share `style.css` and `main.js`.

| File | Becomes | Contains |
|---|---|---|
| `index.html` | `index.php` / `front-page.php` | Header block hero, themes grid, plugins grid, support columns |
| `single.html` | `single.php` | Masthead, meta icon row, prose, gallery + lightbox, changelog spine, sticky rail |
| `archive.html` | `archive.php` | Filter chips, release list, pagination |
| `category.html` | `category.php` | Term head, term description, chips, filtered list |
| `tag.html` | `tag.php` | Term head, tag cloud with counts, filtered list |
| `search.html` | `search.php` | Search form, result count, `<mark>` highlights, commented no-results block |
| `page.html` | `page.php` | Prose column plus in-page nav rail |
| `contact.html` | `page-contact.php` | Contact form, commented success and error notices |
| `style.css` | `style.css` | Whole system, sectioned and numbered |
| `main.js` | enqueued script | Scroll reveal, gallery lightbox, back to top |

`main.js` has no dependencies. In this static reference, Font Awesome 6 loads from cdnjs on the templates that use icons and the fonts come from Google Fonts.

The theme does neither: the icons are inline SVG drawn from one path table, and the fonts are self-hosted from `assets/fonts`. Nothing is fetched from a third party at render time. Treat the `<link>` tags in these HTML files as a reference-build shortcut, not as the design calling for a CDN.

---

## 11. Working rules

1. **Spend boldness once.** The header block is the memorable thing. Anything new should be quieter than it.
2. **Tan acts, sage reports.** Do not introduce a third accent to solve a hierarchy problem — the problem is the hierarchy.
3. **Every mark earns its place.** If a divider, number, or icon does not encode something true about the content, remove it.
4. **Mobile is the base layer.** New CSS starts as the phone layout and is enhanced with `min-width`. No `max-width` queries.
5. **Spacing lives on `.band`.** Do not add competing margins to section children.
6. **Borrow from WordPress, not from the web.** When a new component is needed, look at what the platform already ships — `readme.txt`, the plugin header, the updater, the template hierarchy — before inventing a pattern.
7. **Take one accessory off.** Before shipping a change, remove the least necessary thing in it.
