@extends ("layouts.app")
@section("content")

    <body class="bg-gray-100">

        <div class="w-3/4 max-w-4xl mx-auto mt-8">

            @if(session('error'))
                <p class="bg-white border border-[#838181] rounded-xl p-4 mb-5 text-gray-700">
                    {{ session('error') }}
                </p>
            @endif

            <div class="bg-gray-200 border border-[#838181] rounded-3xl p-5">

                <form class="bg-white border border-[#838181] rounded-2xl p-6"
                    action="{{ route('workshop.update', $workshop->id) }}"
                    method="post"
                    enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    <h1 class="text-2xl font-semibold text-gray-900 mb-6">
                        Workshop bewerken
                    </h1>

                    <div class="mb-5">
                        <label for="naam"
                            class="block text-base font-medium text-gray-800 mb-2">
                            Naam
                        </label>

                        <input
                            class="bg-gray-50 border border-[#838181] rounded-xl px-3 py-2 w-full text-base
                                   focus:outline-none focus:ring-2 focus:ring-[#838181]"
                            type="text"
                            name="naam"
                            id="naam"
                            value="{{ $workshop->naam }}"
                            required>
                    </div>

                    <div class="mb-5">
                        <label for="beschrijving"
                            class="block text-base font-medium text-gray-800 mb-2">
                            Beschrijving
                        </label>

                        <textarea
                            class="bg-gray-50 border border-[#838181] rounded-xl px-3 py-2 w-full text-base
                                   focus:outline-none focus:ring-2 focus:ring-[#838181]"
                            name="beschrijving"
                            id="beschrijving"
                            rows="5"
                            required>{{ $workshop->beschrijving }}</textarea>
                    </div>

                    <div class="mb-5">
                        <label for="tijd"
                            class="block text-base font-medium text-gray-800 mb-2">
                            Tijd
                        </label>

                        <input
                            class="bg-gray-50 border border-[#838181] rounded-xl px-3 py-2 w-full text-base
                                   focus:outline-none focus:ring-2 focus:ring-[#838181]"
                            type="datetime-local"
                            name="tijd"
                            id="tijd"
                            value="{{ $workshop->tijd }}"
                            required>
                    </div>

                    <div class="mb-5">
                        <label for="locatie"
                            class="block text-base font-medium text-gray-800 mb-2">
                            Locatie
                        </label>

                        <input
                            class="bg-gray-50 border border-[#838181] rounded-xl px-3 py-2 w-full text-base
                                   focus:outline-none focus:ring-2 focus:ring-[#838181]"
                            type="text"
                            name="locatie"
                            id="locatie"
                            value="{{ $workshop->locatie }}"
                            required>
                    </div>

                    <div class="mb-6">
                        <label for="afbeelding"
                            class="block text-base font-medium text-gray-800 mb-2">
                            Afbeelding
                        </label>

                        <input
                            class="bg-gray-50 border border-[#838181] rounded-xl px-3 py-2 w-full text-base"
                            type="file"
                            name="afbeelding"
                            id="afbeelding"
                            accept=".jpg,.jpeg,.png"
                            required>
                    </div>

                    <button
                        class="bg-[#838181] text-white px-5 py-2.5 rounded-xl font-medium text-base"
                        type="submit">
                        Bewerk workshop
                    </button>

                </form>

            </div>

            <script>
                document.getElementById('afbeelding').addEventListener('change', function () {
                    const maxSize = 20 * 1024 * 1024;

                    if (this.files[0] && this.files[0].size > maxSize) {
                        alert('De afbeelding mag maximaal 20 MB groot zijn.');
                        this.value = '';
                    }
                });
            </script>

        </div>

    </body>
@endsection