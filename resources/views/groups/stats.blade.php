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
            <div class="col-12 col-lg-6">
                <!-- solid Students' Progress -->
                <div class="card bg-gradient-info">
                    <div class="card-header border-0">
                        <h3 class="card-title">
                            <i class="fas fa-th mr-1"></i>
                            Students' Progress
                        </h3>

                        <div class="card-tools">
                            <button type="button" class="btn bg-info btn-sm" data-card-widget="collapse">
                                <i class="fas fa-minus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <canvas class="chart" id="line-chart"
                            style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
                    </div>
                    <!-- /.card-body -->
                    <div class="card-footer bg-transparent">
                        <div class="row">
                            <div class="col-4 text-center">
                                <input type="text" class="knob" data-readonly="true" data-step=".01"
                                    value="{{ $group->students_vocab_strength }}" data-width="60" data-height="60"
                                    data-fgColor="#39CCCC" style="outline:none;">

                                <div class="text-white">Vocab</div>
                            </div>
                            <!-- ./col -->
                            <div class="col-4 text-center">
                                <input type="text" class="knob" data-readonly="true" data-step=".01"
                                    value="{{ $group->students_grammar_strength }}" data-width="60" data-height="60"
                                    data-fgColor="#39CCCC" style="outline:none;">

                                <div class="text-white">Grammar</div>
                            </div>
                            <!-- ./col -->
                            <div class="col-4 text-center">
                                <input type="text" class="knob" data-readonly="true" data-step=".01"
                                    value="{{ $group->students_overall_vocab_and_grammar_strength }}" data-width="60"
                                    data-height="60" data-fgColor="#39CCCC" style="outline:none;">

                                <div class="text-white">Total</div>
                            </div>
                            <!-- ./col -->
                        </div>
                        <!-- /.row -->
                    </div>
                    <!-- /.card-footer -->
                </div>
                <!-- /.card -->
                <div class="card widget groups-widget">
                    <div class="card-header">
                        <div class="header-items">
                            <ul class="nav nav-pills card-header-pills">
                                <li class="nav-item">
                                    <a class="nav-link active" href="#weak_vocab" data-toggle="tab">
                                        Weakest Vocab
                                        <span
                                            class="badge badge-warning">{{ $group->weakest_studets_vocab->count() }}</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="#weak_gramar" data-toggle="tab">
                                        Weakest Grammar
                                        <span
                                            class="badge badge-warning">{{ $group->weakest_studets_grammar->count() }}</span>
                                    </a>
                                </li>
                            </ul>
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
                                        @foreach ($group->weakest_studets_vocab as $word)
                                            <tr>
                                                <td class="text-left">
                                                    <img class="avatar" src="{{ $word->image ?? noImage() }}"
                                                        alt="avatar">
                                                    <a class="has-title" href="javascript:void(0)"
                                                        title="{{ $word->definition }}">{{ $word->word }}
                                                        ({{ $word->wordtype }})</a>
                                                </td>
                                                <td>{{ $word->students_have_it_weak }}</td>
                                            </tr>
                                        @endforeach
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
                                        @foreach ($group->weakest_studets_grammar as $rule)
                                            <tr>
                                                <td class="text-left text-bold">
                                                    {{$rule->name}}
                                                </td>
                                                <td>{{$rule->students_have_it_weak}}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot></tfoot>
                                </table>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-6">
                <div class="card bg-gradient-teal">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-trophy"></i>
                            Leaderboard
                        </h3>

                        <div class="card-tools">
                            <button type="button" class="btn bg-teal btn-sm" data-card-widget="collapse">
                                <i class="fas fa-minus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body custom-scroll" style="height: 403px; overflow:auto;">
                        <x-site.courses.leaderboard course="{{ $group->course_id }}" group="{{ $group->id }}" />
                    </div>
                </div>

            </div>
        </div>


    </main>
@endsection

@section('js-codes')

    <script>
        // Students Progress graph chart
        var studentsProgressGraphChartCanvas = $('#line-chart').get(0).getContext('2d')
        // $('#revenue-chart').get(0).getContext('2d');

        var studentsProgressGraphChartData = {
            labels: {!! $students_progress->chart_lables->toJson() !!},
            datasets: [{
                label: 'Students Progress',
                fill: false,
                borderWidth: 2,
                lineTension: 0,
                spanGaps: true,
                borderColor: '#efefef',
                pointRadius: 3,
                pointHoverRadius: 7,
                pointColor: '#efefef',
                pointBackgroundColor: '#efefef',
                data: {!! $students_progress->chart_lables_values->toJson() !!}
            }]
        }

        var studentsProgressGraphChartOptions = {
            maintainAspectRatio: false,
            responsive: true,
            legend: {
                display: false
            },
            scales: {
                xAxes: [{
                    ticks: {
                        fontColor: '#efefef'
                    },
                    gridLines: {
                        display: false,
                        color: '#efefef',
                        drawBorder: false
                    }
                }],
                yAxes: [{
                    ticks: {
                        stepSize: 500,
                        fontColor: '#efefef'
                    },
                    gridLines: {
                        display: true,
                        color: '#efefef',
                        drawBorder: false
                    }
                }]
            }
        }

        // This will get the first returned node in the jQuery collection.
        // eslint-disable-next-line no-unused-vars
        var studentsProgressGraphChart = new Chart(studentsProgressGraphChartCanvas, {
            type: 'line',
            data: studentsProgressGraphChartData,
            options: studentsProgressGraphChartOptions
        })
    </script>
    <script>
        $(document).ready(function() {
            /* jQueryKnob */
            $('.knob').knob()

        })
    </script>

@endsection
