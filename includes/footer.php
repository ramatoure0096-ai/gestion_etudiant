<?php
/*
 * Fin de page de l'espace administration.
 * Variable optionnelle : $extra_scripts (HTML <script> ajouté avant </body>)
 */
?>
    </main>
</div>

<script>
    // Fermer le menu mobile avec Échap
    document.addEventListener('keydown', function (ev) {
        if (ev.key === 'Escape') document.body.classList.remove('nav-open');
    });
    // Confirmation avant suppression : <a data-confirm="Message ?">
    document.addEventListener('click', function (ev) {
        var lien = ev.target.closest('[data-confirm]');
        if (lien && !confirm(lien.getAttribute('data-confirm'))) ev.preventDefault();
    });
</script>
<?= $extra_scripts ?? '' ?>
</body>
</html>
