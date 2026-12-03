# Riverpost

Riverpost's Farm Budget is the agriculture record: a customer, a job, a price, and the person who did the work.

![Dashboard of Riverpost](docs/screenshots/dashboard.svg)

Farm Budget is the agriculture desk Riverpost runs in Colombo, Sri Lanka. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in LKR. Tax is seeded as VAT at 18%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Riverpost
- Admin at `/admin` with a dashboard that counts every book in LKR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `RIVE-0511`
- Three roles: owner, lead, and floor
- Sample rows that name Riverpost and are not the rows of another app
- Chat on the public site
- Sri Lanka profile: LKR, VAT 18%, timezone Asia/Colombo, locale en_LK, address 611 Galle Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Riverpost uses Farm Budget to keep the day's work in Colombo: the main record, the people who pay, the money in LKR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `RIVE-0511`

This copy is seeded for Sri Lanka (LKR, VAT 18%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Riverpost only.

## Books

### Farm Budget

Table `b0511_record`.

- **Budget name** (`budget_name`, string)
- **Period** (`period_label`, string)
- **Actual** (`actual_amt`, decimal)
- **Opened** (`opened_on`, date)
- **Channel** (`channel_name`, string)
- **Location** (`location_name`, string)

Sample rows already loaded:

- Farm Budget record 1 · Amina Rahman Riverpost · Riverpost · 149.00
- Farm Budget record 2 · Yusuf Khan Riverpost · Riverpost · 173.00
- Farm Budget record 3 · Noor Rahman Riverpost · Riverpost · 197.00
- Farm Budget record 4 · Farid Khan Riverpost · Riverpost · 221.00

### Accounts · Farm Budget

Table `b0511_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Credit ok** (`credit_ok`, bool)
- **Handler** (`handler_name`, string)
- **Window start** (`window_start`, datetime)
- **Tax** (`tax_amount`, decimal)

Sample rows already loaded:

- Farm Budget party 1 · Hana Rahman Riverpost · Riverpost · 160.00
- Farm Budget party 2 · Imran Khan Riverpost · Riverpost · 184.00
- Farm Budget party 3 · Sadia Rahman Riverpost · Riverpost · 208.00
- Farm Budget party 4 · Rahim Khan Riverpost · Riverpost · 232.00

### Money · Riverpost

Table `b0511_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Method** (`method_name`, select)
- **Receipt sent** (`receipt_sent`, bool)
- **Late fee** (`late_fee`, decimal)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Farm Budget cash 1 · Lamia Rahman Riverpost · Riverpost · 171.00
- Farm Budget cash 2 · Kabir Khan Riverpost · Riverpost · 195.00
- Farm Budget cash 3 · Nusrat Rahman Riverpost · Riverpost · 219.00
- Farm Budget cash 4 · Tariq Khan Riverpost · Riverpost · 243.00

### Crew · Colombo

Table `b0511_crew`.

- **Person** (`crew_name`, string)
- **Shift** (`shift_name`, select)
- **Hourly rate** (`hourly_rate`, decimal)
- **Phone** (`phone_no`, string)
- **Emergency contact** (`emergency_name`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Farm Budget crew 1 · Amina Rahman Riverpost · Riverpost · 182.00
- Farm Budget crew 2 · Yusuf Khan Riverpost · Riverpost · 206.00
- Farm Budget crew 3 · Noor Rahman Riverpost · Riverpost · 230.00
- Farm Budget crew 4 · Farid Khan Riverpost · Riverpost · 254.00

### Suppliers · Farm Budget

Table `b0511_supply`.

- **Supplier** (`supplier_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Minimum order** (`min_order`, int)
- **Contract until** (`contract_until`, date)
- **Quality ok** (`quality_ok`, bool)

Sample rows already loaded:

- Farm Budget supply 1 · Hana Rahman Riverpost · Riverpost · 193.00
- Farm Budget supply 2 · Imran Khan Riverpost · Riverpost · 217.00
- Farm Budget supply 3 · Sadia Rahman Riverpost · Riverpost · 241.00
- Farm Budget supply 4 · Rahim Khan Riverpost · Riverpost · 265.00

### Diary · Riverpost

Table `b0511_diary`.

- **Entry** (`entry_title`, string)
- **Time** (`happened_at`, datetime)
- **Location** (`location_name`, string)
- **What happened** (`entry_body`, text)
- **File reference** (`attachment_ref`, string)
- **Visible to the team** (`public_flag`, bool)

Sample rows already loaded:

- Farm Budget diary 1 · Lamia Rahman Riverpost · Riverpost · 204.00
- Farm Budget diary 2 · Kabir Khan Riverpost · Riverpost · 228.00
- Farm Budget diary 3 · Nusrat Rahman Riverpost · Riverpost · 252.00
- Farm Budget diary 4 · Tariq Khan Riverpost · Riverpost · 276.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Riverpost Owner | admin@example.com | password | Every book, settings, and users |
| Amina Rahman Riverpost | manager@farm-budget.test | password | Money, crew, and suppliers |
| Yusuf Khan Riverpost | staff@farm-budget.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Farm Budget**. The first sample already there is “Farm Budget record 1 · Amina Rahman Riverpost · Riverpost”.
3. The lead checks **Money · Riverpost** and marks what was paid.
4. Crew changes go on **Crew · Colombo**. Supplier changes go on **Suppliers · Farm Budget**.
5. The day closes with a line on **Diary · Riverpost**.
6. Settings is where the owner changes the logo, the Sri Lanka tax, or the LKR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Riverpost.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Riverpost uses it for the desk assistant: draft a reply, summarize **Diary · Riverpost**, or turn a agriculture note into a customer message in the language of Sri Lanka.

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

Riverpost uses it when a LKR document has to print in the script Colombo actually uses. An invoice prefix `RIVE-0511`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Farm Budget stay readable in the local script. A post, a knowledge article, or a record title from **Farm Budget** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Riverpost in Colombo
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this agriculture desk
- Print a Unicode PDF of a record in LKR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Sri Lanka and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

