@php
    $settings = App\Models\Utility::settings();
@endphp
@if($settings['enable_cookie'] == 'on')
@include('layouts.cookie_consent')
@endif
<footer class="dash-footer">
  <div class="footer-wrapper">
    <div class="py-1">
        <span class="text-muted">
          &copy; {{ date('Y') }}
            {{ Utility::getValByName('footer_text') ? Utility::getValByName('footer_text') : config('app.name', 'LeadGo') }}

        </span>
    </div>
  </div>
</footer>
