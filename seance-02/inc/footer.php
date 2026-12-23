    </main>
    <footer class="border-top py-3 mt-5">
      <p class="text-center text-muted mb-0">© 2026 ITUniversity</p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
      const bouton = document.getElementById("basculeTheme");
      const html = document.documentElement;
      function majLibelle() {
        bouton.textContent = html.getAttribute("data-bs-theme") === "dark" ? "Thème clair" : "Thème sombre";
      }
      bouton.addEventListener("click", () => {
        const nouveau = html.getAttribute("data-bs-theme") === "dark" ? "light" : "dark";
        html.setAttribute("data-bs-theme", nouveau);
        localStorage.setItem("theme", nouveau);
        majLibelle();
      });
      majLibelle();
    </script>
  </body>
</html>