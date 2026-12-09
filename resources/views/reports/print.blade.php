@push('styles')
<style>
@media print {
 @page { size: A4; margin: 14mm; }
 html, body { background: #fff !important; color: #111 !important; font-size: 10pt; }
 body > nav, body > footer, .no-print, .alert, button, form { display: none !important; }
 .container { max-width: none !important; width: auto !important; margin: 0 !important; padding: 0 !important; }
 .card { background: #fff !important; border: 1px solid #aaa !important; color: #111 !important; box-shadow: none !important; break-inside: auto; }
 .muted, .accent, h1, h2, h3, p, td, th, strong { color: #111 !important; }
 .table-wrapper { overflow: visible !important; } table { width: 100%; border-collapse: collapse; } th,td { border: 1px solid #aaa; padding: 4px; overflow-wrap: anywhere; }
 thead { display: table-header-group; } tr { break-inside: avoid; } h1,h2,h3 { break-after: avoid; }
 a { color: #111 !important; } .grid { display: block !important; } progress { display:none !important; }
}
</style>
@endpush
@push('scripts')
<script>document.querySelectorAll('[data-neurolab-print]').forEach(function(b){b.addEventListener('click',function(){window.print();});});</script>
@endpush
