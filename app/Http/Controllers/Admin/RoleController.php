<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\SiteSetting;
use App\Models\User;
use App\Models\UserAdditionalPermission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function getRoleUsers(request $request)
    {
        //check permissions
        if(!hasAbility(['view_roles'])){
            abort(403);
        }
        $users= User::where('role_id', $request->role)->get();
        $users=json_encode($users);
        return $users;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function getInferiorRoles(request $request, $search = "undefined")
    {
        //check permissions
        if(!hasAbility(['view_roles', 'view_users'], 'has_any')){
            abort(403);
        }
        ################ </Get the roles the user can assign to the others> #####################
        if($search == "undefined"){
            //allow only the super Admin to edit his own role but the other are not allowed to do so
            if(userDetails('logged','role')['authority']==1){
                $roles   =  Role::orderBy('authority', 'ASC')
                ->get();
            }else{
                $roles   =  Role::orderBy('authority', 'ASC')
                ->where('authority', '>', userDetails('logged','role')['authority']) //filter: remove the superior roles from the query
                ->get();
            }
        }else{
            if(userDetails('logged','role')['authority']==1){
                $roles   =  Role::orderBy('authority', 'ASC')
                ->where('name', 'like', "%$search%") //filter: search for select2
                ->get();
            }else{
                $roles = Role::orderBy('authority', 'DESC')
                ->where('authority' , '>', userDetails('logged', "role")['authority']) //filter: remove the superior roles from the query
                ->where('name', 'like', "%$search%") //filter: search for select2
                ->get();
            }
            
        }
        
        foreach($roles as $role){
                //put the filtered users into a new array
                $role->text = $role->name;
        }
        ################ </Get the the roles the user can assign to the others #####################
        return $roles;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $hasAbility = hasAbility(['view_roles', 'edit_roles', 'add_roles', 'delete_roles'], "get_all");
        //check permissions
        if(!$hasAbility['view_roles']){
            abort(403);
        }
        //allow only the super Admin to edit his own role but the other are not allowed to do so
        if(userDetails('logged','role')['authority']==1){
            $roles   =  Role::orderBy('authority', 'ASC')
            ->get();
        }else{
            $roles   =  Role::orderBy('authority', 'ASC')
            ->where('authority', '>', userDetails('logged','role')['authority'])
            ->get();
        }
        return view("cp.roles.viewRoles", compact('roles','hasAbility'));
    }    
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function viewCustomPermissions()
    {
        $hasAbility = hasAbility(['view_roles', 'edit_roles', 'add_roles', 'delete_roles'], "get_all");
        //check permissions
        if(!$hasAbility['view_roles']){
            abort(403);
        }
        //get logged in user's role info
        $loggedUserRole = userDetails('logged','role');
        $loggedUserPermissions = $loggedUserRole['permissions'];
        $loggedUserAuthority = $loggedUserRole['authority'];

        //permissions to be shown to the user
        $permissions=[];
        //if the user is not the super admin
        //get only the permissions that the current logged-in user(not superAdmin) have
        //to prevent him from granting high permissions to other roles 
        $loggedUserPermissions = collect($loggedUserPermissions);
        //permissions to be shown to the user
        $permissions = collect([]);
        foreach(Config('global.permissions') as $category => $cat_permissions){
            $permissions->put($category, collect());
            foreach ($cat_permissions as $key => $permission) {
                if($loggedUserPermissions->contains($key)){
                    $permissions[$category]->put($key, $permission);
                }
            }
            
        }

        //if the user is the superAdmin, all the permissions will be shown
        if($loggedUserAuthority == 1){
            $permissions = config('global.permissions');
        }

        return view("cp.roles.veiwCustomPermissions", compact('hasAbility', 'permissions'));
    }    
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function viewCustomPermissionsAjax()
    {
        $hasAbility = hasAbility(['view_roles', 'edit_roles', 'add_roles', 'delete_roles'], "get_all");
        //check permissions
        if(!$hasAbility['view_roles']){
            abort(403);
        }
        
        $inferior_users = User::select("users.id", "users.first_name", "users.surname", "users.role_id as roleid", "roles.id", "roles.authority")
        ->leftJoin('roles','users.role_id', '=', 'roles.id')
        ->where('roles.authority', '>', userDetails('logged','role')['authority'])
        ->get()
        ->pluck("id");
        //allow only the super Admin to edit his own role but the other are not allowed to do so
        if(userDetails('logged','role')['authority']==1){
            $custom_permissions   =  UserAdditionalPermission::with("user:id,first_name,surname")->get();
        }else{
            $custom_permissions   =  Role::with("user:id,first_name,surname")
            ->whereIn('user_id', $inferior_users)
            ->get();
        }
        return $custom_permissions;
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //check permissions
        if(!hasAbility(['add_roles'])){
            abort(403);
        }
        //get logged in user's role info
        $loggedUserRole = userDetails('logged','role');
        $loggedUserPermissions = $loggedUserRole['permissions'];
        $loggedUserAuthority = $loggedUserRole['authority'];

        //permissions to be shown to the user
        $permissions=[];

        //if the user is the superAdmin, all the permissions will be shown
        if($loggedUserAuthority == 1){
            $permissions = config('global.permissions');
            return view('cp.roles.createRole' , compact('permissions'));
        }

        //if the user is not the super admin
        //get only the permissions that the current logged-in user(not superAdmin) have
        //to prevent him from granting high permissions to other roles 
        $loggedUserPermissions = collect($loggedUserPermissions);
        //permissions to be shown to the user
        $permissions = collect([]);
        foreach(Config('global.permissions') as $category => $cat_permissions){
            $permissions->put($category, collect());
            foreach ($cat_permissions as $key => $permission) {
                if($loggedUserPermissions->contains($key)){
                    $permissions[$category]->put($key, $permission);
                }
            }
            
        }
        return view('cp.roles.createRole', compact('permissions'));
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
        if(!hasAbility(['add_roles'])){
            abort(403);
        }
        try{
            $rules = $this->getRules("storeAndUpdate");
            $messages= $this->getMessages("storeAndUpdate");
            $validator = validator::make($request->all(),$rules,$messages);
            if($validator->fails()){
                return $validator->errors();
            }

            if(!hasAbility($request->permissions, "has_all", true)){
                return ["error" => "There are some permissions that you don't have authority to assign to others."];
            }

            $role = $this->process(new Role, $request);
            if($role){
                return ['success' => 'The role was created successfully.'];
            }else{
                return ['error' => 'Something wrong happened on creating the role.'];
            }

        }catch (\Exception $ex){
            return $ex;
            //return a message or unhandled exception
            return ['error' => 'Something wrong happened on creating the role.'];
        }
    }    
    
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function storeCustomPermission(Request $request)
    {
        //check permissions
        if(!hasAbility(['add_roles'])){
            abort(403);
        }
        $rules = $this->getRules("storeCustomPermisssion");
        $messages= $this->getMessages("storeCustomPermisssion");
        $validator = validator::make($request->all(),$rules,$messages);
        if($validator->fails()){
            return $validator->errors();
        }

        if(!hasAbility($request->permissions, "has_all", true)){
            return ["error" => "There are some permissions that you don't have authority to assign to others."];
        }

        //get the custom_permission's user role info
        $inferior_users = User::select("users.id", "users.first_name", "users.surname", "users.role_id as roleid", "roles.id", "roles.authority")
        ->leftJoin('roles','users.role_id', '=', 'roles.id')
        ->where('roles.authority', '>', userDetails('logged','role')['authority'])
        ->get()
        ->pluck("id");

        if($inferior_users->contains($request->user_id)){
            return ["error" => "You can't assign permissions to equal/superior users."];
        }

        try {
            UserAdditionalPermission::create($request->all());
            return ['success' => 'Added successfully.'];
        } catch (\Exception $ex) {
            return ["error" => $ex->getMessage()];
            return ["error" => "Something went wrong."];
        }

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function updateCustomPermission(Request $request, UserAdditionalPermission $custom_permission)
    {
        //check permissions
        if(!hasAbility(['edit_roles'])){
            abort(403);
        }

        //Validation
        $rules = $this->getRules("updateCustomPermisssion");
        $messages= $this->getMessages("updateCustomPermisssion");
        $validator = validator::make($request->all(),$rules,$messages);
        if($validator->fails()){
            return $validator->errors();
        }
        
        if(!hasAbility($request->permissions, "has_all", true)){
            return ["error" => "There are some permissions that you don't have authority to assign to others."];
        }

        //avoid the user editing permissions of his superiors
        $inferior_users = User::select("users.id", "users.first_name", "users.surname", "users.role_id as roleid", "roles.id", "roles.authority")
        ->leftJoin('roles','users.role_id', '=', 'roles.id')
        ->where('roles.authority', '>', userDetails('logged','role')['authority'])
        ->get()
        ->pluck("id");

        if($inferior_users->contains($custom_permission->user_id)){
            return ["error" => "You can't assign permissions to equal/superior users."];
        }

        $custom_permission->permissions = $request->permissions;
        try {
            $custom_permission->save();
            return ['success' => 'Updated successfully.'];
        } catch (\Exception $ex) {
            return ["error" => $ex->getMessage()];
            return ["error" => "Something went wrong."];
        }

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function deleteCustomPermission(Request $request, UserAdditionalPermission $custom_permission)
    {
        //check permissions
        if(!hasAbility(['edit_roles'])){
            return ["error" => "You don't have sufficient permissions to perform this action."];
        }

        //Validation
        $rules = $this->getRules("delete");
        $messages= $this->getMessages("delete");
        $validator = validator::make($request->all(),$rules,$messages);
        if($validator->fails()){
            return $validator->errors();
        }
        
        //check user's password confirmation
        $userData =  user::findOrFail(session()->get("user"));
        if (!$userData) return ["error"=> "Your account seems to be deleted."];
        //if the password is correct, check if the user is suspended
        if (Hash::check($request->password, $userData->password)){
            if($userData->suspended){
                return ["error"=> "Your account is suspended."];
            }
        }else{
            return ["error"=> "Wrong Password."];
        }

        //avoid the user editing permissions of his superiors
        $inferior_users = User::select("users.id", "users.first_name", "users.surname", "users.role_id as roleid", "roles.id", "roles.authority")
        ->leftJoin('roles','users.role_id', '=', 'roles.id')
        ->where('roles.authority', '>', userDetails('logged','role')['authority'])
        ->get()
        ->pluck("id");

        if($inferior_users->contains($custom_permission->user_id)){
            return ["error" => "You can't delete permissions of your equal/superior users."];
        }

        try {
            $custom_permission->delete();
            return ['success' => 'Deleted successfully.'];
        } catch (\Exception $ex) {
            //return ["error" => $ex->getMessage()];
            return ["error" => "Something went wrong."];
        }

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Role  $role
     * @return \Illuminate\Http\Response
     */
    public function edit(Role $role)
    {
        //get logged in user's role info
        $loggedUserRole = userDetails('logged','role');
        $loggedUserPermissions = $loggedUserRole['permissions'];
        $loggedUserAuthority = $loggedUserRole['authority'];
        
        //check permissions
        if(!hasAbility(['edit_roles']) and $loggedUserAuthority != 1){
            abort(403);
        }
        
        //disallow any user with inferior authorities to edit superior users or even his own role except for the superAdmin
        if($loggedUserAuthority >= $role->authority and $loggedUserAuthority != 1){
            abort(403);
        }
        try{
            //permissions to be shown to the user
            $permissions=[];
            //if the user is the superAdmin, all the permissions will be shown
            if($loggedUserAuthority == 1){
                $permissions = config('global.permissions');
                return view('cp.roles.editRole' , compact('role','permissions'));
            }

            //if the user is not the superAdmin, only the permissions he has will be shown
            //to prevent him from granting high permissions that he doesn't have to other roles  
            foreach(Config('global.permissions') as $permission => $name){
                if(in_array($permission, $loggedUserPermissions)){
                    $permissions[$permission] = $name;
                }
            }

            $permissions = collect([]);
            foreach(Config('global.permissions') as $category => $cat_permissions){
                $permissions->put($category, collect());
                foreach ($cat_permissions as $key => $permission) {
                    if($loggedUserPermissions->contains($key)){
                        $permissions[$category]->put($key, $permission);
                    }
                }
                
            }
            
            return view('cp.roles.editRole' , compact('role','permissions'));

        } catch(\Exception $ex){
            //throw $ex;
            return ["error"=>"Something went wrong."];
            //return ["error"=>$real_exception_message];
        }
        
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Role  $role
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Role $role)
    {
        //check permissions
        if(!hasAbility(['edit_roles'])){
            abort(403);
        }
        //get logged in user's role info
        $loggedUserRole = userDetails('logged','role');
        $loggedUserPermissions = $loggedUserRole['permissions'];
        $loggedUserAuthority = $loggedUserRole['authority'];

        if(!hasAbility($request->permissions, "has_all", true)){
            return ["error" => "There are some permissions that you don't have authority to assign to others."];
        }

        //disallow any user with inferior authorities to edit superior users or even his own role except for the superAdmin
        if($loggedUserAuthority >= $role->authority and $loggedUserAuthority != 1){
            abort(403);
        }

        try{
            $rules = $this->getRules("storeAndUpdate");
            $messages= $this->getMessages("storeAndUpdate");
            $validator = validator::make($request->all(),$rules,$messages);
            if($validator->fails()){
                return $validator->errors();
            }

            $roleUpdate = $this->process(Role::findOrFail($role->id), $request);
            if($roleUpdate){
                return ['success' => 'The role was updated successfully.'];
            }else{
                return ['error' => 'Something wrong happened on updating the role.'];
            }

        }catch (\Exception $ex){
            return $ex;
            //return a message or unhandled exception
            return ['error' => 'Something wrong happened on updating the role.'];
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Role  $role
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, Role $role)
    {
        //check permissions
        if(!hasAbility(['delete_roles'])){
            return ["error" => "You don't have sufficient permissions to perform this action."];
        }

        $rules = $this->getRules("delete");
        $messages= [];
        $validator = validator::make($request->all(),$rules,$messages);
        if($validator->fails()){
            return $validator->errors();
        }

        //check user's password confirmation
        $userData =  user::findOrFail(session()->get("user"));
        if (!$userData) return ["error"=> "Your account seems to be deleted."];
        //if the password is correct, check if the user is suspended
        if (Hash::check($request->password, $userData->password)){
            if($userData->suspended){
                return ["error"=> "Your account is suspended."];
            }
        }else{
            return ["error"=> "Wrong Password."];
        }

        //check if there is any user with this role
        $role_users_count = User::where("role_id", $role->id)->count();
        if ($role_users_count > 0){
            return ["error" => "Unassign this role from all users."];
        }

        //check if the role is one of the fundamental roles
        $fundamental_roles_ids = collect(SiteSetting::select("students_role_id", "instructors_role_id", "sales_employees_role_id")->first())->values()->toArray();
        
        if (in_array($role->id, $fundamental_roles_ids)){
            return ["error" => "Remove this role from the fundamental roles in the settings."];
        }
        try {
            $role->delete();
            return ["success" => "Role deleted successfully."];
        } catch (\Exception $ex) {
            //return ['error' => $ex->getMessage()];
            return ['error' => 'Something went wrong.'];
        }
    }

    /**
     * Define the roles authority.
     *
     * @return \Illuminate\Http\Response
     */
    public function editRolesAuthority()
    {
        //check permissions
        if(userDetails('logged','role')['authority'] != 1){
            abort(403);
        }
        $roles   =  Role::where('authority', '!=', 1)->orderBy('authority', 'ASC')->get();
        return view("cp.roles.rolesAuthority", compact('roles'));
    }

    /**
     * Define the roles authority.
     *
     * @return \Illuminate\Http\Response
     */
    public function updateRolesAuthority(Request $request)
    {
         //check permissions
        if(userDetails('logged','role')['authority'] != 1){
            abort(403);
        }
        //decode the json array sent by the sortable element
        $roles_order=json_decode($request->authority_order);
        
        for($i=0; $i<count($roles_order);$i++){
            $role= Role::findOrFail($roles_order[$i]);
            //start authority from 2 to avoid any role from being a superAdmin
            $role->authority = $i+2;
            $role->save();
        }
        return ["Roles order was updated successfully."];
    }

    /**
     * Process inserting and updating the roles .
     *
     * @param    $methodName
     * @return   $role response
     */
    protected function process(Role $role, $request){
        $role->name = $request->name;
        $role->permissions = $request->permissions;
        //the authority of the role is defined as the default value of the field in the DB 
        $role->save();
        return $role;
    }


    /**
     * Get the forms validation rules by method name.
     *
     * @param    $methodName
     * @return   array of rules
     */
    protected function getRules($methodName){
        switch($methodName){
            case "storeAndUpdate":
                return $rules = [
                    'name'          => 'required',
                    'permissions'   => 'required|array|min:1',
                ];
            break;
            case "storeCustomPermisssion":
                $inferior_roles = Role::where('authority', '>', userDetails("logged", 'role')['authority'])
                            ->get()
                            ->pluck("id");
                $site_settings = SiteSetting::first();
                return $rules = [
                    'user_id'      => [
                        'required',
                        Rule::exists('users', 'id')->where(function ($query) use($inferior_roles, $site_settings) {
                            
                            $query->whereIn('role_id', $inferior_roles)->where('role_id', '!=', $site_settings->students_role_id);
                        }),
                        'unique:users_additional_permissions,user_id'
                    ],
                    'permissions'   => 'required|array|min:1',
                ];
            break;
            case "updateCustomPermisssion":
                return $rules = [
                    'permissions'   => 'required|array|min:1',
                ];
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
     * @return   a text mesages
     */
    protected function getMessages($methodName){
        switch($methodName){
            case "storeAndUpdate":
                return $messages = [
                    'name.required' => 'Please enter the name of the role.',
                    'permissions.required' => 'Please assign at least one permission.',
                    'permissions.min' => 'Please assign at least one permission.',
                    'permissions.array' => 'Please assign at least one permission.',
                ];
            break;
            case "storeCustomPermisssion":
                return $messages = [
                    'user_id.required' => 'Please select the employee.',
                    'user_id.unique' => 'This employee already has custom permissions.',
                    'permissions.required' => 'Please assign at least one permission.',
                    'permissions.min' => 'Please assign at least one permission.',
                    'permissions.array' => 'Please assign at least one permission.',
                ];
            break;
            case "updateCustomPermisssion":
                return $messages = [
                    'permissions.min' => 'Please assign at least one permission.',
                    'permissions.array' => 'Please assign at least one permission.',
                ];
            break;
            case "delete":
                $messages = [
                    
                ];
                return $messages;
            break;
        }
        

    }

}
