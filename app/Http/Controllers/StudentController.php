<?php

namespace App\Http\Controllers;

use App\Models\Student;


use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index() {
        $students = Student::orderBy('roll_no','asc')->get();
       // dd($students);
        
        return view("Student.index", compact("students"));
        //return "<pre>".print_r($students->toArray())."</pre>";
    
        }


        public function save(request $request){

        $request->validate([

          'name' => ['required','string',"max:255"],
        'email' => ['required','email','max:255'],
        'roll'=>['unique:students,roll_no',"integer"]

        ]);

        $last_row = Student::all()->last();

        Student::create([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'roll_no' => $last_row->roll_no + 1,
        ]);

        return response()->json([
            'msg'=>'added successfull',
            'url'=>route('student.index'),
            'data'=>[
                'name'=>$request->input('name'),
                'email'=>$request->input('email'),
                'roll_no'=>$request->input('roll')
            ]
        ],200);       
        }

        public function delete(Request $request)
        {
            $to_del = Student::find($request->id);

            if ($to_del) {
                $badvale = $to_del->id;
                $last = Student::all()->last();
                $last_val = $last ? $last->id : 0;

                // Loop through all IDs starting from the one after the deleted student
                for ($i = $badvale + 1; $i <= $last_val; $i++) {
                    $student = Student::find($i);
                    if ($student) {
                        // Decrement the roll number
                        $student->roll_no = $student->roll_no - 1;
                        $student->save();
                    }
                }

                // Delete the student record
                $to_del->delete();
            }

            return response()->json([
                'msg'=>'deleted successfull',
                'url'=>route('student.index')
            ],200);
        }

        function get_data($id){
            $std= Student::find($id);
            return response()->json([
                'name'=>$std->name,
                'email'=>$std->email,
              
            ]);
        }

        function update(Request $request) {
            $request->validate(
                [
                              'name' => ['required','string',"max:255"],
        'email' => ['required','email','max:255'],
        'roll'=>['unique:students,roll_no',"integer"]

                ]

                
                );
                $std=Student::find($request->id);
                $std->name=$request->name;
                $std->email=$request->email;
                $std->save();
                return response()->json([
                    'msg'=>'updated successfull',
                    'url'=>route('student.index'),
                    'data'=>[
                        'name'=>$request->name,
                        'email'=>$request->email,
                        'roll_no'=>$request->roll
                    ]
                ],200);
        }

}
