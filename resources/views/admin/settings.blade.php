@extends('contensio::admin.layout')

@section('title', 'Code Injection')

@section('breadcrumb')
<a href="{{ route('contensio.settings') }}" class="text-gray-500 hover:text-gray-700">Settings</a>
<span class="mx-2 text-gray-300">/</span>
<span class="font-medium text-gray-700">Code Injection</span>
@endsection

@section('content')

@if(session('success'))
<div class="mb-5 flex items-center gap-3 bg-green-50 border border-green-200 text-green-800 rounded-lg px-4 py-3 text-sm">
    <svg class="w-4 h-4 shrink-0 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
    </svg>
    {{ session('success') }}
</div>
@endif

<div class="mb-6 flex items-start gap-3 bg-amber-50 border border-amber-200 rounded-lg px-4 py-3 text-sm text-amber-800">
    <svg class="w-4 h-4 shrink-0 mt-0.5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
    </svg>
    <span>Code entered here is injected <strong>as-is</strong> into every public page. Only paste code from sources you trust.</span>
</div>

<form method="POST" action="{{ route('contensio-code-injection.settings.update') }}">
@csrf

<div class="space-y-6 max-w-3xl">

    {{-- Head --}}
    <div class="bg-white rounded-xl border border-gray-200 p-6 space-y-3">
        <div>
            <h2 class="text-base font-bold text-gray-900">Head code</h2>
            <p class="text-sm text-gray-500 mt-0.5">
                Injected inside <code class="font-mono text-xs bg-gray-100 px-1 py-0.5 rounded">&lt;head&gt;</code>, just before <code class="font-mono text-xs bg-gray-100 px-1 py-0.5 rounded">&lt;/head&gt;</code>.
                Use for meta tags, CSS links, Google Analytics, fonts.
            </p>
        </div>
        <textarea name="head" rows="6" spellcheck="false"
                  placeholder="<!-- e.g. Google Analytics, custom CSS, meta tags -->"
                  class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-ember-500 focus:border-transparent resize-y">{{ old('head', $config['head']) }}</textarea>
    </div>

    {{-- Body start --}}
    <div class="bg-white rounded-xl border border-gray-200 p-6 space-y-3">
        <div>
            <h2 class="text-base font-bold text-gray-900">Body start code</h2>
            <p class="text-sm text-gray-500 mt-0.5">
                Injected as the first element inside <code class="font-mono text-xs bg-gray-100 px-1 py-0.5 rounded">&lt;body&gt;</code>.
                Use for Google Tag Manager <code class="font-mono text-xs bg-gray-100 px-1 py-0.5 rounded">&lt;noscript&gt;</code> tags.
            </p>
        </div>
        <textarea name="body_start" rows="6" spellcheck="false"
                  placeholder="<!-- e.g. GTM noscript tag -->"
                  class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-ember-500 focus:border-transparent resize-y">{{ old('body_start', $config['body_start']) }}</textarea>
    </div>

    {{-- Body end --}}
    <div class="bg-white rounded-xl border border-gray-200 p-6 space-y-3">
        <div>
            <h2 class="text-base font-bold text-gray-900">Body end code</h2>
            <p class="text-sm text-gray-500 mt-0.5">
                Injected just before <code class="font-mono text-xs bg-gray-100 px-1 py-0.5 rounded">&lt;/body&gt;</code>.
                Use for chat widgets, deferred scripts, tracking pixels.
            </p>
        </div>
        <textarea name="body_end" rows="6" spellcheck="false"
                  placeholder="<!-- e.g. Intercom, Crisp, deferred JS -->"
                  class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-ember-500 focus:border-transparent resize-y">{{ old('body_end', $config['body_end']) }}</textarea>
    </div>

    <div class="flex justify-end">
        <button type="submit"
                class="bg-ember-500 hover:bg-ember-600 text-white font-semibold text-sm px-5 py-2 rounded-lg transition-colors">
            Save code
        </button>
    </div>

</div>
</form>

@endsection
