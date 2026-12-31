# The Robit storefront theme

`themes/robit/` restyles the storefront for Robit Handloom. It follows [`docs/THEMES.md`](../THEMES.md):
views, colours and fonts only. Prices, stock, the cart and checkout stay in the core.

## Turning it on

- **New database:** `STOREFRONT_THEME=robit`, which `.env.example` sets, before the first migration.
- **Existing database:** choose *Robit Handloom* on the channel in **Stores → Channels**, or run
  `UPDATE channels SET theme = 'robit'` on a development copy.

Run `npm run build` after changing anything under `themes/robit/resources/`.

## Editing the navigation

Links come from the menus in the admin panel, not from the views.

| Menu slug | Appears in |
| --- | --- |
| `main` | Header, mobile menu and the footer's Shop column. Shows a single Shop link while empty |
| `footer` | The footer's Help column, under Contact us. Use it for shipping, returns, privacy and terms |

Add a link when its page is written, not before. The footer shows the tagline, address, email, phone
and social networks from the store's settings, and leaves out any that are blank.

## Colours

| Token | Value | Used for |
| --- | --- | --- |
| `cotton` | `#fdfbf7` | Page background |
| `linen` | `#e7d8c4` | Bands and accents on dark |
| `wood` | `#795235` | Quiet accents |
| `tilet` | `#a33f34` | Woven band and current page. Never for buttons or messages, where it would look like an error |
| `primary-700` | `#26394c` | Indigo: buttons and links |
| `ink`, `muted` | `#20201d`, `#6c6b66` | Text |

`tests/Feature/RobitThemeTest.php` checks the text pairs against WCAG 2.2 AA. `muted` is not one of
the pairs on `linen`: it falls short there, so use `ink`.

The woven band is a plain point-twill draft, not a copy of a particular tilet pattern.

## Fonts

Both added packages are under the SIL Open Font License 1.1 and are served from our own site.

| Package | For |
| --- | --- |
| `@fontsource-variable/fraunces` | Headings |
| `@fontsource-variable/noto-sans-ethiopic` | Amharic. About 200 KB, downloaded only when a page contains Ethiopic letters |

Inter, already installed, sets everything else.

## Pictures and film

```blade
<x-robit.image src="…" alt="…" width="1200" height="800" caption="…" />
<x-robit.video poster="…" alt="…" title="…" width="1280" height="720"
    :sources="['/film.webm' => 'video/webm', '/film.mp4' => 'video/mp4']"
    :captions="[['src' => '/film.en.vtt', 'lang' => 'en', 'label' => 'English']]">
    Transcript
</x-robit.video>
```

`alt`, `width` and `height` are required. Pictures load late unless marked `priority`; use that for the
one large picture visible on arrival. Film never plays by itself, downloads only its poster until
someone presses play, and becomes that poster if it cannot play.

## Wording and languages

Storefront wording added by the theme is in `lang/en/robit.php`. The core's own pages are still written
in English inside their views. There is no language switch yet: Amharic is offered only when it is
complete and a fluent speaker has reviewed it. A test fails if a language file is missing a key.

## Differences from the core shell

- The live chat button is not included. It has no accessible name, its window is wider than a 360px
  phone, and it promises someone is there to answer. To add it, put `@livewire('chat-widget')` in
  `layouts/app.blade.php` and fix those two faults.
- Preline is not loaded, because no storefront view uses it.
