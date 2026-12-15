<?php

namespace app\controllers;

use app\models\ReferenceModel;
use flight\Engine;
use app\models\TourneeModel;

class TourneeController
{
	protected Engine $app;

	public function __construct($app)
	{
		$this->app = $app;
	}

	public function formulaire(array $old = [], array $erreurs = [])
	{
		$ref = new ReferenceModel($this->app->db());
		$this->app->render('tournees/form', [
			'motos'    => $ref->motos(),
			'livreurs' => $ref->livreurs(),
			'trajets'  => $ref->trajets(),
			'old'      => $old,
			'erreurs'  => $erreurs,
			'ok'       => ($this->app->request()->query['ok'] ?? '') === '1',
		]);
	}

    public function enregistrer(){
        $data = [];
        foreach (['moto_id', 'livreur_id', 'trajet_id', 'debut', 'fin', 'recette', 'carburant'] as $champ) {
			$data[$champ] = trim((string) ($this->app->request()->data[$champ] ?? ''));
		}

        $erreurs = (new TourneeModel($this->app->db()))->creer($data);
        if ($erreurs){
            $this->formulaire($data, $erreurs);
            return;
        }
        $this->app->redirect('/tournees/nouvelle?ok=1');
    }
}