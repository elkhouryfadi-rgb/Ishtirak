<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ $bill->number() }}</title>
    @include('bills._styles')
</head>
<body>
@include('bills._bill', ['bill' => $bill])
</body>
</html>