USE veillehub;
INSERT INTO formateurs (nom, prenom, email) VALUES
('boushaba', 'Soufiane', 'Soufiane@gmail.com'),
('OUCHAD', 'Houssni', 'Houssni@gmail.com'),
('Abid', 'Abdeladim', 'Abdeladim@gmail.com');


INSERT INTO apprenants (nom, prenom, email, classe) VALUES
('Amrani', 'Mohamed', 'mohamed@gmail.com', 'A1'),
('Idrissi', 'Salma', 'salma@gmail.com', 'A1'),
('Bennani', 'Omar', 'omar@gmail.com', 'A1'),
('Alaoui', 'Nadia', 'nadia@gmail.com', 'A1'),
('Fassi', 'Yassine', 'yassine@gmail.com', 'A1'),
('Tazi', 'Imane', 'imane@gmail.com', 'A1'),
('Chraibi', 'Hamza', 'hamza@gmail.com', 'A1'),
('Mansouri', 'Sara', 'sara2@gmail.com', 'A1'),
('Rami', 'Anas', 'anas@gmail.com', 'A1'),
('Saidi', 'Hajar', 'hajar@gmail.com', 'A1'),
('Ziani', 'Bilal', 'bilal@gmail.com', 'A1'),
('Naciri', 'Aya', 'aya@gmail.com', 'A1');



INSERT INTO sujets
(titre, categorie, difficulte, description_sujet, date_sujet, formateurs_id)
VALUES
('Introduction HTML', 'front', 1, 'Les bases HTML', CURRENT_DATE, 1),
('CSS Flexbox', 'front', 2, 'Mise en page Flexbox', CURRENT_DATE, 1),
('JavaScript ES6', 'front', 2, 'Les bases ES6', CURRENT_DATE, 2),
('PHP Basics', 'back', 1, 'Introduction PHP', CURRENT_DATE, 2),
('Laravel', 'back', 3, 'Framework Laravel', CURRENT_DATE, 3),
('MySQL', 'bdd', 2, 'Gestion des bases de données', CURRENT_DATE, 1),
('Docker', 'outils', 3, 'Conteneurisation', CURRENT_DATE, 3),
('Git et GitHub', 'outils', 1, 'Gestion de versions', CURRENT_DATE, 2),
('Communication', 'soft_skills', 1, 'Communication professionnelle', CURRENT_DATE, 3),
('Sécurité Web', 'back', 3, 'Sécurité des applications web', CURRENT_DATE, 1);

INSERT INTO presentations
(sujet_id, apprenant_id, date_presentation, note, feedback)
VALUES
(1, 1, '2026-12-01', 16, 'Bon travail'),
(1, 2, '2026-12-02', 18, 'Excellent'),
(2, 3, '2026-12-03', 14, 'Peut mieux faire'),
(2, 4, '2026-12-04', 17, 'Très bien'),
(3, 5, '2026-12-05', 15, 'Bon travail'),
(3, 6, '2026-12-06', 19, 'Excellent'),
(4, 7, '2026-12-07', 13, 'Effort nécessaire'),
(4, 8, '2026-12-08', 16, 'Bien'),
(5, 9, '2026-12-09', 18, 'Très bien'),
(6, 10, '2026-12-10', 12, 'À améliorer'),
(6, 11, '2026-12-11', 17, 'Bon travail'),
(7, 1, '2026-12-12', 15, 'Bien'),
(7, 2, '2026-12-13', NULL, NULL),
(8, 3, '2026-12-14', NULL, NULL),
(8, 4, '2026-12-15', NULL, NULL);
