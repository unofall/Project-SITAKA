@page { size:A4 portrait; margin: 11mm 12mm; }
.receipt-document {font-family:DejaVu Sans,Arial,sans-serif;font-size:9pt;line-height:1.18;color:#171717;}
.receipt-document .receipt-page{display:block;margin:0;}
.receipt-document .receipt-heading{border-bottom:3px double #222;padding-bottom:5pt;margin-bottom:6pt;}
.receipt-document .receipt-header-table{width:100%;border-collapse:collapse;table-layout:fixed;}
.receipt-document .receipt-header-table td{border:0!important;background:white!important;vertical-align:middle;text-align:center;}
.receipt-document .receipt-logo{width:13%;}.receipt-document .receipt-logo img{width:45pt;height:auto;max-height:48pt;}
.receipt-document .receipt-title{width:74%;}.receipt-document h1{font-size:13pt;margin:0 0 3pt;}.receipt-document .school{font-size:10pt;font-weight:bold;}
.receipt-document h2{font-size:10pt;border:0;border-bottom:.7pt solid #333;margin:6pt 0 2pt;padding:0 0 2pt;background:white;color:#111;page-break-after:avoid;}
.receipt-document .data-table{width:100%;table-layout:fixed;border-collapse:collapse;margin:0 0 3pt;font-size:9pt;}
.receipt-document .data-table th,.receipt-document .data-table td{padding:1.3pt 3pt!important;border:0!important;border-bottom:.4pt solid #ddd!important;background:white!important;color:#111;vertical-align:top;text-align:left;word-wrap:break-word;}
.receipt-document .data-table th{width:39%;font-weight:normal;}.receipt-document .data-table .sep{width:3%;text-align:center;}.receipt-document .data-table .val{width:58%;}
.receipt-document .data-table tr{page-break-inside:avoid;}.receipt-document .receipt-note{font-size:8pt;font-style:italic;margin:6pt 0;}
.receipt-document .signature{width:100%;text-align:center;margin-top:8pt;page-break-inside:avoid;}.receipt-document .signature td{width:50%;border:0;background:white;vertical-align:top;}.receipt-document .signature-space{height:35pt;}
@media print {.receipt-document .receipt-break{page-break-before:always;}}
