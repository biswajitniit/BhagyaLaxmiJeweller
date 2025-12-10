@include('include.header')

<main class="main-wrapper">
    <div class="main-content">
        <div class="row">
            <div class="col-12 col-xl-8 offset-xl-2">
                <div class="card border-top border-3 border-danger rounded-0">

                    <div class="card-header py-3 px-4">
                        <h5 class="mb-0 text-danger">Edit Rejection Reason</h5>
                    </div>

                    {{-- Success Message --}}
                    @if(session()->has('success'))
                        <div class="alert alert-success">
                            {{ session()->get('success') }}
                        </div>
                    @endif

                    {{-- Error Message --}}
                    @if(session()->has('error'))
                        <div class="alert alert-danger">
                            {{ session()->get('error') }}
                        </div>
                    @endif

                    <div class="card-body p-4">
                        <form class="row g-3"
                              action="{{ route('rejection-reasons.update', [$reason->id]) }}"
                              method="POST"
                              name="editReason">
                            @csrf
                            @method('PUT')

                            {{-- Reason --}}
                            <div class="col-md-8">
                                <label class="form-label">Reason <span class="text-danger">*</span></label>
                                <input type="text"
                                       name="reason"
                                       value="{{ $reason->reason }}"
                                       class="form-control rounded-0 @error('reason') is-invalid @enderror"
                                       required />

                                @error('reason')
                                    <span class="invalid-feedback">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            {{-- Active --}}
                            

                            {{-- Submit --}}
                            <div class="col-md-12">
                                <div class="d-md-flex d-grid align-items-center gap-3">
                                    <button type="submit"
                                            class="btn btn-grd-info px-4 rounded-0">
                                        Update
                                    </button>
                                </div>
                            </div>

                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
</main>

@include('include.footer')
