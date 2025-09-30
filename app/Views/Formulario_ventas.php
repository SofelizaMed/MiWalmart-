<?= $this->extend('layouts/main') ?>
<?= $this->section('contenido') ?>

<h2>Editar venta</h2>

<form method="post" action="<?= base_url('ventas/modificar') ?>">
    <input type="hidden" name="txt_id" value="<?= $venta['id'] ?>">

    <label>Usuario:</label>
    <input type="number" name="txt_user_id" value="<?= $venta['user_id'] ?>" required>

    <label>Cliente:</label>
    <select name="txt_customer_id" required>
        <?php foreach ($clientes as $cliente): ?>
            <option value="<?= $cliente['id'] ?>" <?= $cliente['id'] == $venta['customer_id'] ? 'selected' : '' ?>>
                <?= $cliente['name'] ?>
            </option>
        <?php endforeach ?>
    </select>

    <label>Fecha:</label>
    <input type="datetime-local" name="txt_sale_date" value="<?= date('Y-m-d\TH:i', strtotime($venta['sale_date'])) ?>" required>

    <label>Estado:</label>
    <input type="text" name="txt_status" value="<?= $venta['status'] ?>" required>

    <label>Total:</label>
    <input type="number" step="0.01" name="txt_total" value="<?= $venta['total'] ?>" required>

    <button type="submit">Actualizar venta</button>
</form>

<?= $this->endSection() ?>