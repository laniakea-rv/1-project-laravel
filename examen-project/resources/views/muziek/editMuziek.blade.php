@extends ("layouts.app")
@section("content")
    <div class="flex justify-center">
        <form class="bg-white border border-[#838181] rounded-xl mt-10 w-5/6 shadow flex flex-col pt-5 px-5" method="POST"
            action="{{ route('muziek.update', $muziek->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <br>

            <div>
                <label for="naam">naam</label>
                <input class="bg-gray-200 " type="text" id="naam" name="naam" value="{{$muziek->naam}}" required>
            </div>
            <div class="my-2">
                <label for="beschrijving">beschrijving</label>
                <input class="bg-gray-200" type="text" id="beschrijving" name="beschrijving"
                    value="{{$muziek->beschrijving}}" required>
            </div>
            <div>
                <label for="bestand">bestand</label>
                @if($muziek->bestand)
                    <div class="my-2">
                        <small>bestand: {{ basename($muziek->bestand) }}</small>
                    </div>
                @endif
                <input type="file" id="bestand" name="bestand">
            </div>
            <div class="my-2"
                <label for="prijs">prijs</label>
                <input class="bg-gray-200" type="number" id="prijs" name="prijs" value="{{$muziek->prijs}}" step="0.01"
                    required>
            </div>
            <div>
                <label for="afbeelding">afbeelding</label>
                @if($muziek->afbeelding)
                    <div>
                        <img src="{{ asset('storage/' . $muziek->afbeelding) }}" alt="cover foto">
                    </div>
                @endif
                <input type="file" id="afbeelding" accept=".jpg,.jpeg,.png" name="afbeelding">
            </div>
            <br>
            <button class="bg-[#838181] text-white mb-5 rounded my-2" type="submit">Upload</button>
            @if ($errors->any())
                <div>
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif
        </form>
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
@endsection