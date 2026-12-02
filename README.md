# Quietworks

Retail Audit Log is the operating desk Quietworks uses in Rome for retail work: customers, stock, money, and the people on the shop.

![Dashboard of Quietworks](docs/screenshots/dashboard.svg)

Retail Audit Log is the retail desk Quietworks runs in Rome, Italy. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as IVA at 22%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Quietworks
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `QUIE-0065`
- Three roles: owner, lead, and floor
- Sample rows that name Quietworks and are not the rows of another app
- Chat on the public site
- Italy profile: EUR, IVA 22%, timezone Europe/Rome, locale it_IT, address 165 Via del Corso
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Quietworks uses Retail Audit Log to keep the day's work in Rome: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, IVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `QUIE-0065`

This copy is seeded for Italy (EUR, IVA 22%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Quietworks only.

## Books

### Retail Audit Log

Table `b0065_record`.

- **Counter** (`counter_name`, string)
- **SKU** (`sku_code`, string)
- **Aisle** (`aisle_code`, string)
- **Floor note** (`floor_note`, text)
- **Quantity** (`quantity_count`, int)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Retail Audit Log record 1 · Elena Silva Quietworks · Quietworks · 1275.00
- Retail Audit Log record 2 · Jonas Horvat Quietworks · Quietworks · 1299.00
- Retail Audit Log record 3 · Ines Silva Quietworks · Quietworks · 1323.00
- Retail Audit Log record 4 · Hugo Horvat Quietworks · Quietworks · 1347.00

### Accounts · Retail Audit Log

Table `b0065_party`.

- **Shopper** (`shopper_name`, string)
- **Loyalty code** (`loyalty_code`, string)
- **Visits** (`visit_count`, int)
- **Last visit** (`last_visit_on`, date)
- **Reference** (`reference_code`, string)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Retail Audit Log party 1 · Greta Silva Quietworks · Quietworks · 1286.00
- Retail Audit Log party 2 · Luca Horvat Quietworks · Quietworks · 1310.00
- Retail Audit Log party 3 · Freya Silva Quietworks · Quietworks · 1334.00
- Retail Audit Log party 4 · Mateo Horvat Quietworks · Quietworks · 1358.00

### Money · Quietworks

Table `b0065_cash`.

- **Money record** (`money_title`, string)
- **Issued** (`issued_on`, date)
- **Net** (`net_amount`, decimal)
- **Money state** (`money_state`, select)
- **Approved** (`approved_flag`, bool)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Retail Audit Log cash 1 · Clara Silva Quietworks · Quietworks · 1297.00
- Retail Audit Log cash 2 · Soren Horvat Quietworks · Quietworks · 1321.00
- Retail Audit Log cash 3 · Petra Silva Quietworks · Quietworks · 1345.00
- Retail Audit Log cash 4 · Nolan Horvat Quietworks · Quietworks · 1369.00

### Crew · Rome

Table `b0065_crew`.

- **Person** (`crew_name`, string)
- **Shift** (`shift_name`, select)
- **Hired** (`hired_on`, date)
- **Skill** (`skill_name`, string)
- **Badge** (`badge_code`, string)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Retail Audit Log crew 1 · Elena Silva Quietworks · Quietworks · 1308.00
- Retail Audit Log crew 2 · Jonas Horvat Quietworks · Quietworks · 1332.00
- Retail Audit Log crew 3 · Ines Silva Quietworks · Quietworks · 1356.00
- Retail Audit Log crew 4 · Hugo Horvat Quietworks · Quietworks · 1380.00

### Suppliers · Retail Audit Log

Table `b0065_supply`.

- **Supplier** (`supplier_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Preferred** (`preferred`, bool)
- **Minimum order** (`min_order`, int)
- **Contract until** (`contract_until`, date)
- **Ships from** (`warehouse_name`, string)

Sample rows already loaded:

- Retail Audit Log supply 1 · Greta Silva Quietworks · Quietworks · 1319.00
- Retail Audit Log supply 2 · Luca Horvat Quietworks · Quietworks · 1343.00
- Retail Audit Log supply 3 · Freya Silva Quietworks · Quietworks · 1367.00
- Retail Audit Log supply 4 · Mateo Horvat Quietworks · Quietworks · 1391.00

### Diary · Quietworks

Table `b0065_diary`.

- **Entry** (`entry_title`, string)
- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **Follow up** (`follow_up_on`, date)
- **Witness** (`witness_name`, string)
- **Visible to the team** (`public_flag`, bool)

Sample rows already loaded:

- Retail Audit Log diary 1 · Clara Silva Quietworks · Quietworks · 1330.00
- Retail Audit Log diary 2 · Soren Horvat Quietworks · Quietworks · 1354.00
- Retail Audit Log diary 3 · Petra Silva Quietworks · Quietworks · 1378.00
- Retail Audit Log diary 4 · Nolan Horvat Quietworks · Quietworks · 1402.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Quietworks Owner | admin@example.com | password | Every book, settings, and users |
| Elena Silva Quietworks | manager@retail-audit-log.test | password | Money, crew, and suppliers |
| Jonas Horvat Quietworks | staff@retail-audit-log.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Retail Audit Log**. The first sample already there is “Retail Audit Log record 1 · Elena Silva Quietworks · Quietworks”.
3. The lead checks **Money · Quietworks** and marks what was paid.
4. Crew changes go on **Crew · Rome**. Supplier changes go on **Suppliers · Retail Audit Log**.
5. The day closes with a line on **Diary · Quietworks**.
6. Settings is where the owner changes the logo, the Italy tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Quietworks.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Quietworks uses it for the desk assistant: draft a reply, summarize **Diary · Quietworks**, or turn a retail note into a customer message in the language of Italy.

- One hub for OpenAI, Gemini, Claude, Grok, DeepSeek, Mistral, Groq, Ollama, OpenRouter, Azure OpenAI, Together, Fireworks, and Perplexity
- Studio at `/ai-hub`: playground, model choice, light and dark mode, saved keys, budgets, and templates
- Failover across providers, retries on rate limits, JSON repair, and cost tracking in USD
- Spend caps per month, per provider, and per job
- Filament sidebar link and an optional dashboard widget
- Keys can be typed in Studio and stored encrypted, or set in `.env` as `AI_HUB_PROVIDER`, `GEMINI_API_KEY`, `OPENAI_API_KEY`, `ANTHROPIC_API_KEY`, `GROK_API_KEY`, and the other provider keys

Publish and migrate after install:

```bash
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
```

### Laravel Unicode PDF

[imrandevbd/laravel-unicode-pdf](https://packagist.org/packages/imrandevbd/laravel-unicode-pdf) `dev-main`

Quietworks uses it when a EUR document has to print in the script Rome actually uses. An invoice prefix `QUIE-0065`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Retail Audit Log stay readable in the local script. A post, a knowledge article, or a record title from **Retail Audit Log** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Quietworks in Rome
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this retail desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Italy and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
php artisan serve
```

The three packages are already named in `composer.json`:

```bash
composer require imrandevbd/laravel-ai-hub:1.7.3 imrandevbd/laravel-unicode-pdf:dev-main imrandevbd/laravel-universal-slug:dev-main
```

`storage:link` makes an uploaded logo visible. The seeded logo is `public/brand/logo.svg`. Open `/admin` as `admin@example.com` / `password`, and `/ai-hub` after a provider key is saved. This copy is on disk for later publication. It is not on GitHub yet.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

