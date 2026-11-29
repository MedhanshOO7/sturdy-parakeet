# MarkBase

A simple Markdown renderer and document manager built with PHP, using a
MariaDB/MySQL backend. Write Markdown, preview the rendered HTML, and save,
list, edit, and delete documents — all from the browser.

The whole stack runs in containers, so a new contributor needs only Podman to
get an identical development environment.

---

## Prerequisites

- [Podman](https://podman.io/getting-started/install)
- A Compose provider: `podman compose` (recommended) or `podman-compose`
- `git`

You do **not** need PHP, Composer, or MySQL installed on the host — they run
inside the containers.

---

## Quick start

```bash
git clone <this-repo>
cd php-project
./setup.sh
```

`setup.sh` will:

1. Verify Podman and a Compose provider are available.
2. Create a `.env` from `.env.example` (with `DB_HOST=db` for the container network).
3. Build the app image and start the `app` + `db` containers.
4. Install Composer dependencies into a persistent `vendor` volume.
5. Print the URLs to open.

Then open:

| Page      | URL                                   |
| --------- | ------------------------------------- |
| App       | http://localhost:8080/index.php       |
| Log in    | http://localhost:8080/login.html      |
| Sign up   | http://localhost:8080/signup.html     |

Create an account on the **Sign up** page, then log in. The database schema
(`users`, `documents`) is created automatically the first time the DB container
starts.

### Stopping / resetting

```bash
podman compose down       # stop containers (keeps data)
podman compose down -v    # stop and delete the database + vendor volumes
```

---

## Services

| Service | Image               | Role                                             | Port            |
| ------- | ------------------- | ------------------------------------------------ | --------------- |
| `app`   | built from `Containerfile` | PHP 8.3 + Apache serving the project root | `${APP_PORT:-8080}` → 80 |
| `db`    | `mariadb:11`        | Database, auto-loads `database/schema.sql`       | internal `3306` |

Code is bind-mounted into the `app` container, so edits on the host are
reflected immediately (no rebuild needed). `vendor/` lives in a named volume so
Composer dependencies persist.

---

## Configuration (`.env`)

| Variable         | Default        | Purpose                                  |
| ---------------- | -------------- | ---------------------------------------- |
| `APP_PORT`       | `8080`         | Host port the app is published on.       |
| `DB_HOST`        | `db`           | Database host (service name in Compose). |
| `DB_PORT`        | `3306`         | Database port.                           |
| `DB_NAME`        | `markbase_db`  | Database name.                           |
| `DB_USER`        | `markbase_app` | Application DB user.                     |
| `DB_PASSWORD`    | `change_me`    | Application DB user password.            |
| `DB_ROOT_PASSWORD` | `root`       | MariaDB root password.                   |

`.env` is git-ignored; change values there to customize the stack.

---

## Project structure

```
.
├── api/                 # JSON API endpoints
│   ├── login.php  logout.php  signup.php  render.php  respond.php
│   └── documents/       # save, list, get, update, delete (+ common.php helper)
├── app/                 # Domain / service classes
│   ├── Auth.php  Database.php  document.php  Renderer.php
├── scr/                 # Markdown engine (lexer, parser, HTML generator)
├── css/                 # Stylesheets (base, auth, app, markdown)
├── js/                  # Front-end scripts (app, login, signup)
├── database/schema.sql  # DB schema (auto-loaded on first start)
├── test/                # Standalone PHP test scripts
├── Containerfile        # App container image
├── compose.yaml         # Podman/Compose stack definition
└── setup.sh             # One-command dev bootstrap
```

---

## API endpoints

All endpoints return JSON and require an authenticated session (except
`signup.php` and `login.php`).

| Method | Endpoint                    | Purpose                          |
| ------ | --------------------------- | -------------------------------- |
| POST   | `api/signup.php`            | Create an account                |
| POST   | `api/login.php`             | Log in                           |
| POST   | `api/logout.php`            | Log out                          |
| POST   | `api/render.php`            | Render Markdown → HTML           |
| POST   | `api/documents/save.php`    | Create a document                |
| GET    | `api/documents/list.php`    | List the user's documents        |
| GET    | `api/documents/get.php?id=` | Fetch one document               |
| POST   | `api/documents/update.php`  | Update a document                |
| POST   | `api/documents/delete.php`  | Delete a document                |

---

## CSS class reference

The stylesheets in `css/` are intentionally bare. Use this table to know what
each class targets and **where to add its rules**. "Edit in" points to the file
that should hold the rule; shared classes live in `base.css`.

| Class | Used by | What it styles | Edit in |
| ----- | ------- | -------------- | ------- |
| `app` | index.php | Top-level page wrapper / max width | `app.css` |
| `app-header` | index.php | Page header block | `app.css` |
| `app-title` | all pages | Product title ("MarkBase") | `base.css` |
| `app-description` | index.php | Subtitle under the title | `app.css` |
| `section-title` | index.php | Heading of each section | `app.css` |
| `editor-section` | index.php | Markdown editor card | `app.css` |
| `markdown-form` | index.php | The editor `<form>` layout | `app.css` |
| `input-container` | index.php | Label + field group wrapper | `app.css` |
| `document-title-input` | index.php | Document title text input | `app.css` |
| `markdown-input` | index.php | Markdown `<textarea>` | `app.css` |
| `markdown-file-input` | index.php | File upload input | `app.css` |
| `editor-actions` | index.php | Row of editor buttons | `app.css` |
| `render-button` | index.php | "Render Markdown" button | `app.css` |
| `save-button` | index.php | "Save / Update Document" button | `app.css` |
| `clear-button` | index.php | "Clear" button | `app.css` |
| `editor-status` | index.php | Status line under the editor | `app.css` |
| `preview-section` | index.php | Preview card | `app.css` |
| `preview-header` | index.php | Preview card header | `app.css` |
| `preview-container` | index.php | Wrapper around the preview frame | `app.css` |
| `preview-frame` | index.php | Sandboxed `<iframe>` preview | `app.css` |
| `documents-section` | index.php | Saved-documents card | `app.css` |
| `documents-header` | index.php | Saved-documents header row | `app.css` |
| `new-document-button` | index.php | "New Document" button | `app.css` |
| `documents-list` | index.php | `<ul>` of saved documents | `app.css` |
| `documents-status` | index.php | Status line under the list | `app.css` |
| `document-item` | js/app.js | One saved-document row (`<li>`) | `app.css` |
| `document-title` | js/app.js | Title text inside a row | `app.css` |
| `document-meta` | js/app.js | Filename + date text in a row | `app.css` |
| `document-open-button` | js/app.js | "Open" button in a row | `app.css` |
| `document-delete-button` | js/app.js | "Delete" button in a row | `app.css` |
| `auth-container` | login/signup | Centered auth card | `auth.css` |
| `auth-header` | login/signup | Auth card header | `auth.css` |
| `auth-description` | login/signup | Text under the title | `auth.css` |
| `auth-section` | login/signup | Form section wrapper | `auth.css` |
| `auth-form` | login/signup | The auth `<form>` layout | `auth.css` |
| `form-group` | login/signup | Label + input group | `auth.css` |
| `form-input` | login/signup | Text/email/password inputs | `auth.css` |
| `auth-button` | login/signup | Submit button | `auth.css` |
| `auth-footer` | login/signup | "Don't have an account?" footer | `auth.css` |
| `form-status` | login/signup | Status message line | `base.css` |
| `markdown-body` | output.html | Rendered Markdown container | `markdown.css` |
| `language-php` | output.html | Inline code block language label | `markdown.css` |

> Dynamic classes (`document-item`, `document-title`, `document-meta`,
> `document-open-button`, `document-delete-button`) are created in `js/app.js`
> and styled in `app.css`.

---

## Development workflow

- Edit files on the host — the bind mount updates the container instantly.
- Front-end changes (`css/`, `js/`, `*.html`, `index.php`) need no rebuild;
  just refresh the browser.
- After changing `composer.json`, re-run dependency install:
  `podman compose run --rm app composer install`.
- Run the standalone tests inside the app container:
  `podman compose exec app php test/test_Document.php`.