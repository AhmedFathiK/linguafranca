<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Course;
use App\Models\CoursesUser;
use App\Models\FinancialTransaction;
use App\Models\Receipt;
use App\Models\User;
use App\Models\UsersBook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class BooksController extends Controller
{
    /**
     * Display a view of listing of the books.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (!hasAbility("view_books")){
            abort(403);
        }
        $hasAbility['delete_books'] = hasAbility("delete_books");
        $hasAbility['add_books']    = hasAbility("add_books");
        $hasAbility['edit_books']   = hasAbility("edit_books");
        return view("cp.books.viewBooks", compact("hasAbility"));
    }

    /**
     * Display a listing of the books by Ajax.
     *
     * @return \Illuminate\Http\Response
     */
    public function getBooksByAjax($course = null, $search = "undefined")
    {
        if (!hasAbility("view_books")){
            abort(403);
        }
        if($course){
            if($search and $search != "undefined"){
                $books = Book::where('course_id', $course)
                ->where("name", "like", "%$search%")
                ->with('creator:id,first_name,surname')
                ->with('updated_user:id,first_name,surname')
                ->with('course:id,name')
                ->get();
            }else{
                $books = Book::where('course_id', $course)
                    ->with('creator:id,first_name,surname')
                    ->with('updated_user:id,first_name,surname')
                    ->with('course:id,name')
                    ->get();
            }
            
        }else{
            if($search and $search != "undefined"){
                $books = Book::where("name", "like", "%$search%")
                        ->with('creator:id,first_name,surname')
                        ->with("updated_user:id,first_name,surname")
                        ->with("course:id,name")
                        ->get();
            }else{
                $books = Book::with('creator:id,first_name,surname')
                        ->with("updated_user:id,first_name,surname")
                        ->with("course:id,name")
                        ->get();
            }
        }
        
        foreach ($books as $book) {
            $book->creator->fullname = makeFullName($book->creator);
            $book->updated_user->fullname = makeFullName($book->updated_user);
            $book->text = $book->name; //for select2 
        }
        return $books;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //check permissions
        if(!hasAbility(['add_books'])){
            abort(403);
        }
        try{
            ############################### <validation of the form fields> ############################
            $rules = $this->getRules('storeAndUpdate');
            $messages = $this->getMessages('storeAndUpdate');
            $validator = Validator::make($request->all(), $rules,$messages);
            if($validator->fails()){
                return $validator->errors();
            }
            ##############################</validation of the form fields>############################
            
            //Get the model class
            $book = new Book;
            ############################## <inserting the book data> ################################
            $book->name           = $request->book_name;
            $book->price          = $request->price;
            $book->description    = $request->description;
            $book->course_id      = $request->course;
            $book->copies_number  = $request->copies;
            $book->creator_id     = session()->get('user');
            $book->updated_by     = session()->get('user');
            $book->save();
            ############################# </inserting the book data> #################################
            return ["success"=> "The book was created successfully."];
        }catch(\Exception $ex){
            //return ["error"=> $ex->getMessage()];
            return ["error"=> "Something went wrong."];
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Book  $book
     * @return \Illuminate\Http\Response
     */
    public function show(Book $book)
    {
        //
    }

    /**
     * Sell books to users.
     *
     * @param  \App\Models\Book  $book
     * @return \Illuminate\Http\Response
     */
    public function sell(Request $request, Book $book, CoursesUser $student)
    {
        //check permissions
        if(!hasAbility(['issue_books'])){
            abort(403);
        }
        try{
            ################################### <validation_of_the_form_fields> ################################
            $rules = $this->getRules('sell_books');
            $messages = $this->getMessages('sell_books');
            $validator = Validator::make($request->all(), $rules,$messages);
            if($validator->fails()){
                return $validator->errors();
            }
            if($book->course_id != $student->course->id){
                return ["error" => "Book not found for selected course."];
            }
            if($book->price < $request->paid_money){
                return ["error" => "Remaining money can't be equal or below 0."];
            }
            $unissued_same_book = UsersBook::where("student_id", "=", $student->user_id)
                                            ->where("book_id", "=", $book->id)
                                            ->where("issued", "=", "0")
                                            ->count();
            if($unissued_same_book > 0){
                return ["error" => "The user has already bought this book before but hasn't received it so far."];
            }
            ################################# </validation_of_the_form_fields> ################################

            ############################## <inserting_the_book_isssuance_data> ################################
            $student_book               = new UsersBook;
            $student_book->book_id      = $book->id;
            $student_book->student_id   = $student->user_id;
            if($book->copies_number > 0){
                $student_book->issued   = 1;
            }else{
                $student_book->issued   = 0;
            }
            $student_book->creator_id   = session()->get('user');
            $student_book->updated_by   = session()->get('user');
            $student_book->save();

            //decreasing the book copies number by -1
            $book->copies_number -=1;
            $book->save();
            ############################# </inserting_the_book_isssuance_data> #################################

            if($book->price > 0){
                #################### <issue_receipt_and_transaction> #################################
                $receipt = new Receipt;
                $receipt->student_id    = $student->user_id;
                $receipt->title         = $book->name . " Book";
                $receipt->course_id     = $student->course_id;
                $receipt->cost          = $book->price;
                $receipt->paid          = $request->paid_money;
                $receipt->voucher_code  = "";
                $receipt->voucher       = 0;
                $receipt->remaining     = $book->price - $request->paid_money;
                $receipt->creator_id    = session()->get('user');
                $receipt->updated_by    = session()->get('user');
                $receipt->branch_id     = session()->get('used_branch');
                $receipt->save();
                
                if($request->paid_money>0){
                    $transaction                =   new FinancialTransaction;
                    $transaction->amount        =   $request->paid_money;
                    $transaction->description   =   "Selling ". $book->name . " Book.";
                    $transaction->in_out        =   "Opt-in";
                    $transaction->amount        =   $request->paid_money;
                    $transaction->confirmed     =   1;
                    $transaction->type          =   "book";
                    $transaction->receipt_id    =   $receipt->id;
                    $transaction->creator_id    = session()->get('user');
                    $transaction->updated_by    = session()->get('user');
                    $transaction->branch_id     = session()->get('used_branch');
                    $transaction->save();
                }

                //the link of the receipt to be printed
                $response["receipt_link"] = route("print.receipt", ["receipt"=> $receipt->id]);
                ################### </issue_receipt_and_transaction> #################################
            }
            
            if($book->copies_number > 0){
                $response["success"]    =   "The book was issued successfully.";
            }else{
                $response["success"]    =   "The book was sold successfully but wasn't issued.";
            }
            return $response;
        }catch(\Exception $ex){
            //return ["error"=> $ex->getMessage()];
            return ["error"=> "Something went wrong."];
        }
    }    
    
    /**
     * Sell books to users.
     *
     * @param  \App\Models\Book  $book
     * @return \Illuminate\Http\Response
     */
    public function issue(Request $request, Book $book, User $user)
    {
        //check permissions
        if(!hasAbility(['issue_books'])){
            abort(403);
        }
        try{
            ############################## <the_book_isssuance_data> ################################
            $student_book               =  UsersBook::where("student_id", "=", $user->id)
                                                    ->where("book_id", "=", $book->id)
                                                    ->where("issued", "=", "0")
                                                    ->first();
            
            if($student_book){
                $current_issuance_state = $student_book->issued; //for rollback in case of error
                $student_book->issued      = "1";
                $student_book->updated_by = session()->get("user");
                $student_book->save();
            }else{
                return ["error" => "Book not found for selected student."];
            }
            
            ############################# </the_book_isssuance_data> #################################
            $response["success"]    =   "The book was issued successfully.";
            return $response;
        }catch(\Exception $ex){
            $student_book->issued      = $current_issuance_state;
            $student_book->save();
            //return ["error"=> $ex->getMessage()];
            return ["error"=> "Something went wrong."];
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Book  $book
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Book $book)
    {
        //check permissions
        if(!hasAbility(['edit_books'])){
            abort(403);
        }
        try{
            ############################### <validation of the form fields> ############################
            $rules = $this->getRules('storeAndUpdate');
            $messages = $this->getMessages('storeAndUpdate');
            $validator = Validator::make($request->all(), $rules,$messages);
            if($validator->fails()){
                return $validator->errors();
            }
            ##############################</validation of the form fields>############################

            ############################## <inserting the book data> ################################
            $book->name           = $request->book_name;
            $book->price          = $request->price;
            $book->description    = $request->description;
            $book->course_id      = $request->course;
            $book->copies_number  = $request->copies;
            $book->updated_by     = session()->get('user');
            $book->save();
            ############################# </inserting the book data> #################################
            return ["success"=> "The book was updated successfully."];
        }catch(\Exception $ex){
            //return ["error"=> $ex->getMessage()];
            return ["error"=> "Something went wrong."];
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Book  $book
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, Book $book)
    {
        //check if the user has the ability to delete any book
        if(!hasAbility(['delete_books'])){
            abort(403);
        }
        try{
            ############################ <validation_of_the_form_fields> #########################
                $rules = $this->getRules('delete');
                $messages = $this->getMessages('delete');
                $validator = Validator::make($request->all(), $rules,$messages);
                if($validator->fails()){
                    return $validator->errors();
                }
                //check user's password confirmation
                $userData   =   User::findOrFail(session()->get("user"));
                if (!$userData) return ["error"=> "Your account seems to have been deleted."];
                //if the password is correct, check if the user is suspended
                if (Hash::check($request->password, $userData->password)){
                    //check 
                    if($userData->suspended){
                        return ["error"=> "Your account is suspended."];
                    }
                }else{
                    return ["error"=> "Wrong Password."];
                }
            ############################ </validation_of_the_form_fields> #########################
        }catch(\Exception $ex){
            //return ["error"=> $ex->getMessage()];
            return ["error"=> "Something went wrong."];
        }
        $book->delete_all();
        return ["success"=> "The book was deleted successfully."];
    }
    
    /**
     * Get the forms validation rules by method name.
     *
     * @param    $methodName
     * @return \Illuminate\Http\Response
     */
    protected function getRules($methodName)
    {
        switch($methodName){
            case "storeAndUpdate":
                $rules = [
                    'book_name'     =>  'required|min:1|max:60',
                    'price'         =>  'required|numeric|min:0',
                    'copies'        =>  'required|numeric|min:0',
                    'course'        =>  'required|exists:courses,id',
                    'description'   =>  'max:200'
                ];
                return $rules;
            break;
            case "sell_books":
                $rules = [
                    'course'        => 'required|numeric|exists:courses_users,id',
                    'book'          => 'required|numeric|exists:books,id',
                    'paid_money'    => 'required|numeric|min:0',
                ];
                return $rules;
            break;
            case "delete":
                $rules = [
                    'password'      => 'required'
                ];
                return $rules;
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
                    'book_name.required'    => 'Enter the name of the book.',
                    'book_name.min'         => 'The name should be at least 1 character long.',
                    'book_name.max'         => 'The name should be maximum 60 characters long.',
                    'price.required'        => 'Specify the price.',
                    'price.numeric'         => 'Price field is invalid.',
                    'price.min'             => 'The price should be at least 0.',
                    'copies.required'       => 'Specify the copies number.',
                    'copies.numeric'        => 'Copies field is invalid.',
                    'copies.min'            => 'The copies should be at least 0.',
                    'course.required'       => 'Select the course.',
                    'course.exists'         => 'This course doesn\'t exist.',
                    'description.max'       => 'The description should be maximum 200 characters long.',
                ];
            break;
            case "sell_books":
                $messages = [
                    
                ];
                return $messages;
            break;
            case "delete":
                return $messages = [
                    'password.required'  => 'Please confirm the password.'
                ];
            break;
        }
    }
}
