<?= $this->extend('layouts/main') ?>
<?= $this->section('contenido') ?>

<h2>Nuevo cliente</h2>

<form method="post" action="<?= base_url('clientes/guardar') ?>">
    <label>Nombre:</label>
    <input type="text" name="txt_name" required>

    <label>Correo:</label>
    <input type="email" name="txt_email" required>

    <label>Teléfono:</label>
    <input type="text" name="txt_phone" required>

    <label>Dirección:</label>
    <input type="text" name="txt_address">

    <button type="submit">Guardar cliente</button>
</form>

<?= $this->endSection() ?>