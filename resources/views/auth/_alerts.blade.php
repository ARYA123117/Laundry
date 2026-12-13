@if(session('ok'))<div class="mt-5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 px-4 py-3 text-sm">{{ session('ok') }}</div>@endif
@if($errors->any())<div class="mt-5 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 px-4 py-3 text-sm">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
