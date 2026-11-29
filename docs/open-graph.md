# faucetlist.org — the Open Graph share image

Detail moved out of `AGENTS.md` on 2026-11-29.

Every public page carries Open Graph and Twitter Card tags: `index.php`, `about.html`,
`demo.html`, `ptc.html`, `guide.html`. `og:image` and `twitter:image` both point at a **self-hosted**
`site/og-image.png` (1200×630) in the site root.

It was generated once with **ogcdn.net** from a saved template — background image, title,
description and CTA overlaid — then downloaded and committed. Nothing loads from ogcdn at runtime;
if that service disappears the site is unaffected.

## Template details

| | |
|---|---|
| Service | <https://www.opengraph.xyz> (CDN: `ogcdn.net`) |
| Template name | *Faucet List Clean Tech* |
| Template ID | `c8bcadb7-7584-47bf-925f-627236ae1f7d` |
| Version | `2` |
| Background image | `https://faucetlist.org/faucetlist.png` |
| Logo | `https://faucetlist.org/favicons/favicon.svg` |

## Regenerating it

All values in the URL must be URL-encoded:

```
https://ogcdn.net/c8bcadb7-7584-47bf-925f-627236ae1f7d/v2/{imageUrl}/{logoUrl}/{titleText}/{descriptionText}/{ctaText}/og.png
```

1. Fill in the five values (background, logo, title, description, CTA) and open the URL.
2. Download the PNG.
3. Save it as `site/og-image.png`, replacing the old one.
4. Deploy with `./deploy-to-directadmin.sh`.

Do this whenever the background image, title or CTA text changes — otherwise the social preview
shows stale copy that no longer matches the page.
