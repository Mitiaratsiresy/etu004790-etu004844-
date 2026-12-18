<section class="section" id="products">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-heading">
                    <h2><?= htmlspecialchars($categorie['nom']); ?> - Nos produits</h2>
                </div>
            </div>
        </div>

        <?php if (empty($produits)): ?>
            <p>Aucun produit disponible dans cette catégorie.</p>
        <?php else: ?>
            <div class="row">
                <?php foreach ($produits as $produit): ?>
                    <div class="col-lg-4">
                        <div class="item">
                            <div class="thumb">
                                <div class="hover-content">
                                    <ul>
                                        <li><a href="/produit/<?php echo (int) $produit['id']; ?>"><i class="fa fa-eye"></i></a></li>
                                    </ul>
                                </div>
                                <img src="/assets/images/<?= $produit['photo']; ?>" alt="">
                            </div>
                            <div class="down-content">
                                <h4><?= htmlspecialchars($produit['nom']); ?></h4>
                                <span><?= $produit['prix']; ?> Ar</span>
                                <ul class="stars">
                                    <?php for ($i = 1; $i <= (int) $produit['note']; $i++) { ?>
                                        <li><i class="fa fa-star"></i></li>
                                    <?php }; ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
