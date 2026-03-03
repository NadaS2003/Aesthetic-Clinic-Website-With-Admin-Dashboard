<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    // اسم الجدول إذا لم يكن مطابق لاسم الـ Model بصيغة الجمع
    protected $table = 'settings';

    // الحقول القابلة للتعبئة
    protected $fillable = [
        'key',
        'value',
    ];

    // منع Laravel من توقع أعمدة timestamps إذا لم تكن موجودة
    public $timestamps = false;
}
