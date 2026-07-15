<?php
/**
 * footer.php — Cierre de HTML para páginas internas
 * Incluye copyright y cierre de tags.
 */
?>
    </div><!-- /.dashboard-layout -->

    <script>
        // Cerrar sidebar en mobile al hacer clic fuera
        document.addEventListener('click', function(e) {
            const sidebar = document.querySelector('.sidebar');
            const toggle = document.querySelector('.sidebar-toggle');
            if (sidebar && toggle && window.innerWidth <= 768) {
                if (!sidebar.contains(e.target) && !toggle.contains(e.target)) {
                    sidebar.classList.remove('open');
                }
            }
        });
    </script>
</body>
</html>
