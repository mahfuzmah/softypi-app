<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\File;

class Unit extends Model
{
    public static $unit;

    public static function newUnit($request)
    {
        self::$unit                 = new Unit();
        self::$unit->name           = $request->name;
        self::$unit->description    = $request->description;
        self::$unit->status         = $request->status;
        self::$unit->save();
    }

    public static function updateunit($request)
    {
        self::$unit = Unit::find($request->id);

        self::$unit->name           = $request->name;
        self::$unit->description    = $request->description;
        self::$unit->status         = $request->status;
        self::$unit->save();
    }

    public static function deleteUnit($id)
    {
        self::$unit = Unit::find($id);
        self::$unit->delete();
    }
}
