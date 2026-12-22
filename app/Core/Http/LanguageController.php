<?php
namespace App\Core\Http;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LanguageController extends Controller
{
    public function setLanguage(Request $request)
    {
        $request->validate([
            'language' => 'required'
        ]);


        session(['language' => $request->language]);

        return back();
    }

}
