@if(session('status'))
<div class="mb-6 rounded-xl bg-[#E3F1E6] text-[#1E5B2D] px-4 py-3 text-[13px]">{{ session('status') }}</div>
@endif
@if(session('error'))
<div class="mb-6 rounded-xl bg-[#FFE1E1] text-[#93000A] px-4 py-3 text-[13px]">{{ session('error') }}</div>
@endif
