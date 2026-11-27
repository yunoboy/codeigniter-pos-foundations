<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * Shared setup for every controller.
 */
abstract class BaseController extends Controller
{
    /**
     * Helpers available in every controller and view.
     *
     * @var list<string>
     */
    protected $helpers = ['form', 'url', 'pos'];

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
    }

    /**
     * Returns the record or shows the 404 page.
     */
    protected function findOrFail(\CodeIgniter\Model $model, int $id, string $label): array
    {
        $row = $model->find($id);

        if ($row === null) {
            throw PageNotFoundException::forPageNotFound($label . ' not found.');
        }

        return $row;
    }

    protected function currentUserId(): int
    {
        return (int) session('user_id');
    }
}
