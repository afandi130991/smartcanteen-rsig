<style>
.cart-header {
    background: linear-gradient(135deg, #1dd1a1 0%, #10ac84 100%);
    color: white;
    padding: 20px;
    border-radius: 15px;
    margin-bottom: 25px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}
.cart-card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    margin-bottom: 20px;
}
</style>

<div class="container-fluid mb-5">
    <div class="cart-header text-center">
        <h2><i class="fas fa-shopping-cart mr-2"></i> Keranjang Belanja</h2>
    </div>

    <?php if($this->session->flashdata('success')): ?>
        <div class="alert alert-success rounded-pill"><?= $this->session->flashdata('success') ?></div>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-8">
            <div class="card cart-card">
                <div class="card-body p-0">
                    <?php if(!empty($cart)): ?>
                    <table class="table table-hover mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>Produk</th>
                                <th>Harga</th>
                                <th>Qty</th>
                                <th>Subtotal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $grand_total = 0;
                            foreach($cart as $index => $item): 
                                $subtotal = $item['price'] * $item['qty'];
                                $grand_total += $subtotal;
                            ?>
                            <tr>
                                <td>
                                    <b><?= htmlspecialchars($item['name']) ?></b><br>
                                    <small class="text-muted"><i class="fas fa-store-alt mr-1"></i> <?= htmlspecialchars($item['store_name']) ?></small>
                                </td>
                                <td>Rp <?= number_format($item['price'], 0, ',', '.') ?></td>
                                <td><?= $item['qty'] ?></td>
                                <td class="font-weight-bold text-success">Rp <?= number_format($subtotal, 0, ',', '.') ?></td>
                                <td>
                                    <a href="<?= site_url('cart/remove/'.$index) ?>" class="btn btn-sm btn-danger rounded-circle shadow-sm" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <?php else: ?>
                    <div class="text-center p-5">
                        <i class="fas fa-shopping-basket fa-4x text-muted mb-3"></i>
                        <h4 class="text-muted">Keranjang masih kosong</h4>
                        <a href="<?= site_url('canteen') ?>" class="btn btn-primary rounded-pill mt-3 px-4">Belanja Sekarang</a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <?php if(!empty($cart)): ?>
        <div class="col-md-4">
            <div class="card cart-card border-0" style="background: #f8f9fa;">
                <div class="card-body">
                    <h5 class="mb-4">Ringkasan Belanja</h5>
                    <div class="d-flex justify-content-between mb-3">
                        <span>Total Harga</span>
                        <span class="font-weight-bold" style="font-size: 1.25rem;">Rp <?= number_format($grand_total, 0, ',', '.') ?></span>
                    </div>
                    <hr>
                    <a href="<?= site_url('cart/checkout') ?>" class="btn btn-success btn-block rounded-pill btn-lg shadow-sm" style="background: linear-gradient(135deg, #2ed573 0%, #1e90ff 100%); border: none;">
                        Lanjut ke Checkout <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>
