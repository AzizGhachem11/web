<header class="navbar">
    <div class="container navbar-inner">
        <a href="index.php" class="brand-logo">
            <div class="brand-icon-wrapper"><i data-lucide="leaf" style="width:22px;height:22px;"></i></div>
            <span><span data-i18n="brand_name">NutriTunsi</span><span class="dot">.</span></span>
        </a>
        <nav>
            <ul class="nav-links" id="nav-links">
                <li><a href="index.php?page=home" class="nav-link <?php echo $activePage === 'home' ? 'active' : ''; ?>" data-i18n="nav_home">Accueil</a></li>
            <li><a href="index.php?page=login" class="nav-link <?php echo $activePage === 'login' ? 'active' : ''; ?>" data-i18n="nav_login">Connexion</a></li>
            <li><a href="index.php?page=register" class="nav-link <?php echo $activePage === 'register' ? 'active' : ''; ?>" data-i18n="nav_register">Inscription</a></li>
            <li><a href="index.php?page=profile" class="nav-link <?php echo $activePage === 'profile' ? 'active' : ''; ?>" data-i18n="nav_dashboard">Profil</a></li>
            <li><a href="index.php?page=admin" class="nav-link <?php echo $activePage === 'admin' ? 'active' : ''; ?>" data-i18n="nav_admin">Administration</a></li>
            </ul>
        </nav>
        <div class="nav-actions" style="display:flex;align-items:center;gap:0.6rem;">
            <div class="lang-switcher" style="display:flex;gap:0.25rem;">
                <button type="button" class="btn btn-sm btn-outline lang-btn" data-lang="fr" onclick="I18nService?.setLanguage('fr')">FR</button>
                <button type="button" class="btn btn-sm btn-outline lang-btn" data-lang="en" onclick="I18nService?.setLanguage('en')">EN</button>
                <button type="button" class="btn btn-sm btn-outline lang-btn" data-lang="ar" onclick="I18nService?.setLanguage('ar')">AR</button>
            </div>
            <button type="button" id="mobile-nav-toggle" class="action-btn" aria-label="Menu"><i data-lucide="menu"></i></button>
        </div>
    </div>
</header>
