<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Sanctum\HasApiTokens;
use App\Notifications\Auth\VerifyEmail;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Traits\HasRoles;

//class User extends Authenticatable
class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens;
    use HasFactory;
    use HasProfilePhoto;
    use Notifiable;
    use TwoFactorAuthenticatable;
    use HasRoles;
    use SoftDeletes;

    protected $guard_name = 'sanctum';

    protected $with = ["roles", "permissions"];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'firstname', 'fathername', 'mothername', 'email', 'password', 'docu_tipo_id', 'ndoc', 'google_id'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array
     */
    protected $appends = [
        'is_postulante',
        'full_name',
        'is_operador',
        'is_admin',
        'allPermissions'
    ];

    public function getAllPermissionsAttribute()
    {
        return $this->getAllPermissions();
    }

    /** .......
     * Send the email verification notification.
     *
     * @return void
     */
    public function sendEmailVerificationNotification()
    {
        try {
            $this->notify(new VerifyEmail);
        } catch (\Swift_TransportException $exception) {
            Log::info('No se pudo enviar email de verificacion...' . $exception->getMessage());
            return redirect()->route('/')->with('error', '😟 Could not send the email: ' . $exception->getMessage() . ' ❌')->send();
        }
    }



    /**
     * Determine if the user is a postulante.
     *
     * @return bool
     */
    public function getIsPostulanteAttribute()
    {
        return $this->postulante != null;
    }

    public function getIsOperadorAttribute()
    {
        return $this->operador != null;
    }

    public function getIsAdminAttribute()
    {
        return $this->operador && $this->operador->is_admin;
    }

    /**
     * Get the user's full name.
     *
     * @return string
     */
    public function getFullNameAttribute()
    {
        return "{$this->firstname} {$this->fathername} {$this->mothername}";
    }

    public function postulante()
    {
        return $this->hasOne(Postulante::class);
    }

    public function docuTipo()
    {
        return $this->belongsTo(DocuTipo::class);
    }

    public function operador()
    {
        return $this->hasOne(Operador::class, 'id');
    }

}
