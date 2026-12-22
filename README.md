# StudyFlow — Student Productivity Platform

**Plan Better. Study Smarter. Achieve More.**

StudyFlow is a complete student productivity web application. Students plan study sessions, track assignments and exams, manage subjects and notes, focus with a Pomodoro timer, review real analytics, and receive in-app reminders.

The project has two separate parts:

| Part | Folder | Technology |
|------|--------|------------|
| REST API backend | `resources/views/backend` | Laravel 12, PHP 8.2, MySQL (MariaDB 10.4), Laravel Sanctum |
| Static frontend | `resources/views/frontend` | HTML5, CSS3, Bootstrap 5, Bootstrap Icons, Vanilla JavaScript, Fetch API, Chart.js |

The frontend pages are served by the main Laravel app (workspace root) through the routes in `routes/web.php` and `app/Http/Controllers/StudyFlowController.php`.

The frontend never uses Blade templates. It talks to the backend only through the REST API.

---

## 1. Features

- **Authentication:** registration, login, logout, forgot password, reset password, profile, change password, profile image upload. Token auth with Laravel Sanctum.
- **Dashboard:** six live statistics cards, daily study goal progress, today's schedule, upcoming assignment deadlines, upcoming exams, weekly study activity chart, assignment completion chart, recent activities. All values come from the database.
- **Study Planner:** create/edit/delete study plans, calendar month view, day / week / today / upcoming / completed views, filter by subject, search, mark as completed, time-conflict detection.
- **Assignments:** CRUD, search, filter by subject/priority/status, sort by deadline, pagination, overdue highlighting, quick status update, optional file attachment (PDF, Word, PowerPoint, TXT, ZIP, JPG, PNG, max 5 MB).
- **Exams:** CRUD, upcoming/past/all views, days-remaining countdown, next-exam countdown card, calendar view, click a day to filter.
- **Subjects:** CRUD with color and code, subject-wise counts and details (assignments, plans, notes), delete protection while records still reference the subject.
- **Notes:** CRUD with a clean editor, search, filter by subject, pin/unpin important notes.
- **Pomodoro Timer:** 25-minute focus, 5-minute short break, 15-minute long break, start / pause / resume / reset. Only completed focus sessions are stored and counted as study time. Today's sessions list with per-session delete.
- **Analytics:** daily, weekly and monthly study hours, assignment completion rate, subject-wise study time, consistency, study streak, productivity trend, priority breakdown. Weekly view, monthly view and custom date range. All from real records.
- **Notifications:** database-backed notifications for upcoming assignment deadlines, overdue assignments, upcoming exams, today's study schedule, and reached daily goals. Unread counter, list, mark as read, mark all as read, delete, clear all. Deleted reminders do not reappear.
- **Settings:** light/dark theme, daily study goal, notification preferences, account info.
- **Design system:** light and dark mode, sidebar navigation with responsive mobile drawer, top navbar, profile dropdown, notification dropdown, loading / empty / error states, toast notifications, reusable buttons, cards, forms, modals, badges, alerts and tables.

---

## 2. Project Structure

