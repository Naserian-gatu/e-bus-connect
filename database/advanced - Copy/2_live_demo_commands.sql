-- =====================================================================
-- LIVE DEMO COMMANDS (copy database e_bus_adv; the website's e_bus is untouched)
-- DO NOT IMPORT THIS FILE. Copy ONE block at a time into the SQL tab
-- of phpMyAdmin (with e_bus_adv selected) and click Go.
-- Lines marked EXPECT ERROR are meant to fail: show the red message.
-- To reset after rehearsal, re-import file 1 (1_setup_e_bus_adv.sql).
-- =====================================================================
USE e_bus_adv;

-- #####################################################################
-- MEMBER 1: a) CONSTRAINTS and b) TRIGGERS
-- #####################################################################

-- 1.1 Show all constraints defined on the Buses table
SHOW CREATE TABLE Buses;

-- 1.2 List every constraint in the database
SELECT TABLE_NAME, CONSTRAINT_TYPE, CONSTRAINT_NAME
FROM information_schema.TABLE_CONSTRAINTS
WHERE TABLE_SCHEMA = 'e_bus_adv'
ORDER BY CONSTRAINT_TYPE, TABLE_NAME;

-- 1.3 DEFAULT: Capacity and Status are not supplied
INSERT INTO Buses (OperatorID, PlateNumber) VALUES (1, 'KDE 501H');
SELECT * FROM Buses WHERE PlateNumber = 'KDE 501H';

-- 1.4 Violations (EXPECT ERROR on each, run one at a time)
INSERT INTO Users (FullName, Email, PasswordHash, Role) VALUES ('Test', 'mary@example.com', 'x', 'Passenger');   -- UNIQUE
INSERT INTO Users (FullName, Email, PasswordHash, Role) VALUES (NULL, 'new@example.com', 'x', 'Passenger');     -- NOT NULL
INSERT INTO Buses (OperatorID, PlateNumber, Capacity) VALUES (1, 'KDF 601J', 500);                              -- CHECK capacity
INSERT INTO Routes (OperatorID, RouteName, StartStopID, EndStopID, Status) VALUES (1, 'Test', 1, 2, 'Flying');  -- CHECK status
INSERT INTO Buses (OperatorID, PlateNumber) VALUES (999, 'KDF 601J');                                           -- FOREIGN KEY
DELETE FROM Operators WHERE OperatorID = 1;                                                                     -- FK blocks delete
INSERT INTO Buses (BusID, OperatorID, PlateNumber) VALUES (1, 1, 'KDF 601J');                                   -- PRIMARY KEY

-- 1.5 Trigger i) AFTER INSERT: wallet updates by itself
SELECT * FROM Wallets WHERE WalletID = 1;                                       -- note the balance
INSERT INTO Transactions (WalletID, TripID, Type, Amount) VALUES (1, NULL, 'TopUp', 200);
SELECT * FROM Wallets WHERE WalletID = 1;                                       -- balance +200
INSERT INTO Transactions (WalletID, TripID, Type, Amount) VALUES (4, NULL, 'Fare', 99999);   -- EXPECT ERROR (balance would go negative)

-- 1.6 Trigger ii) BEFORE UPDATE: validation and timestamp
UPDATE Fares SET PeakFareAmount = 180 WHERE FareID = 1;                         -- allowed
SELECT * FROM Fares WHERE FareID = 1;                                           -- LastUpdated filled
UPDATE Fares SET PeakFareAmount = -5 WHERE FareID = 1;                          -- EXPECT ERROR from trigger
SELECT * FROM Fares WHERE FareID = 1;                                           -- still 180

-- 1.7 Trigger iii) AFTER DELETE: bus 7 has no trips or schedules
DELETE FROM Buses WHERE BusID = 7;
SELECT * FROM BusesArchive;                                                     -- archived automatically

-- 1.8 Show all triggers
SHOW TRIGGERS;

-- #####################################################################
-- MEMBER 2: c) i) USER GROUPS and ii) VIEWS, ROLES, GRANT, REVOKE
-- #####################################################################

-- 2.1 The user groups already exist in Users.Role
SELECT Role, COUNT(*) AS people FROM Users GROUP BY Role;

