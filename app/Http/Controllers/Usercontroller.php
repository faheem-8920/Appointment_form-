<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patient;
use App\Models\Doctor;
use App\Models\Appointment;

class Usercontroller extends Controller
{
    public function formdata(Request $req)
    {
        $name = $req->name;
        $email = $req->email;
        $contact = $req->phone;
        $department = $req->department;
        $doctor_name = $req->doctor_name;
        $appointment_date = $req->app_date;

        $patient = new Patient();
        $patient->name = $req->name;
        $patient->email = $req->email;
        $patient->phone = $req->phone;
        $patient->save();

        

        $doctor = new Doctor();
        $doctor->dr_department = $req->department;
        $doctor->dr_name = $req->doctor_name;
        $doctor->save();

        

        $appointment = new Appointment();
        $appointment->appointment_date = $req->app_date;  
        $appointment->patient_id = $patient->id;          
        $appointment->doctor_id = $doctor->id;            
        $appointment->save();


        $rec = Patient::join('appointments', 'patients.id', '=', 'appointments.patient_id')->join('doctors', 'doctors.id', '=', 'appointments.doctor_id')->get();
        return view('Appointment_Sheet',compact("rec"));


    }
   
}
