# Advanced Database Systems project: e-Bus Connect

Everything for the project runs in a separate database, **`e_bus_adv`**, which is a copy of the website's `e_bus` database with the advanced features added. The website keeps using `e_bus`, so nothing in the demo can break it.

| File | Use |
|---|---|
| `1_setup_e_bus_adv.sql` | Builds `e_bus_adv` with all tables, data, constraints, triggers, views, procedures and the backup event. **Import it again to reset** after a rehearsal. |
| `2_live_demo_commands.sql` | The presentation script. Do not import it. Copy one block at a time into phpMyAdmin's SQL tab. |

## Before presenting

1. Start **MySQL** in the XAMPP Control Panel.
2. In phpMyAdmin, go to **Import**, choose `1_setup_e_bus_adv.sql` and click **Go**. The last result should say `e_bus_adv ready`.
3. Select `e_bus_adv` in the left sidebar, then run the blocks from file 2 in order.

Import file 1 shortly before presenting. It also switches on the event scheduler, which turns off whenever MySQL restarts. To keep it on permanently, add `event_scheduler=ON` under `[mysqld]` in `C:\xampp\mysql\bin\my.ini`.

Every block in file 2 has been rehearsed end to end. Exactly the 10 lines marked **EXPECT ERROR** fail, and each fails for the intended reason.

## What is in the database

- **Tables:** Users, Operators, Buses, Routes, RouteStops, Stops, Schedules, Fares, Trips, Wallets, Transactions, ServiceUpdates, plus three supporting tables: BusesArchive, AuditLog and WalletsBackup.
- **Data:** routes, stops, fares and schedules are copied from the live system. The real buses 404–407 became buses 1–4, because the demo refers to buses by IDs 1–7. Users, wallets, trips and transactions are sample demo data, with "today's" trips dated to the day file 1 is imported. Every sample account's password is `Password123`.
- **Encryption key** used for `PhoneEnc`: `e_bus_secret_key`.
- **Demo database logins:**

  | Login | Password |
  |---|---|
  | operator_user | Operator#123 |
  | passenger_user | Passenger#123 |
  | auditor_user | Auditor#123 |

### a) Constraints

| Type | Example | Business rule it enforces |
|---|---|---|
| PRIMARY KEY | `pk_buses (BusID)` | Every bus has one unique identifier. |
| FOREIGN KEY | `fk_buses_operator`, `fk_trips_route` | A bus must belong to a real operator, and an operator that still owns buses cannot be deleted. |
| UNIQUE | `uq_users_email`, `uq_buses_plate`, `uq_wallets_user` | One account per email, one record per number plate, one wallet per user. |
| NOT NULL | `Users.FullName`, `Buses.PlateNumber` | Essential details can't be left blank. |
| CHECK | `chk_buses_capacity` (10–100), `chk_routes_status`, `chk_wallets_balance` (≥ 0), `chk_routes_distinct_ends` | Realistic capacity, allowed statuses only, no negative balances, a route can't start and end at the same stop. |
| DEFAULT | `Buses.Capacity = 40`, `Buses.Status = 'Active'`, `TransactionDate = now` | Sensible values when none are given. |

### b) Triggers

- **AFTER INSERT** (`trg_transactions_after_insert`): each wallet top-up or fare updates the wallet balance automatically. A fare larger than the balance is rejected.
- **BEFORE UPDATE** (`trg_fares_before_update`): fare changes are rejected if negative, or if the peak fare would be lower than the off-peak fare. `LastUpdated` is stamped automatically.
- **AFTER DELETE** (`trg_buses_after_delete`): every deleted bus is copied into `BusesArchive`, with who deleted it and when.

## c i) User groups and how their views overlap

| Group | Who | What they need |
|---|---|---|
| **Passenger** | Members of the public using the buses | Routes, fares, departure times and service notices. Their own wallet and trips. |
| **Operator** | Bus company staff | Their fleet (buses, status, schedules), service notices, and the same route information passengers see. |
| **Auditor** | Finance or compliance staff | Read-only money totals and the audit log. No personal contact details. |
| **Admin** | System administrators | Everything, including user accounts and fares. |

**How the views relate and overlap:**
- `v_passenger_routes` and `v_service_updates` are public information, so passengers **and** operators get both.
- `v_operator_fleet` is operator-only.
- `v_wallet_summary` is auditor-only. It shows totals per wallet but hides email and phone.
- Admin sees all base tables, so it is a superset of every view.
- The overlap is deliberate: operators need to see what passengers see, but passengers never see fleet or financial data.

