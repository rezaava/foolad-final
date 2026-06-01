<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
        content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

<body>
    <table border="1">
        <thead>
                <tr>
                    <th>1 نهایی  0 ناقص</th>
                    <th>Name</th>
                    <th>Family</th>
                    <th>National Code</th>
                    <th>mobile</th>
                    <th>تعداد پرداخت سایت یزد</th>
                    <th>تولد</th>
                    <th>سن</th>

                    <th>سطح امتحان</th>
                    <th>امتحان</th>
                    <th>کد داوطلبی</th>


                    <th colspan='12'>Work Experiences</th>
                    <th>Educations</th>

                </tr>

        </thead>
        <tbody>
                @foreach ($users as $user)
                            <tr>

                    <td>
                        @if($user->status==1 || $user->status==2)
                            نهایی
                        @else
                          پرداخت ناقص
                        @endif
                       </td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->family }}</td>
                    <td>{{ $user->code_id }}</td>
                    <td>{{ $user->phone }}</td>
                    <td>{{ $user->pay }}</td>
                    <td>{{ $user->birtday }}</td>
                    <td>{{ $user->age }}</td>
                    <td>
                        @foreach ($user['exam'] as $exam)
                            {{ $exam->level }}
                        @endforeach
                    </td>
                    <td>
                        @foreach ($user['exam'] as $exam)
                            {{ $exam->major }}
                        @endforeach
                    </td>
                    <td>
                        {{$user->code_ex}}
                    </td>
                    @foreach ($user['work'] as $work)
                    <td>

                        @if($work->bemeh==1)
                            بیمه دارد
                        @elseif($work->bemeh==2)
                            بیمه ندارد
                        @elseif ($work->bemeh==3)
                            بیمه شرکت
                            @endif
                          </td>
                    <td>
                         {{ $work->date_stsart }}-{{ $work->date_end }}

                    </td>
                    @endforeach
                    @for($i=1;$i<=6-count($user['work']);$i++)
                        <td>---</td>
                        <td>---</td>
                    @endfor
                    @foreach ($user['edu'] as $edu)
                    <td>
                        @if ($edu->degree==1)
                           فوق دیپلم
                        @elseif ($edu->degree==2)
                             دیپلم
                        @elseif ($edu->degree==3)
                            لیسانس
                        @elseif ($edu->degree==4)
                            فوق لیسانس
                        @elseif ($edu->degree==5)
                            دکترا

                        @endif
                            

                    </td>
                     <td>

                            {{ $edu->field_name }}

                    </td>
                    <td>
                         {{ $edu->score }}

                    </td>
                    @endforeach

            </tr>

                @endforeach
        </tbody>
    </table>

</body>

</html>
