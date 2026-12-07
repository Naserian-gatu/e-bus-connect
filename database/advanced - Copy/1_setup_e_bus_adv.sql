-- =====================================================================
-- FILE 1: SETUP for the Advanced Database Systems project
-- Creates e_bus_adv: a separate copy of the e-Bus Connect database with
-- constraints, triggers, audit trail, encryption, views, procedures and
-- a backup event. The website keeps using e_bus and is NOT affected.
--
-- Import this whole file in phpMyAdmin (Import tab), or run:
--   C:\xampp\mysql\bin\mysql.exe -u root < 1_setup_e_bus_adv.sql
-- Re-importing resets everything (use it to reset after rehearsals).
-- =====================================================================

DROP DATABASE IF EXISTS e_bus_adv;
CREATE DATABASE e_bus_adv CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE e_bus_adv;

-- Remove demo roles/users left over from a previous rehearsal (server-wide objects).
DROP USER IF EXISTS 'operator_user'@'localhost', 'passenger_user'@'localhost', 'auditor_user'@'localhost';
DROP ROLE IF EXISTS role_admin;
DROP ROLE IF EXISTS role_operator;
DROP ROLE IF EXISTS role_passenger;
DROP ROLE IF EXISTS role_auditor;

-- Needed for the automated backup event (resets when MySQL restarts).
SET GLOBAL event_scheduler = ON;

-- #####################################################################
-- a) TABLES AND CONSTRAINTS
--    PRIMARY KEY, FOREIGN KEY, UNIQUE, NOT NULL, CHECK, DEFAULT
-- #####################################################################

CREATE TABLE Operators (
    OperatorID    INT AUTO_INCREMENT,
    OperatorName  VARCHAR(100) NOT NULL,
    ContactEmail  VARCHAR(100) NULL,
    ContactPhone  VARCHAR(20)  NULL,
    CONSTRAINT pk_operators PRIMARY KEY (OperatorID)
) ENGINE=InnoDB;

CREATE TABLE Stops (
    StopID    INT AUTO_INCREMENT,
    StopName  VARCHAR(100) NOT NULL,
    Street    VARCHAR(100) NULL,
    CONSTRAINT pk_stops PRIMARY KEY (StopID)
) ENGINE=InnoDB;

CREATE TABLE Users (
    UserID        INT AUTO_INCREMENT,
    FullName      VARCHAR(100) NOT NULL,
    Email         VARCHAR(100) NOT NULL,
    PhoneEnc      VARBINARY(256) NULL,             -- encrypted with AES_ENCRYPT (c iii)
    PasswordHash  VARCHAR(255) NOT NULL,
    Role          VARCHAR(20)  NOT NULL DEFAULT 'Passenger',
    CreatedAt     DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT pk_users       PRIMARY KEY (UserID),
    CONSTRAINT uq_users_email UNIQUE (Email),
    CONSTRAINT chk_users_role CHECK (Role IN ('Admin', 'Operator', 'Passenger', 'Auditor'))
) ENGINE=InnoDB;

