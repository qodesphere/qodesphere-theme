# QodeSphere Block Theme

Phase 0 bootstrap for a production-ready WordPress block theme with Tailwind CSS and Lucide sprite icons.

## Requirements

- WordPress 6.9+
- PHP 8.0+
- Node.js 20+
- npm 10+

## Theme Structure

```text
qodesphere/
  style.css
  functions.php
  theme.json
  templates/
    index.html
  parts/
  patterns/
  assets/
    src/
      css/
        tailwind.css
      js/
        navigation.js
      icons/
        lucide-sprite.svg
    dist/
      css/
        theme.css
      js/
        navigation.js
      icons/
        lucide-sprite.svg
  package.json
  tailwind.config.js
  postcss.config.js
```

## Development

```bash
npm install
npm run dev
```

## Production Build

```bash
npm run build
```

Build output details:

- CSS is minified via Tailwind CLI.
- Navigation JS is minified via Terser from `assets/src/js/navigation.js` to `assets/dist/js/navigation.js`.
- Fonts and icon sprite are copied to `assets/dist/`.

## Distribution ZIP

Generate a production-ready theme zip with build assets and filtered files:

```bash
npm run dist
```

What it does:

- Runs the production asset build.
- Packages the theme into `release/<theme-slug>-<version>.zip`.
- Excludes files listed in `.distignore` (for example: `node_modules`, `assets/src`, docs, prototypes, tooling files).

## Conventions

- Class naming:
  - Custom component classes are prefixed with `.qs-`.
  - Utility-first classes are used in markup when block controls are insufficient.
- Token source of truth:
  - `theme.json` is canonical for design tokens (colors, typography, spacing, radius, shadows).
  - Tailwind mirrors these tokens for developer ergonomics.
- Conflict prevention:
  - Prefer native block supports first (spacing, color, typography, radius).
  - Use Tailwind utilities only for patterns/components that cannot be expressed cleanly via block supports.
  - Keep component-level CSS in `@layer components`; keep helper utilities in `@layer utilities`.
- Visual consistency:
  - Headings use `Lora`; body/UI uses `Inter`.
  - Primary CTA copy baseline is `Contact Us`.
  - Reuse preset tokens from `theme.json` before introducing new values.
- Icons:
  - Lucide uses an SVG sprite at `assets/src/icons/lucide-sprite.svg`, copied to `assets/dist/icons/`.
  - Use with `<svg class="qs-icon"><use href="#qs-icon-arrow-right"></use></svg>`.

  ## References:
  - https://www.greenhouse.com/
