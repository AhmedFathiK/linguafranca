<?php
use App\Models\User;
use App\Models\Role;
use App\Models\Course;
use App\Models\CoursesUser;
use App\Models\Dictionary;
use App\Models\Level;
use App\Models\Lesson;
use App\Models\Quiz;
use App\Models\SiteSetting;
use App\Models\Voucher;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Ramsey\Uuid\Type\Integer;
    $user ="";
    


    /**
     * Check the current user's ability to access specific things.
     *
     * @param String/Array    $askedPermissions 
     * @param String   $mode  is used to determine what to do if the $askedPermissions is an array.
     *           - check_all => user has to have all these permissions
     *           - get_all => get all the requested permissions in an array so that they can be used separately to avoid many queries
     * @return Boolean if only one permission is needed or many permissions with $mode = "check_all"
     * @return Array If many permissions are needed with $mode = "get_all"
     */
    function hasAbility($askedPermissions, $mode = "has_all"){
        if(!Auth::check()){
            return false;
        }
        //get the current user's role permisions 
        $user = User::leftJoin('roles', function($join){
            $join->on('users.role_id', '=', 'roles.id');
        })->findOrFail(Auth::id()); 
        $role_permissions= json_decode($user->permissions);
        //activate this to ignore checking permissions if the user is the SuperAdmin
        /* if($user->authority==1){
            return true;
        } */
        //if the asked permissions are in array(more than one)
        if(is_array($askedPermissions)){
            switch ($mode) {
                case 'has_all':
                    if(count(array_diff($askedPermissions, $role_permissions)) === 0){
                        return true;
                    }
                    return false;
                break;
                case 'has_any':
                    if(count(array_diff($askedPermissions, $role_permissions)) < count($askedPermissions)){
                        return true;
                    }
                    return false;
                break;
                case 'get_all':
                    $permissions = [];
                    foreach ($askedPermissions as $permission) {
                        $permissions[$permission] = in_array($permission, $role_permissions);
                    }
                    return $permissions;
                break;
                default:
                    return false;
                break;
            }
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
     * @param  Integer  $userID (userId = "logged" will get the logged in user)
     * @param  Mixed $askedDetails
     *           
     * @return array with all the asked details
     */ 
    function userDetails($userID, $askedDetails = null){
        if ($userID == "logged"){
            $userID = session()->get('user');
            
        }
        switch ($askedDetails) {
            case 'name&id'://get the name, id and suspended state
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
            break;
            case 'role':
                $user_role = User::select('role_id')->where('id', '=', $userID)->with('role')->firstOrFail();
                return $user_role->role;
            break;
            default:
                $user = User::findOrFail($userID);
                return $user;
            break;
        }
        
        
    }

    /**
     * Get all the details of a course.
     *
     * @param    $courseId and $askedDetails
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
    function textFormatter($string, int $length = 0){
        if(!is_string($string)){
            return $text = [
                'dir' => 'ltr',
                'text' => $string
                ];
        }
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
     * Return css class for suspended users.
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
     * check if the user is a lead.
     *
     * @param    $ID
     * @return array with two elements (name and id)
     */ 
    function isLead($user){
        $SiteSetting = SiteSetting::first();
        if($user->role_id == $SiteSetting->leads_role_id){
            return true;
        }else{
            return false;
        }
    }    
    /**
     * check if the user is a lead.
     *
     * @param    $ID
     * @return array with two elements (name and id)
     */ 
    function isStudent($user){
        $SiteSetting = SiteSetting::first();
        if($user->role_id == $SiteSetting->students_role_id){
            return true;
        }else{
            return false;
        }
    }

    /**
     * get a voucher.
     *
     * @param  $code
     * @param  $type
     * @param  $course
     * @return array
     */
    function getVoucher($code, $type = "general", $info = [])
    {
        $voucher = Voucher::whereIn("type", array($type, "general"))
                        ->where("code", "=", $code)
                        ->first();
        ######################## <validation> ############################
        if (!$voucher){
            return ["error" => "This voucher doesn't exist."];
        }
        switch ($voucher->type) {
            case 'general_expiry_date': //voucher for everyone and everything but expires on specific date

                //check if it is used before by the same user so it's now expired
                $course_user_voucher_usage_times = CoursesUser::where("course_id", "=", $info["course"])
                                                            ->where("user_id", "=", $info["user_id"])
                                                            ->where("voucher_id", "=", $voucher->id)
                                                            ->count();
                if ($course_user_voucher_usage_times > 0){
                    return ["error" => "This voucher has already been used."];
                }

                //check expiry date
                if (strtotime($voucher->expiry_date) < strtotime(date('Y-m-d H:i:s'))){
                    return ["error" => "This voucher is expired."];
                }
            break;
            case 'general_max_usage': //voucher for everyone and everything but expires when reaches max usage times
                
                //check if it is used before by the same user so it's now expired
                $course_user_voucher_usage_times = CoursesUser::where("course_id", "=", $info["course"])
                                                            ->where("user_id", "=", $info["user_id"])
                                                            ->where("voucher_id", "=", $voucher->id)
                                                            ->count();
                if ($course_user_voucher_usage_times > 0){
                    return ["error" => "This voucher has already been used."];
                }

                //check max usage
                if ($voucher->max_usage != 0 and $voucher->max_usage <= $voucher->times_used){
                    return ["error" => "This voucher reached maximum usage limit."];
                }
            break;
            case 'general_targeted_user_expiry_date': //voucher for everything but for specific user and it expires on specific date
                //check if it is used before so it's now expired
                if ($voucher->times_used > 0){
                    return ["error" => "This voucher has already been used."];
                }
                //check if the user id is passed to this function (for only me, programatically, in case I forgot)
                if(!array_key_exists("user_id", $info)){
                    return ["error" => "Missing User ID"];
                }
                //check if the users owns this voucher
                if($voucher->type == "course" and $voucher->targeted_user != $info["user_id"]){
                    return ["error" => "This voucher is not for this user."];
                }

                if (strtotime($voucher->expiry_date) < strtotime(date('Y-m-d H:i:s'))){
                    return ["error" => "This voucher is expired."];
                }
            break;
            case 'general_targeted_user_max_usage': //voucher for everything but for specific user and it expires when reaches max usage times
                
                //check if the user id is sent to this function (for only me, programatically, in case I forgot)
                if(!array_key_exists("user_id", $info)){
                    return ["error" => "Missing User ID"];
                }

                //check if the users owns this voucher
                if($voucher->targeted_user != $info["user_id"]){
                    return ["error" => "This voucher is not for this user."];
                }

                //check if it is used before by the same user so it's now expired
                $course_user_voucher_usage_times = CoursesUser::where("course_id", "=", $info["course"])
                                                            ->where("user_id", "=", $info["user_id"])
                                                            ->where("voucher_id", "=", $voucher->id)
                                                            ->count();
                if ($course_user_voucher_usage_times > 0){
                    return ["error" => "This voucher has already been used."];
                }

                //check max usage times
                if ($voucher->max_usage != 0 and $voucher->max_usage <= $voucher->times_used){
                    return ["error" => "This voucher reached maximum usage limit."];
                }

            break;
            case 'course': //voucher for specific user but for specific user and it expires when reaches max usage times
                //check if the course id is passed to this function (for only me, programatically, in case I forgot)
                if(!array_key_exists("course", $info)){
                    return ["error" => "Missing Course ID"];
                }
                //check if the user id is passed to this function (for only me, programatically, in case I forgot)
                if(!array_key_exists("user_id", $info)){
                    return ["error" => "Missing User ID"];
                }
                //check if it is used before so it's now expired
                $course_user_voucher_usage_times = CoursesUser::where("course_id", "=", $info["course"])
                                                            ->where("user_id", "=", $info["user_id"])
                                                            ->where("voucher_id", "=", $voucher->id)
                                                            ->count();
                if ($course_user_voucher_usage_times > 0){
                    return ["error" => "This voucher has already been used."];
                }

                //check if the voucher is for this course
                if($voucher->type == "course" and $voucher->course_id != $info["course"]){
                    return ["error" => "This voucher is not for this course."];
                }
            break;
            case 'targeted_user':
                //check if it is used before so it's now useless
                if ($voucher->times_used > 0){
                    return ["error" => "This voucher has already been used."];
                }

                if(!array_key_exists("user_id", $info)){
                    return ["error" => "Missing User ID"];
                }
                if($voucher->type == "course" and $voucher->targeted_user != $info["user_id"]){
                    return ["error" => "This voucher is not for this user."];
                }
            break;
            case 'expiry_date_course':
                
                //check expiry date
                if (strtotime($voucher->expiry_date) < strtotime(date('Y-m-d H:i:s'))){
                    return ["error" => "This voucher is expired."];
                }

                //check existence of course id in parameters
                if(!array_key_exists("course", $info)){
                    return ["error" => "Missing Course ID"];
                }
                if($voucher->type == "course" and $voucher->course_id != $info["course"]){
                    return ["error" => "This voucher is not for this course."];
                }
            break;
            case 'expiry_date_course_targeted_user':
                
                //check expiry date
                if (strtotime($voucher->expiry_date) < strtotime(date('Y-m-d H:i:s'))){
                    return ["error" => "This voucher is expired."];
                }
                
                //check existence of course id in parameters
                if(!array_key_exists("course", $info)){
                    return ["error" => "Missing Course ID"];
                }
                if($voucher->type == "course" and $voucher->course_id != $info["course"]){
                    return ["error" => "This voucher is not for this course."];
                }

                //check existence of course id in parameters
                if(!array_key_exists("user_id", $info)){
                    return ["error" => "Missing User ID"];
                }
                if($voucher->type == "course" and $voucher->targeted_user != $info["user_id"]){
                    return ["error" => "This voucher is not for this user."];
                }
            break;
            case 'max_usage_course':
                
                //check if the voucher reached max usage times
                if ($voucher->max_usage != 0 and $voucher->max_usage <= $voucher->times_used){
                    return ["error" => "This voucher reached maximum usage limit."];
                }

                //check existence of course id in parameters
                if(!array_key_exists("course", $info)){
                    return ["error" => "Missing Course ID"];
                }
                if($voucher->type == "course" and $voucher->course_id != $info["course"]){
                    return ["error" => "This voucher is not for this course."];
                }
            break;
            case 'max_usage_course_targeted_user':
                
                //check if the voucher reached max usage times
                if ($voucher->max_usage != 0 and $voucher->max_usage <= $voucher->times_used){
                    return ["error" => "This voucher reached maximum usage limit."];
                }
                
                //check existence of course id in parameters
                if(!array_key_exists("course", $info)){
                    return ["error" => "Missing Course ID"];
                }
                if($voucher->type == "course" and $voucher->course_id != $info["course"]){
                    return ["error" => "This voucher is not for this course."];
                }

                //check existence of course id in parameters
                if(!array_key_exists("user_id", $info)){
                    return ["error" => "Missing User ID"];
                }
                if($voucher->type == "course" and $voucher->targeted_user != $info["user_id"]){
                    return ["error" => "This voucher is not for this user."];
                }
            break;
            default:
                return ["error" => "Missing Voucher Type."];
            break;
        }
        
        ######################## </validation> ############################
        return array("discount"=> $voucher->discount);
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
     * Get a no-image notice image.
     *
     * @param    $ID
     * @return array with two elements (name and id)
     */ 
    function noImage($type = null){
        switch ($type) {
            case "circle":
                return "/public/dist/img/no-image-circle.png";
            break;
            
            default:
                return "/public/dist/img/no-image.jpg";
            break;
        }
    }    
    
    /**
     * Get a word audio using a dictionary audio api.
     *
     * @param    $ID
     * @return array with two elements (name and id)
     */

    function generateDictionaryAudio($dict, $text){
        if(!$text){
            return null;
        }
        $api = $dict->audio_api;
        $api_audio_link = str_replace("{{text}}", $text, $api, $count);
        //if the api doesn't have the marker '{{text}}'
        if($count < 1){
            return null;
        }
        //replace white spaces to avoid any problems with getting the file
        $api_audio_link_prepared = str_replace(" ", "+", $api_audio_link);
        //get the file
        $contents = file_get_contents($api_audio_link_prepared);
        $name = "dictionaries/" . $dict->id .  "/vocab/audios/" . time() . ".mp3";
        $file = Storage::disk('public_uploads')->put($name, $contents);
        if($file){
            return "/public/uploads/$name";
        }

        return null;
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
        if(!$allowed_quizzes){
            return false;
        }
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

    /**
     * change seconds into readable time string.
     *
     * @param    $ID
     * @return array with two elements (name and id)
     */ 
    function secondsToTime($seconds, $delimiter = " ") {
        $dtF = new \DateTime('@0'); //time from unix time + 0 $seconds
        $dtT = new \DateTime("@$seconds");//time to 0 unix + $seconds time
        $diff = $dtF->diff($dtT);
        $timeText = "";
        //dd($diff);
        //show days if exists
        if($diff->days > 0){
            $timeText = $timeText . $diff->days . "d ";
        }
        //show hours if exists
        if($diff->h > 0){
            $timeText = $timeText . $diff->h . "h ";
        }
        //show minutes if exists
        if($diff->i > 0){
            $timeText = $timeText . $diff->i . "m";
        }
        //replace the white space after each unit with the delimiter
        $timeText = str_replace(" ", $delimiter, $timeText);
        return $timeText;
    }

    /**
     * remove any html tags unsafe thml tags
     */
    function safeHtml($text, $allowed = "")
    {
        $safe_html = strip_tags($text, '<p><a><abbr><acronym><audio><bdi><b><blockquote><caption><cite><col><colgroup><del><div><em><fieldset><figcaption><figure><font><h1><h2><h3><h4><h5><h6><hr><label><span><summary><sub><tbody><td><tfoot><th><thead><title><u><ul><img>'. $allowed);
        return $safe_html;
    }