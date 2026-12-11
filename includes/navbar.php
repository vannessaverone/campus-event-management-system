<nav class="navbar">
    <div class="nav-container">
        
        <a href="<?php echo defined('BASE_URL') ? BASE_URL : ''; ?>index.php" class="navbar-brand">
            <img src="<?php echo defined('URL_IMG') ? URL_IMG : 'assets/img/'; ?>logo.jpg" alt="CEMS Logo">
        </a>
        
        <div class="nav-links">
            <a href="<?php echo defined('BASE_URL') ? BASE_URL : ''; ?>index.php" class="nav-link">HOME</a>

            <?php if (isset($_SESSION['username'])): ?>

                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'staff'): ?>
                    <a href="<?php echo defined('BASE_URL') ? BASE_URL : ''; ?>admin/index.php" class="btn-nav" style="background: #D4AF37; color: #002366; border: none;">
                        <i class="fas fa-tachometer-alt"></i> Staff Panel
                    </a>

                <?php else: ?>
                    <a href="<?php echo defined('BASE_URL') ? BASE_URL : ''; ?>events/create.php" class="btn-nav" style="background: transparent; border: 1px solid #D4AF37; color: #D4AF37;">
                        <i class="fas fa-plus"></i> Create Event
                    </a>

                    <a href="<?php echo defined('BASE_URL') ? BASE_URL : ''; ?>events/my_events.php" class="btn-nav" style="background: transparent; border: 1px solid #D4AF37; color: #D4AF37;">
                        <i class="fas fa-calendar-check"></i> My Events
                    </a>
                <?php endif; ?> <a href="<?php echo defined('BASE_URL') ? BASE_URL : ''; ?>profile.php" class="nav-link">
                    <i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($_SESSION['username']); ?>
                </a>

                <a href="<?php echo defined('BASE_URL') ? BASE_URL : ''; ?>auth/logout.php" class="btn-nav logout">LOGOUT</a>

            <?php else: ?>
                <a href="<?php echo defined('BASE_URL') ? BASE_URL : ''; ?>auth/login.php" class="btn-nav">LOGIN / REGISTER</a>
            <?php endif; ?>
        </div>

    </div>
</nav>