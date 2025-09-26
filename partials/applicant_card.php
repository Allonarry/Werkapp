<div class="applicants-section mt-3">
    <h5>Applicants (<?php echo count($job['applicants']); ?>)</h5>

    <!-- Tabs -->
    <ul class="nav nav-tabs" id="applicantTabs-<?php echo $job['job_id']; ?>" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#pending-<?php echo $job['job_id']; ?>" type="button">Pending</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#accepted-<?php echo $job['job_id']; ?>" type="button">Accepted</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#declined-<?php echo $job['job_id']; ?>" type="button">Declined</button>
        </li>
    </ul>

    <!-- Tab Panes -->
    <div class="tab-content p-3 border border-top-0" id="applicantTabsContent-<?php echo $job['job_id']; ?>">
        <?php
        $pending = [];
        $accepted = [];
        $declined = [];

        foreach ($job['applicants'] as $applicant) {
            if ($job['job_status'] === 'pending' && empty($job['handymanid'])) {
                $pending[] = $applicant;
            } elseif ($job['handyman_id'] == $applicant['handymanid']) {
                $accepted[] = $applicant;
            } else {
                $declined[] = $applicant;
            }
        }
        ?>

        <!-- Pending Tab -->
        <div class="tab-pane fade show active" id="pending-<?php echo $job['job_id']; ?>" role="tabpanel">
            <?php if (count($pending) > 0): ?>
                <?php foreach ($pending as $applicant): ?>
                    <?php include 'partials/applicant_card.php'; ?>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-muted">No pending applicants.</p>
            <?php endif; ?>
        </div>

        <!-- Accepted Tab -->
        <div class="tab-pane fade" id="accepted-<?php echo $job['job_id']; ?>" role="tabpanel">
            <?php if (count($accepted) > 0): ?>
                <?php foreach ($accepted as $applicant): ?>
                    <?php include 'partials/applicant_card.php'; ?>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-muted">No accepted applicants.</p>
            <?php endif; ?>
        </div>

        <!-- Declined Tab -->
        <div class="tab-pane fade" id="declined-<?php echo $job['job_id']; ?>" role="tabpanel">
            <?php if (count($declined) > 0): ?>
                <?php foreach ($declined as $applicant): ?>
                    <?php include 'partials/applicant_card.php'; ?>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-muted">No declined applicants.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
