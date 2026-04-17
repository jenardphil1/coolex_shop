</div> <!-- End Main Container established in header.php -->

<?php if (!($this->router->fetch_class() == 'Dashboard' && $this->router->fetch_method() == 'index')): ?>
<!-- Global Footer -->
<footer class="bg-dark text-white text-center py-3 mt-5 border-top border-danger border-3">
    <div class="container">
        <p class="mb-0">&copy; <?= date('Y') ?> PokéMarket. All rights reserved.</p>
    </div>
</footer>
<?php endif; ?>

<!-- Load Local Bootstrap JS (if you have it, optional) -->
<script src="<?= base_url('assets/js/bootstrap.bundle.min.js') ?>"></script>

</body>
</html>
