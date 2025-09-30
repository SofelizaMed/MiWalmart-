<?= $this->extend('layouts/main') ?>
<?= $this->section('contenido') ?>

<h2>VENTAS</h2>

<form method="get" action="<?= base_url('ventas/buscar') ?>">
    <input type="text" name="query" placeholder="Buscar por estado o total">
    <button type="submit">Buscar</button>
</form>

<a href="<?= base_url('ventas/formularioNuevo') ?>">
    <button>+ Nueva venta</button>
</a>

<table border="1" cellpadding="6" cellspacing="0">
    <thead>
        <tr>
            <th>ID</th>
            <th>Usuario</th>
            <th>Cliente</th>
            <th>Fecha</th>
            <th>Estado</th>
            <th>Total</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($ventas as $venta): ?>
            <tr>
                <td><?= $venta['id'] ?></td>
                <td><?= $venta['user_id'] ?></td>
                <td><?= $venta['customer_id'] ?></td>
                <td><?= $venta['sale_date'] ?></td>
                <td><?= $venta['status'] ?></td>
                <td>Q <?= number_format($venta['total'], 2) ?></td>
                <td>
                    <a href="<?= base_url('ventas/editar/' . $venta['id']) ?>">
                        <button style="background-color: blue; color: white;">Editar</button>
                    </a>
                    <a href="<?= base_url('ventas/eliminar/' . $venta['id']) ?>" onclick="return confirm('¿Eliminar esta venta?')">
                        <button style="background-color: red; color: white;">Eliminar</button>
                    </a>
                </td>
            </tr>
        <?php endforeach ?>
    </tbody>
</table>

<?= $this->endSection() ?>