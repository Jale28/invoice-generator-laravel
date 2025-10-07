<!DOCTYPE html>
<html>
<head>
    <title>Uploaded Files</title>
</head>
<body>
@php use Illuminate\Support\Str; @endphp

    <h2>Uploaded Files</h2>

    {{-- ✅ Success or Error Flash Messages --}}
    @if (session('success'))
        <div style="color: green; font-weight: bold; margin-bottom: 10px;">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div style="color: red; font-weight: bold; margin-bottom: 10px;">
            {{ session('error') }}
        </div>
    @endif

    @if (count($files) > 0)
        <ul>
        @foreach ($files as $file)
            <li>
                {{ $file }}
                @if (Str::endsWith($file, '.csv') || Str::endsWith($file, '.txt'))
                    &nbsp;
                    <a href="{{ route('parse.csv', ['filename' => $file]) }}" style="color: blue; text-decoration: underline;">
                        Parse
                    </a>
                @endif
            </li>
        @endforeach
        </ul>
    @else
        <p>No files found.</p>
    @endif

    <br>
    <a href="{{ route('dashboard') }}">
        <button>Back to Dashboard</button>
    </a>

</body>
</html>
