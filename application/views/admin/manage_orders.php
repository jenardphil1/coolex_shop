<div class="row g-0">
    <!-- Sidebar Partition -->
    <div class="col-md-3 col-lg-2 d-none d-md-block">
        <?php $this->load->view('admin/sidebar'); ?>
    </div>

    <!-- Main Content Partition -->
    <div class="col-md-9 col-lg-10 p-4 p-xl-5" style="background: #f7f8fc; min-height: 100vh;">

        <!-- ── Page Header ── -->
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
            <div>
                <div class="text-muted small fw-bold text-uppercase mb-1" style="font-size: 0.65rem; letter-spacing: 2px;">
                    <i class="fas fa-shopping-basket me-1"></i> Admin Panel
                </div>
                <h1 class="fw-black m-0" style="font-size: clamp(1.4rem,3vw,2rem);">Manage Orders</h1>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <button class="btn btn-outline-secondary rounded-pill fw-bold px-4 btn-sm"
                        onclick="window.print()">
                    <i class="fas fa-print me-2"></i>Print
                </button>
                <a href="<?= site_url('Admin/manage_orders') ?>" class="btn btn-outline-dark rounded-pill fw-bold px-4 btn-sm">
                    <i class="fas fa-sync-alt me-2"></i>Refresh
                </a>
            </div>
        </div>

        <!-- ── Stat Cards ── -->
        <?php
            $total      = count($orders);
            $to_pay     = count(array_filter($orders, function($o) { return $o->status === 'To Pay'; }));
            $pending    = count(array_filter($orders, function($o) { return $o->status === 'Pending Verification'; }));
            $to_ship    = count(array_filter($orders, function($o) { return $o->status === 'To Ship'; }));
            $completed  = count(array_filter($orders, function($o) { return $o->status === 'Completed'; }));
            $cancelled  = count(array_filter($orders, function($o) { return $o->status === 'Cancelled'; }));
        ?>
        <div class="row g-3 mb-4">
            <?php $stats = [
                ['label'=>'All Orders',          'val'=>$total,     'color'=>'#6c757d', 'icon'=>'fa-list'],
                ['label'=>'Awaiting Payment',    'val'=>$to_pay,    'color'=>'#f0ad4e', 'icon'=>'fa-clock'],
                ['label'=>'Pending Verification','val'=>$pending,   'color'=>'#17a2b8', 'icon'=>'fa-search-dollar'],
                ['label'=>'To Ship',             'val'=>$to_ship,   'color'=>'#007bff', 'icon'=>'fa-box'],
                ['label'=>'Completed',           'val'=>$completed, 'color'=>'#28a745', 'icon'=>'fa-check-circle'],
                ['label'=>'Cancelled',           'val'=>$cancelled, 'color'=>'#dc3545', 'icon'=>'fa-times-circle'],
            ]; ?>
            <?php foreach ($stats as $s): ?>
            <div class="col-6 col-sm-4 col-xl-2">
                <div class="card border-0 rounded-4 shadow-sm h-100 text-center py-3 px-2"
                     style="border-left: 4px solid <?= $s['color'] ?> !important; border-left-width: 4px !important;">
                    <div style="font-size: 1.6rem; color: <?= $s['color'] ?>;">
                        <i class="fas <?= $s['icon'] ?>"></i>
                    </div>
                    <div class="fw-black" style="font-size: 1.5rem; color: <?= $s['color'] ?>;"><?= $s['val'] ?></div>
                    <div class="text-muted" style="font-size: 0.65rem; letter-spacing: 0.5px;"><?= $s['label'] ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- ── Search + Filter ── -->
        <div class="card border-0 shadow-sm rounded-4 mb-4 p-3">
            <div class="row g-2 align-items-center">
                <div class="col-md-6">
                    <div class="input-group rounded-3 overflow-hidden shadow-sm">
                        <span class="input-group-text bg-white border-end-0 text-muted">
                            <i class="fas fa-search"></i>
                        </span>
                        <input type="text" id="orderSearch" class="form-control border-start-0 ps-0"
                               placeholder="Search by name, email or order ID…">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="d-flex gap-2 flex-wrap">
                        <?php $filters = ['All', 'To Pay', 'Pending Verification', 'To Ship', 'To Receive', 'Completed', 'Cancelled']; ?>
                        <?php foreach ($filters as $f): ?>
                        <button class="btn btn-sm rounded-pill fw-bold px-3 filter-btn <?= $f === 'All' ? 'btn-dark' : 'btn-outline-secondary' ?>"
                                data-filter="<?= $f ?>"><?= $f ?></button>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- ── Orders Table ── -->
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="ordersTable">
                    <thead style="background: #1a1a2e;">
                        <tr>
                            <th class="ps-4 py-3 text-white fw-bold small text-uppercase" style="font-size: 0.7rem; letter-spacing: 1px;">#</th>
                            <th class="py-3 text-white fw-bold small text-uppercase" style="font-size: 0.7rem; letter-spacing: 1px;">Customer</th>
                            <th class="py-3 text-white fw-bold small text-uppercase" style="font-size: 0.7rem; letter-spacing: 1px;">Date Ordered</th>
                            <th class="py-3 text-white fw-bold small text-uppercase" style="font-size: 0.7rem; letter-spacing: 1px;">Cards Total</th>
                            <th class="py-3 text-white fw-bold small text-uppercase" style="font-size: 0.7rem; letter-spacing: 1px;">Shipping</th>
                            <th class="py-3 text-white fw-bold small text-uppercase" style="font-size: 0.7rem; letter-spacing: 1px;">Payment</th>
                            <th class="py-3 text-white fw-bold small text-uppercase" style="font-size: 0.7rem; letter-spacing: 1px;">Status</th>
                            <th class="py-3 text-center text-white fw-bold small text-uppercase" style="font-size: 0.7rem; letter-spacing: 1px;">Action</th>
                        </tr>
                    </thead>
                    <tbody id="ordersBody">
                        <?php if (empty($orders)): ?>
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <div style="font-size: 3rem; opacity: 0.2;"><i class="fas fa-inbox"></i></div>
                                    <div class="fw-bold mt-2">No orders found in the system.</div>
                                </td>
                            </tr>
                        <?php else: ?>
                        <?php foreach ($orders as $order): ?>
                            <?php
                                $status = $order->status;
                                $badge_colors = [
                                    'To Pay'               => ['bg'=>'#fff3cd', 'color'=>'#856404', 'icon'=>'fa-clock'],
                                    'Pending Verification' => ['bg'=>'#d1ecf1', 'color'=>'#0c5460', 'icon'=>'fa-search-dollar'],
                                    'To Ship'              => ['bg'=>'#cce5ff', 'color'=>'#004085', 'icon'=>'fa-box'],
                                    'To Receive'           => ['bg'=>'#d4edda', 'color'=>'#155724', 'icon'=>'fa-truck'],
                                    'Completed'            => ['bg'=>'#d4edda', 'color'=>'#155724', 'icon'=>'fa-check-circle'],
                                    'Cancelled'            => ['bg'=>'#f8d7da', 'color'=>'#721c24', 'icon'=>'fa-times-circle'],
                                ];
                                $bc = $badge_colors[$status] ?? ['bg'=>'#e2e3e5','color'=>'#383d41','icon'=>'fa-question'];
                                $has_receipt = !empty($order->payment_receipt);
                                $has_ref     = !empty($order->payment_ref_no);
                            ?>
                            <tr class="order-row bg-white border-bottom"
                                data-status="<?= htmlspecialchars($status) ?>"
                                data-search="<?= strtolower($order->id . ' ' . $order->first_name . ' ' . $order->last_name . ' ' . $order->email) ?>">

                                <!-- Order ID -->
                                <td class="ps-4 fw-black text-muted" style="font-size: 0.85rem;">#<?= $order->id ?></td>

                                <!-- Customer -->
                                <td>
                                    <div class="fw-bold text-dark"><?= htmlspecialchars($order->first_name . ' ' . $order->last_name) ?></div>
                                    <div class="text-muted" style="font-size: 0.72rem;"><?= htmlspecialchars($order->email) ?></div>
                                </td>

                                <!-- Date -->
                                <td>
                                    <div class="fw-bold small"><?= date('M d, Y', strtotime($order->created_at ?? now())) ?></div>
                                    <div class="text-muted" style="font-size: 0.7rem;"><?= date('h:i A', strtotime($order->created_at ?? now())) ?></div>
                                </td>

                                <!-- Total -->
                                <td class="fw-black text-dark"><?= format_php($order->total_amount, false) ?></td>

                                <!-- Shipping (COD) -->
                                <td>
                                    <span class="badge rounded-pill px-2 py-1 fw-bold"
                                          style="background: rgba(255,193,7,0.15); color: #856404; font-size: 0.65rem; letter-spacing: 0.5px;">
                                        <i class="fas fa-truck me-1"></i>COD
                                    </span>
                                </td>

                                <!-- Payment Proof -->
                                <td>
                                    <?php if ($has_receipt || $has_ref): ?>
                                        <span class="badge rounded-pill px-2 py-1 fw-bold"
                                              style="background: rgba(40,167,69,0.12); color: #155724; font-size: 0.65rem;">
                                            <i class="fas fa-check me-1"></i>Submitted
                                        </span>
                                    <?php else: ?>
                                        <span class="badge rounded-pill px-2 py-1 fw-bold"
                                              style="background: rgba(220,53,69,0.1); color: #721c24; font-size: 0.65rem;">
                                            <i class="fas fa-times me-1"></i>No Proof
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <!-- Status Badge -->
                                <td>
                                    <span class="badge rounded-pill fw-bold px-3 py-2"
                                          style="background: <?= $bc['bg'] ?>; color: <?= $bc['color'] ?>; font-size: 0.7rem;">
                                        <i class="fas <?= $bc['icon'] ?> me-1"></i><?= $status ?>
                                    </span>
                                </td>

                                <!-- Actions -->
                                <td class="text-center pe-4">
                                    <a href="<?= site_url('Admin/view_order/' . $order->id) ?>"
                                       class="btn btn-sm rounded-pill fw-bold px-3"
                                       style="background: #1a1a2e; color: #fff; font-size: 0.75rem; letter-spacing: 0.5px; border: none;">
                                        <i class="fas fa-eye me-1"></i>View
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Table Footer -->
            <div class="px-4 py-3 bg-white border-top d-flex justify-content-between align-items-center">
                <span class="text-muted small" id="visible-count">Showing <?= count($orders) ?> order<?= count($orders) != 1 ? 's' : '' ?></span>
                <span class="text-muted" style="font-size: 0.7rem; opacity: 0.6;">Last updated: <?= date('F j, Y \a\t g:i A') ?></span>
            </div>
        </div>

    </div>
</div>

<script>
// ── Filter Tabs ───────────────────────────────────────────────────────────
document.querySelectorAll('.filter-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.filter-btn').forEach(b => {
            b.className = 'btn btn-sm rounded-pill fw-bold px-3 filter-btn btn-outline-secondary';
        });
        this.className = 'btn btn-sm rounded-pill fw-bold px-3 filter-btn btn-dark';
        applyFilters();
    });
});

// ── Search ────────────────────────────────────────────────────────────────
document.getElementById('orderSearch').addEventListener('input', applyFilters);

function applyFilters() {
    const filter = document.querySelector('.filter-btn.btn-dark')?.dataset.filter ?? 'All';
    const query  = document.getElementById('orderSearch').value.toLowerCase().trim();
    let visible  = 0;

    document.querySelectorAll('.order-row').forEach(row => {
        const matchFilter = filter === 'All' || row.dataset.status === filter;
        const matchSearch = !query || row.dataset.search.includes(query);
        const show = matchFilter && matchSearch;
        row.style.display = show ? '' : 'none';
        if (show) visible++;
    });

    document.getElementById('visible-count').textContent =
        `Showing ${visible} order${visible !== 1 ? 's' : ''}`;
}
</script>