-- 2.2 The views (each group sees a different slice)
SELECT * FROM v_passenger_routes;
SELECT * FROM v_operator_fleet;
SELECT * FROM v_service_updates;
SELECT * FROM v_wallet_summary;

-- 2.3 Create roles
CREATE ROLE role_admin;
CREATE ROLE role_operator;
CREATE ROLE role_passenger;
CREATE ROLE role_auditor;

-- 2.4 GRANT privileges to roles
GRANT ALL PRIVILEGES ON e_bus_adv.* TO role_admin;

GRANT SELECT ON e_bus_adv.v_operator_fleet   TO role_operator;
GRANT SELECT ON e_bus_adv.v_passenger_routes TO role_operator;
GRANT SELECT ON e_bus_adv.v_service_updates  TO role_operator;
GRANT SELECT, INSERT, UPDATE, DELETE ON e_bus_adv.Buses TO role_operator;
GRANT INSERT ON e_bus_adv.ServiceUpdates TO role_operator;

GRANT SELECT ON e_bus_adv.v_passenger_routes TO role_passenger;
GRANT SELECT ON e_bus_adv.v_service_updates  TO role_passenger;

GRANT SELECT ON e_bus_adv.AuditLog         TO role_auditor;
GRANT SELECT ON e_bus_adv.v_wallet_summary TO role_auditor;

-- 2.5 Create users and give them roles
CREATE USER 'operator_user'@'localhost'  IDENTIFIED BY 'Operator#123';
CREATE USER 'passenger_user'@'localhost' IDENTIFIED BY 'Passenger#123';
CREATE USER 'auditor_user'@'localhost'   IDENTIFIED BY 'Auditor#123';

GRANT role_operator  TO 'operator_user'@'localhost';
GRANT role_passenger TO 'passenger_user'@'localhost';
GRANT role_auditor   TO 'auditor_user'@'localhost';

-- 2.6 Switch roles on by default.
-- MariaDB (XAMPP), use these:
SET DEFAULT ROLE role_operator  FOR 'operator_user'@'localhost';
SET DEFAULT ROLE role_passenger FOR 'passenger_user'@'localhost';
SET DEFAULT ROLE role_auditor   FOR 'auditor_user'@'localhost';
-- MySQL 8 only (fails on XAMPP):
-- SET DEFAULT ROLE role_operator  TO 'operator_user'@'localhost';
-- SET DEFAULT ROLE role_passenger TO 'passenger_user'@'localhost';
-- SET DEFAULT ROLE role_auditor   TO 'auditor_user'@'localhost';

-- 2.7 REVOKE: operators must not delete buses
REVOKE DELETE ON e_bus_adv.Buses FROM role_operator;

-- 2.8 Show what each role has
SHOW GRANTS FOR role_operator;
SHOW GRANTS FOR role_passenger;

-- 2.9 Prove it by logging in as the users. Open Command Prompt:
--   C:\xampp\mysql\bin\mysql.exe -u operator_user -p        (Operator#123)
--   C:\xampp\mysql\bin\mysql.exe -u passenger_user -p       (Passenger#123)
-- (The default role from 2.6 switches on automatically. If not, type
--  SET ROLE role_operator;  or  SET ROLE role_passenger;)
--
-- As operator_user:
--   USE e_bus_adv;
--   SELECT * FROM v_operator_fleet;                      -- ALLOWED
--   UPDATE Buses SET Status='Active' WHERE BusID=4;      -- ALLOWED
--   DELETE FROM Buses WHERE BusID=6;                     -- DENIED (revoked)
--   SELECT * FROM Users;                                 -- DENIED
-- As passenger_user:
--   USE e_bus_adv;
--   SELECT * FROM v_passenger_routes;                    -- ALLOWED
--   SELECT * FROM v_operator_fleet;                      -- DENIED
--   UPDATE Fares SET PeakFareAmount = 1 WHERE FareID=1;  -- DENIED

-- #####################################################################
-- MEMBER 3: c) iii) AUDIT, ENCRYPTION, BACKUP and iv) LEAST PRIVILEGE
-- #####################################################################

-- 3.1 Audit trail: change sensitive data, then show the log
UPDATE Fares SET PeakFareAmount = 200 WHERE FareID = 2;
INSERT INTO Transactions (WalletID, TripID, Type, Amount) VALUES (2, NULL, 'TopUp', 300);
UPDATE Users SET Role = 'Operator' WHERE UserID = 4;
SELECT * FROM AuditLog ORDER BY AuditID DESC;

