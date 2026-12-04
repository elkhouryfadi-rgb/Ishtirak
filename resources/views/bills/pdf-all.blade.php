<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Bills {{ $period->period }}</title>
    @include('bills._styles')
</head>
<body>
@foreach ($bills as $bill)
    <div @if (! $loop->last) style="page-break-after: always;" @endif>
        @include('bills._bill', ['bill' => $bill])
    </div>
@endforeach
</body>
</html>