<script>
    $(document).ready(function () {
        $('#set_selector').change(function () {
            var selected_set_id = $(this).val();
            if (selected_set_id != '') {
                $.ajax({
                    url: "<?= site_url('Admin/get_onepiece_cards_ajax') ?>",
                    type: "POST",
                    data: { set_id: selected_set_id },
                    dataType: "json",
                    success: function (cards) {
                        $('#cards_table_body').empty();
                        $.each(cards, function (index, card) {
                            var price = card.price ? card.price : '0.00';
                            var stock = card.stock ? card.stock : '0';
                            var cardNameHtml = "<strong class='text-danger fs-5'>" + card.name + "</strong>";
                            if (parseInt(stock) > 0) {
                                var storeUrl = "<?= site_url('store/onepiece/card/') ?>" + card.card_id;
                                cardNameHtml = "<a href='" + storeUrl + "' target='_blank' class='text-decoration-none'><strong class='text-danger fs-5'>" + card.name + " <i class='fas fa-external-link-alt small opacity-50'></i></strong></a>";
                            }

                            var row = "<tr class='align-middle'>" +
                                "<td>" + cardNameHtml + " <br><small class='text-muted'>" + card.card_id + " - " + card.rarity + "</small></td>" +
                                "<td><span class='badge bg-light text-dark border p-2'>" + (card.set_name ? card.set_name : 'Unknown Set') + "</span></td>" +
                                "<td><div class='input-group'><span class='input-group-text'>₱</span><input type='number' step='0.01' class='form-control price-input fw-bold' value='" + price + "'></div></td>" +
                                "<td><div class='input-group'><input type='number' class='form-control stock-input' value='" + stock + "'><span class='input-group-text'>qty</span></div></td>" +
                                "<td>" + 
                                    "<div class='btn-group shadow-sm w-100'>" +
                                        "<button class='btn btn-primary save-btn fw-bold' data-id='" + card.card_id + "'>💾 Save</button>" +
                                        "<a href='<?= site_url('Admin/edit_images/') ?>" + card.card_id + "/onepiece' class='btn btn-secondary fw-bold'>📷 Photos</a>" +
                                    "</div>" +
                                "</td>" +
                                "</tr>";
                            $('#cards_table_body').append(row);
                        });
                    }
                });
            } else {
                $('#cards_table_body').empty();
            }
        });

        $(document).on('click', '.save-btn', function () {
            var btn = $(this);
            var card_id = btn.data('id');
            var tr = btn.closest('tr');
            var price = tr.find('.price-input').val();
            var stock = tr.find('.stock-input').val();
            btn.text('Saving...').prop('disabled', true);
            $.ajax({
                url: "<?= site_url('Admin/save_onepiece_inventory_ajax') ?>",
                type: "POST",
                data: { card_id: card_id, price: price, stock: stock },
                dataType: "json",
                success: function (response) {
                    btn.text('✅ Updated!').removeClass('btn-primary').addClass('btn-success').prop('disabled', false);
                    setTimeout(function () { btn.text('💾 Save Update').removeClass('btn-success').addClass('btn-primary'); }, 1500);
                }
            });
        });
        // Real-time Search Filtering
        $('#card_search').on('keyup', function () {
            var value = $(this).val().toLowerCase();
            $('#cards_table_body tr').filter(function () {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
        });
    });
</script>

    <div class="row g-0">
        <!-- Sidebar Partition -->
        <div class="col-md-3 col-lg-2 d-none d-md-block">
            <?php $this->load->view('admin/sidebar'); ?>
        </div>

        <!-- Main Content Partition -->
        <div class="col-md-9 col-lg-10 p-4 p-xl-5 min-vh-100">
            <div class="d-flex justify-content-between align-items-center mb-5">
                <div>
                    <h1 class="display-5 fw-bold text-dark">One Piece Inventory</h1>
                    <p class="text-muted fs-5">Manage stock and pricing for the Grand Line collection.</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="<?= site_url('Admin') ?>" class="btn btn-outline-secondary rounded-pill fw-bold px-4">&larr; Dashboard</a>
                    <a href="<?= site_url('OnePiece_Import') ?>" class="btn btn-primary rounded-pill fw-bold px-4">Import Tool</a>
                </div>
            </div>

            <!-- Controls Card -->
            <div class="card border-0 shadow-sm rounded-4 mb-5">
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <div class="col-md-5">
                            <label class="form-label fw-bold text-muted small text-uppercase">Select Expansion Set</label>
                            <select id="set_selector" class="form-select border-0 shadow-sm ps-4 py-3 fw-bold text-dark">
                                <option value="">-- Choose a Set --</option>
                                <option value="all_stocked">🌟 View ALL Active/Stocked One Piece Inventory</option>
                                <?php foreach ($all_sets as $set): ?>
                                    <option value="<?= $set->id ?>"><?= htmlspecialchars($set->name) ?> (<?= $set->id ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label fw-bold text-muted small text-uppercase">Search Cards</label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-white border-2 border-end-0"><i class="fas fa-search text-muted"></i></span>
                                <input type="text" id="card_search" class="form-control fw-bold border-2 border-start-0" placeholder="Type card name...">
                            </div>
                        </div>
                        <div class="col-md-2 text-end">
                            <div class="mt-4 mt-md-0 pt-3">
                                <span class="badge bg-warning-soft text-warning p-2 px-3 rounded-pill fw-bold" style="color: #92400e; background: #fef3c7;">
                                    <i class="fas fa-ship me-1"></i> Grand Line Sync
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Inventory Table Card -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light border-bottom py-3">
                            <tr>
                                <th class="ps-4 text-muted small text-uppercase fw-bold">Card Name & Details</th>
                                <th class="text-muted small text-uppercase fw-bold">Set</th>
                                <th class="text-muted small text-uppercase fw-bold" style="width: 20%;">Price (₱)</th>
                                <th class="text-muted small text-uppercase fw-bold" style="width: 15%;">Stock Qty</th>
                                <th class="text-center text-muted small text-uppercase fw-bold" style="width: 180px;">Action</th>
                            </tr>
                        </thead>
                        <tbody id="cards_table_body">
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="fas fa-search fa-3x mb-3 d-block opacity-25"></i>
                                    Please select a set from the dropdown above to manage its cards.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
