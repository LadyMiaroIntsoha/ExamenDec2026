-- 1. Liste par jour des motos et du livreur correspondant
SELECT a.date_jour,
    m.immatriculation AS moto,
    l.nom AS livreur
FROM affectation a 
JOIN moto m ON m.id = a.moto_id
JOIN livreur l ON l.id = a.livreur_id
ORDER BY a.date_jour, m.immatriculation;