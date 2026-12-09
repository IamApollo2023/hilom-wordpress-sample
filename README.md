# Hilom Studio: sample WordPress site

A WordPress site for a fictional holistic-health studio in San Juan, La Union, Philippines. Built by [Paolo Espero](https://paolo-espero.vercel.app) as a sample of a small-business rebuild: fast, client-editable, secured, and set up for search.

- **Live site:** https://hilom-wordpress.vercel.app
- **Open the real WordPress dashboard in your browser (no install):** [launch WordPress Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/IamApollo2023/hilom-wordpress-sample/main/blueprint.playground.json)

> Hilom Studio is not a real business. Practitioners, prices and opening times are made up.

---

## What this shows

| A client asks for | Where to look in this site |
|---|---|
| **Pages you can edit yourself** | Block theme with 13 reusable patterns. Every section on every page is ordinary editable blocks. |
| **Design that isn't a template** | Custom child theme of Twenty Twenty-Five: own colours, fonts, plant artwork and block styles. No page builder. |
| **SEO** | Yoast SEO: a written title and description on every page, clean URLs (`/services/`, `/faq/`), XML sitemap, canonical links, one H1 per page, image alt text. |
| **AI-search visibility** | JSON-LD structured data: LocalBusiness, a Service list, and FAQPage. The FAQ data is read from the FAQ blocks, so it stays correct when the owner edits a question. |
| **Security** | See the hardening checklist below. |
| **Speed** | Two fonts self-hosted as WOFF2 (Latin subset), images as WebP at 15-210 KB, no page builder, no jQuery. |
| **A booking form that doesn't get spammed** | Contact Form 7 with a honeypot field and a link-count check, both tested with a bot submission. No paid captcha. |
| **Accessible and phone-first** | Laid out for 390 px first, visible keyboard focus, reduced-motion support, WCAG AA text contrast. |

## Security checklist

| Hardening step | How |
|---|---|
| Dashboard file editing off | `DISALLOW_FILE_EDIT` |
| XML-RPC off (a common attack target) | `plugins/hilom-site/includes/security.php` |
| Login attempts limited (5 tries, then a 15-minute lockout) | same file |
| Same error for a wrong username or password | same file |
| Usernames not guessable (`/?author=1` and the public users API blocked) | same file |
| WordPress version hidden | same file |
| Security headers: nosniff, frame, referrer, permissions | same file |
| Content-Security-Policy and HSTS | `vercel.json` (written by `scripts/build-static.mjs`) |
| On a real host I also add | Automatic updates, daily offsite backups, 2FA for admins, a non-"admin" username, a firewall (Cloudflare free or Wordfence), and SMTP for form email |

---

## How I'd migrate a GoDaddy or Wix site to this

1. **List every old page.** Crawl the old site and export its pages from Google Search Console, so no ranking page is missed.
2. **Copy content, then rebuild.** Text and original images move over; layouts are rebuilt as editable patterns.
3. **Keep titles and descriptions that already rank.** Rewrite only the weak ones.
4. **Map every old address to its new one** with permanent (301) redirects, so visitors and Google land in the right place:

   | Old address (GoDaddy/Wix) | New address |
   |---|---|
   | `/home` | `/` |
   | `/about-us` | `/about/` |
   | `/our-services`, `/services-1` | `/services/` |
   | `/contact-us`, `/contact`, `/book-online` | `/book/` |
   | `/faqs` | `/faq/` |
   | `/blog`, `/blog/f/post-name` | `/journal/` |

   On WordPress these go in the Redirection plugin (free) or `.htaccess`. This demo runs them live: try [`/about-us`](https://hilom-wordpress.vercel.app/about-us).
5. **Switch the domain at a quiet hour.** Lower the DNS TTL the day before, then point the domain at the new host. The client keeps their domain and email.
6. **Check after launch.** Submit the new sitemap in Search Console and watch for 404s for two weeks.

---

## Run it yourself

Needs Node and pnpm. Nothing else: WordPress runs inside [WordPress Playground](https://wordpress.github.io/wordpress-playground/).

```bash
bash scripts/dev.sh
```

Open http://localhost:4450. To edit, go to `/wp-admin` (user `admin`, password `password`, local only).

The whole site is rebuilt from code on every start:

- `blueprint.json`: WordPress version, plugins, settings
- `theme/hilom/`: the block theme (styles, templates, patterns)
- `plugins/hilom-site/`: security, structured data, form spam checks
- `content/`: the page and post text, and `setup.php` that loads it
- `scripts/static-export.mjs` then `scripts/build-static.mjs`: make the static copy for Vercel

## Image credits

Plant images are made from openly licensed herbarium scans. See the credits on the About page.
