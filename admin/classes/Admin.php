<?php
    require_once "Db.php";

    class Admin extends Db
    {
        private $conn ;

        public function __construct(){
            $this->conn = $this->connect();
        }

       public function admin_login($username,$password){
            try{
                 $sql = "SELECT * FROM admin WHERE admin_email=? AND admin_pass=? LIMIT 1" ;
                 $stmt = $this->conn->prepare($sql);
                 $stmt->execute([$username,$password]);
                 $data = $stmt->fetch(PDO::FETCH_ASSOC);

                 if($data){ //username and password are correct
                        return $data['admin_id'];
                 }else{//invalid credentials
                    return false;
                 }
                 return $data;

            }catch(PDOException $e){
                echo $e->getMessage();
                return false;

            }
           
       }

       public function logout(){
            unset($_SESSION['adminonline']);
            session_unset();
            session_destroy();
            
       }

       public function fetch_admin_details($admin_id){
            try{
                $sql = "SELECT * FROM admin WHERE admin_id=?";
                $stmt = $this->conn->prepare($sql);
                $stmt->execute([$admin_id]);
                $data = $stmt->fetch(PDO::FETCH_ASSOC);
                return $data; //call this method at the top of dashboard.php, assign it to a variable $deets
            }catch(PDOException $e){
                echo $e->getMessage();
                return false;
            }
       }

    
        public function insert_services($sname,$image_name,$desc,$amt){
        try{
            $sql = "INSERT INTO services SET services_name=?, service_image=?,service_desc=?,service_amt=?";
            $stmt= $this->conn->prepare($sql);
            $stmt->execute([$sname,$image_name,$desc,$amt]);
            return $this->conn->lastInsertId();
        }catch(PDOException $e){
                $_SESSION['adminerror'] = "Something went wrong, Please try again";
                return false;

            }
           
       }

       public function get_last_registered_user(){
            try {
               $sql = "SELECT * FROM users ORDER BY date_reg DESC LIMIT 1;";
                $stmt = $this->conn->prepare($sql);
                $stmt->execute();
                $data = $stmt->fetch(PDO::FETCH_ASSOC);
                return $data;
            } catch (PDOException $e) {
                echo $e->getMessage();
                return false;
            }
        }

         public function get_all_registered_users(){
            try {
               $sql = "SELECT * FROM users";
                $stmt = $this->conn->prepare($sql);
                $stmt->execute();
                $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
                return $data;
            } catch (PDOException $e) {
                echo $e->getMessage();
                return false;
            }
        }

      public function count_all_users() {
        try {
            $sql = "SELECT * FROM users";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            $no_of_users = $stmt->rowCount();
            return $no_of_users;
        } catch (PDOException $e) {
           // echo $e->getMessage();
            return false;
        }
    }


    public function count_clients_users() {
        try {
            $sql = "SELECT * FROM users WHERE user_type = 'clients'";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            return $stmt->rowCount();
        } catch (PDOException $e) {
            //error_log($e->getMessage());
            return false;
        }
    }

     public function count_handymen_users() {
        try {
            $sql = "SELECT * FROM users WHERE user_type = 'handyman'";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            return $stmt->rowCount();
        } catch (PDOException $e) {
            //error_log($e->getMessage());
            return false;
        }
    }

    public function get_all_bookings_with_details() {
    try {
        $sql = "SELECT
                jobs.job_id,
                jobs.schedule_time,
                jobs.job_status,
                client_user.user_fullname AS client_name,
                handyman_user.user_fullname AS handyman_name,
                services.services_name AS service_name
            FROM jobs
            LEFT JOIN clients_profiles ON jobs.clients_id = clients_profiles.clients_id
            LEFT JOIN users AS client_user ON clients_profiles.userid = client_user.userid
            LEFT JOIN handyman_profile ON jobs.handyman_id = handyman_profile.handymanid
            LEFT JOIN users AS handyman_user ON handyman_profile.userid = handyman_user.userid
            LEFT JOIN services ON jobs.id_services = services.id_services
            ORDER BY jobs.schedule_time DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);

    } catch (PDOException $e) {
        error_log("PDO error in getAllBookingsWithDetails: " . $e->getMessage());
        return false;
    }
}

public function update_service($id, $name, $image_name, $desc, $amt) {
    try {
        $sql = "UPDATE services SET services_name = ?, service_image = ?, service_desc = ?, service_amt = ? WHERE id_services = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$name, $image_name, $desc, $amt, $id]);
        return true;
    } catch (PDOException $e) {
        error_log("Error updating service: " . $e->getMessage());
        return false;
    }
}

public function get_service_by_id($id) {
    try {
        $sql = "SELECT * FROM services WHERE id_services = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching service: " . $e->getMessage());
        return false;
    }
}

public function get_all_services() {
    try {
        $sql = "SELECT * FROM services ORDER BY services_name ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching services: " . $e->getMessage());
        return false;
    }
}

public function delete_service($id) {
    try {
        $sql = "DELETE FROM services WHERE id_services = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);
        return true;
    } catch (PDOException $e) {
        error_log("Error deleting service: " . $e->getMessage());
        return false;
    }
}

// Fetch all handymen who are active
public function get_active_handymen() {
    try {
        $sql = "SELECT * FROM users WHERE user_type = 'handyman' AND status = 'active' ORDER BY date_reg DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching active handymen: " . $e->getMessage());
        return false;
    }
}

// Block handyman by setting status to 'blocked'
public function block_handyman($userid) {
    try {
        $sql = "UPDATE users SET status = 'blocked' WHERE userid = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$userid]);
        return true;
    } catch (PDOException $e) {
        error_log("Error blocking handyman: " . $e->getMessage());
        return false;
    }
}

public function count_all_users_last_week() {
    try {
        $sql = "SELECT COUNT(*) as user_count FROM users WHERE date_reg >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? $result['user_count'] : 0;
    } catch (PDOException $e) {
        error_log("Error counting users registered last week: " . $e->getMessage());
        return false;
    }
}

public function count_bookings_last_week() {
    try {
        $sql = "SELECT COUNT(*) as booking_count FROM jobs WHERE schedule_time >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? $result['booking_count'] : 0;
    } catch (PDOException $e) {
        error_log("Error counting bookings last week: " . $e->getMessage());
        return false;
    }
}


public function count_handymen_users_last_week() {
    try {
        $sql = "SELECT COUNT(*) as handyman_count FROM users WHERE user_type = 'handyman' AND date_reg >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? $result['handyman_count'] : 0;
    } catch (PDOException $e) {
        error_log("Error counting handymen registered last week: " . $e->getMessage());
        return false;
    }
}

public function count_clients_users_last_week() {
    try {
        $sql = "SELECT COUNT(*) as client_count FROM users WHERE user_type = 'clients' AND date_reg >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? $result['client_count'] : 0;
    } catch (PDOException $e) {
        error_log("Error counting clients registered last week: " . $e->getMessage());
        return false;
    }
}

    }





?>