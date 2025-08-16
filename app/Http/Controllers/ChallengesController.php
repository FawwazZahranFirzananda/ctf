<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Categories;
use App\Models\Challenges;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ChallengesController extends Controller
{
    // Display a listing of the challenges
    public function index()
    {
        $challenges = Challenges::with(['category', 'user'])
                        ->orderBy('id', 'desc')
                        ->paginate(10);
        return view('challenges.index', compact('challenges'));
    }

    // Show the form for creating a new challenge
    public function create()
    {
        $categories = Categories::all();
        $users = User::all();
        return view('challenges.create', compact('categories', 'users'));
    }

    // Store a newly created challenge in storage
    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            $validatedData = $request->validate([
                'category_id' => 'required|exists:m_categories,id',
                'title' => 'required|string|max:255',
                'description' => 'required|string',
                'points' => 'required|integer|min:0',
                'flag' => 'required|string|max:255',
                'difficulty' => 'required|string|in:easy,medium,hard',
                'file_url' => 'nullable|file',
            ]);

            $request['user_id'] = Auth::id();
            $challenge = Challenges::create($request->except('file_url'));

            // Handle file upload
            if ($request->hasFile('file_url')) {
                $file = $request->file('file_url');
                $originalName = $file->getClientOriginalName(); // nama asli dengan ekstensi
                $filename = time().'_'.$originalName; // agar tidak konflik nama

                $path = $file->storeAs('file_challenges', $filename, 'public');

                $challenge->update([
                    'file_url' => $path,
                    'file_original_name' => $originalName
                ]);
            }



            DB::commit();
            return redirect()->route('challenges.index')->with('success', 'Challenge created successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Challenge creation failed: '.$e->getMessage());
            return redirect()->back()->with('error', 'Error: '.$e->getMessage())->withInput();
        }
    }


    // Display the specified challenge
    public function show($id)
    {
        $challenge = Challenges::with(['category', 'user'])->findOrFail($id);
        return view('challenges.show', compact('challenge'));
    }

    // Show the form for editing the specified challenge
    public function edit($id)
    {
        $challenge = Challenges::findOrFail($id);
        $categories = Categories::all();
        $users = User::all();
        return view('challenges.edit', compact('challenge', 'categories', 'users'));
    }

    // Update the specified challenge in storage
    public function update(Request $request, $id)
    {
        DB::beginTransaction();

        try {
            Log::info('Starting challenge update process', [
                'user_id' => Auth::id(),
                'challenge_id' => $id
            ]);

            $validatedData = $request->validate([
                'category_id' => 'required|exists:m_categories,id',
                'title' => 'required|string|max:255',
                'description' => 'required|string',
                'points' => 'required|integer|min:0',
                'flag' => 'required|string|max:255',
                'difficulty' => 'required|string|in:easy,medium,hard',
            ]);

            // Prepare data
            $request['is_hidden'] = $request->has('is_hidden') ? 1 : 0;
            $request['user_id'] = Auth::id();

            $challenge = Challenges::findOrFail($id);
            $oldFileUrl = $challenge->file_url;

            // Handle file upload
            if ($request->hasFile('file_url')) {
                $file = $request->file('file_url');

                // Logging informasi file
                Log::info('Uploading new file', [
                    'original_name' => $file->getClientOriginalName(),
                    'size' => $file->getSize(),
                    'mime' => $file->getMimeType()
                ]);

                // Buat nama file unik dengan tetap menyertakan ekstensi aslinya
                $filename = time() . '' . preg_replace('/\s+/', '', $file->getClientOriginalName());

                // Simpan file dengan nama yang sesuai ekstensi
                $path = $file->storeAs('file_challenges', $filename, 'public');

                // Verifikasi file tersimpan
                if (!Storage::disk('public')->exists($path)) {
                    throw new \Exception("Failed to store file in storage");
                }

                Log::info('File stored successfully', [
                    'storage_path' => $path,
                    'full_disk_path' => Storage::disk('public')->path($path)
                ]);

                // Simpan nama file lama sebelum update (jika sedang update data)
                $oldFileUrl = $challenge->file_url ?? null;

                // Update database record
                $challenge->update([
                    'file_url' => $path,
                    'file_original_name' => $file->getClientOriginalName()
                ]);

                // Hapus file lama jika ada dan berbeda dengan file baru
                if ($oldFileUrl && $oldFileUrl !== $path && Storage::disk('public')->exists($oldFileUrl)) {
                    Storage::disk('public')->delete($oldFileUrl);
                    Log::info('Old file deleted', ['path' => $oldFileUrl]);
                }
            }

            // Update data utama (kecuali file_url)
            $challenge->update($request->except('file_url'));



            DB::commit();

            Log::info('Challenge updated successfully', [
                'challenge_id' => $id,
                'file_updated' => $request->hasFile('file_url')
            ]);

            return redirect()->route('challenges.index')->with('success', 'Challenge updated successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Update failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->back()
                ->with('error', 'Update failed: '.$e->getMessage())
                ->withInput();
        }
    }

    // Remove the specified challenge from storage
    public function destroy($id)
    {
        $challenge = Challenges::findOrFail($id);

        // Delete all related submissions first
        $challenge->submissions()->delete();

        // Delete file_url in storage
        if ($challenge->file_url && Storage::disk('public')->exists($challenge->file_url)) {
            Storage::disk('public')->delete($challenge->file_url);
        }

        $challenge->delete();

        return redirect()->route('challenges.index')->with('success', 'Challenge deleted successfully.');
    }
}
