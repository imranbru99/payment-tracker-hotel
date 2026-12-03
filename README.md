# Summitmill

For hospitality in Mexico City, Summitmill uses Payment Tracker Hotel instead of a notebook, a spreadsheet, and a separate till.

![Dashboard of Summitmill](docs/screenshots/dashboard.svg)

Payment Tracker Hotel is the hospitality desk Summitmill runs in Mexico City, Mexico. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in MXN. Tax is seeded as IVA at 16%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Summitmill
- Admin at `/admin` with a dashboard that counts every book in MXN
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `SUMM-0560`
- Three roles: owner, lead, and floor
- Sample rows that name Summitmill and are not the rows of another app
- Chat on the public site
- Mexico profile: MXN, IVA 16%, timezone America/Mexico_City, locale es_MX, address 660 Avenida Reforma
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Summitmill uses Payment Tracker Hotel to keep the day's work in Mexico City: the main record, the people who pay, the money in MXN, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, IVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `SUMM-0560`

This copy is seeded for Mexico (MXN, IVA 16%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Summitmill only.

## Books

### Payment Tracker Hotel

Table `b0560_record`.

- **Folio** (`folio_no`, string)
- **Room** (`room_code`, string)
- **Checked in** (`checked_in`, bool)
- **Opened** (`opened_on`, date)
- **Handler** (`handler_name`, string)
- **Balance** (`balance_due`, decimal)

Sample rows already loaded:

- Payment Tracker Hotel record 1 · Mateo Cunha Summitmill · Summitmill · 1080.00
- Payment Tracker Hotel record 2 · Sofia Duarte Summitmill · Summitmill · 1104.00
- Payment Tracker Hotel record 3 · Camila Cunha Summitmill · Summitmill · 1128.00
- Payment Tracker Hotel record 4 · Andre Duarte Summitmill · Summitmill · 1152.00

### Accounts · Payment Tracker Hotel

Table `b0560_party`.

- **Guest** (`guest_name`, string)
- **Folio** (`folio_no`, string)
- **Nights** (`nights`, int)
- **Opened** (`opened_on`, date)
- **Channel** (`channel_name`, string)
- **Handler** (`handler_name`, string)

Sample rows already loaded:

- Payment Tracker Hotel party 1 · Lucia Cunha Summitmill · Summitmill · 1091.00
- Payment Tracker Hotel party 2 · Diego Duarte Summitmill · Summitmill · 1115.00
- Payment Tracker Hotel party 3 · Valentina Cunha Summitmill · Summitmill · 1139.00
- Payment Tracker Hotel party 4 · Noah Duarte Summitmill · Summitmill · 1163.00

### Money · Summitmill

Table `b0560_cash`.

- **Money record** (`money_title`, string)
- **Due** (`due_on`, date)
- **Net** (`net_amount`, decimal)
- **Tax** (`tax_amount`, decimal)
- **Currency** (`currency_code`, string)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Payment Tracker Hotel cash 1 · Isabella Cunha Summitmill · Summitmill · 1102.00
- Payment Tracker Hotel cash 2 · Leo Duarte Summitmill · Summitmill · 1126.00
- Payment Tracker Hotel cash 3 · Maya Cunha Summitmill · Summitmill · 1150.00
- Payment Tracker Hotel cash 4 · Owen Duarte Summitmill · Summitmill · 1174.00

### Crew · Mexico City

Table `b0560_crew`.

- **Person** (`crew_name`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Hired** (`hired_on`, date)
- **Hours this week** (`hours_week`, int)
- **Active** (`active_crew`, bool)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Payment Tracker Hotel crew 1 · Mateo Cunha Summitmill · Summitmill · 1113.00
- Payment Tracker Hotel crew 2 · Sofia Duarte Summitmill · Summitmill · 1137.00
- Payment Tracker Hotel crew 3 · Camila Cunha Summitmill · Summitmill · 1161.00
- Payment Tracker Hotel crew 4 · Andre Duarte Summitmill · Summitmill · 1185.00

### Suppliers · Payment Tracker Hotel

Table `b0560_supply`.

- **Supplier** (`supplier_name`, string)
- **Pack quantity** (`pack_qty`, int)
- **Next delivery** (`next_delivery`, date)
- **Preferred** (`preferred`, bool)
- **Quality ok** (`quality_ok`, bool)
- **Ships from** (`warehouse_name`, string)

Sample rows already loaded:

- Payment Tracker Hotel supply 1 · Lucia Cunha Summitmill · Summitmill · 1124.00
- Payment Tracker Hotel supply 2 · Diego Duarte Summitmill · Summitmill · 1148.00
- Payment Tracker Hotel supply 3 · Valentina Cunha Summitmill · Summitmill · 1172.00
- Payment Tracker Hotel supply 4 · Noah Duarte Summitmill · Summitmill · 1196.00

### Diary · Summitmill

Table `b0560_diary`.

- **Entry** (`entry_title`, string)
- **Owner** (`owner_name`, string)
- **Severity** (`severity`, select)
- **Witness** (`witness_name`, string)
- **Cost impact** (`cost_impact`, decimal)
- **Visible to the team** (`public_flag`, bool)

Sample rows already loaded:

- Payment Tracker Hotel diary 1 · Isabella Cunha Summitmill · Summitmill · 1135.00
- Payment Tracker Hotel diary 2 · Leo Duarte Summitmill · Summitmill · 1159.00
- Payment Tracker Hotel diary 3 · Maya Cunha Summitmill · Summitmill · 1183.00
- Payment Tracker Hotel diary 4 · Owen Duarte Summitmill · Summitmill · 1207.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Summitmill Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Cunha Summitmill | manager@payment-tracker-hotel.test | password | Money, crew, and suppliers |
| Sofia Duarte Summitmill | staff@payment-tracker-hotel.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Payment Tracker Hotel**. The first sample already there is “Payment Tracker Hotel record 1 · Mateo Cunha Summitmill · Summitmill”.
3. The lead checks **Money · Summitmill** and marks what was paid.
4. Crew changes go on **Crew · Mexico City**. Supplier changes go on **Suppliers · Payment Tracker Hotel**.
5. The day closes with a line on **Diary · Summitmill**.
6. Settings is where the owner changes the logo, the Mexico tax, or the MXN label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Summitmill.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Summitmill uses it for the desk assistant: draft a reply, summarize **Diary · Summitmill**, or turn a hospitality note into a customer message in the language of Mexico.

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

Summitmill uses it when a MXN document has to print in the script Mexico City actually uses. An invoice prefix `SUMM-0560`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Payment Tracker Hotel stay readable in the local script. A post, a knowledge article, or a record title from **Payment Tracker Hotel** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Summitmill in Mexico City
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this hospitality desk
- Print a Unicode PDF of a record in MXN
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Mexico and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

