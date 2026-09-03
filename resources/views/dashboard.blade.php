@extends('layouts.main')

@section('content')
    <div class="py-12 bg-surface min-h-[50vh]">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-surface-white overflow-hidden shadow-sm sm:rounded-lg border border-border-subtle">
                <div class="p-6 font-body-md text-on-surface">
                    <h2 class="font-headline-md text-primary mb-4">
                        Dashboard
                    </h2>
                    {{ __("You're logged in!") }}
                </div>
            </div>
        </div>
    </div>
@endsection
