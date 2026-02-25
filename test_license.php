<?php
require('../../config.php');
use local_coursemeta\metadata_manager;

// test cmid
$cmid = 1; // Assuming there is a cmid=1, or we will just test the class direct
$licenses = metadata_manager::get_available_licenses();
print_r($licenses);
