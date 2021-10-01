<table class="table table-borderless table-striped margin-bottom-0">
    <tbody>
        @if ($course_students->count() > 0)
            @foreach ($course_students as $course_student)
            @if($course_student->user_id === session()->get("user"))
                @php
                    $active_css_style = "box-shadow: 0px 1px 4px black;";
                @endphp
            @else
                @php
                    $active_css_style = "";
                @endphp
            @endif
                <tr style="{{$active_css_style}}">
                    <th scope="row">{{ $loop->iteration }}</th>
                    <td>
                        @if($course_student->user_id === session()->get("user"))
                            You
                        @else
                            {{ makeFullName($course_student->student) }}
                        @endif
                    </td>
                    <td>{{ $course_student->points }}</td>
                </tr>
            @endforeach
        @else
            <tr>
                <td colspan="2" class="text-center">No data available</td>
            </tr>
        @endif

    </tbody>
</table>
