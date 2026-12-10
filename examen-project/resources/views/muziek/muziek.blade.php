@extends ("layouts.app")
@section("content")

  @auth
    @if(auth()->user()->is_admin)
      <div class=" mt-2">
        <a class="inline-block bg-[#838181] text-white px-5 py-2.5 rounded-xl font-medium" href="{{ route('muziek.create') }}">
          Maak nieuw product
        </a>
      </div>
    @endif
  @endauth
  <div class="grid grid-cols-4 gap-6">
    @foreach ($muziek as $item)
      <div class="bg-white border border-[#838181] rounded-xl flex flex-col items-center p-2 mt-5 mx-2 "
        data-id="{{ $item->id }}">
        @if($item->afbeelding)
          <div>
            <img src="{{ asset('storage/' . ($item->afbeelding)) }}"
              onerror="this.onerror=null; this.src='{{ asset('images/default.png') }}';" class="w-32 h-32 object-cover">
          </div>
        @endif
        <div class="flex flex-row items-center">
          <span class="my-2 mr-2">
            €{{ $item->prijs }}
          </span>

          <h1 class="text-xl my-2">
            {{ $item->naam }}
          </h1>

        </div>

        <p class="text-sm text-center">
          {{ $item->beschrijving }}
        </p>

        @if($item->bestand)
          <div>
            <audio controls class="w-40" controls controlsList="nodownload noplaybackrate">
              <source src="{{ asset('storage/' . $item->bestand) }}" type="audio/mpeg">
              Your browser does not support the audio element.
            </audio>
          </div>
        @endif
        <div class="flex flex-row items-center">
          <div class="bg-green-600 text-white my-2 px-3 py-1 mr-2 rounded-xl">
            <a href="{{ asset('storage/' . $item->bestand) }}" download>
              Kopen
            </a>
          </div>
          @auth
            @if(auth()->user()->is_admin)
              <div>
                <a href="{{ route('muziek.edit', $item) }}">
                  Edit
                </a>
              </div>
            @endif
          @endauth
        </div>
      </div>
    @endforeach
  </div>
@endsection