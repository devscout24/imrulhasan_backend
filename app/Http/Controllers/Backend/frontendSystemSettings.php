<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\SystemSettings;
use Illuminate\Http\Request;

class frontendSystemSettings extends Controller
{
    public function index()
    {
        
        $system=SystemSettings::first();
        return view('backend.layouts.settings.system.index',compact('system'));
    }

    public function systemUpdate(Request $request)
    {

        
        $system=SystemSettings::first();
        if($system==null){
            $system=new SystemSettings();
        }
        $system->web_site_title=$request->web_site_title;
        $system->address=$request->address;
        $system->phone=$request->phone;
        $system->email=$request->email;
        $system->facebook=$request->facebook;
        $system->twitter=$request->twitter;
        $system->instagram=$request->instagram;
        $system->linkedin=$request->linkedin;
        
        if($request->hasFile('logo')){
            if($system->logo && file_exists(public_path($system->logo))){
                unlink(public_path($system->logo));
            }
            $file = $request->file('logo');
            $extension = $file->Extension();
            $file_name = time() . '.' . $extension;
            $path = 'uploads/logo/';
            $file->move($path, $file_name);
            $system->logo = $path.$file_name;
        }
        $system->save();
        return redirect()->back();
    }
}