CREATE TABLE Buses (
    BusID        INT AUTO_INCREMENT,
    OperatorID   INT         NOT NULL,
    PlateNumber  VARCHAR(20) NOT NULL,
    Capacity     INT         NOT NULL DEFAULT 40,
    Status       VARCHAR(20) NOT NULL DEFAULT 'Active',
    CONSTRAINT pk_buses           PRIMARY KEY (BusID),
    CONSTRAINT uq_buses_plate     UNIQUE (PlateNumber),
    CONSTRAINT chk_buses_capacity CHECK (Capacity BETWEEN 10 AND 100),
    CONSTRAINT chk_buses_status   CHECK (Status IN ('Active', 'Maintenance', 'Charging', 'Out of Service')),
    CONSTRAINT fk_buses_operator  FOREIGN KEY (OperatorID) REFERENCES Operators (OperatorID)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE Routes (
    RouteID      INT AUTO_INCREMENT,
    OperatorID   INT          NOT NULL,
    RouteName    VARCHAR(100) NULL,
    StartStopID  INT          NOT NULL,
    EndStopID    INT          NOT NULL,
    Status       VARCHAR(20)  NOT NULL DEFAULT 'Operating',
    CONSTRAINT pk_routes                PRIMARY KEY (RouteID),
    CONSTRAINT chk_routes_status        CHECK (Status IN ('Operating', 'Delayed', 'Maintenance', 'Not Operating')),
    CONSTRAINT chk_routes_distinct_ends CHECK (StartStopID <> EndStopID),
    CONSTRAINT fk_routes_operator   FOREIGN KEY (OperatorID)  REFERENCES Operators (OperatorID),
    CONSTRAINT fk_routes_start_stop FOREIGN KEY (StartStopID) REFERENCES Stops (StopID),
    CONSTRAINT fk_routes_end_stop   FOREIGN KEY (EndStopID)   REFERENCES Stops (StopID)
) ENGINE=InnoDB;

CREATE TABLE RouteStops (
    RouteID    INT NOT NULL,
    StopID     INT NOT NULL,
    StopOrder  SMALLINT NOT NULL,
    CONSTRAINT pk_routestops        PRIMARY KEY (RouteID, StopOrder),
    CONSTRAINT chk_routestops_order CHECK (StopOrder >= 1),
    CONSTRAINT fk_routestops_route  FOREIGN KEY (RouteID) REFERENCES Routes (RouteID) ON DELETE CASCADE,
    CONSTRAINT fk_routestops_stop   FOREIGN KEY (StopID)  REFERENCES Stops (StopID)
) ENGINE=InnoDB;

CREATE TABLE Schedules (
    ScheduleID       INT AUTO_INCREMENT,
    RouteID          INT  NOT NULL,
    BusID            INT  NOT NULL,
    DepartureTime    TIME NOT NULL,
    ArrivalTime      TIME NULL,
    DaysOfOperation  VARCHAR(50) NOT NULL DEFAULT 'Daily',
    CONSTRAINT pk_schedules       PRIMARY KEY (ScheduleID),
    CONSTRAINT fk_schedules_route FOREIGN KEY (RouteID) REFERENCES Routes (RouteID),
    CONSTRAINT fk_schedules_bus   FOREIGN KEY (BusID)   REFERENCES Buses (BusID)
) ENGINE=InnoDB;

CREATE TABLE Fares (
    FareID             INT AUTO_INCREMENT,
    RouteID            INT          NOT NULL,
    FareType           VARCHAR(20)  NOT NULL DEFAULT 'Standard',
    PeakHours          VARCHAR(50)  NULL,
    PeakFareAmount     DECIMAL(8,2) NULL,
    OffPeakHours       VARCHAR(50)  NULL,
    OffPeakFareAmount  DECIMAL(8,2) NULL,
    LastUpdated        DATETIME     NULL,           -- set by trigger (b ii)
    CONSTRAINT pk_fares       PRIMARY KEY (FareID),
    CONSTRAINT fk_fares_route FOREIGN KEY (RouteID) REFERENCES Routes (RouteID)
) ENGINE=InnoDB;

CREATE TABLE Wallets (
    WalletID  INT AUTO_INCREMENT,
    UserID    INT           NOT NULL,
    Balance   DECIMAL(10,2) NOT NULL DEFAULT 0,
    CONSTRAINT pk_wallets          PRIMARY KEY (WalletID),
    CONSTRAINT uq_wallets_user     UNIQUE (UserID),
    CONSTRAINT chk_wallets_balance CHECK (Balance >= 0),
    CONSTRAINT fk_wallets_user     FOREIGN KEY (UserID) REFERENCES Users (UserID)
) ENGINE=InnoDB;

CREATE TABLE Trips (
    TripID    INT AUTO_INCREMENT,
    UserID    INT         NOT NULL,
    RouteID   INT         NOT NULL,
    BusID     INT         NOT NULL,
    FareID    INT         NULL,
    TripDate  DATETIME    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    Status    VARCHAR(20) NOT NULL DEFAULT 'Booked',
    CONSTRAINT pk_trips        PRIMARY KEY (TripID),
    CONSTRAINT chk_trips_status CHECK (Status IN ('Booked', 'Completed', 'Cancelled')),
    CONSTRAINT fk_trips_user   FOREIGN KEY (UserID)  REFERENCES Users (UserID),
    CONSTRAINT fk_trips_route  FOREIGN KEY (RouteID) REFERENCES Routes (RouteID),
    CONSTRAINT fk_trips_bus    FOREIGN KEY (BusID)   REFERENCES Buses (BusID),
    CONSTRAINT fk_trips_fare   FOREIGN KEY (FareID)  REFERENCES Fares (FareID)
) ENGINE=InnoDB;

CREATE TABLE Transactions (
    TransactionID    INT AUTO_INCREMENT,
    WalletID         INT           NOT NULL,
    TripID           INT           NULL,
    Type             VARCHAR(10)   NOT NULL,
    Amount           DECIMAL(10,2) NOT NULL,
    TransactionDate  DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT pk_transactions        PRIMARY KEY (TransactionID),
    CONSTRAINT chk_transactions_type  CHECK (Type IN ('TopUp', 'Fare', 'Refund')),
    CONSTRAINT chk_transactions_amount CHECK (Amount > 0),
    CONSTRAINT fk_transactions_wallet FOREIGN KEY (WalletID) REFERENCES Wallets (WalletID),
    CONSTRAINT fk_transactions_trip   FOREIGN KEY (TripID)   REFERENCES Trips (TripID)
) ENGINE=InnoDB;

CREATE TABLE ServiceUpdates (
    UpdateID    INT AUTO_INCREMENT,
    RouteID     INT          NULL,
    BusID       INT          NULL,
    OperatorID  INT          NULL,
    PostedBy    INT          NULL,
    Message     VARCHAR(255) NOT NULL,
    DatePosted  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT pk_serviceupdates          PRIMARY KEY (UpdateID),
    CONSTRAINT fk_serviceupdates_route    FOREIGN KEY (RouteID)    REFERENCES Routes (RouteID),
    CONSTRAINT fk_serviceupdates_bus      FOREIGN KEY (BusID)      REFERENCES Buses (BusID),
    CONSTRAINT fk_serviceupdates_operator FOREIGN KEY (OperatorID) REFERENCES Operators (OperatorID),
    CONSTRAINT fk_serviceupdates_user     FOREIGN KEY (PostedBy)   REFERENCES Users (UserID)
) ENGINE=InnoDB;

-- Filled by the AFTER DELETE trigger on Buses (b iii)
CREATE TABLE BusesArchive (
    ArchiveID    INT AUTO_INCREMENT PRIMARY KEY,
    BusID        INT          NOT NULL,
    OperatorID   INT          NULL,
    PlateNumber  VARCHAR(20)  NULL,
    Capacity     INT          NULL,
    Status       VARCHAR(20)  NULL,
    DeletedAt    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    DeletedBy    VARCHAR(100) NULL
) ENGINE=InnoDB;

-- Audit trail for sensitive data (c iii)
CREATE TABLE AuditLog (
    AuditID    INT AUTO_INCREMENT PRIMARY KEY,
    TableName  VARCHAR(50)  NOT NULL,
    RecordID   INT          NOT NULL,
    Action     VARCHAR(10)  NOT NULL,
    OldValue   VARCHAR(255) NULL,
    NewValue   VARCHAR(255) NULL,
    ChangedBy  VARCHAR(100) NOT NULL,
    ChangedAt  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Filled by the scheduled backup event (c iii)
CREATE TABLE WalletsBackup (
    BackupID    INT AUTO_INCREMENT PRIMARY KEY,
    WalletID    INT           NOT NULL,
    UserID      INT           NOT NULL,
    Balance     DECIMAL(10,2) NOT NULL,
    BackedUpAt  DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- #####################################################################
-- DATA COPIED FROM e_bus (buses 404-407 renumbered 1-4)
-- #####################################################################

INSERT INTO Operators (OperatorID, OperatorName, ContactEmail, ContactPhone) VALUES
  (1, 'Juma Mwangi (Driver)', 'juma.mwangi@ebus.co.ke', '+254-712-345987'),
  (2, 'Aminah Omondi (Driver)', 'aminah.omondi@ebus.co.ke', '+254-722-987654'),
  (3, 'David Kiprop (Route Staff)', 'david.kiprop@ebus.co.ke', '+254-733-112233'),
  (4, 'Grace Mutua (Admin Operator)', 'grace.mutua@ebus.co.ke', '+254-701-445566'),
  (5, 'Peter Otieno (Charging Staff)', 'peter.otieno@ebus.co.ke', '+254-799-778899'),
  (101, 'Express Shuttle', NULL, NULL),
  (102, 'Coast Bus', NULL, NULL),
  (103, 'Metro Transit', NULL, NULL),
  (104, 'City Liner', NULL, NULL);

INSERT INTO Stops (StopID, StopName, Street) VALUES
  (1, 'Nairobi Central (Kencom)', 'Moi Avenue'),
  (2, 'Kenyatta Avenue', 'Kenyatta Avenue'),
  (3, 'University Way', 'University Way'),
  (4, 'Museum Hill', 'Museum Hill Road'),
  (5, 'Chiromo', 'Waiyaki Way'),
  (6, 'Westlands', 'Woodvale Grove'),
  (7, 'Haile Selassie Avenue', 'Haile Selassie Avenue'),
  (8, 'Nyayo Stadium', 'Langata Road'),
  (9, 'Langata', 'Langata Road'),
  (10, 'Bomas', 'Langata Road'),
  (11, 'Galleria', 'Langata Road'),
  (12, 'Rongai', 'Magadi Road'),
  (13, 'Railways', 'Haile Selassie Avenue'),
  (14, 'Industrial Area', 'Enterprise Road'),
  (15, 'Pipeline', 'Outer Ring Road'),
  (16, 'Embakasi', 'Airport North Road'),
  (17, 'Ngara', 'Ngara Road'),
  (18, 'Pangani', 'Thika Road'),
  (19, 'Roysambu', 'Thika Road'),
  (20, 'Ruiru', 'Thika Road'),
  (21, 'Juja', 'Thika Road'),
  (22, 'Thika', 'Garissa Road'),
  (23, 'ABC Place', 'Waiyaki Way'),
  (24, 'Kangemi', 'Waiyaki Way'),
  (25, 'Uthiru', 'Waiyaki Way'),
  (26, 'Kinoo', 'Waiyaki Way'),
  (27, 'Kikuyu', 'Kikuyu Road'),
  (28, 'Uhuru Highway', 'Uhuru Highway'),
  (29, 'South B', 'Mombasa Road'),
  (30, 'Cabanas', 'Mombasa Road'),
  (31, 'JKIA', 'Airport South Road');

INSERT INTO Buses (BusID, OperatorID, PlateNumber, Capacity, Status) VALUES
  (1, 1, 'KDX543C', 35, 'Active'),
  (2, 2, 'T 123 ABC', 45, 'Active'),
  (3, 3, 'T 456 XYZ', 30, 'Maintenance'),
  (4, 4, 'T 789 DEF', 50, 'Active');

INSERT INTO Routes (RouteID, OperatorID, RouteName, StartStopID, EndStopID, Status) VALUES
  (1, 101, 'CBD – Westlands', 1, 6, 'Operating'),
  (2, 103, 'CBD – Rongai', 1, 12, 'Operating'),
  (3, 103, 'CBD – Embakasi', 1, 16, 'Delayed'),
  (4, 104, 'CBD – Thika', 1, 22, 'Operating'),
  (5, 101, 'Westlands – Kikuyu', 6, 27, 'Maintenance'),
  (6, 102, 'CBD – JKIA', 1, 31, 'Operating');

INSERT INTO RouteStops (RouteID, StopID, StopOrder) VALUES
  (1, 1, 1),
  (1, 2, 2),
  (1, 3, 3),
  (1, 4, 4),
  (1, 5, 5),
  (1, 6, 6),
  (2, 1, 1),
  (2, 7, 2),
  (2, 8, 3),
  (2, 9, 4),
  (2, 10, 5),
  (2, 11, 6),
  (2, 12, 7),
  (3, 1, 1),
  (3, 13, 2),
  (3, 14, 3),
  (3, 15, 4),
  (3, 16, 5),
  (4, 1, 1),
  (4, 17, 2),
  (4, 18, 3),
  (4, 19, 4),
  (4, 20, 5),
  (4, 21, 6),
  (4, 22, 7),
  (5, 6, 1),
  (5, 23, 2),
  (5, 24, 3),
  (5, 25, 4),
  (5, 26, 5),
  (5, 27, 6),
  (6, 1, 1),
  (6, 28, 2),
  (6, 29, 3),
  (6, 30, 4),
  (6, 31, 5);

INSERT INTO Fares (FareID, RouteID, FareType, PeakHours, PeakFareAmount, OffPeakHours, OffPeakFareAmount) VALUES
  (1, 1, 'Standard', '06:00-09:00, 17:00-20:00', 120.00, 'All other times', 100.00),
  (2, 2, 'Standard', '06:00-09:00, 17:00-20:00', 180.00, 'All other times', 150.00),
  (3, 3, 'Standard', '06:00-09:00, 17:00-20:00', 140.00, 'All other times', 120.00),
  (4, 4, 'Standard', '06:00-09:00, 17:00-20:00', 250.00, 'All other times', 200.00),
  (5, 5, 'Standard', '06:00-09:00, 17:00-20:00', 150.00, 'All other times', 130.00),
  (6, 6, 'Standard', '06:00-09:00, 17:00-20:00', 200.00, 'All other times', 180.00);

INSERT INTO Schedules (ScheduleID, RouteID, BusID, DepartureTime, ArrivalTime, DaysOfOperation) VALUES
  (1, 1, 2, '06:00:00', '06:25:00', 'Daily'),
  (2, 1, 4, '06:30:00', '06:55:00', 'Daily'),
  (3, 1, 1, '07:15:00', '07:40:00', 'Daily'),
  (4, 1, 2, '08:00:00', '08:25:00', 'Daily'),
  (5, 1, 4, '12:00:00', '12:25:00', 'Daily'),
  (6, 1, 1, '17:30:00', '17:55:00', 'Daily'),
  (7, 2, 2, '05:45:00', '06:40:00', 'Mon-Sat'),
  (8, 2, 4, '06:30:00', '07:25:00', 'Mon-Sat'),
  (9, 2, 1, '07:30:00', '08:25:00', 'Mon-Sat'),
  (10, 2, 2, '16:30:00', '17:25:00', 'Mon-Sat'),
  (11, 2, 4, '18:00:00', '18:55:00', 'Mon-Sat'),
  (12, 3, 1, '06:15:00', '06:55:00', 'Daily'),
  (13, 3, 2, '07:00:00', '07:40:00', 'Daily'),
  (14, 3, 4, '09:30:00', '10:10:00', 'Daily'),
  (15, 3, 1, '17:00:00', '17:40:00', 'Daily'),
  (16, 4, 2, '05:30:00', '06:40:00', 'Mon-Fri'),
  (17, 4, 4, '06:15:00', '07:25:00', 'Mon-Fri'),
  (18, 4, 1, '07:00:00', '08:10:00', 'Mon-Fri'),
  (19, 4, 2, '17:15:00', '18:25:00', 'Mon-Fri'),
  (20, 4, 4, '18:30:00', '19:40:00', 'Mon-Fri'),
  (21, 5, 1, '06:45:00', '07:30:00', 'Daily'),
  (22, 5, 2, '08:15:00', '09:00:00', 'Daily'),
  (23, 5, 4, '17:45:00', '18:30:00', 'Daily'),
  (24, 6, 1, '05:00:00', '05:35:00', 'Daily'),
  (25, 6, 2, '07:00:00', '07:35:00', 'Daily'),
  (26, 6, 4, '10:00:00', '10:35:00', 'Daily'),
  (27, 6, 1, '14:00:00', '14:35:00', 'Daily'),
  (28, 6, 2, '19:00:00', '19:35:00', 'Daily');

-- Extra buses for the demo (bus 7 has no trips or schedules, so it can be deleted)
INSERT INTO Buses (BusID, OperatorID, PlateNumber, Capacity, Status) VALUES
  (5, 101, 'KDG 210E', 60, 'Active'),
  (6, 102, 'KDG 345E', 36, 'Charging'),
  (7, 103, 'KDH 780E', 40, 'Out of Service');

-- #####################################################################
-- DEMO DATA: users (phone encrypted), wallets, trips, service updates
-- Sample password for every account: Password123
-- #####################################################################

SET @key = 'e_bus_secret_key';
SET @pw  = '$2y$12$mdJQNyF2D3X2bSX8bIgMJ.CxWp3g2CTBxxS1P9pp11H8805i6wSaS';

INSERT INTO Users (UserID, FullName, Email, PhoneEnc, PasswordHash, Role) VALUES
  (1,  'Grace Mutua',    'grace.mutua@ebus.co.ke',  AES_ENCRYPT('+254701445566', @key), @pw, 'Admin'),
  (2,  'Juma Mwangi',    'juma.mwangi@ebus.co.ke',  AES_ENCRYPT('+254712345987', @key), @pw, 'Operator'),
  (3,  'Aminah Omondi',  'aminah.omondi@ebus.co.ke', AES_ENCRYPT('+254722987654', @key), @pw, 'Operator'),
  (4,  'Brian Kiptoo',   'brian.kiptoo@example.com', AES_ENCRYPT('+254711000111', @key), @pw, 'Passenger'),
  (5,  'Mary Wanjiku',   'mary@example.com',         AES_ENCRYPT('+254722000222', @key), @pw, 'Passenger'),
  (6,  'Kevin Otieno',   'kevin@example.com',        AES_ENCRYPT('+254733000333', @key), @pw, 'Passenger'),
  (7,  'Faith Achieng',  'faith@example.com',        AES_ENCRYPT('+254744000444', @key), @pw, 'Passenger'),
  (8,  'Daniel Mutiso',  'daniel@example.com',       AES_ENCRYPT('+254755000555', @key), @pw, 'Passenger'),
  (9,  'Lucy Njeri',     'lucy.njeri@ebus.co.ke',    AES_ENCRYPT('+254766000666', @key), @pw, 'Auditor'),
  (10, 'Samuel Kariuki', 'samuel@example.com',       AES_ENCRYPT('+254777000777', @key), @pw, 'Passenger');

-- Wallets start at 0; the AFTER INSERT trigger on Transactions sets the balances.
INSERT INTO Wallets (WalletID, UserID, Balance) VALUES
  (1, 4, 0), (2, 5, 0), (3, 6, 0), (4, 7, 0), (5, 8, 0), (6, 10, 0);

-- Trips relative to the import date, so "today" always has trips (FareID = route's fare)
INSERT INTO Trips (TripID, UserID, RouteID, BusID, FareID, TripDate, Status) VALUES
  (1,  4, 1, 1, 1, CURDATE() - INTERVAL 3 DAY + INTERVAL '07:00' HOUR_MINUTE, 'Completed'),
  (2,  5, 1, 2, 1, CURDATE() - INTERVAL 3 DAY + INTERVAL '08:00' HOUR_MINUTE, 'Completed'),
  (3,  6, 2, 4, 2, CURDATE() - INTERVAL 2 DAY + INTERVAL '06:30' HOUR_MINUTE, 'Completed'),
  (4,  5, 2, 4, 2, CURDATE() - INTERVAL 2 DAY + INTERVAL '17:30' HOUR_MINUTE, 'Completed'),
  (5,  7, 4, 1, 4, CURDATE() - INTERVAL 1 DAY + INTERVAL '07:00' HOUR_MINUTE, 'Completed'),
  (6,  8, 6, 2, 6, CURDATE() - INTERVAL 1 DAY + INTERVAL '10:00' HOUR_MINUTE, 'Completed'),
  (7,  4, 1, 1, 1, CURDATE() - INTERVAL 1 DAY + INTERVAL '18:00' HOUR_MINUTE, 'Completed'),
  (8,  10, 3, 4, 3, CURDATE() + INTERVAL '07:00' HOUR_MINUTE, 'Completed'),
  (9,  6, 1, 2, 1, CURDATE() + INTERVAL '08:00' HOUR_MINUTE, 'Completed'),
  (10, 5, 6, 4, 6, CURDATE() + INTERVAL '10:00' HOUR_MINUTE, 'Booked'),
  (11, 8, 2, 1, 2, CURDATE() + INTERVAL '17:30' HOUR_MINUTE, 'Booked'),
  (12, 10, 4, 2, 4, CURDATE() - INTERVAL 2 DAY + INTERVAL '06:15' HOUR_MINUTE, 'Cancelled');

INSERT INTO ServiceUpdates (RouteID, BusID, OperatorID, PostedBy, Message, DatePosted) VALUES
  (3, 4, 103, 2, 'CBD – Embakasi: 15-minute delays near Industrial Area due to roadworks.', NOW() - INTERVAL 5 HOUR),
  (5, NULL, 101, 1, 'Westlands – Kikuyu suspended for scheduled maintenance this week.', NOW() - INTERVAL 1 DAY),
  (NULL, 3, 3, 3, 'Bus T 456 XYZ is out for battery maintenance; replacement bus assigned.', NOW() - INTERVAL 2 DAY);

-- #####################################################################
-- b) TRIGGERS
-- #####################################################################
DELIMITER $$

-- b i) AFTER INSERT: every wallet transaction updates the wallet balance;
--      a fare that would make the balance negative is rejected.
CREATE TRIGGER trg_transactions_after_insert
AFTER INSERT ON Transactions
FOR EACH ROW
BEGIN
    DECLARE v_balance DECIMAL(10,2);

    SELECT Balance INTO v_balance FROM Wallets WHERE WalletID = NEW.WalletID FOR UPDATE;

    IF NEW.Type = 'Fare' THEN
        IF v_balance < NEW.Amount THEN
            SIGNAL SQLSTATE '45000'
                SET MESSAGE_TEXT = 'Insufficient wallet balance: this fare would make the balance negative';
        END IF;
        UPDATE Wallets SET Balance = Balance - NEW.Amount WHERE WalletID = NEW.WalletID;
    ELSE
        UPDATE Wallets SET Balance = Balance + NEW.Amount WHERE WalletID = NEW.WalletID;
    END IF;
END$$

DELIMITER ;

-- Seed wallet history through the trigger (balances are computed automatically)
INSERT INTO Transactions (WalletID, TripID, Type, Amount, TransactionDate) VALUES
  (1, NULL, 'TopUp', 1000, CURDATE() - INTERVAL 5 DAY + INTERVAL '09:00' HOUR_MINUTE),
  (2, NULL, 'TopUp', 1500, CURDATE() - INTERVAL 5 DAY + INTERVAL '09:10' HOUR_MINUTE),
  (3, NULL, 'TopUp',  800, CURDATE() - INTERVAL 5 DAY + INTERVAL '09:20' HOUR_MINUTE),
  (4, NULL, 'TopUp',  300, CURDATE() - INTERVAL 5 DAY + INTERVAL '09:30' HOUR_MINUTE),
  (5, NULL, 'TopUp',  600, CURDATE() - INTERVAL 5 DAY + INTERVAL '09:40' HOUR_MINUTE),
  (6, NULL, 'TopUp',  500, CURDATE() - INTERVAL 5 DAY + INTERVAL '09:50' HOUR_MINUTE),
  (1, 1,  'Fare', 120, CURDATE() - INTERVAL 3 DAY + INTERVAL '07:00' HOUR_MINUTE),
  (2, 2,  'Fare', 120, CURDATE() - INTERVAL 3 DAY + INTERVAL '08:00' HOUR_MINUTE),
  (3, 3,  'Fare', 180, CURDATE() - INTERVAL 2 DAY + INTERVAL '06:30' HOUR_MINUTE),
  (2, 4,  'Fare', 180, CURDATE() - INTERVAL 2 DAY + INTERVAL '17:30' HOUR_MINUTE),
  (4, 5,  'Fare', 250, CURDATE() - INTERVAL 1 DAY + INTERVAL '07:00' HOUR_MINUTE),
  (5, 6,  'Fare', 180, CURDATE() - INTERVAL 1 DAY + INTERVAL '10:00' HOUR_MINUTE),
  (1, 7,  'Fare', 120, CURDATE() - INTERVAL 1 DAY + INTERVAL '18:00' HOUR_MINUTE),
  (6, 8,  'Fare', 140, CURDATE() + INTERVAL '07:00' HOUR_MINUTE),
  (3, 9,  'Fare', 120, CURDATE() + INTERVAL '08:00' HOUR_MINUTE),
  (2, 10, 'Fare', 180, CURDATE() + INTERVAL '10:00' HOUR_MINUTE),
  (5, 11, 'Fare', 180, CURDATE() + INTERVAL '17:30' HOUR_MINUTE);

DELIMITER $$

-- b ii) BEFORE UPDATE: validate fare changes and stamp the update time.
CREATE TRIGGER trg_fares_before_update
BEFORE UPDATE ON Fares
FOR EACH ROW
BEGIN
    IF NEW.PeakFareAmount < 0 OR NEW.OffPeakFareAmount < 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Fare amounts cannot be negative';
    END IF;

    IF NEW.PeakFareAmount < NEW.OffPeakFareAmount THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Peak fare cannot be lower than the off-peak fare';
    END IF;

    SET NEW.LastUpdated = NOW();
END$$

-- b iii) AFTER DELETE: keep a copy of every deleted bus.
CREATE TRIGGER trg_buses_after_delete
AFTER DELETE ON Buses
FOR EACH ROW
BEGIN
    INSERT INTO BusesArchive (BusID, OperatorID, PlateNumber, Capacity, Status, DeletedBy)
    VALUES (OLD.BusID, OLD.OperatorID, OLD.PlateNumber, OLD.Capacity, OLD.Status, USER());
