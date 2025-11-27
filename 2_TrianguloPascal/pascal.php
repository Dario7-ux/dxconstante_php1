<?php

// ===========================================================
//        FUNCIONES: FACTORIAL - COMBINACIONES - TRIÁNGULO
// ===========================================================

function factorial($n){
    $res = 1;
    for($i = 2; $i <= $n; $i++){
        $res *= $i;
    }
    return $res;
}

function combinaciones($n, $r){
    // Evitamos división por cero si algo falla, aunque en lógica Pascal no debería
    $denominador = factorial($r) * factorial($n - $r);
    if($denominador == 0) return 0;
    return factorial($n) / $denominador;
}

function generarTrianguloPascal($filas){
    $tri = [];

    for($n = 0; $n < $filas; $n++){
        $tri[$n] = [];
        for($r = 0; $r <= $n; $r++){
            $tri[$n][$r] = combinaciones($n, $r);
        }
    }

    return $tri;
}

// ===========================================================
//                    PROCESAR FORMULARIO
// ===========================================================

$numero       = null;
$triangulo    = [];
$error        = "";
$piramideHTML = ""; // Cambiamos nombre variable para reflejar que es HTML
$tablaArreglo = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if(isset($_POST["num"])){
        $numero = intval($_POST["num"]);

        if($numero < 1 || $numero > 10){
            $error = "El número debe estar entre 1 y 10.";
        } else {
            $triangulo = generarTrianguloPascal($numero);

            // 1. Construir tabla del arreglo (Esto estaba bien)
            for($n = 0; $n < count($triangulo); $n++){
                for($r = 0; $r <= $n; $r++){
                    $valor = $triangulo[$n][$r];
                    $tablaArreglo .= "<tr>"
                                   . "<td>$n</td>"
                                   . "<td>$r</td>"
                                   . "<td>$valor</td>"
                                   . "</tr>";
                }
            }

            // 2. Construir pirámide 
            // En lugar de calcular espacios con matemáticas, usamos CSS.
            foreach($triangulo as $fila){
                // 'd-flex justify-content-center' centra toda la fila automáticamente
                $piramideHTML .= '<div class="d-flex justify-content-center">';
                
                foreach($fila as $val){
                    // Cada número va en una caja de ancho fijo (ej: 50px) para mantener simetría
                    $piramideHTML .= '<div style="width: 50px; text-align: center; font-weight:bold;">' . $val . '</div>';
                }
                
                $piramideHTML .= '</div>'; // Fin de la fila
            }
        }
    }
}


echo '
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Triángulo de Pascal</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* Fondo a pantalla completa */
        #background{
            position:fixed;
            inset:0;
            width:100%;
            height:100%;
            object-fit:cover;
            z-index:-1;
        }
        /* Estilo opcional para que la pirámide se vea más bonita */
        .caja-piramide {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            overflow-x: auto; /* Por si se hace muy ancho en móviles */
        }
    </style>
</head>

<body>

<img id="background" src="../Imagenes/fondo.jpg" alt="Fondo">

<div class="container py-4" style="max-width:900px;">

    <div class="text-center mb-4">
        <img src="../Imagenes/selloespe.jpg" height="80" alt="ESPE">
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <h2 class="text-center mb-3 text-primary">Triángulo de Pascal</h2>
            <p class="text-center mb-4 text-muted">Ingrese la profundidad (filas) del triángulo.</p>

            <form method="POST" class="row justify-content-center g-3">
                <div class="col-auto">
                    <label class="col-form-label">Profundidad (1-10):</label>
                </div>
                <div class="col-auto">
                    <input type="number" name="num" min="1" max="10" class="form-control" required
                           value="'.($numero !== null ? $numero : '').'">
                </div>
                <div class="col-auto">
                    <button class="btn btn-primary">Generar</button>
                </div>
                <div class="col-auto">
                     <button type="button" class="btn btn-secondary" onclick="window.location.href=\'../index.html\'">Menú</button>
                </div>
            </form>
';

if($error !== ""){
    echo '<div class="alert alert-danger mt-3 text-center">'.$error.'</div>';
}

echo '
        </div>
    </div>
';

// ===========================================================
//    MOSTRAR RESULTADOS
// ===========================================================

if($numero !== null && $error === "" && !empty($triangulo)){

    echo '
    <div class="mt-4">
        
        <div class="card mb-4 shadow">
            <div class="card-header bg-success text-white text-center">
                Resultado Gráfico
            </div>
            <div class="card-body caja-piramide">
                '.$piramideHTML.'
            </div>
        </div>

        <div class="card shadow">
             <div class="card-header bg-secondary text-white text-center">
                Estructura del Arreglo Interno
            </div>
            <div class="card-body">
                <div class="table-responsive" style="max-height: 300px; overflow-y:auto;">
                    <table class="table table-bordered table-striped text-center table-sm">
                        <thead class="table-dark sticky-top">
                            <tr><th>Fila [n]</th><th>Posición [r]</th><th>Valor</th></tr>
                        </thead>
                        <tbody>
                            '.$tablaArreglo.'
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
    ';
}

echo '
</div> <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
';
?>
