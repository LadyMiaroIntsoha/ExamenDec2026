INSERT INTO moto (immatriculation, modele) VALUES
    ('1234 TBA', 'Honda CG 123'),
    ('5678 TAB', 'Yamaha YBR 125'),
    ('9012 TBC', 'Honda CG 125'),
    ('3456 TBD', 'Bajaj Boxer 150');

INSERT INTO livreur (nom) VALUES
    ('RAKOTO Jean'),
    ('RASOA Hanta'),
    ('RANDRIA Tojo'),
    ('RABE Mamy');

INSERT INTO depot (nom) VALUES
    ('Dépôt Ankorondrano'),
    ('Dépôt Isotry');

INSERT INTO zone (nom) VALUES
    ('Analakely'),
    ('Ivandry'),
    ('Andravoahangy'),
    ('Ambohijatovo');

INSERT INTO trajet (depot_id, zone_id, distance_km) VALUES
    (1, 1, 12),
    (1, 2, 8),
    (1, 3, 14),
    (1, 4, 16),
    (2, 1, 7),
    (2, 2, 18),
    (2, 3, 6),
    (2, 4, 9);