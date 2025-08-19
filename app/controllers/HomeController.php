<?php
// require_once __DIR__ . '/../../core/Controller.php';

// class HomeController extends Controller {
//     public function index() {
//         $data = [
//             'title' => 'Welcome to Our Real Estate HAHA',
//             'content' => 'Find your dream home today!'
//         ];
//         $this->loadView('home/home', $data);
//     }
//      public function about() {
//         $data = ['title' => 'About Horizon Realty'];
//         $this->loadView('home/about', $data);
//     }
    
//     public function contact() {
//         $data = ['title' => 'Contact Us'];
//         $this->loadView('home/contact', $data);
//     }
    
//     public function properties() {
//         $data = ['title' => 'Our Properties'];
//         $this->loadView('home/properties', $data);
//     }
    
//     public function services() {
//         $data = ['title' => 'Our Services'];
//         $this->loadView('home/services', $data);
//     }
    
    
// }

// <?php
require_once __DIR__ . '/../../core/Controller.php';


class HomeController extends Controller {
    public function index() {
        $data = [
            'title' => 'Welcome to Our Real Estate HAHA',
            'content' => 'Find your dream home today!'
        ];
        $this->loadView('home/home', $data); // This should point to views/home/home.php
    }
    
    public function about() {
        $data = ['title' => 'About Horizon Realty',
        'content'=> ' '
    ];
        $this->loadView('home/about', $data);
    }
    
    public function contact() {
        $data = ['title' => 'Contact Us'];
        $this->loadView('home/contact', $data);
    }
    
    public function properties() {
        $data = ['title' => 'Our Properties'];
        $this->loadView('property/list', $data);
    }
    
    public function services() {
        $data = ['title' => 'Our Services'];
        $this->loadView('home/services', $data);
    }
}