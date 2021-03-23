<?php
use App\Models\User;
use App\Models\Role;
use App\Models\Course;
use App\Models\Level;
use App\Models\Lesson;
use App\Models\Quiz;
use Ramsey\Uuid\Type\Integer;
    $user ="";
    


    /**
     * Check the current user's ability to access specific things.
     *
     * @param    $askedPermissions
     * @return array with two elements (name and id)
     */
    function hasAbility($askedPermissions){
        //get the current user's role permisions 
        $user = User::leftJoin('roles', function($join){
            $join->on('users.role_id', '=', 'roles.id');
        })->findOrFail(session()->get('user'));
        $role_permissions= json_decode($user->permissions);
        //activate this to ignore checking permissions if the user is the SuperAdmin
        /* if($user->authority==1){
            return true;
        } */
        //if the asked permissions are in array(more than one)
        if(is_array($askedPermissions)){
            for($i=0; $i<count($askedPermissions);$i++){
                if(in_array($askedPermissions[$i], $role_permissions)== ""){
                    return false;
                }
            }
            return true;
        }else if(is_string($askedPermissions)){ //if the assked permission is only one(not array)
            if(in_array($askedPermissions, $role_permissions)){
                return true;
            }
        }

        return false;
    }

    /**
     * Get all the details of a user.
     *
     * @param    $userID and $askedDetails
     *           userId = "logged" will get the logged in user
     * @return array with all the asked details
     */ 
    function userDetails($userID, $askedDetails){
        if ($userID == "logged"){
            $userID = session()->get('user');
            
        }
        
        //get the name, id and suspended state
        if($askedDetails == "name&id"){
            $user = User::select('first_name','surname', 'suspended')->where('id', '=', $userID)->firstOrFail();
            $userBasicDetails = [
                'id'=> $userID,
                'name'=> $user->FullName,
            ];
            if ($user->suspended == "1"){
                $userBasicDetails['suspended'] = "suspended-user";
            }else{
                $userBasicDetails['suspended'] = "";
            }
            return $userBasicDetails;
        }
        if($askedDetails == "details"){
            $user = User::findOrFail($userID);
            return $user;
        }
        if($askedDetails == "role"){
            $user_role = User::select('role_id')->where('id', '=', $userID)->with('role')->firstOrFail();
            return $user_role->role;
        }
        
    }

    /**
     * Get all the details of a course.
     *
     * @param    $userID and $askedDetails
     *           userId = "logged" will get the logged in user
     * @return array with all the asked details
     */ 
    function courseDetails($courseID, $askedDetails){
        
        $details=[];
        if($askedDetails == "name&id"){
            $course = Course::select('name')->where('id', '=', $courseID)->firstOrFail();
            $courseBasicDetails = [
                'id'=> $courseID,
                'name'=> $course['name'],
            ];
            return $courseBasicDetails;
        }
        
    }

    
    /**
     * Get the name of the Role by ID.
     *
     * @param    $ID
     * @return array with two elements (name and id)
     */ 
    function getRoleName($ID){
        $role = Role::select('name')->where('id', '=', $ID)->first();
        $role = $role->toArray();
        $roleName = [
            'id'=> $ID,
            'name'=> $role['name']
        ];
        return $roleName;
    }
    
    /**
     * Omit specifc count of chacacters from the beginning of a text.
     * get text proper direction
     *
     * @param    $string, $length
     * @return string 
     */ 
    function textFormatter(String $string, int $length = 0){
        //get text proper direction
        $pattern = "/[أاإآبتثجحخدذرزسشصضطظعغفقكلمنهويلاىؤئء]/";
        if(preg_match($pattern,$string)){
            $text['dir'] = "rtl";
        }else{
            $text['dir'] = "ltr";
        }
        //Omit specifc count of chacacters from the beginning of a text.
        if (strlen($string) > $length && $length > 0){
            $text['text'] = mb_substr($string,0,$length) . "...";
        }else{
            $text['text'] = $string;
        }
        return $text;
    }

    /**
     * Get the name of the Role by ID.
     *
     * @param    $ID
     * @return array with two elements (name and id)
     */ 
    function suspendedClass($user){
        if($user->suspended == 1){
            return "suspended-user";
        } 
        return "";
    }

    /**
     * Get the name of the Role by ID.
     *
     * @param    $ID
     * @return array with two elements (name and id)
     */ 
    function makeFullName($user){
        return $user->first_name . " " . $user->surname;
    }

    /**
     * check if quizzes a user chose to lock something by are really his or the site's.
     *
     * @param    $ID
     * @return array with two elements (name and id)
     */ 
    function chosenQuizzesValidity($chosen_quizzes){
        //get all user and site quizzes ids
        $allowed_quizzes = Quiz::select('id')->where('native', '=', '1')
        ->orWhere('creator_id', '=', session()->get('user'))
        ->get();
        $userAndSite_quizzes_ids = [];
        foreach($allowed_quizzes as $allowed_quiz){
            $userAndSite_quizzes_ids[] = $allowed_quiz->id;
        }
        //check each chosen quiz and return error message if 
        //the user changed the id of a quiz to another one 
        //that belongs to neither the site nor him
        foreach($chosen_quizzes as $chosen_quiz){
            if(in_array($chosen_quiz, $userAndSite_quizzes_ids)){ 
                
            }else{
                return false;
            }
        }
        return true;
    }
