<?php
if (isset($_GET['id'])) {
    $id      = htmlspecialchars($_GET['id']);
    $datei   = file_get_contents("http://localhost/Produktverwaltung2/api/index.php?id=$id");
    $json    = json_decode($datei, true);
    $produkt = $json[0] ?? $json; // funktioniert ob Array oder einzelnes Objekt
}

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $jsondatei = [
        'id'           => $_POST['id'],
        'name'         => $_POST['name'],
        'preis'        => $_POST['preis'],
        'beschreibung' => $_POST['beschreibung']
    ];
    $optionen = [
        'http' => [
            'method'  => 'PUT',
            'header'  => 'Content-Type: application/json',
            'content' => json_encode($jsondatei)
        ]
    ];
    $antwort = file_get_contents("http://localhost/Produktverwaltung2/api/index.php", false, stream_context_create($optionen));
    $antwortjson = json_decode($antwort, true);
    header("Location: index.php?nachricht=" . $antwortjson['nachricht']);
    exit;
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Produkt bearbeiten</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2>Produkt bearbeiten</h2>

<form action="bearbeiten.php" method="post">
    <input type="hidden" name="id" value="<?= $produkt['id'] ?>">
    <input class="form-control mb-2" placeholder="Name"         name="name"         value="<?= htmlspecialchars($produkt['name']) ?>">
    <input class="form-control mb-2" placeholder="Preis"        name="preis"        value="<?= $produkt['preis'] ?>" type="number" step="0.01">
    <input class="form-control mb-2" placeholder="Beschreibung" name="beschreibung" value="<?= htmlspecialchars($produkt['beschreibung']) ?>">
    <button class="btn btn-success">Speichern</button>
    <a href="index.php" class="btn btn-secondary">Zurück</a>
</form>

</body>
</html>