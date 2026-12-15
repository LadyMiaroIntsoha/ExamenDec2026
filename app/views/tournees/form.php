<?php $e = fn($v) => htmlspecialchars((string) $v); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
	<meta charset="UTF-8">
	<title>Nouvelle tournée</title>
</head>
<body>
<h1>Nouvelle tournée</h1>

<?php if (!empty($ok)) { ?><p style="color:green">Tournée enregistrée.</p><?php } ?>
<?php if (!empty($erreurs)) { ?>
	<ul style="color:red"><?php foreach ($erreurs as $m) { ?><li><?= $e($m) ?></li><?php } ?></ul>
<?php } ?>

<form method="post" action="/tournees">
	<p><label>Moto<br>
		<select name="moto_id" required>
			<option value="">choisir </option>
			<?php foreach ($motos as $m) { ?>
			<option value="<?= $e($m['id']) ?>"<?= ($old['moto_id'] ?? '') == $m['id'] ? ' selected' : '' ?>><?= $e($m['immatriculation']) ?> (<?= $e($m['modele']) ?>)</option>
			<?php } ?>
		</select></label></p>

	<p><label>Livreur<br>
		<select name="livreur_id" required>
			<option value="">choisir </option>
			<?php foreach ($livreurs as $l) { ?>
			<option value="<?= $e($l['id']) ?>"<?= ($old['livreur_id'] ?? '') == $l['id'] ? ' selected' : '' ?>><?= $e($l['nom']) ?></option>
			<?php } ?>
		</select></label></p>

	<p><label>Dépôt de départ &rarr; zone de livraison<br>
		<select name="trajet_id" required>
			<option value="">choisir </option>
			<?php foreach ($trajets as $t) { ?>
			<option value="<?= $e($t['id']) ?>"<?= ($old['trajet_id'] ?? '') == $t['id'] ? ' selected' : '' ?>><?= $e($t['depot']) ?> &rarr; <?= $e($t['zone']) ?> (<?= $e($t['distance_km']) ?> km)</option>
			<?php } ?>
		</select></label></p>

	<p><label>Date et heure de début<br>
		<input type="datetime-local" name="debut" value="<?= $e($old['debut'] ?? '') ?>" required></label></p>

    <p><label for="">Date et heure de fin <br>
        <input type="datetime-local" name="fin" id="" value="<?= $e($old['fin'] ?? '') ?>" required>
    </label></p>

    <p><label for="">Montant de la recette (frais de livraison encaissés,Ar) <br>
        <input type="number" name="recette" min="0" step="any" value="<?= $e($old['recette'] ?? '') ?>" required></label></p>

    <p><label for="">Montant du carburant (Ar) <br>
        <input type="number" name="carburant" min="0" step="any" value="<?= $e($old['carburant'] ?? '') ?>" required></label></p>

	<button type="submit">Enregistrer la tournée</button>
</form>
</body>
</html>