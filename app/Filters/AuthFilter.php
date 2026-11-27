<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Blocks every management page unless a staff member is logged in.
 * Applied to the protected route group in app/Config/Routes.php.
 */
class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (session()->has('user_id')) {
            return null;
        }

        // Remember the page so the user returns to it after logging in.
        if (strtolower($request->getMethod()) === 'get') {
            session()->set('intended_url', current_url(true)->__toString());
        }

        return redirect()->to(site_url('login'))->with('error', 'Please log in first.');
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
