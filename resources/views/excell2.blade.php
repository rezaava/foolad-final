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
                    <th>تولد</th>
                    <th>سطح امتحان</th>
                    <th>امتحان</th>
                 
                </tr>

        </thead>
        <tbody>
                @foreach ($users as $user)
                            <tr>

                    <td>{{ $user->name }}</td>
                    <td>{{ $user->family }}</td>
                    <td>{{ $user->national_code }}</td>
                    <td>{{explode(" ",$user->birth_date)[0] }}</td>
                    <td>{{ $user->exam_level }}</td>
                    <td>{{ $user->exam_type }}</td>
            </tr>

                @endforeach
        </tbody>
    </table>

</body>

</html>
