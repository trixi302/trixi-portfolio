# Trixi P. Ilola — IT 110 Final Project Video Demonstration Script

**Course & Section:** IT 110 (`FGNOW1`) · **Student ID:** `241-02907`  
**Owner Login:** `trixi.ilola@carsu.edu.ph` / `password`  
**Non-Owner Login:** `guest@example.com` / `password`

---

## Part 1 — Feature Implementation (Add Project: Backend to Frontend)

*(Record yourself implementing/walking through **Add Project** end-to-end and testing it in the browser.)*

1. **Open `routes/web.php`:**
   - Show the owner-protected group `Route::middleware(['auth', 'portfolio.owner'])` and the endpoint:
     `Route::post('/admin/projects', [PortfolioItemController::class, 'store'])->name('projects.create');`
   - *Say:* "Here in `routes/web.php`, I created the POST route for adding projects and protected it with both `auth` and my `portfolio.owner` middleware so only the owner can save projects."

2. **Open `app/Http/Requests/PortfolioItemRequest.php`:**
   - Highlight `authorize()` checking `$this->user()?->is_owner` and `rules()` (`title`, `description`, `category`, `tech_stack`, `thumbnail_path`, `project_url`).
   - *Say:* "For server-side validation, `PortfolioItemRequest` verifies that the signed-in user is the owner and requires a project title, category, and description."

3. **Open `app/Http/Controllers/PortfolioItemController.php`:**
   - Highlight `store(PortfolioItemRequest $request)`:
     `Project::create($request->validated());` and redirect back with `'Project saved to your portfolio.'`.
   - *Say:* "In `PortfolioItemController@store`, once validation passes, Laravel inserts the validated fields into the SQLite `projects` table and redirects back with a success message."

4. **Open `resources/js/pages/ManageProjects.vue`:**
   - Point out the `<FormKit type="form" v-model="draft" @submit="saveProject">` and the `saveProject` function calling `router.post(route('projects.create'), fields, ...)`, plus `onError` passing Laravel validation messages into FormKit via `node?.setErrors([], errors)`.
   - *Say:* "On the Vue frontend inside `AppLayout`, I used FormKit to collect the project inputs and Inertia's `router.post` to send them to Laravel while mapping server validation errors back to the form."

5. **Test in Browser (`http://127.0.0.1:8000/admin/projects`):**
   - First click **Add Project** with empty title -> show `"Please provide a project title."` validation message.
   - Then fill in a real project (e.g., *Student Ulam Calculator*, `Web Development`, `HTML, CSS, JavaScript`) -> click **Add Project**.
   - Open `http://127.0.0.1:8000/` and **refresh the page** -> show the new project card appearing on the public portfolio.

---

## Part 2 — System Walkthrough

1. **Public Portfolio (`http://127.0.0.1:8000/`):**
   - Scroll through Profile (`Trixi P. Ilola`), About Me, Skills, My Projects (loaded from SQLite), Education and Experience table, and Contact Form.
2. **Owner Sign-In & Manage Projects:**
   - Click **Owner Sign In** (or visit `/login`), sign in with `trixi.ilola@carsu.edu.ph` / `password`.
   - Click **Manage Projects** in the left sidebar.
   - Demonstrate **Add** (if not yet added), **Edit** (change a title/description and click **Update Project**), and **Delete** (remove the test entry).
   - Switch back to `/` and **refresh** to confirm the database changes reflect on the public portfolio.
3. **Owner Access Check (Quick Demo):**
   - Sign out and try visiting `/admin/projects` -> redirects to `/login`.
   - *(Optional)* Sign in as `guest@example.com` / `password` and visit `/admin/projects` -> shows `403 Forbidden`.
4. **Bonus Module — Contact & Inbox:**
   - On `/`, fill out the **Contact Me** FormKit form and click **Send**.
   - Sign back in as owner, click **Messages Inbox** in the sidebar, show the newly received message, and click **Mark as Read**.
