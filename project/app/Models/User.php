<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{

    protected $fillable = [ 'name',
                            'city',
                            'state',
                            'address',
                            'phone',
                            'date',
                            'email',
                            'password',
                            'photo',
                            'country',
                            'mkad',
                            'affilate_code',
                            'verification_link',
                            'shop_name',
                            'owner_name',
                            'shop_number',
                            'shop_phone',
                            'shop_address',
                            'reg_number',
                            'shop_message',
                            'is_vendor',
                            'shop_details',
                            'shop_image',
                            'shipping_cost',
                            'date',
                            'mail_sent',
                            'email_verified',
                            'email_token',
                            'reward',
                            'confectionery_name_full',
                            'confectionery_name_abbreviated',
                            'ogrn',
                            'inn',
                            'kpp',
                            'okved',
                            'date_of_state_registration',
                            'legal_address',
                            'actual_address',
                            'authorized_capital',
                            'founders',
                            'date_of_filling_employees_count',
                            'confectionery_specialization',
                            'postal_code',
                            'start_time',
                            'end_time',
                            'work_deys',
                            'phone_code',
                            'phone_verifi',
                            'bank_name',
                            'bank_account',
                            'correspondent_account',
                            'bank_bik',
                            'shareholders',
                            'auth_person_fullname',
                            'auth_person_fullname_rod',
                            'auth_person_doc',
                            'auth_person_doc_rod',
                            'cancel_time'
                        ];

    protected $hidden = [
        'password', 'remember_token'
    ];

    public function IsVendor(){
        if ($this->is_vendor == 2) {
           return true;
        }
        return false;
    }

    public function orders()
    {
        return $this->hasMany('App\Models\Order');
    }

    public function comments()
    {
        return $this->hasMany('App\Models\Comment');
    }

    public function replies()
    {
        return $this->hasMany('App\Models\Reply');
    }

    public function ratings()
    {
        return $this->hasMany('App\Models\Rating');
    }

    public function wishlists()
    {
        return $this->hasMany('App\Models\Wishlist');
    }

    public function socialProviders()
    {
        return $this->hasMany('App\Models\SocialProvider');
    }

    public function withdraws()
    {
        return $this->hasMany('App\Models\Withdraw');
    }

    public function conversations()
    {
        return $this->hasMany('App\Models\AdminUserConversation');
    }

    public function notifications()
    {
        return $this->hasMany('App\Models\Notification');
    }

    public function deposits()
    {
        return $this->hasMany('App\Models\Deposit','user_id');
    }

    public function transactions()
    {
        return $this->hasMany('App\Models\Transaction','user_id');
    }

    // Multi Vendor

    public function products()
    {
        return $this->hasMany('App\Models\Product');
    }

    public function services()
    {
        return $this->hasMany('App\Models\Service');
    }

    public function senders()
    {
        return $this->hasMany('App\Models\Conversation','sent_user');
    }

    public function recievers()
    {
        return $this->hasMany('App\Models\Conversation','recieved_user');
    }

    public function notivications()
    {
        return $this->hasMany('App\Models\UserNotification','user_id');
    }

    public function subscribes()
    {
        return $this->hasMany('App\Models\UserSubscription');
    }

    public function favorites()
    {
        return $this->hasMany('App\Models\FavoriteSeller');
    }

    public function vendororders()
    {
        return $this->hasMany('App\Models\VendorOrder','user_id');
    }

    public function shippings()
    {
        return $this->hasMany('App\Models\Shipping','user_id');
    }

    public function packages()
    {
        return $this->hasMany('App\Models\Package','user_id');
    }

    public function reports()
    {
        return $this->hasMany('App\Models\Report','user_id');
    }

    public function verifies()
    {
        return $this->hasMany('App\Models\Verification','user_id');
    }

    public function sociallinks()
    {
        return $this->hasMany('App\Models\SocialLink','user_id');
    }

    public function wishlistCount()
    {
        return \App\Models\Wishlist::where('user_id','=',$this->id)->with(['product'])->whereHas('product', function($query) {
                    $query->where('status', '=', 1);
                 })->count();
    }

    public function checkVerification()
    {
        return count($this->verifies) > 0 ?
        (empty($this->verifies()->where('admin_warning','=','0')->latest('id')->first()->status) ? false : ($this->verifies()->latest('id')->first()->status == 'Pending' ? true : false)) : false;
    }

    public function checkStatus()
    {
        return count($this->verifies) > 0 ? ($this->verifies()->latest('id')->first()->status == 'Verified' ? true : false) :false;
    }

    public function checkWarning()
    {
        return count($this->verifies) > 0 ? ( empty( $this->verifies()->where('admin_warning','=','1')->latest('id')->first() ) ? false : (empty($this->verifies()->where('admin_warning','=','1')->latest('id')->first()->status) ? true : false) ) : false;
    }

    public function displayWarning()
    {
        return $this->verifies()->where('admin_warning','=','1')->latest('id')->first()->warning_reason;
    }
    public function all_address()
    {
        return $this->hasMany('App\Models\Customeraddresses', 'user_id');
    }

    protected function setShareholdersAttribute($value)
    {
        $this->attributes['shareholders'] = json_encode($value, JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE);
    }

    public function getShareholdersAttribute($value)
    {
        return json_decode($value, true);
    }

    public function documents()
    {
        return $this->hasMany('App\Models\VendorDocument', 'vendor_id');
    }

}
