<section class="form-page">

    <!-- INTRODUCTION -->
    <section class="form-page__intro">
        <p class="form-page__subtitle">Un message pour demain</p>

        <h1 class="form-page__title">
            Créer une capsule temporelle
        </h1>

        <p class="form-page__description">
            Déposez un souvenir, un message ou un objectif
            et choisissez quand vous souhaitez le redécouvrir.
        </p>
    </section>

    <!-- FORMULAIRE -->
    <section class="form-page__content">

        <form class="capsule-form" action="#" method="POST">

            <!-- TITRE -->
            <div class="capsule-form__group">
                <label for="title" class="capsule-form__label">
                    Titre de la capsule
                </label>

                <input
                    type="text"
                    id="title"
                    name="title"
                    class="capsule-form__input"
                    placeholder="Exemple : Un souvenir inoubliable"
                    maxlength="100"
                    required>
            </div>

            <!-- CATEGORIE -->
            <div class="capsule-form__group">
                <label for="category" class="capsule-form__label">
                    Catégorie
                </label>

                <select id="category" name="category" class="capsule-form__select" r equired>
                    <option value="">Choisissez une catégorie</option>
                    <option value="souvenir">Souvenir</option>
                    <option value="message">Message</option>
                    <option value="objectif">Objectif</option>
                    <option value="autre">Autre</option>
                </select>
            </div>

            <!-- AUTEUR -->
            <div class="capsule-form__group">
                <label for="author" class="capsule-form__label">
                    Votre nom ou pseudonyme
                </label>

                <input
                    type="text"
                    id="author"
                    name="author"
                    class="capsule-form__input"
                    placeholder="Exemple : Camille"
                    maxlength="50"
                    required>
            </div>

            <!-- DESTINATAIRE -->
            <div class="capsule-form__group">
                <label for="recipient" class="capsule-form__label">
                    Destinataire
                </label>
                <input type="text" id="recipient" name="recipient" class="capsule-form__input" placeholder="Exemple : Alex" maxlength="50" required>
            </div>

            <!-- CONTENU -->
            <div class="capsule-form__group">
                <label for="content" class="capsule-form__label">
                    Votre message
                </label>

                <textarea
                    id="content"
                    name="content"
                    class="capsule-form__textarea"
                    placeholder="Écrivez votre message pour le futur..."
                    rows="8"
                    required></textarea>
            </div>

            <!-- DATE D'OUVERTURE -->
            <div class="capsule-form__group">
                <label for="opening_date" class="capsule-form__label">
                    Date d'ouverture de la capsule
                </label>

                <input
                    type="date"
                    id="opening_date"
                    name="opening_date"
                    class="capsule-form__input"
                    required>

                <p class="capsule-form__help">
                    Choisissez une date future à laquelle votre message
                    pourra être découvert.
                </p>
            </div>

            <!-- VALIDATION -->
            <div class="capsule-form__actions">
                <button
                    type="submit"
                    class="button button--primary">
                    Sceller ma capsule
                </button>

                <a
                    href="index.php?page=wall"
                    class="button button--secondary">
                    Annuler
                </a>
            </div>

        </form>

    </section>

</section>