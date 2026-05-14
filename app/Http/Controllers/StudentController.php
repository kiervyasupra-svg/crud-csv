<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $students = Student::latest()->get();
        return view('/students.index', compact('students'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('/students.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'=>'required',
            'course'=>'required',
            'age'=>'required'
        ]);
        Student::create([
            'name'=>$request->name,
            'course'=>$request->course,
            'age'=>$request->age
        ]);
        return redirect('/students');
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
    {
    return view('/students.edit', compact('student'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Student $student)
    {
        $student->update([
            'name'=>$request->name,
            'course'=>$request->course,
            'age'=>$request->age
        ]);
        return redirect('/students');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        $student->delete();
        return redirect('/students');
    }

    public function csv(){

        $students = Student::all();
        $filename = 'hjasd.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ];

        $callback = function() use ($students){
            $file = fopen('php://output','w');
        
        fputcsv($file,[
            'ID',
            'Name',
            'Course',
            'Age',
        ]);
    
        foreach($students as $student){
            fputcsv($file,[
                $student->id,
                 $student->name,
                  $student->course,
                   $student->age
            ]);
        }
        fclose($file);
    };
    return response()->stream($callback, 200, $headers);
}
}
