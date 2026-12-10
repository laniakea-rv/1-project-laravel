@extends("layouts.app")
@section("content")

    <body class="bg-gray-100">

        <div class="w-3/4 max-w-4xl mx-auto mt-8">

            @if(session('error'))
                <p class="bg-white border border-[#838181] rounded-xl p-4 mb-4 text-gray-700">
                    {{ session('error') }}
                </p>
            @endif

            @if(session('success'))
                <p class="bg-white border border-[#838181] rounded-xl p-4 mb-4 text-gray-700">
                    {{ session('success') }}
                </p>
            @endif

            @if ($workshop)

                <a href="{{ route('workshops') }}"
                    class="inline-block bg-[#838181] text-white px-4 py-2 rounded-xl font-medium">
                    Terug naar workshops
                </a>

                <div class="bg-gray-200 border border-[#838181] rounded-3xl p-5 mt-5">

                    <div class="bg-white border border-[#838181] rounded-2xl p-6">

                        @if($workshop->afbeelding)
                            <img
                                src="{{ asset('storage/' . $workshop->afbeelding) }}"
                                onerror="this.onerror=null; this.src='{{ asset('storage/default.png') }}';"
                                class="w-64 h-64 object-cover rounded-xl border border-[#838181]"
                                alt="Workshop afbeelding">
                        @endif

                        <h1 class="text-3xl font-semibold text-gray-900 mt-5">
                            {{ $workshop->naam }}
                        </h1>

                        <p class="text-base text-gray-600 mt-3">
                            {{ $workshop->beschrijving }}
                        </p>

                        <p class="text-base text-gray-600 mt-3">
                            {{ $workshop->tijd }}
                        </p>

                        <p class="text-base text-gray-600">
                            {{ $workshop->locatie }}
                        </p>

                        <div class="mt-5">

                            @if(auth()->user()->workshops->contains($workshop->id))

                                <button type="button" disabled
                                    class="bg-green-600 hover:bg-green-700 text-gray-600 px-4 py-2 rounded-xl">
                                    Al ingeschreven
                                </button>

                            @else

                                <form action="{{ route('workshop.inschrijven') }}" method="post">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $workshop->id }}">
                                    <button type="submit"
                                        class="bg-green-600 hover:bg-green-700 text-white px-5 py-2.5 rounded-xl font-medium">
                                        Inschrijven
                                    </button>
                                </form>

                            @endif

                        </div>

                        @if(auth()->user() && auth()->user()->is_admin)
                            <div class="mt-5">

                                <a href="{{ route('workshop.edit', $workshop->id) }}"
                                    class="bg-[#838181] text-white px-5 py-2.5 rounded-xl font-medium">
                                    Bewerk workshop
                                </a>

                            </div>
                        @endif

                    </div>

                </div>

            @endif

        </div>

    </body>

@endsection