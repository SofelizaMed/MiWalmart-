<?= $this->extend('layouts/main') ?>
<?= $this->section('contenido') ?>

<h2>Registrar nueva venta</h2>

<form method="post" action="<?= base_url('ventas/guardar') ?>">
    <label>Usuario:</label>
    <input type="number" name="txt_user_id" required>

    <label>Cliente:</label>
    <select name="txt_customer_id" required>
        <?php foreach ($clientes as $cliente): ?>
            <option value="<?= $cliente['id'] ?>"><?= $cliente['name'] ?></option>
        <?php endforeach ?>
    </select>

    <label>Fecha:</label>
    <input type="datetime-local" name="txt_sale_date" required>

    <label>Estado:</label>
    <input type="text" name="txt_status" required>

    <label>Total:</label>
    <input type="number" step="0.01" name="txt_total" required>

    <button type="submit">Guardar venta</button>
</form>

<?= $this->endSection() ?>