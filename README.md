# Warraq (ورّاق) — a book of quotes

**Live:** https://warraq.alwaysdata.net/

Warraq is a web application for collecting and sharing quotes, presented as a book: readers turn its pages, browse chapters by mood, save quotes to a private shelf, and publish their own. It was built as the final project of the **Qimma camp (Programming & Development track), Tuwaiq Club at Umm Al-Qura University**, October 2026, and was graded 100/100.

<p align="center">
  <img src="docs/screenshots/cover.png" alt="The closed book on the library desk" width="49%">
  <img src="docs/screenshots/open-book.png" alt="The open book with its chapters and a quote page" width="49%">
</p>
<p align="center">
  <img src="docs/screenshots/my-collection.png" alt="My collection: the reader's private shelf of saved quotes" width="80%">
</p>

## Features

- **The book is public.** Anyone can read every quote, browse the chapters, and read page by page without an account.
- **Chapters by mood.** Each quote belongs to one of five moods: Motivation, Calm, Sadness, Love, Wisdom.
- **Pick one for me.** A random page from the book, or from the selected chapter.
- **Accounts.** Sign up, log in, log out; all data changes require a login and a CSRF-protected request.
- **Share your own quotes.** Create, edit, and delete your quotes, each with a mood; find your quotes in the "My quotes" chapter.
- **Inspired me.** Mark a quote that inspired you; the week's most-marked quotes appear in "Top quotes this week".
- **My collection.** Save any quote to a private shelf and read it later.
- **Day and night.** A light and a dark reading theme, and a layout that works on mobile.

## Tech stack

- **Backend:** PHP 8.3, Laravel 13, Blade templates, Laravel session authentication
- **Frontend:** Tailwind CSS 4, Vite, vanilla JavaScript for the page-turning book
- **Database:** SQLite in development (any database supported by Laravel in production)
- **Data model:** `users`, `quotes` (with `mood`), `inspirations`, `saved_quotes` — see the ERD below

## Documentation

- [Software Requirements Specification (PDF)](docs/Warraq-SRS.pdf) — problem, scope, users, functional and non-functional requirements, user stories with acceptance criteria
- [Entity-Relationship Diagram (PDF)](docs/Warraq-ERD.pdf) · [SVG](docs/diagrams/erd.svg)
- [Use case diagram (SVG)](docs/diagrams/use-case-diagram.svg)
- [More screenshots](docs/screenshots/)

## Running locally

Requirements: PHP 8.3+, Composer, Node.js 20+.

```bash
git clone https://github.com/SaraAlthrewi/warraq.git
cd warraq
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite      # on Windows: type nul > database\database.sqlite
php artisan migrate --seed          # seeds demo readers and quotes (demo password: "password")
npm install
npm run build                       # or `npm run dev` while developing
php artisan serve                   # http://localhost:8000
```

## Author

**Sara Hasan Altherwi** — Software Engineering, Umm Al-Qura University
[LinkedIn](https://www.linkedin.com/in/sara-altherwi-ba836935a/)
