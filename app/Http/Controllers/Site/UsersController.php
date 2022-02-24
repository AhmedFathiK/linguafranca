<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UsersController extends Controller
{
    /**
     * Display the main page for logged in and visitors.
     *
     * @return \Illuminate\Http\Response
     */
    public function profile(User $user = null)
    {
        if(!$user){
            $user = User::find(session()->get("user"));
        }
        try {
            $site_settings = SiteSetting::first();
            
            $user->load("role");
            $hasAbility["edit_users"] = hasAbility("edit_users");
            return view("profile", compact("user", "hasAbility"));
        
        } catch (\Throwable $th) {
            throw $th;
            return abort(405);
        }
    }

    /**
     * change Locale depending on user's settings
     */
    public function changeLocale($locale)
    {
        $validLocale = in_array($locale, ['en', 'ar']);
        if ($validLocale) {
            app()->setLocale($locale);
            session()->put('locale', $locale);
            DB::table('users')
            ->where('id', session()->get("user"))
            ->update(['locale' => $locale]);
            return redirect()->back();
        }
        return back();
    }

    /**
     * change Locale depending on user's settings
     */
    public function updateProfileData(Request $request, User $user)
    {
        if(!hasAbility("edit_users")){
            if ($user->id != session()->get("user")) {
                return ["error" => "You don't have enough permissions to perform this action."];
            }
        }
        $rules = $this->getRules('update_profile');
        $messages = $this->getMessages('update_profile');
        $validator = Validator::make($request->all(), $rules,$messages);
        if($validator->fails()){
            return $validator->errors();
        }

        try {
            $user->bio = $request->bio;
            $user->facebook_link = $request->facebook_link;
            $user->twitter_link = $request->twitter_link;
            $user->linkedin_link = $request->linkedin_link;
            
            if($request->password){
                $user->password = Hash::make($request->password);
            }
            $user->save();
            return ["success" => "Saved Successfully"];
        } catch (\Exception $ex) {
            throw $ex;
            return ["error" => $ex->getMessage()];
            return ["error" => "Something went wrong"];

        }
        
        
    }

        /**
     * Get the forms validation rules by method name.
     *
     * @param    $methodName
     * @return \Illuminate\Http\Response
     */
    protected function getRules($methodName, $info = array())
    {
        switch($methodName){
            case "update_profile":
                $rules = [
                        'password'      => 'sometimes|nullable|confirmed|min:8',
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
            
            case "update_profile":
                return $messages = [
                    'first_name.required'   => 'Please enter the first name.',
                    'first_name.min'        => 'The first name should be at least 3 characters.',
                    'first_name.max'        => 'The first name should be maximum 20 characters.',
                    'surname.required'      => 'Please enter the surname.',
                    'surname.min'           => 'The surname should be at least 3 characters.',
                    'surname.max'           => 'The surname should be maximum 20 characters.',
                    'password.required'     => 'The password field is rquired.',
                    'password.min'          => "The password should be at least 8 characters.",
                    'password.confirmed'    => "The given passwords don't match.",
                ];
            break;
        }
        

    }
}
