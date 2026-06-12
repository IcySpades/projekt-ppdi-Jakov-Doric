<?php
$xml = simplexml_load_file("proizvodi.xml");

$proizvodac_filter = isset($_GET["proizvodac"]) ? trim($_GET["proizvodac"]) : "";
$model_filter = isset($_GET["model"]) ? trim($_GET["model"]) : "";
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Proizvodi</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    </head> <!--Jakov Dorić JMBAG:0246120792-->
    <body class="p-4">

    <h1>Proizvodi</h1>

    <form method="GET" class="row g-2 mb-3">
        <div class="col-auto">
            <input type="text" name="proizvodac" class="form-control" placeholder="Proizvođač" value="<?= htmlspecialchars($proizvodac_filter) ?>">
        </div>

        <div class="col-auto">
            <input type="text" name="model" class="form-control" placeholder="Model" value="<?= htmlspecialchars($model_filter) ?>">
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-primary">Filtriraj</button>
        </div>
    </form>

    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Proizvodac</th>
                <th>Model</th>
                <th>Cijena</th>
                <th>Na zalihi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($xml->laptop as $laptop):

                $proizvodac = strtolower((string)$laptop->proizvodac);
                $model = strtolower((string)$laptop->model);

                if ($proizvodac_filter && strpos($proizvodac, strtolower($proizvodac_filter)) === false) {
                    continue;
                }

                if ($model_filter && strpos($model, strtolower($model_filter)) === false) {
                    continue;
                }
            ?>
            <tr>
                <td><?= htmlspecialchars($laptop->proizvodac) ?></td>
                <td><?= htmlspecialchars($laptop->model) ?></td>
                <td><?= htmlspecialchars($laptop->cijena) ?></td>
                <td><?= htmlspecialchars($laptop->zaliha) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    </body>
</html>