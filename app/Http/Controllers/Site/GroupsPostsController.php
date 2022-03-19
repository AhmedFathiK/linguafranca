<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Models\GroupsPost;
use App\Models\GroupsPostsComment;
use App\Models\GroupsPostsCommentsLikes;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use stdClass;

class GroupsPostsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created post.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function addPost(Request $request, Group $group)
    {
        $user_id = session()->get("user");

        if(!hasAbility("add_foreign_groups_posts")){
            if ($group->instructor_id != $user_id) {
                return["error" => "Access denied."];
            }
            
        }
        ############################### <validation-of-the-form-fields> ############################
            $rules = $this->getRules('AddAndUpdatePosts');
            $messages = $this->getMessages('AddAndUpdatePosts');
            $validator = Validator::make($request->all(), $rules,$messages);
            if($validator->fails()){
                return $validator->errors();
            }
        ##############################</validation-of-the-form-fields>############################
        try {
            $post = new GroupsPost($request->toArray());
            $post->creator_id = $user_id;
            $post->updated_by = $user_id;
            $post->group_id = $group->id;
            $post->save();
            if($request->file() and $request->file('image')) {
                $filePath                   = $request->file('image')->storeAs('groups/posts/imgs/'.date("Y-M-d"),$post->id . ".png",'public_uploads');
                $post->image              = '/public/uploads/groups/posts/imgs/'.date("Y-M-d")."/". $post->id . ".png";
                $post->save();
            }
        } catch (\Exception $ex) {
            //throw $ex;
            return ["error" => $ex->getMessage()];
            return ["error" => "Something went wrong."];
        }
        return ["success" => "Post Published Successflly."];
    }

    /**
     * return the comments of a group post.
     *
     * @param  \App\Models\GroupsPost  $groupsPost
     * @return \Illuminate\Http\Response
     */
    public function getComments(Group $group, GroupsPost $post, $newer_than = 0)
    {
        //get the comments of the post
        $comments = GroupsPostsComment::where("post_id", $post->id)
        ->where("id", ">", $newer_than)
        ->with("creator:id,first_name,surname,avatar")
        ->orderBy("id")
        ->get();
        //get all the ids of all the comments liked by the current user in this post so that I can get whether he liked each comment or not
        $current_user_liked_comments = GroupsPostsCommentsLikes::where("post_id", $post->id)
            ->where("creator_id", session()->get('user'))
            ->get();

        foreach ($comments as  $key => $comment) {
            //add the creator info to the main comment object
            $comments[$key]->avatar = $comment->creator->avatar;
            if($comment->creator->id == session()->get('user')){
                $comments[$key]->fullname = "You";
                $comments[$key]->created_by_current_user = true;
            }else{
                $comments[$key]->fullname = $comment->creator->FullName;
            }

            //check if the current user has liked this comment
            if($current_user_liked_comments->contains("comment_id", $comment->id)){
                $comments[$key]->user_has_liked = true;
            }

            //cast the mentions  to an array and check if it has at least one mention
            if($comment->mentions and count((array)$comment->mentions) > 0){
                //get mentions users fullnames
                $mentions_ids = collect($comment->mentions)->keys();
                $mentions_users = User::select("id", "first_name", "surname")->whereIn("id", $mentions_ids)->get();
                $mentions = [];
                //replace mentions ids with users names
                foreach ($mentions_users as $user) {
                    $mentions[$user->id]= $user->FullName;
                    $comments[$key]->comment = str_replace("@".$user->id, "@". $user->FullName, $comments[$key]->comment);
                }
                $comment->mentions = $mentions;
            }
            //remove nested creator info object because I put its info into the main comment object
            unset($comments[$key]['creator']);
        }
        $response = new Collection;
        $response->put("comments", $comments);
        //these will be used to check for new comments of other users to show on adding any new comment by the current user
        $response->put("post_id", $post->id);

        $response->put("comments_count", GroupsPostsComment::where("post_id", $post->id)->count());
        if(count($comments) > 0){
            $response->put("last_comment_id", $comments->last()->id);
        }else{
            $response->put("last_comment_id", 0);
        }
        return $response;
    }    
    
    /**
     * Store a comment.
     *
     * @param  \App\Models\GroupsPost  $groupsPost
     * @return \Illuminate\Http\Response
     */
    public function addComment(Request $request, Group $group, GroupsPost $post)
    {
        ############################### <validation-of-the-form-fields> ############################
        $rules = $this->getRules('AddAndUpdateComments');
        $messages = $this->getMessages('AddAndUpdateComments');
        $validator = Validator::make($request->all(), $rules,$messages);
        if($validator->fails()){
            return $validator->errors();
        }
        if ($request->parent){
            $parent_comment = GroupsPostsComment::find($request->parent);
            if(!$parent_comment){
                return ["error"=> "You can't reply to this comment."];
            }
        }
        ##############################</validation-of-the-form-fields>############################

        try {
            $comment = new GroupsPostsComment;
            $comment->comment = $request->comment;
            $comment->post_id = $post->id;
            $comment->creator_id = Auth::id();
            $comment->updated_by = Auth::id();
            $comment->parent = $request->parent;
            $comment->is_new = 1;
            if($request->mentions){
                $comment->mentions = $request->mentions;
            }
            $comment->save();
            $comment->fullname = "You";
            $comment->avatar = Auth::user()->avatar;
            $comment->mentions = $comment->mentions;
            
            return response()->json([
                "success"   =>  "The comment has been added successfully.",
                "new_comments"   =>  $this->getComments($group, $post, $request->last_comment_id)
            ]);
        } catch (\Exception $ex) {

            //return ["error" => $ex->getMessage()];
            return ["error" => "Something went wrong."];
        }
        
    }

    /**
     * update a comment.
     *
     * @param  \App\Models\GroupsPost  $groupsPost
     * @return \Illuminate\Http\Response
     */
    public function updateComment(Request $request, Group $group, GroupsPost $post, GroupsPostsComment $comment)
    {
        $user_id = session()->get('user');
        //check the link
        if($group->id != $post->group_id or $comment->post_id != $post->id){
            abort(404);
        }
        //check permissions
        if($comment->creator_id != $user_id and $group->instructor_id != $user_id){
            if(!hasAbility("edit_foreign_group_posts")){
                return ["You don't have sufficient permissions to perform this action."];
            }
        }
        ############################### <validation-of-the-form-fields> ############################
        $rules = $this->getRules('AddAndUpdateComments');
        $messages = $this->getMessages('AddAndUpdateComments');
        $validator = Validator::make($request->all(), $rules,$messages);
        if($validator->fails()){
            return $validator->errors();
        }
        ##############################</validation-of-the-form-fields>############################
        try {
            $comment->comment = $request->comment;
            $comment->updated_by = Auth::id();
            if($request->mentions){
                $comment->mentions = $request->mentions;
            }
            $comment->save();
            $comment->fullname = $request->fullname;
            return response()->json([
                "success"   =>  "The comment has been updated successfully.",
                "comment"   =>  $comment
            ]);
        } catch (\Exception $ex) {

            //return ["error" => $ex->getMessage()];
            return ["error" => "Something went wrong."];
        }
        
    }

    /**
     * Store a comment likes.
     *
     * @param  \App\Models\GroupsPost  $groupsPost
     * @return \Illuminate\Http\Response
     */
    public function commentLikes(Request $request, Group $group, GroupsPost $post, GroupsPostsComment $comment)
    {
        $user_id = session()->get('user');
        //check the link
        if($group->id != $post->group_id or $comment->post_id != $post->id){
            abort(404);
        }

        ############################### <validation-of-the-form-fields> ############################
        $rules = $this->getRules('commentLikes');
        $messages = $this->getMessages('commentLikes');
        $validator = Validator::make($request->all(), $rules,$messages);
        if($validator->fails()){
            return $validator->errors();
        }
        ##############################</validation-of-the-form-fields>############################
        
        try {
            

            if($request->user_has_liked == "true"){
                $comment->likes++;
                $user_has_liked = new GroupsPostsCommentsLikes;
                $user_has_liked->creator_id = session()->get('user');
                $user_has_liked->post_id = $post->id;
                $user_has_liked->comment_id = $comment->id;
                $user_has_liked->save();
            }else{
                $comment->likes--;
                GroupsPostsCommentsLikes::where("comment_id", $comment->id)->where("creator_id", session()->get('user'))->delete();
            }
            $comment->timestamps = false;
            $comment->save();
            $comment->fullname = $request->fullname;
            return response()->json([
                "success"   =>  "Done successfully.",
                "comment"   =>  $comment
            ]);
        } catch (\Exception $ex) {
            //return ["error" => $ex->getMessage()];
            return ["error" => "Something went wrong."];
        }
        
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\GroupsPost  $groupsPost
     * @return \Illuminate\Http\Response
     */
    public function edit(GroupsPost $groupsPost)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\GroupsPost  $groupsPost
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, GroupsPost $groupsPost)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\GroupsPost  $groupsPost
     * @return \Illuminate\Http\Response
     */
    public function destroy(GroupsPost $groupsPost)
    {
        //
    }    
    
    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\GroupsPost  $groupsPost
     * @return \Illuminate\Http\Response
     */
    public function destroyComment(Request $request, Group $group, GroupsPost $post, GroupsPostsComment $comment)
    {
        $user_id = session()->get('user');
        //check the link
        if($group->id != $post->group_id or $comment->post_id != $post->id){
            abort(404);
        }
        //check permissions
        if($comment->creator_id != $user_id and $group->instructor_id != $user_id){
            if(!hasAbility("edit_foreign_group_posts")){
                return ["You don't have sufficient permissions to perform this action."];
            }
        }
        try {
            $comment->delete();
            return [
                "success" => "The comment has been deleted successfully.",
                "comments_count" => GroupsPostsComment::where("post_id", $post->id)->count(),
                "post_id" => $post->id
            ];
        } catch (\Exception $ex) {
            return ["error" => $ex->getMessage()];
            return ["error" => "Something went wrong."];
        }
        
    }
        /**
     * Get the forms validation rules by method name.
     *
     * @param  string $methodName
     * @return array
     */
    protected function getRules($methodName){
        switch($methodName){
            case "AddAndUpdatePosts":
                $rules = [
                    'sticky'            =>  'boolean',
                    'allow_comments'    =>  'boolean',
                    'post_text'         =>  'required|max:10000',
                    'image'             =>  'mimes:jpg,jpeg,bmp,png|max:200',
                ];
                return $rules;
            break;
            case "AddAndUpdateComments":
                $rules = [
                    'comment'           =>  'required',
                    'last_comment_id'   =>  'required',
                ];
                return $rules;
            break;
            case "commentLikes":
                $rules = [
                    'likes'             =>  'required|numeric|min:0',
                ];
                return $rules;
            break;
        }
        
    }

    /**
     * Get the forms validation messages by method name.
     *
     * @param  string $methodName
     * @return array
     */
    protected function getMessages($methodName){
        switch($methodName){
            case "AddAndUpdatePosts":
                $messages = [
                    'sticky.boolean'            => 'Sticky field value is invalid.',
                    'allow_comments.boolean'    => 'Allow Comments field value is invalid.',
                ];
                return $messages;
            break;
            case "AddAndUpdateComments":
                $messages = [];
                return $messages;
            break;
            case "commentLikes":
                $messages = [];
                return $messages;
            break;
        }
        

    }
}
