<x-default-layout title="customer" section_title="index">
    @if (session('success'))
        <div class="bg-green-50 border-green-500 text-green-500 px-3 py-2">
            {{ session('succes') }}
        </div>
    @endif

    <div class="flex">
        <a href="{{ route('students.create')}}"
            class="bg-green-50 text=-=green-500 border border-green-500 px-3 py-2 flex items-center gap-2">
            <i class="ph ph-plus block text-green-500"></i>
            <div>Add Customers</div>
        </a>
    </div>
</x-default-layout>
