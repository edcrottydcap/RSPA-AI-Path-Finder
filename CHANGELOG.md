# Changelog

## 1.6.0 — 2026-11-30

WordPress plugin:

- **The share card ships with the plugin** and is served from the site itself. The quiz page uses it by default, for both `og:image` and `twitter:image`. A custom **Social card image** now sets both too (it previously left X with the bundled image).
- **New setting: Share image on hub pages** (off by default). Listed pages with no share image of their own get the card in link previews. A page's own image (Yoast social image, featured image, or an image in the content) always wins. Works with Yoast SEO (hands the image to Yoast) and without it (prints the tags itself).
- Tested on a local WordPress with Yoast SEO 28.9 active and inactive: 35 checks, covering the setting off and on, pages with and without their own images, unlisted pages, custom images, the floating button, and every quiz URL.

## 1.5.2 — 2026-11-30

- **Share card.** A 1200×627 RSPA-branded card (`assets/share-card.png`, rendered from `assets/share-card.html`) for LinkedIn and other link previews, with large-image cards.
- **Shares only link to gorspa.org.** Served from gorspa.org (`pathfinder.gorspa.org` or the plugin), LinkedIn and email shares link to the quiz itself. Anywhere else, including the GitHub Pages copy, they link to the AI Resource Hub as before.

## 1.5.1 — 2026-11-24

