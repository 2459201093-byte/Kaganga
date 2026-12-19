<?php

namespace App\Controllers;

use App\Models\PenggunaModel;

class Auth extends BaseApi
{
    public function register()
    {
        $in    = $this->request->getJSON(true) ?? [];
        $nama  = trim($in['nama'] ?? '');
        $email = strtolower(trim($in['email'] ?? ''));
        $pw    = $in['password'] ?? '';

        if ($nama === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pw) < 6) {
            return $this->gagal('Data tidak valid. Kata sandi minimal 6 karakter.');
        }

        $model = new PenggunaModel();
        if ($model->where('email', $email)->first()) {
            return $this->gagal('Email sudah terdaftar.', 409);
        }

        $token = bin2hex(random_bytes(32));
        $id    = $model->insert([
            'nama'     => $nama,
            'email'    => $email,
            'password' => password_hash($pw, PASSWORD_DEFAULT),
            'role'     => 'pengguna',
            'token'    => $token,
        ]);

        return $this->ok(['id_pengguna' => (int) $id, 'nama' => $nama, 'token' => $token], 201);
    }

    public function login()
    {
        $in    = $this->request->getJSON(true) ?? [];
        $email = strtolower(trim($in['email'] ?? ''));
        $pw    = $in['password'] ?? '';

        $model = new PenggunaModel();
        $user  = $model->where('email', $email)->first();

        if (! $user || ! password_verify($pw, $user['password'])) {
            return $this->gagal('Email atau kata sandi salah.', 401);
        }

        $token = bin2hex(random_bytes(32));
        $model->update($user['id_pengguna'], ['token' => $token]);

        return $this->ok([
            'id_pengguna' => (int) $user['id_pengguna'],
            'nama'        => $user['nama'],
            'token'       => $token,
        ]);
    }
}
