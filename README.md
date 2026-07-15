# Schema Markup Generator

A browser-based tool for generating JSON-LD [schema.org](https://schema.org)
structured data. Pick a schema type, fill in the fields, and copy the
generated markup straight into a page's `<head>`.

Supports 16 schema types: LocalBusiness, ProfessionalService, Organization,
Person, Service, Review, FAQPage, AboutPage, ContactPage, ItemList,
OfferCatalog, ImageGallery, MediaGallery, Website, and WordPress
header/footer variants.

## Versions

This repo keeps the tool's full history as real commits/tags instead of
separate copies, so you can see exactly how it evolved:

| Tag | Description |
|---|---|
| `v1.0-original` | Original vanilla HTML/CSS/JS build. Every page is static; each schema page has its own inline `<script>` for generating that type's JSON-LD. |
| `v2.0-arvinwp` *(= `main`)* | Rebranded PHP version built for arvinwp.dev. Converts pages to PHP and pulls the site header/footer into shared `header.php` / `footer.php` includes; ArvinWP colors/fonts; schema-generation logic left untouched. See `RELEASE-NOTES-v2.md` for the full changelog. |

`main` currently points at the latest (v2.0) version. Check out an older tag
to see that snapshot:

```bash
git checkout v1.0-original   # look at the original version
git checkout main            # back to latest
```

## Project structure (current / `main`)

```
schema-markup-generator/
├── header.php            # shared site header/branding include
├── footer.php             # shared site footer include
├── style.css
├── script.js               # schema-type dropdown + "Go" button navigation
├── index.php                # landing page listing all schema types
└── schema-types/
    ├── LocalBusiness.php
    ├── Organization.php
    ├── Person.php
    └── ... (13 more)
```

## Why this matters (for portfolio purposes)

Rather than two unrelated zip files, this repo tells the tool's story
through git itself: an initial commit for the original build, a second
commit for the rebrand/PHP conversion, and tags marking each milestone —
the same way a real project's history would look.
