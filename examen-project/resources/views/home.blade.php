@extends("layouts.home")

@section("content")
<style>
    html, body {
        overflow: hidden;
        height: 100%;
    }
</style>

<div class="h-screen overflow-hidden bg-cover bg-center flex items-center justify-center" style="background-image: url('/images/amp.jpeg')">
    <div class="w-3/4 max-w-4xl mx-auto -mt-50">
        <div class="bg-gray-200/95 border border-[#838181] rounded-2xl p-5">
            <div class="flex flex-wrap justify-evenly gap-4">
                <a href="{{ route('lessen') }}" class="bg-white border border-[#838181] rounded-2xl px-6 py-3 text-gray-900 font-medium hover:bg-gray-50 transition">
                    Lessen
                </a>
                <a href="{{ route('muziek') }}" class="bg-white border border-[#838181] rounded-2xl px-6 py-3 text-gray-900 font-medium hover:bg-gray-50 transition">
                    Muziek kopen
                </a>
                <a href="{{ route('liveStream') }}" class="bg-white border border-[#838181] rounded-2xl px-6 py-3 text-gray-900 font-medium hover:bg-gray-50 transition">
                    Stream
                </a>
                <a href="{{ route('workshops') }}" class="bg-white border border-[#838181] rounded-2xl px-6 py-3 text-gray-900 font-medium hover:bg-gray-50 transition">
                    Workshops
                </a>
            </div>
            <div class="mt-6 text-center">
                <a href="{{ route('abonnementen') }}" class="inline-block bg-white border border-[#838181] rounded-2xl px-6 py-3 text-gray-900 font-medium hover:bg-gray-50 transition">
                    Abonnementen
                </a>
            </div>
        </div>
    </div>
</div>
@endsection