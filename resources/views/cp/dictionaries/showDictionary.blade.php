@extends('layouts.admin-master',['datatable' => true, 'audio_player' => true])
@section('css')
    <style>
        .actionsIcons{
            text-align: center;
            min-width:50px;
        }
        td{
            text-align: center;
            
        }
        .jsgrid-table .highlight-others td{
            background: rgb(253, 209, 127);
            cursor: pointer !important;
        }
        .jsgrid-table .highlight-me td{
            background: rgb(155, 255, 155);
            cursor: pointer !important;
        }
        .jsgrid-cell{
            cursor: default !important;
            background-color: rgb(0, 0, 0);
        }
        .pointer-cursor{
            cursor: pointer !important;
        }
    </style>
@endsection
@section('content')
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">{{$dictionary->name}} Vocabulary</h1>
                    -(
                    <span><span style="display:inline-block;height: 10px;width:10px;background-color:rgb(155, 255, 155);"></span> Extended by you</span>
                    @if ($hasAbility['edit_dictionaries'])
                    <span><span style="display:inline-block;height: 10px;width:10px;background-color:rgb(253, 209, 127);"></span> Extended by others</span>
                    @endif
                    )
                    <span style="display: block">-(Double click to edit)</span>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{route('view.dictionaries')}}">Dictionaries</a></li>
                        <li class="breadcrumb-item active">{{$dictionary->name}}</li>
                    </ol>
                </div><!-- /.col -->
                
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
        
    </section>
    <!-- /.content-header -->
    
    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Vocab</h3>
                            @if ($hasAbility['edit_dictionaries'] or $hasAbility['extend_dictionaries'])
                                <button class="btn btn-info rounded-button float-right" data-toggle="modal" data-target="#vocabModal" data-process="new">
                                    Add a new word
                                </button>
                            @endif
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body table-responsive">
                            <table id="vocabTable" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>id</th>
                                        <th class="searchable">Word</th>
                                        <th class="searchable">Word Tybe</th>
                                        <th class="searchable">Definition</th>
                                        <th class="searchable">Translation</th>
                                        <th class="searchable">Example</th>
                                        <th class="searchable">Example Translation</th>
                                    </tr>
                                    <tr>
                                        <form autocomplete="off">
                                            <th></th>
                                            <th class="searchable"><input class="form-control" placeholder="Search Word" type="text"></th>
                                            <th class="searchable"><input class="form-control" placeholder="Search Word Type" type="text"></th>
                                            <th class="searchable"><input class="form-control" placeholder="Search Definition" type="text"></th>
                                            <th class="searchable"><input class="form-control" placeholder="Search Translation" type="text"></th>
                                            <th class="searchable"><input class="form-control" placeholder="Search Example" type="text"></th>
                                            <th class="searchable"><input class="form-control" placeholder="Search Example Translation" type="text"></th>
                                        </form>
                                    </tr>
                                    
                                </thead>
                                <tbody>

                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th>id</th>
                                        <th class="searchable">Word</th>
                                        <th class="searchable">Word Tybe</th>
                                        <th class="searchable">Definition</th>
                                        <th class="searchable">Translation</th>
                                        <th class="searchable">Example</th>
                                        <th class="searchable">Example Translation</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        <!-- /.card-body -->
                    </div>
                    <!-- /.card -->
                </div>
            </div>
            @if($hasAbility['edit_dictionaries'] or $hasAbility['extend_dictionaries'])
                <!--{{--word add-edit Modal--}}-->
                    <div class="modal fade" id="vocabModal" data-backdrop="static" tabindex="-1" role="dialog" aria-hidden="true">
                        <form  id="vocabForm" action="{{route('store.vocab', ['dictionary'=> $dictionary->id])}}" method="post">
                            @method('POST')
                            @csrf
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="VocabModalLabel">Vocab</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="container-fluid">
                                            <div class="row">
                                                <div class="col-6 form-group">
                                                    <Label for="word">Word: </Label> 
                                                    <audio id="word_audio" class="custom-player"></audio>
                                                    <input name="word" id="word" type="text" class="form-control" required>
                                                </div> 
                                                <div class="col-6 form-group">
                                                    <Label for="word_type">Type:</Label>
                                                    <select name="word_type" id="word_type" class="selectpicker">
                                                        @foreach (Config('global.parts_of_speech') as $item)
                                                            <option value="{{$item}}">{{ucwords($item)}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-12 form-group">
                                                    <label for="">Definition:</label>
                                                    <textarea name="definition" id="word_definition" class="form-control" rows="3"></textarea>
                                                </div>
                                                <div class="col-6 form-group">
                                                    <Label for="word_translation">Translation:</Label>
                                                    <input name="word_translation" id="word_translation" type="text" class="form-control">
                                                </div>
                                                <div class="col-6 form-group">
                                                    <Label for="word_example">Example:</Label>
                                                    <audio id="example_audio" class="custom-player"></audio>
                                                    <input name="word_example" id="word_example" type="text" class="form-control">
                                                </div>
                                                <div class="col-6 form-group">
                                                    <Label for="word_example_translation">Example Translation:</Label>
                                                    <input name="word_example_translation" id="word_example_translation" type="text" class="form-control">
                                                </div>
                                                
                                                <div class="col-6 form-group" id="state_select">
                                                    <Label for="state">Add to dictionary:</Label>
                                                    <select name="state" id="state"  class="form-control selectpicker" required>
                                                        <option value="1" selected>Yes</option>
                                                        <option value="0">No</option>
                                                    </select>
                                                </div>
                                                <div class="col-6 form-group">
                                                    <label>Image:</label>
                                                    <input name="image" id="image_uploader" class="form-control-file" type="file" onchange="readURL(this);" accept="image/png, image/jpeg">
                                                    <div class="form-check" id="delete_word_image_form_check">
                                                        <input class="form-check-input" name="delete_word_image" type="checkbox" value="1" id="delete_word_image">
                                                        <label class="form-check-label" for="delete_word_image">
                                                            Delete Image
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="col-6 form-group text-center">
                                                    <img id="image-preview" class="d-block" style="width: 100px;height:100px" src="{{noImage()}}" alt="Word image preview">
                                                    
                                                </div>
                                                
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button id="closeVocabModal" type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                        <button id="vocabSubmitBtn" type="submit" class="btn btn-primary" onclick="">Create</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                <!--{{--/word add-edit Modal--}}-->
                <!--{{--word delete Modal--}}-->
                    <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="ModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="ModalLabel">Delete</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <form id="delete_word" method="POST" >
                                    <div class="modal-body">
                                        Are you sure you want to delete the word "<span id="word_name"></span> permenantly"?
                                        <p>To make sure you understand this process please agree to the following</p>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="" id="lessons_word" required>
                                            <label class="form-check-label" for="lessons_word">
                                                The word will be deleted from all the lessons.
                                            </label>
                                        </div> 
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="" id="questions_word" required>
                                            <label class="form-check-label" for="questions_word">
                                                The word will be deleted from all the questions.
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="" id="students_word" required>
                                            <label class="form-check-label" for="students_word">
                                                The word will be deleted from all of students learned vocabulary.
                                            </label>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button id="close_delete_modal" type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                        
                                            @method('DELETE')
                                            @csrf
                                            <input type="hidden" id="word_delete_id" name="word_delete_id">
                                            <input type="hidden" id="word_delete_index" name="word_delete_index">
                                            <button id="confirm_deletion" type="submit" class="btn btn-danger">Delete</button>
                                        
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                <!--{{--/word delete Modal--}}-->
            @endif
        </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
@endsection
@section('js')
    
    <script>  
        $(document).ready(function(){
            //{{--############################# <tables_options> #############################--}}
                var table = $('#vocabTable').DataTable({
                    orderCellsTop: true,
                    "processing": true,
                    search: {
                        return: true
                    },
                    "serverSide": true,
                    "lengthMenu": [[10,20,50,100], ["10", "20", "50", "100"]],
                    "order": [[ 0, "asc" ]],
                    autoWidth: false,
                    ajax:{
                        url:"{{route('show.dictionary.vocab.ajax', ['dictionary'=>$dictionary->id])}}",
                        dataSrc: "data",
                        type:"post",
                        data:{
                            "_token": "{{csrf_token()}}"
                        }
                    },
                    
                    "columns":[
                        {
                            data: 'id',
                            render: function ( data, type, row ) {
                                @if (!$hasAbility["edit_dictionaries"])
                                    var extended_user_word_buttons = "";
                                    if (row.native == "0" && row.creator_id == "{{session()->get('user')}}"){
                                        extended_user_word_buttons =  '' +
                                                    '<a data-wordid="'+data+'" data-process="edit" data-toggle="modal" data-target="#vocabModal" href="javascript:void(0)" title="Edit The Word">'+
                                                        '<span class="fa-stack" style="vertical-align: top;">'+
                                                            '<i class="fas fa-circle fa-stack-2x"></i>'+
                                                            '<i  class="fas fa-edit fa-stack-1x"></i>'+
                                                        '</span>'+
                                                    '</a> '+
                                                    '<a href="javascript:void(0)" data-toggle="modal" data-target="#deleteModal" data-wordid="'+data+'" title="Delete The Word">'+
                                                    '<span class="fa-stack" style="vertical-align: top;">'+
                                                        '<i class="fas fa-circle fa-stack-2x"></i>'+
                                                        '<i class="fas fa-trash-alt fa-stack-1x"></i>'+
                                                    '</span>'+
                                                '</a>';
                                    } 
                                @endif

                                var buttons = ''
                                            @if ($hasAbility["edit_dictionaries"])
                                                +'<a data-wordid="'+data+'" data-process="edit" data-toggle="modal" data-target="#vocabModal" href="javascript:void(0)" title="Edit The Word">'+
                                                        '<span class="fa-stack" style="vertical-align: top;">'+
                                                            '<i class="fas fa-circle fa-stack-2x"></i>'+
                                                            '<i  class="fas fa-edit fa-stack-1x"></i>'+
                                                        '</span>'+
                                                    '</a> '+
                                                    '<a href="javascript:void(0)" data-toggle="modal" data-target="#deleteModal" data-wordid="'+data+'" title="Delete The Word">'+
                                                    '<span class="fa-stack" style="vertical-align: top;">'+
                                                        '<i class="fas fa-circle fa-stack-2x"></i>'+
                                                        '<i class="fas fa-trash-alt fa-stack-1x"></i>'+
                                                    '</span>'+
                                                '</a>'
                                            @else
                                                + extended_user_word_buttons
                                            @endif;
                                return buttons;
                            },
                            className: "actionsIcons",
                            title: 'Actions'
                        },
                        {
                            data: 'word',
                            title: 'Word'
                        },
                        {
                            data: 'wordtype',
                            title: 'Type'
                        },
                        {
                            data: 'definition',
                            title: 'Definition'
                        },
                        {
                            data: 'translation',
                            title: 'Translation'
                        },
                        {
                            data: 'example',
                            title: 'Example'
                        },
                        {
                            data: 'example_translation',
                            title: 'Example Translation'
                        },
                    ],
                    "columnDefs": [
                        {
                            "targets": [0],
                            "searchable": false,
                            "sortable":true,
                        }
                    ],
                    createdRow: function( row, data, dataIndex ) {
                        // Set the data attributes
                        $( row ).attr('data-image', data.image);
                        $( row ).attr('data-audio', data.audio);
                        $( row ).attr('data-exampleAudio', data.example_audio);
                        $( row ).attr('data-native', data.native);
                    }
                });
                $('#vocabTable thead tr:eq(1) th').each(function(i) {
                    $(this).css({"text-align":"center", "padding":"12px"});

                    $('input, select', this).on('keyup change', function(e) {
                        
                        if(e.keyCode == 13 || this.value == ""){
                            if (table.column(i).search() !== this.value) {
                                    table
                                    .column(i)
                                    .search(this.value)
                                    .draw();
                            }
                        }
                    });
                });
                $('div.dataTables_filter input', this).on('keyup change search', function(e) {
                    if(this.value == ""){
                        if (table.search() !== this.value) {
                                table
                                .search(this.value)
                                .draw();
                        }
                    }
                });
            //{{--############################# </tables_options> #############################--}}
            
            @if($hasAbility['edit_dictionaries'] or $hasAbility['extend_dictionaries'])
                /*{{--############################# Addind and editing words ############################--}}*/
                    // modal of adding and editing a timeline
                    $(document).on('show.bs.modal','#vocabModal', function (event) {
                        var button = $(event.relatedTarget); // Button that triggered the modal
                        var modal = $(this);
                        $("#image_uploader").val(null);
                        $("#delete_word_image").prop('checked', false);
                        if(button.data('process') == "new"){
                            $("#vocabForm").find('input[name="_method"]').val("Post");
                            $("#vocabForm").attr('action', "{{route('store.vocab', ['dictionary' => $dictionary->id])}}");
                            $("#word").val("");
                            $("#word_definition").val("");
                            $("#word_translation").val("");
                            $("#word_example").val(example);
                            $("#word_example_translation").val("");
                            $("#image-preview").attr('src', "{{noImage()}}");
                            $("#delete_word_image_form_check").hide();
                            $("#word_audio").attr('src', "");
                            $("#word_audio").closest(".custom-player-container").hide();
                            $("#example_audio").attr('src', "");
                            $("#example_audio").closest(".custom-player-container").hide();
                            $("#state").val(1).trigger("change");
                            $("#vocabSubmitBtn").html("Add");
                        }else if (button.data('process') == "edit"){
                            var word_id             = button.data('wordid'); // Extract info from data-* attributes
                            var word                = $("#word_"+ word_id + " td:eq(1)").html();
                            var wordtype            = $("#word_"+ word_id + " td:eq(2)").html();
                            var definition          = $("#word_"+ word_id + " td:eq(3)").html();
                            var translation         = $("#word_"+ word_id + " td:eq(4)").html();
                            var word_image          = $("#word_"+ word_id).data("image");
                            var example             = $("#word_"+ word_id + " td:eq(5)").html();
                            var example_translation = $("#word_"+ word_id + " td:eq(6)").html();
                            var word_state          = $("#word_"+ word_id).data("native");
                            var word_audio          = $("#word_"+ word_id).data("audio");
                            var example_audio       = $("#word_"+ word_id).data("exampleaudio");
                            $("#vocabForm").find('input[name="_method"]').val("Patch");
                            $("#vocabForm").attr('action', "/admincp/dictionaries/{{$dictionary->id}}/vocab/"+ word_id);
                            $("#word_type").val(wordtype).trigger("change");
                            $("#word").val(word);
                            $("#word_definition").val(definition);
                            $("#word_translation").val(translation);
                            $("#word_example").val(example);
                            $("#word_example_translation").val(example_translation);
                            
                            if(word_image){
                                $("#image-preview").attr('src', word_image);
                                $("#delete_word_image_form_check").show();
                            }else{
                                $("#image-preview").attr('src', "{{noImage()}}");
                                $("#delete_word_image_form_check").hide();
                            }
                            if(word_audio){
                                $("#word_audio").attr('src', word_audio);
                                $("#word_audio").closest(".custom-player-container").show();
                            }else{
                                $("#word_audio").attr('src', "");
                                $("#word_audio").closest(".custom-player-container").hide();
                            }
                            if(example_audio){
                                $("#example_audio").attr('src', example_audio);
                                $("#example_audio").closest(".custom-player-container").show();
                            }else{
                                $("#example_audio").attr('src', "");
                                $("#example_audio").closest(".custom-player-container").hide();
                            }
                            $("#state").val(word_state).trigger("change");
                            $("#vocabSubmitBtn").html("Update");
                        }
                    });

                    $("#vocabForm").submit(function(event){
                        event.preventDefault();
                        var submitButton = $(this).find( 'button[type=submit], input[type=submit]');
                        submitButton.prop( 'disabled', true );
                        var buttonText = submitButton.text();
                        submitButton.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>' );
                        $.ajax({
                            url: $(this).attr('action'),
                            type: 'post',
                            data: new FormData(this),
                            contentType: false,
                            processData: false,
                            success:function(Messages){
                                for (var key in Messages) {
                                    if (key == "success"){//{{--if there is no error--}}
                                        toastr.success(Messages[key]);
                                        submitButton.prop( 'disabled', false );
                                        submitButton.html(buttonText);
                                        $('#vocabTable').DataTable().ajax.reload(null, false);
                                        $("#closeVocabModal").click();
                                    }else if (key == "error") {//{{--if there is a handeled error--}}
                                        toastr.error(Messages[key]);
                                        submitButton.prop( 'disabled', false );
                                        submitButton.html(buttonText);
                                    }else if(key != "success" && key != "error" && key != "data"){//{{--if there is another validation error or an unhandeled one--}}
                                        toastr.error(Messages[key]);
                                        submitButton.prop( 'disabled', false );
                                        submitButton.html(buttonText);
                                    }
                                }
                            },
                            error: function(XMLHttpRequest, textStatus, errorThrown) {
                                toastr.error("Failed to complete the process.");
                                submitButton.prop( 'disabled', false );
                                submitButton.html(buttonText);
                            } 
                        })
                    });


                /*{{--############################# End Addind and editing words ############################--}}*/
                
                    
                
                /*{{--############################# Deleting words ############################--}}*/
                    $('#deleteModal').on('show.bs.modal', function (event) {
                        var button = $(event.relatedTarget); // Button that triggered the modal
                        var word_id = button.data('wordid'); // Extract info from data-* attributes
                        var word_index = button.data('wordindex'); // Extract info from data-* attributes
                        var word = $("#word_"+ word_id + " td:eq(1)").html();
                        var modal = $(this);
                        
                        modal.find('#word_name').html(word);
                        modal.find('.modal-footer #word_delete_id').val(word_id);
                        modal.find('form').trigger('reset');
                        modal.find('form').attr('action', "/admincp/dictionaries/{{$dictionary->id}}/vocab/" + word_id);
                    })
                    $("#delete_word").submit(function(event){
                        event.preventDefault();
                        var submitButton = $(this).find( 'button[type=submit], input[type=submit]');
                        submitButton.prop( 'disabled', true );
                        var buttonText = submitButton.text();
                        submitButton.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>' );
                        $.ajax({
                            url:"/admincp/dictionaries/{{$dictionary->id}}/vocab/" + $("#word_delete_id").val(),
                            type: 'post',
                            data: {
                                '_token':'{{csrf_token()}}',
                                '_method': 'DELETE'
                                },
                            success: function(Messages){
                                for (var key in Messages) {
                                    if (key == "success"){//{{--if there is no error--}}
                                        toastr.success(Messages[key]);
                                        submitButton.prop( 'disabled', false );
                                        submitButton.html(buttonText);
                                        $('#vocabTable').DataTable().ajax.reload(null, false);
                                        $("#close_delete_modal").click();
                                    }else if (key == "error") {//{{--if there is a handeled error--}}
                                        toastr.error(Messages[key]);
                                        submitButton.prop( 'disabled', false );
                                        submitButton.html(buttonText);
                                    }else if(key != "success" && key != "error" && key != "data"){//{{--if there is another validation error or an unhandeled one--}}
                                        toastr.error(Messages[key]);
                                        submitButton.prop( 'disabled', false );
                                        submitButton.html(buttonText);
                                    }
                                }

                                submitButton.prop( 'disabled', false );
                                submitButton.html('Delete');
                            },
                            error: function(XMLHttpRequest, textStatus, errorThrown) {
                                toastr.error("Failed to complete the process.");
                                submitButton.prop( 'disabled', false );
                                submitButton.html(buttonText);
                            } 
                        });
                    });
                /*{{--############################# End Deleting words ############################--}}*/
            @endif
        })
        @if($hasAbility['edit_dictionaries'] or $hasAbility['extend_dictionaries'])
            //{{--############################# <show_course_uploaded_image> #############################--}}
                function readURL(input, previewInput) {
                    if (input.files && input.files[0]) {
                        var reader = new FileReader();
                        reader.onload = function (e) {
                            $('#image-preview').attr('src', e.target.result);
                        };
                        reader.readAsDataURL(input.files[0]);
                    }
                }
            //{{--############################# </show_course_uploaded_image> #############################--}}
        @endif
    </script>

    
@endsection