-- 3.2 Encryption: the phone column is stored as unreadable bytes
SELECT UserID, FullName, PhoneEnc FROM Users;

-- 3.3 Decrypt it with the key
SELECT UserID, FullName,
       CONVERT(AES_DECRYPT(PhoneEnc, 'e_bus_secret_key') USING utf8mb4) AS PhoneDecrypted
FROM Users;

-- 3.4 Backup event: wait about one minute, then check rows appear
SHOW EVENTS;
SELECT * FROM WalletsBackup ORDER BY BackupID DESC;

-- 3.5 Make it a realistic daily schedule
ALTER EVENT ev_backup_wallets ON SCHEDULE EVERY 1 DAY STARTS (CURRENT_DATE + INTERVAL 1 DAY + INTERVAL 2 HOUR);

-- #####################################################################
-- MEMBER 4: d) STORED PROCEDURES
-- #####################################################################

-- 4.1 Without parameters
CALL sp_todays_trips();

-- 4.2 With parameters (IN and OUT)
SELECT * FROM Wallets WHERE WalletID = 3;
CALL sp_topup_wallet(3, 500, @new_balance);
SELECT @new_balance AS NewBalance;

-- 4.3 With one parameter
CALL sp_trips_by_route(1);

-- 4.4 Validation inside a procedure (EXPECT ERROR)
CALL sp_topup_wallet(3, -50, @x);

-- 4.5 List the procedures
SHOW PROCEDURE STATUS WHERE Db = 'e_bus_adv';

-- #####################################################################
-- MEMBER 5: e) THREE MANAGEMENT REPORTS
-- #####################################################################

-- 5.1 Report 1: Revenue per operator (joins + GROUP BY)
SELECT o.OperatorName,
       COUNT(t.TransactionID) AS FaresPaid,
       SUM(t.Amount)          AS Revenue
FROM Transactions t
JOIN Trips tr    ON tr.TripID = t.TripID
JOIN Routes r    ON r.RouteID = tr.RouteID
JOIN Operators o ON o.OperatorID = r.OperatorID
WHERE t.Type = 'Fare'
GROUP BY o.OperatorName
ORDER BY Revenue DESC;

-- 5.2 Report 2: Busy routes with more than 1 trip (GROUP BY + HAVING)
SELECT r.RouteName, COUNT(tr.TripID) AS TotalTrips
FROM Routes r
JOIN Trips tr ON tr.RouteID = r.RouteID
GROUP BY r.RouteID, r.RouteName
HAVING COUNT(tr.TripID) > 1
ORDER BY TotalTrips DESC;

-- 5.3 Report 3: Transaction history, paginated. Page 1, then page 2
SELECT t.TransactionID, u.FullName, t.Type, t.Amount, t.TransactionDate
FROM Transactions t
JOIN Wallets w ON w.WalletID = t.WalletID
JOIN Users u   ON u.UserID = w.UserID
ORDER BY t.TransactionID DESC
LIMIT 5 OFFSET 0;

SELECT t.TransactionID, u.FullName, t.Type, t.Amount, t.TransactionDate
FROM Transactions t
JOIN Wallets w ON w.WalletID = t.WalletID
JOIN Users u   ON u.UserID = w.UserID
ORDER BY t.TransactionID DESC
LIMIT 5 OFFSET 5;

-- #####################################################################
-- MEMBER 6: f) DATA MINING. One row per passenger = the mining dataset
-- #####################################################################
SELECT u.UserID, u.FullName,
       w.Balance,
       COALESCE(SUM(t.Type = 'Fare'), 0) AS TripsPaid,
       COALESCE(SUM(CASE WHEN t.Type = 'Fare'  THEN t.Amount END), 0) AS TotalSpent,
       COALESCE(SUM(CASE WHEN t.Type = 'TopUp' THEN t.Amount END), 0) AS TotalTopUps,
       MAX(t.TransactionDate) AS LastActivity
FROM Users u
JOIN Wallets w ON w.UserID = u.UserID
LEFT JOIN Transactions t ON t.WalletID = w.WalletID
GROUP BY u.UserID, u.FullName, w.Balance;
