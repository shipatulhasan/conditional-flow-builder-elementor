# Conditional Flow Builder

Build the whole multi-step wizard on **one Elementor page**. No separate screen posts, no shortcodes, no admin flow-builder screen. Everything lives where you're already working: the page.

## Install
1. Zip this folder (or use the pre-zipped `conditional-flow-builder.zip`).
2. WP Admin → Plugins → Add New → Upload Plugin → Activate.
3. Elementor (free or Pro) must be active.

## The model
- Add an Elementor **Container** for each "screen" of the wizard, all on the same page, stacked one after another.
- Inside each Container, as the **very first widget**, drop a **Flow Screen Marker** (in the "Conditional Flow" category). Give it a unique **Screen ID** (e.g. `screen_1`, `screen_2`...). Mark exactly one marker's "Start screen" switch to Yes.
- That's it — that Container is now "a screen." It's invisible on the live page (the marker itself has no visual output).
- Build the rest of that Container's content with any Elementor widgets you want, plus our field widgets (Flow Input, Textarea, Select, Checkbox, Radio, Image Option) wherever you need input.
- On any Flow Radio / Flow Image Option, turn on **Auto-advance on select** and set **Target Screen ID** to jump straight to another screen the moment it's clicked — no button needed.
- For screens with a real form (several fields), leave auto-advance off and add a **Flow Button** (action: Next, Target Screen ID: wherever it should go).
- Publish the page. Done — no shortcode, no other setup.

## What happens on the page
All screens after the start one are hidden until reached. Answering a screen dims it with a green checkmark + "Change selection" button (matches the Carglass reference), and the target screen expands below it — everything stacks on one page instead of swapping the whole view. Clicking "Change selection" reopens that screen and discards anything answered after it.

## Example: your 3-image picker
1. Container A → Flow Screen Marker (`Screen ID: screen_1`, Start: Yes) → Heading "Which pane is damaged?" → a Flex Container with 3–4 **Flow Image Option** widgets, all Field ID `pane`, each with its own Value/Label/Image, Auto-advance ON, Target Screen ID set per option (e.g. windshield → `screen_2`, everything else → `screen_3`).
2. Container B → Flow Screen Marker (`Screen ID: screen_2`) → whatever content that branch needs.
3. Container C → Flow Screen Marker (`Screen ID: screen_3`) → same.
4. Publish the page and test it live (not inside the Elementor editor iframe — open the actual page URL).

## Submit / data
Add a **Flow Button** with action "Submit flow" on the last screen. Submissions land under **Flow Submissions** in wp-admin, with every field's value stored, plus an email to the site admin.

## Field widgets — one job each
- **Flow Input** — text/number/email/phone/password/date (one Type dropdown)
- **Flow Textarea**
- **Flow Select** — dropdown with an Options list
- **Flow Checkbox** — one checkbox per widget; same Field ID on several = a group
- **Flow Radio** — one radio per widget, visible dot; same Field ID = a group
- **Flow Image Option** — one image per widget, radio hidden, click-to-select card; same Field ID = a group. Image lives inside this widget — don't add a separate Image widget next to it.
- **Flow Button** — Next / Previous / Submit / Restart
- **Flow Progress** — optional step indicator

Layout, columns, spacing — all native Elementor Container/Flexbox settings around these widgets. The plugin never imposes a grid.

## Known limits (say if you need these — they can be added)
- Navigation is direct field→screen linking only (no AND/OR multi-field rule engine in this version — the per-option Target Screen ID covers everything you've built so far).
- Screens are shown/hidden by moving within their existing DOM parent, so keep same-flow screens as siblings (e.g. all top-level Containers on the page) for correct stacking order.
