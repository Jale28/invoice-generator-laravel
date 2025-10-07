<!DOCTYPE html>
<html>
<head>
    <title>Preview of CSV File</title>
</head>
<body>

    <h2>Preview of CSV File: <strong>{{ $filename }}</strong></h2>

    {{--  Flash Message Area --}}
    @if (session('success'))
        <div style="color: green; font-weight: bold;">
            {{ session('success') }}
        </div>
    @elseif (session('error'))
        <div style="color: red; font-weight: bold;">
            {{ session('error') }}
        </div>
    @endif

    @if (!empty($header) && count($data) > 0)
        <form action="{{ route('csv.import', ['filename' => $filename]) }}" method="POST">
            @csrf
            <table border="1" cellpadding="10" cellspacing="0">
    <thead>
        <tr>
            @foreach ($header as $col)
                <th>{{ $col }}</th>
            @endforeach
        </tr>
    </thead>
    <tbody>
        @foreach ($data as $row)
            <tr>
                @foreach ($row as $cell)
                    <td>{{ $cell }}</td>
                @endforeach
            </tr>
        @endforeach
    </tbody>
</table>
            <br>
            <button type="submit">Save to Database</button>
        </form>
    @else
        <p>No data found in the file.</p>
    @endif

    <br>
    <a href="{{ route('uploaded.files') }}">
        <button>Back to Uploaded Files</button>
    </a>

</body>
</html>
