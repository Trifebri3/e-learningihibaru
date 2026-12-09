<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // super_admin, admin_program, student
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Helper cek role untuk middleware/blade
    public function isSuperAdmin() { return $this->role === 'super_admin'; }
    public function isAdminProgram() { return $this->role === 'admin_program'; }

    public function getAvatarAttribute($value)
    {
        return $value ?: (session('user')['avatar'] ?? null);
    }


    // Tambahkan di dalam class User

    /**
     * Relasi ke tabel delegasi program
     */
    public function delegatedPrograms()
    {
        return $this->hasMany(AdminProgramAccess::class, 'user_id');
    }

    /**
     * Mengambil array berisi ID program yang berhak dikelola admin ini.
     * Jika dia Super Admin, kembalikan 'all' atau null (bisa akses semua).
     */
    public function getManageableProgramIds()
    {
        if ($this->isSuperAdmin()) {
            return '*'; // Bintang berarti akses tanpa batas
        }

        // Ambil hanya list program_id-nya saja (contoh return: [4, 5, 8])
        return $this->delegatedPrograms()->pluck('program_id')->toArray();
    }
}
