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
                  
                    <th>National Code</th>
                                     
                                     <th>gender</th>

                </tr>

        </thead>
        <tbody>
                @foreach ($users as $user)
                            <tr>

                    <td>{{ $user->name }}</td>
                    <td>{{ $user->code }}</td>
                                        <td>{{ $user->gender }}</td>

                  
                    
                  
                  
            </tr>

                @endforeach
        </tbody>
    </table>

</body>

</html>
