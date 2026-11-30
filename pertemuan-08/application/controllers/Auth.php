<?php

class Auth extends Controller
{
<<<<<<< HEAD
    // --- METHOD LOGIN ---
=======
    // --- METHOD LOGIN ADMIN ---
>>>>>>> 8da7665dda44c454d7c7b7b868fe00c83c796207
    public function login(): void
    {
        $method = $_SERVER['REQUEST_METHOD'];

        // 1. Jika diakses via GET, tampilkan form login
        if ($method === 'GET') {
            $this->view('auth/login');
            return;
        }

        // 2. Jika bukan POST, tolak request
        if ($method !== 'POST') {
            http_response_code(405);
            header('Allow: GET, POST');
            exit('Method Not Allowed');
        }

        // --- PROSES LOGIN (REQUEST POST) ---
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        // Validasi input
        if ($username === '') {
            $this->view('auth/login', [
                'error' => 'Username wajib diisi.'
            ]);
            return;
        }

        if ($password === '') {
            $this->view('auth/login', [
                'error' => 'Password wajib diisi.'
            ]);
            return;
        }

        // Memanggil Admin_model
        require_once APPPATH . 'models/Admin_model.php';

        $model = new Admin_model();
        $admin = $model->findByUsername($username);

<<<<<<< HEAD
        // Verifikasi akun, status, dan password (menggunakan teks biasa)
=======
        // Verifikasi akun, status, dan password
>>>>>>> 8da7665dda44c454d7c7b7b868fe00c83c796207
        if (
            !$admin ||
            $admin['status_akun'] !== 'aktif' ||
            $password !== $admin['password']
        ) {
            $this->view('auth/login', [
                'error' => 'Username atau password tidak sesuai.'
            ]);
            return;
        }

        // Simpan ke session jika berhasil login
        session_regenerate_id(true);

        $_SESSION['admin_username'] = $admin['username'];
        $_SESSION['admin_status']   = $admin['status_akun'];

        header('Location: ' . site_url('admin'));
        exit;
    }

<<<<<<< HEAD
    // --- METHOD LOGOUT ---
=======
    // --- METHOD LOGOUT ADMIN ---
>>>>>>> 8da7665dda44c454d7c7b7b868fe00c83c796207
    public function logout(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            exit('Method Not Allowed');
        }

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();

        header('Location: ' . site_url('auth/login'));
        exit;
    }

<<<<<<< HEAD
    // P6: register penyewa
=======
    // --- METHOD REGISTER ---
>>>>>>> 8da7665dda44c454d7c7b7b868fe00c83c796207
    public function register(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $flash = $_SESSION['flash_penyewa'] ?? null;
            unset($_SESSION['flash_penyewa']);
            $this->view('auth/register', [
                'success' => $flash
            ]);
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            header('Allow: GET, POST');
            exit('Method Not Allowed');
        }

<<<<<<< HEAD
        $userPlg = trim($_POST['user_plg'] ?? '');
        $password = $_POST['sandi'] ?? '';
        $confirmPassword = $_POST['konfirmasi_sandi'] ?? '';
        $nik = trim($_POST['nik'] ?? '');
        $nama = trim($_POST['nm_lngkp'] ?? '');
        $noHp = trim($_POST['no_hp'] ?? '');
        $alamat = trim($_POST['almt_lngkp'] ?? '');

        $old = [
            'user_plg' => $userPlg,
            'nik' => $nik,
            'nm_lngkp' => $nama,
            'no_hp' => $noHp,
=======
        $userPlg         = trim($_POST['user_plg'] ?? '');
        $password        = $_POST['sandi'] ?? '';
        $confirmPassword = $_POST['konfirmasi_sandi'] ?? '';
        $nik             = trim($_POST['nik'] ?? '');
        $nama            = trim($_POST['nm_lngkp'] ?? '');
        $noHp            = trim($_POST['no_hp'] ?? '');
        $alamat          = trim($_POST['almt_lngkp'] ?? '');

        $old = [
            'user_plg'   => $userPlg,
            'nik'        => $nik,
            'nm_lngkp'   => $nama,
            'no_hp'      => $noHp,
>>>>>>> 8da7665dda44c454d7c7b7b868fe00c83c796207
            'almt_lngkp' => $alamat
        ];

        $error = null;

        if (!preg_match('/\A[A-Za-z0-9._-]{1,15}\z/', $userPlg)) {
            $error = 'Username harus 1–15 karakter: huruf, angka, titik, garis bawah, atau tanda hubung.';
        } elseif (strlen($password) < 8) {
            $error = 'Password minimal 8 karakter.';
        } elseif ($password !== $confirmPassword) {
            $error = 'Konfirmasi password tidak sama.';
        } elseif (!preg_match('/\A[0-9]{16}\z/', $nik)) {
            $error = 'NIK harus terdiri dari 16 digit angka.';
        } elseif ($nama === '' || strlen($nama) > 100) {
            $error = 'Nama lengkap wajib diisi, maksimal 100 karakter.';
        } elseif (
            $noHp === '' ||
            strlen($noHp) > 15 ||
            !preg_match('/\A[0-9+(). -]+\z/', $noHp)
        ) {
            $error = 'Nomor HP wajib diisi dan formatnya tidak valid.';
        } elseif ($alamat === '' || strlen($alamat) > 300) {
            $error = 'Alamat wajib diisi, maksimal 300 karakter.';
        }

        if ($error !== null) {
            $this->view('auth/register', [
                'error' => $error,
<<<<<<< HEAD
                'old' => $old
=======
                'old'   => $old
>>>>>>> 8da7665dda44c454d7c7b7b868fe00c83c796207
            ]);
            return;
        }

        require_once APPPATH . 'models/Penyewa_model.php';

        try {
            $model = new Penyewa_model();

            if ($model->findByUserPlg($userPlg) !== null) {
                $this->view('auth/register', [
                    'error' => 'Username sudah digunakan.',
<<<<<<< HEAD
                    'old' => $old
=======
                    'old'   => $old
>>>>>>> 8da7665dda44c454d7c7b7b868fe00c83c796207
                ]);
                return;
            }

            $hash = password_hash($password, PASSWORD_DEFAULT);
            if ($hash === false) {
                throw new RuntimeException('Pembuatan hash password gagal.');
            }

            $created = $model->create([
<<<<<<< HEAD
                'user_plg' => $userPlg,
                'sandi' => $hash,
                'nik' => $nik,
                'nm_lngkp' => $nama,
                'no_hp' => $noHp,
=======
                'user_plg'   => $userPlg,
                'sandi'      => $hash,
                'nik'        => $nik,
                'nm_lngkp'   => $nama,
                'no_hp'      => $noHp,
>>>>>>> 8da7665dda44c454d7c7b7b868fe00c83c796207
                'almt_lngkp' => $alamat
            ]);

            if (!$created) {
                throw new RuntimeException('Penyimpanan data penyewa gagal.');
            }

            $_SESSION['flash_penyewa'] = 'Registrasi berhasil. Data akun Anda telah tersimpan.';
            header('Location: ' . site_url('auth/register'));
            exit;
        } catch (Throwable $e) {
            error_log('Registrasi penyewa gagal: ' . $e->getMessage());
            $this->view('auth/register', [
                'error' => 'Registrasi belum berhasil diproses. Periksa data dan coba kembali.',
<<<<<<< HEAD
                'old' => $old
=======
                'old'   => $old
>>>>>>> 8da7665dda44c454d7c7b7b868fe00c83c796207
            ]);
        }
    }

