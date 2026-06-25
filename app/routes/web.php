<?php
$url = isset($_GET['url']) ? $_GET['url'] : 'home';

switch($url){

    /*
    |--------------------------------------------------------------------------
    | HOME
    |--------------------------------------------------------------------------
    */

    case 'home':
        require_once ROOT_PATH . '/app/controllers/HomeController.php';
        $controller = new HomeController();
        $controller->index();
    break;

    case 'acerca-de':
    case 'acerca_de':
        require_once ROOT_PATH . '/app/controllers/HomeController.php';
        $controller = new HomeController();
        $controller->acercaDe();
    break;

    case 'aseguradoras':
        require_once ROOT_PATH . '/app/controllers/HomeController.php';
        $controller = new HomeController();
        $controller->aseguradoras();
    break;

    case 'servicios':
        require_once ROOT_PATH . '/app/controllers/HomeController.php';
        $controller = new HomeController();
        $controller->servicios();
    break;

    case 'contacto':
        require_once ROOT_PATH . '/app/controllers/HomeController.php';
        $controller = new HomeController();
        $controller->contacto();
    break;

    /*
    |--------------------------------------------------------------------------
    | AUTH
    |--------------------------------------------------------------------------
    */

    case 'login':
        require_once ROOT_PATH . '/app/controllers/AuthController.php';
        $controller = new AuthController();
        $controller->login();
    break;

    case 'authenticate':
        require_once ROOT_PATH . '/app/controllers/AuthController.php';
        $controller = new AuthController();
        $controller->authenticate();
    break;

    case 'activate-account':
        require_once ROOT_PATH . '/app/controllers/AuthController.php';
        $controller = new AuthController();
        $controller->activateAccount();
    break;

    case 'logout':
        require_once ROOT_PATH . '/app/controllers/AuthController.php';
        $controller = new AuthController();
        $controller->logout();
    break;

    /*
    |--------------------------------------------------------------------------
    | ADMIN
    |--------------------------------------------------------------------------
    */

    case 'admin/dashboard':
        require_once ROOT_PATH . '/app/controllers/AdminController.php';
        $controller = new AdminController();
        $controller->dashboard();
    break;

    case 'admin/users':
        require_once ROOT_PATH . '/app/controllers/AdminController.php';
        $controller = new AdminController();
        $controller->users();
    break;
    case 'admin/users/get-all':
    require_once ROOT_PATH . '/app/controllers/UserController.php';
    $controller = new UserController();
    $controller->getAll();
    break;
    
    case 'admin/users/create':
        require_once ROOT_PATH . '/app/controllers/UserController.php';
        $controller = new UserController();
        $controller->create();
    break;
    
    case 'admin/users/update':
        require_once ROOT_PATH . '/app/controllers/UserController.php';
        $controller = new UserController();
        $controller->update();
    break;
    
    case 'admin/users/delete':
        require_once ROOT_PATH . '/app/controllers/UserController.php';
        $controller = new UserController();
        $controller->delete();
    break;
    
    case 'admin/users/get-by-id':
        require_once ROOT_PATH . '/app/controllers/UserController.php';
        $controller = new UserController();
        $controller->getById();
    break;
    case 'admin/roles':
        require_once ROOT_PATH . '/app/controllers/AdminController.php';
        $controller = new AdminController();
        $controller->roles();
    break;

    case 'admin/permissions':
        require_once ROOT_PATH . '/app/controllers/AdminController.php';
        $controller = new AdminController();
        $controller->permissions();
    break;

    case 'admin/insurance-companies':
        require_once ROOT_PATH . '/app/controllers/AdminController.php';
        $controller = new AdminController();
        $controller->insuranceCompanies();
    break;

    case 'admin/insurance-types':
        require_once ROOT_PATH . '/app/controllers/AdminController.php';
        $controller = new AdminController();
        $controller->insuranceTypes();
    break;

    case 'admin/insurance-categories':
        require_once ROOT_PATH . '/app/controllers/AdminController.php';
        $controller = new AdminController();
        $controller->insuranceCategories();
    break;

    case 'admin/providers':
        require_once ROOT_PATH . '/app/controllers/AdminController.php';
        $controller = new AdminController();
        $controller->providers();
    break;

    case 'admin/policy':
        require_once ROOT_PATH . '/app/controllers/AdminController.php';
        $controller = new AdminController();
        $controller->policy();
    break;

    case 'admin/policy-coverages':
        require_once ROOT_PATH . '/app/controllers/AdminController.php';
        $controller = new AdminController();
        $controller->policyCoverages();
    break;

    // Rutas del sidebar (módulos en construcción)
    case 'admin/coverages':
        require_once ROOT_PATH . '/app/middlewares/AuthMiddleware.php';
        require_once ROOT_PATH . '/app/views/admin/coverages.php';
    break;

    case 'admin/beneficiaries':
        require_once ROOT_PATH . '/app/middlewares/AuthMiddleware.php';
        require_once ROOT_PATH . '/app/views/admin/beneficiaries.php';
    break;

    case 'admin/policy-documents':
        require_once ROOT_PATH . '/app/middlewares/AuthMiddleware.php';
        require_once ROOT_PATH . '/app/views/admin/policy_documents.php';
    break;

    case 'admin/payment-calendar':
        require_once ROOT_PATH . '/app/middlewares/AuthMiddleware.php';
        require_once ROOT_PATH . '/app/views/admin/payment_calendar.php';
    break;

    case 'admin/transactions':
        require_once ROOT_PATH . '/app/middlewares/AuthMiddleware.php';
        require_once ROOT_PATH . '/app/views/admin/transactions.php';
    break;

    case 'admin/payment-methods':
        require_once ROOT_PATH . '/app/middlewares/AuthMiddleware.php';
        require_once ROOT_PATH . '/app/views/admin/payment_methods.php';
    break;

    case 'admin/claims':
        require_once ROOT_PATH . '/app/middlewares/AuthMiddleware.php';
        require_once ROOT_PATH . '/app/views/admin/claims.php';
    break;

    case 'admin/claim-types':
        require_once ROOT_PATH . '/app/middlewares/AuthMiddleware.php';
        require_once ROOT_PATH . '/app/views/admin/claim_types.php';
    break;

    case 'admin/claim-payments':
        require_once ROOT_PATH . '/app/middlewares/AuthMiddleware.php';
        require_once ROOT_PATH . '/app/views/admin/claim_payments.php';
    break;

    case 'admin/services':
        require_once ROOT_PATH . '/app/middlewares/AuthMiddleware.php';
        require_once ROOT_PATH . '/app/views/admin/services.php';
    break;

    case 'admin/service-categories':
        require_once ROOT_PATH . '/app/middlewares/AuthMiddleware.php';
        require_once ROOT_PATH . '/app/views/admin/service_categories.php';
    break;

    case 'admin/locations':
        require_once ROOT_PATH . '/app/middlewares/AuthMiddleware.php';
        require_once ROOT_PATH . '/app/views/admin/locations.php';
    break;

    case 'admin/form-types':
        require_once ROOT_PATH . '/app/middlewares/AuthMiddleware.php';
        require_once ROOT_PATH . '/app/views/admin/form_types.php';
    break;

    case 'admin/form-builder':
        require_once ROOT_PATH . '/app/middlewares/AuthMiddleware.php';
        require_once ROOT_PATH . '/app/views/admin/form_builder.php';
    break;

    case 'admin/form-versions':
        require_once ROOT_PATH . '/app/middlewares/AuthMiddleware.php';
        require_once ROOT_PATH . '/app/views/admin/form_versions.php';
    break;

    case 'admin/form-submissions':
        require_once ROOT_PATH . '/app/middlewares/AuthMiddleware.php';
        require_once ROOT_PATH . '/app/views/admin/form_submissions.php';
    break;

    /*
    |--------------------------------------------------------------------------
    | GERENTE
    |--------------------------------------------------------------------------
    */

    case 'gerente/dashboard':
        require_once ROOT_PATH . '/app/controllers/GerenteController.php';
        $controller = new GerenteController();
        $controller->dashboard();
    break;

    /*
    |--------------------------------------------------------------------------
    | CLIENTE
    |--------------------------------------------------------------------------
    */

    case 'cliente/dashboard':
        require_once ROOT_PATH . '/app/controllers/ClienteController.php';
        $controller = new ClienteController();
        $controller->dashboard();
    break;

    /*
    |--------------------------------------------------------------------------
    | DEFAULT 404
    |--------------------------------------------------------------------------
    */

    default:
        require_once ROOT_PATH . '/app/views/errors/404.php';
    break;
}
