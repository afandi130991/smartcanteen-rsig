<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>Semua Pesanan</h1>
      </div>
    </div>
  </div>
</section>

<section class="content">
  <div class="container-fluid">
    <div class="card card-success card-outline">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="bg-light">
                        <tr>
                            <th>No Invoice</th>
                            <th>Tanggal</th>
                            <th>Pembeli</th>
                            <th>Toko</th>
                            <th>Total</th>
                            <th>Metode Bayar</th>
                            <th>Status Bayar</th>
                            <th>Status Pesanan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($orders as $o): ?>
                        <tr>
                            <td><?= $o->invoice_number ?></td>
                            <td><?= date('d M Y H:i', strtotime($o->created_at)) ?></td>
                            <td><?= htmlspecialchars($o->buyer_name) ?></td>
                            <td><i class="fas fa-store text-muted mr-1"></i> <?= htmlspecialchars($o->store_name) ?></td>
                            <td class="font-weight-bold">Rp <?= number_format($o->total_amount, 0, ',', '.') ?></td>
                            <td><?= $o->payment_method ?></td>
                            <td>
                                <?php if($o->payment_status == 'paid'): ?>
                                    <span class="badge badge-success">Lunas</span>
                                <?php elseif($o->payment_status == 'unpaid'): ?>
                                    <span class="badge badge-warning">Belum Bayar</span>
                                <?php else: ?>
                                    <span class="badge badge-danger">Gagal</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($o->order_status == 'pending'): ?>
                                    <span class="badge badge-secondary">Menunggu</span>
                                <?php elseif($o->order_status == 'processing'): ?>
                                    <span class="badge badge-primary">Diproses</span>
                                <?php elseif($o->order_status == 'ready'): ?>
                                    <span class="badge badge-info">Siap Ambil</span>
                                <?php elseif($o->order_status == 'completed'): ?>
                                    <span class="badge badge-success">Selesai</span>
                                <?php else: ?>
                                    <span class="badge badge-danger">Dibatalkan</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
  </div>
</section>
