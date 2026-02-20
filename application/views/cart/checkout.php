<style>
.checkout-header {
    background: linear-gradient(135deg, #ff6b81 0%, #ff4757 100%);
    color: white;
    padding: 25px;
    border-radius: 15px;
    margin-bottom: 30px;
    box-shadow: 0 10px 20px rgba(0,0,0,0.1);
}
.checkout-card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    background: #fff;
    padding: 20px;
    margin-bottom: 25px;
}
.payment-option {
    border: 2px solid #f1f2f6;
    border-radius: 10px;
    padding: 15px;
    margin-bottom: 10px;
    transition: all 0.3s ease;
    cursor: pointer;
}
.payment-option:hover {
    border-color: #7bed9f;
    background: #f1f2f6;
}
.payment-radio:checked + .payment-option {
    border-color: #2ed573;
    background: #eaffea;
    box-shadow: 0 5px 10px rgba(46, 213, 115, 0.2);
}
</style>

<div class="container-fluid mb-5">
    <div class="checkout-header text-center">
        <h2><i class="fas fa-check-circle mr-2"></i> Checkout Pesanan</h2>
        <p class="lead mb-0">Selesaikan pesanan Anda dengan aman dan pantau statusnya dari dashboard.</p>
    </div>

    <?php if($this->session->flashdata('error')): ?>
        <div class="alert alert-danger rounded-pill"><i class="fas fa-exclamation-triangle mr-2"></i><?= $this->session->flashdata('error') ?></div>
    <?php endif; ?>

    <form action="<?= site_url('cart/process_checkout') ?>" method="POST">
        <div class="row">
            <div class="col-md-7">
                <div class="checkout-card">
                    <h4 class="mb-4 text-primary"><i class="fas fa-wallet mr-2"></i>Pilih Metode Pembayaran</h4>
                    <div class="form-check p-0">
                        <input class="payment-radio d-none" type="radio" name="payment_method" id="pay_cod" value="Cash/COD" required checked>
                        <label class="payment-option d-flex align-items-center w-100" for="pay_cod">
                            <i class="fas fa-money-bill-wave fa-2x text-success mr-3"></i>
                            <div>
                                <h5 class="mb-0">Cash / COD (Bayar di Tempat)</h5>
                                <small class="text-muted">Bayar tunai saat mengambil pesanan atau saat diantar.</small>
                            </div>
                        </label>
                    </div>

                    <div class="form-check p-0">
                        <input class="payment-radio d-none" type="radio" name="payment_method" id="pay_transfer" value="Transfer" required>
                        <label class="payment-option d-flex align-items-center w-100" for="pay_transfer">
                            <i class="fas fa-exchange-alt fa-2x text-primary mr-3"></i>
                            <div>
                                <h5 class="mb-0">Transfer Bank / QRIS</h5>
                                <small class="text-muted">Upload bukti transfer setelah pesanan dikonfirmasi.</small>
                            </div>
                        </label>
                    </div>

                    <div class="form-check p-0">
                        <input class="payment-radio d-none" type="radio" name="payment_method" id="pay_balance" value="Balance" required <?= (isset($user) && $user->balance < $total) ? 'disabled' : '' ?>>
                        <label class="payment-option d-flex align-items-center w-100 <?= (isset($user) && $user->balance < $total) ? 'opacity-50' : '' ?>" for="pay_balance">
                            <i class="fas fa-id-card fa-2x text-info mr-3"></i>
                            <div>
                                <h5 class="mb-0">Potong Gaji / Saldo Internal</h5>
                                <small class="text-muted">
                                    Sisa saldo Anda: <b>Rp <?= isset($user) ? number_format($user->balance, 0, ',', '.') : 0 ?></b>
                                    <?php if(isset($user) && $user->balance < $total): ?>
                                        <br><span class="text-danger">Saldo tidak mencukupi.</span>
                                    <?php endif; ?>
                                </small>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="checkout-card mt-4">
                    <h4 class="mb-4 text-primary"><i class="fas fa-clock mr-2"></i>Waktu Pengambilan / Pengantaran</h4>
                    <div class="form-group">
                        <label>Pilih Waktu (Jika Pre-Order)</label>
                        <input type="time" name="pickup_time" class="form-control form-control-lg border-primary rounded-pill px-4" value="12:00" required>
                    </div>
                </div>
            </div>

            <div class="col-md-5">
                <div class="checkout-card" style="background: #f8f9fa;">
                    <h4 class="mb-4"><i class="fas fa-receipt mr-2 text-primary"></i>Ringkasan Pesanan</h4>
                    
                    <ul class="list-group list-group-flush mb-3 rounded-lg overflow-hidden">
                        <?php foreach($cart as $item): ?>
                        <li class="list-group-item d-flex justify-content-between lh-condensed bg-white mb-1 border-0">
                            <div>
                                <h6 class="my-0"><?= htmlspecialchars($item['name']) ?> <span class="badge badge-primary badge-pill ml-1"><?= $item['qty'] ?>x</span></h6>
                                <small class="text-muted"><i class="fas fa-store mr-1"></i><?= htmlspecialchars($item['store_name']) ?></small>
                            </div>
                            <span class="text-muted">Rp <?= number_format($item['price'] * $item['qty'], 0, ',', '.') ?></span>
                        </li>
                        <?php endforeach; ?>
                    </ul>

                    <div class="d-flex justify-content-between align-items-center bg-white p-3 rounded-lg border-left border-success" style="border-left-width: 5px !important;">
                        <span class="font-weight-bold">Total Pembayaran</span>
                        <h3 class="mb-0 text-success font-weight-bold">Rp <?= number_format($total, 0, ',', '.') ?></h3>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block btn-lg rounded-pill shadow-lg mt-4" style="background: linear-gradient(135deg, #0984e3 0%, #74b9ff 100%); border: none;">
                        <i class="fas fa-lock mr-2"></i> Buat Pesanan Sekarang
                    </button>
                    <a href="<?= site_url('cart') ?>" class="btn btn-block btn-link text-muted mt-2">Batal & Kembali</a>
                </div>
            </div>
        </div>
    </form>
</div>
