<?php //include 'view/header.php'; ?>

<h1 class="mb-4">Liste des espèces</h1>

<table class="table table-bordered table-hover">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Libellé</th>
        </tr>
    </thead>

    <tbody>
    <?php foreach ($especes as $e): ?>
        <tr>
            <td><?= $e->getId() ?></td>
            <td><?= $e->getLibelleEspece() ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<?php include 'view/footer.php'; ?>
