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
                    <th>Name</th>
                    <th>Family</th>
                    <th>National Code</th>
                                        <th>mobile</th>

                    <th>مهارت</th>
                                     <th>Educations</th>

                </tr>

        </thead>
        <tbody>
                @foreach ($users as $user)
                            <tr>

                    <td>{{ $user->name }}</td>
                    <td>{{ $user->family }}</td>
                    <td>{{ $user->code }}</td>
                                        <td>{{ $user->phone }}</td>

                  
                    
                    <td>
                        @foreach($user['skill'] as $item)
                            {{$item->description}}
                            <br>
                        @endforeach
                    </td>
                    
                    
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
