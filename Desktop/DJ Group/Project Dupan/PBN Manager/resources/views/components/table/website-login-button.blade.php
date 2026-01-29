@props(['url', 'login', 'password', 'link' => false, 'label' => 'Login'])

<form method="post" action="{{ $url }}" target="_blank" class="d-inline">
    <input type="hidden" name="log" value="{{ $login }}">
    <input type="hidden" name="pwd" value="{{ $password }}">

    @if ($link)
        <button type="submit" class="btn btn-link" style="text-decoration: none; color: #212529;">{{ $label }}</button>
    @else
        <button type="submit" class="btn btn-sm btn-primary d-inline">{{ $label }}</button>
    @endif
</form>
