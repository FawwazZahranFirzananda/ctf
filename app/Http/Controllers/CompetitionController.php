<?php

namespace App\Http\Controllers;

use App\Models\Competitions;
use Illuminate\Http\Request;
use App\Models\CompetitionDetails;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Models\CompetitionSubmissions;

class CompetitionController extends Controller
{
    // List all competitions
    public function index()
    {
        $competitions = Competitions::orderBy('id', 'desc')->paginate(10);
        return view('competitions.index', compact('competitions'));
    }

    // Show create form
    public function create()
    {
        return view('competitions.create');
    }

    // Store new competition with details
    public function store(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'nullable|string',
                'start_time' => 'required|date',
                'end_time' => 'required|date|after:start_time',
                'is_active' => 'required|integer|in:0,1',
                'password' => 'nullable|string|max:255',
                'details' => 'required|array|min:1',
                'details.*.title' => 'required|string|max:255',
                'details.*.description' => 'nullable|string',
                'details.*.points' => 'required|integer|min:0',
                'details.*.flag' => 'required|string|max:255',
                'details.*.is_hidden' => 'boolean',
                'details.*.file_url' => 'nullable|file|mimes:pdf,jpg,png,zip,pcap,txt,doc,docx,xls,xlsx',
                'details.*.order' => 'required|integer|min:0',
            ]);
    
            // Create competition with user_id from Auth
            $competitionData = $request->except('details');
            $competitionData['user_id'] = Auth::id();
            
            DB::beginTransaction();
            
            try {
                $competition = Competitions::create($competitionData);
                
                // Create competition details
                foreach ($request->details as $detail) {
                    $competitionDetail = new CompetitionDetails([
                        'title' => $detail['title'],
                        'description' => $detail['description'] ?? null,
                        'points' => $detail['points'],
                        'flag' => $detail['flag'],
                        'is_hidden' => $detail['is_hidden'] ?? false,
                        'order' => $detail['order'],
                    ]);
    
                    // Handle file upload if present
                    if (isset($detail['file_url']) && $detail['file_url']->isValid()) {
                        $file = $detail['file_url'];
                        $fileName = time() . '_' . $file->getClientOriginalName();
                        $filePath = $file->storeAs('public/file_competition', $fileName);
                        $competitionDetail->file_url = 'file_competition/' . $fileName;
                    }
    
                    $competition->details()->save($competitionDetail);
                }
                
                DB::commit();
                
                return redirect()->route('competitions.index')
                    ->with('success', 'Competition created successfully.');
                    
            } catch (\Exception $e) {
                DB::rollBack();
                Log::error('Failed to create competition: ' . $e->getMessage(), [
                    'exception' => $e,
                    'user_id' => Auth::id(),
                    'input_data' => $request->except(['password']),
                ]);
                
                return back()->withInput()
                    ->with('error', 'Failed to create competition. Please try again.');
            }
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::warning('Competition validation failed: ' . $e->getMessage(), [
                'errors' => $e->errors(),
                'user_id' => Auth::id(),
                'input_data' => $request->except(['password']),
            ]);
            
            return back()->withErrors($e->errors())->withInput();
            
        } catch (\Exception $e) {
            Log::error('Unexpected error in competition creation: ' . $e->getMessage(), [
                'exception' => $e,
                'user_id' => Auth::id(),
                'input_data' => $request->except(['password']),
            ]);
            
            return back()->withInput()
                ->with('error', 'An unexpected error occurred. Please try again.');
        }
    }

    // Show single competition
    public function show($id)
    {
        $competition = Competitions::with('details')->findOrFail($id);
        return view('competitions.show', compact('competition'));
    }

    // Show edit form
