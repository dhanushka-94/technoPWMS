<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Password;
use App\Models\ActivityLog;

class PasswordController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        // Check trial status
        if ($user->isFreePlan() && $user->isTrialExpired()) {
            return redirect()->route('dashboard')
                ->with('error', 'Your trial has expired. Please upgrade to continue.');
        }
        
        $passwords = $user->passwords()
            ->orderBy('is_favorite', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        $categories = $user->passwords()
            ->select('category')
            ->distinct()
            ->whereNotNull('category')
            ->pluck('category');
        
        return view('passwords.index', compact('passwords', 'categories'));
    }
    
    public function create()
    {
        $user = auth()->user();
        
        // Check subscription limits
        $currentCount = $user->passwords()->count();
        $limit = $user->getPasswordLimit();
        
        if ($currentCount >= $limit) {
            return redirect()->route('passwords.index')
                ->with('error', "You've reached your password limit of {$limit}. Please upgrade to add more.");
        }
        
        return view('passwords.create');
    }
    
    public function store(Request $request)
    {
        $user = auth()->user();
        
        // Check subscription limits
        $currentCount = $user->passwords()->count();
        $limit = $user->getPasswordLimit();
        
        if ($currentCount >= $limit) {
            return redirect()->route('passwords.index')
                ->with('error', "You've reached your password limit of {$limit}. Please upgrade to add more.");
        }
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'username' => 'nullable|string|max:255',
            'password' => 'required|string',
            'website' => 'nullable|url|max:255',
            'notes' => 'nullable|string',
            'category' => 'nullable|string|max:255',
            'is_favorite' => 'nullable|boolean',
        ]);
        
        $password = $user->passwords()->create([
            'title' => $validated['title'],
            'username' => $validated['username'] ?? null,
            'encrypted_password' => $validated['password'],
            'website' => $validated['website'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'category' => $validated['category'] ?? null,
            'is_favorite' => $validated['is_favorite'] ?? false,
        ]);
        
        ActivityLog::log(
            'password_created',
            'Password',
            $password->id,
            "Created password entry: {$password->title}",
            ['password_id' => $password->id],
            $user
        );
        
        return redirect()->route('passwords.index')
            ->with('success', 'Password saved successfully!');
    }
    
    public function show(Password $password)
    {
        $this->authorize('view', $password);
        
        return view('passwords.show', compact('password'));
    }
    
    public function edit(Password $password)
    {
        $this->authorize('update', $password);
        
        return view('passwords.edit', compact('password'));
    }
    
    public function update(Request $request, Password $password)
    {
        $this->authorize('update', $password);
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'username' => 'nullable|string|max:255',
            'password' => 'nullable|string',
            'website' => 'nullable|url|max:255',
            'notes' => 'nullable|string',
            'category' => 'nullable|string|max:255',
            'is_favorite' => 'nullable|boolean',
        ]);
        
        $password->update([
            'title' => $validated['title'],
            'username' => $validated['username'] ?? null,
            'website' => $validated['website'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'category' => $validated['category'] ?? null,
            'is_favorite' => $validated['is_favorite'] ?? false,
        ]);
        
        // Only update password if provided
        if (!empty($validated['password'])) {
            $password->encrypted_password = $validated['password'];
            $password->save();
        }
        
        ActivityLog::log(
            'password_updated',
            'Password',
            $password->id,
            "Updated password entry: {$password->title}",
            ['password_id' => $password->id],
            auth()->user()
        );
        
        return redirect()->route('passwords.index')
            ->with('success', 'Password updated successfully!');
    }
    
    public function destroy(Password $password)
    {
        $this->authorize('delete', $password);
        
        $title = $password->title;
        $password->delete();
        
        ActivityLog::log(
            'password_deleted',
            'Password',
            null,
            "Deleted password entry: {$title}",
            null,
            auth()->user()
        );
        
        return redirect()->route('passwords.index')
            ->with('success', 'Password deleted successfully!');
    }
    
    public function toggleFavorite(Password $password)
    {
        $this->authorize('update', $password);
        
        $password->update([
            'is_favorite' => !$password->is_favorite
        ]);
        
        return back()->with('success', 'Favorite status updated!');
    }
    
    public function search(Request $request)
    {
        $user = auth()->user();
        $query = $request->input('q');
        $category = $request->input('category');
        
        $passwords = $user->passwords();
        
        if ($query) {
            $passwords->where(function($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                  ->orWhere('username', 'like', "%{$query}%")
                  ->orWhere('website', 'like', "%{$query}%");
            });
        }
        
        if ($category) {
            $passwords->where('category', $category);
        }
        
        $passwords = $passwords->orderBy('is_favorite', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        $categories = $user->passwords()
            ->select('category')
            ->distinct()
            ->whereNotNull('category')
            ->pluck('category');
        
        return view('passwords.index', compact('passwords', 'categories', 'query', 'category'));
    }
}
