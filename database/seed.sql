USE skillhub_db;

INSERT INTO FORMATIONS
(TITRE, DESCRIPTION, CATEGORIE, FORMATEUR, NIVEAU, DUREE, PRIX, DATE_DEBUT, NBRE_PLACES, PHOTO, STATUT)
VALUES
(
    'Développement Web Full Stack',
    'Apprenez à créer des applications web avec HTML, CSS, JavaScript, PHP et MySQL.',
    'Développement Web',
    'Ahmed Benali',
    'Débutant',
    60, 2500.00, '2027-01-15', 20,
    'https://images.unsplash.com/photo-1498050108023-c5249f4df085',
    'Disponible'
),
(
    'UI/UX Design',
    'Découvrez les principes du design UX et apprenez à créer des interfaces modernes avec Figma.',
    'Design',
    'Sara Amrani',
    'Débutant',
    35, 1800.00, '2027-01-20', 15,
    'https://images.unsplash.com/photo-1586717791821-3f44a563fa4c',
    'Disponible'
),
(
    'Python et Data Analysis',
    'Apprenez Python et les bases de l analyse des données.',
    'Data',
    'Youssef Karim',
    'Intermédiaire',
    50, 2200.00, '2027-02-01', 0,
    'https://images.unsplash.com/photo-1526379095098-d400fd0bf935',
    'Complet'
),
(
    'JavaScript Avancé',
    'Maîtrisez les concepts avancés de JavaScript, les API et la programmation asynchrone.',
    'Développement Web',
    'Mehdi Alaoui',
    'Avancé',
    40, 2000.00, '2027-02-10', 12,
    'https://images.unsplash.com/photo-1515879218367-8466d910aaa4',
    'Disponible'
),
(
    'Marketing Digital',
    'Découvrez les stratégies de marketing digital, SEO et réseaux sociaux.',
    'Marketing',
    'Salma Idrissi',
    'Débutant',
    25, 1200.00, '2027-02-15', 18,
    'https://images.unsplash.com/photo-1460925895917-afdab827c52f',
    'Disponible'
),
(
    'Développement Mobile',
    'Découvrez les fondamentaux du développement mobile et la création d applications.',
    'Développement Web',
    'Omar Bennis',
    'Intermédiaire',
    55, 2800.00, '2027-03-01', 10,
    'https://images.unsplash.com/photo-1512941937669-90a1b58e7e9',
    'Disponible'
),
(
    'Cybersécurité',
    'Comprenez les bases de la sécurité informatique et les bonnes pratiques de protection.',
    'Data',
    'Nadia Fassi',
    'Avancé',
    45, 3000.00, '2027-03-10', 0,
    'https://images.unsplash.com/photo-1550751827-4bd374c3f58b',
    'Annulé'
),
(
    'Bases de données SQL',
    'Apprenez à concevoir des bases de données et à maîtriser les requêtes SQL.',
    'Data',
    'Karim Naciri',
    'Débutant',
    30, 1500.00, '2027-03-20', 14,
    'https://images.unsplash.com/photo-1544383835-bda2bc66a55d',
    'Disponible'
);
