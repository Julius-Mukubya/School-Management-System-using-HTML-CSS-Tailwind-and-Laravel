<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Role Model
 * 
 * This model represents user roles in the system (e.g., admin, teacher, student).
 * Roles are used for authorization and determining user permissions.
 * 
 * @property int $id Primary key
 * @property string $role_name Unique name of the role
 * @property string $description Optional description of the role
 * @property \Carbon\Carbon $created_at Timestamp of creation
 * @property \Carbon\Carbon $updated_at Timestamp of last update
 * 
 * @method static Role create(array $data) Create a new role
 * @method static Role find(int $id) Find a role by ID
 * 
 * @package App\Models
 */
class Role extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = ['role_name', 'description'];

    /**
     * Get the users that are assigned this role
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function users()
    {
        return $this->belongsToMany(User::class, 'user_roles');
    }

    /**
     * Get the permissions associated with this role
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'role_permissions');
    }
}
