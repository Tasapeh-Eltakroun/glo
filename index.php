<?php include('inc/header.php'); ?>
<?php include('inc/data.php'); ?>

<?php
// This takes only the first 5 items from your $products array
$featured_products = array_slice($products, 0, 5);
?>

<style>
.hero {
    background: linear-gradient(rgba(0, 0, 0, 0.3), rgba(92, 92, 92, 0.3)), url('images/Makeup.jpg');
    background-size: cover;
    background-position: center;
    height: 50vh;
    border-radius: 0 0 50px 50px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 60px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
}

.hero h1 {
    color: white;
    text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
}

.hero p {
    color: white;
    text-shadow: 0 1px 5px rgba(0, 0, 0, 0.2);
}

.card {
    border: none;
    border-radius: 25px;
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    background: #fff;
}

.card:hover {
    transform: translateY(-15px);
    box-shadow: 0 20px 40px rgba(255, 143, 171, 0.2);
}

.card-img-top {
    border-radius: 25px 25px 0 0;
    height: 320px;
    object-fit: cover;
}

.btn-buy {
    background: var(--dark-berry);
    color: white;
    border-radius: 15px;
    padding: 12px;
    font-weight: 600;
    border: none;
    transition: 0.3s;
}

.btn-buy:hover {
    background: var(--hot-pink);
    color: white;
    transform: scale(1.02);
}

.price-label {
    font-size: 1.3rem;
    font-weight: 600;
    color: var(--hot-pink);
}

/* Shop All Button Styling */
.shop-all-container {
    margin-top: 50px;
}

.btn-outline-dark {
    border-radius: 50px;
    padding: 12px 40px;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-weight: 600;
}
</style>

<header class="hero text-center">
    <div>
        <h1 class="display-2 fw-bold ">Glow Like Never Before</h1>
        <p class="fs-5">Premium makeup for your everyday radiance.</p>
    </div>
</header>

<main class="container mb-5">
    <h2 class="text-center mb-5 fw-bold">Featured Collection</h2>

    <div class="row g-4 justify-content-center">
        <?php foreach ($featured_products as $id => $p): ?>
        <div class="col-lg-4 col-md-6">
            <div class="card h-100 shadow-sm">
                <img src="images/<?php echo $p['image']; ?>" class="card-img-top" alt="<?php echo $p['name']; ?>"
                    onerror="this.src='https://via.placeholder.com/320x320?text=Beauty'">
                <div class="card-body p-4 text-center">
                    <h5 class="fw-bold mb-1"><?php echo $p['name']; ?></h5>
                    <p class="price-label mb-3">$<?php echo number_format($p['price'], 2); ?></p>

                    <a href="product_details.php?id=<?php echo $id; ?>"
                        class="btn btn-buy w-100 mb-2 text-decoration-none d-block">
                        View Details
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="shop-all-container text-center">
        <a href="products.php" class="btn btn-outline-dark">
            View All Products
        </a>
    </div>
</main>

<?php include('inc/footer.php'); ?>