## c iv) Least privilege: does the design comply?

**Mostly yes.**
- Passengers and auditors can only `SELECT` from views.
- Operators lost `DELETE` on Buses through `REVOKE`.
- No group except admin can read the `Users` table, which holds the hashed passwords and encrypted phones.
- Views hide columns each group doesn't need.

**Where it falls short, and the fix:**

1. **`role_admin` has `ALL PRIVILEGES` on the whole database**, including dropping tables. Fix: grant admins `SELECT, INSERT, UPDATE, DELETE` on the tables, and keep schema changes (`CREATE`, `DROP`, `ALTER`) for a separate DBA account.
2. **Operators can update any bus, including other companies' buses**, because table privileges can't limit rows. Fix: remove `UPDATE` on `Buses` and give operators a stored procedure, such as `sp_update_bus_status(bus, status)`, that checks the bus belongs to their operator. Grant only `EXECUTE` on it.
3. **Operators can `INSERT` into `ServiceUpdates` with any `PostedBy` value**, so they could post as someone else. Fix: insert through a procedure that fills in `PostedBy` from the logged-in user.
4. **The encryption key appears in plain SQL** in the setup file and in queries. Fix: keep the key outside the database (application configuration or a key-management service), and only decrypt inside a procedure that admins alone may run.
5. **The web application connects as `root`** (`DB_USERNAME=root` in `.env`). Fix: create a dedicated application account with only `SELECT/INSERT/UPDATE/DELETE` on the tables it uses, and no `DROP`, `GRANT` or server-level rights.

## f) Data mining techniques

### 1. Clustering (K-means): passenger segmentation

- **Business question:** What kinds of passengers do we have? Who are the daily commuters, the occasional riders and the inactive accounts? This lets the company target promotions and loyalty offers.
- **Attributes:**
  - from `Transactions`: number of fares paid, total spent, total topped up, last activity date
  - from `Wallets`: Balance
  - from `Trips`: usual route and usual travel hour

  The MEMBER 6 query in file 2 produces this dataset, one row per passenger.
- **Expected output:** 3–4 groups, each with a profile. For example:
  - "Frequent commuters": many trips, peak hours, low balance, tops up often
  - "Occasional riders": few trips, off-peak
  - "Dormant": high balance, no recent activity

  Every passenger is labelled with their group.

### 2. Association rule mining (Apriori): route and time patterns

- **Business question:** Which routes and times of day are used together? For example, do passengers who ride CBD – Westlands in the morning also ride CBD – JKIA in the evening? This helps plan bus allocation, schedule frequency and combined route offers.
- **Attributes:**
  - from `Trips`: UserID, RouteID, TripDate split into day of week and peak or off-peak
  - from `Routes`: RouteName
  - from `Fares`: FareType

  Each passenger's trips in a week form one "basket".
- **Expected output:** rules of the form `{Westlands AM peak} → {JKIA PM}`, each with **support** (how common), **confidence** (how reliable) and **lift** (how much stronger than chance). An example would be "40% of passengers who take the morning Westlands bus also take the evening JKIA bus, lift 2.1".

**Alternative:** use **classification** (a decision tree) to predict whether a passenger is about to stop using the service, from days since last trip, trips per month and balance trend.

## g) Likely random questions: quick answers

- **Why a trigger rather than application code for balances?** The rule then holds however the data is changed (website, phpMyAdmin or another app), and it runs inside the same transaction.
- **CHECK constraint vs trigger?** A CHECK tests one row's values against a fixed rule. A trigger can read other tables, change data and give a custom error message.
- **What happens when the AFTER INSERT trigger raises an error?** The whole `INSERT` is rolled back, so no transaction row is left behind.
- **View vs role?** A view limits *which data* is visible (rows and columns). A role groups *permissions* so they can be given to many users at once.
- **Why `USER()` in the audit log, not `CURRENT_USER()`?** Inside a trigger, `CURRENT_USER()` is the trigger's definer. `USER()` is the account that actually made the change.
- **Hashing vs encryption?** Passwords are hashed (one-way, can't be reversed). The phone number is encrypted (two-way), because staff sometimes need to read it.

The project brief also asks for a MongoDB version of the database. That isn't covered by these files.
