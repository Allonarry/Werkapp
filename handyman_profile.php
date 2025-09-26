<?php
$user_fullname = !empty($handyman['user_fullname']) ? $handyman['user_fullname'] : 'Handyman';
$state = !empty($handyman['state']) ? trim($handyman['state']) : '';
$lga = !empty($handyman['lga']) ? trim($handyman['lga']) : '';
$user_pnumber = !empty($handyman['user_pnumber']) ? $handyman['user_pnumber'] : '';
$user_email = !empty($handyman['user_email']) ? $handyman['user_email'] : '';
?>
<h1><?= htmlspecialchars($user_fullname) ?></h1>
<div class="mb-3">
    <p>
        <i class="fas fa-map-marker-alt text-muted mr-2"></i>
        <?php
            if ($state && $lga) {
                echo htmlspecialchars($state . ', ' . $lga);
            } elseif ($state) {
                echo htmlspecialchars($state);
            } elseif ($lga) {
                echo htmlspecialchars($lga);
            } else {
                echo 'Location not specified';
            }
        ?>
    </p>
    <p>
        <i class="fas fa-phone text-muted mr-2"></i>
        <?= htmlspecialchars($user_pnumber) ?>
    </p>
    <p>
        <i class="fas fa-envelope text-muted mr-2"></i>
        <?= htmlspecialchars($user_email) ?>
    </p>
</div>
