<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>Pesanan Masuk</h1>
      </div>
    </div>
  </div>
</section>

<section class="content">
  <div class="container-fluid">
    <div class="card card-warning card-outline">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="bg-light">
                        <tr>
                            <th>No Invoice</th>
                            <th>Waktu Pesenaan</th>
                            <th>Pembeli</th>
                            <th>Total Tagihan</th>
                            <th>Metode Bayar</th>
                            <th>Status Bayar</th>
                            <th>Status Pesanan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($orders)): ?>
                            <?php foreach($orders as $o): ?>
                            <tr>
                                <td><?= $o->invoice_number ?></td>
                                <td><?= date('d M Y H:i', strtotime($o->created_at)) ?></td>
                                <td><?= htmlspecialchars($o->buyer_name) ?></td>
                                <td class="font-weight-bold text-success">Rp <?= number_format($o->total_amount, 0, ',', '.') ?></td>
                                <td>
                                    <?php if($o->payment_method == 'Cash/COD'): ?>
                                        <span class="badge badge-warning"><i class="fas fa-money-bill-wave"></i> Cash/COD</span>
                                    <?php else: ?>
                                        <span class="badge badge-info"><i class="fas fa-credit-card"></i> <?= $o->payment_method ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if($o->payment_status == 'paid'): ?>
                                        <span class="badge badge-success">Lunas</span>
                                    <?php else: ?>
                                        <span class="badge badge-danger">Belum Bayar</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if($o->order_status == 'pending'): ?>
                                        <span class="badge badge-secondary">Baru</span>
                                    <?php elseif($o->order_status == 'processing'): ?>
                                        <span class="badge badge-primary">Diproses</span>
                                    <?php elseif($o->order_status == 'ready'): ?>
                                        <span class="badge badge-info">Siap Ambil</span>
                                    <?php elseif($o->order_status == 'completed'): ?>
                                        <span class="badge badge-success">Selesai</span>
                                    <?php else: ?>
                                        <span class="badge badge-danger">Batal</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if($o->order_status != 'completed' && $o->order_status != 'cancelled'): ?>
                                        <a href="<?= site_url('seller/process_order/'.$o->id) ?>" class="btn btn-sm btn-primary" title="Proses Pesanan" onclick="return confirm('Update status pesanan ini?');"><i class="fas fa-clipboard-check"></i> Proses Status</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="8" class="text-center py-4 text-muted">Belum ada pesanan masuk.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
  </div>
</section>
