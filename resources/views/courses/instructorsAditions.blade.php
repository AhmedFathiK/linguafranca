@extends('cp.layouts.adminMaster')
@section('head')
    <style>
        .main-container {
            padding: 15px;
            max-width: 1600px;
            margin: 0 auto
        }

    </style>
@endsection

@section('content')
    <main class="content-container container-fuid main-container">
        <div class="row">
            <div class="col-12">
                <div class="card widget groups-widget">
                    <div class="card-header">
                        <div class="header-title">
                            Courses Lessons
                        </div>

                    </div>
                    <div class="card-body">
                        <div class="tab-content">
                            <div class="row tab-pane active" id="weak_vocab">
                                <table class="table table-striped margin-bottom-0 text-center">
                                    <thead>
                                        <tr>
                                            <th>Word</th>
                                            <th>Students have it weak</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        
                                            <tr>
                                                <td class="text-left">
                                                    <img class="avatar" src="{{ noImage() }}"
                                                        alt="avatar">
                                                    <a class="has-title" href="javascript:void(0)"
                                                        title="definition">cat</a>
                                                </td>
                                                <td>15</td>
                                            </tr>
                                        
                                    </tbody>
                                    <tfoot></tfoot>
                                </table>
                            </div>
                            <div class="row tab-pane" id="weak_gramar">
                                <table class="table table-striped margin-bottom-0 text-center">
                                    <thead>
                                        <tr>
                                            <th>Rule</th>
                                            <th>Students have it weak</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                            <tr>
                                                <td class="text-left text-bold">
                                                    present simple
                                                </td>
                                                <td>16</td>
                                            </tr>
                                    </tbody>
                                    <tfoot></tfoot>
                                </table>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>


    </main>
@endsection

@section('js-codes')

    <script>
      
    </script>

@endsection
