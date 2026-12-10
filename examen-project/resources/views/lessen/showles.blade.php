@extends ("layouts.app")

@section("content")

    <body class="bg-gray-100">

        <div class="w-3/4 max-w-4xl mx-auto mt-8">

            <div class="mb-6">
                <h1 class="text-3xl font-semibold text-gray-900">
                    {{ $les->naam}}
                </h1>

                <h2 class="text-lg font-medium text-gray-600 mt-2">
                    {{ $les->onderwerp}}
                </h2>

                <p class="text-base text-gray-600 mt-3">
                    {{ $les->beschrijving}}
                </p>
            </div>

            <div class="bg-white border border-[#838181] rounded-2xl p-6">

                @forelse($les->videos as $video)

                    <h3 class="text-xl font-semibold text-gray-900 mb-4">
                        {{ $video->naam }}
                    </h3>

                    <iframe
                        width="560"
                        height="315"
                        src="{{ $video->bestand }}"
                        class="max-w-full rounded-xl"
                        allowfullscreen>
                    </iframe>

                @empty

                    <p class="text-base text-gray-500">
                        Geen video beschikbaar
                    </p>

                @endforelse

            </div>

            <form method="POST" action="{{ route('lessen.lesindex', $les) }}" class="mt-5">

                @csrf

                <button type="submit"
                    class="php artisan migrate:fresh --seed text-white
                           px-5 py-2.5 rounded-xl font-medium transition">
                    Les afronden
                </button>

            </form>

            <a href="/lessen"
                class="inline-block mt-4 text-[#838181] font-medium">
                Terug!!
            </a>

        </div>

    </body>

@endsection