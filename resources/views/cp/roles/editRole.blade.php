@extends('layouts.admin-master')

@section('css')
    <style>
        .permissions-category{
            padding: 10px
        }
        .permissions-category .card{
            height: 100%;
            margin-bottom: 10px; 
        }
    </style>
@endsection

@section('page-header')
<div class="breadcrumb-header justify-content-between">
    <div class="my-auto">
        <div class="d-flex">
            <h4 class="content-title mb-0 my-auto">Roles</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ {{$role->name}} </span>
        </div>
    </div>
    <div class="d-flex my-xl-auto right-content"></div>
</div>
@endsection

@section('content')
    <!-- Main content -->
    <div class="content-container">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <!-- /.card-header -->
                    <div class="card-body table-responsive">
                        <form action="/admincp/roles" id="role" enctype="multipart/form-data" method="post">
                            @method('PATCH')
                            @csrf
                            <div class="form-group">
                                <label>Name</label>
                                <input name="name" value="{{$role['name']}}" id="name" type="text" class="form-control" placeholder="Enter the name of this role." required="required">
                            </div>
                            <label>Permissions</label>
                            <div class="row">
                                @foreach ($permissions as $category => $cat_permissions)
                                    <div class="col-12 col-sm-6 col-lg-4 col-xl-3 permissions-category">
                                        <div class="card">
                                            <div class="card-body">
                                                <h4>{{ucwords($category)}}</h4>
                                                @foreach ($cat_permissions as $key => $name)
                                                    @if (in_array($key, $role->permissions))
                                                        <div class="custom-control custom-checkbox">
                                                            <input id="{{$key}}" name="permissions[]"  type="checkbox" value="{{$key}}" class="custom-control-input" checked>
                                                            <label class="custom-control-label d-flex justify-content-start" for="{{$key}}">{{$name}}</label>
                                                        </div>
                                                    @else
                                                        <div class="custom-control custom-checkbox">
                                                            <input id="{{$key}}" name="permissions[]"  type="checkbox" value="{{$key}}" class="custom-control-input">
                                                            <label class="custom-control-label d-flex justify-content-start" for="{{$key}}">{{$name}}</label>
                                                        </div>
                                                    @endif
                                                        
                                                @endforeach
                                                
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <input type="submit" value="Submit" class="btn btn-primary btn-block" >
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div><!-- /.container-fluid -->
    <!-- /.content -->
@endsection

@section('js')
<script>
    $().ready(function(){
        $("#role").submit(function(event){
            event.preventDefault();
            $( 'button[type=submit], input[type=submit]' ).prop( 'disabled', true );
			$( 'button[type=submit], input[type=submit]' ).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>' );
            $.ajax({
                url:'/admincp/roles/{{$role["id"]}}',
                type:"post",
                data:  new FormData(this),
                contentType: false,
                processData:false,
                success:function(Messages){
                    console.log(Messages);
                    for (var key in Messages) {
                        if (Messages[key]== "The role was updated successfully."){
                            toastr.success(Messages[key]);
                            
                        }else{
                            toastr.error(Messages[key]);
                        }
                    }
                    $( 'button[type=submit], input[type=submit]' ).prop( 'disabled', false );
					$( 'button[type=submit], input[type=submit]' ).html("Submit" );
                    
                } ,
                error: function(XMLHttpRequest, textStatus, errorThrown) {
                    toastr.error("Failed to create the role.");
                    $( 'button[type=submit], input[type=submit]' ).prop( 'disabled', false );
					$( 'button[type=submit], input[type=submit]' ).html("Submit" );
                } 
            })
        });

    })


    

    
</script>
@endsection
