    </section>

    <footer class="site-footer">
      <p>&copy; <?php echo date('Y'); ?> TiMarsan. Tous droits réservés.</p>
    </footer>

    <script>
      // on recupere toutes les fenetres
      var fenetres = document.querySelectorAll(".fenetre");

      // ouvrir une fenetre
      function ouvrirFenetre(id) {
        var fenetre = document.getElementById(id);

        if (fenetre) {
          fenetre.classList.add("open");
        }
      }

      // fermer une fenetre
      function fermerFenetre(event) {
        if (event.target.classList.contains("fenetre")) {
          event.target.classList.remove("open");
        }
      }

      // fermer quand on clique en dehors de la fenetre
      for (var j = 0; j < fenetres.length; j++) {
        fenetres[j].addEventListener("click", fermerFenetre);
      }
    </script>
    </body>

    </html>

