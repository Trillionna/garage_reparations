<section class="statistiques">

    <article class="statistique">
        <div class="icone">💰</div>

        <div>
            <p>Chiffre d'affaires</p>

            <h3>
                <?= number_format(
                    $chiffreAffaires,
                    0,
                    ",",
                    " "
                ) ?>
                FCFA
            </h3>
        </div>
    </article>

    <article class="statistique">
        <div class="icone">🔧</div>

        <div>
            <p>Intervention la plus fréquente</p>

            <?php if ($interventionFrequente === null): ?>

                <h3>Aucune donnée</h3>

            <?php else: ?>

                <h3>
                    <?= htmlspecialchars(
                        $interventionFrequente[
                            "type_intervention"
                        ]
                    ) ?>
                </h3>

                <small>
                    <?= (int) $interventionFrequente["nombre"] ?>
                    intervention(s)
                </small>

            <?php endif; ?>
        </div>
    </article>

    <article class="statistique">
        <div class="icone">🚗</div>

        <div>
            <p>Véhicules en attente</p>

            <h3>
                <?= count($reparations) ?>
            </h3>
        </div>
    </article>

</section>