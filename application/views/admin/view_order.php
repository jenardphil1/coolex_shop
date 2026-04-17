<?php
// ── Status config (reused across the view) ─────────────────────────────────
$status = $order->status;
$status_map = [
    'To Pay'               => ['color'=>'#856404', 'bg'=>'#fff3cd', 'icon'=>'fa-clock',          'step'=>1],
    'Pending Verification' => ['color'=>'#0c5460', 'bg'=>'#d1ecf1', 'icon'=>'fa-search-dollar',  'step'=>2],
    'To Ship'              => ['color'=>'#004085', 'bg'=>'#cce5ff', 'icon'=>'fa-box',             'step'=>3],
    'To Receive'           => ['color'=>'#155724', 'bg'=>'#d4edda', 'icon'=>'fa-truck',           'step'=>4],
    'Completed'            => ['color'=>'#155724', 'bg'=>'#d4edda', 'icon'=>'fa-check-circle',    'step'=>5],
    'Cancelled'            => ['color'=>'#721c24', 'bg'=>'#f8d7da', 'icon'=>'fa-times-circle',    'step'=>0],
];
$sc = $status_map[$status] ?? ['color'=>'#383d41','bg'=>'#e2e3e5','icon'=>'fa-question','step'=>0];
$current_step = $sc['step'];
$pipeline = ['To Pay', 'Pending Verification', 'To Ship', 'To Receive', 'Completed'];
?>

