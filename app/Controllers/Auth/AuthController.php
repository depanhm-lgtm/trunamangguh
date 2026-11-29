<?php namespace App\Controllers\Auth;

use App\Controllers\BaseController;
use App\Models\System\PenggunaSistemModel;

class AuthController extends BaseController
{
    protected $penggunaModel;

    public function __construct()
    {
        $this->penggunaModel = new PenggunaSistemModel();
    }

    public function masuk()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/admin/dashboard');
        }
        return view('auth/login');
    }

    public function prosesMasuk()
    {
        $session = session();

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');
        $rawViewMode = strtolower($this->request->getPost('view_mode') ?? 'pc');
        $viewMode = in_array($rawViewMode, ['ponsel', 'mobile', 'hp'], true) ? 'ponsel' : 'pc';

        if (empty($username) || empty($password)) {
            return redirect()->back()->withInput()->with('error', 'Username dan Password wajib diisi.');
        }

        $user = $this->penggunaModel->where('nama_pengguna', $username)->first();

        if ($user) {
            if (isset($user['aktif']) && $user['aktif'] == 0) {
                return redirect()->back()->withInput()->with('error', 'Akun Anda dinonaktifkan.');
            }

            if (password_verify($password, $user['kata_sandi'])) {
                // SECURITY FIX: Regenerate session ID to prevent session fixation attacks
                // This must be done BEFORE setting new session data
                $session->regenerate(true);

                $sessData = [
                    'id'        => $user['id'],
                    'username'  => $user['nama_pengguna'],
                    'role'      => $user['peran'],
                    'member_id' => $user['anggota_id'],
                    'isLoggedIn'=> true,
                    'isAdmin'   => in_array($user['peran'], ['admin', 'superadmin'], true),
                    'view_mode' => $viewMode,
                    'login_time' => time(), // Track login timestamp for audit
                ];
                $session->set($sessData);
                return redirect()->to('/admin/dashboard');
            } else {
                return redirect()->back()->withInput()->with('error', 'Password salah.');
            }
        } else {
            return redirect()->back()->withInput()->with('error', 'Username tidak ditemukan.');
        }
    }

    public function switchMode(string $mode = 'pc')
    {
        $mode = in_array(strtolower($mode), ['ponsel', 'mobile', 'hp'], true) ? 'ponsel' : 'pc';
        session()->set('view_mode', $mode);
        $referer = $this->request->getServer('HTTP_REFERER');
        if ($referer && str_contains($referer, base_url())) {
            return redirect()->to($referer);
        }
        return redirect()->to('/admin/dashboard');
    }

    public function keluar()
    {
        session()->destroy();
        return redirect()->to('/login');
    }

    // Aliases for legacy routes if needed (though we will update Routes.php)
    public function login() { return $this->masuk(); }
    public function doLogin() { return $this->prosesMasuk(); }
    public function logout() { return $this->keluar(); }
}