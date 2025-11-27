
<?php


// Función pura de validación
function validarCI($dcedula) {
    // 1. Limpieza y validaciones básicas
    $dcedula = trim($dcedula);
    // Verificamos que sean solo números y longitud 10
    if (!ctype_digit($dcedula) || strlen($dcedula) != 10) return false;

    // 2. Convertir string a ARRAY
    $digitos = str_split($dcedula);

    // 3. Validar provincia y tercer dígito
    // Usamos intval para asegurar compatibilidad
    $provincia = intval($digitos[0] . $digitos[1]);
    $tercero = intval($digitos[2]);
    
    if ($provincia < 1 || $provincia > 24) return false;
    if ($tercero < 0 || $tercero > 5) return false;

    // 4. Algoritmo
    $coef = array(2,1,2,1,2,1,2,1,2);
    $suma = 0;

    for ($i = 0; $i < 9; $i++) {
        $valor = intval($digitos[$i]) * $coef[$i];
        if ($valor >= 10) {
            $valor -= 9;
        }
        $suma += $valor;
    }

    $modulo = $suma % 10;
    $verificador = ($modulo == 0) ? 0 : 10 - $modulo;

    return ($verificador == intval($digitos[9]));
}

// Variables iniciales
$cedula = "";
$resultadoHTML = "";
$tablaDebug = "";
$arrayVisual = "";

// PROCESAMIENTO POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    
    if (isset($_POST["cedula"])) {
        $cedula = $_POST["cedula"];
    } else {
        $cedula = "";
    }
   

    $esValida = validarCI($cedula);

    // Definir mensajes y colores
    $claseAlerta = $esValida ? "alert-success" : "alert-danger";
    $textoEstado = $esValida ? "CORRECTA" : "INCORRECTA";
    $icono = $esValida ? "✅" : "❌";

    // --- CONSTRUCCIÓN DE LA VISUALIZACIÓN INTERNA DEL ARRAY ---
    if (ctype_digit($cedula) && strlen($cedula) == 10) {
        
        // 1. Mostrar el Array
        $arrayDeDigitos = str_split($cedula);
        // Usamos print_r con true para guardar en variable
        $arrayVisual = '<pre class="bg-dark text-warning p-2 rounded"> $digitos = ' . print_r($arrayDeDigitos, true) . '</pre>';

        // 2. Construir tabla paso a paso
        $coeficientes = array(2,1,2,1,2,1,2,1,2);
        $sumaTotal = 0;
        
        for($i=0; $i<9; $i++){
            $d = intval($arrayDeDigitos[$i]);
            $c = $coeficientes[$i];
            $prod = $d * $c;
            $res = ($prod >= 10) ? $prod - 9 : $prod;
            $sumaTotal += $res;
            
            $tablaDebug .= "<tr>
                <td class='text-center'>{$i}</td>
                <td class='text-center fw-bold'>{$d}</td>
                <td class='text-center text-muted'>x {$c}</td>
                <td class='text-center'>{$prod}</td>
                <td class='text-center fw-bold text-primary'>{$res}</td>
            </tr>";
        }
        // Fila de suma
        $tablaDebug .= "<tr class='table-active border-top border-dark'>
            <td colspan='4' class='text-end fw-bold'>SUMA TOTAL:</td>
            <td class='text-center fw-bold'>{$sumaTotal}</td>
        </tr>";
    }

    // HTML del resultado principal
    $resultadoHTML = '
    <div class="alert '.$claseAlerta.' shadow-sm">
        <h4 class="alert-heading mb-0">'.$icono.' La cédula <strong>'.$cedula.'</strong> es '.$textoEstado.'</h4>
    </div>
    ';
}


echo '
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Validación Cédula - Array</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* Fondo fijo que cubre toda la pantalla */
        body {
            background: url("../Imagenes/fondo.jpg") no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
        }
        /* Contenedor tipo "vidrio" o tarjeta blanca limpia */
        .glass-container {
            background-color: rgba(255, 255, 255, 0.96);
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
            margin-top: 30px;
            margin-bottom: 30px;
            padding: 30px;
        }
        .text-espe { color: #165014; }
        .bg-espe { background-color: #165014; color: white; }
    </style>
</head>
<body>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10">

                <div class="glass-container">
                    
                    <div class="text-center mb-4">
                        <img src="../Imagenes/selloespe.jpg" alt="ESPE" style="height: 80px;" class="mb-3">
                        <h2 class="text-espe fw-bold">Validación de Cédula (Arrays)</h2>
                        <p class="text-muted">Análisis interno del algoritmo Módulo 10</p>
                    </div>

                    <form method="POST" action="" class="mb-4">
                        <div class="input-group input-group-lg mb-3">
                            <span class="input-group-text bg-espe border-success">#</span>
                            <input type="text" name="cedula" class="form-control border-success" 
                                   placeholder="Ingrese los 10 dígitos..." 
                                   maxlength="10" 
                                   value="'.$cedula.'" required>
                            <button class="btn btn-success" type="submit">Validar</button>
                        </div>
                    </form>

                    '.$resultadoHTML;

                    // Si hay datos para mostrar (después del POST)
                    if ($tablaDebug !== "") {
                        echo '
                        <div class="card mt-4 border-secondary">
                            <div class="card-header bg-secondary text-white">
                                🔬 Análisis Interno del Array
                            </div>
                            <div class="card-body">
                                
                                <h6 class="fw-bold">1. ¿Cómo se guarda el Array? (str_split)</h6>
                                <p class="small text-muted">La cédula ingresada se convierte en un arreglo de posiciones [0] a [9].</p>
                                '.$arrayVisual.'

                                <hr>

                                <h6 class="fw-bold mt-3">2. Proceso Matemático (Primeros 9 dígitos)</h6>
                                <p class="small text-muted">Iteración del array multiplicando por coeficientes [2,1,2,1,2,1,2,1,2].</p>
                                
                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered table-hover">
                                        <thead class="table-light text-center">
                                            <tr>
                                                <th>Posición</th>
                                                <th>Dígito Array</th>
                                                <th>Coeficiente</th>
                                                <th>Producto</th>
                                                <th>Resultado (-9)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            '.$tablaDebug.'
                                        </tbody>
                                    </table>
                                </div>
                                
                                <div class="alert alert-info py-2 mt-2">
                                    <small>
                                        <strong>Lógica final:</strong> Si el residuo de (Suma Total % 10) es 0, el dígito verificador es 0. 
                                        Si no, es (10 - residuo).
                                    </small>
                                </div>
                            </div>
                        </div>

                        <div class="mt-3">
                             <button class="btn btn-outline-secondary btn-sm w-100" type="button" data-bs-toggle="collapse" data-bs-target="#debugPost">
                                Ver Petición RAW ($_POST)
                            </button>
                            <div class="collapse mt-2" id="debugPost">
                                <pre class="bg-light p-3 border">'.print_r($_POST, true).'</pre>
                            </div>
                        </div>
                        ';
                    }

                    echo '
                    <div class="d-grid gap-2 mt-4">
                        <button type="button" class="btn btn-secondary" onclick="window.location.href=\'../index.html\'">
                            ⬅ Volver al Menú Principal
                        </button>
                    </div>

                </div> </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
';
?>