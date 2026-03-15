<?php

namespace App\Http\Controllers;

use App\Models\ContactInfo;
use App\Models\Branch;

class ContactPageController extends Controller
{
    public function show()
    {
        // إعدادات بيانات التواصل العامة (الهيدر، الخريطة، الخ..)
        $contact = ContactInfo::current();

        // فروع الشركة + أرقام تواصل + فريق العمل لكل فرع
        $branches = Branch::with(['contacts', 'teamMembers'])
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('frontend.contact', compact('contact', 'branches'));
    }
}
