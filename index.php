<?php
$datei     = file_get_contents("http://localhost/Produktverwaltung2/api/index.php");
$jsondatei = json_decode($datei, true);
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Produktverwaltung</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2>Produktverwaltung</h2>

<?php if (isset($_GET['nachricht'])): ?>
    <div class="alert alert-info"><?= htmlspecialchars($_GET['nachricht']) ?></div>
<?php endif; ?>

<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th class="text-end">Preis</th>
            <th>Beschreibung</th>
            <th>Aktionen</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($jsondatei as $p): ?>
        <tr>
            <td><?= $p['id'] ?></td>
            <td><?= htmlspecialchars($p['name']) ?></td>
            <td class="text-end"><?= number_format($p['preis'], 2, ',', '.') ?> €</td>
            <td><?= htmlspecialchars($p['beschreibung']) ?></td>
            <td>
                <a href="bearbeiten.php?id=<?= $p['id'] ?>" class="btn btn-primary btn-sm">Bearbeiten</a>
                <a href="loeschen.php?id=<?= $p['id'] ?>" class="btn btn-danger btn-sm">Löschen</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<h4>Neues Produkt anlegen</h4>

<form action="hinzufuegen.php" method="post">
    <input class="form-control mb-2" type="text"   name="name"         placeholder="Name">
    <input class="form-control mb-2" type="number" name="preis"        placeholder="Preis" step="0.01">
    <input class="form-control mb-2" type="text"   name="beschreibung" placeholder="Beschreibung">
    <button class="btn btn-success" name="speichern">Speichern</button>
    <a href="index.php" class="btn btn-secondary">Abbrechen</a>
</form>

</body>
</html>