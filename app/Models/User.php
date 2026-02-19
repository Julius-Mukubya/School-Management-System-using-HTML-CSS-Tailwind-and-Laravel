<?php

namespace App\Models;

use App\Models\Role;
use App\Models\Student;
use App\Models\Teacher;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

/**
 * User Model
 * 
 * This model represents a user in the system and handles authentication.
 * Users can be students, teachers, administrators, or other staff members.
 * 
 * @property int $id Primary key
 * @property string $username Unique username for login
 * @property string $email User's email address
 * @property string $password Hashed password
 * @property string $status User account status (active/inactive/suspended)
 * @property string $remember_token Token for "remember me" functionality
 * @property \Carbon\Carbon $created_at Timestamp of creation
 * @property \Carbon\Carbon $updated_at Timestamp of last update
 * 
 * @method static User create(array $data) Create a new user
 * @method static User find(int $id) Find a user by ID
 * 
 * @package App\Models
 */
class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'username',
        'email',
        'password',
        'status',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Get the roles associated with the user
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function roles()
    {
        return $this->belongsToMany(Role::class, 'user_roles');
    }

    /**
     * Get the associated student record if the user is a student
     * 
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function student()
    {
        return $this->hasOne(Student::class);
    }

    /**
     * Get the associated teacher record if the user is a teacher
     * 
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function teacher()
    {
        return $this->hasOne(Teacher::class);
    }

    public function hasRole($roleName)
    {
        return $this->roles()->where('role_name', $roleName)->exists();
    }

    /**
     * Check if user has any of the given roles
     */
    public function hasAnyRole($roles)
    {
        if (is_string($roles)) {
            $roles = [$roles];
        }
        return $this->roles()->whereIn('role_name', $roles)->exists();
    }

    /**
     * Check if user has a specific permission
     * Super Admin always has all permissions
     */
    public function hasPermission($permissionName)
    {
        // Super Admin has all permissions
        if ($this->hasRole('Super Admin')) {
            return true;
        }

        return $this->roles()->whereHas('permissions', function($query) use ($permissionName) {
            $query->where('permission_name', $permissionName);
        })->exists();
    }

    /**
     * Get all user permissions
     */
    public function getAllPermissions()
    {
        return $this->roles()
            ->with('permissions')
            ->get()
            ->pluck('permissions')
            ->flatten()
            ->unique('id');
    }

    /**
     * Check if user is Super Admin
     */
    public function isSuperAdmin()
    {
        return $this->hasRole('Super Admin');
    }

    /**
     * Check if user is Admin or Super Admin
     */
    public function isAdmin()
    {
        return $this->hasAnyRole(['Admin', 'Super Admin']);
    }

}
