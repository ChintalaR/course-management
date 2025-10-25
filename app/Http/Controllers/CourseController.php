<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $courses=null;
        if(Auth::user()->role=='teacher'){
            $courses = Course::with('enrollments', 'teachers')->where('teacher_id',Auth::id())->get();
        }
        else{
            $courses = Course::with([
                'teachers',
                'enrolled',
            ])->get();
        }
        return view('courses.index',compact('courses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('courses.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'=>'required',
            'description'=>'required',
            'duration'=>'required|numeric'
        ]);
        $data=$request->all();
        $data['teacher_id']=Auth::id();
        Course::create($data);
        return redirect()->route('course.index')->with('message', 'Course Added Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $course=Course::with('enrollments','enrollments.students')->findOrFail($id);
        return view('courses.show',compact('course'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $course=Course::findOrFail($id);
        return view('courses.edit',compact('course'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'duration' => 'required|numeric'
        ]);
        
        $course=Course::findOrFail($id);

        $course->update($request->all());
        return redirect()->route('course.index')->with('message','Course Updated Successfully');
    }
    
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $course=Course::findOrFail($id);
        $course->delete();
        return redirect()->route('course.index')->with('message','Course Deleted Successfully');
    }
}
