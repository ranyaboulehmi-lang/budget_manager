<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h3 class="text-center mb-4">💰 Créer un budget</h3>
                <form method="POST" action="<?= BASE_URL ?>/budget/create">
                    <div class="mb-3">
                        <label class="form-label">Nom du budget</label>
                        <input type="text" name="nom" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Plafond global (€)</label>
                        <input type="number" name="plafond" class="form-control" step="0.01" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Type de budget</label>
                        <select name="type" class="form-select">
                            <option value="individuel">Individuel</option>
                            <option value="partage">Partagé</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Créer le budget</button>
                </form>
            </div>
        </div>
    </div>
</div>