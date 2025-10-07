<!DOCTYPE html>
<html>
<head>
    <title>Preview CSV</title>
</head>
<body>
    <h2>CSV File Preview</h2>

    @if (!empty($data))
        <table border="1" cellpadding="10">
            @foreach ($data as $row)
                <tr>
                    @foreach ($row as $cell)
                        <td>{{ $cell }}</td>
                    @endforeach
                </tr>
            @endforeach
        </table>
    @else
        <p>No data found.</p>
    @endif

    <br>
    <a href="{{ route('upload.form') }}">← Back to Upload</a>
</body>
</html>
