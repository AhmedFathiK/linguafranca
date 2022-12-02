@extends('layouts.admin-master', ["datatable" => true])
@section('css')
    <style>
        .table-container{
            margin: 30px 10px 10px 0;
            text-align: center;
        }
        .day th{
            background-color: rgb(195, 232, 253);
            padding: 10px !important;
        }


    </style>

@endsection

@section('content')
    <main class="content-container">
        <div class="row">
            <div class="col-12 table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Level</th>
                            <th>Session</th>
                            <th>Time</th>
                        </tr>
                    </thead>

                    <thead>
                        <tr class="day">
                            <th colspan="5">Saturday</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(count($groups_by_day["Saturday"]) > 0)
                            @foreach ($groups_by_day["Saturday"] as $group)
                                <tr>
                                    <td>{{$group->id}}</td>
                                    <td>{{$group->name}}</td>
                                    <td>{{$group->level->name}}</td>
                                    <td>{{$group->session}}</td>
                                    <td>{{$group->time_from_on_saturday}}</td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="5">There are no groups on this day in this branch.</td>
                            </tr>
                        @endif
                    </tbody>
                    
                    <thead>
                        <tr class="day">
                            <th colspan="5">Sunday</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(count($groups_by_day["Sunday"]) > 0)
                            @foreach ($groups_by_day["Sunday"] as $group)
                                <tr>
                                    <td>{{$group->id}}</td>
                                    <td>{{$group->name}}</td>
                                    <td>{{$group->level->name}}</td>
                                    <td>{{$group->session}}</td>
                                    <td>{{$group->time_from_on_sunday}}</td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="5">There are no groups on this day in this branch.</td>
                            </tr>
                        @endif
                    </tbody>

                    <thead>
                        <tr class="day">
                            <th colspan="5">Monday</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(count($groups_by_day["Monday"]) > 0)
                            @foreach ($groups_by_day["Monday"] as $group)
                                <tr>
                                    <td>{{$group->id}}</td>
                                    <td>{{$group->name}}</td>
                                    <td>{{$group->level->name}}</td>
                                    <td>{{$group->session}}</td>
                                    <td>{{$group->time_from_on_monday}}</td>
                                </tr>
                            @endforeach
                        
                        @else
                            <tr>
                                <td colspan="5">There are no groups on this day in this branch.</td>
                            </tr>
                        @endif
                    </tbody>

                    <thead>
                        <tr class="day">
                            <th colspan="5">Tuesday</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(count($groups_by_day["Tuesday"]) > 0)
                            @foreach ($groups_by_day["Tuesday"] as $group)
                                <tr>
                                    <td>{{$group->id}}</td>
                                    <td>{{$group->name}}</td>
                                    <td>{{$group->level->name}}</td>
                                    <td>{{$group->session}}</td>
                                    <td>{{$group->time_from_on_tuesday}}</td>
                                </tr>
                            @endforeach

                        @else
                            <tr>
                                <td colspan="5">There are no groups on this day in this branch.</td>
                            </tr>
                        @endif
                        
                    </tbody>

                    <thead>
                        <tr class="day">
                            <th colspan="5">Wednesday</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(count($groups_by_day["Wednesday"]) > 0)
                            @foreach ($groups_by_day["Wednesday"] as $group)
                                <tr>
                                    <td>{{$group->id}}</td>
                                    <td>{{$group->name}}</td>
                                    <td>{{$group->level->name}}</td>
                                    <td>{{$group->session}}</td>
                                    <td>{{$group->time_from_on_wednesday}}</td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="5">There are no groups on this day in this branch.</td>
                            </tr>
                        @endif
                    </tbody>

                    <thead>
                        <tr class="day">
                            <th colspan="5">Thursday</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(count($groups_by_day["Thursday"]) > 0)
                            @foreach ($groups_by_day["Thursday"] as $group)
                                <tr>
                                    <td>{{$group->id}}</td>
                                    <td>{{$group->name}}</td>
                                    <td>{{$group->level->name}}</td>
                                    <td>{{$group->session}}</td>
                                    <td>{{$group->time_from_on_thursday}}</td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="5">There are no groups on this day in this branch.</td>
                            </tr>
                        @endif
                    </tbody>

                    <thead>
                        <tr class="day">
                            <th colspan="5">Friday</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(count($groups_by_day["Friday"]) > 0)
                            @foreach ($groups_by_day["Friday"] as $group)
                                <tr>
                                    <td>{{$group->id}}</td>
                                    <td>{{$group->name}}</td>
                                    <td>{{$group->level->name}}</td>
                                    <td>{{$group->session}}</td>
                                    <td>{{$group->time_from_on_friday}}</td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="5">There are no groups on this day in this branch.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </main>
@endsection

@section('js')
    <script>
        $(document).ready(function() {

        })
    </script>

@endsection