END$$

-- c iii) AUDIT TRAIL for sensitive data: fares, money movements and user roles.
CREATE TRIGGER trg_audit_fares
AFTER UPDATE ON Fares
FOR EACH ROW
BEGIN
    IF NOT (OLD.PeakFareAmount <=> NEW.PeakFareAmount) OR NOT (OLD.OffPeakFareAmount <=> NEW.OffPeakFareAmount) THEN
        INSERT INTO AuditLog (TableName, RecordID, Action, OldValue, NewValue, ChangedBy)
        VALUES ('Fares', OLD.FareID, 'UPDATE',
                CONCAT('Peak=', IFNULL(OLD.PeakFareAmount, 'NULL'), ', OffPeak=', IFNULL(OLD.OffPeakFareAmount, 'NULL')),
                CONCAT('Peak=', IFNULL(NEW.PeakFareAmount, 'NULL'), ', OffPeak=', IFNULL(NEW.OffPeakFareAmount, 'NULL')),
                USER());
    END IF;
END$$

CREATE TRIGGER trg_audit_transactions
AFTER INSERT ON Transactions
FOR EACH ROW
FOLLOWS trg_transactions_after_insert
BEGIN
    INSERT INTO AuditLog (TableName, RecordID, Action, OldValue, NewValue, ChangedBy)
    VALUES ('Transactions', NEW.TransactionID, 'INSERT', NULL,
            CONCAT(NEW.Type, ' of ', NEW.Amount, ' on wallet ', NEW.WalletID), USER());
