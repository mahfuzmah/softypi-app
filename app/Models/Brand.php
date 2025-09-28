<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\File;

class Brand extends Model
{
    public static $brand, $image, $imageName, $directory, $imageUrl;

    public static function getImageUrl($request)
    {
        self::$image      = $request->file('image');
        self::$imageName  = time().'_'.self::$image->getClientOriginalName();
        self::$directory  = 'upload/brand-image/';
        self::$image->move(public_path(self::$directory), self::$imageName);

        return self::$directory . self::$imageName;
    }
    public static function newBrand($request)
    {
        self::$brand                 = new Brand();
        self::$brand->name           = $request->name;
        self::$brand->description    = $request->description;
        self::$brand->image          = self::getImageUrl($request);
        self::$brand->status         = $request->status;
        self::$brand->save();
    }

    public static function updateBrand($request)
    {
        self::$brand = Brand::find($request->id);

        if ($request->file('image')) {
            if (File::exists(public_path(self::$brand->image))) {
                File::delete(public_path(self::$brand->image));
            }
            self::$imageUrl = self::getImageUrl($request);
        } else {
            self::$imageUrl = self::$brand->image;
        }

        self::$brand->name           = $request->name;
        self::$brand->description    = $request->description;
        self::$brand->image          = self::$imageUrl;
        self::$brand->status         = $request->status;
        self::$brand->save();
    }

    public static function deleteBrand($id)
    {
        self::$brand = Brand::find($id);

        if (self::$brand) {
            if (File::exists(public_path(self::$brand->image))) {
                File::delete(public_path(self::$brand->image));
            }
            self::$brand->delete();
        }
    }
}
