@extends ("layouts.app")
@section("content")

    <body class="bg-gray-100">

        <div class="w-3/4 max-w-4xl mx-auto mt-8">

            @if(session('error'))
                <p class="bg-white border border-[#838181] rounded-xl p-4 mb-5 text-gray-700">
                    {{ session('error') }}
                </p>
            @endif

            @if(auth()->user() && auth()->user()->is_admin)
                <a href="{{ route('workshop.create') }}"
                    class="inline-block bg-[#838181] text-white px-5 py-2.5 rounded-xl font-medium">
                    Maak workshop aan
                </a>
            @endif

            <div class="bg-gray-200 border border-[#838181] rounded-3xl p-5 mt-6">

                <div class="space-y-4">

                    @foreach ($workshops as $workshop)

                        <div class="bg-white border border-[#838181] rounded-2xl p-4 flex items-center gap-5">

                            @if($workshop->afbeelding)
                                <img
                                    src="{{ asset('storage/' . $workshop->afbeelding) }}"
                                    onerror="this.onerror=null; this.src='{{ asset('storage/default.png') }}';"
                                    class="w-24 h-24 object-cover rounded-xl border border-[#838181]"
                                    alt="Workshop afbeelding">
                            @endif

                            <div>
                                <p class="text-lg font-semibold text-gray-900">
                                    {{ $workshop->naam }}
                                </p>

                                <p class="text-base text-gray-600 mt-1">
                                    {{ $workshop->tijd }}
                                </p>

                                <p class="text-base text-gray-600">
                                    {{ $workshop->locatie }}
                                </p>

                                @if(auth()->user()->workshops->contains($workshop->id))
                                    <small class="inline-block mt-2 text-[#838181] font-medium">
                                        Al ingeschreven
                                    </small>
                                @endif
                            </div>

                            <a
                                class="ml-auto bg-[#838181] text-white px-4 py-2 rounded-xl font-medium"
                                href="{{ route('workshop.show', $workshop->id) }}">
                                Bekijk workshop
                            </a>

                        </div>

                    @endforeach

                </div>

            </div>

        </div>

    </body>

@endsection