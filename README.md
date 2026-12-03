# Silverroom

Staff Performance Education at Silverroom is how a Kathmandu campus opens the day: who is booked, what is owed, and what is running low.

![Dashboard of Silverroom](docs/screenshots/dashboard.svg)

Staff Performance Education is the education desk Silverroom runs in Kathmandu, Nepal. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in NPR. Tax is seeded as VAT at 13%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Silverroom
- Admin at `/admin` with a dashboard that counts every book in NPR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `SILV-0372`
- Three roles: owner, lead, and floor
- Sample rows that name Silverroom and are not the rows of another app
- Chat on the public site
- Nepal profile: NPR, VAT 13%, timezone Asia/Kathmandu, locale ne_NP, address 472 Durbar Marg
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Silverroom uses Staff Performance Education to keep the day's work in Kathmandu: the main record, the people who pay, the money in NPR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `SILV-0372`

This copy is seeded for Nepal (NPR, VAT 13%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Silverroom only.

## Books

### Staff Performance Education

Table `b0372_record`.

- **Learner code** (`student_code`, string)
- **Course** (`course_name`, string)
- **Session date** (`session_on`, date)
- **Class note** (`class_note`, text)
- **Reference** (`reference_code`, string)
- **Due** (`due_on`, date)

Sample rows already loaded:

- Staff Performance Education record 1 · Amina Hossain Silverroom · Silverroom · 2308.00
- Staff Performance Education record 2 · Yusuf Sultana Silverroom · Silverroom · 2332.00
- Staff Performance Education record 3 · Noor Hossain Silverroom · Silverroom · 2356.00
- Staff Performance Education record 4 · Farid Sultana Silverroom · Silverroom · 2380.00

### Accounts · Staff Performance Education

Table `b0372_party`.

- **Learner** (`learner_name`, string)
- **Guardian** (`guardian_name`, string)
- **Attendance** (`attendance_pct`, int)
- **Active** (`active_student`, bool)
- **Phone** (`phone_no`, string)
- **Open balance** (`open_balance`, decimal)

Sample rows already loaded:

- Staff Performance Education party 1 · Hana Hossain Silverroom · Silverroom · 2319.00
- Staff Performance Education party 2 · Imran Sultana Silverroom · Silverroom · 2343.00
- Staff Performance Education party 3 · Sadia Hossain Silverroom · Silverroom · 2367.00
- Staff Performance Education party 4 · Rahim Sultana Silverroom · Silverroom · 2391.00

### Money · Silverroom

Table `b0372_cash`.

- **Currency** (`currency_code`, string)
- **Late fee** (`late_fee`, decimal)
- **Approved** (`approved_flag`, bool)
- **Due** (`due_on`, date)
- **Net** (`net_amount`, decimal)
- **Money state** (`money_state`, select)

Sample rows already loaded:

- Staff Performance Education cash 1 · Lamia Hossain Silverroom · Silverroom · 2330.00
- Staff Performance Education cash 2 · Kabir Sultana Silverroom · Silverroom · 2354.00
- Staff Performance Education cash 3 · Nusrat Hossain Silverroom · Silverroom · 2378.00
- Staff Performance Education cash 4 · Tariq Sultana Silverroom · Silverroom · 2402.00

### Crew · Kathmandu

Table `b0372_crew`.

- **Language** (`language_name`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Hired** (`hired_on`, date)
- **Hours this week** (`hours_week`, int)
- **Overtime ok** (`overtime_ok`, bool)
- **Crew note** (`crew_note`, text)

Sample rows already loaded:

- Staff Performance Education crew 1 · Amina Hossain Silverroom · Silverroom · 2341.00
- Staff Performance Education crew 2 · Yusuf Sultana Silverroom · Silverroom · 2365.00
- Staff Performance Education crew 3 · Noor Hossain Silverroom · Silverroom · 2389.00
- Staff Performance Education crew 4 · Farid Sultana Silverroom · Silverroom · 2413.00

### Suppliers · Staff Performance Education

Table `b0372_supply`.

- **Ships from** (`warehouse_name`, string)
- **Supply note** (`supply_note`, text)
- **Tax number** (`tax_number`, string)
- **Currency** (`currency_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Lead days** (`lead_days`, int)

Sample rows already loaded:

- Staff Performance Education supply 1 · Hana Hossain Silverroom · Silverroom · 2352.00
- Staff Performance Education supply 2 · Imran Sultana Silverroom · Silverroom · 2376.00
- Staff Performance Education supply 3 · Sadia Hossain Silverroom · Silverroom · 2400.00
- Staff Performance Education supply 4 · Rahim Sultana Silverroom · Silverroom · 2424.00

### Diary · Silverroom

Table `b0372_diary`.

- **Owner** (`owner_name`, string)
- **What happened** (`entry_body`, text)
- **Severity** (`severity`, select)
- **Witness** (`witness_name`, string)
- **File reference** (`attachment_ref`, string)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Staff Performance Education diary 1 · Lamia Hossain Silverroom · Silverroom · 2363.00
- Staff Performance Education diary 2 · Kabir Sultana Silverroom · Silverroom · 2387.00
- Staff Performance Education diary 3 · Nusrat Hossain Silverroom · Silverroom · 2411.00
- Staff Performance Education diary 4 · Tariq Sultana Silverroom · Silverroom · 2435.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Silverroom Owner | admin@example.com | password | Every book, settings, and users |
| Amina Hossain Silverroom | manager@staff-performance-education.test | password | Money, crew, and suppliers |
| Yusuf Sultana Silverroom | staff@staff-performance-education.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Staff Performance Education**. The first sample already there is “Staff Performance Education record 1 · Amina Hossain Silverroom · Silverroom”.
3. The lead checks **Money · Silverroom** and marks what was paid.
4. Crew changes go on **Crew · Kathmandu**. Supplier changes go on **Suppliers · Staff Performance Education**.
5. The day closes with a line on **Diary · Silverroom**.
6. Settings is where the owner changes the logo, the Nepal tax, or the NPR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Silverroom.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Silverroom uses it for the desk assistant: draft a reply, summarize **Diary · Silverroom**, or turn a education note into a customer message in the language of Nepal.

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

Silverroom uses it when a NPR document has to print in the script Kathmandu actually uses. An invoice prefix `SILV-0372`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Staff Performance Education stay readable in the local script. A post, a knowledge article, or a record title from **Staff Performance Education** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Silverroom in Kathmandu
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this education desk
- Print a Unicode PDF of a record in NPR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Nepal and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

