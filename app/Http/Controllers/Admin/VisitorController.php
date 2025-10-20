<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Visitor;

class VisitorController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    public function index()
    {
        $visitors = Visitor::latest()->paginate(20);
        return view('admin.visitors.index', compact('visitors'));
    }

    public function show(Visitor $visitor)
    {
        if (!$visitor->is_read) {
            $visitor->markAsRead();
        }

        return view('admin.visitors.show', compact('visitor'));
    }

    public function destroy(Visitor $visitor)
    {
        $visitor->delete();

        return redirect()->route('admin.visitors.index')
            ->with('success', 'تم حذف الرسالة بنجاح');
    }

    public function markAsRead(Visitor $visitor)
    {
        $visitor->markAsRead();

        return redirect()->back()->with('success', 'تم وضع علامة مقروء على الرسالة');
    }
}
