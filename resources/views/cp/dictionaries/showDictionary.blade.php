@extends('cp.layouts.adminMaster')
@section('head')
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
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body table-responsive">
                            <div id="vocab_table"></div>
                        </div>
                        <!-- /.card-body -->
                    </div>
                    <!-- /.card -->
                </div>
            </div>
            @if($hasAbility['edit_dictionaries'] or $hasAbility['extend_dictionaries'])
            <!--{{--word add-edit Modal--}}-->
            <div class="modal fade" id="vocabAction" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="vocabActionLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="vocabActionLabel">Edit word</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div> 
                        <form action="#" id="vocab" data-action="add" data-word="" enctype="multipart/form-data" method="post">
                            <div class="modal-body">
                                @csrf
                                <input id="method" type="hidden" name="_method" value="post">
                                <input type="hidden" name="word_edit_id" id="word_edit_id" value="">
                                <input type="hidden" name="dictionary_id" id="dictionary_id" value="{{$dictionary->id}}">
                                <div class="form-group">
                                    <label>Word</label>
                                    <input name="word" id="word" type="text" class="form-control" placeholder="Enter the word in Word." required="required">
                                </div>
                                <div class="form-group">
                                    <label>Type</label>
                                    <input name="wordtype" id="wordtype" type="text" class="form-control" placeholder="Enter the type of the word." required="required">
                                </div>
                                <div class="form-group">
                                    <label>Definition</label>
                                    <textarea name="definition" id="definition" class="form-control" placeholder="Enter a definition of the word."></textarea>
                                </div>
                                <div class="form-group">
                                    <label>Translation</label>
                                    <input name="translation" id="translation" type="text" class="form-control" placeholder="Enter the word equivalent in Translation." required="required">
                                </div>
                                @if($hasAbility['edit_dictionaries'])
                                <div class="form-group" id="native_box">
                                    <label>Add to the dictionary?</label>
                                    <select id="native" name="native" class="form-control" required>
                                        <option value="" disabled>Select an answer</option>
                                        <option value="0" selected>No</option>
                                        <option value="1">Yes</option>
                                    </select>
                                </div>
                                <div class="form-group" id="creator_box">
                                    <label>Created_by</label>
                                    <div id="creator" class="form-control">Loading...</div>
                                </div>
                                @endif
                            </div>  
                            <div class="modal-footer">
                                <button id="submit" type="submit" class="btn btn-success">Add</button>
                            </div>
                        </form>
                    </div>
                </div>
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
                        <div class="modal-body">
                            Are you sure you want to delete the word "<span id="word_name"></span>"?
                        </div>
                        <div class="modal-footer">
                            <button id="close_modal" type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                            <form id="delete_word" method="POST" >
                                @method('DELETE')
                                @csrf
                                <input type="hidden" id="word_delete_id" name="word_delete_id">
                                <input type="hidden" id="word_delete_index" name="word_delete_index">
                                <button id="confirm_deletion" type="submit" class="btn btn-danger">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!--{{--/word delete Modal--}}-->
            @endif
        </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
