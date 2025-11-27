@php
    $lang = LaravelLocalization::getCurrentLocale() == 'ar' ? 'en' : 'ar';
@endphp
<a class="nav-link text-primary font-weight-bold mx-2 my-2" 
   href="{{ LaravelLocalization::getLocalizedURL($lang) }}" 
   id="langSwitcher">
    {{ strtoupper($lang) }}
</a>



