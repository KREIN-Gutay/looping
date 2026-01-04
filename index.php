<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dynamic Multiplication Table</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>Multiplication Table Generator</h1>

    <form method="post" class="form">
        <label>
            Rows:
            <input type="number" name="rows" min="1" required>
        </label>

        <label>
            Columns:
            <input type="number" name="cols" min="1" required>
        </label>

        <button type="submit">Generate</button>
    </form>

<?php
if (!empty($_POST['rows']) && !empty($_POST['cols'])) {
    $rows = (int)$_POST['rows'];
    $cols = (int)$_POST['cols'];

    echo "<table>";
    echo "<tr><th>X</th>";
    for ($c = 1; $c <= $cols; $c++) {
        echo "<th>$c</th>";
    }
    echo "</tr>";

    for ($r = 1; $r <= $rows; $r++) {
        echo "<tr>";
        echo "<th>$r</th>";

        for ($c = 1; $c <= $cols; $c++) {
            $value = $r * $c;
            $class = ($value % 2 !== 0) ? "odd" : "";
            echo "<td class='$class'>$value</td>";
        }
        echo "</tr>";
    }
    echo "</table>";
}
?>

</div>

</body>
</html>