@endsection
@section('js-codes')
    
    <script>  
        $(document).ready(function(){
            /*{{--############################# Showing words ############################--}}*/
            var vocabulary={!!$vocab!!};
            var db = {
                loadData: function(filter) {
                    return $.grep(vocabulary, function(vocabulary) {
                        return (!filter.word     || vocabulary.word.toUpperCase().indexOf(filter.word.toUpperCase()) == 0)
                            && (!filter.wordtype    || vocabulary.wordtype.toUpperCase().indexOf(filter.wordtype.toUpperCase()) > -1)
                            && (!filter.definition  || vocabulary.definition.toUpperCase().indexOf(filter.definition.toUpperCase()) > -1)
                            && (!filter.translation || vocabulary.translation.toUpperCase().indexOf(filter.translation.toUpperCase()) == 0)
                    });
                }
            };
            $("#vocab_table").jsGrid({
                width: "100%",
                filtering: true,
                sorting: true,
                paging: true,
                autoload: false,
                pageSize: 25,
                pageButtonCount: 5,
                deleteConfirm:false,
                @if($hasAbility['edit_dictionaries'] or $hasAbility['extend_dictionaries'])
                rowClick:function(args){
                    var item = args.item;
                    var $row = this.rowByItem(item);
                    $row.find('.delete').attr('data-wordIndex',vocabulary.findIndex(x => x.id === item.id));
                    $row.find('.delete').attr('data-wordId',args.item.id);
                },
                rowDoubleClick:function(word){
                    var edit_dictionaries = "{{$hasAbility['edit_dictionaries']}}";
                    if(!edit_dictionaries){
                        if(word.item.native=="0" && word.item.creator_id=={{session()->get('user')}}){
                            showModal("edit", word.item);
                        }
                    }else{
                        showModal("edit", word.item);
                    }
                },
                @endif
                controller: db,
                rowClass: function (item, itemIndex) //item is the data in a row, index is the row number.
                    {
                        var edit_dictionaries = "{{$hasAbility['edit_dictionaries']}}";
                        if(!edit_dictionaries){
                            if (item.native == "0" && item.creator_id == "{{session()->get('user')}}"){
                                return "highlight-me";
                            }
                        }else{
                            if (item.native == "0" && item.creator_id == "{{session()->get('user')}}"){
                                return "highlight-me";
                            }
                            if (item.native == "0" && item.creator_id != "{{session()->get('user')}}"){
                                return "highlight-others";
                            }
                        }
                        
                    },
                data: vocabulary,
                fields: [
                    { name: "id", type: "hidden", "visible": false},
                    { name: "creator_id", type: "hidden", "visible": false},
                    { name: "native", type: "hidden", "visible": false},
                    { name: "word", type: "text", width: 150, title: "Word", @if($hasAbility['edit_dictionaries']) css: "pointer-cursor" @endif},
                    { name: "wordtype", type: "text", width: 150, title: "Type", @if($hasAbility['edit_dictionaries']) css: "pointer-cursor" @endif},
                    { name: "definition", type: "textarea", width: 200, title: "Definition", @if($hasAbility['edit_dictionaries']) css: "pointer-cursor" @endif},
                    { name: "translation", type: "text",  width: 150, title: "Translation", @if($hasAbility['edit_dictionaries']) css: "pointer-cursor" @endif},
                    @if($hasAbility['edit_dictionaries'] or $hasAbility['extend_dictionaries'])
                    {
                        type: "control",
                        width: 70,
                        modeSwitchButton: false,
                        editButton: false,
                        deleteButton:false,
                        @if($hasAbility['edit_dictionaries'] or $hasAbility['extend_dictionaries'])
                        headerTemplate: function() {
                            return $('<button id="add_words" class="btn btn-success" >').attr("type", "button").text("Add")
                                    .on("click", function () {
                                        showModal("add", "");
                                    });
                        },
                        @endif
                        itemTemplate: function(value, item) {
                            var edit_dictionaries = "{{$hasAbility['edit_dictionaries']}}";
                            if(!edit_dictionaries){
                                if (item.native == "0" && item.creator_id == "{{session()->get('user')}}"){
                                    return $('<i style="color: red;" class="fas fa-trash-alt fa-2x delete" data-wordIndex="" data-wordID="" data-toggle="modal" data-target="#deleteModal"></i>');
                                } 
                            }else{
                                    return $('<i style="color: red;" class="fas fa-trash-alt fa-2x delete" data-wordIndex="" data-wordID="" data-toggle="modal" data-target="#deleteModal"></i>');
                            }
                        },
                        @if($hasAbility['edit_dictionaries']) 
                        css: "pointer-cursor" 
                        @endif
                        
                    }
                    @endif
                ]
            });
            //immediate search
            $(".jsgrid-grid-header .jsgrid-cell input[type='text']").on("input", function(){
                $("#vocab_table").jsGrid("search");
            });
            /*{{--############################# End Showing words ############################--}}*/
            @if($hasAbility['edit_dictionaries'] or $hasAbility['extend_dictionaries'])
                /*{{--############################# Addind and editing words ############################--}}*/
                $("#vocab").submit(function(event){
                    event.preventDefault();
                    var submitButton = $(this).find( 'button[type=submit], input[type=submit]');
                    submitButton.prop( 'disabled', true );
                    submitButton.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>' );
                    $.ajax({
                        url: $(this).attr('action'),
                        type:"post",
                        data:  new FormData(this),
                        contentType: false,
                        processData:false,
                        success:function(Messages){
                            for (var key in Messages) {
                                if (key == "success"){
                                    toastr.success(Messages[key]);
                                    if($('#vocab').attr('data-action') == "add"){
                                        /*{{--Add the result to the array of vocab (source of table data)--}}*/
                                        vocabulary.push(Messages["added_word"]);
                                        $("#vocab").trigger('reset');
                                    }else if($('#vocab').attr('data-action') == "edit"){
                                        /*{{--update the item in the array of vocab (source of table data)--}}*/
                                        vocabulary[$('#vocab').attr('data-word')] = Messages["updated_word"];
                                    }
                                    /*{{--refresh the table to show the updates--}}*/
                                    $("#vocab_table").jsGrid("loadData");
                                }else if(key != "added_word" && key != "updated_word" && key != "success"){
                                    toastr.error(Messages[key]);
                                }
                            }

                            submitButton.prop( 'disabled', false );
                            if($('#vocab').attr('data-action') == "add"){
                                submitButton.html("Add" );
                            }else if($('#vocab').attr('data-action') == "edit"){
                                submitButton.html("Update" );
                            }
                        },
                        error: function(XMLHttpRequest, textStatus, errorThrown) {
                            $( 'button[type=submit], input[type=submit]' ).prop( 'disabled', false );
                            if($('#vocab').attr('data-action') == "add"){
                                toastr.error("Failed to add the word.");
                                $( 'button[type=submit], input[type=submit]' ).html("Add" );
                            }else if($('#vocab').attr('data-action') == "edit"){
                                toastr.error("Failed to update the word.");
                                $( 'button[type=submit], input[type=submit]' ).html("Update" );
                            }
                        } 
                    })
                });
                function showModal(process, item){
                    $("#creator").html('Loading...');
                    if(process == "add"){
                        var form = $('#vocab');
                        form.attr('data-action', 'add');
                        form.attr('data-word', "");
                        form.attr('action', "/admincp/dictionaries/{{$dictionary->id}}/vocab");
                        $("#method").val('post');
                        $("#word_edit_id").val('');
                        $("#word").val('');
                        $("#translation").val('');
                        $("#definition").val('');
                        $("#vocabActionLabel").html('Add a word');
                        $("#wordtype").val('');
                        $("#native").val('');
                        $("#creator_box").hide();
                        $("#creator").html('');
                        $('#submit').html('Add');
                    }else if(process == "edit"){
                        $.ajax({
                            url: "/admincp/users/"+ item.creator_id,
                            type:"post",
                            data:{"_token":"{{csrf_token()}}"},
                            success:function($username){
                                $("#creator").html($username);
                            }
                        })
                        var form = $('#vocab');
                        form.attr('data-action', 'edit');
                        form.attr('data-word', vocabulary.findIndex(x => x.id === item.id));
                        form.attr('action', "/admincp/dictionaries/{{$dictionary->id}}/vocab/"+ item.id);
                        $("#method").val('patch');
                        $("#word_edit_id").val(item.id);
                        $("#word").val(item.word);
                        $("#translation").val(item.translation);
                        $("#definition").val(item.definition);
                        $("#vocabActionLabel").html('Edit a word');
                        $("#wordtype").val(item.wordtype);
                        $("#native").val(item.native);
                        $("#creator_box").show();
                        $('#submit').html('Update');
                    }
                    $('#vocabAction').modal('show');
                }
                /*{{--############################# End Addind and editing words ############################--}}*/

                /*{{--############################# Deleting words ############################--}}*/
                $('#deleteModal').on('show.bs.modal', function (event) {
                    var button = $(event.relatedTarget); // Button that triggered the modal
                    var word_id = button.data('wordid'); // Extract info from data-* attributes
                    var word_index = button.data('wordindex'); // Extract info from data-* attributes
                    var modal = $(this);
                    modal.find('#word_name').html(vocabulary[word_index].word);
                    modal.find('.modal-footer #word_delete_id').val(word_id);
                    modal.find('.modal-footer #word_delete_index').val(word_index);
                    modal.find('form').attr('action', "/admincp/dictionaries/{{$dictionary->id}}/vocab/" + $("#word_delete_id").val());
                })
                $("#delete_word").submit(function(event){
                    event.preventDefault();
                    var submitButton = $(this).find( 'button[type=submit], input[type=submit]');
                    submitButton.prop( 'disabled', true );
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
                                if (key == "success"){
                                    toastr.success(Messages[key]);
                                    vocabulary.splice($("#word_delete_index").val(),1);
                                    $("#vocab_table").jsGrid("loadData");
                                    $("#deleteModal").modal("hide");
                                }else {
                                    toastr.error(Messages[key]);
                                }
                            }

                            submitButton.prop( 'disabled', false );
                            submitButton.html('Delete');
                        },
                        error: function(XMLHttpRequest, textStatus, errorThrown){
                            toastr.error("ailed to delete the word");
                            submitButton.prop( 'disabled', false );
                            submitButton.html('Delete' );
                        }
                    });
                });
                /*{{--############################# End Deleting words ############################--}}*/
            @endif
        })
        
    </script>

    
@endsection