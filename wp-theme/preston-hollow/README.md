# Preston Hollow Community Capital — WordPress theme

This is a classic PHP theme built from the approved static site in `../../Preston Hollow/`.

- **Pages** are made of **ACF Pro flexible-content sections**.
- **Team members, featured investments and news** are WordPress content, so they are entered once and show up wherever they are used.

## Requirements
- WordPress 6.x and PHP 7.4 or later
- **Advanced Custom Fields PRO**, installed as a plugin

## Install
1. Copy `preston-hollow/` into `wp-content/themes/` and activate **Preston Hollow Community Capital**.
2. Activate ACF PRO.
3. Run **Tools → Preston Hollow Setup → Import content**. It is safe to run again. It creates:
   - the photos
   - 8 pages with their sections
   - 20 team members in 6 departments
   - 4 investments
   - 6 news stories
   - the menus
   - Site Settings

   It also sets Home as the front page and the permalinks to "Post name".

## Where things are edited
| What | Where |
|---|---|
| Page content | Pages → edit → **Sections** (17 layouts). A page that starts with a Hero or Title Band gets the see-through header; any other page gets the solid navy bar. |
| Headings | Heading fields accept these marks: `*word*` gold underline, `_word_` italic, `{words}` highlight panel, `\|` line break on desktop. |
| Team | **Team** → each person has a headshot, title, optional LinkedIn link, a **Department** and an Order. The About page tabs and the headshot slider read from here. |
| Featured investments | **Investments** → card name, label, tall card photo, page photo, headline, text and an optional related news story ("Read More"). Cards link to each investment's own page. |
| News | Posts. Each has a featured image, an excerpt and an optional "second block" (heading, text, chart). Home and News show the latest four as tiles; the News page lists older stories in pages. |
| Contact form | Messages are emailed to **Site Settings → Contact → Contact form messages go to** (default: the admin email). `/connect/?topic=careers` pre-selects a choice in the "I am a..." list. Spam protection: a nonce, a hidden honeypot field, and one message per visitor every 30 seconds. On Hostinger, add an SMTP plugin so the mail is delivered reliably. |
| Investor login | Connect → Login section → **Investor portal sign-in address**. Until that is filled in, the form only shows a notice and sends nothing anywhere. |
| Address, phone, email, social, copyright | **Site Settings** |
| Menus | Appearance → Menus: Main Menu, and Footer Columns (each top-level item is a column heading) |

## Before launch
Replace every `[Placeholder]`:
- Section copy, the History and Areas of Focus slides, the FAQ
- The department team members
- Three of the investments and five of the news stories
- The partner logos
- The address, phone and email
- The social links (they currently point to each network's home page)
- The video embed links (an empty link shows "Video coming soon")

Also note:
- **The Howard University testimonial reuses the Missouri Slope quote** from the original design. That quote mentions North Dakota, so it needs Howard's real quote.
