<div class="row justify-content-center mt-5">
    <div class="col-md-6 col-lg-4">
        <h2 class="text-center mb-4">Account Login</h2>
        
        <?php echo validation_errors('<div class="alert alert-danger">', '</div>'); ?>
        
        <?php if($this->session->flashdata('error')): ?>
            <div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
        <?php endif; ?>

        <div class="card shadow-sm">
            <div class="card-body">
                <form action="<?= site_url('Customer/login') ?>" method="post">
                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input class="form-control" type="email" name="email" id="email" placeholder="Enter your email" required>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label text-muted small fw-bold text-uppercase">Password</label>
                        <div class="input-group">
                            <input class="form-control" type="password" name="password" id="password" placeholder="Enter your password" required style="border-right: none;">
                            <div class="input-group-append">
                                <span class="input-group-text bg-white" id="togglePassword" style="cursor: pointer; border-left: none; border-top-right-radius: 8px; border-bottom-right-radius: 8px;">
                                    <i class="fas fa-eye text-muted" id="eyeIcon"></i>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="modern-btn modern-btn-primary w-100 py-3 fw-bold">Login to Account</button>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="text-center mt-3">
            <p class="text-muted">Don't have an account? <a href="<?= site_url('Customer/register') ?>" class="text-secondary fw-bold">Register here</a></p>
        </div>
    </div>
</div>

<script>
document.getElementById('togglePassword').addEventListener('click', function() {
    const password = document.getElementById('password');
    const eyeIcon = document.getElementById('eyeIcon');
    if (password.type === 'password') {
        password.type = 'text';
        eyeIcon.classList.remove('fa-eye');
        eyeIcon.classList.add('fa-eye-slash');
    } else {
        password.type = 'password';
        eyeIcon.classList.remove('fa-eye-slash');
        eyeIcon.classList.add('fa-eye');
    }
});
</script>