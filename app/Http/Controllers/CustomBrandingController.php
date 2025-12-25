<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CustomBranding;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Storage;

class CustomBrandingController extends Controller
{
    public function edit()
    {
        $user = auth()->user();
        
        // Check subscription
        if (!$user->isBusinessPlan() && !$user->isSuperAdmin()) {
            return redirect()->route('dashboard')
                ->with('error', 'Custom branding is only available for Business plan users.');
        }
        
        // Get or create branding record
        $branding = $user->customBranding ?? new CustomBranding(['user_id' => $user->id]);
        
        return view('branding.edit', compact('branding'));
    }
    
    public function update(Request $request)
    {
        $user = auth()->user();
        
        // Check subscription
        if (!$user->isBusinessPlan() && !$user->isSuperAdmin()) {
            return back()->with('error', 'Custom branding is only available for Business plan users.');
        }
        
        $validated = $request->validate([
            'company_name' => 'nullable|string|max:255',
            'primary_color' => 'nullable|string|max:7|regex:/^#[0-9A-Fa-f]{6}$/',
            'secondary_color' => 'nullable|string|max:7|regex:/^#[0-9A-Fa-f]{6}$/',
            'logo' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
            'favicon' => 'nullable|image|mimes:png,ico|max:512',
        ]);
        
        // Get or create branding record
        $branding = $user->customBranding ?? new CustomBranding(['user_id' => $user->id]);
        
        // Handle logo upload
        if ($request->hasFile('logo')) {
            // Delete old logo if exists
            if ($branding->logo_path && Storage::disk('public')->exists($branding->logo_path)) {
                Storage::disk('public')->delete($branding->logo_path);
            }
            
            $logoPath = $request->file('logo')->store('branding/logos', 'public');
            $branding->logo_path = $logoPath;
        }
        
        // Handle favicon upload
        if ($request->hasFile('favicon')) {
            // Delete old favicon if exists
            if ($branding->favicon_path && Storage::disk('public')->exists($branding->favicon_path)) {
                Storage::disk('public')->delete($branding->favicon_path);
            }
            
            $faviconPath = $request->file('favicon')->store('branding/favicons', 'public');
            $branding->favicon_path = $faviconPath;
        }
        
        // Update other fields
        $branding->company_name = $validated['company_name'] ?? $branding->company_name;
        $branding->primary_color = $validated['primary_color'] ?? $branding->primary_color;
        $branding->secondary_color = $validated['secondary_color'] ?? $branding->secondary_color;
        
        // Save or update
        if (!$branding->exists) {
            $branding->user_id = $user->id;
            $branding->save();
        } else {
            $branding->save();
        }
        
        ActivityLog::log(
            'branding_updated',
            'CustomBranding',
            $branding->id,
            'Updated custom branding settings',
            ['company_name' => $branding->company_name],
            $user
        );
        
        return back()->with('success', 'Branding settings updated successfully!');
    }
    
    public function deleteLogo()
    {
        $user = auth()->user();
        
        if (!$user->isBusinessPlan() && !$user->isSuperAdmin()) {
            return back()->with('error', 'Custom branding is only available for Business plan users.');
        }
        
        $branding = $user->customBranding;
        
        if ($branding && $branding->logo_path) {
            // Delete file from storage
            if (Storage::disk('public')->exists($branding->logo_path)) {
                Storage::disk('public')->delete($branding->logo_path);
            }
            
            $branding->logo_path = null;
            $branding->save();
            
            ActivityLog::log(
                'branding_logo_deleted',
                'CustomBranding',
                $branding->id,
                'Deleted custom logo',
                null,
                $user
            );
            
            return back()->with('success', 'Logo removed successfully!');
        }
        
        return back()->with('error', 'No logo to remove.');
    }
    
    public function deleteFavicon()
    {
        $user = auth()->user();
        
        if (!$user->isBusinessPlan() && !$user->isSuperAdmin()) {
            return back()->with('error', 'Custom branding is only available for Business plan users.');
        }
        
        $branding = $user->customBranding;
        
        if ($branding && $branding->favicon_path) {
            // Delete file from storage
            if (Storage::disk('public')->exists($branding->favicon_path)) {
                Storage::disk('public')->delete($branding->favicon_path);
            }
            
            $branding->favicon_path = null;
            $branding->save();
            
            ActivityLog::log(
                'branding_favicon_deleted',
                'CustomBranding',
                $branding->id,
                'Deleted custom favicon',
                null,
                $user
            );
            
            return back()->with('success', 'Favicon removed successfully!');
        }
        
        return back()->with('error', 'No favicon to remove.');
    }
}
