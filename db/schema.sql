-- create database pharmacie;
-- use pharmacie;

PRAGMA foreign_keys = ON;

-- user / role et permission 

create table user(
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom varchar(50) not null,
    prenom varchar(50) not null,
    email varchar(100) not null unique,
    mot_de_passe varchar(255) not null,
    email_verified_at TEXT,
    pending_email TEXT,
    email_token_hash TEXT,
    email_token_expires_at INTEGER,
    email_token_sent_at INTEGER
);

CREATE UNIQUE INDEX user_email_token_hash_idx ON user(email_token_hash);

CREATE TABLE password_resets (
    id INTEGER PRIMARY KEY,
    email TEXT NOT NULL,
    token_hash TEXT NOT NULL,
    expires_at TEXT NOT NULL
);

CREATE TRIGGER user_email_clear_password_resets AFTER UPDATE OF email ON user
WHEN OLD.email <> NEW.email
BEGIN
    DELETE FROM password_resets WHERE email IN (OLD.email, NEW.email);
END;

create table role(
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom varchar(50) not null unique
);

create table user_role(
    -- id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id int not null,
    role_id int not null,
    primary key (user_id, role_id),
    foreign key (user_id) references user(id) ON DELETE CASCADE,
    foreign key (role_id) references role(id) ON DELETE CASCADE
);

create table permission(
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom varchar(50) not null unique
);

create table role_permission(
    -- id INTEGER PRIMARY KEY AUTOINCREMENT,
    role_id int not null,
    permission_id int not null,
    primary key (role_id, permission_id),
    foreign key (role_id) references role(id) ON DELETE CASCADE,
    foreign key (permission_id) references permission(id) ON DELETE CASCADE
);

-- le tables essentiels pour gestion pharmacie:

create table categorie(
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom varchar(50) not null,
    description varchar(255)
);

create table fournisseur(
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom varchar(50) not null,
    email varchar(100) not null unique,
    telephone varchar(20) not null
);

create table medicament(
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom varchar(50) not null,
    description varchar(255),
    prix REAL NOT NULL CHECK (prix >= 0),
    -- quantite INTEGER NOT NULL DEFAULT 0 CHECK (quantite > 0),
    fournisseur_id int not null,
    categorie_id int not null,
    foreign key (fournisseur_id) references fournisseur(id) ON DELETE CASCADE,
    foreign key (categorie_id) references categorie(id) ON DELETE CASCADE
);

create table lot(
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    medicament_id int not null,
    number_lot varchar(255) not null,
    date_fabrication TEXT NOT NULL,
    date_expiration TEXT NOT NULL,
    quantite INTEGER NOT NULL DEFAULT 0 CHECK (quantite > 0),
    UNIQUE (medicament_id, number_lot),
    foreign key (medicament_id) references medicament(id) ON DELETE CASCADE
);

create table client(
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom varchar(50) not null,
    prenom varchar(50) not null,
    email varchar(100),
    telephone varchar(20)
);

create table "Order"(
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    client_id int not null,
    user_id INTEGER,
    date_commande TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    status TEXT NOT NULL DEFAULT 'draft' CHECK (status IN ('draft', 'validated', 'delivered', 'cancelled')),
    total REAL NOT NULL DEFAULT 0 CHECK (total >= 0),
    foreign key (client_id) references client(id) ON DELETE CASCADE,
    foreign key (user_id) references user(id) ON DELETE SET NULL
);

create table OrderLine(
    commande_id int not null,
    medicament_id int not null,
    unit_price REAL NOT NULL CHECK (unit_price >= 0),
    quantite INTEGER NOT NULL CHECK (typeof(quantite) = 'integer' AND quantite > 0),
    primary key (commande_id, medicament_id),
    foreign key (commande_id) references "Order"(id) ON DELETE CASCADE,
    foreign key (medicament_id) references medicament(id) ON DELETE RESTRICT
);

CREATE INDEX order_user_idx ON "Order"(user_id);
CREATE INDEX order_client_idx ON "Order"(client_id);
CREATE INDEX order_line_medicament_idx ON OrderLine(medicament_id);

CREATE TRIGGER order_line_insert_total AFTER INSERT ON OrderLine
BEGIN
    UPDATE "Order"
    SET total = (SELECT SUM(quantite * unit_price) FROM OrderLine WHERE commande_id = NEW.commande_id)
    WHERE id = NEW.commande_id;
END;

CREATE TRIGGER order_line_update_total AFTER UPDATE ON OrderLine
BEGIN
    UPDATE "Order"
    SET total = COALESCE((SELECT SUM(quantite * unit_price) FROM OrderLine WHERE commande_id = "Order".id), 0)
    WHERE id IN (OLD.commande_id, NEW.commande_id);
END;

CREATE TRIGGER order_line_delete_total AFTER DELETE ON OrderLine
BEGIN
    UPDATE "Order"
    SET total = COALESCE((SELECT SUM(quantite * unit_price) FROM OrderLine WHERE commande_id = OLD.commande_id), 0)
    WHERE id = OLD.commande_id;
END;


