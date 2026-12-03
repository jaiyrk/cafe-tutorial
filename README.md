# My Unit 5 Prototype

**Student:** (your name)  **Candidate no.:** (number)
**Project:** (name of your system)

## How to run this project

**In GitHub Codespaces (or VS Code with PHP installed)**

1. Open the terminal.
2. Build the database: `php database/seed.php`
3. Start the server: `bash start.sh`
4. Open `http://localhost:8000` (Codespaces shows a pop-up or a link in the Ports tab).

**On Windows with a portable PHP folder named `php` next to this file**

1. Double-click `start.bat`.
2. Open `http://localhost:8000`.

**On a computer with no terminal (some college PCs)**

1. Double-click `start.bat` and leave its window open.
2. Build the database by double-clicking `seed.bat`, or by opening `http://localhost:8000/setup.php`.
3. Open `http://localhost:8000`.

**See your database:** click the `.sqlite` file in `database/` in VS Code (it opens in the SQLite Viewer), or open `http://localhost:8000/db-view.php` in the browser. To add, change or delete rows by hand, open `http://localhost:8000/db-edit.php`.

**First-time check:** open `http://localhost:8000/check.php`. Every row should say Yes or show a version number.

**Log in with (test accounts):** (add your test account emails and roles here once they exist; use made-up details only)

## What is in each folder

| Folder or file | What goes in it |
|---|---|
| `public/` | Your pages. This is the only folder the web server shows. |
| `public/assets/` | Bootstrap and images (saved here, not linked from the internet). |
| `src/db.php` | The database connection. Provided for you. |
| `database/` | `schema.sql` (your tables), `seed.php` (builds the database and loads test data), and `app.sqlite` (the database file). |
| `evidence/` | Your evidence log and dated screenshots. |
| `start.sh`, `start.bat` | Start the project. |
| `seed.bat`, `public/setup.php` | Build the database without a terminal. Delete `public/setup.php` before you hand in. |
| `public/db-view.php` | A read-only database viewer for you while you build (tables, rows, SELECT queries). Delete it before you hand in. |
| `public/db-edit.php` | A database editor: add, change and delete rows by hand. Running `seed.php` again rebuilds the database and loses hand edits. Delete it before you hand in. |

## Rules for this project

- **Relative paths only.** Never type a path that starts `C:\` or `/home/`. Use `__DIR__` as `src/db.php` does.
- **Keep the database file and `seed.php` in the project.** Anyone must be able to rebuild the database with one command.
- **No settings tied to your computer** (usernames, passwords for your PC, folder names).
- **Made-up data only.** No real people's names, emails or addresses, even your own.
- **Commit at the end of every lesson**, with a message that says what you did. Your commit history is dated evidence that the work is yours.
- **Write your own code.** You can discuss ideas with others. Code that is copied from a classmate, a video or an AI tool is not your work. You will be asked to explain and change your code.
- **AI code completion is switched off** in this project. Please leave it off.

## If you cannot use Codespaces

Use VS Code on a college PC with a portable PHP folder named `php` next to `start.bat`. Use the Plan B card.
