<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* ---------- Composer ---------- */
$autoload = __DIR__ . '/vendor/autoload.php';
if (!file_exists($autoload)) {
    die('❌ vendor/autoload.php not found. Run composer install.');
}
require_once $autoload;

use PhpOffice\PhpSpreadsheet\IOFactory;

/* ---------- DB ---------- */
$conn = new mysqli("localhost", "root", "", "import_db");
if ($conn->connect_error) {
    die("DB Connection failed");
}

/* ---------- Helpers ---------- */
function cleanSave($v){
    return preg_replace('/\s+/', ' ', trim($v));
}
function normalize($v){
    return strtolower(cleanSave($v));
}

/* ---------- Google Sheet edit → export ---------- */
function sheetToCsv($url){
    if (strpos($url, '/edit') !== false) {
        preg_match('/\/d\/([a-zA-Z0-9-_]+)/', $url, $m);
        return "https://docs.google.com/spreadsheets/d/".$m[1]."/export?format=csv";
    }
    return $url;
}

/* ---------- Duplicate Check ---------- */
function isDuplicate($c,$n,$f,$m,$p,$nid){
    $sql = "SELECT id FROM persons WHERE
        (LOWER(TRIM(name))=? AND LOWER(TRIM(father_name))=? AND LOWER(TRIM(mother_name))=?)
        OR
        (LOWER(TRIM(name))=? AND LOWER(TRIM(father_name))=? AND LOWER(TRIM(phone))=? AND LOWER(TRIM(nid))=?)
        LIMIT 1";

    $s = $c->prepare($sql);
    $s->bind_param("sssssss", $n,$f,$m,$n,$f,$p,$nid);
    $s->execute();
    $s->store_result();
    return $s->num_rows > 0;
}

/* ---------- Load Data ---------- */
if ($_POST['type'] === 'excel') {
    $sheet = IOFactory::load($_FILES['excel']['tmp_name'])->getActiveSheet();
    $data  = $sheet->toArray();
} else {
    $csvUrl = sheetToCsv(trim($_POST['sheet_url']));
    $data   = array_map('str_getcsv', file($csvUrl));
}

/* ---------- Header Mapping ---------- */
$required = ['name','father','mother','phone','nid'];
$header   = array_map(fn($h)=>strtolower(trim($h)), $data[0]);

$map = [];
foreach ($required as $r) {
    $idx = array_search($r, $header);
    if ($idx === false) {
        die("❌ Missing required header: <b>$r</b>");
    }
    $map[$r] = $idx;
}

$_SESSION['data'] = $data;
$_SESSION['map']  = $map;
?>

<!-- ---------- PREVIEW TABLE ---------- -->

<table border="1" cellpadding="6" cellspacing="0" width="100%">
    <thead>
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Father</th>
            <th>Mother</th>
            <th>Phone</th>
            <th>NID</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
    <?php
    $sl = 1;
    for ($i = 1; $i < count($data); $i++) {

        $r = $data[$i];

        $name   = $r[$map['name']]   ?? '';
        $father = $r[$map['father']] ?? '';
        $mother = $r[$map['mother']] ?? '';
        $phone  = $r[$map['phone']]  ?? '';
        $nid    = $r[$map['nid']]    ?? '';

        if (trim($name)=='' && trim($father)=='' && trim($mother)=='') continue;

        $dup = isDuplicate(
            $conn,
            normalize($name),
            normalize($father),
            normalize($mother),
            normalize($phone),
            normalize($nid)
        );
    ?>
        <tr style="background:<?= $dup ? '#f8d7da' : '#d4edda' ?>">
            <td><?= $sl++ ?></td>
            <td><?= cleanSave($name) ?></td>
            <td><?= cleanSave($father) ?></td>
            <td><?= cleanSave($mother) ?></td>
            <td><?= cleanSave($phone) ?></td>
            <td><?= cleanSave($nid) ?></td>
            <td><?= $dup ? 'Duplicate' : 'New' ?></td>
        </tr>
    <?php } ?>
    </tbody>
</table>

<br>

<form action="import.php" method="post">
    <button type="submit">Confirm Import</button>
</form>