<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Offer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class OffersController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Course $course)
    {
        //check if the user has the ability to edit any courses
        if (!hasAbility(['manage_courses_offers'])){
            abort(403); 
        }
        
        return view('cp.courses.viewCourseOffers', compact('course')); 
    }

    /**
     * Show the offers of a specified course.
     *
     * @param    $course
     * @param    $excluded_offer
     * @param    $course
     * @return \Illuminate\Http\Response
     */
    public function getCourseOffersAjax($course, $excluded_offer = 0,$search = "undefined")
    {
        //check if the user has the ability to edit any courses
        if (!hasAbility(['manage_courses_offers'])){
            abort(403); 
        }
        if($search == "undefined" or $search == ""){
            $offers = Offer::where("course_id", $course)
            ->with("creator:id,first_name,surname")
            ->with("updated_user:id,first_name,surname")
            ->get();
        }else{
            $offers = Offer::where("course_id", $course)
            ->where("name", "like", "%$search%")
            ->with("creator:id,first_name,surname")
            ->with("updated_user:id,first_name,surname")
            ->get();
        }
        foreach ($offers as $offer) {
            $offer->text = $offer->name;
        }
        return $offers;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Course $course)
    {
        //check if the user has the ability to edit any courses
        if (!hasAbility(['manage_courses_offers'])){
            return ["You don't have sufficient permissions to perform this action."]; 
        }
        ############################### <validation of the form fields> ############################
        $info['course_id'] = $course->id;
        $rules = $this->getRules('storeAndUpdate', $info);
        $messages = $this->getMessages('storeAndUpdate');
        $validator = Validator::make($request->all(), $rules,$messages);
        if($validator->fails()){
            return $validator->errors();                    
        }
        
        ##############################</validation of the form fields>############################
        $offer = new Offer;
        $offer->name = $request->offer_name;        
        $offer->course_id = $course->id;
        $offer->books = $request->books;
        $offer->exams = $request->exams;
        $offer->price = $request->price;
        $offer->creator_id = session()->get("user");
        $offer->updated_by = session()->get("user");

        try {
            $offer->save();
        } catch (\Exception $ex) {
            return ["error"=> $ex->getMessage()];
            return ["error" => "Something went wrong."];
        }
        return ["success" => "Added Successfully!"];
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Offer  $offer
     * @return \Illuminate\Http\Response
     */
    public function show(Offer $offer)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Offer  $offer
     * @return \Illuminate\Http\Response
     */
    public function edit(Offer $offer)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Offer  $offer
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Course $course, Offer $offer)
    {
        //check if the user has the ability to edit any courses
        if (!hasAbility(['manage_courses_offers'])){
            return ["You don't have sufficient permissions to perform this action."]; 
        }
        if($offer->course_id != $course->id){
            return ["Package not found."];
        }
        ############################### <validation of the form fields> ############################
        $info['course_id'] = $course->id;
        $rules = $this->getRules('storeAndUpdate', $info);
        $messages = $this->getMessages('storeAndUpdate');
        $validator = Validator::make($request->all(), $rules,$messages);
        if($validator->fails()){
            return $validator->errors();                    
        }
        
        ##############################</validation of the form fields>############################

        $offer->name = $request->offer_name;        
        $offer->course_id = $course->id;
        $offer->books = $request->books;
        $offer->exams = $request->exams;
        $offer->price = $request->price;
        $offer->updated_by = session()->get("user");

        try {
            $offer->save();
        } catch (\Exception $ex) {
            return ["error"=> $ex->getMessage()];
            return ["error" => "Something went wrong."];
        }
        return ["success" => "Updated Successfully!"];
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Offer  $offer
     * @return \Illuminate\Http\Response
     */
    public function destroy(Offer $offer)
    {
        //
    }

            /**
     * Get the forms validation rules by method name.
     *
     * @param    $methodName
     * @return \Illuminate\Http\Response
     */
    protected function getRules($methodName, $info = [])
    {
        switch($methodName){
            case "storeAndUpdate":
                $rules = [
                    'offer_name'            =>  'required|min:5|max:60',
                    'price'                 =>  'required|numeric|min:0',
                    'exams'                 =>  [
                                                    'array',
                                                    'nullable',
                                                    'sometimes',
                                                    Rule::exists("quizzes", "id")->where("course_id", $info["course_id"])
                                                ],
                    'books'                 =>  [
                                                    'array',
                                                    'nullable',
                                                    'sometimes',
                                                    Rule::exists("books", "id")->where("course_id", $info["course_id"])
                                                ]
                ];
                return $rules;
            break;
            case "delete":
                $rules = [
                    'password'   => 'required'
                ];
                return $rules;
            break;
            default:
                return [];
            break;
        }
        
    }

    /**
     * Get the forms validation messages by method name.
     *
     * @param    $methodName
     * @return \Illuminate\Http\Response
     */
    protected function getMessages($methodName)
    {
        switch($methodName){
            case "storeAndUpdate":
                return $messages = [
                    
                ];
            break;
            case "delete":
                return $messages = [
                    'password.required'  => 'Please confirm the password.'
                ];
            break;
            default:
                return [];
            break;
        }
    }
}
