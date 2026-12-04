<h1>Mensajes</h1>

<table class="table">
    <tr>
        <th>Nombre Completo</th>
        <th>Email</th>
        <th>Asunto</th>
        <th>Mensaje</th>
    </tr>
    <?php foreach($mensajes as $mensaje): ?>
    <tr>
        <?php // htmlspecialchars evita ataques XSS: muestra el HTML como texto en vez de ejecutarlo ?>
        <td><?= htmlspecialchars($mensaje['nombre_completo']) ?></td>
        <td><?= htmlspecialchars($mensaje['email']) ?></td>
        <td><?= htmlspecialchars($mensaje['asunto']) ?></td>
        <td><?= $mensaje['mensaje'] ?></td> <?php // PRUEBA: sin escapar para ver el ataque XSS. Volver a poner htmlspecialchars ?>
    </tr>
    <?php endforeach; ?>
</table>
