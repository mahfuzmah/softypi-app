<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\File;

class Category extends Model
{
    public static $category, $image, $imageName, $directory, $imageUrl;

    public static function getImageUrl($request)
    {
        self::$image      = $request->file('image');
        self::$imageName  = time().'_'.self::$image->getClientOriginalName();
        self::$directory  = 'upload/category-image/';
        self::$image->move(public_path(self::$directory), self::$imageName);

        return self::$directory . self::$imageName;
    }

    public static function newCategory($request)
    {
        self::saveBasicInfo(new Category(), $request, self::getImageUrl($request));
    }

    public static function updateCategory($request)
    {
        self::$category = Category::find($request->id);

        if ($request->file('image')) {
            if (File::exists(public_path(self::$category->image)))
            {
                File::delete(public_path(self::$category->image));
            }
            self::$imageUrl = self::getImageUrl($request);
        } else {
            self::$imageUrl = self::$category->image;
        }

        self::saveBasicInfo(self::$category, $request, self::$imageUrl);
    }

    public static function deleteCategory($id)
    {
        self::$category = Category::find($id);

        if (self::$category) {
            if (File::exists(public_path(self::$category->image))) {
                File::delete(public_path(self::$category->image));
            }
            self::$category->delete();
        }
    }

    private static function saveBasicInfo($category, $request, $imageUrl)
    {
        $category->name           = $request->name;
        $category->description    = $request->description;
        $category->image          = $imageUrl;
        $category->status         = $request->status;
        $category->save();
    }
}

