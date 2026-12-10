@extends ("layouts.app")
@section("content")

    <div class="w-3/4 max-w-4xl mx-auto mt-8">

        @if(auth()->user()->is_admin)
            <a href="{{ route('lessen.lescreate') }}">
                <button type="button"
                    class="bg-[#838181] text-white px-5 py-2.5 rounded-xl font-medium transition">
                    Les aanmaken
                </button>
            </a>
        @endif

        <form method="GET" action="{{ route('lessen') }}"
            class="bg-gray-50 border border-[#838181] p-4 mt-5 rounded-2xl">

            <label for="onderwerp" class="font-medium text-gray-800 text-base">
                Onderwerp:
            </label>

            <select name="onderwerp" id="onderwerp" onchange="this.form.submit()"
                class="bg-white border border-[#838181] rounded-xl px-3 py-2 ml-2 text-base
                       focus:outline-none focus:ring-2 focus:ring-[#838181]">
                <option value="">Alle onderwerpen</option>

                @foreach($onderwerp as $subject)
                    <option value="{{ $subject }}" {{ $kiesOnderwerp == $subject ? 'selected' : '' }}>
                        {{ $subject }}
                    </option>
                @endforeach
            </select>
        </form>

        <form method="GET" action="{{ route('lessen') }}"
            class="bg-gray-50 border border-[#838181] p-4 mt-3 rounded-2xl flex gap-2">

            <input type="text" name="search" placeholder="Zoek een les..." value="{{ $search ?? '' }}"
                class="bg-white border border-[#838181] rounded-xl px-4 py-2 flex-1 text-base
                       focus:outline-none focus:ring-2 focus:ring-[#838181]">

            <button type="submit"
                class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded-xl
                       font-medium transition">
                Zoeken
            </button>
        </form>

        <h1 class="text-3xl font-semibold text-gray-900 text-center mt-8 mb-5">
            Alle lessen
        </h1>

        <div class="bg-gray-100 border border-[#838181] rounded-3xl p-5">

            <ul class="space-y-3 max-h-[70vh] overflow-y-auto">

                @forelse ($lessen as $les)

                    @if($loop->first && $progressie)
                        <strong class="block text-gray-700 text-base px-1 mb-2">
                            Laatst bekeken
                        </strong>
                    @endif

                    <li class="les {{ $les->klasse }}
                        bg-white border border-[#838181] rounded-2xl p-4">

                        <div class="flex items-center gap-4">

                            <div class="bg-gray-100 border border-[#838181] rounded-xl shrink-0
                                w-20 aspect-square">
                            </div>

                            <div class="flex-1 min-w-0">

                                <h2 class="text-lg text-gray-900 font-semibold">
                                    {{ $les->naam }}
                                </h2>

                                <p class="text-base text-gray-500 mt-1">
                                    {{ $les->beschrijving }}
                                </p>

                                <p class="text-sm text-gray-400 mt-2">
                                    Status: {{ $les->statusTekst }}
                                </p>

                            </div>

                            <a href="{{ route('lessen.show', $les) }}"
                                class="bg-green-600 hover:bg-green-700 text-white
                                text-base px-4 py-2 rounded-xl shrink-0 transition">
                                Bekijk les
                            </a>

                        </div>

                    </li>

                @empty

                    <li class="bg-white border border-[#838181] p-5 rounded-2xl text-gray-600 text-base">
                        Er zijn nog geen lessen. Schaf een abonnement aan om jou lessen te bekijken.
                    </li>

                @endforelse

            </ul>

        </div>

    </div>

@endsection