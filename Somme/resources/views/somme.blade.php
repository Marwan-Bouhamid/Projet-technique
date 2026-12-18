
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Addition Calculator</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center">

    <div class="bg-white p-8 rounded-xl shadow-lg text-center">

        <h1 class="text-3xl font-bold mb-6">
            Addition Calculator
        </h1>

        <p class="text-xl mb-3">
            Number X: {{ $x }}
        </p>

        <p class="text-xl mb-3">
            Number Y: {{ $y }}
        </p>

        <div class="bg-green-100 p-4 rounded-lg mt-5">

            <p class="text-2xl font-bold text-green-700">
                {{ $x }} + {{ $y }} = {{ $result }}
            </p>

        </div>

    </div>

</body>
</html>
