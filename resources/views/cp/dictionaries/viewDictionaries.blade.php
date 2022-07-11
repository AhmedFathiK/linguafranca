@extends('layouts.admin-master',['datatable' => true])
@section('css')
    <style>
        .actionsIcons{
            text-align: center;
            min-width:140px;
        }
        td{
            text-align: center;
            
        }
    </style>
@endsection
@section('content')
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Dictionaries</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                        <li class="breadcrumb-item active">Dictionaries</li>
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
                            <h3 class="card-title">Coruses table</h3>
                            @if ($hasAbility['add_dictionary'])
                            <a class="btn btn-primary float-right" href="{{route('create.dictionary')}}">
                                Create a new dictionary
                            </a>
                            @endif
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body table-responsive">
                            <table id="dictionaries" class="table table-bordered table-striped dataTable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th class="searchable">Name</th>
                                        <th class="searchable">Description</th>
                                        <th>Words</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    @foreach ($dictionaries as $dictionary)
                                        <tr id="dictionary_{{$dictionary['id']}}">
                                            <td>{{ $index++ }}</td>
                                            <td>{{ $dictionary->name}}</td>
                                            <td>{{$dictionary->description}}</td>
                                            <td>{{ $dictionary->vocab_count }}</td>
                                            <td class="actionsIcons">
                                                <a href="{{route('show.dictionary', ['dictionary'=> $dictionary->id])}}" title="Vocabulary">
                                                    <i style="color: dodgerblue;" class="fas fa-eye fa-2x"></i>
                                                </a>
                                                
                                                <a href="{{route('view.grammar.rules', ['dictionary'=> $dictionary->id])}}" title="Grammar">
                                                    <i style="color: rgb(73, 192, 89); " class="fas fa-spell-check fa-2x"></i>
                                                </a>

                                                <a href="{{route('view.questions', ['dictionary'=> $dictionary->id])}}" title="Questions">
                                                    <i style="color: rgb(243, 174, 25);" class="fas fa-question-circle fa-2x"></i>
                                                </a>
                                                {{-- @if ($hasAbility['edit_dictionaries'])
                                                    <a href="{{route('edit.dictionary', ['dictionary'=> $dictionary->id])}}">
                                                        <i style="color: rgb(73, 192, 89); " class="fas fa-edit fa-2x"></i>
                                                    </a>
                                                @endif --}}
                                                {{-- @if ($hasAbility['delete_dictionaries'])
                                                <a href="javascript:void(0)" data-toggle="modal" data-target="#deleteModal" data-dictionaryid="{{$dictionary['id']}}">
                                                    <i style="color: red;" class="fas fa-trash-alt fa-2x"></i>
                                                </a>
                                                @endif --}}
                                            </td>

                                        </tr>

                                    @endforeach

                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Description</th>
                                        <th>Words</th>
                                        <th>Actions</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        <!-- /.card-body -->
                    </div>
                    <!-- /.card -->
                </div>
            </div>
            {{-- @if ($hasAbility['delete_dictionaries'])
            <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Delete</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            Are you sure you want to delete the dictionary?
                        </div>
                        <div class="modal-footer">
                            <button id="close_modal" type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                            <form method="POST" >
                                @method('DELETE')
                                @csrf
                                <input type="hidden" id="dictionary_id" name="dictionary_id">
                                <button id="confirm_deletion" type="button" class="btn btn-danger" onclick="delete_dictionary()">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @endif --}}
        </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
@endsection
@section('js')
    <script>
        {{--@if ($hasAbility['delete_dictionaries'])
        $('#deleteModal').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget) // Button that triggered the modal
            var dictionary_id = button.data('dictionaryid') // Extract info from data-* attributes
            // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
            // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.
            var modal = $(this)
            modal.find('.modal-footer #dictionary_id').val(dictionary_id)
            modal.find('form').attr('action', '/admincp/dictionaries/' + dictionary_id)
        })
        function delete_dictionary(){
            $( 'button[type=submit], input[type=submit]' ).prop( 'disabled', true );
			$( 'button[type=submit], input[type=submit]' ).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>' );

            $.ajax({
                url:"/admincp/dictionaries/" + $("#dictionary_id").val(),
                type: 'post',
                data: {
                    '_token':'{{csrf_token()}}',
                    '_method': 'DELETE'
                    },
                success: function(response){
                    var rowID = $("#dictionary_id").val()
                    $("#close_modal").click();
                    $('#dictionary_'+rowID).fadeOut('slow', function(){
                        var table = $('#dictionaries').DataTable();
                        table.row('#dictionary_'+rowID).remove().draw();
                    });
                    
                    
                }
            });
        }
        @endif--}}
    </script>
@endsection
{{-- @section('body-classes',
'dark-mode => this is to activate dark mode
layout-navbar-fixed => this is to make the upper navbar fixed
sidebar-mini-xs => this is to prevent the sidebar from hiding on small screens
',) --}}
{{--
<!-- sidebar options -->
@section('sidebar-classes',
'
nav-child-indent => this puts indentation to a child <li> in the sidebar, however,
    if collapse is enebled so this is useless as it gets reset every collapse.
    nav-flat => These two classes make different background-colors to the children
<li></li>
nav-legacy
',)
<!-- /.sidebar options -->
--}}
