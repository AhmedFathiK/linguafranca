@extends('layouts.admin-master', ['jquery_ui'=> true])
@section('css')
    <style>
        #roles{
            padding: 10px;
        }
        .role {
            background-color: #eee;
            margin: 10px 0px;
            border: 1px solid #ddd;
            padding: 10px;
            cursor:grab;
        }
        .role:active {
            cursor: grabbing;
        }
        .role_placeholder{
            padding: 10px;
            background-color: rgb(207, 207, 198);
        }
    </style>
@endsection

@section('page-header')
<div class="breadcrumb-header justify-content-between">
    <div class="my-auto">
        <div class="d-flex">
            <h4 class="content-title mb-0 my-auto">Roles</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ Authority </span>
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
                    <div class="card-body">
                        <div class="row" id="roles">
                            @foreach ($roles as $role)
                                <div id="{{$role['id']}}" class="col-12 role">
                                    {{$role['name']}}
                                </div>
                            @endforeach
                        </div>
                        <div class="row">
                            <div class="col-12" style="margin-top: 5px; ">
                                <span id="state" style="text-align: center;"></span>
                            </div>
                        </div>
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
        $( "#roles" ).sortable( {
            placeholder: "role_placeholder",
            forcePlaceholderSize: true,
            stop: function ( event, ui ) {
                $("#state").html('<span class="spinner-border spinner-border-lg"></span><span class="sr-only">Loading...</span>');
                $.ajax({
                    url:"{{route('update.roles.authority')}}",
                    type: "post",
                    data: {
                        '_token':'{{csrf_token()}}',
                        'authority_order':JSON.stringify($("#roles").sortable("toArray"))
                    },
                    success: function(response){
                        $("#state").html('');
                        toastr.success(response);
                    },
                    error: function(response){
                        console.log(response);
                        toastr.error("Failed to update.");
                        $("#state").html('');
                    }
                });
            }
        } );
        $( "#roles" ).disableSelection();
        ////////////////////////////////////////////////////////////////////////

    })


    

    
</script>
@endsection
