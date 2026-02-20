<style>
/* Modern Premium Aesthetics for Canteen Cards */
.canteen-header {
    background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
    color: white;
    padding: 30px;
    border-radius: 15px;
    margin-bottom: 30px;
    box-shadow: 0 10px 20px rgba(0,0,0,0.1);
}
.canteen-header h1 {
    font-weight: 700;
    margin-bottom: 10px;
}
.food-card {
    border: none;
    border-radius: 20px;
    overflow: hidden;
    transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    background: #fff;
    height: 100%;
    position: relative;
}
.food-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.15);
}
.food-image-wrapper {
    height: 200px;
    overflow: hidden;
    position: relative;
    background: #f8f9fa;
    display: flex;
    align-items: center;
    justify-content: center;
}
.food-image-wrapper i {
    font-size: 4rem;
    color: #dee2e6;
}
.food-badge {
    position: absolute;
    top: 15px;
    right: 15px;
    background: rgba(255, 255, 255, 0.9);
    padding: 5px 15px;
    border-radius: 20px;
    font-weight: bold;
    color: #ff4757;
    backdrop-filter: blur(5px);
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}
.food-card-body {
    padding: 20px;
}
.food-title {
    font-size: 1.25rem;
    font-weight: 700;
    color: #2f3542;
    margin-bottom: 5px;
}
.food-store {
    font-size: 0.85rem;
    color: #747d8c;
    margin-bottom: 15px;
}
.food-price {
    font-size: 1.5rem;
    font-weight: 800;
    color: #2ed573;
}
.food-stock {
    font-size: 0.85rem;
    color: #a4b0be;
}
.btn-add-cart {
    background: linear-gradient(135deg, #ff4757 0%, #ff6b81 100%);
    border: none;
    border-radius: 50px;
    color: white;
    font-weight: 600;
    padding: 10px 20px;
    width: 100%;
    transition: all 0.3s ease;
    text-transform: uppercase;
    letter-spacing: 1px;
}
.btn-add-cart:hover {
    transform: scale(1.05);
    box-shadow: 0 5px 15px rgba(255, 71, 87, 0.4);
    color: white;
}
.btn-disabled {
    background: #dfe4ea;
    color: #a4b0be;
    pointer-events: none;
}
</style>

<div class="container-fluid mb-5">
    
    <div class="canteen-header text-center">
        <h1><i class="fas fa-utensils mr-2"></i> Smart Canteen</h1>
        <p class="lead mb-0">Pesan makanan favoritmu sebelum jam 10:00 pagi tanpa perlu antri!</p>
    </div>

    <?php if(!$can_order): ?>
    <div class="alert alert-warning text-center rounded-pill shadow-sm">
        <i class="fas fa-clock mr-2"></i> Waktu pre-order telah habis (hanya tersedia 08:00 - 10:00). Silakan pesan besok!
    </div>
    <?php endif; ?>

    <div class="row">
        <?php if(!empty($products)): ?>
            <?php foreach($products as $product): ?>
            <div class="col-md-4 col-sm-6 mb-4">
                <div class="food-card">
                    <div class="food-image-wrapper">
                        <?php if($product->image): ?>
                            <img src="<?= base_url('uploads/'.$product->image) ?>" alt="<?= $product->name ?>" style="width: 100%; height: 100%; object-fit: cover;">
                        <?php else: ?>
                            <i class="fas fa-hamburger"></i>
                        <?php endif; ?>
                        <div class="food-badge"><?= $product->category_name ?></div>
                    </div>
                    <div class="food-card-body d-flex flex-column h-100">
                        <div class="mb-auto">
                            <h3 class="food-title"><?= htmlspecialchars($product->name) ?></h3>
                            <div class="food-store"><i class="fas fa-store-alt mr-1"></i> <?= htmlspecialchars($product->store_name) ?></div>
                            <p class="text-muted small"><?= htmlspecialchars($product->description) ?></p>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="food-price">Rp <?= number_format($product->price, 0, ',', '.') ?></div>
                            <div class="food-stock">Sisa: <b><?= $product->stock ?></b> porsi</div>
                        </div>
                        <form action="<?= site_url('cart/add') ?>" method="POST">
                            <input type="hidden" name="product_id" value="<?= $product->id ?>">
                            <input type="hidden" name="qty" value="1">
                            <?php if($product->stock > 0 && $can_order): ?>
                                <button type="submit" class="btn btn-add-cart">
                                    <i class="fas fa-cart-plus mr-1"></i> Pesan Sekarang
                                </button>
                            <?php else: ?>
                                <button type="button" class="btn btn-add-cart btn-disabled">
                                    <i class="fas fa-times-circle mr-1"></i> Habis / Tutup
                                </button>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <img src="https://cdn-icons-png.flaticon.com/512/2748/2748558.png" alt="Empty" style="width: 150px; opacity: 0.5; margin-bottom: 20px;">
                <h4 class="text-muted">Belum ada menu kantin hari ini.</h4>
            </div>
        <?php endif; ?>
    </div>

</div>
