# Support Tracker System

Support Tracker is a Laravel application for recording daily activities and updates for an applications support team. It prioritizes clarity during handover, accountability, and queryable history.

## Requirements Covered

- Create activities (example: "Daily SMS count in comparison to SMS count from logs")
- Update each activity with status (done or pending) and a remark
- Capture updater bio details (name + email) and timestamp
- Daily handover view showing all activities updated today
- Reporting by custom date range
- Authentication required before access is granted

## Tech Stack

- Laravel
- Blade + Tailwind CSS
- MySQL

## Prerequisites

- PHP 8.2+
- Composer
- Node.js 18+
- npm
- MySQL 8+

## Local Setup

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Update `.env` with your MySQL credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=support_tracker
DB_USERNAME=your_user
DB_PASSWORD=your_password
```

Run migrations:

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

## Key Screens

- **Dashboard:** Daily handover view of activities updated today (shows updater bio + timestamps)
- **Activities:** List and detail views
- **Create Activity:** Intake form
- **Reports:** Filter updates by date range

## Notes

- Update records are linked to the authenticated user and timestamped automatically.
- All activity and report routes are protected by authentication middleware.

## License

MIT
