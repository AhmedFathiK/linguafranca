<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\User;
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
    public function getBooksByAjax()
    {
        if (!hasAbility("view_books")){
            abort(403);
        }
        $books = Book::with('creator:id,first_name,surname')
                    ->with("updated_user:id,first_name,surname")
                    ->with("course:id,name")
                    ->get();
        foreach ($books as $book) {
            $book->creator->fullname = makeFullName($book->creator);
            $book->updated_user->fullname = makeFullName($book->creator);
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
    protected function getRules($methodName){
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
            case "delete":
                $rules = [
                    'password'   => 'required'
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
    protected function getMessages($methodName){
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
            case "delete":
                return $messages = [
                    'password.required'  => 'Please confirm the password.'
                ];
            break;
        }
    }
}
