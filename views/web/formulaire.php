<section class="carte">

    <h2>Enregistrer un véhicule</h2>

    <form
        method="POST"
        action="index.php?action=enregistrer"
    >

        <div class="champ">
            <label for="plaque">
                Plaque d'immatriculation
            </label>

            <input
                type="text"
                id="plaque"
                name="plaque"
                placeholder="Exemple : DK-1234-AA"
                required
            >
        </div>

        <div class="champ">
            <label for="client">
                Nom du client
            </label>

            <input
                type="text"
                id="client"
                name="client"
                placeholder="Nom complet"
                required
            >
        </div>

        <div class="champ">
            <label for="heures">
                Nombre d'heures
            </label>

            <input
                type="number"
                id="heures"
                name="heures"
                min="1"
                required
            >
        </div>

        <div class="champ">
            <label for="type_intervention">
                Type d'intervention
            </label>

            <select
                id="type_intervention"
                name="type_intervention"
                required
            >
                <option value="">
                    Sélectionnez un type
                </option>

                <option value="DIAGNOSTIC">
                    Diagnostic
                </option>

                <option value="MECANIQUE">
                    Mécanique
                </option>

                <option value="CARROSSERIE">
                    Carrosserie
                </option>
            </select>
        </div>

        <button
            type="submit"
            class="bouton bouton-principal"
        >
            Enregistrer
        </button>

    </form>

</section>