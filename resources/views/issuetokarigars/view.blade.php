@include('include.header')

<main class="main-wrapper">
    <div class="main-content">
        <div class="card radius-10 col-lg-10 offset-lg-1">

            <div class="card-header py-3">
                <div class="row align-items-center g-3">
                    <div class="col-12 col-lg-6">
                        <h5 class="mb-0">Issue To Karigar View</h5>
                    </div>
                    <div class="col-12 col-lg-6 text-md-end">
                        <div class="style_back">
                            <a href="{{ route('issuetokarigars.index') }}">
                                <i class="fa fa-chevron-left"></i> Back
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <div class="table-responsive">

                    {{-- ==========================
                        TOP CUSTOMER + JOB DETAILS
                    =========================== --}}
                    <table class="table table-bordered table-striped-columns">
                        <thead>
                            <tr>
                                <th class="text-left" style="width: 10%;">JOB NO.</th>
                                <th class="text-left" style="width: 20%;">Customer Name</th>
                                <th class="border-0" style="width: 60%;"></th>
                                <th class="text-right" style="width: 10%;">Job Date</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr>
                                <td class="text-left">
                                    {{ $issuetokarigars->customerorder->jo_no ?? '-' }}
                                </td>

                                <td class="text-left">
                                    @if($issuetokarigars->customer)
                                        {{ $issuetokarigars->customer->cust_name }}
                                        ({{ $issuetokarigars->customer->cid }})
                                    @else
                                        -
                                    @endif
                                </td>

                                <td class="border-0"></td>

                                <td class="text-right">
                                    {{ $issuetokarigars->customerorder->jo_date ?? '-' }}
                                </td>
                            </tr>
                        </tbody>
                    </table>


                    {{-- ==============================
                      ITEMS TABLE
                    =============================== --}}
                    <table class="table table-invoice table-bordered mt-5">
                        <thead>
                            <tr>
                                <th class="text-left">Item Code</th>
                                <th class="text-left">Description</th>
                                <th class="text-left">Size</th>
                                <th class="text-left">UOM</th>
                                <th class="text-left">St. Weight</th>
                                <th class="text-left">Min Weight</th>
                                <th class="text-left">Max Weight</th>
                                <th class="text-left">Qty.</th>
                                <th class="text-left">Karigar ID</th>
                                <th class="text-left">Dly Date</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($issuetokarigaritems as $item)
                                <tr>
                                    <td>{{ $item->item_code }}</td>
                                    <td>{{ $item->description }}</td>
                                    <td>{{ $item->size }}</td>
                                    <td>{{ $item->uom }}</td>
                                    <td>{{ $item->st_weight }}</td>
                                    <td>{{ $item->min_weight }}</td>
                                    <td>{{ $item->max_weight }}</td>
                                    <td>{{ $item->qty }}</td>
                                    <td>{{ $item->kid }}</td>
                                    <td>
                                        {{ $item->delivery_date ? \Carbon\Carbon::parse($item->delivery_date)->format('d/m/Y') : '' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-center">No record found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                </div>
            </div>

        </div>
    </div>
</main>

@include('include.footer')
