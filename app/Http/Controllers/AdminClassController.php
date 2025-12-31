<?php

namespace App\Http\Controllers;

use App\Models\ClassModel;
use App\Models\ClassMaterial;
use App\Models\ClassSession;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class AdminClassController extends Controller
{
    public function index($courseId)
    {
        $course = Course::findOrFail($courseId);
        $classes = ClassModel::where('course_id', $courseId)
            ->with('materials')
            ->orderBy('date_time', 'desc')
            ->get();
            
        return view('admin.classes.index', compact('course', 'classes'));
    }
    
    public function create($courseId)
    {
        $course = Course::findOrFail($courseId);
        return view('admin.classes.create', compact('course'));
    }
    
    public function store(Request $request, $courseId)
    {
        $course = Course::findOrFail($courseId);
        
        $validator = Validator::make($request->all(), [
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'date_time' => 'nullable|date',
            'joining_link' => 'nullable|url',
            'recorded_link' => 'nullable|url',
            'materials.*' => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,jpg,jpeg,png|max:10240', // 10MB max
            'material_links' => 'nullable|array',
            'material_links.*.url' => 'nullable|url',
            'material_links.*.title' => 'nullable|string|max:255'
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        
        // Create the class
        $class = ClassModel::create([
            'course_id' => $courseId,
            'title' => $request->title,
            'description' => $request->description,
            'date_time' => $request->date_time,
            'joining_link' => $request->joining_link,
            'recorded_link' => $request->recorded_link
        ]);
        
        // Handle materials upload (files)
        if ($request->hasFile('materials')) {
            foreach ($request->file('materials') as $file) {
                if ($file) {
                    $fileName = time() . '_' . $file->getClientOriginalName();
                    $filePath = $file->storeAs('uploads/classes/' . $class->id, $fileName, 'public');
                    
                    ClassMaterial::create([
                        'class_id' => $class->id,
                        'file_name' => $file->getClientOriginalName(),
                        'file_path' => $filePath,
                        'file_type' => $file->getClientMimeType(),
                        'file_size' => $file->getSize(),
                        'material_type' => 'file'
                    ]);
                }
            }
        }
        
        // Handle Google Drive links
        if ($request->has('material_links')) {
            foreach ($request->material_links as $materialLink) {
                if (!empty($materialLink['url'])) {
                    ClassMaterial::create([
                        'class_id' => $class->id,
                        'file_name' => !empty($materialLink['title']) ? $materialLink['title'] : 'Google Drive Link',
                        'file_path' => null, // No file path for links
                        'file_type' => 'link',
                        'file_size' => null, // No file size for links
                        'material_type' => 'link',
                        'link_url' => $materialLink['url'],
                        'link_title' => !empty($materialLink['title']) ? $materialLink['title'] : 'Google Drive Link'
                    ]);
                }
            }
        }
        
        return redirect()->route('admin.courses.classes.index', $courseId)
            ->with('success', 'Class created successfully.');
    }
    
    public function edit($courseId, $classId)
    {
        $course = Course::findOrFail($courseId);
        $class = ClassModel::with('materials')->findOrFail($classId);
        
        return view('admin.classes.edit', compact('course', 'class'));
    }
    
    public function update(Request $request, $courseId, $classId)
    {
        $course = Course::findOrFail($courseId);
        $class = ClassModel::findOrFail($classId);
        
        $validator = Validator::make($request->all(), [
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'date_time' => 'nullable|date',
            'joining_link' => 'nullable|url',
            'recorded_link' => 'nullable|url',
            'materials.*' => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,jpg,jpeg,png|max:10240', // 10MB max
            'material_links' => 'nullable|array',
            'material_links.*.url' => 'nullable|url',
            'material_links.*.title' => 'nullable|string|max:255'
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        
        // Update the class
        $class->update([
            'title' => $request->title,
            'description' => $request->description,
            'date_time' => $request->date_time,
            'joining_link' => $request->joining_link,
            'recorded_link' => $request->recorded_link
        ]);
        
        // Handle new materials upload (files)
        if ($request->hasFile('materials')) {
            foreach ($request->file('materials') as $file) {
                if ($file) {
                    $fileName = time() . '_' . $file->getClientOriginalName();
                    $filePath = $file->storeAs('uploads/classes/' . $class->id, $fileName, 'public');
                    
                    ClassMaterial::create([
                        'class_id' => $class->id,
                        'file_name' => $file->getClientOriginalName(),
                        'file_path' => $filePath,
                        'file_type' => $file->getClientMimeType(),
                        'file_size' => $file->getSize(),
                        'material_type' => 'file'
                    ]);
                }
            }
        }
        
        // Handle Google Drive links
        if ($request->has('material_links')) {
            foreach ($request->material_links as $materialLink) {
                if (!empty($materialLink['url'])) {
                    ClassMaterial::create([
                        'class_id' => $class->id,
                        'file_name' => !empty($materialLink['title']) ? $materialLink['title'] : 'Google Drive Link',
                        'file_path' => null, // No file path for links
                        'file_type' => 'link',
                        'file_size' => null, // No file size for links
                        'material_type' => 'link',
                        'link_url' => $materialLink['url'],
                        'link_title' => !empty($materialLink['title']) ? $materialLink['title'] : 'Google Drive Link'
                    ]);
                }
            }
        }
        
        return redirect()->route('admin.courses.classes.index', $courseId)
            ->with('success', 'Class updated successfully.');
    }
    
    public function destroy($courseId, $classId)
    {
        $course = Course::findOrFail($courseId);
        $class = ClassModel::findOrFail($classId);
        
        // Delete materials from storage
        foreach ($class->materials as $material) {
            if (Storage::disk('public')->exists($material->file_path)) {
                Storage::disk('public')->delete($material->file_path);
            }
        }
        
        // Delete materials records
        $class->materials()->delete();
        
        // Delete class folder if exists
        $classFolder = 'uploads/classes/' . $class->id;
        if (Storage::disk('public')->exists($classFolder)) {
            Storage::disk('public')->deleteDirectory($classFolder);
        }
        
        // Delete class
        $class->delete();
        
        return response()->json(['success' => true, 'message' => 'Class deleted successfully.']);
    }
    
    public function destroyMaterial($courseId, $classId, $materialId)
    {
        $course = Course::findOrFail($courseId);
        $class = ClassModel::findOrFail($classId);
        $material = ClassMaterial::findOrFail($materialId);
        
        // If it's a file material, delete from storage
        if ($material->material_type === 'file' && $material->file_path) {
            if (Storage::disk('public')->exists($material->file_path)) {
                Storage::disk('public')->delete($material->file_path);
            }
        }
        
        // Delete material record
        $material->delete();
        
        return redirect()->back()->with('success', 'Material deleted successfully.');
    }
    
    public function startWebRTCSession($courseId, $classId)
    {
        $course = Course::findOrFail($courseId);
        $class = ClassModel::findOrFail($classId);
        
        // Check if session already exists
        $session = $class->session;
        
        if (!$session) {
            // Create new session
            $session = ClassSession::create([
                'class_id' => $classId,
                'admin_id' => session('admin_user_id'), // Get admin ID from session
                'session_id' => Str::random(32),
                'status' => 'pending'
            ]);
        }
        
        return view('admin.classes.webrtc', compact('course', 'class', 'session')); 
    }
    
    public function updateSessionStatus(Request $request, $courseId, $classId)
    {
        $course = Course::findOrFail($courseId);
        $class = ClassModel::findOrFail($classId);
        
        // Check if session already exists
        $session = $class->session;
        
        if (!$session) {
            // Create new session if it doesn't exist
            $session = ClassSession::create([
                'class_id' => $classId,
                'admin_id' => session('admin_user_id'), // Get admin ID from session
                'session_id' => Str::random(32),
                'status' => 'pending'
            ]);
        }
        
        // Update session status
        $session->update([
            'status' => $request->status,
            'start_time' => $request->status === 'active' ? now() : ($session->start_time ?? null),
            'end_time' => $request->status === 'ended' ? now() : null
        ]);
        
        return response()->json(['success' => true, 'status' => $session->status]);
    }
}