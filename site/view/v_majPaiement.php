<?php
// v_majPaiement.php - Formulaire pour mettre à jour le statut de paiement
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4>Mettre à jour le statut de paiement</h4>
                </div>
                <div class="card-body">
                    <?php if (!empty($message)): ?>
                        <div class="alert alert-<?= $messageType === 'success' ? 'success' : 'danger' ?>" role="alert">
                            <?= htmlspecialchars($message) ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label for="adoption" class="form-label">Sélectionner une adoption</label>
                            <select class="form-control" id="adoption" name="adoption" required onchange="updateIds(this)">
                                <option value="">-- Choisir une adoption --</option>
                                <?php foreach ($adoptions as $adoption): ?>
                                    <option value="<?= $adoption['idClient'] ?>|<?= $adoption['idAnimal'] ?>">
                                        Client #<?= $adoption['idClient'] ?> - Animal #<?= $adoption['idAnimal'] ?> 
                                        (Payé: <?= $adoption['paye'] ? 'Oui' : 'Non' ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <input type="hidden" id="idClient" name="idClient" value="">
                        <input type="hidden" id="idAnimal" name="idAnimal" value="">

                        <div class="mb-3">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="paye" name="paye" value="1">
                                <label class="form-check-label" for="paye">
                                    Marquer comme payé
                                </label>
                            </div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="index.php?chx1=procedure&chx2=accueilProcedure" class="btn btn-secondary">Annuler</a>
                            <button type="submit" class="btn btn-primary">Mettre à jour</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function updateIds(select) {
    const value = select.value;
    if (value) {
        const [idClient, idAnimal] = value.split('|');
        document.getElementById('idClient').value = idClient;
        document.getElementById('idAnimal').value = idAnimal;
    }
}
</script>
