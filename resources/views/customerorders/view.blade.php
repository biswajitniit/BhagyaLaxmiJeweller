@include('include.header')
<style>
    .table-invoice tfoot tr {
    font-weight: bold;
    background-color: #f9f9f9;
}

.table-invoice tfoot td {
    border-top: 2px solid red !important;
    color: #000;
}
</style>
<!--start main wrapper-->
<main class="main-wrapper">
    <div class="main-content">
        <div class="card radius-10 col-lg-10 offset-lg-1">
            <div class="card-header py-3">
                <div class="row align-items-center g-3">
                    <div class="col-12 col-lg-6">
                        <h5 class="mb-0">Customer orders View</h5>
                    </div>
                    <div class="col-12 col-lg-6 text-md-end">
                        <div class="style_back">
                            <a href="{{ route('customerorders.index') }}">
                                <i class="fa fa-chevron-left"></i> Back
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <!-- Customer Info Table -->
                    <table class="table table-bordered table-striped-columns mb-5">
                        <thead>
                            <tr>
                                <th class="text-left" style="width: 10%;">JOB NO.</th>
                                <th class="text-left" style="width: 10%;">Customer Name</th>
                                <th class="text-left border-0" style="width: 70%;"></th>
                                <th class="text-right" style="width: 10%;">Job Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="text-left">{{ @$customerorders->jo_no }}</td>
                                <td class="text-left">
                                    {{ $customerorders->customer->cust_name }} ({{ $customerorders->customer->cid }})
                                </td>
                                <td class="border-0"></td>
                                <td class="text-left">{{ @$customerorders->jo_date }}</td>
                            </tr>
                        </tbody>
                    </table>

                    <!-- Items Table -->
                    <table class="table table-invoice table-bordered">
                        <thead>
                            <tr>
                                <th scope="col">Item Code</th>
                                <th scope="col">Description</th>
                                <th scope="col">Size</th>
                                <th scope="col" class="text-center">Ord Qty</th>
                                <th scope="col" class="text-right">Total.Wt (g)</th>
                                <th scope="col" class="text-right">StdWT</th>
                                <th scope="col" class="text-right">Lab.Chg</th>
                                <th scope="col" class="text-right">StoneChg</th>
                                <th scope="col" class="text-right">Add.L.Chg</th>
                                <th scope="col" class="text-right">Total Value</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $totalQty = 0;
                                $totalWeight = 0;
                                $totalValue = 0;
                            @endphp

                            @forelse($customerorderitems as $customerorderitem)
                                @php
                                    $totalQty += $customerorderitem->ord_qty_actual;
                                    $totalWeight += $customerorderitem->total_wt;
                                    $totalValue += $customerorderitem->total_value;
                                @endphp
                                <tr>
                                    <td class="text-right">{{ $customerorderitem->item_code }}</td>
                                    <td class="text-left">{{ $customerorderitem->description }}</td>
                                    <td class="text-left">{{ $customerorderitem->size }}</td>
                                    <td class="text-center">{{ $customerorderitem->ord_qty_actual }}</td>
                                    <td class="text-right">{{ number_format($customerorderitem->total_wt, 2) }}</td>
                                    <td class="text-right">{{ number_format($customerorderitem->std_wt, 2) }}</td>
                                    <td class="text-right">{{ number_format($customerorderitem->lab_chg, 2) }}</td>
                                    <td class="text-right">{{ number_format($customerorderitem->stone_chg, 2) }}</td>
                                    <td class="text-right">{{ number_format($customerorderitem->add_l_chg, 2) }}</td>
                                    <td class="text-right">{{ number_format($customerorderitem->total_value, 2) }}</td>
                                </tr>
                            @empty
                                <tr class="no-records">
                                    <td colspan="10" class="text-center">No record found.</td>
                                </tr>
                            @endforelse

                            @if(count($customerorderitems) > 0)
                                <tr style="border-top: 2px solid red; font-weight: bold; background-color: #f9f9f9;">
                                    <td colspan="3" class="text-right text-danger">Total</td>
                                    <td class="text-center text-dark">{{ $totalQty }}</td>
                                    <td class="text-right text-dark">{{ number_format($totalWeight, 2) }}</td>
                                    <td colspan="4"></td>
                                    <td class="text-right text-dark">{{ number_format($totalValue, 2) }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>
<!--end main wrapper-->

@include('include.footer')
