```blade
@extends("layouts.app")

@section("content")

    <body class="bg-gray-100">

        <div class="w-3/4 max-w-4xl mx-auto mt-8">

            @if ($errors->any())
                <div class="bg-white border border-[#838181] rounded-2xl p-5 mb-5">
                    <strong class="text-gray-900 text-lg">ERROR:</strong>

                    <ul class="mt-2 text-gray-600">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form class="bg-white border border-[#838181] rounded-2xl p-6"
                method="POST" action="{{ route('lessen.store') }}">

                @csrf

                <h2 class="text-2xl font-semibold text-gray-900 mb-6">
                    Les informatie
                </h2>

                <div class="mb-5">
                    <label for="abonnement_type_id"
                        class="block text-base font-medium text-gray-800 mb-2">
                        Abonnement:
                    </label>

                    <select
                        class="bg-gray-50 border border-[#838181] rounded-xl px-3 py-2 w-full text-base
                               focus:outline-none focus:ring-2 focus:ring-[#838181]"
                        name="abonnement_type_id"
                        id="abonnement_type_id"
                        required>

                        <option value="">Kies een abonnement</option>

                        @foreach($abonnementTypes as $abonnementType)
                            <option value="{{ $abonnementType->id }}" {{('abonnement_type_id') == $abonnementType->id ? 'selected' : '' }}>
                                {{ $abonnementType->naam }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="mb-5">
                    <label for="naam"
                        class="block text-base font-medium text-gray-800 mb-2">
                        Naam van de les:
                    </label>

                    <input
                        class="bg-gray-50 border border-[#838181] rounded-xl px-3 py-2 w-full text-base
                               focus:outline-none focus:ring-2 focus:ring-[#838181]"
                        type="text"
                        name="naam"
                        id="naam"
                        value="{{('naam') }}"
                        required>
                </div>

                <div class="mb-5">
                    <label for="onderwerp"
                        class="block text-base font-medium text-gray-800 mb-2">
                        Onderwerp:
                    </label>

                    <input
                        class="bg-gray-50 border border-[#838181] rounded-xl px-3 py-2 w-full text-base
                               focus:outline-none focus:ring-2 focus:ring-[#838181]"
                        type="text"
                        name="onderwerp"
                        id="onderwerp"
                        value="{{('onderwerp') }}"
                        required>
                </div>

                <div class="mb-6">
                    <label for="beschrijving"
                        class="block text-base font-medium text-gray-800 mb-2">
                        Beschrijving:
                    </label>

                    <textarea
                        class="bg-gray-50 border border-[#838181] rounded-xl px-3 py-2 w-full text-base
                               focus:outline-none focus:ring-2 focus:ring-[#838181]"
                        name="beschrijving"
                        id="beschrijving"
                        rows="5"
                        required>{{('beschrijving') }}</textarea>
                </div>

                <h2 class="text-2xl font-semibold text-gray-900 mb-6">
                    Video
                </h2>

                <div class="mb-5">
                    <label for="video_naam"
                        class="block text-base font-medium text-gray-800 mb-2">
                        Naam van de video:
                    </label>

                    <input
                        class="bg-gray-50 border border-[#838181] rounded-xl px-3 py-2 w-full text-base
                               focus:outline-none focus:ring-2 focus:ring-[#838181]"
                        type="text"
                        name="video_naam"
                        id="video_naam"
                        value="{{('video_naam') }}"
                        required>
                </div>

                <div class="mb-6">
                    <label for="video"
                        class="block text-base font-medium text-gray-800 mb-2">
                        YouTube iframe:
                    </label>

                    <textarea
                        class="bg-gray-50 border border-[#838181] rounded-xl px-3 py-2 w-full text-base
                               focus:outline-none focus:ring-2 focus:ring-[#838181]"
                        name="video"
                        id="video"
                        rows="8"
                        placeholder="Plak hier de volledige YouTube iframe..."
                        required>{{('video') }}</textarea>
                </div>

                <button
                    class="bg-[#838181] text-white px-5 py-2.5 rounded-xl
                           font-medium text-base transition"
                    type="submit">
                    Les aanmaken
                </button>

            </form>

        </div>

    </body>

@endsection
```
