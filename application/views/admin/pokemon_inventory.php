<script>
    // Wait for the entire HTML page to load first
    $(document).ready(function () {
        // Listen for when the Admin changes the dropdown menu
        $('#set_selector').change(function () {
            var selected_set_id = $(this).val();

            if (selected_set_id != '') {
                $.ajax({
                    url: "<?= site_url('Admin/get_cards_ajax') ?>",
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

                            var cardNameHtml = "<strong class='fs-5'>" + card.name_en + "</strong>";
                            if (parseInt(stock) > 0) {
                                var storeUrl = "<?= site_url('store/pokemon/card/') ?>" + card.id;
                                cardNameHtml = "<a href='" + storeUrl + "' target='_blank' class='text-decoration-none'><strong class='fs-5 text-dark'>" + card.name_en + " <i class='fas fa-external-link-alt small opacity-50'></i></strong></a>";
                            }

                            // BOOTSTRAP UPGRADE: Added inline inputs, Save button, Delete Button, and Photo Gallery Button!
                            var row = "<tr class='align-middle text-dark'>" +
                                "<td>" + cardNameHtml + " <br><small class='text-muted'>" + (card.rarity ? card.rarity : 'Common') + "</small></td>" +
                                "<td><span class='badge bg-light text-dark border p-2'>" + (card.set_name ? card.set_name : 'Unknown Set') + "</span></td>" +
                                "<td><div class='input-group'><span class='input-group-text'>₱</span><input type='number' step='0.01' class='form-control price-input fw-bold' value='" + price + "'></div></td>" +
                                "<td><div class='input-group'><input type='number' class='form-control stock-input' value='" + stock + "'><span class='input-group-text'>qty</span></div></td>" +
                                "<td>" +
                                "<div class='btn-group shadow-sm'>" +
                                "<button class='btn btn-success save-btn fw-bold' data-id='" + card.id + "'>💾 Save</button>" +
                                "<a href='<?= site_url('Admin/edit_images/') ?>" + card.id + "' class='btn btn-secondary fw-bold'>📷 Photos</a>" +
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
                url: "<?= site_url('Admin/save_inventory_ajax') ?>",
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
        <div class="col-md-9 col-lg-10 p-4 p-xl-5 min-vh-100" style="background:#f8f9fa;">
            <div class="d-flex justify-content-between align-items-center mb-5 flex-wrap gap-4">
                <div>
                    <h1 class="fw-black m-0" style="font-size: 2.2rem; letter-spacing: -1px;">Pokémon Inventory</h1>
                    <p class="text-muted m-0 opacity-75">Manage your physical Pokémon card stock and retail pricing.</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="<?= site_url('Admin') ?>" class="modern-btn modern-btn-outline modern-btn-sm" style="background:white;">
                        <i class="fas fa-chevron-left me-2"></i> Dashboard
                    </a>
                </div>
            </div>

            <!-- Controls Card -->
            <div class="glass-card mb-5 border-0">
                <div class="card-body p-4 p-md-5">
                    <div class="row align-items-end g-4">
                        <div class="col-md-5">
                            <span class="eyebrow-label">Select Set to Manage</span>
                            <select id="set_selector" class="form-select form-select-lg fw-bold border-0 shadow-sm bg-light rounded-3" style="font-size:1rem;">
                                <option value="">-- Choose a Set --</option>
                                <option value="all_stocked">💎 -- Show My Entire Stocked Inventory --</option>
                                <?php foreach ($all_sets as $set): ?>
                                    <option value="<?= $set->id ?>"><?= $set->name_en ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-5">
                            <span class="eyebrow-label">Quick Search</span>
                            <div class="input-group input-group-lg shadow-sm rounded-3 overflow-hidden">
                                <span class="input-group-text bg-light border-0"><i class="fas fa-search text-muted opacity-50"></i></span>
                                <input type="text" id="card_search" class="form-control fw-bold border-0 bg-light" style="font-size:1rem;" placeholder="Search cards in this set...">
                            </div>
                        </div>
                        <div class="col-md-2 text-md-end text-center">
                            <div class="modern-badge modern-badge-outline d-inline-flex align-items-center bg-white shadow-none">
                                <span class="me-2 text-success">●</span> Sync Active
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Inventory Table -->
            <div class="glass-card overflow-hidden border-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-dark text-white border-0">
                            <tr>
                                <th class="ps-4 py-3"><span class="metadata-label text-white opacity-75 m-0">Card Name</span></th>
                                <th><span class="metadata-label text-white opacity-75 m-0">Set / Edition</span></th>
                                <th style="width: 18%;"><span class="metadata-label text-white opacity-75 m-0">Price (PHP)</span></th>
                                <th style="width: 15%;"><span class="metadata-label text-white opacity-75 m-0">Stock</span></th>
                                <th class="text-center" style="width: 280px;"><span class="metadata-label text-white opacity-75 m-0">Action</span></th>
                            </tr>
                        </thead>
                        <tbody id="cards_table_body" class="bg-white">
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <div class="opacity-25 mb-3" style="font-size: 3rem;">🔍</div>
                                    <div class="fw-bold fs-5">No Cards Selected</div>
                                    <p class="small">Please select a set above to begin managing inventory.</p>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>