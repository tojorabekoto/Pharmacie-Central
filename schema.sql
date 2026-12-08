create database pharmacie;
use pharmacie;

-- create table admin(
--     id int primary key auto_increment,
--     nom varchar(50) not null,
--     prenom varchar(50) not null,
--     email varchar(100) not null unique,
--     mot_de_passe varchar(255) not null
-- );

-- le tables essentiels :

create table user(
    id int primary key auto_increment,
    nom varchar(50) not null,
    prenom varchar(50) not null,
    email varchar(100) not null unique,
    mot_de_passe varchar(255) not null
);

create table medicament(
    id int primary key auto_increment,
    nom varchar(50) not null,
    prix decimal(10,2) not null,
    quantite int not null
);

create table commande(
    id int primary key auto_increment,
    user_id int not null,
    date_commande datetime not null,
    total decimal(10,2) not null,
    foreign key (user_id) references user(id)
);

create table commande_medicament(
    id int primary key auto_increment,
    commande_id int not null,
    medicament_id int not null,
    quantite int not null,
    primary key (commande_id, medicament_id),
    foreign key (commande_id) references commande(id),
    foreign key (medicament_id) references medicament(id)
);

-- role et permission user


