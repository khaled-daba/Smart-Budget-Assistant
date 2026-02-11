<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',         // عنوان المصروف (اختياري إذا كنت تستخدم اسم الفئة فقط)
        'amount',        // المبلغ
        'notes',         // ملاحظات
        'date',          // تاريخ المصروف
        'user_id',       // صاحب المصروف
        'category_id',   // الفئة المرتبطة
    ];
    protected $casts = [
        'date' => 'date',
    ];

    /**
     * العلاقة مع الفئة (الصنف)
     */
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    /**
     * العلاقة مع المستخدم (اختياري)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
