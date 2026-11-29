<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 *
 * Extend this class in any new controllers:
 * ```
 *     class Home extends BaseController
 * ```
 *
 * For security, be sure to declare any new methods as protected or private.
 */
abstract class BaseController extends Controller
{
    /**
     * Be sure to declare properties for any property fetch you initialized.
     * The creation of dynamic property is deprecated in PHP 8.2.
     */

    // protected $session;

    /**
     * @return void
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Load here all helpers you want to be available in your controllers that extend BaseController.
        // Caution: Do not put the this below the parent::initController() call below.
        // $this->helpers = ['form', 'url'];

        // Caution: Do not edit this line.
        parent::initController($request, $response, $logger);

        // Preload any models, libraries, etc, here.
        // $this->session = service('session');
    }

    protected function jsonResponse($payload, int $statusCode = 200)
    {
        if (is_array($payload) && !array_is_list($payload)) {
            $security = service('security');
            $payload['csrf'] = [
                'name' => $security->getTokenName(),
                'hash' => $security->getHash(),
            ];
        }

        return $this->response->setStatusCode($statusCode)->setJSON($payload);
    }

    protected function renderView(string $view, array $data = [])
    {
        $session = session();
        $mode = $session ? ($session->get('view_mode') ?? 'pc') : 'pc';

        // Normalize mode
        if ($mode === 'mobile' || $mode === 'hp' || $mode === 'ponsel') {
            $mode = 'ponsel';
        } else {
            $mode = 'pc';
        }

        // Clean view path
        $cleanView = ltrim($view, '/');
        if (str_starts_with($cleanView, 'admin/')) {
            $cleanView = substr($cleanView, 6);
        }
        if (str_starts_with($cleanView, 'pc/')) {
            $cleanView = substr($cleanView, 3);
        } elseif (str_starts_with($cleanView, 'ponsel/')) {
            $cleanView = substr($cleanView, 7);
        }

        $data['current_view_mode'] = $mode;

        // In ponsel mode, check if custom mobile view exists
        if ($mode === 'ponsel') {
            $ponselPath = APPPATH . 'Views/admin/ponsel/' . $cleanView . '.php';
            if (file_exists($ponselPath)) {
                return view('admin/ponsel/' . $cleanView, $data);
            }
        }

        // In PC mode or fallback from ponsel, check admin/pc/
        $pcPath = APPPATH . 'Views/admin/pc/' . $cleanView . '.php';
        if (file_exists($pcPath)) {
            return view('admin/pc/' . $cleanView, $data);
        }

        // Final fallback to original admin/ path
        return view('admin/' . $cleanView, $data);
    }

    /**
     * Safely get the current logged-in user ID.
     * Returns 0 if session is expired or invalid (caller should handle redirect).
     */
    protected function getCurrentUserId(): int
    {
        $id = session()->get('id');
        if (!$id) {
            // Don't use header/exit in controller - throw exception or return 0
            // Let the AuthFilter handle the redirect
            return 0;
        }
        return (int) $id;
    }

    /**
     * Require authenticated user, throws exception if not logged in.
     * Use this when you need guaranteed user ID and want to halt execution.
     *
     * @throws \CodeIgniter\HTTP\RedirectException
     */
    protected function requireAuth(): int
    {
        $id = $this->getCurrentUserId();
        if ($id <= 0) {
            throw new \CodeIgniter\HTTP\RedirectException('/login');
        }
        return $id;
    }

    /**
     * Safely get the current member ID (anggota_id) from session.
     */
    protected function getCurrentMemberId(): ?int
    {
        $memberId = session()->get('member_id');
        return $memberId ? (int) $memberId : null;
    }
}
