<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Setting;

class Controller extends \Illuminate\Routing\Controller
{
    public function __construct()
    {
        // Bagikan variabel global untuk view settings
        $settings = Setting::pluck('value', 'key')->all();
        view()->share('site_name', $settings['tourist_spot_name'] ?? 'Tiket Wisata');
        view()->share('site_desc', $settings['tourist_spot_description'] ?? '');
        view()->share('site_address', $settings['tourist_spot_address'] ?? '');
        view()->share('site_phone', $settings['tourist_spot_phone'] ?? '');
        view()->share('site_whatsapp', $settings['tourist_spot_whatsapp'] ?? '');
        view()->share('site_email', $settings['tourist_spot_email'] ?? '');
        view()->share('site_hours', $settings['tourist_spot_hours'] ?? '');
    }
}
