
PRAGMA foreign_keys = ON;

BEGIN TRANSACTION;

-- =====================================
-- 1. UTILISATEURS
-- =====================================

INSERT INTO user (id, nom, prenom, email, mot_de_passe) VALUES
(1, 'Alice', 'Alice', 'admin@pharmacie.mg', '$2y$12$Z3rE4bZrQciuih5eOtgiTeNB8znBvsY2nXRDDsyud3C/fQhlFA61O'),
(2, 'Raly', 'Tonia', 'tonia@pharmacie.mg', '$2y$12$HYtNp/p0Csn72vdNZNb9WeZqLI7XITHjoilFcmfZ3N7u/rzpfMuaG'),
(3, 'Andry', 'Pal', 'pal@pharmacie.mg', '$2y$12$M.u/wZ85sM0/MtIjk7r4duZerx6Xeu7Le3I9PZocyD30278cwz90G'),
(4, 'Pista', 'Camilla', 'camilla@pharmacie.mg', '$2y$12$TMTp.YhIkJ/v.d067Q5QBuXcZjoBNaUyr7vbqhDQzXzJC9zs5AstS');

-- Comptes fictifs du jeu de démonstration.
UPDATE user SET email_verified_at = CURRENT_TIMESTAMP WHERE id IN (1, 2, 3, 4);

-- =====================================
-- 2. ROLES
-- =====================================

INSERT INTO role (id, nom) VALUES
(1, 'administrateur'),
(2, 'utilisateur'),
(3, 'gestionnaire'),
(4, 'visiteur');

-- =====================================
-- 3. USER ROLE
-- =====================================

INSERT INTO user_role (user_id, role_id) VALUES
(1, 1),
(2, 2),
(3, 4),
(4, 3);

-- =====================================
-- 4. PERMISSIONS
-- =====================================

INSERT INTO permission (id, nom) VALUES
(1, 'gerer_utilisateurs'),
(2, 'gerer_roles'),
(3, 'gerer_medicaments'),
(4, 'gerer_categories'),
(5, 'gerer_fournisseurs'),
(6, 'gerer_stock'),
(7, 'gerer_commandes'),
(8, 'consulter_medicaments'),
(9, 'consulter_commandes'),
(10, 'acces_admin'),
(11, 'superviser_commandes');

-- =====================================
-- 5. ROLE PERMISSION
-- =====================================

-- Administrateur : toutes les permissions
INSERT INTO role_permission (role_id, permission_id)
SELECT 1, id FROM permission;

-- Utilisateur : consulter les médicaments et gérer ses commandes
INSERT INTO role_permission (role_id, permission_id) VALUES
(2, 8),
(2, 7);

-- Gestionnaire : gérer les médicaments, le stock et les commandes
INSERT INTO role_permission (role_id, permission_id) VALUES
(3, 3),
(3, 4),
(3, 5),
(3, 6),
(3, 7),
(3, 8),
(3, 9),
(3, 11);

-- Visiteur : consultation uniquement
INSERT INTO role_permission (role_id, permission_id) VALUES
(4, 8),
(4, 9);

-- =====================================
-- 6. CATEGORIES
-- =====================================

INSERT INTO categorie (id, nom, description) VALUES
(1, 'Antalgiques', 'Medicaments contre la douleur'),
(2, 'Antibiotiques', 'Medicaments contre les infections bacteriennes'),
(3, 'Vitamines', 'Complements vitaminiques'),
(4, 'Antiseptiques', 'Produits pour desinfecter');

-- =====================================
-- 7. FOURNISSEURS
-- =====================================

INSERT INTO fournisseur (id, nom, email, telephone) VALUES
(1, 'Pharma Distribution', 'contact@pharmadist.mg', '0340000001'),
(2, 'Medicament Plus', 'contact@medplus.mg', '0340000002'),
(3, 'Sante Madagascar', 'contact@sante.mg', '0340000003');

-- =====================================
-- 8. MEDICAMENTS
-- =====================================

INSERT INTO medicament
(id, nom, description, prix, fournisseur_id, categorie_id)
VALUES
(1, 'Paracetamol 500mg', 'Antalgique et antipyrétique', 1000, 1, 1),
(2, 'Amoxicilline 500mg', 'Antibiotique', 2500, 2, 2),
(3, 'Vitamine C 1000mg', 'Vitamine C', 1500, 3, 3),
(4, 'Betadine', 'Antiseptique cutane', 5000, 1, 4),
(5, 'Ibuprofene 400mg', 'Antalgique et anti-inflammatoire', 2000, 2, 1);

-- =====================================
-- 9. LOTS
-- =====================================

INSERT INTO lot
(id, medicament_id, number_lot, date_fabrication,
 date_expiration, quantite)
VALUES
(1, 1, 'PARA001', '2026-01-01', '2028-01-01', 100),
(2, 1, 'PARA002', '2026-03-01', '2028-03-01', 200),
(3, 2, 'AMOX001', '2026-02-01', '2027-12-01', 80),
(4, 3, 'VITC001', '2026-01-15', '2028-01-15', 150),
(5, 4, 'BETA001', '2026-02-10', '2027-10-10', 50),
(6, 5, 'IBU001', '2026-03-10', '2028-03-10', 120);

-- =====================================
-- 10. COMMANDES
-- =====================================

INSERT INTO client (id, nom, prenom, email)
SELECT id, nom, prenom, email FROM user WHERE id IN (2, 3);

INSERT INTO "Order"
(id, client_id, date_commande)
VALUES
(1, 3, '2026-12-01 09:30:00'),
(2, 2, '2026-12-02 14:15:00');

-- =====================================
-- 11. COMMANDE MEDICAMENT
-- =====================================

INSERT INTO OrderLine
(commande_id, medicament_id, unit_price, quantite)
VALUES
(1, 1, 1000, 2),
(1, 2, 2500, 5),
(2, 3, 1500, 3),
(2, 5, 2000, 2);

COMMIT;
