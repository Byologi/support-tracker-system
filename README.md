# Support Tracker System

A Laravel application for tracking daily activities and status updates for an applications support team. Designed for clear handovers, accountability, and reporting.

## Features

- Activity intake (title and description)
- Status updates per activity (done or pending) with remarks
- Captures updater identity and timestamp automatically
- Daily handover view showing all activities and updates
- Reporting by custom date range
- Authentication required for access

## Tech Stack

- Laravel
- Blade + Tailwind CSS
- MySQL (or any Laravel-supported database)

## Requirements

- PHP 8.2+
- Composer
- Node.js 18+
- npm
- MySQL or PostgreSQL

## Setup

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Update `.env` with your database credentials.

```bash
php artisan migrate
```

Optional seed data:

```bash
php artisan db:seed
```

## Run Locally

```bash
npm run dev
php artisan serve
```

Visit `http://127.0.0.1:8000`.

## Core Pages

- Dashboard: daily handover view of all activities and updates
- Activities: list and details
- Create Activity: intake form
- Reports: filter by date range

## Notes

- Updates are linked to the authenticated user and timestamped automatically.
- Authentication protects all activity and report views.

## License

MIT
