<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class Auth implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Check if the admin has logged in
        if (!session()->get('admin_logged_in')) {
            // If the requestis  AJAX/JSON, return JSON response
            if ($request->isAJAX() || strpos($request->getHeaderLine('Content-Type'), 'application/json') !== false) {
                return service('response')
                    ->setJSON(['success' => false, 'message' => 'Unauthorized'])
                    ->setStatusCode(401);
            }
            
            // If not AJAX, redirect to login
            return redirect()->to('/login');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do something here
    }
}