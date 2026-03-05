<?php
require_once __DIR__ . '/../models/userModel.php';

class ChartController {
    private $userModel;
    
    public function __construct() {
        $this->userModel = new UserModel();
    }
    
    public function index() {
        $gender_counts = $this->userModel->getGenderStats();
        $age_counts = $this->userModel->getAgeStats();
        
        require_once __DIR__ . '/../views/statchart.php';
    }
}
?>