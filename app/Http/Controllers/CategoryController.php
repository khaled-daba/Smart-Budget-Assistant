<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    // عرض صفحة التصنيفات
    public function category()
    {
        $categories = Category::where('user_id', auth()->id())->get();
        return view('Category.category', compact('categories'));
    }

    // حفظ تصنيف جديد
public function categorypost(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:50'
    ]);

    // تحقق إذا التصنيف موجود مسبقًا لنفس المستخدم
    $exists = Category::where('name', $request->name)
                        ->where('user_id', auth()->id())
                        ->exists();

    if ($exists) {
        return redirect()->route('categories.category')
            ->with('error', 'هذا التصنيف موجود مسبقًا.');
    }

    Category::create([
        'name' => $request->name,
        'user_id' => auth()->id()
    ]);

    return redirect()->route('categories.category')
            ->with('success', 'تمت إضافة التصنيف بنجاح.');
}
    // حذف تصنيف
    public function DeleteCategory($id)
    {
        $category = Category::where('id', $id)->where('user_id', auth()->id())->firstOrFail();
        $category->delete();

        return redirect()->route('categories.category');
    }
}
