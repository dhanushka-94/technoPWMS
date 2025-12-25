<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PersonalInformation;
use App\Models\ActivityLog;

class PersonalInformationController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        // Check trial status
        if ($user->isFreePlan() && $user->isTrialExpired()) {
            return redirect()->route('dashboard')
                ->with('error', 'Your trial has expired. Please upgrade to continue.');
        }
        
        $personalInfo = $user->personalInformation()
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        $types = ['identity', 'payment', 'address', 'contact', 'other'];
        
        return view('personal-info.index', compact('personalInfo', 'types'));
    }
    
    public function create()
    {
        $user = auth()->user();
        
        // Check subscription limits
        $currentCount = $user->personalInformation()->count();
        $limit = $user->getPersonalInfoLimit();
        
        if ($currentCount >= $limit) {
            return redirect()->route('personal-info.index')
                ->with('error', "You've reached your personal information limit of {$limit}. Please upgrade to add more.");
        }
        
        $types = ['identity', 'payment', 'address', 'contact', 'other'];
        return view('personal-info.create', compact('types'));
    }
    
    public function store(Request $request)
    {
        $user = auth()->user();
        
        // Check subscription limits
        $currentCount = $user->personalInformation()->count();
        $limit = $user->getPersonalInfoLimit();
        
        if ($currentCount >= $limit) {
            return redirect()->route('personal-info.index')
                ->with('error', "You've reached your personal information limit of {$limit}. Please upgrade to add more.");
        }
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:identity,payment,address,contact,other',
            'data' => 'nullable|array',
            'notes' => 'nullable|string',
        ]);
        
        // Remove empty fields from data array
        $data = array_filter($validated['data'] ?? [], function($value) {
            return !is_null($value) && $value !== '';
        });
        
        $personalInfo = $user->personalInformation()->create([
            'title' => $validated['title'],
            'type' => $validated['type'],
            'encrypted_data' => $data,
            'notes' => $validated['notes'] ?? null,
        ]);
        
        ActivityLog::log(
            'personal_info_created',
            'PersonalInformation',
            $personalInfo->id,
            "Created personal information: {$personalInfo->title}",
            ['personal_info_id' => $personalInfo->id],
            $user
        );
        
        return redirect()->route('personal-info.index')
            ->with('success', 'Personal information saved successfully!');
    }
    
    public function show(PersonalInformation $personalInfo)
    {
        $this->authorize('view', $personalInfo);
        
        return view('personal-info.show', compact('personalInfo'));
    }
    
    public function edit(PersonalInformation $personalInfo)
    {
        $this->authorize('update', $personalInfo);
        
        $types = ['identity', 'payment', 'address', 'contact', 'other'];
        return view('personal-info.edit', compact('personalInfo', 'types'));
    }
    
    public function update(Request $request, PersonalInformation $personalInfo)
    {
        $this->authorize('update', $personalInfo);
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:identity,payment,address,contact,other',
            'data' => 'nullable|array',
            'notes' => 'nullable|string',
        ]);
        
        // Remove empty fields from data array
        $data = array_filter($validated['data'] ?? [], function($value) {
            return !is_null($value) && $value !== '';
        });
        
        $personalInfo->update([
            'title' => $validated['title'],
            'type' => $validated['type'],
            'encrypted_data' => $data,
            'notes' => $validated['notes'] ?? null,
        ]);
        
        ActivityLog::log(
            'personal_info_updated',
            'PersonalInformation',
            $personalInfo->id,
            "Updated personal information: {$personalInfo->title}",
            ['personal_info_id' => $personalInfo->id],
            auth()->user()
        );
        
        return redirect()->route('personal-info.index')
            ->with('success', 'Personal information updated successfully!');
    }
    
    public function destroy(PersonalInformation $personalInfo)
    {
        $this->authorize('delete', $personalInfo);
        
        $title = $personalInfo->title;
        $personalInfo->delete();
        
        ActivityLog::log(
            'personal_info_deleted',
            'PersonalInformation',
            null,
            "Deleted personal information: {$title}",
            null,
            auth()->user()
        );
        
        return redirect()->route('personal-info.index')
            ->with('success', 'Personal information deleted successfully!');
    }
}
