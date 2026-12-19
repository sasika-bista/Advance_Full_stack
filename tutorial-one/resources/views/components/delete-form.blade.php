
@props(['action'])

<form
    action="{{ $action }}"
    method="POST"
    onsubmit="return confirm('Are you sure you want to delete this record?')"
>
    @csrf
    @method('DELETE')

    <button type="submit" class="text-white w-fit bg-[#2a22c6] flex items-center border-2 border-[#A78BFA] px-5 py-1 rounded-lg hover:bg-[#4322c6] hover:text-white cursor-pointer">
        Delete
    </button>
</form>
