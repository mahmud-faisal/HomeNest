<!-- <nav class="agent-nav">
    <a href="/agent/dashboard">Dashboard</a>
    <a href="/agent/listings">My Listings</a>
    <a href="/agent/add-property">Add Property</a>
    <a href="/agent/inquiries">Inquiries</a>
    <a href="/agent/appointments">Appointments</a>
    <a href="/agent/profile">My Profile</a>
</nav> -->

<aside class="agent-sidebar">
    <div class="agent-profile-summary">
        <div class="agent-avatar">
            <!-- <img src="<?= $_SESSION['agent_photo'] ?? '/assets/images/default-agent.png' ?>" alt="Agent Photo"> -->
        </div>
        <div class="agent-meta">
            <!-- <strong><?= htmlspecialchars($_SESSION['user_name']) ?></strong> -->
            <span class="badge-agent">Certified Agent</span>
            <!-- <small><?= $_SESSION['agent_company'] ?? 'Independent' ?></small> -->
        </div>
    </div>

    <nav class="agent-menu">
        <ul>
            <li>
                <a href="../agent/dashboard" <?= $activeNav === 'dashboard' ? 'class="active"' : '' ?>>
                    <i class="icon-dashboard"></i> Dashboard
                </a>
            </li>
            <li>
                <a href="../agent/listings" <?= $activeNav === 'listings' ? 'class="active"' : '' ?>>
                    <i class="icon-listings"></i> My Listings
                    <span class="menu-badge"><?= $listingCount ?? 0 ?></span>
                </a>
            </li>
            <li>
                <a href="../agent/listings/add" <?= $activeNav === 'add-listing' ? 'class="active"' : '' ?>>
                    <i class="icon-add-listing"></i> Add New Listing
                </a>
            </li>
            <li>
                <a href="../agent/inquiries" <?= $activeNav === 'inquiries' ? 'class="active"' : '' ?>>
                    <i class="icon-inquiries"></i> Inquiries
                    <?php if($newInquiries > 0): ?>
                        <span class="menu-badge alert"><?= $newInquiries ?></span>
                    <?php endif; ?>
                </a>
            </li>
            <li>
                <a href="../agent/appointments" <?= $activeNav === 'appointments' ? 'class="active"' : '' ?>>
                    <i class="icon-calendar"></i> Appointments
                </a>
            </li>
            <li>
                <a href="../agent/profile" <?= $activeNav === 'profile' ? 'class="active"' : '' ?>>
                    <i class="icon-profile"></i> My Profile
                </a>
            </li>
        </ul>
    </nav>
</aside>