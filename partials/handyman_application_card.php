<div class="job-card">
    <div class="job-header">
        <h3><?php echo htmlspecialchars($application['job_title'] ?? 'Untitled Job'); ?></h3>
        <span class="badge <?php 
            echo $application['status'] === 'accepted' ? 'bg-success' : 
                 ($application['status'] === 'declined' ? 'bg-danger' : 'bg-warning'); 
        ?>">
            <?php echo ucfirst($application['status'] ?? 'pending'); ?>
        </span>
    </div>
    <p class="job-description"><?php echo htmlspecialchars($application['job_desc'] ?? 'No description available'); ?></p>
    <div class="job-details">
        <span><i class="fas fa-calendar-alt"></i> 
            <?php echo isset($application['schedule_time']) ? date('M j, Y', strtotime($application['schedule_time'])) : 'Flexible'; ?>
        </span>
        <?php if (!empty($application['job_state']) && !empty($application['job_lga'])): 
            $state = $site->get_state_by_id($application['job_state']);
            $lga = $site->get_lga_by_id($application['job_lga']);
            $location = htmlspecialchars(($state['state'] ?? '') . ', ' . ($lga['local_govt'] ?? '')); 
        ?>
            <span><i class="fas fa-map-marker-alt"></i> <?php echo $location; ?></span>
        <?php endif; ?>
    </div>
    <?php if (strtolower($application['status'] ?? '') === 'accepted'): 
        $clientDetails = $site->get_job_client_details($application['job_id']);
    ?>
        <button class="btn btn-success w-100 view-client-details" 
                data-bs-toggle="modal" 
                data-bs-target="#clientDetailsModal"
                data-client-name="<?php echo htmlspecialchars($clientDetails['user_fullname'] ?? ''); ?>"
                data-client-phone="<?php echo htmlspecialchars($clientDetails['user_pnumber'] ?? ''); ?>"
                data-client-email="<?php echo htmlspecialchars($clientDetails['user_email'] ?? ''); ?>"
                data-job-title="<?php echo htmlspecialchars($application['job_title'] ?? ''); ?>">
            <i class="fas fa-user-tie"></i> View Client Details
        </button>
    <?php elseif (strtolower($application['status'] ?? '') === 'declined'): ?>
        <button class="btn btn-danger w-100">Application Declined</button>
    <?php else: ?>
        <button class="btn btn-warning w-100">Pending Client Review</button>
    <?php endif; ?>
</div>