```
.
├── app/Http/Controllers/StudyFlowController.php  # Serves StudyFlow pages and assets
├── routes/web.php               # StudyFlow page routes (/ , /login, /dashboard, /assets/...)
├── resources/views/
│   ├── backend/                 # Laravel 12 REST API
│   │   ├── app/
│   │   │   ├── Http/Controllers/Api/ # API controllers
│   │   │   ├── Http/Requests/       # Form Request validation
│   │   │   ├── Http/Resources/      # JSON resources (consistent output)
│   │   │   ├── Models/              # Eloquent models & relationships
│   │   │   ├── Notifications/       # Database + password reset notifications
│   │   │   ├── Services/            # StatsService, NotificationService
│   │   │   └── Traits/ApiResponse.php
│   │   ├── config/cors.php          # CORS for the frontend origin
│   │   ├── database/migrations/     # users, subjects, study_plans, assignments,
│   │   │                            # exams, notes, study_sessions, notifications,
│   │   │                            # dismissed_notifications, sanctum tokens
│   │   ├── database/seeders/        # Demo student + realistic sample data
│   │   ├── routes/api.php           # REST endpoints
│   │   └── tests/Feature/           # PHPUnit feature tests (12 tests)
│   └── frontend/                # Static frontend (served by the main Laravel app)
│       ├── index.php            # Landing page
│       ├── login.php, register.php, forgot-password.php, reset-password.php
│       ├── dashboard.php, planner.php, assignments.php, exams.php,
│       │   subjects.php, notes.php, pomodoro.php, analytics.php,
│       │   notifications.php, profile.php, settings.php
│       └── assets/
│           ├── css/app.css      # StudyFlow design system
│           └── js/              # config, api, ui, validation, charts, auth,
│                                # layout, landing, auth-pages, dashboard,
│                                # planner, assignments, exams, subjects,
│                                # notes, pomodoro, analytics, notifications,
│                                # profile, settings
├── backend-mysql/               # Dedicated MySQL instance used for local dev here
│   ├── data/                    # MariaDB data folder for StudyFlow
│   └── start-mysql.cmd          # Starts the MySQL server on port 3307
└── README.md
```

---

## 3. Technology Stack

**Backend:** Laravel 12 (PHP 8.2), Laravel Sanctum 4, MySQL / MariaDB 10.4, Eloquent ORM, Form Requests, API Resources, database-backed notifications, PHPUnit 11.

**Frontend:** HTML5, CSS3 (custom design tokens + light/dark themes), Bootstrap 5.3, Bootstrap Icons 1.11, Vanilla JavaScript (no framework), Fetch API, Chart.js 4.4. Bootstrap, icons, fonts and Chart.js load from CDN.

---

## 4. Installation

### Prerequisites

- PHP 8.2+ with `pdo_mysql`, `mbstring`, `fileinfo`, `openssl`
- Composer 2
- MySQL 8 or MariaDB 10.4+
- Apache (XAMPP) or `php artisan serve` for the main app that serves the frontend pages

### 4.1 Database setup

Create a database (default name: `studyflow`):

```sql
CREATE DATABASE studyflow CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

**About this workspace:** the pre-installed XAMPP MySQL on port 3306 had corrupt InnoDB files, so StudyFlow uses its own clean MariaDB instance in `backend-mysql/data` on **port 3307**. It uses the same `C:/xampp/mysql/bin/mysqld.exe` binary but its own data folder, and does not touch the existing XAMPP data.

Start it (already running during this session):

```bat
backend-mysql\start-mysql.cmd
```

If you prefer to use your own MySQL on port 3306, skip this step and change `DB_PORT` in `resources/views/backend/.env` to `3306`.

### 4.2 Backend setup

The database is already migrated and seeded in this workspace, and `resources/views/backend/vendor` is installed. To set it up from scratch:

```bash
cd resources/views/backend
composer install
cp .env.example .env          # then set DB_PORT / DB_DATABASE / DB_USERNAME / DB_PASSWORD
php artisan key:generate
php artisan storage:link      # needed for profile images and attachments
php artisan migrate:fresh --seed
```

### 4.3 Environment configuration (`resources/views/backend/.env`)

Key values used by StudyFlow:

```env
APP_NAME=StudyFlow
APP_URL=http://127.0.0.1:8000
APP_DEBUG=true                # false in production; debug also returns the reset link locally

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3307                  # 3306 if you use the standard MySQL server
DB_DATABASE=studyflow
DB_USERNAME=root
DB_PASSWORD=

FILESYSTEM_DISK=public
MAIL_MAILER=log               # reset emails are written to storage/logs/laravel.log

# Frontend origin(s): used for CORS and password reset links
FRONTEND_URL=http://localhost
FRONTEND_URLS=http://localhost,http://127.0.0.1:5500,http://localhost:5500,http://127.0.0.1:5173,http://localhost:5173
```

If the frontend runs on another port, add its origin to `FRONTEND_URLS` and set `FRONTEND_URL`.

### 4.4 Start the backend

```bash
cd resources/views/backend
php artisan serve --host=127.0.0.1 --port=8000
```

API base URL: `http://127.0.0.1:8000/api`

