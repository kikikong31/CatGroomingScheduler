<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pet extends Model
{
    use HasFactory;

    // ✅ 这里的 $fillable 必须在 class 的大括号内部
    protected $fillable = [
        'user_id',
        'name',
        'type',   // 我们用这个字段来存“猫咪品种”
        'age',
        'image',  // 允许存图片路径
        'breed',  // 保留这个以防万一
        'notes',  // 保留这个
    ];

}