END$$

CREATE TRIGGER trg_audit_users
AFTER UPDATE ON Users
FOR EACH ROW
BEGIN
    IF NOT (OLD.Role <=> NEW.Role) THEN
        INSERT INTO AuditLog (TableName, RecordID, Action, OldValue, NewValue, ChangedBy)
        VALUES ('Users', OLD.UserID, 'UPDATE', CONCAT('Role=', OLD.Role), CONCAT('Role=', NEW.Role), USER());
    END IF;
    IF NOT (OLD.Email <=> NEW.Email) THEN
        INSERT INTO AuditLog (TableName, RecordID, Action, OldValue, NewValue, ChangedBy)
        VALUES ('Users', OLD.UserID, 'UPDATE', CONCAT('Email=', OLD.Email), CONCAT('Email=', NEW.Email), USER());
    END IF;
    IF NOT (OLD.PhoneEnc <=> NEW.PhoneEnc) THEN
        INSERT INTO AuditLog (TableName, RecordID, Action, OldValue, NewValue, ChangedBy)
        VALUES ('Users', OLD.UserID, 'UPDATE', 'Phone (encrypted)', 'Phone changed', USER());
    END IF;
END$$

DELIMITER ;

-- #####################################################################
-- c ii) VIEWS: each user group sees its own slice of the data
-- #####################################################################

