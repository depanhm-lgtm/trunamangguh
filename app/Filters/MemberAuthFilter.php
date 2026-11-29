<?php

declare(strict_types=1);

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Member Authentication Filter
 *
 * Verifies that the member session is active before allowing
 * access to protected member portal routes.
 */
class MemberAuthFilter implements FilterInterface
{
    /**
     * Check if member is logged in via session.
     * Redirect to login page if not authenticated.
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        // Check if member session exists
        if (!session()->get('member_logged_in')) {
            return redirect()->to('/portal/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Verify member_id is set
        $memberId = session()->get('member_id');
        if (empty($memberId) || $memberId <= 0) {
            // Invalid session data, destroy and redirect
            session()->destroy();
            return redirect()->to('/portal/login')->with('error', 'Sesi tidak valid. Silakan login kembali.');
        }
    }

    /**
     * Add security headers after successful request.
     */
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Add no-cache headers for member portal to prevent sensitive data caching
        $response->setHeader('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
        $response->setHeader('Pragma', 'no-cache');
        $response->setHeader('Expires', '0');

        return $response;
    }
}