- **Hardening:** links built from settings or saved progress (receipt lines, the reward button, the floating button's path) now accept only web and email addresses, never `javascript:` or `data:` URLs.
- **Repository:** added `LICENSE` (GPL-2.0-or-later, as the plugin already declared) and `SECURITY.md`. The release workflow is read-only by default; only the release job, which runs on version tags, can write.
- README and docs describe how RSPA uses it today: the hosted copy, linked from the hub.

## 1.5.0 — 2026-11-24

Looks more like part of gorspa.org, matched to the live hub's theme:

- **"← Back to the AI Resource Hub" bar** at the top, in the hub's section-bar blue (`#1e73be`). Hidden when the quiz is inside a popup or iframe, where the visitor is already on the hub.
- **Intro** shows the *Find Your AI Learning Path* icon from the hub card beside the headline; headlines use the hub's card-title blue (`#005dac`); white page ground instead of the gray band.
- **Buttons** follow the theme's `.btn-link.blue`: uppercase, square, `#275ca7`.
- The receipt itself is unchanged. Receipt reads "PATH FINDER v1.5".

## 1.4.1 — 2026-11-24

- Browser-tab icon and social share image now use RSPA's *Find Your AI Learning Path* icon from the hub card (`Find-AI-Path-Icon-800w.png`). The share image was the SVG logo, which LinkedIn doesn't display.

## 1.4.0 — 2026-11-20

- **RSPA AI Roadmaps.** The hub's new eighth section, *AI Roadmaps for Solution Providers*, publishes RSPA's own 101 / 201 / 301 roadmaps. The AI 101 receipt now carries Roadmap 101's two modules:
  - `MAP-101A` Module 1: Start Using AI with Confidence (PDF) — replaces `PRMPT-101`, the AI Tools cheat sheet.
  - `MAP-101B` Module 2: Set Up Your AI Workspace (PDF) — replaces `ACT-101`, the "one tool, one task" action item.
  - Roadmaps 201 and 301 are "Coming Soon" on the hub; the monthly content audit now crawls the roadmap page and will report them when they're published.
- **Floating button** defaults now include `/ai-roadmaps-for-solution-providers/`. Sites still using the original seven-page list get it added automatically on upgrade; edited lists are left alone.
- All 18 hub links re-verified. Receipt reads "PATH FINDER v1.4".

## 1.3.0 — 2026-10-15

- **RSPA reward (discount code)**, off by default. Plugin settings: on/off, the code, a headline, fine print, a redeem link and button text, and when it unlocks: when the whole path is picked up (default), after N items, or right away.
  - Locked: the receipt shows "RSPA reward · locked" with a progress bar and how many more items to pick up; the floating button's encouragement counts down to it.
  - Unlocked: a tear-off coupon prints under the receipt totals (code, Copy button, fine print, redeem button), the same card appears in the floating button's panel, and a "★ RSPA reward unlocked!" bubble announces it.
  - Unlocking happens in the visitor's browser, so the code is visible in the page source. Use a shareable promotional code.
- Receipt reads "PATH FINDER v1.3".

## 1.2.0 — 2026-10-15

- **Picked-up checklist.** Every receipt line has a checkbox that ticks when the visitor opens it, with a `PICKED UP n / N` total. Saved in the visitor's own browser (`localStorage`), never sent anywhere; a "clear them" link resets it.
- **Receipt value and coupon.** Each line shows what the resource is worth; the totals show the subtotal, then coupon **PATHFINDER** for 100% off, then `TOTAL DUE $0.00`. New plugin setting: **Coupon code**.
- **Floating button becomes a progress tracker** (plugin). After the quiz it shows "AI 201 path · 2 of 7" with a progress ring. Its panel has the checklist, a **Next up** link, encouragement, and links to the receipt or a retake. Visiting a page on the path ticks it off with a "✓ Picked up" note. New settings: **Progress tracker** (on/off) and **Position** (bottom right, bottom left, bottom center, top right, top left; 1.1's left/right values carry over).
- Receipt reads "PATH FINDER v1.2".

## 1.1.0 — 2026-10-13

### WordPress plugin (new)

- `wordpress-plugin/rspa-ai-path-finder/`, downloadable as a release zip. See [docs/wordpress-plugin.md](docs/wordpress-plugin.md).
- Opens in a **popup** from a promo card, a button, or a **floating button** that can be switched on for chosen pages with no page editing (pre-filled with the seven AI Resource Hub pages).
- `[pathfinder]` shortcode (also `[PATHFINDER]`, `[rspa_ai_path_finder]`): `display="embed|card|button"`, `open="popup|page"`, plus wording options.
- **AI Path Finder** block, classic widget, `rspa_ai_path_finder()` template tag, and the quiz's own page at `/ai-path-finder/`.
- **Settings → AI Path Finder**: quiz address, share target, optional anonymous response counter, social card image, floating button, copy-ready codes, live preview.
- Card and button styled from the gorspa.org AI hub's own theme (section bar, gray panel, `.btn-link.blue`).
- Shared result links return to the page the quiz was embedded on and reopen that receipt.

### Quiz

- Curriculum refreshed against the live hub (RetailNOW 2026 and Inspire 2026 material):
  - 102: `DECK-102` → `PDF-102` 7-Day Social Content Pro Prompt.
  - 201: duplicate `POD-153` → `PDF-203` What VAR & ISV Teams Should Learn Next About AI.
  - 301: `DECK-301` and `OPS-301` → `PDF-301A` Conversational AI case studies and `PDF-301B` merchant AI by vertical.
  - New electives: `ELEC-V` Voice AI deck (merchant track at 301), `ELEC-T` AI-assisted development (technical seat), `ELEC-X` AI considerations for VAR leaders (executive seat).
- Accepts settings from `window.RSPA_PATHFINDER_CONFIG` (share target, response counter, result-link base).
- In an iframe: transparent background, and the reported height now shrinks as well as grows (it previously could not get smaller after the receipt printed).
- Esc inside a host-page popup closes it.
- Version and curriculum date are in `<meta>` tags; the receipt reads "PATH FINDER v1.1".

### Tooling

- `scripts/build-plugin.mjs` copies `index.html` into the plugin, syncs versions, and builds the zip (`--check` for CI).
- `scripts/audit-content.mjs` now also checks Google Drive links and `.docx`/`.pptx` uploads, and keeps a `REVIEWED` list of hub items deliberately left off the receipt.
- GitHub Actions: monthly content audit that opens an issue; plugin check and release-on-tag.
- `.wp-env.json` for a local WordPress test site.

## 1.0.0 — 2026-08-30

- First release: single-file quiz, GitHub Pages demo, iframe embed guide, content audit script.
