<?php
    require_once "Db.php";
    class User extends Db{
        public $conn;

        public function __construct(){
            $this->conn = $this->connect();
        }

        public function check_email_exists($email){
            $sql = "SELECT * FROM users WHERE user_email = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$email]);
            $data = $stmt->fetch(PDO::FETCH_ASSOC);
            if($data){
                return true;
            }else{
                return false;
            }
            
        }

        public function insert_user($fname,$email,$pass1,$phone,$usertype){
           try{
             $sql = "INSERT INTO users SET user_fullname=?,user_email=?,user_password=?,user_pnumber=?,user_type=?";
             $stmt = $this->conn->prepare($sql);

             $hashed = password_hash($pass1, PASSWORD_DEFAULT);

             $stmt->execute([$fname,$email,$hashed,$phone,$usertype]);
             $user_id = $this->conn->lastInsertId();
             return $user_id;

           }catch(PDOException $e){

                // $e->getMessage();
                return false;
           }
        }

        public function get_user_type($userid) {
            try {
                $sql = "SELECT user_type FROM users WHERE userid = ?";
                $stmt = $this->conn->prepare($sql);
                $stmt->execute([$userid]);
                $result = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if (isset($result['user_type'])) {
                    return $result['user_type'];
                } else {
                    return false;
                }
                
            } catch (PDOException $e) {
                 // $e->getMessage(); die();
                return false;
            }
        }

        public function get_user_by_id($userid) {
            try {
                $sql = "SELECT * FROM users WHERE userid = ?";
                $stmt = $this->conn->prepare($sql);
                $stmt->execute([$userid]);
                return $stmt->fetch(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                 // $e->getMessage(); die();
                return false;
            }
        }

        public function user_login($email, $password) {
            $email = trim($email);
            $password = trim($password);
            $sql = "SELECT * FROM users WHERE user_email = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$email]);
            $record = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($record) {
                if (password_verify($password, $record['user_password'])) {
                    $_SESSION['useronline'] = [
                        'id' => $record['userid'],
                        'email' => $record['user_email'],
                        'type' => $record['user_type'],
                        'profile_picture' => $record['profile_picture'] ?? ''
                    ];
                    return $record['userid'];
                } else {
                    $_SESSION['usererror'] = "Invalid Password";
                    return false;
                }
            } else {
                $_SESSION['usererror'] = "Invalid Email";
                return false;
            }
}



     public function update_client_detail($uid, $ufn, $ph, $ad, $udp = null) {
    try {
        // Start transaction
        $this->conn->beginTransaction();
        
        // Update users table
        $sql = "UPDATE users SET user_fullname = ?, user_pnumber = ?";
        $params = [$ufn, $ph];
        
        if ($udp) {
            $sql .= ", profile_picture = ?";
            $params[] = $udp;
        }
        
        $sql .= " WHERE userid = ?";
        $params[] = $uid;
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        
        // Check if clients_profiles record exists
        $checkSql = "SELECT COUNT(*) FROM clients_profiles WHERE userid = ?";
        $checkStmt = $this->conn->prepare($checkSql);
        $checkStmt->execute([$uid]);
        $exists = $checkStmt->fetchColumn();
        
        if ($exists) {
            // Update existing record
            $profileSql = "UPDATE clients_profiles SET address = ? WHERE userid = ?";
        } else {
            // Insert new record
            $profileSql = "INSERT INTO clients_profiles (address, userid) VALUES (?, ?)";
        }
        
        $profileStmt = $this->conn->prepare($profileSql);
        $profileStmt->execute([$ad, $uid]);
        
        // Commit transaction
        $this->conn->commit();
        return true;
        
    } catch (PDOException $e) {
        $this->conn->rollBack();
        error_log("Update Client Error: " . $e->getMessage());
        return false;
    }
}

        public function get_client_with_profile($id) {
    try {
        $sql = "SELECT 
                    users.userid,
                    users.user_fullname,
                    users.user_email,
                    users.user_password,
                    users.user_pnumber,
                    users.user_type,
                    users.profile_picture,
                    users.date_reg,
                    clients_profiles.address,
                    clients_profiles.bio,
                    clients_profiles.photo,
                    clients_profiles.clients_id
                FROM users 
                LEFT JOIN clients_profiles ON users.userid = clients_profiles.userid 
                WHERE users.userid = ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        return $data;
    } catch (PDOException $e) {
        error_log("Client profile fetch error: " . $e->getMessage());
        return false;
    }
}


public function get_client_id($userid) {
    try {
        // Verify user exists and is a client
        $sql = "SELECT cp.clients_id 
                FROM clients_profiles cp
                INNER JOIN users u ON cp.userid = u.userid
                WHERE u.userid = ? AND u.user_type = 'clients'";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$userid]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $result ? $result['clients_id'] : false;
        
    } catch (PDOException $e) {
        error_log("Error getting client_id: " . $e->getMessage());
        return false;
    }
}


    public function update_handyman_detail($user_id, $fullname, $phone, $bio, $dp_name, $state_id, $lga_id, $service_id) {
    try {
        // Update the `users` table first
        // Fix column name user_pnumber (not user_phone)
        $sql_user = "UPDATE users SET user_fullname = ?, user_pnumber = ?, profile_picture = ? WHERE userid = ?";
        $stmt_user = $this->conn->prepare($sql_user);
        $stmt_user->execute([$fullname, $phone, $dp_name, $user_id]);

        if ($stmt_user->rowCount() === 0) {
            error_log("Warning: No rows updated in users table for userid: $user_id");
        }

        // Check if handyman_profile exists for this user
        $sql_check = "SELECT * FROM handyman_profile WHERE userid = ?";
        $stmt_check = $this->conn->prepare($sql_check);
        $stmt_check->execute([$user_id]);

        if ($stmt_check->rowCount() > 0) {
            // Row exists – do UPDATE
            $sql_profile = "UPDATE handyman_profile 
                            SET bio = ?, id_services = ?, state_id = ?, lga_id = ?, profile_completed = 1 
                            WHERE userid = ?";
            $stmt_profile = $this->conn->prepare($sql_profile);
            $stmt_profile->execute([$bio, $service_id, $state_id, $lga_id, $user_id]);

            if ($stmt_profile->rowCount() === 0) {
                error_log("Warning: No rows updated in handyman_profile for userid: $user_id");
            }
        } else {
            // Row doesn't exist – do INSERT
            $sql_insert = "INSERT INTO handyman_profile (bio, id_services, state_id, lga_id, userid, profile_completed) 
                           VALUES (?, ?, ?, ?, ?, 1)";
            $stmt_insert = $this->conn->prepare($sql_insert);
            $stmt_insert->execute([$bio, $service_id, $state_id, $lga_id, $user_id]);
        }

        return true;
    } catch (PDOException $e) {
        error_log("Update handyman detail error: " . $e->getMessage());
        return false;
    }
}

        
       
   public function get_handyman_profile($userid) {
    try {
        $sql = "SELECT 
                    users.userid,
                    users.user_fullname,
                    users.user_email,
                    users.user_password,
                    users.user_pnumber,
                    users.user_type,
                    users.profile_picture,
                    users.date_reg,
                    handyman_profile.bio,
                    handyman_profile.state_id,
                    handyman_profile.lga_id,
                    handyman_profile.id_services
                FROM users
                LEFT JOIN handyman_profile ON users.userid = handyman_profile.userid
                WHERE users.userid = ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$userid]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$result) {
            // Create profile if doesn't exist
            $insertSql = "INSERT INTO handyman_profile (userid) VALUES (?)";
            $insertStmt = $this->conn->prepare($insertSql);
            $insertStmt->execute([$userid]);
            
            // Get the newly created profile
            $stmt->execute([$userid]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
        }
        
        return $result;
        
    } catch (PDOException $e) {
        error_log("Handyman Profile Error: " . $e->getMessage());
        return false;
    }
}


    public function get_handyman_with_profile($userid) {
            $user = $this->get_user_by_id($userid);
            if (!$user) return false;
            
            $profile = $this->get_handyman_profile_data($userid); // You'd need to create this
            return array_merge($user, $profile ?: []);
}


    public function get_handyman_by_id($userid) {
        try {
            $sql = "SELECT 
                        users.*,
                        handyman_profile.*,
                        services.services_name AS service_name,
                        state.state AS state_name,
                        lga.local_govt AS lga_name
                    FROM users
                    LEFT JOIN handyman_profile ON users.userid = handyman_profile.userid
                    LEFT JOIN services ON handyman_profile.id_services = services.id_services
                    LEFT JOIN state ON handyman_profile.state_id = state.id_no
                    LEFT JOIN lga ON handyman_profile.lga_id = lga.id_no
                    WHERE users.userid = ? AND users.user_type = 'handyman'";
            
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$userid]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            error_log("Error fetching handyman: " . $e->getMessage());
            return false;
        }
}


    public function get_all_handymen() {
    try {
        $sql = "SELECT 
                    users.userid,
                    users.user_fullname,
                    users.user_email,
                    users.user_pnumber,
                    users.profile_picture,
                    handyman_profile.bio,
                    handyman_profile.state_id,
                    handyman_profile.lga_id,
                    handyman_profile.id_services,
                    services.services_name AS service_name
                FROM users
                LEFT JOIN handyman_profile ON users.userid = handyman_profile.userid
                LEFT JOIN services ON handyman_profile.id_services = services.id_services
                WHERE users.user_type = 'handyman'";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
        
    } catch (PDOException $e) {
        error_log("Error fetching handymen: " . $e->getMessage());
        return false;
    }
}


    public function get_completed_profile_handymen() {
    try {
        $sql = "SELECT 
                    users.userid,
                    users.user_fullname,
                    users.user_email,
                    users.user_pnumber,
                    users.profile_picture,
                    handyman_profile.bio,
                    handyman_profile.state_id,
                    handyman_profile.lga_id,
                    handyman_profile.id_services,
                    services.services_name AS service_name,
                    state.state AS state_name,
                    lga.local_govt AS lga_name
                FROM users
                LEFT JOIN handyman_profile ON users.userid = handyman_profile.userid
                LEFT JOIN services ON handyman_profile.id_services = services.id_services
                LEFT JOIN state ON handyman_profile.state_id = state.id_no
                LEFT JOIN lga ON handyman_profile.lga_id = lga.id_no
                WHERE users.user_type = 'handyman'
                AND handyman_profile.profile_completed = 1
                AND handyman_profile.bio IS NOT NULL
                AND handyman_profile.state_id IS NOT NULL
                AND handyman_profile.lga_id IS NOT NULL
                AND handyman_profile.id_services IS NOT NULL
                AND users.profile_picture IS NOT NULL";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
        
    } catch (PDOException $e) {
        error_log("Error fetching handymen: " . $e->getMessage());
        return false;
    }
}


        
        public function logout(){
            unset($_SESSION['useronline']);
            unset($_SESSION);
            session_destroy();
        }





    }
    


 
?>