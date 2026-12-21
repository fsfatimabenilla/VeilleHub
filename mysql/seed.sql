
USE veillehub;



INSERT INTO formateurs (nom_complet, email)
VALUES
('Abdeladim Abid', 'abdeladimabid@gmail.com'),
('Soufiane Boushaba', 'soufianeboushaba@gmail.com'),
('Achraf Chaoub', 'achrafchaoub@gmail.com'),
('Houssni OUCHAD', 'houssniouchad@gmail.com');



INSERT INTO sujets
(titre, categorie, difficulte, description, formateur_id)
VALUES
('HTML et CSS', 'front', 1,
 'Structure des pages web et mise en forme avec CSS.', 1),

('JavaScript et DOM', 'front', 2,
 'Manipulation du DOM, événements et interactions dynamiques.', 2),

('JavaScript asynchrone', 'front', 3,
 'Promises, fetch, async et await.', 2),

('PHP : Les fondamentaux', 'back', 1,
 'Variables, conditions, boucles et fonctions en PHP.', 3),

('PHP et formulaires', 'back', 2,
 'Traitement des formulaires et validation des données.', 4),

('MySQL et SQL', 'bdd', 1,
 'Création des bases de données et manipulation des tables.', 1),

('Les jointures SQL', 'bdd', 2,
 'Utilisation de INNER JOIN, LEFT JOIN et GROUP BY.', 2),

('Docker', 'outils', 2,
 'Gestion des conteneurs et des environnements de développement.', 3),

('Git et GitHub', 'outils', 1,
 'Gestion des versions, branches et collaboration.', 4),

('Communication et travail en équipe', 'soft_skills', 2,
 'Communication professionnelle et collaboration en équipe.', 1);




INSERT INTO apprenants (nom_complet, email, nom_classe)
VALUES
('Aamr El Gadiri', 'aamrelgadiri@gmail.com', 'A1'),
('Aimane Choukri', 'aimanechoukri@gmail.com', 'A1'),
('Anass Aouji', 'anassaouji@gmail.com', 'A1'),
('Aya Lamzoudi', 'ayalamzoudi@gmail.com', 'A1'),
('Aymane Chokri', 'aymanechokri@gmail.com', 'A1'),
('Bouchra Ramzi', 'bouchraramzi@gmail.com', 'A1'),
('Fatimaezzahra Benilla', 'fatimaezzahrabenilla@gmail.com', 'A1'),
('Fayza Benjaa', 'fayzabenjaa@gmail.com', 'A1'),
('Gouroud Abdelghani', 'gouroudabdelghani@gmail.com', 'A1'),
('Hamza Hakkache', 'hamzahakkache@gmail.com', 'A1'),
('Hamza Ouchtahricht', 'hamzaouchtahricht@gmail.com', 'A1'),
('Ikram Arbaoui', 'ikramarbaoui@gmail.com', 'A1'),
('Jendade Sara', 'jendadesara@gmail.com', 'A1'),
('Lahcen Ait Zetta', 'lahcenaitzetta@gmail.com', 'A1'),
('Meriame Essiass', 'meriameessiass@gmail.com', 'A1'),
('Mohamed Qaddoura', 'mohamedqaddoura@gmail.com', 'A1'),
('Raya Said', 'rayasaid@gmail.com', 'A1'),
('Salma Aboueljad', 'salmaaboueljad@gmail.com', 'A1'),
('Samiya Ait Ahmed', 'samiyaaitahmed@gmail.com', 'A1'),
('Younes Wardi', 'youneswardi@gmail.com', 'A1'),
('Youssef It Salah', 'youssefitsalah@gmail.com', 'A1'),
('Youssef Oudada', 'youssefoudada@gmail.com', 'A1'),
('Zakaria Eddich', 'zakariaeddich@gmail.com', 'A1');



INSERT INTO presentations
(apprenant_id, sujet_id, date_presentation, note)
VALUES
(1, 1, '2026-12-15', 16.50),
(2, 2, '2026-12-15', 14.00),
(3, 3, '2026-12-16', 17.00),
(4, 4, '2026-12-16', NULL),
(5, 5, '2026-12-17', 15.50),
(6, 6, '2026-12-17', 18.00),
(7, 7, '2026-12-18', NULL),
(8, 8, '2026-12-18', 16.00),
(9, 1, '2026-12-19', 13.50),
(10, 2, '2026-12-19', 15.00),
(11, 3, '2026-12-20', NULL),
(12, 5, '2026-12-20', 17.50),
(13, 6, '2026-12-21', 14.50),
(14, 7, '2026-12-21', 16.00),
(15, 8, '2026-12-21', 18.50);
