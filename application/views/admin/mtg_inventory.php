<script>
    // Wait for the entire HTML page to load first
    $(document).ready(function () {
        // Listen for when the Admin changes the dropdown menu
        $('#set_selector').change(function () {
            var selected_set_id = $(this).val();

            if (selected_set_id != '') {
                $.ajax({
                    url: "<?= site_url('Admin/get_mtg_cards_ajax') ?>",
                    type: "POST",
                    data: { set_id: selected_set_id },
                    dataType: "json",
                    success: function (cards) {

                        // 1. Clear the old table rows
                        $('#cards_table_body').empty();

                        // 2. Loop through the JSON matching cards and generate HTML rows
                        $.each(cards, function (index, card) {

                            var price = card.manual_price ? card.manual_price : '0.00';
                            var stock = card.stock ? card.stock : '0';

                            var cardNameHtml = "<strong class='text-primary fs-5'>" + card.name + "</strong>";
                            if (parseInt(stock) > 0) {
                                var storeUrl = "<?= site_url('store/magic/card/') ?>" + card.uuid;
                                cardNameHtml = "<a href='" + storeUrl + "' target='_blank' class='text-decoration-none'><strong class='text-primary fs-5'>" + card.name + " <i class='fas fa-external-link-alt small opacity-50'></i></strong></a>";
                            }

                            var row = "<tr class='align-middle'>" +
                                "<td>" + cardNameHtml + " <small class='text-muted'>" + card.number + " - " + card.rarity + "</small></td>" +
                                "<td><span class='badge bg-light text-dark border p-2 text-uppercase'>" + card.set_name + "</span></td>" +
                                "<td><div class='input-group'><span class='input-group-text'>₱</span><input type='number' step='0.01' class='form-control price-input' value='" + price + "'></div></td>" +
                                "<td><div class='input-group'><input type='number' class='form-control stock-input' value='" + stock + "'><span class='input-group-text'>qty</span></div></td>" +
                                "<td>" + 
                                    "<div class='btn-group shadow-sm'>" +
                                        "<button class='btn btn-success save-btn fw-bold' data-id='" + card.uuid + "'>💾 Save</button>" +
                                        "<a href='<?= site_url('Admin/edit_images/') ?>" + card.uuid + "/magic' class='btn btn-secondary fw-bold'>📷 Photos</a>" +
                                    "</div>" +
                                "</td>" +
                                "</tr>";

                            $('#cards_table_body').append(row);
                        });
                    },
                    error: function (xhr, status, error) {
                        alert("AJAX Error!\nStatus: " + status + "\nError: " + error + "\nRaw PHP Response:\n" + xhr.responseText);
                    }
                });
            } else {
                // If they pick "-- Choose a Set --", just empty the table
                $('#cards_table_body').empty();
            }
        });

        // Listen for Save button clicks dynamically
        $(document).on('click', '.save-btn', function () {
            var btn = $(this);
            var card_id = btn.data('id');
            var tr = btn.closest('tr');
            var price = tr.find('.price-input').val();
            var stock = tr.find('.stock-input').val();

            btn.text('Saving...').removeClass('btn-success').addClass('btn-secondary').prop('disabled', true);

            $.ajax({
                url: "<?= site_url('Admin/save_mtg_inventory_ajax') ?>",
                type: "POST",
                data: { card_id: card_id, price: price, stock: stock },
                dataType: "json",
                success: function (response) {
                    btn.text('Saved!').removeClass('btn-secondary').addClass('btn-success').prop('disabled', false);
                    setTimeout(function () { btn.text('💾 Save'); }, 2000);
                },
                error: function () {
                    alert("Failed to save. Check PHP logs.");
                    btn.text('💾 Save').removeClass('btn-secondary').addClass('btn-success').prop('disabled', false);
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
                    <h1 class="display-5 fw-bold text-dark">Magic: The Gathering Inventory</h1>
                    <p class="text-muted fs-5">Manage stock and pricing for the Multiverse collection.</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="<?= site_url('Admin') ?>" class="btn btn-outline-secondary rounded-pill fw-bold px-4">&larr; Dashboard</a>
                </div>
            </div>

            <!-- Info Alert -->
            <div class="alert alert-info border-0 shadow-sm rounded-4 py-3 px-4 mb-5">
                <i class="fas fa-info-circle me-2"></i> These cards are safely sandboxed in the separate <b>`mtg`</b> database.
            </div>

            <!-- Controls Card -->
            <div class="card border-0 shadow-sm rounded-4 mb-5">
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted small text-uppercase">Select MTG Expansion Set</label>
                            <select id="set_selector" class="form-select form-select-lg fw-bold border-2">
                                <option value="">-- Choose an MTG Set --</option>
                                <option value="all_stocked">💎 -- Show All Stocked MTG Inventory --</option>
                                <?php foreach ($all_sets as $set): ?>
                                    <option value="<?= $set->id ?>"><?= $set->name_en ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted small text-uppercase">Search Cards</label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-white border-2 border-end-0"><i class="fas fa-search text-muted"></i></span>
                                <input type="text" id="card_search" class="form-control fw-bold border-2 border-start-0" placeholder="Type card name...">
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
                                <th class="text-muted small text-uppercase fw-bold" style="width: 15%;">Set</th>
                                <th class="text-muted small text-uppercase fw-bold" style="width: 20%;">Price (₱)</th>
                                <th class="text-muted small text-uppercase fw-bold" style="width: 15%;">Stock Qty</th>
                                <th class="text-center text-muted small text-uppercase fw-bold" style="width: 180px;">Action</th>
                            </tr>
                        </thead>
                        <tbody id="cards_table_body">
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted h5 fw-light">
                                    <i class="fas fa-search me-2 d-block mb-3 opacity-50" style="font-size: 3rem;"></i>
                                    Please select a set above to view cards.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
