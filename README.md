# Fieldhouse

Amsterdam is where Fieldhouse put Raw Material Tracker. The desk covers the sale, the work, the stock, and the staff rota.

![Dashboard of Fieldhouse](docs/screenshots/dashboard.svg)

Raw Material Tracker is the manufacturing desk Fieldhouse runs in Amsterdam, Netherlands. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as BTW at 21%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Fieldhouse
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `FIEL-0158`
- Three roles: owner, lead, and floor
- Sample rows that name Fieldhouse and are not the rows of another app
- Chat on the public site
- Netherlands profile: EUR, BTW 21%, timezone Europe/Amsterdam, locale nl_NL, address 258 Damrak
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Fieldhouse uses Raw Material Tracker to keep the day's work in Amsterdam: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, BTW, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `FIEL-0158`

This copy is seeded for Netherlands (EUR, BTW 21%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Fieldhouse only.

## Books

### Raw Material Tracker

Table `b0158_record`.

- **Work order** (`work_order_no`, string)
- **Batch** (`batch_code`, string)
- **Good quantity** (`qty_good`, int)
- **Unit cost** (`unit_cost`, decimal)
- **Priority** (`priority_band`, select)
- **Window start** (`window_start`, datetime)

Sample rows already loaded:

- Raw Material Tracker record 1 · Elena Lind Fieldhouse · Fieldhouse · 3042.00
- Raw Material Tracker record 2 · Jonas Keller Fieldhouse · Fieldhouse · 3066.00
- Raw Material Tracker record 3 · Ines Lind Fieldhouse · Fieldhouse · 3090.00
- Raw Material Tracker record 4 · Hugo Keller Fieldhouse · Fieldhouse · 3114.00

### Accounts · Raw Material Tracker

Table `b0158_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **City** (`city_name`, string)
- **Credit ok** (`credit_ok`, bool)
- **Account note** (`account_note`, text)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Raw Material Tracker party 1 · Greta Lind Fieldhouse · Fieldhouse · 3053.00
- Raw Material Tracker party 2 · Luca Keller Fieldhouse · Fieldhouse · 3077.00
- Raw Material Tracker party 3 · Freya Lind Fieldhouse · Fieldhouse · 3101.00
- Raw Material Tracker party 4 · Mateo Keller Fieldhouse · Fieldhouse · 3125.00

### Money · Fieldhouse

Table `b0158_cash`.

- **Money record** (`money_title`, string)
- **Method** (`method_name`, select)
- **Reference** (`reference_code`, string)
- **Late fee** (`late_fee`, decimal)
- **Approved** (`approved_flag`, bool)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Raw Material Tracker cash 1 · Clara Lind Fieldhouse · Fieldhouse · 3064.00
- Raw Material Tracker cash 2 · Soren Keller Fieldhouse · Fieldhouse · 3088.00
- Raw Material Tracker cash 3 · Petra Lind Fieldhouse · Fieldhouse · 3112.00
- Raw Material Tracker cash 4 · Nolan Keller Fieldhouse · Fieldhouse · 3136.00

### Crew · Amsterdam

Table `b0158_crew`.

- **Role title** (`role_title`, string)
- **Shift** (`shift_name`, select)
- **Hourly rate** (`hourly_rate`, decimal)
- **Hired** (`hired_on`, date)
- **Hours this week** (`hours_week`, int)
- **Overtime ok** (`overtime_ok`, bool)

Sample rows already loaded:

- Raw Material Tracker crew 1 · Elena Lind Fieldhouse · Fieldhouse · 3075.00
- Raw Material Tracker crew 2 · Jonas Keller Fieldhouse · Fieldhouse · 3099.00
- Raw Material Tracker crew 3 · Ines Lind Fieldhouse · Fieldhouse · 3123.00
- Raw Material Tracker crew 4 · Hugo Keller Fieldhouse · Fieldhouse · 3147.00

### Suppliers · Raw Material Tracker

Table `b0158_supply`.

- **Item** (`item_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Minimum order** (`min_order`, int)
- **Quality ok** (`quality_ok`, bool)
- **Ships from** (`warehouse_name`, string)

Sample rows already loaded:

- Raw Material Tracker supply 1 · Greta Lind Fieldhouse · Fieldhouse · 3086.00
- Raw Material Tracker supply 2 · Luca Keller Fieldhouse · Fieldhouse · 3110.00
- Raw Material Tracker supply 3 · Freya Lind Fieldhouse · Fieldhouse · 3134.00
- Raw Material Tracker supply 4 · Mateo Keller Fieldhouse · Fieldhouse · 3158.00

### Diary · Fieldhouse

Table `b0158_diary`.

- **Location** (`location_name`, string)
- **What happened** (`entry_body`, text)
- **Minutes** (`minutes_spent`, int)
- **Next step** (`next_step`, string)
- **Happened** (`happened_on`, date)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- Raw Material Tracker diary 1 · Clara Lind Fieldhouse · Fieldhouse · 3097.00
- Raw Material Tracker diary 2 · Soren Keller Fieldhouse · Fieldhouse · 3121.00
- Raw Material Tracker diary 3 · Petra Lind Fieldhouse · Fieldhouse · 3145.00
- Raw Material Tracker diary 4 · Nolan Keller Fieldhouse · Fieldhouse · 3169.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Fieldhouse Owner | admin@example.com | password | Every book, settings, and users |
| Elena Lind Fieldhouse | manager@raw-material-tracker.test | password | Money, crew, and suppliers |
| Jonas Keller Fieldhouse | staff@raw-material-tracker.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Raw Material Tracker**. The first sample already there is “Raw Material Tracker record 1 · Elena Lind Fieldhouse · Fieldhouse”.
3. The lead checks **Money · Fieldhouse** and marks what was paid.
4. Crew changes go on **Crew · Amsterdam**. Supplier changes go on **Suppliers · Raw Material Tracker**.
5. The day closes with a line on **Diary · Fieldhouse**.
6. Settings is where the owner changes the logo, the Netherlands tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Fieldhouse.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Fieldhouse uses it for the desk assistant: draft a reply, summarize **Diary · Fieldhouse**, or turn a manufacturing note into a customer message in the language of Netherlands.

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

Fieldhouse uses it when a EUR document has to print in the script Amsterdam actually uses. An invoice prefix `FIEL-0158`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Raw Material Tracker stay readable in the local script. A post, a knowledge article, or a record title from **Raw Material Tracker** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Fieldhouse in Amsterdam
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this manufacturing desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Netherlands and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

