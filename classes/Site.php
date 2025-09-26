<?php
    require_once "Db.php";
    
    class Site extends Db
    {
        private $conn;

        public function __construct(){
            $this->conn = $this->connect();
        }

        public function fetch_all_services() {
            try {
                $sql = "SELECT id_services, services_name,service_image, service_desc, service_amt 
                        FROM services 
                        ORDER BY id_services ASC";

                $stmt = $this->conn->prepare($sql);
                $stmt->execute();
                $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
                return $data;

            } catch (PDOException $e) {
                echo $e->getMessage();
                return false;
            }
        }

         public function get_all_states() {
        try {
            $sql = "SELECT id_no, state FROM state ORDER BY state";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            //echo $e->getMessage();
            return false;
        }
    }


       public function get_lgas_by_state($state_id) {
        try {
            $sql = "SELECT id_no, local_govt FROM local_govt WHERE state_id = ? ORDER BY local_govt";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$state_id]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            // Log error if needed
            // echo $e->getMessage();
            return false;
        }

    }


   public function get_state_by_id($state_id) {
        try {
            $sql = "SELECT * FROM state WHERE id_no = ?";  // Changed from 'states' to 'state'
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$state_id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error getting state: " . $e->getMessage());
            return false;
        }
    }

       public function get_lga_by_id($lga_id) {
            try {
                $sql = "SELECT * FROM local_govt WHERE id_no = ?";  // Changed from 'lga' to 'local_govt'
                $stmt = $this->conn->prepare($sql);
                $stmt->execute([$lga_id]);
                $data = $stmt->fetch(PDO::FETCH_ASSOC);
                return $data;
            } catch (PDOException $e) {
                error_log("Error getting LGA: " . $e->getMessage());
                return false;
            }
        }

        public function get_service_by_id($service_id) {
            $sql = "SELECT * FROM services WHERE id_services = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$service_id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }


        public function create_job($client_id, $job_title, $job_desc, $job_category, $job_state, $job_lga, $job_address, $schedule_time){
            $job_status = 'pending';
            $sql = "INSERT INTO jobs (job_title, job_desc, id_services, schedule_time, clients_id, handyman_id, job_status, job_state, job_lga, job_address) 
            VALUES (?, ?, ?, ?, ?, NULL, ?, ?, ?, ?)";
             $stmt = $this->conn->prepare($sql);
            return $stmt->execute([
        $job_title,
        $job_desc,
        $job_category,
        $schedule_time,
        $client_id,
        $job_status,
        $job_state,
        $job_lga,
        $job_address
    ]);

}



// public function get_client_jobs($client_id) {
//     try {
//         $sql = "SELECT
//                     jobs.job_id,
//                     jobs.job_title,
//                     jobs.job_desc,
//                     jobs.schedule_time,
//                     jobs.job_status,
//                     jobs.handyman_id,
//                     services.services_name
//                 FROM jobs
//                 LEFT JOIN services ON jobs.id_services = services.id_services
//                 WHERE jobs.clients_id = ?";
        
//         $stmt = $this->conn->prepare($sql);
//         $stmt->execute([$client_id]);
//         $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
//         // Always return an array, even if empty
//         return $result ?: [];
        
//     } catch (PDOException $e) {
//         error_log("Error fetching client jobs: " . $e->getMessage());
//         // Return empty array instead of false on error
//         return [];
//     }
// }
public function get_all_jobs_with_services($include_hired = false) {
    $sql = "SELECT 
                jobs.job_id,
                jobs.job_title,
                jobs.job_desc,
                jobs.job_address,
                jobs.schedule_time,
                jobs.id_services,
                jobs.job_lga,
                jobs.job_state,
                jobs.job_status,
                jobs.handyman_id,
                services.services_name,
                local_govt.local_govt AS job_lga_name,
                state.state AS job_state_name,
                DATE_FORMAT(jobs.schedule_time, '%W, %M %e, %Y at %l:%i %p') AS formatted_schedule_time
            FROM 
                jobs
            INNER JOIN 
                services ON jobs.id_services = services.id_services
            LEFT JOIN 
                local_govt ON jobs.job_lga = local_govt.id_no
            LEFT JOIN 
                state ON jobs.job_state = state.id_no";
    
    if (!$include_hired) {
        $sql .= " WHERE jobs.job_status != 'hired' AND jobs.job_status != 'completed'";
    }
    
    $sql .= " ORDER BY jobs.schedule_time ASC";
    
    $stmt = $this->conn->prepare($sql);
    $stmt->execute();
    
    return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
}

public function apply_for_job($userid, $job_id) {
    // 1. Get handyman profile
    $sql = "SELECT handymanid, profile_completed FROM handyman_profile WHERE userid = ?";
    $stmt = $this->conn->prepare($sql);
    $stmt->execute([$userid]);
    $profile = $stmt->fetch(PDO::FETCH_ASSOC);

    // 2. Check if profile exists and is completed
    if (!$profile || $profile['profile_completed'] != 1) {
        return [
            "status" => "error",
            "message" => "You must complete your handyman profile to apply."
        ];
    }

    $handyman_profile_id = $profile['handymanid'];

    // 3. Check if already applied
    $check = "SELECT * FROM job_handyman WHERE handyman_profile_id = ? AND job_id = ?";
    $stmt = $this->conn->prepare($check);
    $stmt->execute([$handyman_profile_id, $job_id]);

    if ($stmt->rowCount() > 0) {
        return [
            "status" => "error",
            "message" => "You've already applied for this job."
        ];
    }

    // 4. Insert application
    $insert = "INSERT INTO job_handyman (job_id, handyman_profile_id, status) VALUES (?, ?, 'pending')";
    $stmt = $this->conn->prepare($insert);
    $stmt->execute([$job_id, $handyman_profile_id]);

    return [
        "status" => "success",
        "message" => "Job application submitted successfully."
    ];
}


public function get_job_applicants($job_id) {
    $sql = "SELECT 
                job_handyman.idjob_handyman,
                job_handyman.status, 
                job_handyman.handyman_profile_id AS handyman_id,
                users.user_fullname AS handyman_name,
                users.user_pnumber AS handyman_phone,
                services.services_name,
                jobs.handyman_id AS hired_handyman_id,
                jobs.job_status
            FROM job_handyman
            JOIN handyman_profile ON job_handyman.handyman_profile_id = handyman_profile.handymanid
            JOIN users ON handyman_profile.userid = users.userid
            JOIN services ON handyman_profile.id_services = services.id_services
            JOIN jobs ON job_handyman.job_id = jobs.job_id
            WHERE job_handyman.job_id = ?";
    
    $stmt = $this->conn->prepare($sql);
    $stmt->execute([$job_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}



public function accept_job_application($job_id, $handyman_id) {
    try {
        // Begin transaction
        $this->conn->beginTransaction();

        // 1. Update job to assign handyman and set status to 'hired'
        $update_job = "UPDATE jobs 
                      SET handyman_id = ?, job_status = 'hired' 
                      WHERE job_id = ?";
        $stmt = $this->conn->prepare($update_job);
        $stmt->execute([$handyman_id, $job_id]);

        // 2. Update application status to 'accepted'
        $update_application = "UPDATE job_handyman 
                             SET status = 'accepted' 
                             WHERE job_id = ? AND handyman_profile_id = ?";
        $stmt = $this->conn->prepare($update_application);
        $stmt->execute([$job_id, $handyman_id]);

        // 3. Decline all other applications for this job
        $decline_others = "UPDATE job_handyman 
                          SET status = 'declined' 
                          WHERE job_id = ? AND handyman_profile_id != ?";
        $stmt = $this->conn->prepare($decline_others);
        $stmt->execute([$job_id, $handyman_id]);

        $this->conn->commit();

        return [
            "status" => "success",
            "message" => "Handyman hired successfully!"
        ];
    } catch (PDOException $e) {
        $this->conn->rollBack();
        return [
            "status" => "error",
            "message" => "Database error: " . $e->getMessage()
        ];
    }
}

public function decline_job_application($job_id, $handyman_id) {
    try {
        $this->conn->beginTransaction();
        
        // 1. Decline the specific application
        $sql = "UPDATE job_handyman 
               SET status = 'declined' 
               WHERE job_id = ? AND handyman_profile_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$job_id, $handyman_id]);
        
        // 2. Don't automatically decline the job - let new applications come in
        // Just return success after declining this one application
        
        $this->conn->commit();
        
        return [
            "status" => "success",
            "message" => "Application declined."
        ];
    } catch (PDOException $e) {
        $this->conn->rollBack();
        return [
            "status" => "error",
            "message" => "Database error: " . $e->getMessage()
        ];
    }
}


public function get_client_jobs($client_id) {
    try {
        $sql = "SELECT
                    jobs.job_id,
                    jobs.job_title,
                    jobs.job_desc,
                    jobs.schedule_time,
                    jobs.job_status,
                    jobs.handyman_id,
                    services.services_name,
                    CASE 
                        WHEN jobs.job_status = 'declined' THEN 'No Active Applicants'
                        ELSE jobs.job_status
                    END as display_status
                FROM jobs
                LEFT JOIN services ON jobs.id_services = services.id_services
                WHERE jobs.clients_id = ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$client_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
        
    } catch (PDOException $e) {
        error_log("Error fetching client jobs: " . $e->getMessage());
        return [];
    }
}

public function get_handyman_applications($handyman_user_id) {
    try {
        // First get the handyman's profile ID
        $profileQuery = "SELECT handymanid FROM handyman_profile WHERE userid = ?";
        $profileStmt = $this->conn->prepare($profileQuery);
        $profileStmt->execute([$handyman_user_id]);
        $profile = $profileStmt->fetch(PDO::FETCH_ASSOC);

        if (!$profile || !isset($profile['handymanid'])) {
            error_log("No handyman profile found for user ID: $handyman_user_id");
            return [];
        }

        $handyman_id = $profile['handymanid'];

        // Get all applications without ORDER BY
        $applicationsQuery = "
            SELECT 
                job_handyman.idjob_handyman,
                job_handyman.job_id,
                job_handyman.handyman_profile_id,
                job_handyman.status,
                job_handyman.agreed_amt,
                jobs.job_title,
                jobs.job_desc,
                jobs.schedule_time,
                jobs.job_state,
                jobs.job_lga,
                jobs.job_address,
                services.services_name
            FROM 
                job_handyman
            INNER JOIN 
                jobs ON job_handyman.job_id = jobs.job_id
            INNER JOIN 
                services ON jobs.id_services = services.id_services
            WHERE 
                job_handyman.handyman_profile_id = ?";

        $applicationsStmt = $this->conn->prepare($applicationsQuery);
        $applicationsStmt->execute([$handyman_id]);

        return $applicationsStmt->fetchAll(PDO::FETCH_ASSOC);

    } catch (PDOException $e) {
        error_log("Error fetching handyman applications: " . $e->getMessage());
        return [];
    }
}

public function get_job_client_details($job_id) {
    try {
        $sql = "SELECT 
                    jobs.job_id, 
                    jobs.clients_id, 
                    users.userid, 
                    users.user_fullname, 
                    users.user_pnumber, 
                    users.user_email
                FROM jobs
                LEFT JOIN clients_profiles 
                    ON jobs.clients_id = clients_profiles.clients_id
                LEFT JOIN users 
                    ON clients_profiles.userid = users.userid
                WHERE jobs.job_id = :job_id";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':job_id', $job_id, PDO::PARAM_INT);
        $stmt->execute();
        $client_data = $stmt->fetch(PDO::FETCH_ASSOC);

        return $client_data;
    } catch (PDOException $e) {
        return false;
    }
}

public function get_handyman_by_id($handyman_id) {
    $sql = "SELECT 
                handyman_profile.* 
            FROM users 
            JOIN handyman_profile ON users.userid = handyman_profile.userid 
            WHERE handyman_profile.handymanid = ?";
    $stmt = $this->conn->prepare($sql);
    $stmt->execute([$handyman_id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}


}










?>