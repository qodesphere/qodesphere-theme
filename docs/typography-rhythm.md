# QodeSphere Typography Rhythm

## Font Families
- `Lora` is reserved for structural headings (`h1`–`h6`) and major section titles.
- `Inter` is the default font for body copy, UI labels, navigation, form labels, and metadata.

## Type Scale and Usage
- `xs` (`0.75rem`): micro copy, badges, helper text.
- `sm` (`0.875rem`): secondary UI text, navigation, meta information.
- `base` (`1rem`): default paragraph and long-form copy.
- `lg` (`1.125rem`): emphasized paragraph and lead-in copy.
- `xl` (`1.25rem`): compact section subheadings.
- `2xl` (`1.5rem`): card and post titles.
- `3xl` (`1.875rem`): standard section headings.
- `4xl` (`2.25rem`, fluid): large section headings.
- `5xl` (`3rem`, fluid): page-level hero heading.
- `6xl` (`3.75rem`, fluid): primary hero heading.

## Line-Height Rules
- `tight` (`1.2`): major headings (`h1`–`h3`).
- `snug` (`1.35`): compact title blocks where lines wrap.
- `normal` (`1.5`): short body UI content.
- `relaxed` (`1.7`): long-form paragraph readability.

## Vertical Rhythm Rules
- Headings default to `margin-bottom: 20px`.
- Paragraphs and lists default to `margin-bottom: 24px`.
- Global block gap defaults to `24px` for predictable stacked rhythm.
- Groups and sections should use spacing tokens only (`16`, `24`, `32`, `40`, `48`, `64`) instead of ad-hoc values.

## Pattern Implementation Guidance
- Prefer Gutenberg controls and presets first (font size, spacing, color, radius, shadow).
- Use Tailwind utilities mainly for layout structures (grid, flex distribution, responsive ordering).
- Avoid introducing hardcoded typography values in patterns; always map to `theme.json` tokens.
- For new reusable blocks/patterns, keep one visual hierarchy model:
  - kicker (`xs/sm`) -> heading (`3xl+`) -> paragraph (`base`) -> actions (`sm`).
