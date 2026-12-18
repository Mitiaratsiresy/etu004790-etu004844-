<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <section class="section" id="product">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <img
                        src="/assets/images/<?php echo htmlspecialchars($produit['photo']); ?>"
                        alt="<?php echo htmlspecialchars($produit['nom']); ?>"
                        class="img-fluid"
                    >
                </div>

                <div class="col-lg-6">
                    <h2><?php echo htmlspecialchars($produit['nom']); ?></h2>
                    <span><?= (float) $produit['prix']; ?> Ar</span>

                    <p><?php echo htmlspecialchars($produit['description']); ?></p>

                    <ul class="stars">
                        <?php for ($i = 1; $i <= (int) $produit['note']; $i++): ?>
                            <li><i class="fa fa-star"></i></li>
                        <?php endfor; ?>
                    </ul>

                    <div class="quantity-content">
                        <label for="quantity">Quantité :</label>
                        <input id="quantity" type="number" value="1" min="1">
                    </div>

                    <p><strong>Total :</strong>
                        <span id="total">
                            <?= $produit['prix']; ?> Ar
                        </span>
                    </p>
                </div>
            </div>
        </div>
    </section>
</body>
</html>