<style>
.timeline-step { display: flex; flex-direction: column; align-items: center; flex: 1; position: relative; }
.timeline-step::before { content: ''; position: absolute; top: 18px; right: -50%; width: 100%; height: 2px; background: #dee2e6; z-index: 0; }
.timeline-step:last-child::before { display: none; }
.timeline-dot { width: 38px; height: 38px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.85rem; position: relative; z-index: 1; transition: all .2s; }
.timeline-label { font-size: 0.6rem; letter-spacing: 0.5px; margin-top: 6px; font-weight: 700; text-align: center; text-transform: uppercase; }
.step-done  .timeline-dot { background: #1a1a2e; color: #fff; }
.step-done::before        { background: #1a1a2e !important; }
.step-active .timeline-dot{ background: <?= $sc['bg'] ?>; color: <?= $sc['color'] ?>; border: 2px solid <?= $sc['color'] ?>; }
.step-pending .timeline-dot{ background: #f8f9fa; color: #adb5bd; border: 2px dashed #dee2e6; }
.info-chip { background: #f8f9fa; border: 1px solid #e9ecef; border-radius: 12px; padding: 10px 16px; }
.info-chip .label { font-size: 0.6rem; letter-spacing: 1px; font-weight: 700; text-transform: uppercase; color: #adb5bd; margin-bottom: 2px; }
.info-chip .value { font-weight: 800; font-size: 0.95rem; color: #1a1a2e; }
.cat-badge { font-size: 0.6rem; letter-spacing: 1px; font-weight: 700; text-transform: uppercase; padding: 3px 10px; border-radius: 50px; }
</style>

<div class="row g-0">
    <!-- Sidebar -->
    <div class="col-md-3 col-lg-2 d-none d-md-block">
        <?php $this->load->view('admin/sidebar'); ?>
    </div>

    <!-- Main Content -->
    <div class="col-md-9 col-lg-10 p-4 p-xl-5" style="background: #f7f8fc; min-height: 100vh;">

        <!-- ── Page Header ── -->
        <div class="mb-4">
            <a href="<?= site_url('Admin/manage_orders') ?>" class="text-muted small text-decoration-none fw-bold">
                <i class="fas fa-arrow-left me-1"></i> All Orders
            </a>
            <div class="d-flex flex-wrap justify-content-between align-items-start mt-2 gap-3">
                <div>
                    <div class="text-muted small fw-bold text-uppercase mb-1" style="font-size: 0.65rem; letter-spacing: 2px;">Admin Panel · Order Review</div>
                    <h1 class="fw-black m-0" style="font-size: clamp(1.4rem,3vw,2rem);">
                        Order <span style="color: #dc3545;">#<?= $order->id ?></span>
                    </h1>
                </div>
                <div class="d-flex gap-2 flex-wrap align-items-center">
                    <span class="badge fw-bold px-3 py-2 rounded-pill" style="background:<?= $sc['bg'] ?>; color:<?= $sc['color'] ?>; font-size: 0.75rem;">
                        <i class="fas <?= $sc['icon'] ?> me-1"></i><?= $status ?>
                    </span>
                    <button class="btn btn-outline-secondary btn-sm rounded-pill fw-bold px-3" onclick="window.print()">
                        <i class="fas fa-print me-1"></i>Print
                    </button>
                </div>
            </div>
        </div>

        <!-- ── Order Progress Timeline ── -->
        <?php if ($status !== 'Cancelled'): ?>
        <div class="card border-0 shadow-sm rounded-4 mb-4 p-4">
            <div class="d-flex text-center" style="gap: 0;">
                <?php foreach ($pipeline as $i => $step):
                    $step_num = $i + 1;
                    if ($current_step > $step_num) $cls = 'step-done';
                    elseif ($current_step === $step_num) $cls = 'step-active';
                    else $cls = 'step-pending';
                    $icons = ['fa-clock','fa-search-dollar','fa-box','fa-truck','fa-check-circle'];
                ?>
                <div class="timeline-step <?= $cls ?>">
                    <div class="timeline-dot"><i class="fas <?= $icons[$i] ?>"></i></div>
                    <div class="timeline-label text-muted"><?= $step ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php else: ?>
        <div class="alert border-0 rounded-4 mb-4 fw-bold d-flex align-items-center gap-3" style="background:#f8d7da; color:#721c24;">
            <i class="fas fa-times-circle fa-lg"></i> This order has been <strong>Cancelled</strong>.
        </div>
        <?php endif; ?>

        <div class="row g-4">

            <!-- ── LEFT COLUMN ── -->
            <div class="col-xl-4">

                <!-- Customer Info -->
                <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
                    <div class="px-4 py-3 fw-black text-white d-flex align-items-center gap-2"
                         style="background: #1a1a2e; font-size: 0.8rem; letter-spacing: 1px; text-transform: uppercase;">
                        <i class="fas fa-user"></i> Customer
                    </div>
                    <div class="p-4">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center fw-black text-white flex-shrink-0"
                                 style="width:48px;height:48px;background:linear-gradient(135deg,#dc3545,#a71d2a);font-size:1.1rem;">
                                <?= strtoupper(substr($order->first_name, 0, 1)) ?>
                            </div>
                            <div>
                                <div class="fw-black"><?= htmlspecialchars($order->first_name . ' ' . $order->last_name) ?></div>
                                <div class="text-muted" style="font-size:0.78rem;"><?= htmlspecialchars($order->email) ?></div>
                            </div>
                        </div>

                        <div class="d-flex flex-column gap-2">
                            <div class="info-chip">
                                <div class="label"><i class="fas fa-phone me-1"></i>Phone</div>
                                <div class="value"><?= htmlspecialchars($order->phone_number ?: '—') ?></div>
                            </div>
                            <div class="info-chip">
                                <div class="label"><i class="fas fa-calendar me-1"></i>Order Date</div>
                                <div class="value"><?= date('F j, Y · g:i A', strtotime($order->created_at ?? now())) ?></div>
                            </div>
                            <div class="info-chip">
                                <div class="label"><i class="fas fa-map-marker-alt me-1"></i>Delivery Address</div>
                                <div class="value" style="font-size:0.85rem; line-height:1.5;"><?= nl2br(htmlspecialchars($order->shipping_address ?: '—')) ?></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment Verification -->
                <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
                    <div class="px-4 py-3 fw-black text-white d-flex align-items-center gap-2"
                         style="background: #1a1a2e; font-size: 0.8rem; letter-spacing: 1px; text-transform: uppercase;">
                        <i class="fas fa-file-invoice-dollar"></i> Payment Verification
                    </div>
                    <div class="p-4">
                        <?php if (!empty($order->payment_ref_no)): ?>
                        <div class="p-3 rounded-3 mb-3" style="background:rgba(23,162,184,0.08); border: 1.5px solid rgba(23,162,184,0.25);">
                            <div class="text-muted fw-bold text-uppercase mb-1" style="font-size:0.62rem; letter-spacing:1px;">
                                <i class="fas fa-hashtag me-1"></i> GCash Ref. Number
                            </div>
                            <div class="fw-black font-monospace" style="font-size:1.15rem; color:#0c5460; letter-spacing:2px;">
                                <?= htmlspecialchars($order->payment_ref_no) ?>
                            </div>
                        </div>
                        <?php endif; ?>

                        <?php if (!empty($order->payment_receipt)): ?>
                        <div class="text-muted small mb-2 fw-bold">Receipt / Screenshot</div>
                        <a href="<?= base_url($order->payment_receipt) ?>" target="_blank"
                           class="d-block rounded-3 overflow-hidden border shadow-sm" style="max-height: 250px;">
                            <img src="<?= base_url($order->payment_receipt) ?>" class="img-fluid w-100" alt="GCash Receipt"
                                 style="object-fit:cover; transition:transform .3s;" onmouseover="this.style.transform='scale(1.03)'" onmouseout="this.style.transform='scale(1)'">
                        </a>
                        <div class="text-center mt-2">
                            <a href="<?= base_url($order->payment_receipt) ?>" target="_blank" class="btn btn-sm btn-outline-secondary rounded-pill fw-bold px-3" style="font-size:0.72rem;">
                                <i class="fas fa-external-link-alt me-1"></i> Open Full Image
                            </a>
                        </div>
                        <?php else: ?>
                        <div class="text-center py-4 text-muted">
                            <div style="font-size:2.5rem; opacity:0.2;"><i class="fas fa-image"></i></div>
                            <div class="small fw-bold mt-2">No payment proof submitted yet.</div>
                        </div>
                        <?php endif; ?>

                        <?php if (empty($order->payment_ref_no) && empty($order->payment_receipt)): ?>
                        <div class="alert border-0 rounded-3 text-center py-3 mt-2" style="background:rgba(220,53,69,0.07);">
                            <i class="fas fa-exclamation-triangle text-danger me-2"></i>
                            <span class="small fw-bold text-danger">No payment information submitted.</span>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Update Status -->
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="px-4 py-3 fw-black text-white d-flex align-items-center gap-2"
                         style="background: #1a1a2e; font-size: 0.8rem; letter-spacing: 1px; text-transform: uppercase;">
                        <i class="fas fa-sliders-h"></i> Update Status
                    </div>
                    <div class="p-4">
                        <form action="<?= site_url('Admin/update_order_status') ?>" method="POST">
                            <input type="hidden" name="order_id" value="<?= $order->id ?>">
                            <div class="mb-3">
                                <label class="form-label fw-bold small text-uppercase text-muted" style="font-size:0.7rem; letter-spacing:1px;">Set New Status</label>
                                <select name="status" class="form-select fw-bold rounded-3 border-2">
                                    <?php
                                    $all_statuses = ['To Pay','Pending Verification','To Ship','To Receive','Completed','Cancelled'];
                                    foreach ($all_statuses as $s):
                                    ?>
                                    <option value="<?= $s ?>" <?= $order->status == $s ? 'selected' : '' ?>><?= $s ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <button type="submit" class="btn w-100 fw-black py-2 rounded-3 text-white"
                                    style="background: #1a1a2e; letter-spacing: 0.5px;">
                                <i class="fas fa-save me-2"></i>Save Status Change
                            </button>
                        </form>
                    </div>
                </div>

            </div>

            <!-- ── RIGHT COLUMN ── -->
            <div class="col-xl-8">

                <!-- Order Items -->
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="px-4 py-3 d-flex justify-content-between align-items-center"
                         style="background: #1a1a2e;">
                        <div class="fw-black text-white d-flex align-items-center gap-2" style="font-size:0.8rem; letter-spacing:1px; text-transform:uppercase;">
                            <i class="fas fa-layer-group"></i> Items in this Order
                        </div>
                        <span class="badge rounded-pill fw-bold px-3 py-2" style="background:rgba(255,255,255,0.15); color:#fff; font-size:0.7rem;">
                            <?= count($items) ?> item<?= count($items) != 1 ? 's' : '' ?>
                        </span>
                    </div>

                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead style="background:#f8f9fa;">
                                <tr>
                                    <th class="ps-4 py-3 text-muted fw-bold small text-uppercase" style="font-size:0.65rem; letter-spacing:1px;">Card</th>
                                    <th class="py-3 text-muted fw-bold small text-uppercase" style="font-size:0.65rem; letter-spacing:1px;">Category</th>
                                    <th class="text-center py-3 text-muted fw-bold small text-uppercase" style="font-size:0.65rem; letter-spacing:1px;">Unit Price</th>
                                    <th class="text-center py-3 text-muted fw-bold small text-uppercase" style="font-size:0.65rem; letter-spacing:1px;">Qty</th>
                                    <th class="text-end pe-4 py-3 text-muted fw-bold small text-uppercase" style="font-size:0.65rem; letter-spacing:1px;">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $cat_colors = [
                                    'pokemon'  => ['bg'=>'rgba(255,193,7,0.12)',  'color'=>'#856404'],
                                    'magic'    => ['bg'=>'rgba(108,117,125,0.12)','color'=>'#343a40'],
                                    'lorcana'  => ['bg'=>'rgba(13,110,253,0.1)',  'color'=>'#004085'],
                                    'onepiece' => ['bg'=>'rgba(220,53,69,0.1)',   'color'=>'#721c24'],
                                    'custom'   => ['bg'=>'rgba(25,135,84,0.1)',   'color'=>'#155724'],
                                ];
                                foreach ($items as $item):
                                    $cat = strtolower($item->category ?? 'pokemon');
                                    $cc  = $cat_colors[$cat] ?? ['bg'=>'#e2e3e5','color'=>'#383d41'];
                                    $card_name = property_exists($item, 'name') ? $item->name : $item->card_id;
                                ?>
                                <tr class="border-bottom" style="background:#fff;">
                                    <td class="ps-4 py-3">
                                        <div class="fw-bold" style="font-size:0.9rem; max-width:260px;">
                                            <?= htmlspecialchars($card_name) ?>
                                        </div>
                                        <div class="text-muted font-monospace" style="font-size:0.65rem; opacity:0.6;">
                                            <?= htmlspecialchars($item->card_id) ?>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="cat-badge" style="background:<?= $cc['bg'] ?>; color:<?= $cc['color'] ?>;">
                                            <?= strtoupper($cat === 'onepiece' ? 'ONE' : ($cat === 'pokemon' ? 'PKM' : ($cat === 'lorcana' ? 'LOR' : ($cat === 'magic' ? 'MTG' : strtoupper(substr($cat,0,3)))))) ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span class="text-muted fw-bold small">₱<?= number_format($item->price, 2) ?></span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge rounded-circle fw-black" style="background:#1a1a2e; color:#fff; width:28px; height:28px; display:inline-flex; align-items:center; justify-content:center; font-size:0.8rem;">
                                            <?= $item->quantity ?>
                                        </span>
                                    </td>
                                    <td class="text-end pe-4">
                                        <span class="fw-black text-dark" style="font-size:1rem;">
                                            <?= format_php($item->price * $item->quantity, false) ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <!-- Shipping Row -->
                                <tr style="background:#fffbf0; border-top: 1px solid #dee2e6;">
                                    <td colspan="4" class="text-end py-3 fw-bold text-muted small text-uppercase pe-4" style="font-size:0.7rem; letter-spacing:1px;">
                                        <i class="fas fa-truck me-2"></i>Shipping:
                                    </td>
                                    <td class="text-end pe-4 py-3">
                                        <span class="badge rounded-pill fw-bold px-3 py-2"
                                              style="background:rgba(255,193,7,0.15); color:#856404; font-size:0.7rem;">
                                            <i class="fas fa-motorcycle me-1"></i>Cash on Delivery
                                        </span>
                                    </td>
                                </tr>
                                <!-- Grand Total Row -->
                                <tr style="background: linear-gradient(135deg, #1a1a2e, #2d2d44);">
                                    <td colspan="4" class="text-end py-4 fw-black text-white text-uppercase pe-4" style="font-size:0.85rem; letter-spacing:1px;">
                                        Grand Total (Cards Only):
                                    </td>
                                    <td class="text-end pe-4 py-4">
                                        <span class="fw-black text-danger" style="font-size:1.5rem;">
                                            <?= format_php($order->total_amount, false) ?>
                                        </span>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <!-- Admin Notes (placeholder for future feature) -->
                <div class="card border-0 shadow-sm rounded-4 mt-4 overflow-hidden">
                    <div class="px-4 py-3 d-flex align-items-center gap-2" style="background:#f8f9fa; border-bottom:1px solid #e9ecef;">
                        <i class="fas fa-sticky-note text-muted"></i>
                        <span class="fw-black text-muted small text-uppercase" style="font-size:0.7rem; letter-spacing:1px;">Admin Notes</span>
                        <span class="badge bg-warning text-dark rounded-pill ms-2" style="font-size:0.6rem;">Coming Soon</span>
                    </div>
                    <div class="p-4 text-center text-muted">
                        <div style="font-size:2rem; opacity:0.15;"><i class="fas fa-sticky-note"></i></div>
                        <div class="small mt-2">Internal notes for this order will appear here.</div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
