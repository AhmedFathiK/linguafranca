<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Course;
use App\Models\CoursesUser;
use App\Models\FinancialTransaction;
use App\Models\Offer;
use App\Models\Receipt;
use App\Models\StudentsOffer;
use App\Models\StudentsQuiz;
use App\Models\StudentsReport;
use App\Models\UsersBook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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
     * @param    $course
     * @return \Illuminate\Http\Response
     */
    public function getCourseOffersAjax($course,$search = "undefined")
    {
        //check if the user has the ability to edit any courses
        if (!hasAbility(['manage_courses_offers', 'apply_offers'], "has_any")){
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
    public function applyOffer(Request $request, CoursesUser $student_course)
    {
        //check permissions
        if(!hasAbility(['apply_offers'])){
            return ["error" => "You don't have sufficient permissions to perform this action1."];
        }
        $offer = Offer::find($request->offer);
        if($offer->course_id != $student_course->course_id){
            return ["error" => "This offer doesn't exist for the selected course."];
        }
        ############################### <validation of the form fields> ############################
        $info['course_id'] = $student_course->course_id;
        $rules = $this->getRules('applyOffer', $info);
        $messages = $this->getMessages('applyOffer');
        $validator = Validator::make($request->all(), $rules,$messages);
        if($validator->fails()){
            return $validator->errors();                    
        }
        
        ##############################</validation of the form fields>############################

        ######################### <Receipt_and_financial_transaction> ######################################
            if ($offer->price > 0){
                //add the receipt        
                $receipt = new Receipt;
                $receipt->student_id = $student_course->user_id;
                $receipt->title = 'Used the "' . $offer->name . '".';
                $receipt->course_id = $student_course->course_id;
                $receipt->cost = $offer->price;
                $receipt->paid = $request->paid_money;
                $receipt->remaining = $receipt->cost - $receipt->paid;
                $receipt->creator_id = session()->get("user");
                $receipt->updated_by = session()->get("user");
                $receipt->branch_id  = session()->get('used_branch');
                

                //add the transaction        
                $transaction = new FinancialTransaction;
                $transaction->amount        = $receipt->paid;
                $transaction->description   = "Applying an Offer";
                $transaction->in_out        = "Opt-in";
                $transaction->confirmed     = "1";
                $transaction->type          = "offer";
                $transaction->creator_id    = session()->get("user");
                $transaction->updated_by    = session()->get("user");
                $transaction->branch_id     = session()->get('used_branch');
            }
        ########################### </Receipt_and_financial_transaction> ###################################

        ########################### <add_note_to_student_reports> ###################################
            //add a note of the enrolment into the student's report
            $student_report_note = new StudentsReport;
            $student_report_note->student_id = $student_course->user_id;
            $student_report_note->course_id  = $student_course->course_id;
            $student_report_note->level_id   = $student_course->level_id;
            $student_report_note->notes      = 'Used the "'. $offer->name . '" with the course: "' . $student_course->course->name . '"';
            $student_report_note->creator_id = session()->get("user");
            $student_report_note->updated_by = session()->get("user");
        ########################### </add_note_to_student_reports> ###################################

        ################################  <student_course_offer> #####################################
            //add student course offer 
            $student_offer = new StudentsOffer;
            $student_offer->student_id = $student_course->user_id;
            $student_offer->offer_id = $offer->id;
            $student_offer->creator_id = session()->get("user");
            $student_offer->updated_by = session()->get("user");
        ################################  </student_course_offer> #####################################

        ########################### <reserving_package_books_and_exams> ###################################
            
            //exams
            $exams = [];
            foreach ($offer->exams as $exam) {
                $exams[] = [
                    'student_id' => $student_course->user_id,
                    'quiz_id' => $exam->id,
                    'score' => 0,
                    'passed' => -1,
                    'paid' => 1,
                    'creator_id' => session()->get("user"),
                    'updated_by' => session()->get("user"),
                    'created_at' => now(),
                    'updated_at' => now()
                ];
            }

            //exams
            $books = [];
            foreach ($offer->books as $book) {
                $books[] = [
                    'student_id' => $student_course->user_id,
                    'book_id' => $book->id,
                    'issued' => 0,
                    'creator_id' => session()->get("user"),
                    'updated_by' => session()->get("user"),
                    'created_at' => now(),
                    'updated_at' => now()
                ];
            }

        ########################### </reserving_package_books_and_exams> ###################################
        
        try {
            //do all the insertion inside a database transaction so that it can be rolled back on error
            DB::transaction(function () use($receipt, $transaction, $offer, $exams, $books, $student_report_note, $student_offer)
            {
                //financials
                if ($offer->price > 0){
                    $receipt->save();
                    $transaction->receipt_id    = $receipt->id;
                    $transaction->save();
                }
                
                $student_offer->save();
                $student_report_note->save();

                //exams
                if(count($exams) > 0){
                    StudentsQuiz::insert($exams);
                }

                //books
                if(count($books) > 0){
                    UsersBook::insert($books);
                    Book::whereIn("id", collect($books)->pluck("id"))->decrement("copies_number",count($books));
                }
                
            });
            $response["success"] =   "The offer was applied successfully.";
            if($offer->price > 0){
                $response["receipt_link"] = route("print.receipt", ["receipt"=> $receipt->id]);
            }
            return $response;
        } catch (\Exception $ex) {
            //return ['error' => $ex->getMessage()];
            return ["error" => "Something went wrong."];
        }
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
            case "applyOffer":
                $rules = [
                    'course'    =>  'required|exists:courses_users,id',
                    'offer'     =>  [
                                        'required',
                                        Rule::exists("offers", "id")->where("course_id", $info["course_id"])
                                    ],
                    'paid_money'    => 'required|numeric|min:0',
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