<<<<<<< HEAD
    // P6: login penyewa
=======
    // --- METHOD LOGIN PENYEWA ---
>>>>>>> 8da7665dda44c454d7c7b7b868fe00c83c796207
    public function loginPenyewa(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $this->view('auth/login_penyewa');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            header('Allow: GET, POST');
            exit('Method Not Allowed');
        }

<<<<<<< HEAD
        $userPlg = trim($_POST['user_plg'] ?? '');
        $password = $_POST['sandi'] ?? '';

        if (
            !preg_match('/\A[A-Za-z0-9._-]{1,15}\z/', $userPlg)
        ) {
=======
        $userPlg  = trim($_POST['user_plg'] ?? '');
        $password = $_POST['sandi'] ?? '';

        if (!preg_match('/\A[A-Za-z0-9._-]{1,15}\z/', $userPlg)) {
>>>>>>> 8da7665dda44c454d7c7b7b868fe00c83c796207
            $this->view('auth/login_penyewa', [
                'error' => 'Username atau password tidak sesuai.'
            ]);
            return;
        }

        if ($password === '') {
            $this->view('auth/login_penyewa', [
                'error' => 'Username atau password tidak sesuai.'
            ]);
            return;
        }

        require_once APPPATH . 'models/Penyewa_model.php';

        try {
<<<<<<< HEAD
            $model = new Penyewa_model();
=======
            $model   = new Penyewa_model();
>>>>>>> 8da7665dda44c454d7c7b7b868fe00c83c796207
            $penyewa = $model->findForLogin($userPlg);

            if (
                !$penyewa ||
                !password_verify($password, $penyewa['sandi'])
            ) {
                $this->view('auth/login_penyewa', [
                    'error' => 'Username atau password tidak sesuai.'
                ]);
                return;
            }

            session_regenerate_id(true);
<<<<<<< HEAD

            $_SESSION['penyewa_user_plg'] = $penyewa['user_plg'];

            $_SESSION['flash_penyewa_nav'] =
                'Login berhasil. Selamat datang, ' . $penyewa['nm_lngkp'] . '!';
=======
            $_SESSION['penyewa_user_plg']  = $penyewa['user_plg'];
            $_SESSION['flash_penyewa_nav'] = 'Login berhasil. Selamat datang, ' . $penyewa['nm_lngkp'] . '!';
>>>>>>> 8da7665dda44c454d7c7b7b868fe00c83c796207

            header('Location: ' . site_url('katalog'));
            exit;
        } catch (Throwable $e) {
            error_log('Login penyewa gagal: ' . $e->getMessage());
<<<<<<< HEAD

=======
>>>>>>> 8da7665dda44c454d7c7b7b868fe00c83c796207
            $this->view('auth/login_penyewa', [
                'error' => 'Login belum dapat diproses. Silakan coba kembali.'
            ]);
        }
    }

<<<<<<< HEAD
    // P6: logout penyewa
=======
    // --- METHOD LOGOUT PENYEWA ---
>>>>>>> 8da7665dda44c454d7c7b7b868fe00c83c796207
    public function logoutPenyewa(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            exit('Method Not Allowed');
        }

        unset($_SESSION['penyewa_user_plg']);
<<<<<<< HEAD

        session_regenerate_id(true);

        $_SESSION['flash_penyewa_nav'] =
            'Anda telah logout dari akun penyewa.';
=======
        session_regenerate_id(true);
        $_SESSION['flash_penyewa_nav'] = 'Anda telah logout dari akun penyewa.';
>>>>>>> 8da7665dda44c454d7c7b7b868fe00c83c796207

        header('Location: ' . site_url('katalog'));
        exit;
    }
<<<<<<< HEAD
}
=======
} // <--- Penutup class Auth yang benar (ada di paling bawah)
>>>>>>> 8da7665dda44c454d7c7b7b868fe00c83c796207
