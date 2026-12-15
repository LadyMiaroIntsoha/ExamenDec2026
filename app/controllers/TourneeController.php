<?php

namespace app\controllers;

use app\models\ReferenceModel;
use flight\Engine;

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
}