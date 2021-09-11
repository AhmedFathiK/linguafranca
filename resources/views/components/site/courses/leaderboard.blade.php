<table class="table table-borderless table-striped margin-bottom-0">
    <tbody>
        @if($course_students)
            @foreach ($course_students as $course_student)
                <tr>
                    <th scope="row">{{$loop->iteration}}</th>
                    <td>{{makeFullName($course_student->student)}}</td>
                    <td>{{$course_student->points}}</td>
                </tr>
            @endforeach
        @endif
    </tbody>
</table>
