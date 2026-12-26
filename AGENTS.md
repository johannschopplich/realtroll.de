# realtroll.de

Website of the RPG Maker game developer real Troll.

## Commands

```bash
pnpm dev                           # frontend only; PHP on Herd or `composer start`
pnpm build
pnpm lint
pnpm format:check
pnpm test:types
composer test
scripts/sync-content.sh --upload   # dry run; --apply rsyncs storage/content (not in git), --download pulls
```

## Conventions

- `uno.config.ts` is the design system in code: parts that several files share or that come in variants, such as buttons, cards, and chips, are shortcuts there. Textures, effects, and animations live there too. A shortcut name that starts with a variant, such as `hover-` or `link-`, generates nothing.
- Every other style goes into the markup as classes. A long chain repeated in one file becomes a PHP variable, markup repeated across files a snippet.
- `src/styles/components/*.css` holds what the config expresses poorly, such as nested selectors, `@supports`, `@starting-style`, and markup UnoCSS doesn't scan.
- `style` attributes hold only values PHP computes.
- Class order, loosely: shortcuts, rules, and icons → `[--var:…]` → position → display → spacing → sizing → typography → colors → border → effects → `before:`/`after:` → states → breakpoints, `max-*` first, then ascending.
- UnoCSS scans only `cli.entry.patterns` and misses a class glued to `<?php` or built from parts: write the class out or add it to the `safelist`. A running `unocss --watch` sees a new file only after a restart.
- Vertical section-gaps by role: navbar → first content (headerless pages)
  `5xl`; title/header → body `7xl` (hero pages like `game` keep `8xl`);
  trailing nav (section-divider, back-link, pagination) `8xl`.