-- Passengers (and operators): public route information, no personal data
CREATE VIEW v_passenger_routes AS
SELECT r.RouteID,
       r.RouteName,
       s1.StopName          AS Origin,
       s2.StopName          AS Destination,
       r.Status,
       f.OffPeakFareAmount  AS OffPeakFare,
       f.PeakFareAmount     AS PeakFare,
       f.PeakHours,
       (SELECT COUNT(*) FROM RouteStops rs WHERE rs.RouteID = r.RouteID) AS Stops,
       (SELECT GROUP_CONCAT(TIME_FORMAT(sc.DepartureTime, '%H:%i') ORDER BY sc.DepartureTime SEPARATOR ', ')
          FROM Schedules sc WHERE sc.RouteID = r.RouteID) AS Departures
FROM Routes r
JOIN Stops s1 ON s1.StopID = r.StartStopID
JOIN Stops s2 ON s2.StopID = r.EndStopID
LEFT JOIN Fares f ON f.RouteID = r.RouteID;

-- Operators: the fleet and how busy each bus is
CREATE VIEW v_operator_fleet AS
SELECT b.BusID,
       b.PlateNumber,
       o.OperatorName,
       b.Capacity,
       b.Status,
       COUNT(sc.ScheduleID) AS ScheduledDepartures
