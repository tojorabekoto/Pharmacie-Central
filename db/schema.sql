-- create database pharmacie;
-- use pharmacie;

PRAGMA foreign_keys = ON;

-- user / role et permission 

create table user(
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom varchar(50) not null,
    prenom varchar(50) not null,
    email varchar(100) not null unique,
    mot_de_passe varchar(255) not null
);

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

create table commande(
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    client_id int not null,
    date_commande TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    total REAL NOT NULL DEFAULT 0,
    foreign key (client_id) references client(id) ON DELETE CASCADE
);

create table commande_medicament(
    -- id INTEGER PRIMARY KEY AUTOINCREMENT,
    commande_id int not null,
    medicament_id int not null,
    prix_unitaire REAL NOT NULL CHECK (prix_unitaire >= 0),
    quantite INTEGER NOT NULL DEFAULT 0 CHECK (quantite > 0),
    primary key (commande_id, medicament_id),
    foreign key (commande_id) references commande(id) ON DELETE CASCADE,
    foreign key (medicament_id) references medicament(id) ON DELETE CASCADE
);


