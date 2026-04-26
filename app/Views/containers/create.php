<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Add Container<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="page-header">
    <h2><i class="bi bi-plus-circle"></i> Add New Container</h2>
    <p class="text-muted">Enter container details</p>
</div>

<div class="table-container">
    <?php if(session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger">
            <?php foreach(session()->getFlashdata('errors') as $error): ?>
                <?= $error ?><br>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    
    <form action="<?= base_url('containers/store') ?>" method="post">
        <?= csrf_field() ?>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Container Number *</label>
                <input type="text" name="container_no" class="form-control" value="<?= old('container_no') ?>" placeholder="e.g., MRSU8772835" required>
                <small class="text-muted">Unique container identification number</small>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Seal Number</label>
                <input type="text" name="seal_no" class="form-control" value="<?= old('seal_no') ?>" placeholder="e.g., CN0589245">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Loading Date *</label>
                <input type="date" name="loading_date" class="form-control" value="<?= old('loading_date') ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Estimated Arrival (ETA) *</label>
                <input type="date" name="eta" class="form-control" value="<?= old('eta') ?>" required>
            </div>
            <div class="col-md-12 mb-3">
                <label class="form-label">Consignee Name *</label>
                <input type="text" name="consignee_name" class="form-control" value="<?= old('consignee_name') ?>" placeholder="Receiver name" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Telephone</label>
                <input type="text" name="tel" class="form-control" value="<?= old('tel') ?>" placeholder="Contact number">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Destination *</label>
                <input type="text" name="destination" class="form-control" value="<?= old('destination', 'MONROVIA') ?>" required>
            </div>
        </div>
        <div class="mt-3">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Save Container
            </button>
            <a href="<?= base_url('containers') ?>" class="btn btn-secondary">
                <i class="bi bi-x-circle"></i> Cancel
            </a>
        </div>
    </form>
</div>

<?= $this->endSection() ?>