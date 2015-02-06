<?php

session_start();

require_once __DIR__.'/app/config.php';
require_once __DIR__.'/app/db.php';
require_once __DIR__.'/app/helpers.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

/*--------- Buscar la encuesta ---------*/
$stmt = DB::pdo()->prepare("SELECT * FROM encuestas WHERE id = :id");
$stmt->execute(array('id' => $id));
$encuesta = $stmt->fetch();

if(!$encuesta){

	require __DIR__.'/views/header.php';
	echo '<div class="alert alert-warning">Encuesta no encontrada</div>';
	require __DIR__.'/views/footer.php';
	exit;

}

/*--------- Registrar el voto ---------*/
if($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['opcion'])){

	$stmt = DB::pdo()->prepare(
		"UPDATE opciones SET votos = votos + 1 WHERE id = :id AND encuesta_id = :encuesta_id"
	);
	$stmt->execute(array('id' => (int) $_POST['opcion'], 'encuesta_id' => $id));

	if($stmt->rowCount() > 0){

		flash('ok', '¡Gracias por votar!');
		redirect('encuesta.php?id='.$id.'&resultados=1');

	}

	flash('error', 'La opción no es válida');
	redirect('encuesta.php?id='.$id);

}

/*--------- Opciones y total ---------*/
$stmt = DB::pdo()->prepare("SELECT * FROM opciones WHERE encuesta_id = :id ORDER BY id ASC");
$stmt->execute(array('id' => $id));
$opciones = $stmt->fetchAll();

$total = 0;

foreach($opciones as $opcion){
	$total += $opcion['votos'];
}

$verResultados = isset($_GET['resultados']);
$ok = flash('ok');
$error = flash('error');

require __DIR__.'/views/header.php';
?>

<div class="row">

	<div class="col-md-6 col-md-offset-3">

		<p><a href="index.php">&larr; Volver a las encuestas</a></p>

		<div class="panel panel-default">

			<div class="panel-heading">
				<h3 class="panel-title"><?= e($encuesta['pregunta']) ?></h3>
			</div>

			<div class="panel-body">

				<?php if($ok): ?>
					<div class="alert alert-success"><?= e($ok) ?></div>
				<?php endif; ?>

				<?php if($error): ?>
					<div class="alert alert-danger"><?= e($error) ?></div>
				<?php endif; ?>

				<?php if($verResultados): ?>

					<?php foreach($opciones as $opcion): ?>

						<?php $porc = porcentaje($opcion['votos'], $total); ?>

						<p>
							<?= e($opcion['texto']) ?>
							<span class="text-muted">(<?= $opcion['votos'] ?> votos)</span>
						</p>

						<?php

							if($porc >= 50){
								$claseBarra = 'progress-bar-success';
							}elseif($porc >= 25){
								$claseBarra = 'progress-bar-info';
							}else{
								$claseBarra = 'progress-bar-warning';
							}

						?>

						<div class="progress">
							<div class="progress-bar <?= $claseBarra ?>" style="width: <?= $porc ?>%">
								<?= $porc ?>%
							</div>
						</div>

					<?php endforeach; ?>

					<p class="text-muted">Total de votos: <?= $total ?></p>

					<a href="encuesta.php?id=<?= $id ?>" class="btn btn-default">Votar otra vez</a>

				<?php else: ?>

					<form method="post" action="encuesta.php?id=<?= $id ?>">

						<?php foreach($opciones as $i => $opcion): ?>

							<div class="radio">
								<label>
									<input type="radio" name="opcion" value="<?= $opcion['id'] ?>" <?= $i === 0 ? 'checked' : '' ?> required>
									<?= e($opcion['texto']) ?>
								</label>
							</div>

						<?php endforeach; ?>

						<button type="submit" class="btn btn-primary">Votar</button>
						<a href="encuesta.php?id=<?= $id ?>&resultados=1" class="btn btn-link">Ver resultados</a>

					</form>

				<?php endif; ?>

			</div>

		</div>

	</div>

</div>

<?php require __DIR__.'/views/footer.php'; ?>
