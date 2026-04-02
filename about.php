<?php include('inc/header.php'); ?>

<style>
.about-wrapper {
    max-width: 700px;
    /* Narrower for better readability */
    margin: 80px auto;
    padding: 0 25px;
    line-height: 1.6;
}

.about-header {
    margin-bottom: 50px;
}

.about-header h1 {
    font-family: serif;
    font-size: 2.8rem;
    color: #000;
    margin-bottom: 10px;
}

.about-header p {
    color: #888;
    text-transform: uppercase;
    letter-spacing: 2px;
    font-size: 0.75rem;
}

.main-text {
    font-size: 1.1rem;
    color: #444;
    margin-bottom: 40px;
}

.main-text p {
    margin-bottom: 25px;
}

.simple-image {
    width: 100%;
    height: auto;
    margin-bottom: 40px;
}

.values-list {
    list-style: none;
    padding: 0;
    border-top: 1px solid #eee;
    padding-top: 40px;
}

.value-row {
    margin-bottom: 30px;
}

.value-row strong {
    display: block;
    color: #000;
    text-transform: uppercase;
    font-size: 0.8rem;
    letter-spacing: 1px;
    margin-bottom: 5px;
}

.value-row span {
    color: #777;
    font-size: 0.95rem;
}
</style>

<div class="about-wrapper">
    <header class="about-header text-center">
        <p>Our Story</p>
        <h1>Glowify</h1>
    </header>

    <div class="main-text">
        <p>We believe beauty should be effortless. Glowify was created to strip away the noise of the modern beauty
            industry and return to the essentials.</p>

        <img src="images/about-studio.jpg" class="simple-image" alt="Studio"
            onerror="this.src='https://via.placeholder.com/800x400?text=Minimalist+Studio'">

        <p>Our philosophy is simple: clean ingredients, high-performance formulas, and aesthetic luxury. Every product
            is curated in small batches with a focus on sustainability and clinical efficacy.</p>
    </div>

    <div class="values-list">
        <div class="value-row">
            <strong>Conscious</strong>
            <span>100% Vegan and cruelty-free. Packaged in recyclable materials.</span>
        </div>
        <div class="value-row">
            <strong>Curated</strong>
            <span>Timeless essentials designed to outlast seasonal trends.</span>
        </div>
        <div class="value-row">
            <strong>Transparent</strong>
            <span>Direct sourcing from ethical labs. No hidden fillers.</span>
        </div>
    </div>
</div>

<?php include('inc/footer.php'); ?>