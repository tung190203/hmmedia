<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Member extends Authenticatable
{
    use Notifiable;

    const STATE_INACTIVE = 0;
    const STATE_ACTIVE = 1;

    const FOLDER_AVATAR = 'uploads/members/avatars';

    const STATE_ARRAY = [
        self::STATE_INACTIVE => 'Chưa active',
        self::STATE_ACTIVE => 'Đã active'
    ];

    protected $guarded = 'member';

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'birth_day' => 'datetime',
    ];

    public static function checkExistEmail($email)
    {
        $count = Member::where('email', $email)->count();
        if ($count > 0) {
            return true;
        }
        return false;
    }

    public function getAvatar()
    {
        if (strpos($this->avatar, 'http') === 0) {
            return $this->avatar;
        }
        return $this->avatar ? self::FOLDER_AVATAR . '/' . $this->avatar : '';
    }

    public static function makeOptionColumnButton()
    {
        return [
            'edit' => [
                'route' => 'admin_member_edit',
            ],
            'delete' => [
                'route' => 'admin_member_delete',
            ]
        ];
    }
}
