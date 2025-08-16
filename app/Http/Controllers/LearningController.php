<?php

namespace App\Http\Controllers;

use App\Models\Learning;
use Illuminate\Http\Request;
use App\Models\LearningDetail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class LearningController extends Controller
{
    public function index()
    {        
        $learnings = Learning::orderBy('id', 'desc')->paginate(10);
        return view('learning.index', compact('learnings'));
    }

    public function create()
    {
        return view('learning.create');
    }

    public function store(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'name' => 'required|string|max:255',
                'overview' => 'required|string',
                'file' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
                'is_active' => 'required|boolean',
                'detail_titles' => 'required|array',
                'detail_titles.*' => 'required|string|max:255',
                'detail_descriptions' => 'required|array',
                'detail_descriptions.*' => 'required|string',
            ]);
    
            // Simpan gambar
            $imagePath = $request->file('file')->store('learning_images', 'public');
            
            // Log informasi upload file
            Log::info('File uploaded successfully', [
                'path' => $imagePath,
                'size' => $request->file('file')->getSize(),
                'original_name' => $request->file('file')->getClientOriginalName()
            ]);
    
            // Create learning
            $learning = Learning::create([
                'name' => $validatedData['name'],
                'overview' => $validatedData['overview'],
                'file_url' => $imagePath,
                'is_active' => $validatedData['is_active']
            ]);
    
            // Log pembuatan learning
            Log::info('Learning created', ['learning_id' => $learning->id]);
    
            // Create learning details
            foreach ($validatedData['detail_titles'] as $index => $title) {
                $detail = LearningDetail::create([
                    'learning_id' => $learning->id,
                    'title' => $title,
                    'description' => $validatedData['detail_descriptions'][$index]
                ]);
                
                // Log setiap detail yang dibuat
                Log::debug('Learning detail created', [
                    'learning_id' => $learning->id,
                    'detail_id' => $detail->id,
                    'title' => $title
                ]);
            }
    
            return redirect()->route('learning.index')->with('success', 'Learning created successfully.');
    
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Log validation errors
            Log::error('Validation error in Learning store', [
                'errors' => $e->errors(),
                'input' => $request->all()
            ]);
            return redirect()->back()->withErrors($e->errors())->withInput();
    
        } catch (\Illuminate\Http\Exceptions\PostTooLargeException $e) {
            // Log file too large error
            Log::error('File too large in Learning store', [
                'max_size' => ini_get('upload_max_filesize'),
                'file_size' => $request->file('file') ? $request->file('file')->getSize() : null
            ]);
            return redirect()->back()->with('error', 'File terlalu besar. Maksimal 2MB')->withInput();
    
        } catch (\Exception $e) {
            // Log general errors
            Log::error('Error in Learning store', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->back()->with('error', 'Terjadi kesalahan. Silakan coba lagi.')->withInput();
        }
    }

    


    public function show($id)
    {
        $learning = Learning::with('learningDetails')->findOrFail($id);
        return view('learning.show', compact('learning'));
    }

    public function edit($id)
    {
        $learning = Learning::with('learningDetails')->findOrFail($id);
        return view('learning.edit', compact('learning'));
    }

    public function update(Request $request, $id)
{
    try {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'overview' => 'required|string',
            'file' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'required|boolean',
            'detail_titles' => 'required|array',
            'detail_titles.*' => 'required|string|max:255',
            'detail_descriptions' => 'required|array',
            'detail_descriptions.*' => 'required|string',
            'existing_detail_ids' => 'sometimes|array', // For tracking existing details to update
            'existing_detail_ids.*' => 'sometimes|integer|exists:t_learning_detail,id',
        ]);

        // Find the learning record to update
        $learning = Learning::findOrFail($id);

        // Update image if a new one was uploaded
        if ($request->hasFile('file')) {
            // Delete old image if it exists
            if ($learning->file_url && Storage::disk('public')->exists($learning->file_url)) {
                Storage::disk('public')->delete($learning->file_url);
            }
            
            $imagePath = $request->file('file')->store('learning_images', 'public');
            $learning->file_url = $imagePath;
            
            Log::info('File updated successfully', [
                'path' => $imagePath,
                'size' => $request->file('file')->getSize(),
                'original_name' => $request->file('file')->getClientOriginalName()
            ]);
        }

        // Update learning data
        $learning->update([
            'name' => $validatedData['name'],
            'overview' => $validatedData['overview'],
            'is_active' => $validatedData['is_active']
        ]);

        Log::info('Learning updated', ['learning_id' => $learning->id]);

        // Handle learning details update
        $existingDetailIds = $request->input('existing_detail_ids', []);
        
        // First, delete any details that were removed in the UI
        $detailsToDelete = $learning->learningDetails()->whereNotIn('id', $existingDetailIds)->get();
        foreach ($detailsToDelete as $detail) {
            $detail->delete();
            Log::debug('Learning detail deleted', [
                'learning_id' => $learning->id,
                'detail_id' => $detail->id
            ]);
        }

        // Update or create details
        foreach ($validatedData['detail_titles'] as $index => $title) {
            $detailId = $existingDetailIds[$index] ?? null;
            
            if ($detailId) {
                // Update existing detail
                $detail = LearningDetail::where('learning_id', $learning->id)
                    ->findOrFail($detailId);
                
                $detail->update([
                    'title' => $title,
                    'description' => $validatedData['detail_descriptions'][$index]
                ]);
                
                Log::debug('Learning detail updated', [
                    'learning_id' => $learning->id,
                    'detail_id' => $detail->id,
                    'title' => $title
                ]);
            } else {
                // Create new detail
                $detail = LearningDetail::create([
                    'learning_id' => $learning->id,
                    'title' => $title,
                    'description' => $validatedData['detail_descriptions'][$index]
                ]);
                
                Log::debug('Learning detail created', [
                    'learning_id' => $learning->id,
                    'detail_id' => $detail->id,
                    'title' => $title
                ]);
            }
        }

        return redirect()->route('learning.index')->with('success', 'Learning updated successfully.');

    } catch (\Illuminate\Validation\ValidationException $e) {
        Log::error('Validation error in Learning update', [
            'errors' => $e->errors(),
            'input' => $request->all()
        ]);
        return redirect()->back()->withErrors($e->errors())->withInput();

    } catch (\Illuminate\Http\Exceptions\PostTooLargeException $e) {
        Log::error('File too large in Learning update', [
            'max_size' => ini_get('upload_max_filesize'),
            'file_size' => $request->file('file') ? $request->file('file')->getSize() : null
        ]);
        return redirect()->back()->with('error', 'File terlalu besar. Maksimal 2MB')->withInput();

    } catch (\Exception $e) {
        Log::error('Error in Learning update', [
            'message' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
            'trace' => $e->getTraceAsString()
        ]);
        return redirect()->back()->with('error', 'Terjadi kesalahan. Silakan coba lagi.')->withInput();
    }
}



    public function destroy($id)
    {
        $learning = Learning::findOrFail($id);
        
        // Hapus file
        Storage::disk('public')->delete($learning->file_url);

        // Hapus detail learning terkait
        foreach ($learning->learningDetails as $detail) {
            $detail->delete();
        }
        
        // Hapus learning dan detailnya (akan terhapus otomatis karena relasi)
        $learning->delete();



        return redirect()->route('learning.index')->with('success', 'Learning deleted successfully.');
    }
}
