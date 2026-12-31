@extends('master')
@inject('texts', 'App\SiteTexts')
@section('content')
    @include('components.page-header', [
        'kicker' => 'Beheer',
        'title' => 'Teksten bewerken',
        'subtitle' => 'Pas hier de vaste teksten van de website aan.',
    ])

    <section class="px-4 pb-16 sm:px-6 lg:px-8">
        <div class="mx-auto w-full max-w-2xl rounded-2xl border border-brand-100 bg-white p-6 shadow-sm">
            @if ($errors->any())
                <ul class="mb-6 space-y-2 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-base text-amber-900">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            <form class="space-y-4" method="POST" action="{{ route('admin.texts.update') }}">
                @csrf
                @method('PUT')

                @foreach ($fields as $key => $field)
                    <label class="block">
                        <span class="text-base font-medium text-gray-900">{{ $field['label'] }}</span>
                        @isset($field['hint'])
                            <span class="block text-base text-gray-600">{{ $field['hint'] }}</span>
                        @endisset
                        <textarea class="mt-1 w-full rounded-xl border border-brand-100 px-4 py-3 text-base text-gray-900" name="{{ $key }}" rows="{{ $field['rows'] }}" maxlength="5000" @if ($field['required']) required @endif>{{ old($key, $texts->get($key)) }}</textarea>
                    </label>
                @endforeach

                <div class="flex gap-3">
                    <button class="brand-btn" type="submit">Opslaan</button>
                    <a class="brand-btn-outline" href="{{ route('admin.treatments.index') }}">Terug naar behandelingen</a>
                </div>
            </form>
        </div>
    </section>
@endsection
