<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class ComplaintController extends Controller
{
    public function store(Request $request)
    {
        // التحقق من صحة البيانات
        $validated = $request->validate([
            'complaint_type' => 'required|string|max:255',
            'urgency_level' => 'required|string|max:255',
            'incident_date' => 'nullable|date',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'involved_parties' => 'nullable|string',
            'reveal_identity' => 'boolean', // للتأكد من وجود الحقل
            'submitter_name' => 'nullable|required_if:reveal_identity,true|string|max:255',
      
        ]);

        // إنشاء شكوى جديدة
        Complaint::create([
            'complaint_type' => $validated['complaint_type'],
            'urgency_level' => $validated['urgency_level'],
            'incident_date' => $validated['incident_date'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'involved_parties' => $validated['involved_parties'],
            'submitter_name' => $validated['reveal_identity'] ? $validated['submitter_name'] : null,

        ]);

        // إعادة التوجيه للصفحة السابقة مع رسالة نجاح
        return Redirect::back()->with('success', 'تم إرسال بلاغك بنجاح. شكراً لك على مساهمتك.');
    }
}