FROM Buses b
JOIN Operators o ON o.OperatorID = b.OperatorID
LEFT JOIN Schedules sc ON sc.BusID = b.BusID
GROUP BY b.BusID, b.PlateNumber, o.OperatorName, b.Capacity, b.Status;

-- Everyone: service notices, without who posted them
CREATE VIEW v_service_updates AS
SELECT su.UpdateID,
       su.DatePosted,
       r.RouteName,
       b.PlateNumber,
       o.OperatorName,
       su.Message
FROM ServiceUpdates su
LEFT JOIN Routes r    ON r.RouteID = su.RouteID
LEFT JOIN Buses b     ON b.BusID = su.BusID
LEFT JOIN Operators o ON o.OperatorID = su.OperatorID;

-- Auditors: money totals per wallet, no email or phone
CREATE VIEW v_wallet_summary AS
SELECT w.WalletID,
       u.FullName,
       w.Balance,
       COALESCE(SUM(CASE WHEN t.Type = 'TopUp' THEN t.Amount END), 0) AS TotalTopUps,
       COALESCE(SUM(CASE WHEN t.Type = 'Fare'  THEN t.Amount END), 0) AS TotalFares,
       COUNT(t.TransactionID) AS Transactions,
       MAX(t.TransactionDate) AS LastActivity
