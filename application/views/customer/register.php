<div class="row justify-content-center mt-5">
    <div class="col-md-8 col-lg-6">
        <h2 class="text-center mb-4">Create an Account</h2>
        
        <?php echo validation_errors('<div class="alert alert-danger">', '</div>'); ?>

        <div class="card shadow-sm">
            <div class="card-body">
                <form action="<?= site_url('Customer/register') ?>" method="post">
                    
                    <div class="row mb-3">
                        <div class="col">
                            <label for="first_name" class="form-label text-muted small fw-bold text-uppercase">First Name</label>
                            <input class="form-control" type="text" name="first_name" id="first_name" required>
                        </div>
                        <div class="col">
                            <label for="last_name" class="form-label text-muted small fw-bold text-uppercase">Last Name</label>
                            <input class="form-control" type="text" name="last_name" id="last_name" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label text-muted small fw-bold text-uppercase">Email Address</label>
                        <input class="form-control" type="email" name="email" id="email" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label text-muted small fw-bold text-uppercase">Password</label>
                        <div class="input-group">
                            <input class="form-control" type="password" name="password" id="password" required style="border-right: none;">
                            <div class="input-group-append">
                                <span class="input-group-text bg-white" id="togglePassword" style="cursor: pointer; border-left: none; border-top-right-radius: 8px; border-bottom-right-radius: 8px;">
                                    <i class="fas fa-eye text-muted" id="eyeIcon"></i>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="password_confirm" class="form-label text-muted small fw-bold text-uppercase">Confirm Password</label>
                        <div class="input-group">
                            <input class="form-control" type="password" name="password_confirm" id="password_confirm" required style="border-right: none;">
                            <div class="input-group-append">
                                <span class="input-group-text bg-white" id="toggleConfirmPassword" style="cursor: pointer; border-left: none; border-top-right-radius: 8px; border-bottom-right-radius: 8px;">
                                    <i class="fas fa-eye text-muted" id="confirmEyeIcon"></i>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="modern-btn modern-btn-primary w-100 py-3 fw-bold">Register New Account</button>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="text-center mt-3">
            <p class="text-muted">Already have an account? <a href="<?= site_url('Customer/login') ?>" class="text-secondary fw-bold">Login here</a></p>
        </div>
    </div>
</div>

<script>
function setupToggle(buttonId, inputId, iconId) {
    document.getElementById(buttonId).addEventListener('click', function() {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    });
}
setupToggle('togglePassword', 'password', 'eyeIcon');
setupToggle('toggleConfirmPassword', 'password_confirm', 'confirmEyeIcon');
</script>