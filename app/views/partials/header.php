<header class="header-area header-sticky">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav class="main-nav">
                    <a href="/" class="logo">
                        <img src="/assets/images/logo.png" alt="Hexashop">
                    </a>
                    <ul class="nav">
                        <li class="scroll-to-section"><a href="/" class="active">Accueil</a></li>
                        <?php foreach ($categories as $c): ?>
                            <li class="scroll-to-section">
                                <a href="/categorie/<?= (int) $c['id'] ?>"><?= htmlspecialchars($c['nom']) ?></a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <a class="menu-trigger"><span>Menu</span></a>
                </nav>
            </div>
        </div>
    </div>
</header>