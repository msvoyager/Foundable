---
name: "Foundable — Design System (Monochrome)"
description: "Minimal black-and-white monochrome design system for Foundable, a university lost-and-found platform pairing Notion's calm document structure with crisp Inter typography and hairline surfaces."
---

## Overview

**Foundable** is a university-wide lost and found platform designed for students and campus staff to search, report, and claim misplaced valuables with zero friction. This design system pairs Notion's calm, document-like **Minimalism** with Foundable's core workflows—browsing item cards, filtering between lost and found listings, and submitting structured report or claim forms.

The page canvas sits on a light neutral off-white (`{colors.canvas-soft}` `#f7f7f7`) while item cards, search bars, form fields, and navigation bars sit on pure white (`{colors.surface}` `#ffffff`) framed by crisp 1px hairline borders (`{colors.hairline}` `#e5e5e5`). Typography is set entirely in **Inter** with tight negative tracking on heavy display headlines and relaxed 1.5 line-height on body copy. Primary actions, active filters, and focus signals use solid monochrome black (`{colors.primary}` `#111111`) with white text (`{colors.on-primary}` `#ffffff`), keeping the entire interface pure black, white, and neutral grey.

## Colors

### Brand & Accent
- **Monochrome Black** (`{colors.primary}` — `#111111`): primary CTA fill ("Claim", "Report lost item", "Submit"), active filter tabs, focus ring, and inline link colour.
- **Pressed Black** (`{colors.primary-active}` — `#000000`): the darker press state of primary CTAs.
- **Deep Charcoal** (`{colors.secondary}` — `#141414`): inverted dark panels, item code badges (`F005`), and high-contrast announcement bands.
- **Neutral Greyscale Ramp** (`{colors.neutral-100}` through `{colors.neutral-900}`): subtle surface tints, disabled states, category dots, and secondary icons.

### Surface
- **White** (`{colors.canvas}` / `{colors.surface}` — `#ffffff`): item card and panel surfaces, sticky top navigation bar, search bar, and form fields.
- **Soft Neutral** (`{colors.canvas-soft}` — `#f7f7f7`): page canvas, footer band, and subtle hover fills.
- **Hairline** (`{colors.hairline}` — `#e5e5e5`): 1px card borders, input outlines, and section dividers.

### Text
- **Ink** (`{colors.ink}` — `#111111`): primary headings, item titles, and body text.
- **Charcoal** (`{colors.ink-secondary}` — `#333333`): secondary body copy, item metadata values, and footer links.
- **Stone** (`{colors.ink-muted}` — `#666666`): supporting copy, form helper text, and inactive navigation links.
- **Ash** (`{colors.ink-faint}` — `#999999`): captions, timestamps, and input placeholders.

```yaml
colors:
  primary: "#111111"
  on-primary: "#ffffff"
  primary-active: "#000000"
  secondary: "#141414"
  on-secondary: "#ffffff"
  canvas: "#ffffff"
  surface: "#ffffff"
  on-surface: "#111111"
  canvas-soft: "#f7f7f7"
  hairline: "#e5e5e5"
  ink: "#111111"
  ink-secondary: "#333333"
  ink-muted: "#666666"
  ink-faint: "#999999"
  danger: "#111111"
  on-danger: "#ffffff"
  neutral-100: "#f7f7f7"
  neutral-200: "#e5e5e5"
  neutral-300: "#d4d4d4"
  neutral-400: "#a3a3a3"
  neutral-500: "#737373"
  neutral-600: "#525252"
  neutral-700: "#404040"
  neutral-800: "#262626"
  neutral-900: "#171717"
```

## Typography

