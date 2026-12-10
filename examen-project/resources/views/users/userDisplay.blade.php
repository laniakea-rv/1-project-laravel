@extends ("layouts.app")
@section("content")

<body >
    <div class="flex justify-center flex-direction-column">
        <div class="w-4/7 mt-7">
            

            <table class='bg-gray-300 text-black px-6 py-3 rounded shadow w-full'>
                <tr class="border-collapse border border-gray-500">
                    <th>Naam</th>
                    <th>Email</th>
                    <th>Abonnement</th>
                    <th>Start</th>
                    <th>Einde</th>
                </tr>

                <tr class="bg-white border border-[#838181]">
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>

                    @if($huidigAbonnement)
                        <td>
                            <a href="{{ route('abonnementen') }}">
                                {{ $huidigAbonnement->abonnementtype->naam }}
                            </a>
                        </td>

                        <td>{{ $huidigAbonnement->start_datum }}</td>
                        <td>{{ $huidigAbonnement->eind_datum }}</td>
                </tr>
                    @else
                        <p>geen actief abonnement</p>
                    @endif
            </table>

            <div class="mt-4 flex justify-between"> 
                <a href="{{ route('user.edit') }}"
                    class="bg-green-600 hover:bg-green-700 text-white font-medium py-2 px-4 rounded">
                    Pas details aan
                </a>
                @auth
                @if(auth()->user()->is_admin)
    
                        <a href="{{ route('userOverview') }}"
                            class="bg-green-600 hover:bg-green-700 text-white font-medium py-2 px-4 rounded">
                            Bekijk alle users
                        </a>
                    
                @endif
            @endauth
            </div>
            
        </div>
    </div>
</body>
@endsection