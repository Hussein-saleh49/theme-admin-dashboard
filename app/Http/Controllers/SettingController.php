<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Http\Requests\StoreSettingRequest;
use App\Http\Requests\UpdateSettingRequest;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    private const DIR = "admin.settings.";
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $setting = setting::findorfail("1");
        return view(self::DIR . "index", get_defined_vars());
    }

  

  

 
    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatesettingRequest $request, setting $setting)
    {
        //
        $data = $request->validated();
        $setting->update($data);
        return redirect()->route(self::DIR . "index")->with("status", __("keywords.updated_successfully"));
    }

  

}
