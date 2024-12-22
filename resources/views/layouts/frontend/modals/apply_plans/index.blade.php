<!-- Modal -->
<div class="modal fade @if ($errors->any()) show @endif" id="applyPlansModal" tabindex="-1" 
    aria-labelledby="applyPlansModalLabel" aria-hidden="@if ($errors->any()) false @else true @endif" 
    style="@if ($errors->any()) display: block; @endif">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('frontend.submit_application') }}" method="post">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="privacyPolicyModalLabel"> Apply for a Internet Plan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" style="max-height: 500px; overflow-y: auto;">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="complete_name">Complete Name <span style="color: red;">*</span></label>
                                <input type="text" class="form-control" name="complete_name" id="complete_name" value="{{ old('complete_name') }}" required>
                                @error('complete_name')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="purok">Purok</label>
                                <input type="text" class="form-control" name="purok" id="purok" value="{{ old('purok') }}">
                                @error('purok')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="barangay">Barangay</label>
                                <input type="text" class="form-control" name="barangay" id="barangay" value="{{ old('barangay') }}">
                                @error('barangay')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="town">Town/City</label>
                                <input type="text" class="form-control" name="town" id="town" value="{{ old('town') }}">
                                @error('town')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="mobile_number">Mobile # <span style="color: red;">*</span></label>
                                <input type="text" class="form-control" name="mobile_number" id="mobile_number" value="{{ old('mobile_number') }}" required>
                                @error('mobile_number')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="plan">Select Plan <span style="color: red;">*</span></label>
                                <select name="plan" class="form-select" id="plan" required>
                                    <option value="" selected disabled>Please select your preferred Plan</option>
                                    <option value="BASIC HOME PLAN - 15Mbps for only &#8369;995 (Can connect up to 6 devices)" {{ old('plan') == 'BASIC HOME PLAN - 15Mbps for only &#8369;995 (Can connect up to 6 devices)' ? 'selected' : '' }}>BASIC HOME PLAN - 15Mbps for only &#8369;995 (Can connect up to 6 devices)</option>
                                    <option value="STANDARD ECONOMY PLAN - 35Mbps for only &#8369;1,495 (Can connect up to 10 devices)" {{ old('plan') == 'STANDARD ECONOMY PLAN - 35Mbps for only &#8369;1,495 (Can connect up to 10 devices)' ? 'selected' : '' }}>STANDARD ECONOMY PLAN - 35Mbps for only &#8369;1,495 (Can connect up to 10 devices)</option>
                                    <option value="BUSINESS STARTER PLAN - 50Mbps for only &#8369;1,695 (Can connect up to 12 devices)" {{ old('plan') == 'BUSINESS STARTER PLAN - 50Mbps for only &#8369;1,695 (Can connect up to 12 devices)' ? 'selected' : '' }}>BUSINESS STARTER PLAN - 50Mbps for only &#8369;1,695 (Can connect up to 12 devices)</option>
                                    <option value="BUSINESS PREMIUM PLAN - 75Mbps for only &#8369;1,995 (Can connect up to 15 devices)" {{ old('plan') == 'BUSINESS PREMIUM PLAN - 75Mbps for only &#8369;1,995 (Can connect up to 15 devices)' ? 'selected' : '' }}>BUSINESS PREMIUM PLAN - 75Mbps for only &#8369;1,995 (Can connect up to 15 devices)</option>
                                    <option value="BUSINESS VIP PLAN - 100Mbps for only &#8369;2,495 (Can connect up to 20 devices)" {{ old('plan') == 'BUSINESS VIP PLAN - 100Mbps for only &#8369;2,495 (Can connect up to 20 devices)' ? 'selected' : '' }}>BUSINESS VIP PLAN - 100Mbps for only &#8369;2,495 (Can connect up to 20 devices)</option>
                                </select>
                                @error('plan')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-12">
                            <div class="form-check">
                                <input type="checkbox" name="terms" class="form-check-input" id="termsCheckbox" required>
                                <label class="form-check-label" for="termsCheckbox">
                                    I agree to the <a href="#">Terms and Conditions</a>.
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" id="sendApplicationBtn" class="btn btn-primary" disabled>Send Application</button>
                </div>
            </form>
        </div>
    </div>
</div>
