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
        <td><?= htmlspecialchars($mensaje['nombre_completo']) ?></td>
        <td><?= htmlspecialchars($mensaje['email']) ?></td>
        <td><?= htmlspecialchars($mensaje['asunto']) ?></td>
        <td><?= $mensaje['mensaje'] ?></td>
    </tr>
    <?php endforeach; ?>
</table>
