PRAGMA foreign_keys = ON;
BEGIN IMMEDIATE;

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

-- Les anciennes commandes n’enregistraient ni propriétaire ni statut.
INSERT INTO "Order" (id, client_id, date_commande)
SELECT id, client_id, date_commande FROM commande;

INSERT INTO OrderLine (commande_id, medicament_id, unit_price, quantite)
SELECT commande_id, medicament_id, prix_unitaire, quantite FROM commande_medicament;

DROP TABLE commande_medicament;
DROP TABLE commande;

INSERT OR IGNORE INTO permission (nom) VALUES ('superviser_commandes');

INSERT OR IGNORE INTO role_permission (role_id, permission_id)
SELECT role.id, permission.id
FROM role CROSS JOIN permission
WHERE role.nom IN ('gestionnaire', 'administrateur')
  AND permission.nom = 'superviser_commandes';

-- Les anciens formulaires d'inscription ne donnaient aucun rôle.
INSERT INTO user_role (user_id, role_id)
SELECT user.id, role.id FROM user CROSS JOIN role
WHERE role.nom = 'utilisateur'
  AND NOT EXISTS (SELECT 1 FROM user_role WHERE user_role.user_id = user.id);

COMMIT;
