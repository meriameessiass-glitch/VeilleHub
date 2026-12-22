USE veillehub;
INSERT INTO formateur ( Nom , Email) VALUES ('SOUFAINE BOUSHABA' , 'soufaine@gmail.com'),
('abdeladim abid', 'abid@gmail.com'),
('achref bo' , 'achref@gmail.com');

INSERT INTO sujets (Titre, categorie, difficulte, Description, formateur_id)
VALUES
('HTML et CSS', 'front', '1', 'Introduction aux bases de HTML et CSS', 1),

('JavaScript DOM', 'front', '2', 'Manipulation du DOM et gestion des evenements en JavaScript', 1),

('React JS', 'front', '3', 'Creation d interfaces interactives avec React', 3),

('PHP les bases', 'back', '1', 'Introduction au langage PHP et aux variables', 3),

('PHP CRUD', 'back', '2', 'Creation des fonctionnalites CRUD avec PHP et MySQL', 3),

('API REST', 'back', '3', 'Creation et gestion des API REST avec les methodes HTTP', 1),

('SQL les bases', 'bdd', '1', 'Decouverte des requetes SQL et des commandes SELECT', 1),

('Jointures SQL', 'bdd', '2', 'Utilisation des jointures INNER JOIN et LEFT JOIN', 2),

('Git et GitHub', 'outils', '1', 'Gestion des versions avec Git et collaboration sur GitHub', 2),

('Gestion du temps', 'soft_skills', '1', 'Organisation du travail et gestion des priorites', 2),

('Prise de parole', 'soft_skills', '2', 'Techniques de communication et presentation devant un public', 2);
 
INSERT INTO apprenants (Nom, Email) VALUES
('Ahmed ramzi', 'ahmed.alaoui@gmail.com'),
('Sara eddich', 'sara.amrani@gmail.com'),
('Youssef Benali', 'youssef.benali@gmail.com'),
('yassine esais', 'salma.idrissi@gmail.com'),
('Omar tpmi', 'omar.tazi@gmail.com'),
('Imane Berrada', 'imane.berrada@gmail.com'),
('Hamza ramzi', 'hamza.fassi@gmail.com'),
('Nour El Houda', 'nour.elhouda@gmail.com'),
('khadija Chraibi', 'mehdi.chraibi@gmail.com'),
('Aya hadouch', 'aya.mansouri@gmail.com'),
('mohamed elkjraoui', 'anas.bennani@gmail.com'),
('Meryem Zahra', 'meryem.zahra@gmail.com');
INSERT INTO presentation ( date_presentation,note, Feedback, apprenant_id, sujet_id) VALUES
( '2026-12-01', 15, 'Bonne présentation et bonne explication', 1, 1),
( '2026-12-02', 17, 'Très bonne maîtrise du sujet', 2, 2),
( '2026-12-03', 14, 'Quelques erreurs dans les explications', 3, 3),
( '2026-12-04', 16, 'Explication claire et organisée', 4, 4),
( '2026-12-05', 18, 'Excellent travail', 5, 5),
( '2026-12-06', 13, 'Besoin de plus de pratique', 6, 6),
( '2026-12-07', 19, 'Très bonne présentation', 7, 7),
( '2026-12-08', 16, 'Bonne compréhension des relations', 8, 8),
('2026-12-09', 15, 'Présentation satisfaisante', 9, 9),
( '2026-12-10', 17, 'Très bonne explication', 10, 10),
('2026-12-11', 14, 'Quelques points à améliorer', 11, 11);