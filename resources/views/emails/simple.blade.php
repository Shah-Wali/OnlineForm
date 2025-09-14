@component('mail::layout',['footer'=>'NSIA'])
    {{-- Header --}}
    @slot('header')
        @component('mail::header', ['url' => 'https://www.nid.nsia.gov.af'])

        @endcomponent
    @endslot

<p> 
{{$message}}
</p>

   @slot('footer')
        @component('mail::footer')
             &copy; {{ date('Y') }} NSIA All rights reserved.
        @endcomponent
    @endslot
@endcomponent