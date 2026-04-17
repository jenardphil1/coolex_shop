<div class="row justify-content-center mt-5 mb-5">
    <div class="col-md-5">

        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger shadow-sm border-0 fw-bold">
                <?= $this->session->flashdata('error') ?>
            </div>
        <?php endif; ?>

        <div class="card shadow border-warning" style="border-width: 2px;">
            <div class="card-header bg-warning text-dark text-center py-3">
                <h3 class="mb-0 fw-bold">👑 Create Administrator</h3>
            </div>
            <div class="card-body p-4 bg-light">

                <?php if (validation_errors()): ?>
                    <div class="alert alert-danger px-3 py-2" style="font-size: 0.9rem;">
                        <strong>Errors Detected:</strong><br>
                        <?= validation_errors() ?>
                    </div>
                <?php endif; ?>

                <form action="<?= site_url('Admin/add_admin_action') ?>" method="POST">

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary">First Name</label>
                            <input type="text" name="first_name" class="form-control"
                                value="<?= set_value('first_name') ?>" placeholder="John" required>
                        </div>
                        <div class="col-md-6 mt-3 mt-md-0">
                            <label class="form-label fw-bold text-secondary">Last Name</label>
                            <input type="text" name="last_name" class="form-control"
                                value="<?= set_value('last_name') ?>" placeholder="Doe" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-secondary">Email Address</label>
                        <input type="email" name="email" class="form-control" value="<?= set_value('email') ?>"
                            placeholder="trusted@example.com" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-secondary">Secure Password</label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold text-secondary">Confirm Secure Password</label>
                        <input type="password" name="password_confirm" class="form-control" placeholder="••••••••"
                            required>
                    </div>

                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-warning btn-lg fw-bold text-dark shadow-sm">Create</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>