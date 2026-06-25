<?php

require_once ROOT_PATH . '/app/models/InsuranceCompany.php';
require_once ROOT_PATH . '/app/models/InsuranceType.php';
require_once ROOT_PATH . '/app/models/InsuranceCategory.php';
require_once ROOT_PATH . '/app/models/ServiceProvider.php';
require_once ROOT_PATH . '/app/models/Policy.php';
require_once ROOT_PATH . '/app/models/PolicyCoverage.php';

class AdminController {

    public function dashboard(){
        if(!isset($_SESSION['id_user'])){
            header('Location: ?url=login');
            exit;
        }

        require_once ROOT_PATH . '/app/views/admin/dashboard.php';
    }

    public function users(){
        if(!isset($_SESSION['id_user'])){
            header('Location: ?url=login');
            exit;
        }

        require_once ROOT_PATH . '/app/views/admin/users.php';
    }

    public function roles(){
        if(!isset($_SESSION['id_user'])){
            header('Location: ?url=login');
            exit;
        }

        require_once ROOT_PATH . '/app/views/admin/roles.php';
    }

    public function permissions(){
        if(!isset($_SESSION['id_user'])){
            header('Location: ?url=login');
            exit;
        }

        require_once ROOT_PATH . '/app/views/admin/permissions.php';
    }

    public function insuranceCompanies(){
        if(!isset($_SESSION['id_user'])){
            header('Location: ?url=login');
            exit;
        }

        $insuranceModel = new InsuranceCompany();
        $companies = $insuranceModel->getAll();

        require_once ROOT_PATH . '/app/views/admin/insurance_companies.php';
    }

    public function insuranceTypes(){
        if(!isset($_SESSION['id_user'])){
            header('Location: ?url=login');
            exit;
        }

        $typeModel = new InsuranceType();
        $types = $typeModel->getAll();

        require_once ROOT_PATH . '/app/views/admin/insurance_types.php';
    }
    public function insuranceCategories(){
        if(!isset($_SESSION['id_user'])){
            header('Location: ?url=login');
            exit;
        }

        $categoryModel = new InsuranceCategory();
        $categories = $categoryModel->getAll();

        require_once ROOT_PATH . '/app/views/admin/insurance_categories.php';
    }

    public function providers(){
        if(!isset($_SESSION['id_user'])){
            header('Location: ?url=login');
            exit;
        }

        $providerModel = new ServiceProvider();
        $providers = $providerModel->getAll();

        require_once ROOT_PATH . '/app/views/admin/providers.php';
    }
    
    public function policy(){
    if(!isset($_SESSION['id_user'])){
        header('Location: ?url=login');
        exit;
    }

    $policyModel = new Policy();
    $policies = $policyModel->getAll();

    require_once ROOT_PATH . '/app/views/admin/policy.php';
    }
    
    public function policyCoverages(){

    if(!isset($_SESSION['id_user'])){
        header('Location: ?url=login');
        exit;
    }

    $coverageModel = new PolicyCoverage();
    $coverages = $coverageModel->getAll();

    require_once ROOT_PATH . '/app/views/admin/policy_coverages.php';
    }
    
}
