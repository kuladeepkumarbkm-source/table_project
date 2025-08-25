<?php

namespace App\Http\Controllers;

use Illuminate\Database\Query\JoinClause;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StudentController extends Controller
{
    public function showStudents()
    {
        // $students = DB::table('students')
        // ->select('students.*','cities.city_name')
        // ->join('cities','students.city','=','cities.id')
        // ->leftjoin('cities','students.city','=','cities.id')
        // ->select(DB::raw('count(*) as student_count'),'cities.city_name')
    //   ->select(DB::raw('count(*) as student_count'),'city')
    //   ->groupBy('age')
    // ->groupBy('city')
    //   ->groupBy('city_name')
    //     ->having('student_count',[2])
    //   ->having('student_count','>','1')
    // ->groupBy('city_name','age')
    //  ->orderBy('student_count','DESC')
    //  ->orderBy('city_name','ASC')
        // ->where('students.email','=','prachi@example.com')
        // ->where('students.name','like','s%')
        // ->where('cities.city_name','=','Delhi')
        //  ->having('cities.city_name','=','Delhi')
        //   ->count();
        //  ->get();


    $students=DB::table('students')
        ->leftJoin('cities',function(JoinClause $join)
        {
            $join->on('students.city','=','cities.id')
            ->where('students.name','like','a%');
        })
        ->select('students.*','cities.city_name')
        ->get();
       // return $students;

       return view('welcome',compact('students'));


    }
}
