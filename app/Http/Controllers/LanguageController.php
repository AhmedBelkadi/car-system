<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class LanguageController extends Controller
{
    public function switch($locale)
    {
        if (!in_array($locale, ['en', 'fr'])) {
            abort(400);
        }

        Session::put('locale', $locale);
        App::setLocale($locale);
        Session::save(); // <-- ✅ Force write to DB


        return redirect()->back();
    }
    public function test()  
    {
        $locale = Session::get('locale');
     
        return response()->json([
            'locale' => $locale,
            'current_locale' => App::currentLocale(),
            'session_locale' => Session::get('locale'),
            'app_locale_from_config' => config('app.locale'),
            'message' => trans('messages.welcome'),
        ]);

    }
}
