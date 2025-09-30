<?= $this->extend('layouts/main') ?>
<?= $this->section('contenido') ?>

<h2>CLIENTES</h2>

<form method="get" action="<?= base_url('clientes/buscar') ?>">
    <input type="text" name="query" placeholder="Buscar por nombre, correo o teléfono">
    <button type="submit">Buscar</button>
</form>

<a href="<?= base_url('clientes/formularioNuevo') ?>">
    <button>+ Nuevo cliente</button>
</a>

<table border="1" cellpadding="6" cellspacing="0">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Correo</th>
            <th>Teléfono</th>
            <th>Dirección</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($clientes as $cliente): ?>
            <tr>
                <td><?= $cliente['id'] ?></td>
                <td><?= $cliente['name'] ?></td>
                <td><?= $cliente['email'] ?></td>
                <td><?= $cliente['phone'] ?></td>
                <td><?= $cliente['address'] ?></td>
                <td>
                    <a href="<?= base_url('clientes/editar/' . $cliente['id']) ?>">
                        <button style="background-color: blue; color: white;">Editar</button>
                    </a>
                    <a href="<?= base_url('clientes/eliminar/' . $cliente['id']) ?>" onclick="return confirm('¿Eliminar este cliente?')">
                        <button style="background-color: red; color: white;">Eliminar</button>
                    </a>
                </td>
            </tr>
        <?php endforeach ?>
    </tbody>
</table>

<?= $this->endSection() ?>