<?php
session_start();
$conn = new mysqli("localhost","root","","import_db");

$data = $_SESSION['data'];
$map  = $_SESSION['map'];

function cleanSave($v){
    return preg_replace('/\s+/', ' ', trim($v));
}
function normalize($v){
    return strtolower(cleanSave($v));
}

for($i=1;$i<count($data);$i++){   // 🔴 HEADER SKIPPED
    $r = $data[$i];

    $name   = cleanSave($r[$map['name']]   ?? '');
    $father = cleanSave($r[$map['father']] ?? '');
    $mother = cleanSave($r[$map['mother']] ?? '');
    $phone  = cleanSave($r[$map['phone']]  ?? '');
    $nid    = cleanSave($r[$map['nid']]    ?? '');

    if($name=='') continue;

    $sql = "INSERT IGNORE INTO persons
            (name,father_name,mother_name,phone,nid)
            VALUES (?,?,?,?,?)";

    $s = $conn->prepare($sql);
    $s->bind_param("sssss",$name,$father,$mother,$phone,$nid);
    $s->execute();
}

echo "✅ Import completed successfully";
