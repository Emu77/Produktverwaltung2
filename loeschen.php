<?php
if (isset($_GET['loeschen'])) {
    $jsondatei = ['id' => htmlspecialchars($_GET['id'])];
    $optionen  = [
        'http' => [
            'method'  => 'DELETE',
            'header'  => 'Content-Type: application/json',
            'content' => json_encode($jsondatei)
        ]
    ];
    $antwort     = file_get_contents("http://localhost/Produktverwaltung2/api/index.php", false, stream_context_create($optionen));
    $antwortjson = json_decode($antwort, true);
    header("Location: index.php?nachricht=" . $antwortjson['nachricht']);
    exit;
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Produkt löschen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2>Produkt löschen</h2>

<p>Möchten Sie dieses Produkt wirklich löschen?</p>

<a href="loeschen.php?id=<?= $_GET['id'] ?>&loeschen=1" class="btn btn-danger">Ja, löschen</a>
<a href="index.php" class="btn btn-secondary">Abbrechen</a>

</body>
</html>
```

---

**Neue Projektstruktur:**
```
/Produktverwaltung
├── index.php          ← Produktliste
├── hinzufuegen.php    ← Neues Produkt
├── bearbeiten.php     ← Produkt bearbeiten
├── loeschen.php       ← Produkt löschen
└── api/
    ├── db.php         ← Datenbankverbindung
    └── index.php      ← REST API