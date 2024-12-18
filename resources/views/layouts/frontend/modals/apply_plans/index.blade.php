<!-- Modal -->
<div class="modal fade" id="applyPlansModal" tabindex="-1" aria-labelledby="applyPlansModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('frontend.submit_application') }}" method="post">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="privacyPolicyModalLabel"> Apply for a Plans</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" style="max-height: 500px; overflow-y: auto;">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="complete_name">Complete Name <span style="color: red;">*</span></label>
                                <input type="text" class="form-control" name="complete_name" id="complete_name" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="purok">Purok</label>
                                <input type="text" class="form-control" name="purok" id="purok">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="barangay">Barangay</label>
                                <input type="text" class="form-control" name="barangay" id="barangay">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="mobile_number">Mobile # <span style="color: red;">*</span></label>
                                <input type="text" class="form-control" name="mobile_number" id="mobile_number" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="plan">Select Plan <span style="color: red;">*</span></label>
                                <select name="plan" class="form-select" id="plan" required>
                                    <option value="" selected disabled>Please select your preferred Plan</option>
                                    <option value="BASIC HOME PLAN">BASIC HOME PLAN - 15Mbps for only &#8369;995 (Can connect up to 6 devices)</option>
                                    <option value="STANDARD ECONOMY PLAN">STANDARD ECONOMY PLAN - 35Mbps for only &#8369;1,495 (Can connect up to 10 devices)</option>
                                    <option value="BUSINESS STARTER PLAN">BUSINESS STARTER PLAN - 50Mbps for only &#8369;1,695 (Can connect up to 12 devices)</option>
                                    <option value="BUSINESS PREMIUM PLAN">BUSINESS PREMIUM PLAN - 75Mbps for only &#8369;1,995 (Can connect up to 15 devices)</option>
                                    <option value="BUSINESS VIP PLAN">BUSINESS VIP PLAN - 100Mbps for only &#8369;2,495 (Can connect up to 20 devices)</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-12">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="termsCheckbox" required>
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
