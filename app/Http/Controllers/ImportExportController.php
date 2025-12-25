<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Password;
use App\Models\PersonalInformation;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Validator;

class ImportExportController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        // Check subscription
        if (!$user->isPremiumPlan() && !$user->isBusinessPlan() && !$user->isSuperAdmin()) {
            return redirect()->route('dashboard')
                ->with('error', 'Import/Export is only available for Premium and Business plans.');
        }
        
        // Get counts for display
        $passwordsCount = $user->passwords()->count();
        $personalInfoCount = $user->personalInformation()->count();
        
        return view('import-export.index', compact('passwordsCount', 'personalInfoCount'));
    }
    
    // Export Passwords as CSV
    public function exportPasswordsCsv()
    {
        $user = auth()->user();
        
        if (!$user->isPremiumPlan() && !$user->isBusinessPlan() && !$user->isSuperAdmin()) {
            return back()->with('error', 'Export is only available for Premium and Business plans.');
        }
        
        $passwords = $user->passwords()->get();
        
        $filename = 'passwords_' . date('Y-m-d_His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];
        
        $callback = function() use ($passwords) {
            $file = fopen('php://output', 'w');
            
            // Add CSV headers
            fputcsv($file, ['Title', 'Username', 'Password', 'Website', 'Category', 'Notes', 'Is Favorite', 'Created At']);
            
            // Add data rows
            foreach ($passwords as $password) {
                fputcsv($file, [
                    $password->title,
                    $password->username,
                    $password->decrypted_password,
                    $password->website,
                    $password->category,
                    $password->notes,
                    $password->is_favorite ? 'Yes' : 'No',
                    $password->created_at->format('Y-m-d H:i:s'),
                ]);
            }
            
            fclose($file);
        };
        
        ActivityLog::log(
            'passwords_exported_csv',
            null,
            null,
            "Exported {$passwords->count()} passwords to CSV",
            ['count' => $passwords->count(), 'format' => 'csv'],
            $user
        );
        
        return response()->stream($callback, 200, $headers);
    }
    
    // Export Passwords as JSON
    public function exportPasswordsJson()
    {
        $user = auth()->user();
        
        if (!$user->isPremiumPlan() && !$user->isBusinessPlan() && !$user->isSuperAdmin()) {
            return back()->with('error', 'Export is only available for Premium and Business plans.');
        }
        
        $passwords = $user->passwords()->get()->map(function ($password) {
            return [
                'title' => $password->title,
                'username' => $password->username,
                'password' => $password->decrypted_password,
                'website' => $password->website,
                'category' => $password->category,
                'notes' => $password->notes,
                'is_favorite' => $password->is_favorite,
                'created_at' => $password->created_at->toISOString(),
            ];
        });
        
        $data = [
            'export_date' => now()->toISOString(),
            'export_type' => 'passwords',
            'count' => $passwords->count(),
            'data' => $passwords,
        ];
        
        ActivityLog::log(
            'passwords_exported_json',
            null,
            null,
            "Exported {$passwords->count()} passwords to JSON",
            ['count' => $passwords->count(), 'format' => 'json'],
            $user
        );
        
        $filename = 'passwords_' . date('Y-m-d_His') . '.json';
        
        return response()->json($data, 200, [
            'Content-Type' => 'application/json',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ], JSON_PRETTY_PRINT);
    }
    
    // Export Personal Information as JSON
    public function exportPersonalInfoJson()
    {
        $user = auth()->user();
        
        if (!$user->isPremiumPlan() && !$user->isBusinessPlan() && !$user->isSuperAdmin()) {
            return back()->with('error', 'Export is only available for Premium and Business plans.');
        }
        
        $personalInfo = $user->personalInformation()->get()->map(function ($info) {
            return [
                'title' => $info->title,
                'type' => $info->type,
                'data' => $info->decrypted_data,
                'notes' => $info->notes,
                'created_at' => $info->created_at->toISOString(),
            ];
        });
        
        $data = [
            'export_date' => now()->toISOString(),
            'export_type' => 'personal_information',
            'count' => $personalInfo->count(),
            'data' => $personalInfo,
        ];
        
        ActivityLog::log(
            'personal_info_exported_json',
            null,
            null,
            "Exported {$personalInfo->count()} personal info entries to JSON",
            ['count' => $personalInfo->count(), 'format' => 'json'],
            $user
        );
        
        $filename = 'personal_info_' . date('Y-m-d_His') . '.json';
        
        return response()->json($data, 200, [
            'Content-Type' => 'application/json',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ], JSON_PRETTY_PRINT);
    }
    
    // Export All Data as JSON
    public function exportAllJson()
    {
        $user = auth()->user();
        
        if (!$user->isPremiumPlan() && !$user->isBusinessPlan() && !$user->isSuperAdmin()) {
            return back()->with('error', 'Export is only available for Premium and Business plans.');
        }
        
        $passwords = $user->passwords()->get()->map(function ($password) {
            return [
                'title' => $password->title,
                'username' => $password->username,
                'password' => $password->decrypted_password,
                'website' => $password->website,
                'category' => $password->category,
                'notes' => $password->notes,
                'is_favorite' => $password->is_favorite,
                'created_at' => $password->created_at->toISOString(),
            ];
        });
        
        $personalInfo = $user->personalInformation()->get()->map(function ($info) {
            return [
                'title' => $info->title,
                'type' => $info->type,
                'data' => $info->decrypted_data,
                'notes' => $info->notes,
                'created_at' => $info->created_at->toISOString(),
            ];
        });
        
        $data = [
            'export_date' => now()->toISOString(),
            'export_type' => 'complete_backup',
            'user' => [
                'name' => $user->name,
                'email' => $user->email,
            ],
            'passwords' => [
                'count' => $passwords->count(),
                'data' => $passwords,
            ],
            'personal_information' => [
                'count' => $personalInfo->count(),
                'data' => $personalInfo,
            ],
        ];
        
        ActivityLog::log(
            'complete_backup_exported',
            null,
            null,
            "Exported complete backup: {$passwords->count()} passwords, {$personalInfo->count()} personal info entries",
            ['passwords_count' => $passwords->count(), 'personal_info_count' => $personalInfo->count()],
            $user
        );
        
        $filename = 'pwms_backup_' . date('Y-m-d_His') . '.json';
        
        return response()->json($data, 200, [
            'Content-Type' => 'application/json',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ], JSON_PRETTY_PRINT);
    }
    
    // Import Passwords from CSV
    public function importPasswordsCsv(Request $request)
    {
        $user = auth()->user();
        
        if (!$user->isPremiumPlan() && !$user->isBusinessPlan() && !$user->isSuperAdmin()) {
            return back()->with('error', 'Import is only available for Premium and Business plans.');
        }
        
        $request->validate([
            'file' => 'required|file|mimes:csv,txt|max:10240',
        ]);
        
        $file = $request->file('file');
        $handle = fopen($file->getPathname(), 'r');
        
        $imported = 0;
        $skipped = 0;
        $errors = [];
        
        // Skip header row
        fgetcsv($handle);
        
        while (($row = fgetcsv($handle)) !== false) {
            // Skip empty rows
            if (empty(array_filter($row))) {
                continue;
            }
            
            try {
                // Check password limit
                if (!$user->isSuperAdmin() && $user->passwords()->count() >= $user->getPasswordLimit()) {
                    $errors[] = "Password limit reached. Skipped remaining entries.";
                    break;
                }
                
                $user->passwords()->create([
                    'title' => $row[0] ?? 'Untitled',
                    'username' => $row[1] ?? null,
                    'encrypted_password' => $row[2] ?? '',
                    'website' => $row[3] ?? null,
                    'category' => $row[4] ?? null,
                    'notes' => $row[5] ?? null,
                    'is_favorite' => ($row[6] ?? 'No') === 'Yes',
                ]);
                
                $imported++;
            } catch (\Exception $e) {
                $skipped++;
                $errors[] = "Row {$imported}: " . $e->getMessage();
            }
        }
        
        fclose($handle);
        
        ActivityLog::log(
            'passwords_imported_csv',
            null,
            null,
            "Imported {$imported} passwords from CSV",
            ['imported' => $imported, 'skipped' => $skipped, 'format' => 'csv'],
            $user
        );
        
        $message = "Successfully imported {$imported} password(s).";
        if ($skipped > 0) {
            $message .= " {$skipped} row(s) were skipped.";
        }
        
        return back()->with('success', $message)->with('import_errors', $errors);
    }
    
    // Import Passwords from JSON
    public function importPasswordsJson(Request $request)
    {
        $user = auth()->user();
        
        if (!$user->isPremiumPlan() && !$user->isBusinessPlan() && !$user->isSuperAdmin()) {
            return back()->with('error', 'Import is only available for Premium and Business plans.');
        }
        
        $request->validate([
            'file' => 'required|file|mimes:json|max:10240',
        ]);
        
        $content = file_get_contents($request->file('file')->getPathname());
        $data = json_decode($content, true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            return back()->with('error', 'Invalid JSON file.');
        }
        
        $imported = 0;
        $skipped = 0;
        $errors = [];
        
        $passwords = $data['data'] ?? $data['passwords']['data'] ?? [];
        
        foreach ($passwords as $passwordData) {
            try {
                // Check password limit
                if (!$user->isSuperAdmin() && $user->passwords()->count() >= $user->getPasswordLimit()) {
                    $errors[] = "Password limit reached. Skipped remaining entries.";
                    break;
                }
                
                $user->passwords()->create([
                    'title' => $passwordData['title'] ?? 'Untitled',
                    'username' => $passwordData['username'] ?? null,
                    'encrypted_password' => $passwordData['password'] ?? '',
                    'website' => $passwordData['website'] ?? null,
                    'category' => $passwordData['category'] ?? null,
                    'notes' => $passwordData['notes'] ?? null,
                    'is_favorite' => $passwordData['is_favorite'] ?? false,
                ]);
                
                $imported++;
            } catch (\Exception $e) {
                $skipped++;
                $errors[] = "Entry '{$passwordData['title']}': " . $e->getMessage();
            }
        }
        
        ActivityLog::log(
            'passwords_imported_json',
            null,
            null,
            "Imported {$imported} passwords from JSON",
            ['imported' => $imported, 'skipped' => $skipped, 'format' => 'json'],
            $user
        );
        
        $message = "Successfully imported {$imported} password(s).";
        if ($skipped > 0) {
            $message .= " {$skipped} entry(ies) were skipped.";
        }
        
        return back()->with('success', $message)->with('import_errors', $errors);
    }
    
    // Import Personal Information from JSON
    public function importPersonalInfoJson(Request $request)
    {
        $user = auth()->user();
        
        if (!$user->isPremiumPlan() && !$user->isBusinessPlan() && !$user->isSuperAdmin()) {
            return back()->with('error', 'Import is only available for Premium and Business plans.');
        }
        
        $request->validate([
            'file' => 'required|file|mimes:json|max:10240',
        ]);
        
        $content = file_get_contents($request->file('file')->getPathname());
        $data = json_decode($content, true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            return back()->with('error', 'Invalid JSON file.');
        }
        
        $imported = 0;
        $skipped = 0;
        $errors = [];
        
        $personalInfo = $data['data'] ?? $data['personal_information']['data'] ?? [];
        
        foreach ($personalInfo as $infoData) {
            try {
                // Check limit
                if (!$user->isSuperAdmin() && $user->personalInformation()->count() >= $user->getPersonalInfoLimit()) {
                    $errors[] = "Personal info limit reached. Skipped remaining entries.";
                    break;
                }
                
                $user->personalInformation()->create([
                    'title' => $infoData['title'] ?? 'Untitled',
                    'type' => $infoData['type'] ?? 'other',
                    'encrypted_data' => $infoData['data'] ?? '{}',
                    'notes' => $infoData['notes'] ?? null,
                ]);
                
                $imported++;
            } catch (\Exception $e) {
                $skipped++;
                $errors[] = "Entry '{$infoData['title']}': " . $e->getMessage();
            }
        }
        
        ActivityLog::log(
            'personal_info_imported_json',
            null,
            null,
            "Imported {$imported} personal info entries from JSON",
            ['imported' => $imported, 'skipped' => $skipped, 'format' => 'json'],
            $user
        );
        
        $message = "Successfully imported {$imported} personal info entry(ies).";
        if ($skipped > 0) {
            $message .= " {$skipped} entry(ies) were skipped.";
        }
        
        return back()->with('success', $message)->with('import_errors', $errors);
    }
}
