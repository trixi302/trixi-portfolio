# IT 110 Final Project — Personal Portfolio with an Admin Dashboard

**Student:** Trixi P. Ilola (`241-02907`)  
**Course & Section:** IT 110 — Web Systems and Technologies (`FGNOW1`)  
**Stack:** Laravel 12, Inertia.js, Vue 3, FormKit, Tailwind CSS, SQLite

---

## Implemented Modules

- **Public Portfolio (`/`):** Reuses Trixi's Phase 1 portfolio (`ilola-project`) converted into Vue components (`ShowcaseNav`, `ShowcaseHero`, `ShowcaseAbout`, `ShowcaseSkills`, `ShowcaseProjects`, `ShowcaseEducation`, `ShowcaseContact`, `ShowcaseFooter`), showing saved projects from SQLite on page load.
- **Manage Projects (`/admin/projects`):** Accessible from the starter kit sidebar (`AppSidebar.vue`) and rendered in the right-hand panel. Uses **FormKit** (`ManageProjects.vue`) paired with **Laravel Form Requests** (`PortfolioItemRequest`) to add, edit, and delete projects.
- **Owner Access Control:** Uses starter kit login plus `OwnerAccessMiddleware` (`portfolio.owner`) and `PortfolioItemRequest::authorize()` so signed-out visitors are redirected to `/login` and signed-in non-owners receive `403 Forbidden`.
- **Bonus — Contact & Inbox (`/contact-messages`, `/admin/messages`):** Public visitors can submit messages via the portfolio Contact form; the portfolio owner can read messages, toggle read/unread status, and delete messages from the private sidebar inbox.

---

## Database Setup (SQLite)

Configured in `.env`:

```env
DB_CONNECTION=sqlite
```

Migrations:
- `users` (`is_owner` boolean column)
- `projects` (`title`, `description`, `category`, `tech_stack`, `thumbnail_path`, `project_url`)
- `visitor_messages` (`sender_name`, `sender_email`, `subject`, `body`, `is_read`)

---

## Setup & Run Instructions

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm run build
php artisan serve
```

Then visit `http://127.0.0.1:8000`.

---

## Demo Accounts

Seeded via `DatabaseSeeder`:

- **Portfolio Owner (full CRUD + Inbox):**
  - Email: `trixi.ilola@carsu.edu.ph`
  - Password: `password`
- **Guest / Non-Owner Account (for checking `403 Forbidden`):**
  - Email: `guest@example.com`
  - Password: `password`

---

## Browser Checks Summary

- **Add, edit, and delete a project:** Verified persistence in SQLite and updated cards on `/` after refreshing.
- **Submit invalid project:** Empty title submission displays `"Please provide a project title."` from `PortfolioItemRequest` and saves no record.
- **Owner access check:** Signed-out visitors redirect to `/login`; signed-in non-owners (`guest@example.com`) receive `403 Forbidden`.
- **Responsive layout:** Verified in Playwright browser (`1280x800`) and feature tests (`TrixiPortfolioTest` + starter kit suite: 33 passed, 130 assertions).

---

## Screenshots

### Public Portfolio (`/`)
![Public Portfolio Hero](docs/screenshots/public-portfolio-hero.png)
![Public Portfolio Projects](docs/screenshots/public-portfolio-projects.png)

### Admin Dashboard — Manage Projects (`/admin/projects`)
![Manage Projects](docs/screenshots/manage-projects.png)
