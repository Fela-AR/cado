<?php

namespace App\Http\Controllers;

use App\Models\Story;
use App\Models\User;
use App\Http\Requests\StoryRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Cache;

class StoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Cache key for stories listing
        $cacheKey = 'stories.index.' . md5(serialize($request->all()));
        $stories = Cache::remember($cacheKey, 300, function () use ($request) {
            return $this->getFilteredStories($request);
        });

       
  return view('stories.index', compact('stories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        
                    
        return view('stories.create',)   ; }

    /**
     * Store a newly created resource in storage.
     */
public function store(StoryRequest $request)
{
    try {
        \DB::beginTransaction();

        $data = $this->prepareStoryData($request);
        $data['user_id'] = auth()->id();

        /**
         * ✅ MULTIPLE IMAGE UPLOAD (ONLY IMAGE NAME STORED)
         */
        if ($request->hasFile('images')) {

            $uploadedImages = [];
            $images = $request->file('images');

            foreach ($images as $image) {

                $extension = $image->getClientOriginalExtension();
                $imageName = time() . '_' . uniqid() . '.' . $extension;

                if (!file_exists(public_path('stories'))) {
                    mkdir(public_path('stories'), 0777, true);
                }

                $image->move(public_path('stories'), $imageName);

                // ✅ ONLY IMAGE NAME STORE
                $uploadedImages[] = $imageName;
            }

            // ✅ DB me sirf names JSON me jayenge
            $data['image'] = json_encode($uploadedImages);
        }

        /**
         * ✅ VIDEO UPLOAD (ONLY VIDEO NAME STORED)
         */
        elseif ($request->input('type') === 'video') {

            if ($request->hasFile('video')) {

                $video = $request->file('video');
                $videoName = time() . '_' . uniqid() . '.' . $video->getClientOriginalExtension();

                if (!file_exists(public_path('stories/videos'))) {
                    mkdir(public_path('stories/videos'), 0777, true);
                }

                $video->move(public_path('stories/videos'), $videoName);

                // ✅ ONLY VIDEO NAME STORE
                $data['image'] = $videoName;
            } 
            elseif ($request->filled('video')) {
                $data['video_url'] = $request->input('video');
            }
        }

        $story = Story::create($data);

        $this->clearStoriesCache();
        \DB::commit();

        return redirect()->route('stories.index')
            ->with('success', 'Story created successfully!')
            ->with('story_id', $story->id)
            ->with('message_type', $request->input('type'));

    } catch (\Exception $e) {

        \DB::rollBack();

        \Log::error('Story creation error: ' . $e->getMessage(), [
            'user_id' => auth()->id(),
            'request' => $request->except(['images', 'video', 'image'])
        ]);

        return back()
            ->with('error', $e->getMessage())
            ->withInput()
            ->withErrors(['system' => $e->getMessage()]);
    }
}


    /**
     * Display the specified resource.
     */
    public function show(Story $story)
    {
        // Increment view count (if needed)
        $story->increment('views_count');
        
       
        
        return view('stories.show', compact('story'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Story $story)
    {
     
                    
  return view('stories.edit', compact('story'));
    }

    /**
     * Update the specified resource in storage.
     */
   public function update(StoryRequest $request, Story $story)
{
    try {
        \DB::beginTransaction();

        $data = $this->prepareStoryData($request, $story);

        if ($request->type == 'image') {
            // Upload new images if any
            if ($request->hasFile('images')) {
                // Delete old images
                if (!empty($story->image)) {
                    $oldImages = json_decode($story->image, true);
                    if (is_array($oldImages)) {
                        foreach ($oldImages as $oldImage) {
                            $oldPath = public_path('stories/' . $oldImage);
                            if (file_exists($oldPath)) unlink($oldPath);
                        }
                    }
                }

                $uploadedImages = [];
                foreach ($request->file('images') as $image) {
                    $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                    $image->move(public_path('stories'), $imageName);
                    $uploadedImages[] = $imageName; // only filename in DB
                }

                $data['image'] = json_encode($uploadedImages);
                $data['video_url'] = null; // clear video
            } else {
                // Keep existing images, clear video
                $data['video_url'] = null;
            }

        } elseif ($request->type == 'video') {
            if ($request->hasFile('video')) {
                // Delete old video
                if (!empty($story->image)) {
                    $oldVideoPath = public_path('stories/videos/' . $story->image);
                    if (file_exists($oldVideoPath)) unlink($oldVideoPath);
                }

                $video = $request->file('video');
                $videoName = time() . '_' . uniqid() . '.' . $video->getClientOriginalExtension();
                $video->move(public_path('stories/videos'), $videoName);

                $data['image'] = $videoName; // save video filename in "image" column
                $data['video_url'] = null;   // clear video_url column
            } elseif ($request->filled('video_url')) {
                $data['image'] = null;
                $data['video_url'] = $request->video_url;
            } else {
                // keep existing video in "image" column
                $data['image'] = $story->image;
                $data['video_url'] = null;
            }
        }

        // Default expiry 24h if not set
        if (!$request->filled('expires_at')) {
            $data['expires_at'] = now()->addHours(24);
        }

        // Active status
        $data['is_active'] = $request->has('is_active') ? 1 : 0;

        $story->update($data);

        $this->clearStoriesCache();
        \DB::commit();

        return redirect()->route('stories.index')
            ->with('success', 'Story updated successfully!');

    } catch (\Exception $e) {
        \DB::rollBack();
        \Log::error('Story update error: ' . $e->getMessage(), [
            'story_id' => $story->id
        ]);

        return back()
            ->with('error', 'Failed to update story. Please try again.')
            ->withInput();
    }
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Story $story)
    {
        try {
            \DB::beginTransaction();

            // Delete associated image
            if ($story->image) {
                $this->deleteOldImage($story->image);
            }

            $story->delete();

            // Clear caches
            $this->clearStoriesCache();

            \DB::commit();

            return redirect()->route('stories.index')
                ->with('success', 'Story deleted successfully!');

        } catch (\Exception $e) {
            \DB::rollBack();
            
            \Log::error('Story deletion error: ' . $e->getMessage(), [
                'story_id' => $story->id,
                'user_id' => auth()->id()
            ]);

            return back()
                ->with('error', 'Failed to delete story. Please try again.');
        }
    }

    /**
     * Toggle story active status.
     */
    public function toggleStatus(Request $request, Story $story)
    {
        $request->validate([
            'status' => 'sometimes|boolean'
        ]);

        $newStatus = $request->has('status') 
            ? $request->status 
            : !$story->is_active;

        $story->update(['is_active' => $newStatus]);

        $this->clearStoriesCache();

        return response()->json([
            'success' => true,
            'message' => 'Story status updated.',
            'is_active' => $story->is_active
        ]);
    }

    /**
     * Extend story expiry time.
     */
    public function extendExpiry(Request $request, Story $story)
    {
        $validator = Validator::make($request->all(), [
            'hours' => 'required|integer|min:1|max:168',
            'days' => 'sometimes|integer|min:0|max:7'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $hours = $request->hours + ($request->days * 24);
        
        $newExpiry = $story->expires_at 
            ? $story->expires_at->addHours($hours)
            : now()->addHours($hours);

        $story->update(['expires_at' => $newExpiry]);

        $this->clearStoriesCache();

        return response()->json([
            'success' => true,
            'message' => "Story expiry extended by {$hours} hours.",
            'new_expiry' => $story->expires_at->format('Y-m-d H:i:s')
        ]);
    }

    /**
     * Bulk delete stories.
     */
    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:stories,id'
        ]);

        try {
            \DB::beginTransaction();

            $stories = Story::whereIn('id', $request->ids)->get();
            
            foreach ($stories as $story) {
                if ($story->image) {
                    $this->deleteOldImage($story->image);
                }
                $story->delete();
            }

            // Clear caches
            $this->clearStoriesCache();

            \DB::commit();

            return response()->json([
                'success' => true,
                'message' => count($request->ids) . ' stories deleted successfully.'
            ]);

        } catch (\Exception $e) {
            \DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete stories.'
            ], 500);
        }
    }

    /**
     * Get stories for API.
     */
    public function apiIndex(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'sometimes|exists:users,id',
            'type' => 'sometimes|in:image,video',
            'limit' => 'sometimes|integer|min:1|max:100',
            'page' => 'sometimes|integer|min:1'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $cacheKey = 'stories.api.' . md5(serialize($request->all()));
        
        $data = Cache::remember($cacheKey, 60, function () use ($request) {
            $query = Story::active()
                ->with(['user:id,name,email,profile_image'])
                ->orderBy('created_at', 'desc');

            if ($request->user_id) {
                $query->where('user_id', $request->user_id);
            }

            if ($request->type) {
                $query->where('type', $request->type);
            }

            $limit = $request->limit ?? 20;
            $stories = $query->paginate($limit);

            return [
                'stories' => $stories->items(),
                'pagination' => [
                    'current_page' => $stories->currentPage(),
                    'last_page' => $stories->lastPage(),
                    'per_page' => $stories->perPage(),
                    'total' => $stories->total(),
                    'has_more' => $stories->hasMorePages()
                ]
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $data['stories'],
            'pagination' => $data['pagination'],
            'message' => 'Stories retrieved successfully.'
        ]);
    }

    /**
     * Upload image to storage.
     */
    private function uploadImage($file)
    {
        $filename = 'story_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        
        return $file->storeAs('stories', $filename, 'public');
    }

    /**
     * Delete old image from storage.
     */
    private function deleteOldImage($imagePath)
    {
        if ($imagePath && Storage::disk('public')->exists($imagePath)) {
            Storage::disk('public')->delete($imagePath);
        }
    }

    /**
     * Prepare story data for create/update.
     */
    private function prepareStoryData($request, $story = null)
    {
        $data = $request->validated();

        // Set default values
        if (!isset($data['duration'])) {
            $data['duration'] = $request->type == 'image' ? 5 : 15;
        }

        if (!isset($data['expires_at']) || empty($data['expires_at'])) {
            $data['expires_at'] = now()->addHours(24);
        }

        if (!isset($data['is_active'])) {
            $data['is_active'] = true;
        }

        return $data;
    }

    /**
     * Get filtered stories based on request.
     */
    private function getFilteredStories($request)
    {
        $query = Story::with(['user']);

        // Apply filters
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('is_active')) {
            $query->where('is_active', $request->is_active);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('user', function($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        // Expired filter
        if ($request->filled('expired')) {
            if ($request->expired == 'yes') {
                $query->where('expires_at', '<', now());
            } else {
                $query->where(function($q) {
                    $q->whereNull('expires_at')
                      ->orWhere('expires_at', '>', now());
                });
            }
        }

        // Sort options
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        
        $query->orderBy($sortBy, $sortOrder);

        return $query->paginate($request->get('per_page', 20));
    }

    /**
     * Clear stories related caches.
     */
    private function clearStoriesCache()
    {
        Cache::flush(); // Or be more specific: Cache::tags(['stories'])->flush();
    }
}