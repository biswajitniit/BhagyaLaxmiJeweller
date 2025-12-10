@include('include.header')

<main class="main-wrapper">
    <div class="main-content">
        <div class="row">
            <div class="col-12 col-xl-8 offset-xl-2">
                <div class="card border-top border-3 border-danger rounded-0">

                    <div class="card-header py-3 px-4">
                        <h5 class="mb-0 text-danger">
                            Add Rejection Reason 
                            <div class="style_back">
                                <a href="{{ route('rejection-reasons.index') }}">
                                    <i class="fa fa-chevron-left"></i> Back
                                </a>
                            </div>
                        </h5>

                        {{-- Success Message --}}
                        @if(session()->has('success'))
                            <div class="alert alert-success mt-2">{{ session('success') }}</div>
                        @endif

                        {{-- Error Message --}}
                        @if(session()->has('error'))
                            <div class="alert alert-danger mt-2">{{ session('error') }}</div>
                        @endif
                    </div>

                    <div class="card-body p-4">
                        <form class="row g-3" 
                              action="{{ route('rejection-reasons.store') }}" 
                              method="POST">
                            @csrf

                            {{-- Reason --}}
                            <div class="col-md-8">
                                <label class="form-label">Reason <span class="text-danger">*</span></label>
                                <input type="text" 
                                       name="reason" 
                                       value="{{ old('reason') }}"
                                       class="form-control rounded-0 @error('reason') is-invalid @enderror"
                                       required />

                                @error('reason')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            

                            {{-- Submit --}}
                            <div class="col-md-12">
                                <div class="d-md-flex d-grid align-items-center gap-3">
                                    <button type="submit" class="btn btn-grd-danger px-4 rounded-0">
                                        Submit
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
