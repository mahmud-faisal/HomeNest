<?php
require_once __DIR__ . '/../../core/Controller.php';

class AgentController extends Controller {
    private $propertyModel;

    public function __construct() {
        parent::__construct();
        $this->propertyModel = $this->model('Property');
    }

    public function dashboard() {
        // Get agent's properties
        $properties = $this->propertyModel->getPropertiesByAgent($_SESSION['user_id']);
        
        $data = [
            'title' => 'Agent Dashboard',
            'properties' => $properties,
            'stats' => [
                'total' => count($properties),
                'active' => array_reduce($properties, function($carry, $item) {
                    return $carry + ($item->status === 'active' ? 1 : 0);
                }, 0)
            ]
        ];
        $this->loadView('agent/dashboard', $data);
    }

    public function addProperty() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->processAddProperty();
        } else {
            $data = [
                'title' => 'Add New Property'
            ];
            $this->loadView('agent/add-property', $data);
        }
    }

    private function processAddProperty() {
        $data = [
            'agent_id' => $_SESSION['user_id'],
            'title' => trim($_POST['title']),
            'description' => trim($_POST['description']),
            'price' => trim($_POST['price']),
            'location' => trim($_POST['location']),
            'type' => trim($_POST['type']),
            'status' => 'active'
        ];

        // Validate inputs
        if (empty($data['title']) || empty($data['price']) || empty($data['location'])) {
            $_SESSION['error'] = 'Please fill in all required fields';
            header('Location: /agent/add-property');
            exit();
        }

        // Add property
        if ($this->propertyModel->addProperty($data)) {
            $_SESSION['success'] = 'Property added successfully';
            header('Location: /agent/dashboard');
        } else {
            $_SESSION['error'] = 'Failed to add property';
            header('Location: /agent/add-property');
        }
        exit();
    }
}