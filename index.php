<?php

session_start();

require_once __DIR__.'/app/config.php';
require_once __DIR__.'/app/db.php';
require_once __DIR__.'/app/helpers.php';

/*--------- Crear una encuesta ---------*/
if($_SERVER['REQUEST_METHOD'] === 'POST'){

	$pregunta = trim($_POST['pregunta']);
	$opciones = array();

	foreach($_POST['opciones'] as $texto){

		$texto = trim($texto);

		if($texto !== ''){
			$opciones[] = $texto;
		}

	}

	if($pregunta !== '' && count($opciones) >= 2){

		$pdo = DB::pdo();

		$pdo->prepare("INSERT INTO encuestas (pregunta) VALUES (:pregunta)")
			->execute(array('pregunta' => $pregunta));

		$encuestaId = $pdo->lastInsertId();

		$stmt = $pdo->prepare("INSERT INTO opciones (encuesta_id, texto) VALUES (:encuesta_id, :texto)");

		foreach($opciones as $texto){
			$stmt->execute(array('encuesta_id' => $encuestaId, 'texto' => $texto));
		}

		flash('ok', 'Encuesta creada');
		redirect('encuesta.php?id='.$encuestaId);

	}

	flash('error', 'Escribe la pregunta y al menos dos opciones');
	redirect('index.php');

}

/*--------- Listado de encuestas ---------*/
$encuestas = DB::pdo()->query(
	"SELECT e.*,
	        (SELECT COALESCE(SUM(o.votos), 0) FROM opciones o WHERE o.encuesta_id = e.id) AS total_votos
	 FROM encuestas e
	 ORDER BY e.id DESC"
)->fetchAll();

$ok = flash('ok');
$error = flash('error');

require __DIR__.'/views/header.php';
?>

<div class="row">

	<div class="col-md-7">

		<h2>Encuestas</h2>

		<?php if($ok): ?>
			<div class="alert alert-success"><?= e($ok) ?></div>
		<?php endif; ?>

		<?php if(empty($encuestas)): ?>
			<p class="text-muted">No hay encuestas todavía, crea la primera.</p>
		<?php endif; ?>

		<div class="list-group">

			<?php foreach($encuestas as $encuesta): ?>

				<a href="encuesta.php?id=<?= $encuesta['id'] ?>" class="list-group-item">
					<h4 class="list-group-item-heading"><?= e($encuesta['pregunta']) ?></h4>
					<p class="list-group-item-text text-muted">
						Creada el <?= date('d/m/Y', strtotime($encuesta['creada'])) ?> ·
						<?= $encuesta['total_votos'] ?> voto<?= $encuesta['total_votos'] == 1 ? '' : 's' ?>
					</p>
				</a>

			<?php endforeach; ?>

		</div>

	</div>

	<div class="col-md-5">

		<h2>Nueva encuesta</h2>

		<?php if($error): ?>
			<div class="alert alert-danger"><?= e($error) ?></div>
		<?php endif; ?>

		<form method="post" action="index.php">

			<div class="form-group">
				<label for="pregunta">Pregunta</label>
				<input type="text" class="form-control" id="pregunta" name="pregunta" placeholder="¿Qué quieres preguntar?">
			</div>

			<div class="form-group">
				<label>Opciones</label>
				<input type="text" class="form-control opcion" name="opciones[]" placeholder="Opción 1">
				<input type="text" class="form-control opcion" name="opciones[]" placeholder="Opción 2">
				<input type="text" class="form-control opcion" name="opciones[]" placeholder="Opción 3 (opcional)">
				<input type="text" class="form-control opcion" name="opciones[]" placeholder="Opción 4 (opcional)">
			</div>

			<button type="submit" class="btn btn-primary">Crear encuesta</button>

		</form>

	</div>

</div>

<?php require __DIR__.'/views/footer.php'; ?>
