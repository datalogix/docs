---
name: visual-test
description: Screenshot every page of this site (light and dark, desktop and mobile), compare each shot with a saved baseline and build an HTML gallery that flags console errors and visual changes. Use when asked to check the site or the TALLKit components visually, to look for visual regressions after a CSS/class change, or to refresh the visual baseline.
argument-hint: [baseline] [page,page...]
---

# Visual test

Arguments: `$ARGUMENTS`

The script is `tests/visual/visual.mjs`, run from the site root through the headless Chrome
driver in `tests/visual/browser.mjs` (a copy of the one in the TALLKit package's `browser-test`
skill). Run `npm run build` after class changes, and `npm run build` in the package after JS
changes there.

```bash
# Compare with the baseline and build the gallery
node tests/visual/browser.mjs http://tallkit-site.test/ tests/visual/visual.mjs

# Save the baseline (no gallery)
VISUAL_BASELINE=1 node tests/visual/browser.mjs http://tallkit-site.test/ tests/visual/visual.mjs

# Only some pages (route names, without the slash)
VISUAL_ONLY=button,modal node tests/visual/browser.mjs http://tallkit-site.test/ tests/visual/visual.mjs

# Resume from a page, in name order (after a run stopped)
VISUAL_FROM=modal node tests/visual/browser.mjs http://tallkit-site.test/ tests/visual/visual.mjs
```

- Pages are the component pages, one per TALLKit doc with a `## Usage` (`Showcase::slugs()`, at
  `/components/<name>`; `VISUAL_ONLY` takes the names), plus `home` (`/`) and `index`
  (`/components`). A new component doc is picked up with no change here. Component pages are long
  (the demo, the examples with their code, then the reference), so the full-height shots are tall.
- Five shots per page, full height: `light`, `dark` (1280×900), `mobile-light`, `mobile-dark`
  (375×812) and `rtl` (light, 1280, `dir="rtl"` set on `<html>` after load). Dark mode comes from
  `prefers-color-scheme`, so the page must be in `system` mode, which is the default in the
  fresh Chrome profile.
- Animations, transitions and the caret are stopped and Laravel Herd's badge is removed, so two
  runs of an unchanged page give 0% change. A shot that hangs fails after 30 s; the script then
  stops the page's JavaScript and leaves it, and if the browser still doesn't answer, the run
  stops with the page to resume from (`VISUAL_FROM`).
- Opened states: a page marks one trigger with `data-visual="click"`, `"hover"` or
  `"contextmenu"`, or marks a wrapper and points at the element inside it with
  `data-visual-target="<selector>"` (for triggers a component renders itself). The script acts
  on it before the shot. One per page, so put the mark on the example that best shows the opened
  state (the trigger in its card).
- Output in `storage/visual/`: `current/`, `baseline/`, `diff/` (changed pixels in red
  over a faded current shot) and `index.html`, the gallery. Open it with
  `open storage/visual/index.html`. Flagged pages have a red outline, and "Only errors and changes"
  filters to them.
- A page taller than 16384 px (Chrome repeats the top of a taller shot) is shot in parts:
  `<page>-<variant>.png`, `<page>-<variant>-2.png`... Each part is compared with the baseline's;
  the page's change is its most changed part, and a part added or gone counts as 100%.
- The JSON printed at the end lists only pages with console/HTTP errors, a change or a failed
  shot. The full run takes several minutes: run it in the background.

## Reviewing the shots

Read the PNGs of each page (start with the flagged ones) and look for: text cut off or
overlapping, horizontal overflow on mobile, low contrast or light surfaces left in dark mode,
missing icons, components that did not initialize (raw `x-` markup, empty boxes), misaligned
groups. Report findings per page and variant with what you saw; don't fix anything without
approval. Changes in pages that use random data (Faker names, charts) are expected noise: say
so instead of reporting them.

After an intended visual change, save the baseline again with `VISUAL_BASELINE=1` (only for the
pages involved when using `VISUAL_ONLY`).

Not covered: modals and toasts, the native `<select>` list (Chrome does not draw it in
screenshots), focus rings and more than one opened state per page. Test those in the
TALLKit package with its `browser-test` skill.
