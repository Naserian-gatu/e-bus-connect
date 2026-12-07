# e-Bus Connect

A bus transit information website for Nairobi, built with Laravel 12 and MySQL. Passengers can look up routes, stops, fares and upcoming departures, and read service notices. Registered users get a personal dashboard, and administrators get a back office for buses, routes, departures, users and service updates.

The repository also contains the **Advanced Database Systems** coursework built on the same database: constraints, triggers, views, roles, stored procedures and a scheduled backup event (see [Advanced database project](#advanced-database-project)).

## Features

**Public site**
- Home page with highlighted routes and live service notices
- Route listing with search, and a detail page per route showing its stops, fares and a route diagram
- Departures board with filtering
- Services, About and Contact pages

**Accounts**
- Registration, login and logout, with rate limiting on login and sign-up
- Password reset by email link
- Profile page for changing details and password
- User area: dashboard, saved routes and booking history

**Admin back office** (admin role only)
- Dashboard with system totals
- Buses, routes, departures, users and service updates

## Tech stack

- PHP 8.2+, Laravel 12
- MySQL (via XAMPP) for the main database
- Blade templates, Vite and Tailwind CSS 4 for the front end
- PHPUnit for tests

## Project structure

```
app/Http/Controllers/     Public, auth, profile, user area and Admin controllers
app/Models/               Bus, BusRoute, Fare, Operator, Schedule, Service, ServiceUpdate, Stop, Trip, User, Wallet
database/migrations/      Schema for the transit tables
database/seeders/         Sample Nairobi transit data and a development admin account
database/advanced - Copy/ Advanced Database Systems SQL scripts and their documentation
resources/views/          Blade views: public, auth, user, admin, layouts and partials
routes/web.php            All web routes
```

## Getting started

### Requirements

- PHP 8.2 or newer and Composer
- Node.js and npm
- MySQL or MariaDB (XAMPP works well on Windows)

### Setup

1. Clone the repository and install dependencies:

   ```bash
   git clone https://github.com/Naserian-gatu/e-bus-connect.git
   cd e-bus-connect
   composer install
   npm install
   ```

2. Create your environment file and app key:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. Create an empty MySQL database called `e_bus`, then set the database section of `.env`:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=e_bus
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. Create the tables and load the sample data:

   ```bash
   php artisan migrate --seed
   ```

5. Build the front end and start the server:

   ```bash
   npm run build
   php artisan serve
   ```

   Open http://127.0.0.1:8000. Use `npm run dev` instead of `npm run build` while editing styles or scripts.

### Development admin account

The seeder creates an administrator for local testing:

| Email | Password |
|---|---|
| admin@ebusconnect.co.ke | Admin12345 |

Change this password, or remove the seeder, before deploying anywhere public.

### Running tests

```bash
php artisan test
```

## Advanced database project

The folder [`database/advanced - Copy/`](database/advanced%20-%20Copy/) holds the Advanced Database Systems project. It builds a separate database, `e_bus_adv`, as a copy of `e_bus` with the advanced features added, so the website is never affected.

| File | Purpose |
|---|---|
| `1_setup_e_bus_adv.sql` | Builds `e_bus_adv` with tables, data, constraints, triggers, views, roles, procedures and the backup event. Import it again to reset. |
| `2_live_demo_commands.sql` | Demonstration script, run one block at a time in phpMyAdmin's SQL tab. |
| `README.md` | Full write-up: constraints, triggers, user groups and views, least-privilege review, data mining techniques and likely questions. |

To try it: start MySQL in XAMPP, import `1_setup_e_bus_adv.sql` in phpMyAdmin (the last result should read `e_bus_adv ready`), select `e_bus_adv`, and run the blocks from the second file in order.

Highlights:
- **Constraints:** primary and foreign keys, UNIQUE, NOT NULL, CHECK and DEFAULT rules that enforce business rules such as realistic bus capacity and non-negative wallet balances.
- **Triggers:** wallet balances update automatically on each transaction, invalid fare changes are rejected, and deleted buses are archived.
- **Security:** passenger, operator, auditor and admin roles that read through views, with a least-privilege assessment and suggested fixes.
- **Data mining:** proposed K-means passenger segmentation and Apriori route and time association rules.

All passwords and keys in these scripts are demo values for coursework only.

## License

Released under the MIT License.
