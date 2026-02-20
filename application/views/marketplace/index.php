<style>
/* Modern Premium Aesthetics for Marketplace Cards */
.marketplace-header {
    background: linear-gradient(135deg, #f0932b 0%, #ffbe76 100%);
    color: white;
    padding: 30px;
    border-radius: 15px;
    margin-bottom: 30px;
    box-shadow: 0 10px 20px rgba(240, 147, 43, 0.2);
}
.marketplace-header h1 {
    font-weight: 700;
    margin-bottom: 10px;
}
.market-card {
    border: none;
    border-radius: 20px;
    overflow: hidden;
    transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    background: #fff;
    height: 100%;
    position: relative;
}
.market-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.12);
}
.market-image-wrapper {
    height: 220px;
    overflow: hidden;
    position: relative;
    background: #f1f2f6;
    display: flex;
    align-items: center;
    justify-content: center;
}
.market-image-wrapper i {
    font-size: 5rem;
    color: #ced6e0;
}
.market-badge {
    position: absolute;
    top: 15px;
    left: 15px;
    background: rgba(47, 53, 66, 0.85);
    padding: 5px 15px;
    border-radius: 20px;
    font-weight: bold;
    color: #fff;
    font-size: 0.8rem;
    backdrop-filter: blur(5px);
}
.market-card-body {
    padding: 20px;
}
.market-title {
    font-size: 1.2rem;
    font-weight: 700;
    color: #2f3542;
    margin-bottom: 8px;
    line-height: 1.4;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.market-store {
    font-size: 0.85rem;
    color: #747d8c;
    margin-bottom: 15px;
    display: flex;
    align-items: center;
}
.market-price {
    font-size: 1.4rem;
    font-weight: 800;
    color: #ff6348;
}
.market-stock {
    font-size: 0.85rem;
    color: #a4b0be;
}
.btn-buy-now {
    background: linear-gradient(135deg, #1e90ff 0%, #70a1ff 100%);
    border: none;
    border-radius: 50px;
    color: white;
    font-weight: 600;
    padding: 10px 20px;
    width: 100%;
    transition: all 0.3s ease;
}
.btn-buy-now:hover {
    transform: scale(1.03);
    box-shadow: 0 5px 15px rgba(30, 144, 255, 0.4);
    color: white;
}
.btn-disabled {
    background: #dfe4ea;
    color: #a4b0be;
    pointer-events: none;
}
</style>

<div class="container-fluid mb-5">
    
    <div class="marketplace-header text-center">
        <h1><i class="fas fa-store-alt mr-2"></i> Internal Marketplace</h1>
        <p class="lead mb-0">Temukan barang bekas, jasa, atau titip beli khusus komunitas RSIG.</p>
    </div>

    <div class="row">
        <?php if(!empty($products)): ?>
            <?php foreach($products as $product): ?>
            <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                <div class="market-card d-flex flex-column h-100">
                    <div class="market-image-wrapper">
                        <?php if($product->image): ?>
                            <img src="<?= base_url('uploads/'.$product->image) ?>" alt="<?= htmlspecialchars($product->name) ?>" style="width: 100%; height: 100%; object-fit: cover;">
                        <?php else: ?>
                            <i class="fas fa-box-open"></i>
                        <?php endif; ?>
                        <div class="market-badge"><i class="fas fa-tag mr-1"></i> <?= $product->category_name ?></div>
                    </div>
                    <div class="market-card-body d-flex flex-column flex-grow-1">
                        <div class="mb-auto">
                            <h3 class="market-title" title="<?= htmlspecialchars($product->name) ?>"><?= htmlspecialchars($product->name) ?></h3>
                            <div class="market-store text-truncate">
                                <i class="fas fa-user-circle mr-2 text-primary"></i> <?= htmlspecialchars($product->store_name) ?>
                            </div>
                            <p class="text-muted small mb-2" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                <?= htmlspecialchars($product->description) ?>
                            </p>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-end mb-3 mt-3">
                            <div class="market-price">Rp <?= number_format($product->price, 0, ',', '.') ?></div>
                            <div class="market-stock">Stok: <b><?= $product->stock ?></b></div>
                        </div>

                        <form action="<?= site_url('cart/add') ?>" method="POST" class="mt-auto">
                            <input type="hidden" name="product_id" value="<?= $product->id ?>">
                            <input type="hidden" name="qty" value="1">
                            <?php if($product->stock > 0): ?>
                                <button type="submit" class="btn btn-buy-now">
                                    <i class="fas fa-cart-plus mr-1"></i> Tambah Keranjang
                                </button>
                            <?php else: ?>
                                <button type="button" class="btn btn-buy-now btn-disabled">
                                    <i class="fas fa-times mr-1"></i> Stok Habis
                                </button>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <img src="https://cdn-icons-png.flaticon.com/512/1075/1075074.png" alt="Empty" style="width: 150px; opacity: 0.5; margin-bottom: 20px;">
                <h4 class="text-muted">Marketplace masih kosong. Jadilah penjual pertama!</h4>
            </div>
        <?php endif; ?>
    </div>

</div>
