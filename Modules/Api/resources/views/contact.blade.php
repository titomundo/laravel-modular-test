<x-api::layout>
    <x-slot:heading>
        Jobs
    </x-slot:heading>

    <div>
        @foreach ($jobs as $job)
            <a class="bg-gray-200 border border-gray-300 mb-1 p-1 pl-3 block rounded-lg" href="/contact/{{ $job['id'] }}">
                <p class="text-blue-600"> {{ $job->employer->name}}</p>
                <p><strong>{{ $job['title']}}</strong></p>
            </a>
        @endforeach
    </div>

    <div>
        {{ $jobs->links() }}
    </div>
</x-api::layout>
