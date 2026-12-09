<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Message;
use App\Models\Notice;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminModuleController extends Controller
{
    public function logs(): View { return view('admin.logs', ['logs' => ActivityLog::latest()->with('user')->paginate(30)]); }
    public function messages(): View { return view('admin.messages', ['messages' => Message::latest()->paginate(30)]); }
    public function notices(): View { return view('admin.notices', ['notices' => Notice::latest('published_at')->get()]); }
    public function storeNotice(Request $request): RedirectResponse
    {
        $data = $request->validate(['type' => 'required|in:notice,event', 'title' => 'required|string|max:255', 'description' => 'required|string', 'event_at' => 'nullable|date']);
        Notice::create($data + ['publisher_id' => auth()->id(), 'publisher_role' => auth()->user()->role, 'publisher_name' => auth()->user()->name, 'published_at' => now()]);
        ActivityLog::create(['user_id' => auth()->id(), 'action' => 'published_notice', 'subject_type' => Notice::class, 'new_values' => $data, 'ip_address' => $request->ip()]);
        return back()->with('success', 'Notice published successfully.');
    }
}
