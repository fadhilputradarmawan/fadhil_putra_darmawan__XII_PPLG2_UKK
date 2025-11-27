# TODO: Fix Create Detailpenjualan Without Errors

- [x] Create migration to remove pembayaran and kembalian from detailpenjualans table
- [x] Update app/Models/detailpenjualan.php: remove pembayaran, kembalian from fillable; fix relations
- [x] Update app/Models/penjualan.php: fix relation case to Detailpenjualan
- [x] Update app/Http/Controllers/detailpenjualanController.php: fix use statements; remove pembayaran/kembalian validation and logic
- [x] Update resources/views/layouts/detailpenjualan/create.blade.php: remove pembayaran and kembalian fields and JS
- [x] Update resources/views/layouts/detailpenjualan/edit.blade.php: similar changes
- [x] Update resources/views/layouts/detailpenjualan/index.blade.php: remove columns for pembayaran and kembalian
- [x] Run migrations
- [x] Test create functionality
