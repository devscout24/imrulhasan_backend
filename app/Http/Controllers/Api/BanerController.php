<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class BanerController extends Controller
{
    use ApiResponse;
    public function getBanerPages($banner_type){
        try{

            $data=Banner::where('banner_type',$banner_type)->first();



            $data=[
                'image'=>asset($data->image),
                 'title'=>$data->title,
                 'short_description'=>$data->short_description,
                 'banner_type'=>$data->banner_type
            ];

            return $this->success($data, 'Baner pages fetched successfully');
        }
        catch(\Exception $e){
            return $this->error([], $e->getMessage());
        }
    }
}
