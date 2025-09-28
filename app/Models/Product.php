<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\File;

class Product extends Model
{
    public static $product, $image, $imageName, $directory, $imageUrl;

    public static function getImageUrl($request)
    {
        self::$image      = $request->file('image');
        self::$imageName  = time().'_'.self::$image->getClientOriginalName();
        self::$directory  = 'upload/product-images/';
        self::$image->move(public_path(self::$directory), self::$imageName);

        return self::$directory . self::$imageName;
    }

    public static function newProduct($request)
    {
        self::saveBasicInfo(new Product(), $request, self::getImageUrl($request));
    }

    public static function updateProduct($request)
    {
        self::$product = Product::find($request->id);

        if ($request->file('image')) {
            if (File::exists(public_path(self::$product->image)))
            {
                File::delete(public_path(self::$product->image));
            }
            self::$imageUrl = self::getImageUrl($request);
        } else {
            self::$imageUrl = self::$product->image;
        }

        self::saveBasicInfo(self::$product, $request, self::$imageUrl);
    }

    public static function deleteProduct($id)
    {
        self::$product = Product::find($id);

        if (self::$product) {
            if (File::exists(public_path(self::$product->image))) {
                File::delete(public_path(self::$product->image));
            }
            self::$product->delete();
        }
    }

    private static function saveBasicInfo($product, $request, $imageUrl)
    {
        $product->category_id           = $request->category_id;
        $product->sub_category_id       = $request->sub_category_id;
        $product->brand_id              = $request->brand_id;
        $product->unit_id               = $request->unit_id;
        $product->name                  = $request->name;
        $product->code                  = $request->code;
        $product->stock_amount          = $request->stock_amount;
        $product->short_description     = $request->short_description;
        $product->long_description      = $request->long_description;
        $product->image                 = $imageUrl;
        $product->regular_price         = $request->regular_price;
        $product->selling_price         = $request->selling_price;
        $product->meta_title            = $request->meta_title;
        $product->meta_description      = $request->meta_description;
        $product->status                = $request->status;
        $product->save();
    }
}