### Font Family
The entire system is set in **Inter** (substituting for Notion's proprietary `NotionInter` cut), with a fallback stack of `-apple-system, system-ui, "Segoe UI", Helvetica, Arial, sans-serif`. A single family carries everything from 64px hero headlines ("Lost something / Found something.") to 12px item code badges (`F005`). Apply the negative letter-spacing values below explicitly so display headlines feel tightly set rather than stretched.

### Hierarchy
| Token | Size | Weight | Line Height | Letter Spacing | Use |
|---|---|---|---|---|---|
| `{typography.display-1}` | 64px | 700 | 64px | -2.125px | Hero headline ("Lost something / Found something.") |
| `{typography.display-2}` | 54px | 700 | 56px | -1.875px | Large section headlines |
| `{typography.heading-1}` | 40px | 700 | 44px | -1px | Page titles ("Report about a lost item", "Claim your item") |
| `{typography.heading-2}` | 26px | 700 | 32px | -0.625px | Sub-section headings |
| `{typography.heading-3}` | 22px | 700 | 28px | -0.25px | Card titles and form section headers |
| `{typography.title}` | 20px | 600 | 28px | -0.125px | Feature titles, modal headers |
| `{typography.body-md}` | 16px | 400 | 24px | 0px | Default body copy, item descriptions |
| `{typography.body-sm}` | 15px | 400 | 20px | 0px | Dense metadata (location, date, time), nav links |
| `{typography.button}` | 16px | 500 | 24px | 0px | Button labels ("Claim", "Found", "Submit") |
| `{typography.caption}` | 14px | 400 | 20px | 0px | Captions, helper text, footer links |
| `{typography.eyebrow}` | 12px | 600 | 16px | 0.125px | Item code pills (`F005`), status tags, small labels |

```yaml
typography:
  display-1:
    fontFamily: "Inter"
    fontSize: 64px
    fontWeight: 700
    lineHeight: 64px
    letterSpacing: -2.125px
  display-1-mobile:
    fontFamily: "Inter"
    fontSize: 32px
    fontWeight: 700
    lineHeight: 36px
    letterSpacing: -1px
  display-2:
    fontFamily: "Inter"
    fontSize: 54px
    fontWeight: 700
    lineHeight: 56px
    letterSpacing: -1.875px
  display-2-mobile:
    fontFamily: "Inter"
    fontSize: 30px
    fontWeight: 700
    lineHeight: 34px
    letterSpacing: -0.875px
  heading-1:
    fontFamily: "Inter"
    fontSize: 40px
    fontWeight: 700
    lineHeight: 44px
    letterSpacing: -1px
  heading-1-mobile:
    fontFamily: "Inter"
    fontSize: 28px
    fontWeight: 700
    lineHeight: 32px
    letterSpacing: -0.625px
  heading-2:
    fontFamily: "Inter"
    fontSize: 26px
    fontWeight: 700
    lineHeight: 32px
    letterSpacing: -0.625px
  heading-3:
    fontFamily: "Inter"
    fontSize: 22px
    fontWeight: 700
    lineHeight: 28px
    letterSpacing: -0.25px
  title:
    fontFamily: "Inter"
    fontSize: 20px
    fontWeight: 600
    lineHeight: 28px
    letterSpacing: -0.125px
  body-md:
    fontFamily: "Inter"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 24px
    letterSpacing: 0px
  body-sm:
    fontFamily: "Inter"
    fontSize: 15px
    fontWeight: 400
    lineHeight: 20px
    letterSpacing: 0px
  button:
    fontFamily: "Inter"
    fontSize: 16px
    fontWeight: 500
    lineHeight: 24px
    letterSpacing: 0px
  caption:
    fontFamily: "Inter"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 20px
    letterSpacing: 0px
  eyebrow:
    fontFamily: "Inter"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.125px
```

## Layout & Spacing

### Spacing System
- **Base unit**: 8px (with a 4px half-step for micro-adjustments).
- Card interior padding uses `{spacing.lg}` (24px); compact utility buttons use `{spacing.xxs}`/`{spacing.sm}` padding; form fields pad at `{spacing.xs}`–`{spacing.sm}`. Section gaps stack `{spacing.xxl}` and `{spacing.section}` so whitespace acts as the primary grouping device.

```yaml
spacing:
  xxs: 4px
  xs: 8px
  sm: 12px
  md: 16px
  lg: 24px
  xl: 28px
  xxl: 32px
  section: 64px
```

### Grid & Responsive Strategy
- **Desktop (1080–1440px)**: Centred fixed-max-width container (`1200px` max) with generous outer gutters. Item listings render in a **3-column grid** (`24px` gap); report, claim, and contact forms sit in a focused `812px` single-column container.
- **Tablet (768–1079px)**: Item grids collapse to **2 columns**; the top navigation bar condenses secondary links into a menu toggle.
- **Mobile (≤767px)**: Single-column stacks for item cards and forms, full-width primary CTAs, and minimum `44×44px` touch targets on all buttons and filter pills.

## Elevation & Depth

Foundable's elevation is **barely-there**, relying on surface contrast (`#ffffff` cards on `#f7f7f7` canvas) and 1px `{colors.hairline}` borders rather than heavy drop-shadows:
- **Level 0 — Flat**: 1px `{colors.hairline}` border, no shadow. Default for item cards, form inputs, and navigation bars.
- **Level 1 — Soft**: Layered micro-shadow (`0 1px 2px rgba(0,0,0,0.03), 0 4px 16px rgba(0,0,0,0.04)`) for elevated cards, focused inputs, and secondary pill buttons.
- **Level 2 — Elevated**: Deeper subtle stack (`0 12px 32px rgba(0,0,0,0.06)`) reserved for modals, dropdown menus, and confirmation dialogs.

## Shapes

Corner radii create an intentional contrast between friendly pill actions and structured, document-like inputs:
- `{rounded.xs}` (`4px`): Text inputs, image upload dropzones, and inline tags.
- `{rounded.sm}` (`5px`): Dropdown menu items and list rows.
- `{rounded.md}` (`8px`): Utility/nav buttons ("Contact", "Claim", "Found") and compact cards.
- `{rounded.lg}` (`12px`): Item listing cards, photo wells, and form containers.
- `{rounded.xl}` (`16px`): Large hero media frames.
- `{rounded.full}` (`9999px`): Marketing pill CTAs ("Report lost item", "Report found item"), item code badges (`F005`), and filter pills.

```yaml
rounded:
  xs: 4px
  sm: 5px
  md: 8px
  lg: 12px
  xl: 16px
  full: 9999px
```

## Motion & Micro-interaction

Motion is crisp, fast, and understated. Interactive feedback lands within 100ms so buttons, filter toggles, and card clicks feel immediate, while dropdowns and modals enter smoothly without drawing attention to themselves. Honour `prefers-reduced-motion` and animate only `transform` and `opacity`.

```yaml
motion:
  state-change:
    duration: 100ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 200ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
  surface-exit:
    duration: 150ms
    delay: 0ms
    timingFunction: cubic-bezier(0.3, 0, 1, 1)
```

## Voice & Content Strategy

- **Tone of voice**: Calm, helpful, and direct—built for stressed students looking for misplaced belongings. Avoids playful slang or alarmist phrasing (e.g., *"Item F005 found at Science Canteen"* rather than *"Oops! Someone lost this!"*).
- **Capitalisation**: Sentence case for all headings, navigation links, form labels, and button text (*"Report lost item"*, *"Claim your item"*). Item codes use uppercase prefix + zero-padded digits (`F005`, `L012`).
- **Terminology**: Use **"Found item"** and **"Lost item"** consistently; use **"Claim"** for requesting a found item and **"Report"** for submitting a new listing.
- **Button labels**: Verb-first action phrases (*"Claim item"*, *"Report lost item"*, *"Attach an image"*), never generic *"OK"* or *"Click here"*.
- **Empty & error states**: Empty search results state clearly what was searched and offer a direct next step (*"No items match 'bottle'. Try clearing filters or report a lost item."*).
- **Dates & times**: Format dates as `YYYY MMM DD` (e.g., `2026 Nov 11`) and approximate times plainly (`around 2pm`).

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Input Field** → `@components/input-field.html` — `input-field-text`, `input-field-icon`
- **Searchbar** → `@components/searchbar.html` — `searchbar-standard`, `searchbar-with-suggestions`
- **Typography** → `@components/typography.html` — `typography-display`, `typography-body`, `typography-label`

## Do's and Don'ts

### Do
- Reserve `{colors.primary}` (`#111111`) for primary CTAs, active filter states, and focus signals—never decorative fills.
- Keep pages on the soft `{colors.canvas-soft}` (`#f7f7f7`) canvas with pure white `{colors.surface}` (`#ffffff`) cards and inputs for crisp figure/ground separation.
- Apply negative letter-spacing explicitly to `{typography.display-1}` and `{typography.heading-1}` headlines.
- Use `{rounded.full}` for primary marketing CTAs and `{rounded.xs}` (`4px`) for form inputs to maintain clear visual hierarchy.
- Define card boundaries with 1px `{colors.hairline}` borders and subtle Level-1 shadows.

### Don't
- Don't introduce bright chromatic accents (such as orange or purple) into buttons, badges, or borders—keep the system strictly monochrome.
- Don't put pill `{rounded.full}` radii on text inputs or textareas; inputs stay crisp at `{rounded.xs}` (`4px`).
- Don't use heavy drop shadows; elevation relies on hairline borders and barely-there translucent layers.
- Don't set body copy in heavy weights; keep `400` for readability and reserve `700` for headlines.
