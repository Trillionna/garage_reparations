<section class="carte carte-liste">

    <h2>Véhicules en attente</h2>

    <?php if (empty($reparations)): ?>

        <div class="vide">
            Aucun véhicule en attente de réparation
        </div>

    <?php else: ?>

        <div class="tableau-responsive">

            <table>

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Plaque</th>
                        <th>Client</th>
                        <th>Heures</th>
                        <th>Intervention</th>
                        <th>Statut</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                <?php foreach ($reparations as $reparation): ?>

                    <tr>
                        <td>
                            <?= (int) $reparation["id"] ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $reparation["plaque_immatriculation"]
                            ) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $reparation["nom_client"]
                            ) ?>
                        </td>

                        <td>
                            <?= (int) $reparation["heures_travail"] ?>
                            h
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $reparation["type_intervention"]
                            ) ?>
                        </td>

                        <td>
                            <span class="statut">
                                <?= htmlspecialchars(
                                    $reparation["statut"]
                                ) ?>
                            </span>
                        </td>

                        <td>
                            <form
                                method="POST"
                                action="index.php?action=terminer"
                            >
                                <input
                                    type="hidden"
                                    name="id"
                                    value="<?= (int) $reparation["id"] ?>"
                                >

                                <button
                                    type="submit"
                                    class="bouton bouton-termine"
                                    onclick="
                                        return confirm(
                                            'Clôturer cette réparation ?'
                                        );
                                    "
                                >
                                    Terminé
                                </button>
                            </form>
                        </td>
                    </tr>

                <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    <?php endif; ?>

</section>