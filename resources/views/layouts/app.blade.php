<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel 11 Task List App</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="//unpkg.com/alpinejs" defer></script>

    {{-- blade-formatter-disable --}}
    <style type="text/tailwindcss">
        .homeBtn{
          @apply bg-blue-950 text-white font-medium px-3 py-2 rounded-br-md
        }

        .createdAt{
            @apply text-white bg-red-500 px-4 py-1 rounded-sm text-sm mb-3
        }

        .updatedAt{
            @apply text-white bg-cyan-900 w-40 px-4 py-1 rounded-sm mt-3 text-sm
        }

        .deleteTask{
            @apply bg-red-700 text-white font-semibold px-2 py-1 rounded
        }

        label{
            @apply block my-2 uppercase text-slate-700
        }

        input,textarea{
            @apply shadow-sm appearance-none border w-full py-4 px-2 rounded border-slate-500 text-slate-900 leading-tight
        }

        .error{

        }

    </style>
    {{-- blade-formatter-enable --}}

    @yield('styles')
</head>

<body class="container mx-auto mt-10 mb-10 max-w-lg">
    <h1 class="text-4xl uppercase font-bold text-gray-500 my-4 border-1 px-4 py-2 rounded">
        @yield('title')
    </h1>


    <div x-data="{flash:true}">
        @if (session()->has('success'))

            <div x-show="flash"
                class="relative mb-8 rounded border border-green-400 bg-green-100 px-4 py-3 text-lg text-green-700"
                role="alert">
                <span class="absolute top-0 bottom-0 right-0 px-4 py-3">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        @click="flash = false" stroke="currentColor" class="h-6 w-6 cursor-pointer">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </span>
                <strong class="font-bold">Success!</strong>
                <div>{{ session('success') }}</div>
            </div>
        @endif



        @yield('content')
    </div>
</body>

</html>