# Hassan Academic Portal — College Website & Registration System

A multi-page college website and student registration portal featuring custom **3D architectural background imagery**, **interactive linked campus images**, **client-side HTML5/CSS3/JS/jQuery validation**, and **PHP backend processing with persistent storage**.

## Technologies Used
- **HTML5** — Semantic multi-page layout and accessible forms
- **CSS3** — 3D perspective stage, glassmorphic cards, responsive grid, print receipt styles
- **JavaScript & jQuery (bundled locally at `assets/js/jquery-3.7.1.min.js`)** — 3D parallax background, tilt hover cards, lightbox zoom, live search/filters, dynamic course dropdown, real-time validation, progress bar, AJAX submission, record details modal
- **PHP 8+** — Server-side validation, CSRF protection, unique Registration ID generation (`HGI-YYYY-XXXXXX`), backend database storage (**SQLite via PDO** with automatic **JSON file fallback**), CSV export, and contact inquiry storage

## Separate Pages
| File | Purpose |
| --- | --- |
| `index.php` | Home page with 3D campus background, stacked linked campus showcase, stats, and registration overview |
| `campuses.php` | Linked campuses gallery with jQuery category filters and photo lightbox zoom |
| `campus-detail.php?id=gec\|hims\|gdc` | Dedicated individual webpage for each linked campus image (GEC Hassan, HIMS Hassan, GDC Hassan) |
| `courses.php` | Searchable & filterable catalog of programs linking directly to pre-filled registration |
| `register.php` | Full student registration form with live progress bar, JS/jQuery validation, dynamic courses, and AJAX submission |
| `process_registration.php` | PHP backend endpoint that validates, sanitizes, and stores registrations in backend storage |
| `confirmation.php` | Official printable confirmation receipt displaying `"Registration Successful! Your details have been submitted successfully."` |
| `records.php` | Backend stored records dashboard with KPIs, search/filter, view modal, delete action, and CSV export |
| `export_csv.php` | Downloads all stored backend registrations as a CSV file |
| `delete_record.php` | CSRF-protected PHP endpoint to remove a record from backend storage |
| `about.php` & `process_contact.php` | About page and backend-stored admissions inquiry form |

## Images Included (`assets/images/`)
- `gec-hassan.jpg` — Government Engineering College, Hassan (linked)
- `hims-hassan.jpg` — Hassan Institute of Medical Sciences, Hassan (linked)
- `gdc-hassan.jpg` — Government Science & Degree College, Hassan (linked)
- `bg-3d-campus.jpg` — 3D architectural twilight campus background
- `bg-3d-portal.jpg` — 3D glass ribbon & arches registration portal background

## How to Run Locally

### Option 1: Built-in PHP Server
1. Install PHP 8+ (or ensure `php` is in your PATH).
2. Double-click **`start-server.bat`** (or run `php -S localhost:8000` in this folder).
3. Open **http://localhost:8000** in your browser.

### Option 2: XAMPP / WAMP / Laragon
1. Copy this folder into `C:\xampp\htdocs\application`.
2. Start **Apache** in the XAMPP Control Panel.
3. Open **http://localhost/application** in your browser.

> **Backend Storage:** Data is automatically saved in `data/college_portal.sqlite` (SQLite via PHP PDO). If `pdo_sqlite` is not enabled in your PHP installation, it seamlessly persists to `data/registrations.json` and `data/inquiries.json`. A MySQL-compatible `schema.sql` is also included if you wish to inspect or import the schema into phpMyAdmin.
