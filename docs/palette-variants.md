# Palette Variants

This project currently uses the **Vibrant** variant as the active palette.

## Active: Vibrant (higher energy)

- primary: #2298ED
- accent: #6A57FF
- cta-surface: #1B7CC2
- footer-surface: #1F8CDA (same hue, ~8% darker than primary)

Tonal ladder: primary (#2298ED) -> footer (#1F8CDA) -> cta-surface (#1B7CC2).

## Alternative: Corporate (calmer, more institutional)

- primary: #1B84D9
- accent: #4F45CF
- cta-surface: #27409A
- footer-surface: #1D3478

## Quick swap checklist

1. Replace the 4 token values in `tailwind.config.js`.
2. Mirror the same 4 values in `theme.json`.
3. Run `npm run build:css`.

This keeps the visual system consistent between frontend and editor.
