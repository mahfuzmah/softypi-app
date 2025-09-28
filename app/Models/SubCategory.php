<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\File;

class SubCategory extends Model
{
    public static $subCategory, $image, $imageName, $directory, $imageUrl;

    public static function getImageUrl($request)
    {
        self::$image      = $request->file('image');
        self::$imageName  = time().'_'.self::$image->getClientOriginalName();
        self::$directory  = 'upload/sub-category-image/';
        self::$image->move(public_path(self::$directory), self::$imageName);

        return self::$directory . self::$imageName;
    }

    public static function newSubCategory($request)
    {
        self::saveBasicInfo(new SubCategory(), $request, self::getImageUrl($request));
    }

    public static function updateSubCategory($request)
    {
        self::$subCategory = SubCategory::find($request->id);

        if ($request->file('image')) {
            if (File::exists(public_path(self::$subCategory->image)))
            {
                File::delete(public_path(self::$subCategory->image));
            }
            self::$imageUrl = self::getImageUrl($request);
        } else {
            self::$imageUrl = self::$subCategory->image;
        }

        self::saveBasicInfo(self::$subCategory, $request, self::$imageUrl);
    }

    public static function deleteSubCategory($id)
    {
        self::$subCategory = SubCategory::find($id);

        if (self::$subCategory) {
            if (File::exists(public_path(self::$subCategory->image))) {
                File::delete(public_path(self::$subCategory->image));
            }
            self::$subCategory->delete();
        }
    }

    private static function saveBasicInfo($subCategory, $request, $imageUrl)
    {
        $subCategory->category_id     = $request->category_id;
        $subCategory->name           = $request->name;
        $subCategory->description    = $request->description;
        $subCategory->image          = $imageUrl;
        $subCategory->status         = $request->status;
        $subCategory->save();
    }

    public function category(){
        return $this->belongsTo(Category::class);
    }
}
