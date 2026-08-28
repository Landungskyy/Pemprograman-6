<?php
include "koneksi.php";

$skillQuery = mysqli_query($koneksi, "SELECT * FROM skills");

$skills = [];

while ($skill = mysqli_fetch_assoc($skillQuery)) {
    $skills[] = [
        "name" => $skill["name"],
        "value" => (int)$skill["value"]
    ];
}

header("Content-Type: application/json");
echo json_encode($skills);
?>