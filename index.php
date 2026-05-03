<?php
require_once "Lexer.php";
require_once "Parser.php";

$tokens = [];
$errores = [];
$resultado = [];
$codigo = "";
$arbol = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $codigo = $_POST["codigo"];
    $lexer = new Lexer($codigo);
    $resultado = $lexer->analizar();

    foreach ($resultado as $t) {
        if ($t->tipo == TokenType::ERROR) {
            $errores[] = $t;
        } else {
            $tokens[] = $t;
        }
    }

    if (!empty($tokens)) {
        $parser = new Parser($tokens);
        $arbol = $parser->parse();
    }
}

// Convertir árbol a formato JS
function nodoToArray($nodo)
{
    $resultado = [
        "text" => ["name" => $nodo->valor]
    ];

    if (!empty($nodo->hijos)) {
        $resultado["children"] = [];
        foreach ($nodo->hijos as $hijo) {
            $resultado["children"][] = nodoToArray($hijo);
        }
    }

    return $resultado;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>DepCodGT Compiler</title>
    <link rel="stylesheet" href="styles.css">

    <!-- Treant -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/treant-js/1.0/Treant.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/raphael/2.3.0/raphael.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/treant-js/1.0/Treant.min.js"></script>
</head>
<body>

<h1>Mini Compilador - DepCodGT</h1>

<form method="POST">
    <textarea name="codigo" rows="10"><?= $codigo ?></textarea><br><br>
    <button type="submit">Correr</button>
</form>

<hr>

<?php if (empty($resultado)): ?>
<p>No hay análisis todavía.</p>
<?php endif; ?>

<?php if (!empty($tokens)): ?>
<h2>Tokens válidos</h2>
<table>
<tr>
    <th>Tipo</th>
    <th>Valor</th>
    <th>Línea</th>
    <th>Columna</th>
</tr>
<?php foreach ($tokens as $t): ?>
<tr>
    <td><?= $t->tipo ?></td>
    <td><?= $t->valor ?></td>
    <td><?= $t->linea ?></td>
    <td><?= $t->columna ?></td>
</tr>
<?php endforeach; ?>
</table>
<?php endif; ?>

<?php if (!empty($errores)): ?>
<h2 style="color:red;">Errores léxicos</h2>
<table>
<tr>
    <th>Tipo</th>
    <th>Valor</th>
    <th>Línea</th>
    <th>Columna</th>
    <th>Descripción</th>
</tr>
<?php foreach ($errores as $e): ?>
<tr class="error">
    <td class="tipo-error"><?= $e->tipo ?></td>
    <td><?= $e->valor ?></td>
    <td><?= $e->linea ?></td>
    <td><?= $e->columna ?></td>
    <td>
        <?php
        if (preg_match('/^\d+[a-zA-Z]+$/', $e->valor)) {
            echo "Identificador inválido";
        } else {
            echo "Token no reconocido";
        }
        ?>
    </td>
</tr>
<?php endforeach; ?>
</table>
<?php endif; ?>

<?php if ($arbol): ?>
<h2>Árbol Sintáctico</h2>

<div id="tree" style="width:100%; height:500px;"></div>

<script>
    var treeData = {
        chart: {
            container: "#tree"
        },
        nodeStructure: <?= json_encode(nodoToArray($arbol)) ?>
    };

    new Treant(treeData);
</script>
<?php endif; ?>

</body>
</html>