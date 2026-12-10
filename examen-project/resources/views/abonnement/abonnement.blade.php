@extends('layouts.app')
@section('content')

    <div class="w-3/4 max-w-4xl mx-auto mt-8">

        @auth
            @if(auth()->user()->is_admin)
                <a href="{{ route('abonnement.create') }}"
                    class="inline-block bg-[#838181] text-white px-5 py-2.5 rounded-xl font-medium">
                    Maak abonnement aan
                </a>
            @endif
        @endauth

        @if(session('error'))
            <p class="bg-white border border-[#838181] rounded-xl p-4 mb-4 text-red-600">
                {{ session('error') }}
            </p>
        @endif

        @if(session('success'))
            <p class="bg-white border border-[#838181] rounded-xl p-4 mb-4 text-green-600">
                {{ session('success') }}
            </p>
        @endif

        <div class="bg-gray-200 border border-[#838181] rounded-3xl p-5">

            @foreach ($abonnementen as $item)

                <div class="bg-white border border-[#838181] rounded-2xl p-5 mb-4">

                    <p class="text-lg font-semibold text-gray-900">
                        {{ $item->naam }}
                    </p>

                    <p class="text-base text-gray-600 mt-2">
                        {{ $item->beschrijving }}
                    </p>

                    <p class="text-lg font-semibold text-gray-900 mt-2">
                        €{{ $item->prijs }}
                    </p>

                    <form action="{{ route('saveUserAbonnement') }}" method="POST" class="mt-4">
                        @csrf

                        <input type="hidden" name="id" value="{{ $item->id }}">

                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-5 py-2.5 rounded-xl font-medium">
                            Aanschaffen
                        </button>
                    </form>

                </div>

            @endforeach
            @if($huidigAbonnement)

                <div class="bg-white border border-[#838181] rounded-2xl p-5">

                    <p class="text-base text-gray-800">
                        Jouw abonnement nu is:
                        <span class="font-semibold">
                            {{ $huidigAbonnement->abonnementtype->naam }}
                        </span>
                    </p>

                    <form action="{{ route('opzeggenUserAbonnement') }}" method="POST" class="mt-4">
                        @csrf
                        @method('PUT')

                        <button class="bg-green-600 hover:bg-green-700 px-5 py-2.5 text-white rounded-xl font-medium" type="submit">
                            Abonnement opzeggen
                        </button>
                    </form>

                </div>

            @else

                <p class="bg-white border border-[#838181] rounded-2xl p-5 text-base text-gray-800">
                    Je hebt nog geen actief abonnement, laten we dat veranderen.
                </p>

            @endif

        </div>


    </div>

@endsection