<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Regular Order Information</title>
  <style>

    /* 🔥 A5 LANDSCAPE FORMAT */
    @page { size: A5 landscape; margin: 6mm; }

    body { 
      -webkit-print-color-adjust: exact;
      font-family: Arial, sans-serif;
      font-size: 11px;
      color: #000; 
      margin: 0; 
      width: 100%;
    }

    .container { width: 100%; margin: 0 auto; }

    h4 { font-size: 14px; font-weight: 600; margin-bottom: 8px; text-align: left; }

    /* HEADER TABLE */
    .header-info { width: 100%; border-collapse: collapse; margin-bottom: 8px; }
    .header-info th, .header-info td {
      border: 1px solid #dcdcdc;
      padding: 6px 8px;
      font-size: 11px;
    }
    .header-info th { background:#f8f8f8; text-align:left; font-weight:600; }

    /* MAIN TABLE */
    table { border-collapse: collapse; width: 100%; }
    th, td {
      border: 1px solid #dcdcdc;
      padding: 5px 8px;
      line-height: 1.3;
      font-size: 11px;
    }
    th { background-color: #f8f8f8; font-weight: 600; text-align: left; }

    .text-right { text-align: right; }
    .text-center { text-align: center; }

    /* Column Widths adjusted for Landscape */
    th:nth-child(1), td:nth-child(1) { width: 5%; text-align:center; }
    th:nth-child(2), td:nth-child(2) { width: 12%; }
    th:nth-child(3), td:nth-child(3) { width: 22%; }
    th:nth-child(4), td:nth-child(4) { width: 8%; }
    th:nth-child(5), td:nth-child(5) { width: 7%; text-align:center; }
    th:nth-child(6), td:nth-child(6) { width: 10%; text-align:right; }
    th:nth-child(7), td:nth-child(7) { width: 7%; text-align:right; }
    th:nth-child(8), td:nth-child(8) { width: 10%; text-align:right; }
    th:nth-child(9), td:nth-child(9) { width: 9%; text-align:right; }
    th:nth-child(10), td:nth-child(10) { width: 9%; text-align:right; }

    .total-row td { font-weight: bold; background: #f2f2f2; }

    @media print { .no-print { display: none; } body { margin: 0; } }

    .no-print { text-align: center; margin-top: 10px; }

  </style>
</head>
<body>

<div class="container">

  <h4>Regular Order Information</h4>

  <!-- HEADER INFO (LANDSCAPE-FRIENDLY) -->
  <table style="width:100%; border-collapse:collapse; margin-bottom:8px; font-size:11px;">
    <tr>

      <!-- LEFT BLOCK -->
      <td style="width:50%; border:1px solid #dcdcdc; padding:0;">
        <table style="width:100%; border-collapse:collapse;">
          <tr>
            <th style="background:#f8f8f8; padding:6px 8px;">JOB NO.</th>
            <td style="padding:6px 8px;">{{ $issuetokarigar->customerorder->jo_no ?? '-' }}</td>
          </tr>
          <tr>
            <th style="background:#f8f8f8; padding:6px 8px;">KID</th>
            <td style="padding:6px 8px;">
              @if(isset($issuetokarigaritems[0]))
                {{ $issuetokarigaritems[0]->kid ?? '-' }}
              @else
                -
              @endif
            </td>
          </tr>
        </table>
      </td>

      <!-- RIGHT BLOCK -->
      <td style="width:50%; border:1px solid #dcdcdc; padding:0;">
        <table style="width:100%; border-collapse:collapse;">
          <tr>
            <th style="background:#f8f8f8; padding:6px 8px;">Issue Date</th>
            <td style="padding:6px 8px;">{{ date('d/m/Y', strtotime($issuetokarigar->customerorder->jo_date)) }}</td>
          </tr>
          <tr>
            <th style="background:#f8f8f8; padding:6px 8px;">Req. Date</th>
            <td style="padding:6px 8px;">{{ date('d/m/Y', strtotime($issuetokarigaritems[0]->delivery_date)) }}</td>
          </tr>
        </table>
      </td>

    </tr>
  </table>

  <!-- ITEM TABLE -->
  <table>
    <thead>
      <tr>
        <th>Sl.No.</th>
        <th>Design</th>
        <th>Description</th>
        <th>Size</th>
        <th>UOM</th>
        <th>Std. Wt.</th>
        <th>Qty.</th>
        <th>Total Wt.</th>
        <th>Min Wt.</th>
        <th>Max Wt.</th>
      </tr>
    </thead>

    <tbody>

      @php 
        $totalQty = 0; 
        $totalTotalWt = 0;
        $i = 1; 
      @endphp

      @forelse($issuetokarigaritems as $item)
        @php
          $rowTotalWt = (float)$item->st_weight * (float)$item->qty;
          $totalQty += (float) $item->qty;
          $totalTotalWt += $rowTotalWt;
        @endphp

        <tr>
          <td class="text-center">{{ $i++ }}</td>
          <td>{{ $item->design ?? '-' }}</td>
          <td>{{ $item->description ?? '-' }}</td>
          <td>{{ $item->size ?? '-' }}</td>
          <td class="text-center">{{ $item->uom ?? '-' }}</td>
          <td class="text-right">{{ number_format((float)$item->st_weight, 2) }}</td>
          <td class="text-right">{{ $item->qty }}</td>
          <td class="text-right">{{ number_format($rowTotalWt, 2) }}</td>
          <td class="text-right">{{ number_format((float)$item->min_weight, 2) }}</td>
          <td class="text-right">{{ number_format((float)$item->max_weight, 2) }}</td>
        </tr>

      @empty
        <tr><td colspan="10" class="text-center">No records found</td></tr>
      @endforelse

      <!-- TOTAL ROW -->
      <tr class="total-row">
        <td colspan="6" class="text-right">TOTAL</td>
        <td class="text-right">{{ $totalQty }}</td>
        <td class="text-right">{{ number_format($totalTotalWt, 2) }}</td>
        <td></td>
        <td></td>
      </tr>

    </tbody>
  </table>

  <div class="no-print">
    <button onclick="window.print()">🖨️ Print</button>
  </div>

</div>

<script> window.onload = () => window.print(); </script>

</body>
</html>
