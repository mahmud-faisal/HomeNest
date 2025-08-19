

<?php

require_once __DIR__ . '/../../core/Controller.php';

class PropertyController extends Controller {
    // Display property listings
    public function list() {
        // Get properties from model
        $properties = []; // This would come from PropertyModel
        
        $data = [
            'title' => 'Property Listings',
            'properties' => $properties,
            'currentPage' => 'properties'
        ];
        
        $this->loadView('property/list', $data);
    }
    
    // Display single property detail
    public function detail($params) {
        $propertyId = $params['id'] ?? null;
        // Get property details from model based on $propertyId
        
        $data = [
            'title' => 'Property Details',
            'property' => [], // This would come from PropertyModel
            'currentPage' => 'properties'
        ];
        
        $this->loadView('property/detail', $data);
    }
    
    // Property comparison page
    public function compare() {
        $data = [
            'title' => 'Compare Properties',
            'currentPage' => 'properties'
        ];
        
        $this->loadView('property/compare', $data);
    }
    
    // User favorites page
    public function favorites() {
        // Check if user is logged in
        if (!isset($_SESSION['user_id'])) {
            // redirect('/login');
            header("Location: /login");   
        }

        
        // Get user's favorite properties from model
        $favorites = []; // This would come from PropertyModel
        
        $data = [
            'title' => 'Saved Properties',
            'favorites' => $favorites,
            'currentPage' => 'properties'
        ];
        
        $this->loadView('property/favorites', $data);
    }
    //Property  Update
     public function edit() {
     
        // Load edit.php view with $user data
        require APP_ROOT . "/app/views/admin/edit-property.php";
    }

    //Appointment
    public function appointment() {
     
        // Load edit.php view with $user data
        require APP_ROOT . "/app/views/property/appoint.php";
    }
    
    
    // Search results page
    public function search() {
        // Get search parameters from GET request
        $searchParams = $_GET;
        
        // Get matching properties from model
        $results = []; // This would come from PropertyModel
        
        $data = [
            'title' => 'Search Results',
            'results' => $results,
            'searchParams' => $searchParams,
            'currentPage' => 'properties'
        ];
        
        $this->loadView('property/search_result', $data);
    }
}