### 4.5 Open the frontend

The StudyFlow pages are served by the main Laravel app (the workspace root, started by `C:/xampp/htdocs/index.php`). The routes in `routes/web.php` map each page to its `.php` file in `resources/views/frontend`, and `/assets/...` to `resources/views/frontend/assets`.

Open **http://localhost/** (Apache must run, and the backend API must run on port 8000).

- Each page works with or without `.php`: `/login` and `/login.php` both open `login.php`. Old `.html` links redirect to the `.php` page.
- `/assets/css/app.css` and `/assets/js/*.js` are served by the same app.
- The old `/contact` page is still available at `http://localhost/contact`.

If you do not use Apache, run `php -S 127.0.0.1:5500 -t resources/views/frontend` from the workspace root and open `http://127.0.0.1:5500/index.php` (this origin is also allowed in `FRONTEND_URLS`).

The frontend expects the API at `http://127.0.0.1:8000/api` (see `resources/views/frontend/assets/js/config.js`). You can override it in the browser console with `localStorage.setItem('sf_api_base', 'http://your-host:8000/api')` and reload.

---

## 5. Demo Account

The seeder creates a demo student with 5 subjects, 12 assignments, 9 study plans, 6 exams, 5 notes and 31 days of study sessions:

| Email | Password |
|-------|----------|
| `demo@studyflow.test` | `password123` |

The login page has a **Fill demo login** button that fills these details.

---

## 6. API Documentation

**Base URL:** `http://127.0.0.1:8000/api`

**Auth:** send `Authorization: Bearer <token>` for every protected route. The token comes from register or login.

**Response format:**

```json
{ "success": true, "message": "Success", "data": { } }
```

Paginated lists also return `meta`: `{ current_page, last_page, per_page, total, from, to }`.

**Errors:** `{ "success": false, "message": "...", "errors": { "field": ["..."] } }` with status codes `401` unauthenticated, `403` forbidden, `404` not found / not owned, `422` validation, `429` rate limited.

### Authentication (throttle: 10 requests / minute / IP)

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/register` | Create account. Body: `name`, `email`, `password`, `password_confirmation` |
| POST | `/login` | Login. Body: `email`, `password`. Returns `user` + `token` |
| POST | `/forgot-password` | Sends reset link. Body: `email`. In debug mode returns `reset_url` and `token` |
| POST | `/reset-password` | Body: `token`, `email`, `password`, `password_confirmation`. Revokes old tokens |

### Profile & settings (auth)

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/user` | Current user + preferences |
| POST | `/logout` | Revoke current token |
| PUT | `/profile` | Update `name`, `email` |
| POST | `/profile/avatar` | Upload `avatar` (JPG/PNG/WEBP, max 2 MB, multipart) |
| DELETE | `/profile/avatar` | Remove profile image |
| PUT | `/profile/password` | Body: `current_password`, `password`, `password_confirmation` |
| PUT | `/settings` | Update `theme` (`light`/`dark`), `daily_study_goal_minutes` (5–720), `notification_preferences` |

### Dashboard & analytics (auth)

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/dashboard` | Stats, today's schedule, upcoming deadlines, overdue list, upcoming exams, weekly activity, assignment breakdown, recent activities |
| GET | `/analytics` | Query: `period=week\|month` + `date=YYYY-MM-DD`, or `from=YYYY-MM-DD&to=YYYY-MM-DD`. Returns summary, daily trend, subject time, status & priority breakdown |

### Subjects (auth)

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/subjects` | List with counts. Query: `search` |
| POST | `/subjects` | Body: `name`, `code`, `description`, `color` (`#RRGGBB`). Code is unique per student |
| GET | `/subjects/{id}` | Details + assignments, study plans, notes |
| PUT | `/subjects/{id}` | Update |
| DELETE | `/subjects/{id}` | Delete; returns `422` if records still reference the subject |