FROM Wallets w
JOIN Users u ON u.UserID = w.UserID
LEFT JOIN Transactions t ON t.WalletID = w.WalletID
GROUP BY w.WalletID, u.FullName, w.Balance;

-- #####################################################################
-- d) STORED PROCEDURES
-- #####################################################################
DELIMITER $$

-- Without parameters: today's trips
CREATE PROCEDURE sp_todays_trips()
BEGIN
    SELECT t.TripID,
           u.FullName      AS Passenger,
           r.RouteName,
           b.PlateNumber,
           TIME_FORMAT(t.TripDate, '%H:%i') AS DepartureTime,
           t.Status
    FROM Trips t
    JOIN Users u  ON u.UserID = t.UserID
    JOIN Routes r ON r.RouteID = t.RouteID
    JOIN Buses b  ON b.BusID = t.BusID
    WHERE DATE(t.TripDate) = CURDATE()
    ORDER BY t.TripDate;
END$$

-- With IN and OUT parameters: top up a wallet and return the new balance
CREATE PROCEDURE sp_topup_wallet(IN p_wallet_id INT, IN p_amount DECIMAL(10,2), OUT p_new_balance DECIMAL(10,2))
BEGIN
    IF p_amount IS NULL OR p_amount <= 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Top-up amount must be greater than zero';
    END IF;

    IF NOT EXISTS (SELECT 1 FROM Wallets WHERE WalletID = p_wallet_id) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Wallet not found';
    END IF;

    INSERT INTO Transactions (WalletID, TripID, Type, Amount) VALUES (p_wallet_id, NULL, 'TopUp', p_amount);

    SELECT Balance INTO p_new_balance FROM Wallets WHERE WalletID = p_wallet_id;
