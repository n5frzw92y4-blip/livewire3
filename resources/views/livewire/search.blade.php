<div>
    <form>
        <div class="mt-2">



            <input
                type="text"
                class="p-4 w-full border rounded-md bg-gray-700 text-white"
                wire:model.live.debounce="searchText"
                placeholder="{{$placeholder}} "
            >

        </div>


    </form>

    @if(!empty($searchText))
        <div wire:transition> {{--opacity is in and out--}}
        <livewire:search-results :results="$results" ></livewire:search-results>
        </div>

    @endif




</div>
