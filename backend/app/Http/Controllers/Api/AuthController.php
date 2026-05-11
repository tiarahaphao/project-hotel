<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Password;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Cache;

class AuthController extends Controller
{
    /**
     * Login user
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email'    => 'required|email',
            'password' => 'required|string',
            'role'     => 'required|in:admin,resepsionis,tamu'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors'  => $validator->errors()
            ], 422);
        }

        $user = User::where('email', $request->email)->first();

        if (!$user || $request->password !== $user->password) {
            return response()->json([
                'success' => false,
                'message' => 'Email atau password salah'
            ], 401);
        }

        if ($user->role !== $request->role) {
            return response()->json([
                'success' => false,
                'message' => 'Role tidak sesuai. Anda terdaftar sebagai ' . $user->role
            ], 401);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success'      => true,
            'message'      => 'Login berhasil',
            'access_token' => $token,
            'token_type'   => 'Bearer',
            'user'         => [
                'id_user'   => $user->id_user,
                'nama_user' => $user->nama_user,
                'email'     => $user->email,
                'role'      => $user->role,
                'foto'      => $user->foto
            ]
        ]);
    }

    /**
     * Register user baru
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_user'   => 'required|string|max:255|unique:user,nama_user',
            'email'       => 'required|string|email|max:255|unique:user,email',
            'password'    => 'required|string|min:6',
            'role'        => 'sometimes|string|in:admin,resepsionis,tamu',
            'foto_profil' => 'sometimes|nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors'  => $validator->errors()
            ], 422);
        }

        $fotoUrl = null;
        if ($request->hasFile('foto_profil') && $request->file('foto_profil')->isValid()) {
            $file     = $request->file('foto_profil');
            $filename = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $path     = $file->storeAs('users', $filename, 'public');
            $fotoUrl  = url(Storage::url($path));
        }

        $user = User::create([
            'nama_user' => $request->nama_user,
            'email'     => $request->email,
            'password'  => $request->password,
            'role'      => $request->role ?? 'tamu',
            'foto'      => $fotoUrl
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success'      => true,
            'message'      => 'Registrasi berhasil',
            'access_token' => $token,
            'token_type'   => 'Bearer',
            'user'         => [
                'id_user'   => $user->id_user,
                'nama_user' => $user->nama_user,
                'email'     => $user->email,
                'role'      => $user->role,
                'foto'      => $user->foto
            ]
        ], 201);
    }

    /**
     * Logout user
     */
    public function logout(Request $request)
    {
        $user = $request->user();

        if ($user && $user->currentAccessToken()) {
            $user->currentAccessToken()->delete();
        }

        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil'
        ]);
    }

    /**
     * Get user profile
     */
    public function profile(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User tidak ditemukan atau token tidak valid.'
            ], 401);
        }

        return response()->json([
            'success'    => true,
            'id_user'    => $user->id_user,
            'nama_user'  => $user->nama_user,
            'email'      => $user->email,
            'role'       => $user->role,
            'foto'       => $user->foto,
            'created_at' => $user->created_at,
            'updated_at' => $user->updated_at,
        ]);
    }

    /**
     * Update user profile
     */
    public function updateProfile(Request $request)
    {
        try {
            $user = $request->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User tidak ditemukan atau token tidak valid'
                ], 401);
            }

            $rules = [
                'nama_user' => 'sometimes|string|max:255|unique:user,nama_user,' . $user->id_user . ',id_user',
                'email'     => 'sometimes|email|unique:user,email,' . $user->id_user . ',id_user',
                'foto'      => 'sometimes|nullable|string',
            ];

            if ($request->has('password') && !empty($request->password)) {
                $rules['password'] = 'required|string|min:6|confirmed';
                $rules['password_lama'] = 'required|string';
            }

            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors'  => $validator->errors()
                ], 422);
            }

            if ($request->has('nama_user') && !empty($request->nama_user)) {
                $user->nama_user = $request->nama_user;
            }

            if ($request->has('email') && !empty($request->email)) {
                $user->email = $request->email;
            }

            if ($request->has('foto') && $request->foto !== null) {
                $user->foto = $request->foto;
            }

            if ($request->has('password') && !empty($request->password)) {
                if ($request->password_lama !== $user->password) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Password lama tidak cocok'
                    ], 422);
                }
                $user->password = $request->password;
            }

            $user->save();

            return response()->json([
                'success' => true,
                'message' => 'Profile berhasil diupdate',
                'data'    => [
                    'id_user'   => $user->id_user,
                    'nama_user' => $user->nama_user,
                    'email'     => $user->email,
                    'role'      => $user->role,
                    'foto'      => $user->foto
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Profile update error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan pada server: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Upload foto profile
     */
    public function uploadFoto(Request $request)
    {
        try {
            $user = $request->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User tidak ditemukan atau token tidak valid'
                ], 401);
            }

            $validator = Validator::make($request->all(), [
                'foto' => 'required|image|mimes:jpg,jpeg,png|max:2048'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors'  => $validator->errors()
                ], 422);
            }

            if (!$request->hasFile('foto')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak ada file yang diupload'
                ], 400);
            }

            $file = $request->file('foto');

            if (!$file->isValid()) {
                return response()->json([
                    'success' => false,
                    'message' => 'File upload tidak valid'
                ], 400);
            }

            if ($user->foto && !empty($user->foto)) {
                $oldPath = str_replace('/storage/', '', $user->foto);
                if (Storage::disk('public')->exists($oldPath)) {
                    Storage::disk('public')->delete($oldPath);
                }
            }

            $filename = time() . '_' . $user->id_user . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('users', $filename, 'public');

            if (!$path) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menyimpan file'
                ], 500);
            }

            $fotoUrl = Storage::url($path);
            $user->foto = $fotoUrl;
            $user->save();

            return response()->json([
                'success'  => true,
                'message'  => 'Foto berhasil diupload',
                'foto_url' => $fotoUrl
            ]);

        } catch (\Exception $e) {
            Log::error('Foto upload error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal upload foto: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Forgot password (Laravel default)
     */
    public function forgotPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:user,email'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors()
            ], 422);
        }

        $status = Password::sendResetLink($request->only('email'));

        return response()->json([
            'success' => $status === Password::RESET_LINK_SENT,
            'message' => __($status)
        ]);
    }

    /**
     * Reset password (Laravel default)
     */
    public function resetPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'token'    => 'required',
            'email'    => 'required|email',
            'password' => 'required|min:6|confirmed'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors()
            ], 422);
        }

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => $password
                ])->setRememberToken(Str::random(60));
                $user->save();
                event(new PasswordReset($user));
            }
        );

        return response()->json([
            'success' => $status === Password::PASSWORD_RESET,
            'message' => __($status)
        ]);
    }

    // ==================== CHECK NAMA & EMAIL METHODS ====================

    /**
     * Check if nama_user already exists
     * POST /api/check-nama
     */
    public function checkNama(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_user' => 'required|string|min:3'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors'  => $validator->errors()
            ], 422);
        }

        $exists = User::where('nama_user', $request->nama_user)->exists();

        return response()->json([
            'exists' => $exists
        ]);
    }

    /**
     * Check if email already exists
     * POST /api/check-email
     */
    public function checkEmail(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors'  => $validator->errors()
            ], 422);
        }

        $exists = User::where('email', $request->email)->exists();

        return response()->json([
            'exists' => $exists
        ]);
    }

    // ==================== OTP EMAIL METHODS ====================

    /**
     * Send OTP to email
     * POST /api/send-otp-email
     */
    public function sendOtpEmail(Request $request)
    {
        try {
            Log::info('Send OTP request received', $request->all());

            $validator = Validator::make($request->all(), [
                'accountEmail'   => 'required|email|exists:user,email',
                'recipientEmail' => 'required|email|different:accountEmail'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors'  => $validator->errors()
                ], 422);
            }

            $systemSenderEmail = config('mail.from.address');

            if (empty($systemSenderEmail)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Konfigurasi email pengirim belum diatur pada MAIL_FROM_ADDRESS'
                ], 500);
            }

            if (strtolower($request->recipientEmail) === strtolower($systemSenderEmail)) {
                return response()->json([
                    'success' => false,
                    'message' => '❌ Email penerima OTP tidak boleh menggunakan email pengirim sistem (' . $systemSenderEmail . '). Silakan gunakan email lain.'
                ], 400);
            }

            $user = User::where('email', $request->accountEmail)->first();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Email akun tidak ditemukan'
                ], 404);
            }

            $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
            $cacheKey = 'otp_' . md5($request->accountEmail . '_' . $request->recipientEmail);

            Cache::put($cacheKey, [
                'otp'             => $otp,
                'account_email'   => $request->accountEmail,
                'recipient_email' => $request->recipientEmail,
                'user_id'         => $user->id_user,
                'user_name'       => $user->nama_user,
                'created_at'      => now()
            ], 300);

            $keys = Cache::get('otp_keys_' . md5($request->accountEmail), []);
            if (!in_array($cacheKey, $keys)) {
                $keys[] = $cacheKey;
                Cache::put('otp_keys_' . md5($request->accountEmail), $keys, 300);
            }

            $this->sendOtpMail($request->recipientEmail, $otp, $user->nama_user);

            return response()->json([
                'success' => true,
                'message' => '✅ Kode OTP telah dikirim ke email: ' . $request->recipientEmail,
                'data' => [
                    'recipient_email' => $request->recipientEmail
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Gagal mengirim OTP email: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengirim email: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Verify OTP
     * POST /api/verify-otp-email
     */
    public function verifyOtpEmail(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'accountEmail'   => 'required|email|exists:user,email',
            'recipientEmail' => 'required|email',
            'otp'            => 'required|string|size:6'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors'  => $validator->errors()
            ], 422);
        }

        $cacheKey = 'otp_' . md5($request->accountEmail . '_' . $request->recipientEmail);
        $cachedData = Cache::get($cacheKey);

        if (!$cachedData) {
            return response()->json([
                'success' => false,
                'message' => 'Kode OTP sudah kadaluarsa atau tidak ditemukan. Silakan kirim ulang OTP.'
            ], 400);
        }

        if ($cachedData['otp'] !== $request->otp) {
            return response()->json([
                'success' => false,
                'message' => 'Kode OTP salah'
            ], 400);
        }

        return response()->json([
            'success' => true,
            'message' => 'OTP berhasil diverifikasi'
        ]);
    }

    /**
     * Reset password with OTP
     * POST /api/reset-password-otp
     */
    public function resetPasswordWithOtp(Request $request)
    {
        try {
            Log::info('Reset password request received', $request->all());

            $validator = Validator::make($request->all(), [
                'accountEmail' => 'required|email|exists:user,email',
                'otp'          => 'required|string|size:6',
                'newPassword'  => 'required|string|min:6'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors'  => $validator->errors()
                ], 422);
            }

            $user = User::where('email', $request->accountEmail)->first();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Email akun tidak ditemukan'
                ], 404);
            }

            $cachedData = null;
            $foundKey = null;

            $allCacheKeys = Cache::get('otp_keys_' . md5($request->accountEmail), []);

            foreach ($allCacheKeys as $key) {
                $data = Cache::get($key);
                if (
                    $data &&
                    isset($data['account_email']) &&
                    $data['account_email'] === $request->accountEmail &&
                    $data['otp'] === $request->otp
                ) {
                    $cachedData = $data;
                    $foundKey = $key;
                    break;
                }
            }

            if (!$cachedData) {
                $possibleKeys = [
                    'otp_' . md5($request->accountEmail . '_' . $request->accountEmail),
                    'otp_' . md5($request->accountEmail . '_' . $user->email),
                ];

                foreach ($possibleKeys as $key) {
                    $data = Cache::get($key);
                    if (
                        $data &&
                        $data['otp'] === $request->otp &&
                        $data['account_email'] === $request->accountEmail
                    ) {
                        $cachedData = $data;
                        $foundKey = $key;
                        break;
                    }
                }
            }

            if (!$cachedData) {
                Log::warning('OTP not found for email: ' . $request->accountEmail . ' with OTP: ' . $request->otp);

                return response()->json([
                    'success' => false,
                    'message' => 'Kode OTP tidak valid atau sudah kadaluarsa. Silakan kirim ulang OTP.'
                ], 400);
            }

            if ($cachedData['otp'] !== $request->otp) {
                Log::warning('OTP mismatch for email: ' . $request->accountEmail);

                return response()->json([
                    'success' => false,
                    'message' => 'Kode OTP salah. Silakan coba lagi.'
                ], 400);
            }

            $user->password = $request->newPassword;
            $user->save();

            if ($foundKey) {
                Cache::forget($foundKey);
            }

            $keys = Cache::get('otp_keys_' . md5($request->accountEmail), []);
            $keys = array_filter($keys, function ($k) use ($foundKey) {
                return $k !== $foundKey;
            });

            if (!empty($keys)) {
                Cache::put('otp_keys_' . md5($request->accountEmail), $keys, 300);
            } else {
                Cache::forget('otp_keys_' . md5($request->accountEmail));
            }

            Log::info('Password reset successful for user: ' . $request->accountEmail);

            return response()->json([
                'success' => true,
                'message' => 'Password berhasil direset. Silakan login dengan password baru Anda.'
            ]);

        } catch (\Exception $e) {
            Log::error('Reset password error: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Send OTP email (private method)
     */
    private function sendOtpMail($recipientEmail, $otp, $userName = 'User')
    {
        $systemSenderEmail = config('mail.from.address');
        $systemSenderName  = config('mail.from.name', 'Grand Hotel');

        $htmlContent = '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="utf-8">
            <title>Kode OTP Reset Password</title>
            <style>
                body { font-family: Arial, sans-serif; background-color: #f5f5f5; margin: 0; padding: 20px; }
                .container { max-width: 500px; margin: 0 auto; background: white; border-radius: 8px; padding: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
                .header { text-align: center; border-bottom: 2px solid #d4a364; padding-bottom: 20px; margin-bottom: 20px; }
                .logo { font-size: 24px; font-weight: bold; color: #1a0a0a; }
                .logo span { color: #d4a364; }
                .otp-code { font-size: 36px; font-weight: bold; text-align: center; color: #d4a364; letter-spacing: 10px; margin: 30px 0; padding: 15px; background: #f9f5f0; border-radius: 8px; }
                .message { color: #333; line-height: 1.6; margin-bottom: 20px; }
                .footer { text-align: center; font-size: 12px; color: #999; margin-top: 30px; padding-top: 20px; border-top: 1px solid #eee; }
                .warning { color: #e67e22; font-size: 12px; margin-top: 15px; }
                .info-box { background: #f0f7ff; border-left: 4px solid #d4a364; padding: 15px; margin: 20px 0; border-radius: 8px; }
                .info-box p { margin: 5px 0; font-size: 13px; }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <div class="logo">Grand <span>Hotel</span></div>
                    <p style="color: #666; margin-top: 5px;">Reset Password</p>
                </div>
                <div class="message">
                    <p>Halo ' . htmlspecialchars($userName, ENT_QUOTES, 'UTF-8') . ',</p>
                    <p>Kami menerima permintaan untuk mereset password akun Grand Hotel Anda. Gunakan kode OTP di bawah ini:</p>
                </div>
                <div class="otp-code">' . $otp . '</div>
                <div class="info-box">
                    <p>⏰ <strong>Masa berlaku:</strong> 5 menit</p>
                    <p>📧 <strong>Dikirim dari:</strong> ' . $systemSenderEmail . '</p>
                    <p>🔒 <strong>Untuk keamanan akun:</strong> Jangan bagikan kode ini kepada siapapun</p>
                </div>
                <div class="message">
                    <p>Jika Anda tidak merasa melakukan permintaan ini, abaikan email ini. Password Anda tidak akan berubah.</p>
                </div>
                <div class="warning">
                    <strong>⚠️ PERHATIAN!</strong><br>
                    Mohon tidak membalas email ini karena email ini hanya untuk mengirim notifikasi.
                </div>
                <div class="footer">
                    <p>&copy; ' . date('Y') . ' Grand Hotel. All rights reserved.</p>
                    <p>Email ini dikirim secara otomatis, mohon tidak membalas email ini.</p>
                </div>
            </div>
        </body>
        </html>
        ';

        Mail::send([], [], function ($message) use ($recipientEmail, $htmlContent, $systemSenderEmail, $systemSenderName) {
            $message->to($recipientEmail)
                    ->subject('[Grand Hotel] Kode OTP Reset Password')
                    ->from($systemSenderEmail, $systemSenderName)
                    ->html($htmlContent);
        });

        Log::info('OTP email sent FROM: ' . $systemSenderEmail . ' TO: ' . $recipientEmail);
    }
}