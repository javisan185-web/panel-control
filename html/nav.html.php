<nav class="navbar navbar-expand-md navbar-dark fixed-top bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">JAVIER SANTANA</a>
    <button
      class="navbar-toggler"
      type="button"
      data-bs-toggle="collapse"
      data-bs-target="#navbarCollapse"
      aria-controls="navbarCollapse"
      aria-expanded="false"
      aria-label="Toggle navigation"
    >
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarCollapse">
      <ul class="navbar-nav me-auto mb-2 mb-md-0">
        <?php // $vista la define cada página (principal.php, mensajes.php...): marcamos como 'active' solo la opción actual ?>
        <li class="nav-item">
          <a class="nav-link <?= $vista == 'principal' ? 'active' : '' ?>" href=".">Inicio</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $vista == 'mensajes' ? 'active' : '' ?>" href="mensajes.php">Mensajes</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $vista == 'perfil' ? 'active' : '' ?>" href="perfil.php">Perfil</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="logout.php">Salir</a>
        </li>
      </ul>
      <form class="d-flex" role="search">
        <input
          class="form-control me-2"
          type="search"
          placeholder="Search"
          aria-label="Search"
        />
        <button class="btn btn-outline-success" type="submit">
          Buscar
        </button>
      </form>
    </div>
  </div>
</nav>
