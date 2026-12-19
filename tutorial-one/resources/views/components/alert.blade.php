
@props(['type' => 'success'])

@if(session($type))
    <div class=" alert-{{ $type }} text-[#04bc13] bg-[#91efca] flex items-center border-2 border-[#91efd4] rounded-xl px-4 py-2 ">
        {{ session($type) }}
        hello
    </div>
@endif