// In your controller
    public function edit($id)
    {
        $competition = Competitions::with('details')->findOrFail($id);
        $competition->start_time = \Carbon\Carbon::parse($competition->start_time);
        $competition->end_time = \Carbon\Carbon::parse($competition->end_time);
        
        return view('competitions.edit', compact('competition'));
    }

    // Update competition and details
    public function update(Request $request, $id)
    {
        try {
            $validatedData = $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'nullable|string',
                'start_time' => 'required|date',
                'end_time' => 'required|date|after:start_time',
                'is_active' => 'required|integer|in:0,1',
                'password' => 'nullable|string|max:255',
                'details' => 'required|array|min:1',
                'details.*.id' => 'sometimes|exists:t_competition_details,id',
                'details.*.title' => 'required|string|max:255',
                'details.*.description' => 'nullable|string',
                'details.*.points' => 'required|integer|min:0',
                'details.*.flag' => 'required|string|max:255',
                'details.*.is_hidden' => 'boolean',
                'details.*.file_url' => 'nullable|file|mimes:pdf,jpg,png,zip,pcap,txt,doc,docx,xls,xlsx',
                'details.*.order' => 'required|integer|min:0',
            ]);
    
            DB::beginTransaction();
    
            try {
                // Update competition
                $competition = Competitions::findOrFail($id);
                $competitionData = $request->except('details');
                
                // Only update password if provided
                if (!$request->filled('password')) {
                    unset($competitionData['password']);
                }
                
                $competition->update($competitionData);
    
                // Handle competition details
                $existingDetails = $competition->details->pluck('id')->toArray();
                $updatedDetails = [];
    
                foreach ($request->details as $detail) {
                    $detailData = [
                        'title' => $detail['title'],
                        'description' => $detail['description'] ?? null,
                        'points' => $detail['points'],
                        'flag' => $detail['flag'],
                        'is_hidden' => $detail['is_hidden'] ?? false,
                        'order' => $detail['order'],
                    ];
    
                    // Handle file upload if present
                    if (isset($detail['file_url']) && $detail['file_url']->isValid()) {
                        $file = $detail['file_url'];
                        $fileName = time() . '_' . $file->getClientOriginalName();
                        $filePath = $file->storeAs('public/file_competition', $fileName);
                        $detailData['file_url'] = 'file_competition/' . $fileName;
                    }
    
                    if (isset($detail['id']) && in_array($detail['id'], $existingDetails)) {
                        // Update existing detail
                        $competitionDetail = CompetitionDetails::find($detail['id']);
                        $competitionDetail->update($detailData);
                        $updatedDetails[] = $detail['id'];
                    } else {
                        // Create new detail
                        $competitionDetail = new CompetitionDetails($detailData);
                        $competition->details()->save($competitionDetail);
                        $updatedDetails[] = $competitionDetail->id;
                    }
                }
    
                // Delete details that were removed
                $detailsToDelete = array_diff($existingDetails, $updatedDetails);
                if (!empty($detailsToDelete)) {
                    CompetitionDetails::whereIn('id', $detailsToDelete)->delete();
                }
    
                DB::commit();
    
                return redirect()->route('competitions.index')
                    ->with('success', 'Competition updated successfully.');
    
            } catch (\Exception $e) {
                DB::rollBack();
                Log::error('Failed to update competition: ' . $e->getMessage(), [
                    'exception' => $e,
                    'user_id' => Auth::id(),
                    'competition_id' => $id,
                    'input_data' => $request->except(['password', 'details.*.file_url']),
                ]);
                
                return back()->withInput()
                    ->with('error', 'Failed to update competition. Please try again.');
            }
    
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::warning('Competition update validation failed: ' . $e->getMessage(), [
                'errors' => $e->errors(),
                'user_id' => Auth::id(),
                'competition_id' => $id,
                'input_data' => $request->except(['password', 'details.*.file_url']),
            ]);
            
            return back()->withErrors($e->errors())->withInput();
            
        } catch (\Exception $e) {
            Log::error('Unexpected error in competition update: ' . $e->getMessage(), [
                'exception' => $e,
                'user_id' => Auth::id(),
                'competition_id' => $id,
                'input_data' => $request->except(['password', 'details.*.file_url']),
            ]);
            
            return back()->withInput()
                ->with('error', 'An unexpected error occurred. Please try again.');
        }
    }

    // Delete competition
    public function destroy($id)
    {
        DB::transaction(function () use ($id) {
            $competition = Competitions::findOrFail($id);
            
            // Hapus semua submission yang terkait dengan detail kompetisi ini
            CompetitionSubmissions::whereIn('competition_detail_id', 
                $competition->details()->pluck('id'))
                ->delete();
                
            // Hapus semua detail kompetisi
            $competition->details()->delete();
            
            // Hapus kompetisi itu sendiri
            $competition->delete();
        });
    
        return redirect()->route('competitions.index')
            ->with('success', 'Competition deleted successfully.');
    }
}