<?php

use App\Models\User;
use App\Models\Role;
use App\Models\Course;
use App\Models\Quiz;
use App\Models\SiteSetting;
use App\Models\UserAdditionalPermission;
use App\Models\Voucher;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Ramsey\Uuid\Type\Integer;

$user = "";

/**
 * Check the current user's ability to access specific things.
 *
 * @param String/Array    $askedPermissions 
 * @param String   $mode  is used to determine what to do if the $askedPermissions is an array.
 *           - has_all => user has to have all of the permissions
 *           - has_any => user has to have at least one of the permissions
 *           - get_all => get all the requested permissions in an array so that they can be used separately to avoid many queries
 * @return Boolean if only one permission is needed or many permissions with $mode = "check_all"
 * @return Array If many permissions are needed with $mode = "get_all"
 */
function hasAbility($askedPermissions, $mode = "has_all", $ignore_super_admin = false)
{
    if (!Auth::check()) {
        switch ($mode) {
            case 'has_all':
                return false;
                break;
            case 'has_any':
                return false;
                break;
            case 'get_all':
                if (!is_array($askedPermissions)) {
                    return false;
                }

                $permissions = [];
                foreach ($askedPermissions as $permission) {
                    $permissions[$permission] = false;
                }
                return $permissions;
                break;
            default:
                return false;
                break;
        }
    }

    //get the current user's role permisions 
    $user = User::select()->leftJoin('roles', 'users.role_id', '=', 'roles.id')->findOrFail(Auth::id());
    $role_permissions = json_decode($user->permissions);
    $all_user_permissions = $role_permissions;
    //search for the current user's additional permissions
    $additional_permissions = UserAdditionalPermission::where("user_id", Auth::id())->first();
    if ($additional_permissions) {
        if (count($additional_permissions->permissions) > 0) {
            $all_user_permissions = array_merge($additional_permissions->permissions, $all_user_permissions);
        }
    }

    //activate this to ignore checking permissions if the user is the SuperAdmin
    if ($ignore_super_admin) {
        if ($user->authority == 1) {
            return true;
        }
    }
    //if the asked permissions are in array(more than one)
    if (is_array($askedPermissions)) {
        switch ($mode) {
            case 'has_all':
                if (!is_array($askedPermissions)) {
                    return false;
                }

                if (count(array_diff($askedPermissions, $all_user_permissions)) === 0) {
                    return true;
                }
                return false;
                break;
            case 'has_any':
                if (!is_array($askedPermissions)) {
                    return false;
                }

                if (count(array_diff($askedPermissions, $all_user_permissions)) < count($askedPermissions)) {
                    return true;
                }
                return false;
                break;
            case 'get_all':
                if (!is_array($askedPermissions)) {
                    return false;
                }

                $permissions = [];
                foreach ($askedPermissions as $permission) {
                    $permissions[$permission] = in_array($permission, $all_user_permissions);
                }
                return $permissions;
                break;
            default:
                return false;
                break;
        }
    } else if (is_string($askedPermissions)) { //if the assked permission is only one(not array)
        if (in_array($askedPermissions, $all_user_permissions)) {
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
function userDetails($userID, $askedDetails = null)
{
    if ($userID == "logged") {
        $userID = session()->get('user');
    }
    switch ($askedDetails) {
        case 'name&id': //get the name, id and suspended state
            $user = User::select('first_name', 'surname', 'suspended')->where('id', '=', $userID)->firstOrFail();
            $userBasicDetails = [
                'id' => $userID,
                'name' => $user->FullName,
            ];
            if ($user->suspended == "1") {
                $userBasicDetails['suspended'] = "suspended-user";
            } else {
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
function courseDetails($courseID, $askedDetails)
{

    $details = [];
    if ($askedDetails == "name&id") {
        $course = Course::select('name')->where('id', '=', $courseID)->firstOrFail();
        $courseBasicDetails = [
            'id' => $courseID,
            'name' => $course['name'],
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
function getRoleName($ID)
{
    $role = Role::select('name')->where('id', '=', $ID)->first();
    $role = $role->toArray();
    $roleName = [
        'id' => $ID,
        'name' => $role['name']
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
function textFormatter($string, int $length = 0)
{
    if (!is_string($string)) {
        return $text = [
            'dir' => 'ltr',
            'text' => $string
        ];
    }
    //get text proper direction
    $pattern = "/[أاإآبتثجحخدذرزسشصضطظعغفقكلمنهويلاىؤئء]/";
    if (preg_match($pattern, $string)) {
        $text['dir'] = "rtl";
    } else {
        $text['dir'] = "ltr";
    }
    //Omit specifc count of chacacters from the beginning of a text.
    if (strlen($string) > $length && $length > 0) {
        $text['text'] = mb_substr($string, 0, $length) . "...";
    } else {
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
function suspendedClass($user)
{
    if ($user->suspended == 1) {
        return "suspended-user";
    }
    return "";
}

/**
 * check if the user is a student.
 *
 * @param    $ID
 * @return array with two elements (name and id)
 */
function isStudent($user)
{
    $SiteSetting = SiteSetting::first();
    if ($user->role_id == $SiteSetting->students_role_id) {
        return true;
    } else {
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
function getVoucher($code, $info)
{
    $voucher = Voucher::where("code", $code)
        ->first();
    ######################## <validation> ############################
    if (!$voucher) {
        return ["error" => "This voucher doesn't exist."];
    }
    //check if the course id is passed to this function (for only me, programatically, in case I forgot)
    if (!$info->course) {
        return ["error" => "Missing Course ID"];
    }
    //check if the user id is passed to this function (for only me, programatically, in case I forgot)
    if (!$info->user_id) {
        return ["error" => "Missing User ID"];
    }
    //check if the voucher is for this course
    if ($voucher->type == "course" and $voucher->course_id != $info->course) {
        return ["error" => "This voucher is not for this course."];
    }

    switch ($voucher->type) {
        case 'student':
            //check if it is used before so it's now invalid
            if ($voucher->times_used > 0) {
                return ["error" => "This voucher has already been used."];
            }

            //check if the voucher is for this user
            if ($voucher->targeted_user != $info["user_id"]) {
                return ["error" => "This voucher is not for this user."];
            }
            break;
        case 'expiry_date':
            //check expiry date
            if (strtotime($voucher->expiry_date) < strtotime(date('Y-m-d H:i:s'))) {
                return ["error" => "This voucher is expired."];
            }
            break;
        case 'max_usage':
            //check if the voucher reached max usage times
            if ($voucher->max_usage != 0 and $voucher->max_usage <= $voucher->times_used) {
                return ["error" => "This voucher reached maximum usage limit."];
            }
            break;
    }

    ######################## </validation> ############################

    ######################## <get_discount_value> #####################
    switch ($voucher->discount_type) {
            
            case 'percentage':
                $response["success"] = __("voucher_applied_successfully");
                $discount = $voucher->discount / 100 * $info->price;
                switch ($voucher->rounding_type) {
                    case 'up':
                        $response["discount"] = ceil($discount);
                        break;
                    case 'down':
                        $response["discount"] = floor($discount);
                        break;
                    default:
                        $response["discount"] = round($discount);
                        break;
                }
                return $response;
                break;
            
                case "amount":
            default:
            return [
                "success" => __("voucher_applied_successfully"),
                "discount" => $voucher->discount_amount
            ];
                break;
        }
        //////////// </get_discount_value> //////////
}


/**
 * convert students' points into money
 *
 * @param    User $user
 * @param   
 * @return array with messages of either errors or money
 */
function convert_money(User $user, int $money)
{
    $site_settings = SiteSetting::first();
    $currence_value_of_points = $site_settings->currency_to_coins;

    if ($user->role_id != $site_settings->students_role_id) {
        return ["error" => "This user is not a student."];
    }
    $max_amount_of_money = floor($user->points / $currence_value_of_points);
    if ($money > $max_amount_of_money) {
        return ["error" => "The Student doesn't have enough points. MAX: $max_amount_of_money"];
    }
    return ["success" => $money];
}

/**
 * It makes a fullname out of a user.
 *
 * @param    User $user
 * @return string 
 */
function makeFullName($user)
{
    return $user->first_name . " " . $user->surname;
}

/**
 * It makes a fullname out of a user.
 *
 * @param    User $user
 * @return string 
 */
function themeRTL($letter)
{
    if (App::isLocale('ar')) {
        switch ($letter) {
            case 'r':
                return "l";
                break;

            case 'l':
                return "r";
                break;
        }
    }
    return $letter;
}

/**
 * Get a no-image notice image.
 *
 * @param    $ID
 * @return array with two elements (name and id)
 */
function noImage($type = null)
{
    switch ($type) {
        case "circle":
            return "/public/assets/img/media/no_image.png";
            break;

        default:
            return "/public/assets/img/media/no_image.png";
            break;
    }
}

/**
 * Get a word audio using a dictionary audio api.
 *
 * @param    $ID
 * @return array with two elements (name and id)
 */

function generateDictionaryAudio($dict, $text)
{
    if (!$text) {
        return null;
    }
    $api = $dict->audio_api;
    $api_audio_link = str_replace("{{text}}", $text, $api, $count);
    //if the api doesn't have the marker '{{text}}'
    if ($count < 1) {
        return null;
    }
    //replace white spaces to avoid any problems with getting the file
    $api_audio_link_prepared = str_replace(" ", "+", $api_audio_link);
    //get the file
    $contents = file_get_contents($api_audio_link_prepared);
    $name = "dictionaries/" . $dict->id .  "/vocab/audios/" . time() . "-" . rand(10000, 99999) .  ".mp3";
    $file = Storage::disk('public_uploads')->put($name, $contents);
    if ($file) {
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
function chosenQuizzesValidity($chosen_quizzes)
{
    //get all user and site quizzes ids
    $allowed_quizzes = Quiz::select('id')->where('native', '=', '1')
        ->orWhere('creator_id', '=', session()->get('user'))
        ->get();
    if (!$allowed_quizzes) {
        return false;
    }
    $userAndSite_quizzes_ids = [];
    foreach ($allowed_quizzes as $allowed_quiz) {
        $userAndSite_quizzes_ids[] = $allowed_quiz->id;
    }
    //check each chosen quiz and return error message if 
    //the user changed the id of a quiz to another one 
    //that belongs to neither the site nor him
    foreach ($chosen_quizzes as $chosen_quiz) {
        if (in_array($chosen_quiz, $userAndSite_quizzes_ids)) {
        } else {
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
function secondsToTime($seconds, $delimiter = " ")
{
    $dtF = new \DateTime('@0'); //time from unix time + 0 $seconds
    $dtT = new \DateTime("@$seconds"); //time to 0 unix + $seconds time
    $diff = $dtF->diff($dtT);
    $timeText = "";
    //dd($diff);
    //show days if exists
    if ($diff->days > 0) {
        $timeText = $timeText . $diff->days . "d ";
    }
    //show hours if exists
    if ($diff->h > 0) {
        $timeText = $timeText . $diff->h . "h ";
    }
    //show minutes if exists
    if ($diff->i > 0) {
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
    $safe_html = strip_tags($text, '<p><a><abbr><acronym><audio><source><bdi><b><blockquote><caption><cite><col><colgroup><del><div><em><fieldset><figcaption><figure><font><h1><h2><h3><h4><h5><h6><hr><label><span><summary><sub><tbody><td><tfoot><th><thead><title><u><ul><li><img>' . $allowed);
    return $safe_html;
}

/**
 * get the time elabsed like "2 minutes ago"
 */
function time_elapsed_string($datetime, $full = false)
{
    $now = new DateTime;
    $ago = new DateTime($datetime);
    $diff = $now->diff($ago);

    $diff->w = floor($diff->d / 7);
    $diff->d -= $diff->w * 7;

    $string = array(
        'y' => 'year',
        'm' => 'month',
        'w' => 'week',
        'd' => 'day',
        'h' => 'hour',
        'i' => 'minute',
        's' => 'second',
    );
    foreach ($string as $k => &$v) {
        if ($diff->$k) {
            $v = $diff->$k . ' ' . $v . ($diff->$k > 1 ? 's' : '');
        } else {
            unset($string[$k]);
        }
    }

    if (!$full) $string = array_slice($string, 0, 1);
    return $string ? implode(', ', $string) . ' ago' : 'just now';
}
