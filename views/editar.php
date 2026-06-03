<?php
// Aquí simularías recibir el ID para buscarlo en la BD antes de pintar los inputs
$id_persona = isset($_GET['id']) ? $_GET['id'] : null;

// Ejemplo de marcador de posición (En producción, llamarás a tu controlador para traer los datos reales de este ID)
$nombre_actual = ""; 
$apellido_actual = ""; 
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>PMI - Modificar Persona</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0"><i class="fa-solid fa-user-pen"></i> Editar Persona (ID: <?php echo $id_persona; ?>)</h5>
                </div>
                <div class="card-body">
                    <form action="../controlador/PersonaController.php?action=actualizar" method="POST">
                        
                        <input type="hidden" name="id" value="<?php echo $id_persona; ?>">

                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" value="<?php echo $nombre_actual; ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="apellido" class="form-label">Apellido</label>
                            <input type="text" class="form-control" id="apellido" name="apellido" value="<?php echo $apellido_actual; ?>" required>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="persona.php" class="btn btn-secondary">
                                <i class="fa-solid fa-arrow-left"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-warning text-dark">
                                <i class="fa-solid fa-rotate"></i> Actualizar Cambios
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>