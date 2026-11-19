<x-app-layout>
    <div class="py-6">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            <h1 class="text-xl font-semibold text-gray-800">Edit Soal Bank Soal</h1>

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <form method="POST" action="{{ route('bank-soal.update', $bankSoal) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    @include('guru.bank-soal._form')
                </form>
            </div>
        </div>
    </div>
</x-app-layout>