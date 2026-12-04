<table class="data-table">
    @foreach($rows as $label=>$value)
        <tr><th>{{ $label }}</th><td class="sep">:</td><td class="val">{{ $value === null || $value === '' ? '-' : $value }}</td></tr>
    @endforeach
</table>