END$$

-- With one IN parameter: all trips on a route
CREATE PROCEDURE sp_trips_by_route(IN p_route_id INT)
BEGIN
    SELECT t.TripID,
           u.FullName  AS Passenger,
           b.PlateNumber,
           t.TripDate,
           t.Status
    FROM Trips t
    JOIN Users u ON u.UserID = t.UserID
    JOIN Buses b ON b.BusID = t.BusID
    WHERE t.RouteID = p_route_id
    ORDER BY t.TripDate;
END$$

DELIMITER ;

-- #####################################################################
-- c iii) AUTOMATED BACKUP: snapshot every wallet balance.
-- Every minute for the demo; file 2 (3.5) switches it to daily.
-- #####################################################################
CREATE EVENT ev_backup_wallets
ON SCHEDULE EVERY 1 MINUTE STARTS CURRENT_TIMESTAMP
DO
    INSERT INTO WalletsBackup (WalletID, UserID, Balance)
    SELECT WalletID, UserID, Balance FROM Wallets;

-- Done. Quick check:
SELECT 'e_bus_adv ready' AS Status,
       (SELECT COUNT(*) FROM Routes)       AS Routes,
       (SELECT COUNT(*) FROM Buses)        AS Buses,
       (SELECT COUNT(*) FROM Users)        AS Users,
       (SELECT COUNT(*) FROM Trips)        AS Trips,
       (SELECT COUNT(*) FROM Transactions) AS Transactions;
