# Buenavista Disaster Info System

**CC106 Final Project**

Buenavista Disaster Info System is a Laravel application for Barangay Buenavista, Bato, Catanduanes. Residents can browse preparedness guides, checklists, emergency hotlines, evacuation centers, and announcements. Signed-in administrators can create, edit, publish, hide, and delete those records.

## Group details
leader:JONEL T. MENDOZA 
Members:John clarence D. oval 
Regine A.Rodriguez 
phillip john M. anosa
CC106-BSIS-3C
## Requirements

- PHP 8.4.1 or newer with PDO SQLite, OpenSSL, Mbstring, Fileinfo, and XML support. The checked-in dependency versions require PHP 8.4.1 or newer.
- Composer 2 and an internet connection for the first dependency install.
- Git for cloning the project and submitting it to GitHub.
- Node.js and npm are unnecessary because the app serves its CSS and JavaScript directly.

For Windows PHP and Composer installation, see the [Laravel installation guide](https://laravel.com/docs/13.x/installation).

## Install and set up SQLite

Clone or extract the project, then open Windows PowerShell or the VS Code terminal in the folder containing `artisan` and `composer.json`.

If PHP and Composer were installed as portable tools in `D:\workspace\buenavista-php`, add them to the current PowerShell session before running the commands below.

```powershell
$env:Path = 'D:\workspace\buenavista-php;' + $env:Path
```

```powershell
php -v
composer --version
php --ri pdo_sqlite
composer install
if (-not (Test-Path -LiteralPath '.env')) {
    Copy-Item -LiteralPath '.env.example' -Destination '.env'
    php artisan key:generate
}
if (-not (Test-Path -LiteralPath 'database/database.sqlite')) {
    New-Item -ItemType File -Path 'database/database.sqlite' | Out-Null
}
php artisan migrate --seed
```

Run the commands in order and resolve any error before continuing. The migrations create the tables, and the seeder adds the public starter records. On an older installation, `php artisan migrate --seed` also hides the original classroom samples. It preserves other records and changes made to existing seeded records. Keep `.env` and `database/database.sqlite` on your computer.

If your course setup uses MySQL, create an empty database, enable the `pdo_mysql` PHP extension, and set `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` in `.env` before running `php artisan migrate --seed`.

## Create a local test administrator

```powershell
php artisan admin:create
```

Enter a test name such as `CC106 Tester`, an address such as `tester@example.test`, and your own password of at least 12 characters. Select **Admin** on the website and sign in with that email and password.

## Run the application

```powershell
php artisan serve --host=127.0.0.1 --port=8000
```

Keep that terminal open. When Laravel prints **Server running**, open the address it prints in your regular browser. The default is [http://127.0.0.1:8000](http://127.0.0.1:8000). Press **Ctrl+C** in the terminal to stop it.


if encountered an Illuminate\Encryption\MissingAppKeyException run -> php artisan key:generate 
clear the configuration cache -> php artisan optimize:clear 
then run again 

php artisan serve --host=127.0.0.1 --port=8000


If the page fails to load, check that PowerShell is still running the server and use the exact address printed in the terminal. If the port is busy, run `php artisan serve --host=127.0.0.1 --port=8001` and open the new address. If `php` is unavailable in a new PowerShell window, repeat the portable PATH command above.

## Test the application

```powershell
composer test
```

The feature suite uses a separate in-memory SQLite database. It checks authentication, admin authorization, required-field validation, database writes, and creating, editing, hiding, and deleting records across all four content sections.

The submission source was tested from a clean copy of the tracked files with a new SQLite database and a temporary admin account. The 6 feature tests passed with 103 assertions. Repeat the setup from the submitted GitHub repository before handing in the link.

To check the browser workflow, sign in as the local test administrator, add a published test announcement, and verify that it appears on the public Announcements page. Edit it and clear **Show on the public website**, verify that it disappears from the public page, then delete the test entry from the admin list. On the public Guides page, tick a checklist item and reload to verify that progress is kept in that browser.

## Public data sources

The seeded hotlines are published office numbers. The government records identify the evacuation venues. Contact Bato MDRRMO or your barangay officials for opening status, assigned routes, and capacity during an incident. The seeded announcements are standing reminders. Follow DOST-PAGASA and local officials for current warnings.

| Seeded information | Official source |
| --- | --- |
| Bato emergency hotlines | [Municipality of Bato emergency hotlines](https://batocatanduanes.gov.ph/contact-us/emergency-hotlines/) and [feedback hotlines](https://batocatanduanes.gov.ph/contact-us/feedback-hotlines/) |
| Buenavista Evacuation Center | [EMB Region V notices](https://r5.emb.gov.ph/notice-of-public-hearing-consultation/), May 6, 2026 public scoping venue |
| Ilawod Poblacion Evacuation Center | [DILG Region V Dagyaw Town Hall report](https://region5.dilg.gov.ph/bicol-dagyaw-town-hall-meeting-2026-project-t-i-b-a-y-tahanang-inklusibo-at-batayang-ayos-para-sa-yaman-ng-pamilya/), October 12, 2026 venue |
| Typhoon, flood, and storm surge guides | [PAGASA wind signals](https://www.pagasa.dost.gov.ph/learning-tools/tropical-cyclone-wind-signal), [flood safety](https://pagasa.dost.gov.ph/learning-tools/floods), and [storm surge](https://www.pagasa.dost.gov.ph/information/storm-surge) |
| Earthquake guide | [DOST-PHIVOLCS earthquake preparedness guidance](https://www.phivolcs.dost.gov.ph/briefer-on-the-recent-earthquakes-in-talacogon-agusan-del-sur-as-of-27-december-2024/) |
| Current weather warnings | [DOST-PAGASA Tropical Cyclone Bulletin](https://www.pagasa.dost.gov.ph/tropical-cyclone/severe-weather-bulletin) |

## Screenshots

Capture the running website’s home page, an emergency information page, and the signed-in admin content screen. Save the images in `docs/screenshots/` and link them here. Use the local test account and keep passwords, personal data, and `.env` values out of the images.

## CC106 submission checklist

- [ ] Add the group’s program, year, block, and full names above.
- [x] Include Laravel source code, migrations, seeders, `.env.example`, `.gitignore`, `composer.json`, and `composer.lock`.
- [ ] Include screenshots of the running system.
- [ ] Follow the setup instructions from a fresh checkout and verify sign-in, validation, CRUD, and SQLite.
- [ ] Create an empty GitHub repository named `CC106-<ProgramYearBlock>-BuenavistaDisasterInfo`. Replace `<ProgramYearBlock>` with the group’s actual section.
- [ ] Review staged files before pushing. Keep `.env`, `vendor/`, `node_modules/`, local databases, logs, credentials, and private data out of Git.
- [ ] Confirm the instructor can open the repository. Grant access if the repository is private.
- [ ] Submit once per group in Google Classroom with the title, program/year/block, full member names, a short description, and the accessible repository URL.

### Upload a new repository to GitHub

Run these commands from the project root after creating the empty repository. Replace the example remote URL with the group’s GitHub URL. Review `git status --short` before committing.

```powershell
git init
git add .
git status --short
git commit -m 'Prepare CC106 Buenavista disaster info submission'
git branch -M main
git remote add origin https://github.com/USERNAME/REPOSITORY.git
git push -u origin main
```
# CC106-PROGRAM-3-C-Disaster-admin-monitoring
