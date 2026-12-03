# Civicline

Document Manager Transport at Civicline is how a Mexico City fleet opens the day: who is booked, what is owed, and what is running low.

![Dashboard of Civicline](docs/screenshots/dashboard.svg)

Document Manager Transport is the transport desk Civicline runs in Mexico City, Mexico. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in MXN. Tax is seeded as IVA at 16%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Civicline
- Admin at `/admin` with a dashboard that counts every book in MXN
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `CIVI-0468`
- Three roles: owner, lead, and floor
- Sample rows that name Civicline and are not the rows of another app
- Chat on the public site
- Mexico profile: MXN, IVA 16%, timezone America/Mexico_City, locale es_MX, address 568 Avenida Reforma
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Civicline uses Document Manager Transport to keep the day's work in Mexico City: the main record, the people who pay, the money in MXN, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, IVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `CIVI-0468`

This copy is seeded for Mexico (MXN, IVA 16%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Civicline only.

## Books

### Document Manager Transport

Table `b0468_record`.

- **Unit** (`unit_code`, string)
- **Plate** (`plate_no`, string)
- **Delivered** (`delivered`, bool)
- **Reference** (`reference_code`, string)
- **Amount** (`money_amount`, decimal)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Document Manager Transport record 1 · Mateo Fernandes Civicline · Civicline · 4132.00
- Document Manager Transport record 2 · Sofia Ibarra Civicline · Civicline · 4156.00
- Document Manager Transport record 3 · Camila Fernandes Civicline · Civicline · 4180.00
- Document Manager Transport record 4 · Andre Ibarra Civicline · Civicline · 4204.00

### Accounts · Document Manager Transport

Table `b0468_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Credit ok** (`credit_ok`, bool)
- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Document Manager Transport party 1 · Lucia Fernandes Civicline · Civicline · 4143.00
- Document Manager Transport party 2 · Diego Ibarra Civicline · Civicline · 4167.00
- Document Manager Transport party 3 · Valentina Fernandes Civicline · Civicline · 4191.00
- Document Manager Transport party 4 · Noah Ibarra Civicline · Civicline · 4215.00

### Money · Civicline

Table `b0468_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Issued** (`issued_on`, date)
- **Paid** (`paid_amount`, decimal)
- **Receipt sent** (`receipt_sent`, bool)
- **Late fee** (`late_fee`, decimal)

Sample rows already loaded:

- Document Manager Transport cash 1 · Isabella Fernandes Civicline · Civicline · 4154.00
- Document Manager Transport cash 2 · Leo Ibarra Civicline · Civicline · 4178.00
- Document Manager Transport cash 3 · Maya Fernandes Civicline · Civicline · 4202.00
- Document Manager Transport cash 4 · Owen Ibarra Civicline · Civicline · 4226.00

### Crew · Mexico City

Table `b0468_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Phone** (`phone_no`, string)
- **Skill** (`skill_name`, string)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Document Manager Transport crew 1 · Mateo Fernandes Civicline · Civicline · 4165.00
- Document Manager Transport crew 2 · Sofia Ibarra Civicline · Civicline · 4189.00
- Document Manager Transport crew 3 · Camila Fernandes Civicline · Civicline · 4213.00
- Document Manager Transport crew 4 · Andre Ibarra Civicline · Civicline · 4237.00

### Suppliers · Document Manager Transport

Table `b0468_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Pack quantity** (`pack_qty`, int)
- **Supplier contact** (`contact_name`, string)
- **Minimum order** (`min_order`, int)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Document Manager Transport supply 1 · Lucia Fernandes Civicline · Civicline · 4176.00
- Document Manager Transport supply 2 · Diego Ibarra Civicline · Civicline · 4200.00
- Document Manager Transport supply 3 · Valentina Fernandes Civicline · Civicline · 4224.00
- Document Manager Transport supply 4 · Noah Ibarra Civicline · Civicline · 4248.00

### Diary · Civicline

Table `b0468_diary`.

- **Entry** (`entry_title`, string)
- **Happened** (`happened_on`, date)
- **Location** (`location_name`, string)
- **Closed** (`closed_flag`, bool)
- **Next step** (`next_step`, string)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Document Manager Transport diary 1 · Isabella Fernandes Civicline · Civicline · 4187.00
- Document Manager Transport diary 2 · Leo Ibarra Civicline · Civicline · 4211.00
- Document Manager Transport diary 3 · Maya Fernandes Civicline · Civicline · 4235.00
- Document Manager Transport diary 4 · Owen Ibarra Civicline · Civicline · 4259.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Civicline Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Fernandes Civicline | manager@document-manager-transport.test | password | Money, crew, and suppliers |
| Sofia Ibarra Civicline | staff@document-manager-transport.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Document Manager Transport**. The first sample already there is “Document Manager Transport record 1 · Mateo Fernandes Civicline · Civicline”.
3. The lead checks **Money · Civicline** and marks what was paid.
4. Crew changes go on **Crew · Mexico City**. Supplier changes go on **Suppliers · Document Manager Transport**.
5. The day closes with a line on **Diary · Civicline**.
6. Settings is where the owner changes the logo, the Mexico tax, or the MXN label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Civicline.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Civicline uses it for the desk assistant: draft a reply, summarize **Diary · Civicline**, or turn a transport note into a customer message in the language of Mexico.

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

Civicline uses it when a MXN document has to print in the script Mexico City actually uses. An invoice prefix `CIVI-0468`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Document Manager Transport stay readable in the local script. A post, a knowledge article, or a record title from **Document Manager Transport** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Civicline in Mexico City
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this transport desk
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

