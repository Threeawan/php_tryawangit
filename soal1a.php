<?php
session_start();

if (isset($_POST['step'])) {
    $step = $_POST['step'];

    if ($step == 1) {
        $rows = intval($_POST['rows'] ?? 0);
        $cols = intval($_POST['cols'] ?? 0);

        $_SESSION['rows'] = $rows;
        $_SESSION['cols'] = $cols;
        $step = 2;

    } elseif ($step == 2) {
        $rows = $_SESSION['rows'] ?? 1;
        $cols = $_SESSION['cols'] ?? 1;

        $data_array = $_POST['cell'] ?? [];
        $_SESSION['data_array'] = $data_array;
        $step = 3;

    }
} else {
    $step = 1; 
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Soal 1A</title>
</head>
<body>
    <?php if ($step == 1): ?>
        <h2>Tampilan 1: Masukkan jumlah baris & kolom</h2>
        <form method="post">
            <input type="hidden" name="step" value="1">
            Jumlah baris: <input type="number" name="rows" min="1" required> <br> <br>
            Jumlah kolom: <input type="number" name="cols" min="1" required> <br>
            <button type="submit">Submit</button>
        </form>

    <?php elseif ($step == 2): ?>
        <h2>Tampilan 2: Masukkan data setiap cell</h2>
        <form method="post">
            <input type="hidden" name="step" value="2">
            <?php
            for ($i = 1; $i <= $rows; $i++) {
                for ($j = 1; $j <= $cols; $j++) {
                    $name = "cell[{$i}:{$j}]";
                    echo "{$i}:{$j} <input type='text' name='{$name}' required> &nbsp;";
                }
                echo "<br>";
            }
            ?>
            <button type="submit">Submit</button>
        </form>

    <?php elseif ($step == 3): ?>
        <h2>Tampilan 3: Hasil</h2>
        <?php
        $data_array = $_SESSION['data_array'] ?? [];
        $result = [];
        foreach ($data_array as $key => $value) {
            $result[] = "{$key}:{$value}";
        }
        echo implode(", ", $result);
        ?>
        <br><br>
        <a href="soal1a.php">Kembali ke awal</a>
    <?php endif; ?>
</body>
</html>
