<?php
/**
 * Model Pengguna.
 */
class User extends Model
{
    protected $table = 'users';
    protected $fillable = ['username', 'password', 'nama', 'role', 'status'];
    protected $searchable = ['username', 'nama', 'role'];

    public function findByUsername($username)
    {
        return $this->findWhere(['username' => $username]);
    }

    public function verifyPassword($password, $hash)
    {
        return password_verify($password, $hash);
    }

    public function login($username, $password)
    {
        $user = $this->findByUsername($username);

        if (!$user || $user['status'] !== 'Aktif') {
            return false;
        }

        if (!$this->verifyPassword($password, $user['password'])) {
            return false;
        }

        $_SESSION['user'] = [
            'id'       => $user['id'],
            'username' => $user['username'],
            'nama'     => $user['nama'],
            'role'     => $user['role'],
        ];

        $this->update($user['id'], ['last_login' => date('Y-m-d H:i:s')]);

        return $user;
    }

    public function logout()
    {
        session_unset();
        session_destroy();
    }
}
