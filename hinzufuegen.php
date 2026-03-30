<?php
if (isset($_POST['speichern'])) {
    $jsondatei = [
        'name'         => $_POST['name'],
        'preis'        => $_POST['preis'],
        'beschreibung' => $_POST['beschreibung']
    ];
    $optionen = [
        'http' => [
            'method'  => 'POST',
            'header'  => 'Content-Type: application/json',
            'content' => json_encode($jsondatei)
        ]
    ];
    file_get_contents("http://localhost/Produktverwaltung2/api/index.php", false, stream_context_create($optionen));
    header("Location: index.php?nachricht=Produkt wurde erstellt!");
    exit;
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Produkt hinzufügen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2>Neues Produkt hinzufügen</h2>

<form action="hinzufuegen.php" method="post">
    <input class="form-control mb-2" placeholder="Name"          name="name">
    <input class="form-control mb-2" placeholder="Preis"         name="preis" type="number" step="0.01">
    <input class="form-control mb-2" placeholder="Beschreibung"  name="beschreibung">
    <button class="btn btn-success" name="speichern">Speichern</button>
    <a href="index.php" class="btn btn-secondary">Zurück</a>
</form>

</body>
</html>