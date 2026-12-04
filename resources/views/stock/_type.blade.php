@php($t = ['in' => ['In', 'border-success/40 bg-success/10 text-success'], 'out' => ['Out', 'border-danger/40 bg-danger/10 text-danger'], 'adjust' => ['Adjust', 'border-info/40 bg-info/10 text-info']][$type] ?? [$type, 'border-line text-muted'])
<span class="badge {{ $t[1] }}">{{ $t[0] }}</span>
