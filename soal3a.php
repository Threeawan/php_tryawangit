<?php
// koneksi database
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'testdb';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die("Koneksi gagal: ".$conn->connect_error);

// Tentukan mode (default = soal3a)
$mode = $_GET['mode'] ?? 'soal3a';

// Tangani search/filter/export
$search = $_GET['search'] ?? '';
$min_count = intval($_GET['min_count'] ?? 0);
$export = isset($_GET['export']);

// Query dasar: ambil semua hobi beserta nama person
$search_sql = !empty($search) ? "AND h.hobi LIKE ?" : "";

$sql = "SELECT h.hobi, p.nama
        FROM hobi h
        JOIN person p ON h.person_id = p.id
        WHERE 1=1 $search_sql
        ORDER BY h.hobi, p.nama";

$stmt = $conn->prepare($sql);
if (!empty($search)) $stmt->bind_param("s", $param = "%$search%");
$stmt->execute();
$result = $stmt->get_result();

// Kumpulkan data
$hobi_array = [];
while ($row = $result->fetch_assoc()) {
    $hobi_array[$row['hobi']][] = $row['nama'];
}

// Urutkan berdasarkan jumlah orang terbanyak
uasort($hobi_array, fn($a,$b)=>count($b)-count($a));

// Terapkan filter minimal person untuk soal3c
if ($mode=='soal3c' && $min_count>0) {
    foreach ($hobi_array as $hobi => $names) {
        if(count($names)<$min_count) unset($hobi_array[$hobi]);
    }
}

// Export Excel hanya untuk soal3c
if($mode=='soal3c' && $export){
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=laporan_hobi.xls");
    echo "Hobi\tJumlah Person\tNama Person\n";
    foreach($hobi_array as $hobi=>$names){
        echo "$hobi\t".count($names)."\t".implode(", ",$names)."\n";
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan Hobi Gabungan</title>
<style>
    table { border-collapse: collapse; width: 600px; }
    th, td { border: 1px solid #333; padding: 5px; text-align: left; vertical-align: top; }
</style>
</head>
<body>

<h2>Laporan Hobi Gabungan</h2>

<!-- Pilih mode -->
<form method="get">
    <label>Mode:
        <select name="mode" onchange="this.form.submit()">
            <option value="soal3a" <?php if($mode=='soal3a') echo "selected";?>>Soal3a (Dasar)</option>
            <option value="soal3b" <?php if($mode=='soal3b') echo "selected";?>>Soal3b (Detail)</option>
            <option value="soal3c" <?php if($mode=='soal3c') echo "selected";?>>Soal3c (Advanced)</option>
        </select>
    </label>
    &nbsp; Search: <input type="text" name="search" value="<?php echo htmlspecialchars($search);?>">
    <?php if($mode=='soal3c'): ?>
        &nbsp; Jumlah minimal person: <input type="number" name="min_count" value="<?php echo $min_count;?>" min="0">
        &nbsp; <button type="submit">Filter</button>
        &nbsp; <a href="?mode=soal3c">Reset</a>
        &nbsp; <a href="?<?php echo http_build_query(array_merge($_GET,['export'=>1]));?>">Export Excel</a>
    <?php else: ?>
        &nbsp; <button type="submit">Filter</button>
    <?php endif; ?>
</form>

<br>
<table>
    <tr>
        <th>Hobi</th>
        <?php if($mode=='soal3a'): ?>
            <th>Jumlah Person</th>
        <?php elseif($mode=='soal3b' || $mode=='soal3c'): ?>
            <th>Jumlah Person</th>
            <th>Nama Person</th>
        <?php endif; ?>
    </tr>
    <?php foreach($hobi_array as $hobi=>$names): ?>
    <tr>
        <td><?php echo htmlspecialchars($hobi);?></td>
        <td><?php echo count($names);?></td>
        <?php if($mode=='soal3b' || $mode=='soal3c'): ?>
        <td><?php echo implode(", ",$names);?></td>
        <?php endif; ?>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
