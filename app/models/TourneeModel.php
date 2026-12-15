<?php

namespace app\models;

use DateTime;

class TourneeModel
{
	public function __construct(private $db) {}

	/**
	 * Contrôle puis enregistre une tournée.
	 * @return string[] la liste des erreurs (vide = enregistrée)
	 */
	public function creer(array $d): array
	{
		$erreurs = [];

		$motoId    = (int) $d['moto_id'];
		$livreurId = (int) $d['livreur_id'];
		$trajetId  = (int) $d['trajet_id'];
		$debut     = DateTime::createFromFormat('Y-m-d\TH:i', $d['debut']);
		$fin       = DateTime::createFromFormat('Y-m-d\TH:i', $d['fin']);

		// --- Contrôles sur les champs
		if (!$motoId || !$livreurId || !$trajetId) {
			$erreurs[] = "Choisissez une moto, un livreur et un trajet (dépôt -> zone).";
		}
		if (!$debut || !$fin) {
			$erreurs[] = "Date et heure de début et de fin obligatoires.";
		} elseif ($fin <= $debut) {
			$erreurs[] = "La fin de la tournée doit être postérieure au début.";
		}
		if (!is_numeric($d['recette']) || $d['recette'] < 0) {
			$erreurs[] = "La recette doit être un nombre positif ou nul.";
		}
		if (!is_numeric($d['carburant']) || $d['carburant'] < 0) {
			$erreurs[] = "Le carburant doit être un nombre positif ou nul.";
		}
		if ($erreurs) {
			return $erreurs;
		}

		$jour     = $debut->format('Y-m-d');
		$debutSql = $debut->format('Y-m-d H:i:s');
		$finSql   = $fin->format('Y-m-d H:i:s');

		// --- Contrôle : un livreur ne change pas de moto en cours de journée
		$aff = $this->db->fetchRow(
			"SELECT a.id, a.livreur_id, l.nom
			 FROM affectation a JOIN livreur l ON l.id = a.livreur_id
			 WHERE a.date_jour = ? AND a.moto_id = ?",
			[$jour, $motoId]
		);
		$affectationId = $aff['id'] ?? null;      // null si la moto n'a pas encore de livreur ce jour-là

		if ($affectationId && (int) $aff['livreur_id'] !== $livreurId) {
			$erreurs[] = "Ce jour-là, cette moto est déjà confiée à " . $aff['nom'] . ".";
		}
		$autre = $this->db->fetchRow(
			"SELECT m.immatriculation FROM affectation a JOIN moto m ON m.id = a.moto_id
			 WHERE a.date_jour = ? AND a.livreur_id = ? AND a.moto_id <> ?",
			[$jour, $livreurId, $motoId]
		);
		if (($autre['immatriculation'] ?? null) !== null) {
			$erreurs[] = "Ce jour-là, ce livreur utilise déjà la moto " . $autre['immatriculation'] . " : il ne peut pas changer de moto.";
		}

		// --- Contrôle : pas de chevauchement avec une autre tournée de la même moto
		if ($affectationId && $this->db->fetchField(
			"SELECT 1 FROM tournee WHERE affectation_id = ? AND debut < ? AND fin > ?",
			[$affectationId, $finSql, $debutSql]
		)) {
			$erreurs[] = "Cette tournée chevauche une autre tournée de la même moto.";
		}
		if ($erreurs) {
			return $erreurs;
		}

		// --- Enregistrement (affectation du jour créée si besoin)
		if (!$affectationId) {
			$this->db->runQuery(
				"INSERT INTO affectation (date_jour, moto_id, livreur_id) VALUES (?, ?, ?)",
				[$jour, $motoId, $livreurId]
			);
			$affectationId = $this->db->lastInsertId();
		}
		$this->db->runQuery(
			"INSERT INTO tournee (affectation_id, trajet_id, debut, fin, recette, carburant)
			 VALUES (?, ?, ?, ?, ?, ?)",
			[$affectationId, $trajetId, $debutSql, $finSql, $d['recette'], $d['carburant']]
		);
		return [];
	}
}