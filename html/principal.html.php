        <div class="bg-body-tertiary p-5 rounded">
            <h1>Bienvenido <?= htmlspecialchars($_SESSION['usuario']) ?></h1>
            <?php if(isset($_SESSION['inicio_sesion'])): ?>
            <p class="text-body-secondary">Sesión iniciada el <?= htmlspecialchars($_SESSION['inicio_sesion']) ?></p>
            <?php endif; ?>
            <p class="lead">
                This example is a quick exercise to illustrate how fixed to top navbar
                works. As you scroll, it will remain fixed to the top of your
                browser’s viewport.
            </p>
            <a
                class="btn btn-lg btn-primary"
                href="../components/navbar"
                role="button">View navbar docs &raquo;</a>
        </div>
