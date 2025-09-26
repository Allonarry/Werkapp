<?php
session_start();
require_once "../classes/Site.php";

if(isset($_GET['state_id'])) {
    $site = new Site();
    $state_id = $_GET['state_id'];
    $lgas = $site->get_lgas_by_state($state_id);
    
    $options = '<option value="">-- Select Local Government --</option>';
    if ($lgas) {
        foreach ($lgas as $lga) {
            $options .= '<option value="'.$lga['id_no'].'">'.$lga['local_govt'].'</option>';
        }
    } else {
        $options .= '<option value="">No LGAs found</option>';
    }
    
    echo $options;
} else {
    echo '<option value="">Invalid request</option>';
}
?>