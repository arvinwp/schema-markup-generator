# Schema Markup Generator — ArvinWP Edition

This is your original schema markup tool, rebranded and converted to PHP.

## What changed

1. **Buttons & links** now use your portfolio's accent color (`#f2570a`, hover
   `#ff6b2b`) instead of the old green.
2. **Background & fonts** — page background is your cream `#f8f4ed`, text uses
   your dark `#252525` / `#373737`, and the whole tool now loads **Poppins**
   from Google Fonts (matching arvinwp.dev).
3. **Header** — every page now shows a slim ArvinWP branding bar (logo +
   "ArvinWP" + a link back to https://arvinwp.dev/), with the original tool
   header (title, schema-type dropdown, "Go" button) right underneath.
4. **Footer** — a simple dark footer with "Copyright © `<current year>` -
   ArvinWP" linking back to your site, same style as your portfolio's footer.
5. **PHP conversion** — `header.php` and `footer.php` are now shared,
   site-wide includes. Every page (`index.php` and all 16 files in
   `Schema Types/`) just does:
   ```php
   <?php include 'header.php'; ?>
   ... page content ...
   <?php include 'footer.php'; ?>
   ```
   This means if you ever want to tweak the header/footer/branding again,
   you only edit it in **one place**.
6. **No JS conflicts** — exactly as you asked, every schema page keeps its
   own `<script>` block at the bottom for generating that specific schema
   type. The only shared script is `script.js`, which only handles the
   "Schema Type" dropdown + "Go" button navigation — it never touches
   schema-generation logic, so there's nothing for it to conflict with.
   I left this structure as-is.
7. **Schema type pages** are untouched in terms of fields/logic — same
   inputs, same JSON-LD generation, same "Copy to Clipboard" button. Only
   the surrounding header/footer/markup was swapped out.

## File structure

```
schema-markup-generator/
├── header.php          <- global header (site branding + tool header)
├── footer.php           <- global footer (site footer + shared script.js include)
├── style.css            <- all styling (colors, fonts, layout)
├── script.js            <- shared dropdown/"Go" button navigation only
├── index.php            <- landing page listing all schema types
└── Schema Types/
    ├── AboutPage.php
    ├── ContactPage.php
    ├── FAQPage.php
    ├── ImageGallery.php
    ├── ItemList.php
    ├── LocalBusiness.php
    ├── MediaGallery.php
    ├── OfferCatalog.php
    ├── Organization.php
    ├── Person.php
    ├── ProfessionalService.php
    ├── Review.php
    ├── Service.php
    ├── WPFooter.php
    ├── WPHeader.php
    └── Website.php
```

## How to deploy on WordPress

Since this is plain PHP/HTML/CSS/JS (not a WP theme template), the simplest
way to host it under your "Tools" section is:

1. Upload the whole `schema-markup-generator` folder as-is to your server,
   e.g. `https://arvinwp.dev/tools/schema-markup-generator/` (via FTP/cPanel
   File Manager, alongside your `wp-content` folder — it does **not** need
   to live inside `wp-content`).
2. Link to `https://arvinwp.dev/tools/schema-markup-generator/index.php`
   (or just `.../schema-markup-generator/` if your server treats
   `index.php` as the default document, which most do) from your "Tools"
   page/menu.
3. No WordPress functions are used, so there's no theme/plugin conflict —
   it runs as a fully standalone PHP app that simply *looks* like part of
   your site.

## Notes / things you may want to double-check

- The header logo currently points to
  `https://arvinwp.dev/wp-content/uploads/2026/06/Favicon.png` (the icon I
  found live on your site). Swap the `src` in `header.php` if you'd rather
  use a different logo file.
- Folder name `Schema Types` still has a space in it (kept as-is, like the
  original) — this works fine on virtually all hosts since `script.js`
  already URL-encodes it as `%20`, but if you'd prefer no spaces in folder
  names for cleanliness, rename it to `schema-types` and update the few
  `Schema%20Types` / `Schema Types` references in `script.js` and the
  `../` links inside the schema pages.
