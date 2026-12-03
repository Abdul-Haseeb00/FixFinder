<div align="center">

# 🔧 FixFinder

### *Join the Crew, Build the Future Together!*

A TaskRabbit-style **local services marketplace** for Islamabad, Pakistan.<br>
Customers post a task. Skilled "Taskers" sign up, log in and browse the jobs.

[**Overview**](#-overview) · [**Features**](#-features) · [**Flow**](#-user-flow) · [**Structure**](#-project-structure) · [**Database**](#-database) · [**Setup**](#-quick-start) · [**Issues**](#-known-issues--roadmap)

</div>

---

## 📌 Overview

| | |
|---|---|
| **Type** | Multi-page PHP + MySQL web app (no framework, no build step) |
| **Market** | Islamabad, Pakistan. Prices are shown in **PKR** |
| **Audience** | 🧑 Customers who need help · 🛠️ Taskers who offer services |
| **Pages** | Landing · Sign Up · Log In · Become a Tasker · Find a Tasker · Task List |
| **Look** | Poppins font, deep-purple brand colour `#260363`, card-based layout |

> 💡 **In one line:** a customer fills a "Find a Tasker" form, the request lands in the `TaskList` table, and a logged-in tasker sees it in a task board.

---

## ✨ Features

<table>
<tr>
<td width="50%" valign="top">

### 🏠 Landing page
- Hero section with two calls to action
- **8 popular project cards** (all *"Starting at PKR 500"*)
- **8 category tiles**: Moving, Mounting, Cleaning, Assembly, Outdoor Help, Home Repairs, Painting, Trending
- "Satisfaction guaranteed" trust cards

### 🔐 Authentication
- Sign-up with **live JS validation** (email, 8+ char password, match check)
- Passwords hashed with `password_hash()`
- Login with **prepared statements** and `password_verify()`
- PHP session (`loggedin`, `id`, `email`)

</td>
<td width="50%" valign="top">

### 🛠️ Become a Tasker
- Name, email, password, area, category
- 9 categories: Moving, Painting, Cleaning, Mounting TV, Electrician, Plumbing, Gardening, Car Washing, Furniture Assembly
- Flat rate shown: **PKR 1200 / day**

### 📝 Find a Tasker
- Customer submits city, address, task detail, task type and duration (1h / 2h / half-day / full-day)
- Saved to the `TaskList` table

### 📋 Task board
- Session-protected table of all posted tasks
- Output escaped with `htmlspecialchars()`

</td>
</tr>
</table>

---

## 🧭 User Flow

```mermaid
flowchart TD
    A([🏠 Landing Page<br/>Landing_Page/index.php]) --> B[🔎 Find a Tasker<br/>FindTasker.php]
    A --> C[🛠️ Become a Tasker<br/>Tasker_Signup.php]
    A --> D[🔑 Sign up / Log in<br/>Login.php]

    B -->|POST: city, address, detail, type, duration| T[(TaskList table)]
    C -->|POST: name, email, password, area, category| K[(taskers table)]
    C -->|redirect| D
    D -->|no account| S[SignUP.php]
    S -->|POST| U[(users table)]
    S -->|redirect| D
    D -->|checks| K
    D -->|password_verify OK| L[📋 TaskList.php]
    T -.->|SELECT| L

    style A fill:#260363,color:#fff
    style L fill:#260363,color:#fff
    style T fill:#e8def8,color:#000
    style K fill:#e8def8,color:#000
    style U fill:#e8def8,color:#000
```

---

## 🗂️ Project Structure

<details open>
<summary><b>📁 Click to expand / collapse the file tree</b></summary>

```
FixFinder/
├── 🏠 Landing_Page/
│   ├── index.php            # Home: hero, projects, categories, guarantees
│   └── style.css
├── 🔑 Login/
│   ├── Login.php            # Tasker login (sessions, prepared statement)
│   └── style.css
├── ✍️ SignUp/
│   ├── SignUP.php           # Creates `users` table + registers user
│   ├── SignUP.js            # Live validation feedback
│   └── style.css
├── 🛠️ BecomeTasker/
│   ├── Tasker_Signup.php    # Registers a tasker into `taskers`
│   └── style.css
├── 🔎 FindTasker/
│   ├── FindTasker.php       # Creates `TaskList` table + posts a task
│   └── style.css
├── 📋 Tasks/
│   └── TaskList.php         # Auth-protected task board (inline CSS)
├── 🔌 DB_Connection/
│   └── db.php               # mysqli connection (localhost / root / fixfinder)
└── 🖼️ images/               # 30 PNG/JPG assets (categories, icons, hero)
```

</details>

---

## 🗄️ Database

Database name: **`fixfinder`** (MySQL, accessed with `mysqli`).

<details>
<summary><b>👤 <code>users</code>: customer accounts</b> (auto-created by <code>SignUP.php</code>)</summary>

| Column | Type | Notes |
|---|---|---|
| `id` | INT AUTO_INCREMENT | PK |
| `email` | VARCHAR(255) | UNIQUE, NOT NULL |
| `password` | VARCHAR(255) | `password_hash()` output |
| `created_at` | TIMESTAMP | default `CURRENT_TIMESTAMP` |

</details>

<details>
<summary><b>🛠️ <code>taskers</code>: service providers</b> (⚠️ <i>not auto-created</i>, see issues)</summary>

| Column | Type | Notes |
|---|---|---|
| `id` | INT AUTO_INCREMENT | PK |
| `name` | VARCHAR(255) | NOT NULL |
| `email` | VARCHAR(255) | UNIQUE, NOT NULL |
| `password` | VARCHAR(255) | bcrypt hash |
| `area` | VARCHAR(100) | currently only "Islamabad" |
| `category` | VARCHAR(100) | one of 9 service categories |
| `created_at` | TIMESTAMP | default `CURRENT_TIMESTAMP` |

</details>

<details>
<summary><b>📝 <code>TaskList</code>: posted jobs</b> (auto-created by <code>FindTasker.php</code>)</summary>

| Column | Type | Notes |
|---|---|---|
| `id` | INT AUTO_INCREMENT | PK |
| `city` | VARCHAR(255) | NOT NULL |
| `address` | VARCHAR(255) | NOT NULL |
| `task_detail` | TEXT | NOT NULL |
| `task_type` | VARCHAR(50) | plumbing / electrical / cleaning / moving |
| `duration` | VARCHAR(50) | 1-hour / 2-hours / half-day / full-day |
| `created_at` | TIMESTAMP | default `CURRENT_TIMESTAMP` |

</details>

```mermaid
erDiagram
    users {
        int id PK
        string email UK
        string password
        timestamp created_at
    }
    taskers {
        int id PK
        string name
        string email UK
        string password
        string area
        string category
        timestamp created_at
    }
    TaskList {
        int id PK
        string city
        string address
        text task_detail
        string task_type
        string duration
        timestamp created_at
    }
```

> The three tables are currently **independent**: there are no foreign keys, so a task is not linked to the customer who posted it or to a tasker.

---

## 🚀 Quick Start

<details open>
<summary><b>⚙️ Run it locally with XAMPP / WAMP / Laragon</b></summary>

1. **Install** XAMPP (or any PHP 8 + MySQL stack) and start **Apache** and **MySQL**.
2. **Copy** the `FixFinder` folder into `htdocs` (XAMPP) or `www` (WAMP).
3. **Create the database** in phpMyAdmin or the MySQL CLI:
   ```sql
   CREATE DATABASE fixfinder CHARACTER SET utf8mb4;
   ```
4. **Create the `taskers` table**, since no page creates it:
   ```sql
   USE fixfinder;
   CREATE TABLE IF NOT EXISTS taskers (
       id INT AUTO_INCREMENT PRIMARY KEY,
       name VARCHAR(255) NOT NULL,
       email VARCHAR(255) NOT NULL UNIQUE,
       password VARCHAR(255) NOT NULL,
       area VARCHAR(100) NOT NULL,
       category VARCHAR(100) NOT NULL,
       created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
   );
   ```
5. **Check credentials** in `DB_Connection/db.php` (defaults: `localhost`, `root`, empty password).
6. **Open** `http://localhost/FixFinder/Landing_Page/index.php`.
7. **Try it:** *Become a Tasker* → log in → view the task board. Post a task from *Find a Tasker* first so the board isn't empty.

</details>

### 🧪 Smoke-test checklist

- [ ] Landing page loads with all images
- [ ] Sign-up form shows live validation messages
- [ ] Tasker sign-up redirects to login
- [ ] Login with the tasker account opens the task board
- [ ] A task posted from *Find a Tasker* appears in the board

---

## 🐞 Known Issues & Roadmap

<details open>
<summary><b>🔴 Bugs that break flows</b></summary>

| # | Problem | Where | Fix |
|---|---|---|---|
| 1 | **Customer accounts can't log in.** Sign-up writes to `users`, but login only checks `taskers` | `SignUP.php` / `Login.php` | Check both tables, or add a `role` column to a single `users` table |
| 2 | **`taskers` table is never created.** `$tableSql` is built but `query()` is never called | `Tasker_Signup.php` | Add `$conn->query($tableSql)` |
| 3 | **Database isn't created.** `CREATE DATABASE` is stored in `$sql` and never run, and the connection already needs the DB | `db.php` | Connect without a DB name, create it, then select it |
| 4 | **Broken redirect for logged-out users** goes to `Tasks/login.php`, which doesn't exist | `TaskList.php` | `header("Location: ../Login/Login.php")` |
| 5 | **Case-sensitive paths** break on Linux: `SignUp.php` vs file `SignUP.php`, `login.php` vs `Login.php`, table `TaskList` vs `tasklist` | `Login.php`, `Tasker_Signup.php`, `TaskList.php` | Make names match exactly |
| 6 | **No `exit` after the login redirect**, and `session_start()` is called twice | `Login.php` | Add `exit;`, remove the second call |

</details>

<details>
<summary><b>🟠 Security hardening</b></summary>

- **SQL built by string concatenation** with `real_escape_string` in `Tasker_Signup.php` and `FindTasker.php`. Switch to prepared statements, as `Login.php` already does.
- **No CSRF tokens** on any form.
- **`display_errors` is on** in `Login.php` and `TaskList.php`. Turn it off in production.
- **No `session_regenerate_id(true)`** after login (session fixation risk).
- **Database errors and raw SQL are echoed** to the page in `Tasker_Signup.php`.
- **Server-side validation is missing** for password length, which is only checked in JS.
- **Root DB user with an empty password** in `db.php`. Move credentials to environment config.
- **Duplicate email** on sign-up shows a raw MySQL error instead of a friendly message.

</details>

<details>
<summary><b>🟡 Product gaps</b></summary>

- "Find a Tasker" **only saves the request**; it never matches or shows taskers.
- The task board shows **every task to every tasker**, with no filter by the tasker's category or area, and no accept/assign step.
- No link between tasks and the user who posted them (`user_id`), and no task status.
- **No logout**, profile page or password reset.
- The *Services* nav link points to `#`.
- Only Islamabad is selectable; the task-type list (4) doesn't match the tasker categories (9).
- `Tasker_Signup.php` says "TaskRabbit" instead of FixFinder, and the page shows `PKR 1200 per Day` as hard-coded text.
- Typos: "Appartments", "Electricain", `assemblt_category.jpeg`, `Frniture.png`.
- Landing and login CSS declare `Roboto` while the page loads `Poppins`.
- Large unoptimised images (several are over 1 MB).

</details>

### 🗺️ Suggested roadmap

- [ ] Unify auth into one `users` table with a `role` (`customer` / `tasker`)
- [ ] Add `user_id`, `tasker_id` and `status` to `TaskList`
- [ ] Move to prepared statements everywhere and add CSRF protection
- [ ] Match tasks to taskers by category and city
- [ ] Add logout, dashboards and a task accept/complete flow
- [ ] Extract shared header/footer and a single CSS file
- [ ] Add a `schema.sql` and a `config.php` / `.env` for credentials
- [ ] Compress images and add alt text

---

## 🧰 Tech Notes

| Area | Detail |
|---|---|
| Backend | Plain procedural PHP, `mysqli`, native sessions |
| Frontend | Handwritten CSS per page (`TaskList.php` uses inline CSS), vanilla JS only on sign-up |
| Fonts | Google Fonts: Poppins |
| Brand colour | `--primary-color: #260363` |
| Dependencies | None (no Composer, no npm) |
| Tests | None |

<div align="center">

---

*FixFinder: every task finds its perfect match.*

</div>
