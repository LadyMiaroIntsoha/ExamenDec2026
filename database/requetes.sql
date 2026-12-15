-- 1. Liste par jour des motos et du livreur correspondant
SELECT a.date_jour,
    m.immatriculation AS moto,
    l.nom AS livreur
FROM affectation a 
JOIN moto m ON m.id = a.moto_id
JOIN livreur l ON l.id = a.livreur_id
ORDER BY a.date_jour, m.immatriculation;

--1.a Colonne « kilomètres effectués »
SELECT a.date_jour,
    m.immatriculation AS moto,
    l.nom AS livreur,
    COALESCE(SUM(tr.distance_km), 0) AS km_effectues
FROM affectation a 
JOIN moto m ON m.id = a.moto_id
JOIN livreur l ON l.id = a.livreur_id
LEFT JOIN tournee t ON t.affectation_id = a.id
LEFT JOIN trajet tr ON tr.id = t.trajet_id
GROUP BY a.id, a.date_jour, m.immatriculation, l.nom
ORDER BY a.date_jour, m.immatriculation;

--1.b Colonne « montant recette »
SELECT a.date_jour,
    m.immatriculation AS moto,
    l.nom AS livreur,
    COALESCE(SUM(tr.distance_km), 0) AS km_effectues,
    COALESCE(SUM(t.recette), 0) AS recette
FROM affectation a 
JOIN moto m ON m.id = a.moto_id
JOIN livreur l ON l.id = a.livreur_id
LEFT JOIN tournee t ON t.affectation_id = a.id
LEFT JOIN trajet tr ON tr.id = t.trajet_id
GROUP BY a.id, a.date_jour, m.immatriculation, l.nom
ORDER BY a.date_jour, m.immatriculation;

--1.c Colonne « montant carburant »
SELECT a.date_jour,
    m.immatriculation AS moto,
    l.nom AS livreur,
    COALESCE(SUM(tr.distance_km), 0) AS km_effectues,
    COALESCE(SUM(t.recette), 0) AS recette,
    COALESCE(SUM(t.carburant), 0) AS carburant
FROM affectation a 
JOIN moto m ON m.id = a.moto_id
JOIN livreur l ON l.id = a.livreur_id
LEFT JOIN tournee t ON t.affectation_id = a.id
LEFT JOIN trajet tr ON tr.id = t.trajet_id
GROUP BY a.id, a.date_jour, m.immatriculation, l.nom
ORDER BY a.date_jour, m.immatriculation;

--2. Total du montant bénéfice par moto, avec bénéfice = recette − carburant
SELECT m.immatriculation AS moto,
    COALESCE(SUM(t.recette - t.carburant), 0) AS benefice
FROM moto m
LEFT JOIN affectation a ON a.moto_id = m.id
LEFT JOIN tournee t ON t.affectation_id = a.id
GROUP BY m.id, m.immatriculation
ORDER BY benefice DESC;


--3. Total du montant bénéfice par jour
SELECT a.date_jour,
    SUM(t.recette - t.carburant) AS benefice
FROM affectation a
JOIN tournee t ON t.affectation_id = a.ID
GROUP BY a.date_jour
ORDER BY a.date_jour;

--4. Tournées les plus rentables par jour
SELECT *
FROM (
    SELECT a.date_jour,
           t.id              AS tournee_id,
           m.immatriculation AS moto,
           l.nom             AS livreur,
           t.recette,
           t.carburant,
           t.recette - t.carburant AS benefice,
           1 + (SELECT COUNT(*)
                FROM tournee t2
                JOIN affectation a2 ON a2.id = t2.affectation_id
                WHERE a2.date_jour = a.date_jour
                  AND t2.recette - t2.carburant > t.recette - t.carburant) AS rang
    FROM tournee t
    JOIN affectation a ON a.id = t.affectation_id
    JOIN moto    m ON m.id = a.moto_id
    JOIN livreur l ON l.id = a.livreur_id
) x
WHERE rang = 1
ORDER BY date_jour;