### Study plans (auth)

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/study-plans` | Query: `date`, `from`, `to`, `subject_id`, `completed`, `view=today\|upcoming\|completed`, `search`, `page`, `per_page` |
| POST | `/study-plans` | Body: `title`, `subject_id`, `study_date`, `start_time`, `end_time`, `description`. Overlapping times return `422` |
| GET | `/study-plans/{id}` | Details |
| PUT | `/study-plans/{id}` | Update (validates conflicts, ignores itself) |
| PATCH | `/study-plans/{id}/complete` | Toggle or set `is_completed` |
| DELETE | `/study-plans/{id}` | Delete |

### Assignments (auth)

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/assignments` | Query: `search`, `subject_id`, `priority`, `status`, `overdue=1`, `sort=due_date_asc\|due_date_desc\|priority\|created_at_desc\|title_asc`, `page`, `per_page` |
| POST | `/assignments` | Body: `title`, `subject_id`, `description`, `due_date`, `priority`, `status`, optional `attachment` (multipart) |
| GET | `/assignments/{id}` | Details, `is_overdue`, attachment URL |
| PUT | `/assignments/{id}` | Update (use `POST` + `_method=PUT` when sending a file) |
| PATCH | `/assignments/{id}/status` | Body: `status=pending\|in_progress\|completed` |
| DELETE | `/assignments/{id}` | Delete + remove attachment |

### Exams (auth)

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/exams` | Query: `scope=upcoming\|past\|all`, `subject_id`, `month=YYYY-MM`, `from`, `to`, `search` |
| POST | `/exams` | Body: `title`, `subject_id`, `exam_date`, `exam_time`, `location`, `description` |
| GET | `/exams/{id}` | Details with `days_remaining`, `is_upcoming` |
| PUT | `/exams/{id}` | Update |
| DELETE | `/exams/{id}` | Delete |

### Notes (auth)

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/notes` | Query: `search`, `subject_id`, `pinned=1`, `page`, `per_page` |
| POST | `/notes` | Body: `title`, `subject_id`, `content`, `is_pinned` |
| GET | `/notes/{id}` | Details |
| PUT | `/notes/{id}` | Update |
| PATCH | `/notes/{id}/pin` | Toggle pin |
| DELETE | `/notes/{id}` | Delete |

### Study sessions (auth)

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/study-sessions` | Query: `from`, `to`, `subject_id`, `session_type`. Returns `summary` (today/week/month minutes, streak) |
| POST | `/study-sessions` | Body: `subject_id`, `duration_minutes`, `started_at`, `ended_at`, `session_type=focus\|short_break\|long_break`, `completed` |
| GET | `/study-sessions/{id}` | Details |
| DELETE | `/study-sessions/{id}` | Delete |

Only sessions with `completed=true` and `session_type=focus` count as study time in statistics and analytics.

### Notifications (auth)

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/notifications` | Query: `filter=unread`, `page`, `per_page`. Also generates due reminders (deduplicated) |
| GET | `/notifications/unread-count` | `{ unread_count }` |
| POST | `/notifications/read-all` | Mark all as read |
| POST | `/notifications/{id}/read` | Mark one as read |
| DELETE | `/notifications/{id}` | Delete one (will not be generated again) |
| DELETE | `/notifications/clear` | Delete all (will not be generated again) |

---

## 7. Database Design

