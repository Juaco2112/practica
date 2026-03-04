<?php
function horaReal($espejo) {

    if (!preg_match("/^\d{2}:\d{2}$/", $espejo)) {
        return "Formato inválido. Use HH:MM";
    }

    list($h, $m) = explode(":", $espejo);

    $h = (int)$h;
    $m = (int)$m;

    if ($h < 1 || $h > 12 || $m < 0 || $m > 59) {
        return "Hora inválida.";
    }

    $realH = 12 - $h;
    $realM = 60 - $m;

    if ($realM == 60) {
        $realM = 0;
    }

    if ($realH == 0) {
        $realH = 12;
    }

    return str_pad($realH, 2, "0", STR_PAD_LEFT) . ":" .
           str_pad($realM, 2, "0", STR_PAD_LEFT);
}

$resultado = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $horaEspejo = $_POST["hora"];
    $resultado = horaReal($horaEspejo);
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Hora Real</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #2466e0ff, #63d3e2ff);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .card {
            background: #ffffff;
            padding: 40px;
            border-radius: 20px;
            width: 320px;
            text-align: center;
            box-shadow: 0 15px 30px rgba(0,0,0,0.4);
        }

        h2 {
            margin-bottom: 20px;
            color: #6dcfe7ff;
        }

        input {
            width: 100%;
            padding: 10px;
            border-radius: 10px;
            border: 1px solid #ccc;
            font-size: 16px;
        }

        button {
            margin-top: 15px;
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 10px;
            background: #4d8cd4ff;
            color: white;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #695be7ff;
        }

        .resultado {
            margin-top: 20px;
            padding: 12px;
            border-radius: 10px;
            background: #e3f2fd;
            font-weight: bold;
        }

        .error {
            background: #ffebee;
            color: #c62828;
        }
    </style>
</head>

<body>

<div class="card">
    <h2>Calcular Hora Real</h2>

    <form method="POST">
        <input type="text" name="hora" required>
        <button type="submit">Calcular</button>
    </form>

    <?php
    if ($resultado != "") {
        if (strpos($resultado, "inválido") !== false || strpos($resultado, "Formato") !== false) {
            echo "<div class='resultado error'>$resultado</div>";
        } else {
            echo "<div class='resultado'>Hora Real: $resultado</div>";
        }
    }
    ?>
</div>

</body>
</html>