# Karsa App

Final project for Web Programming, S1 Information Systems, Faculty of Computer Science, UPN Veteran Jakarta 
Karsa (Campus Event & Opportunity Hub) is an information aggregator platform for student activities and opportunities at UPNVJ (KSM, Ormawa, seminars, workshops, competitions, scholarships, and more)

> Karsa acts as an information aggregator and does not process student event registrations directly

## Requirements
- PHP 8.2 or newer
- Composer
- Node.js & npm
- MySQL (XAMPP)

## Running it from scratch
1. `git clone https://github.com/by-dhikagalng/Karsa-App.git`
2. `cd Karsa-App`
3. `composer install`
4. `npm install`
5. `cp .env.example .env` (Windows: `copy .env.example .env`)
6. Create an empty database called `karsa_db` in phpMyAdmin
7. Adjust `DB_DATABASE` (and `DB_USERNAME`/`DB_PASSWORD` if needed) in `.env`
8. `php artisan key:generate`
9. `php artisan migrate --seed`
10. `npm run build` (or `npm run dev` during development)
11. `php artisan serve` then open `http://127.0.0.1:8000`

## Division of work

| Name | Student No. | GitHub Handle | Part Built |
|------|-------------|---------------|------------|
| Andhika Galang Adisaputro | 2510512080 | `by-dhikagalng` | Project Lead, Laravel Foundation (Database, Migrations, Models, Seeders, Event Tags), Routing & Integration |
| Bekti Nur Wicaksono | 2510512043 | `LOLSXD1` | Authentication, Role & Authorization (`admin_ormawa` / `super_admin`), Schedule Backend Integration |
| Adiva Mayyadah Putri Prasetyo | 2510512111 | `adivamayy` | Event CRUD, Search & Category Filter, Auto Registration Status, Admin Summary Backend |
| Arya Ramadhan Kawi | 2510512073 | `aryakawi31` | Poster Upload/Download & Authorization, Category Cookie Preference, Admin Edit Event UI |
| Nasywa Athiyyah Aufa | 2510512084 | `nasywaathaufa` | UI/UX, Master Layout, Tailwind CSS, Catalog, Detail, Schedule & Login Views |
| Khansa Khayyira Kurniawan | 2510512059 | `khansakhayyira` | JavaScript Interaction (Countdown, Form Validation, Poster Preview/Dialog), Admin Index & Summary UI |
