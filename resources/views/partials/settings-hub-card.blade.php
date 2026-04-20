@php $active = \Contensio\Plugins\CodeInjection\Support\InjectionConfig::hasAny(); @endphp

<a href="{{ route('contensio-code-injection.settings') }}"
   class="group flex flex-col gap-3 rounded-xl border border-gray-200 bg-white p-5 hover:shadow-sm transition-all">

    <div class="w-10 h-10 rounded-xl bg-gray-100 flex items-center justify-center shrink-0">
        <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>
        </svg>
    </div>

    <div>
        <div class="flex items-center gap-2">
            <h3 class="text-sm font-semibold text-gray-900 group-hover:text-ember-600 transition-colors">Code Injection</h3>
            @if($active)
            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                Active
            </span>
            @endif
        </div>
        <p class="text-xs text-gray-500 mt-0.5">Inject custom HTML, JS, or CSS into the page head or body.</p>
    </div>

</a>