| Table | Key columns | Relations |
|-------|-------------|-----------|
| `users` | name, email (unique), password, avatar_path, theme, daily_study_goal_minutes, notification_preferences (JSON) | hasMany subjects, study_plans, assignments, exams, notes, study_sessions |
| `subjects` | user_id, name, code, description, color; unique(user_id, code) | belongsTo user; hasMany assignments, study_plans, exams, notes, study_sessions |
| `study_plans` | user_id, subject_id (nullable), title, description, study_date, start_time, end_time, is_completed, completed_at | belongsTo user, subject |
| `assignments` | user_id, subject_id (nullable), title, description, due_date, priority, status, completed_at, attachment_path, attachment_name | belongsTo user, subject |
| `exams` | user_id, subject_id (nullable), title, exam_date, exam_time, location, description | belongsTo user, subject |
| `notes` | user_id, subject_id (nullable), title, content, is_pinned | belongsTo user, subject |
| `study_sessions` | user_id, subject_id (nullable), started_at, ended_at, duration_minutes, session_type, completed | belongsTo user, subject |
| `notifications` | id (uuid), type, notifiable (morphs), data (JSON), read_at | belongsTo user (morph) |
| `dismissed_notifications` | user_id, notification_key; unique(user_id, notification_key) | remembers deleted reminders |
| `personal_access_tokens` | Sanctum tokens | belongsTo user |

Foreign keys use `cascadeOnDelete()` for `user_id` and `nullOnDelete()` for `subject_id`. Multi-step operations (registration, file replacement, profile changes) use database transactions.

---

## 8. Security

- Passwords are hashed with bcrypt. Tokens are managed by Laravel Sanctum and revoked on logout and password reset.
- Every record is scoped by `user_id`. Accessing another student's record returns `404` (ownership check in `Controller::owned()`).
- All input is validated by Form Requests on the server; the frontend also validates forms for quick feedback.
- Mass assignment is limited by `$fillable` on every model.
- Eloquent bindings protect against SQL injection.
- File uploads check MIME type, extension and size (2 MB images, 5 MB attachments) and are stored on the `public` disk with random names.
- CORS allows only the origins listed in `FRONTEND_URLS`.
- Rate limiting: 10 requests/minute/IP on auth endpoints, 180 requests/minute/user on the API.
- Errors are returned as JSON with safe messages; passwords and tokens are never returned in API responses (except the token right after login/register).
- Password reset links are only included in the API response when `APP_DEBUG=true` (local development). In production they are only emailed.

---

## 9. Tests

Backend feature tests cover authentication, profile, password reset, subject CRUD + delete protection, planner conflicts, assignment CRUD/filters, exams/notes, ownership isolation, study session counting (incomplete and break sessions are not counted), dashboard/analytics values, and notifications.

```bash
cd resources/views/backend
php artisan test
```

Result in this workspace: **12 tests passed (222 assertions)**, using in-memory SQLite (see `phpunit.xml`).

---

## 10. Troubleshooting

- **"Cannot reach the server"** — make sure the backend runs on `http://127.0.0.1:8000` and the frontend is opened from an origin listed in `FRONTEND_URLS` (default `http://localhost`).
- **CORS error** — add the frontend origin to `FRONTEND_URLS` in `resources/views/backend/.env`, then run `php artisan config:clear`.
- **"Too Many Attempts"** — the auth endpoints allow 10 requests per minute per IP. Wait one minute.
- **Images or attachments return 404** — run `php artisan storage:link` in `resources/views/backend`.
- **Password reset email** — with `MAIL_MAILER=log` the email is written to `resources/views/backend/storage/logs/laravel.log`. In debug mode the forgot-password page also shows a direct reset link.
- **MySQL on port 3307 not running** — run `backend-mysql\start-mysql.cmd`, and check `backend-mysql/mysqld.log`.
- **Frontend charts missing** — Chart.js loads from `cdn.jsdelivr.net`; check internet access or self-host the file.

---

## 11. Notes on the Workspace

- StudyFlow lives in `resources/views/backend` (Laravel API), `resources/views/frontend` (pages and assets) and `backend-mysql` (local database). The old project's Blade views (`resources/views/frontend/*.blade.php`, `resources/views/backend/*.blade.php`) are kept next to them.
- `routes/web.php` and `app/Http/Controllers/StudyFlowController.php` serve the StudyFlow pages through the main app.
- `resources/views/backend/public/storage` is linked to `resources/views/backend/storage/app/public`.
- Nothing in the frontend contains secrets; the API base URL and public endpoints are the only configuration.
