<?php

namespace app\models;

class ReferenceModel{
    public function __construct(private $db){}

    public function motos(): array
	{
		return $this->db->fetchAll("SELECT id, immatriculation, modele FROM moto ORDER BY immatriculation");
	}

    public function livreurs(): array{
        return $this->db->fetchAll("SELECT id, nom FROM livreur ORDER BY nom");
    }

    public function trajets(): array{
        return $this->db->fetchAll(
            "SELECT tr.id, d.nom AS depot, z.nom AS zone, tr.distance_km
            FROM trajet tr
            JOIN depot d ON d.id = tr.depot_id
            JOIN zone z ON z.id = tr.zone_id
            ORDER BY d.nom, z.nom"
        );
    }
}

?>