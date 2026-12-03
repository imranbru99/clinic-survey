# Pioneerandco

For healthcare in Manila, Pioneerandco uses Clinic Survey instead of a notebook, a spreadsheet, and a separate till.

![Dashboard of Pioneerandco](docs/screenshots/dashboard.svg)

Clinic Survey is the healthcare desk Pioneerandco runs in Manila, Philippines. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in PHP. Tax is seeded as VAT at 12%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Pioneerandco
- Admin at `/admin` with a dashboard that counts every book in PHP
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `PION-0320`
- Three roles: owner, lead, and floor
- Sample rows that name Pioneerandco and are not the rows of another app
- Chat on the public site
- Philippines profile: PHP, VAT 12%, timezone Asia/Manila, locale en_PH, address 420 Ayala Avenue
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Pioneerandco uses Clinic Survey to keep the day's work in Manila: the main record, the people who pay, the money in PHP, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `PION-0320`

This copy is seeded for Philippines (PHP, VAT 12%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Pioneerandco only.

## Books

### Clinic Survey

Table `b0320_record`.

- **Chart** (`chart_no`, string)
- **Clinician** (`clinician_name`, string)
- **Fee** (`fee_amount`, decimal)
- **Due** (`due_on`, date)
- **Priority** (`priority_band`, select)
- **Balance** (`balance_due`, decimal)

Sample rows already loaded:

- Clinic Survey record 1 · Hana Pham Pioneerandco · Pioneerandco · 1320.00
- Clinic Survey record 2 · Kenji Tan Pioneerandco · Pioneerandco · 1344.00
- Clinic Survey record 3 · Mei Pham Pioneerandco · Pioneerandco · 1368.00
- Clinic Survey record 4 · Sora Tan Pioneerandco · Pioneerandco · 1392.00

### Accounts · Clinic Survey

Table `b0320_party`.

- **Patient** (`patient_name`, string)
- **Chart** (`chart_no`, string)
- **Visits** (`visit_count`, int)
- **Next visit** (`next_visit`, date)
- **Open balance** (`open_balance`, decimal)
- **Due** (`due_on`, date)

Sample rows already loaded:

- Clinic Survey party 1 · Minh Pham Pioneerandco · Pioneerandco · 1331.00
- Clinic Survey party 2 · Aya Tan Pioneerandco · Pioneerandco · 1355.00
- Clinic Survey party 3 · Wei Pham Pioneerandco · Pioneerandco · 1379.00
- Clinic Survey party 4 · Haruto Tan Pioneerandco · Pioneerandco · 1403.00

### Money · Pioneerandco

Table `b0320_cash`.

- **Reference** (`reference_code`, string)
- **Currency** (`currency_code`, string)
- **Issued** (`issued_on`, date)
- **Net** (`net_amount`, decimal)
- **Method** (`method_name`, select)
- **Money state** (`money_state`, select)

Sample rows already loaded:

- Clinic Survey cash 1 · Linh Pham Pioneerandco · Pioneerandco · 1342.00
- Clinic Survey cash 2 · Jiwoo Tan Pioneerandco · Pioneerandco · 1366.00
- Clinic Survey cash 3 · An Pham Pioneerandco · Pioneerandco · 1390.00
- Clinic Survey cash 4 · Riku Tan Pioneerandco · Pioneerandco · 1414.00

### Crew · Manila

Table `b0320_crew`.

- **Phone** (`phone_no`, string)
- **Review** (`review_on`, date)
- **Overtime ok** (`overtime_ok`, bool)
- **Badge** (`badge_code`, string)
- **Emergency contact** (`emergency_name`, string)
- **Shift** (`shift_name`, select)

Sample rows already loaded:

- Clinic Survey crew 1 · Hana Pham Pioneerandco · Pioneerandco · 1353.00
- Clinic Survey crew 2 · Kenji Tan Pioneerandco · Pioneerandco · 1377.00
- Clinic Survey crew 3 · Mei Pham Pioneerandco · Pioneerandco · 1401.00
- Clinic Survey crew 4 · Sora Tan Pioneerandco · Pioneerandco · 1425.00

### Suppliers · Clinic Survey

Table `b0320_supply`.

- **Supplier SKU** (`sku_code`, string)
- **Lead days** (`lead_days`, int)
- **Preferred** (`preferred`, bool)
- **Minimum order** (`min_order`, int)
- **Supply note** (`supply_note`, text)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Clinic Survey supply 1 · Minh Pham Pioneerandco · Pioneerandco · 1364.00
- Clinic Survey supply 2 · Aya Tan Pioneerandco · Pioneerandco · 1388.00
- Clinic Survey supply 3 · Wei Pham Pioneerandco · Pioneerandco · 1412.00
- Clinic Survey supply 4 · Haruto Tan Pioneerandco · Pioneerandco · 1436.00

### Diary · Pioneerandco

Table `b0320_diary`.

- **File reference** (`attachment_ref`, string)
- **Minutes** (`minutes_spent`, int)
- **Next step** (`next_step`, string)
- **Time** (`happened_at`, datetime)
- **Closed** (`closed_flag`, bool)
- **What happened** (`entry_body`, text)

Sample rows already loaded:

- Clinic Survey diary 1 · Linh Pham Pioneerandco · Pioneerandco · 1375.00
- Clinic Survey diary 2 · Jiwoo Tan Pioneerandco · Pioneerandco · 1399.00
- Clinic Survey diary 3 · An Pham Pioneerandco · Pioneerandco · 1423.00
- Clinic Survey diary 4 · Riku Tan Pioneerandco · Pioneerandco · 1447.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Pioneerandco Owner | admin@example.com | password | Every book, settings, and users |
| Hana Pham Pioneerandco | manager@clinic-survey.test | password | Money, crew, and suppliers |
| Kenji Tan Pioneerandco | staff@clinic-survey.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Clinic Survey**. The first sample already there is “Clinic Survey record 1 · Hana Pham Pioneerandco · Pioneerandco”.
3. The lead checks **Money · Pioneerandco** and marks what was paid.
4. Crew changes go on **Crew · Manila**. Supplier changes go on **Suppliers · Clinic Survey**.
5. The day closes with a line on **Diary · Pioneerandco**.
6. Settings is where the owner changes the logo, the Philippines tax, or the PHP label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Pioneerandco.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Pioneerandco uses it for the desk assistant: draft a reply, summarize **Diary · Pioneerandco**, or turn a healthcare note into a customer message in the language of Philippines.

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

Pioneerandco uses it when a PHP document has to print in the script Manila actually uses. An invoice prefix `PION-0320`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Clinic Survey stay readable in the local script. A post, a knowledge article, or a record title from **Clinic Survey** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Pioneerandco in Manila
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this healthcare desk
- Print a Unicode PDF of a record in PHP
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Philippines and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

