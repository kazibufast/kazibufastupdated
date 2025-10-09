<!-- Modal -->
<div class="modal fade" id="billingTrackerModal" tabindex="-1" aria-labelledby="billingTrackerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content shadow-lg rounded">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title text-white" id="billingTrackerModalLabel">
                    <i class="bi bi-receipt"></i> Billing Tracker
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" style="max-height: 600px; overflow-y: auto;">

                <!-- Search Section -->
                <div class="py-3 px-4 border rounded shadow-sm mb-4 bg-light">
                    <div class="row align-items-center">
                        <div class="col-lg-10 col-md-9 col-12 mb-3 mb-md-0">
                            <input 
                                type="text" 
                                id="accountNumberInput" 
                                class="form-control form-control-lg" 
                                placeholder="Enter Account Number" 
                                aria-label="Account Number" 
                                oninput="toggleSearchButton()"
                            >
                        </div>
                        <div class="col-lg-2 col-md-3 col-12 text-md-end">
                            <button 
                                id="searchAccountButton" 
                                class="btn btn-primary btn-lg w-100" 
                                onclick="searchAccount()" 
                                disabled
                            >
                                <i class="bi bi-search"></i> Search
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Details Section -->
                <div id="detailsSection" style="display: none;">
                    <!-- Subscription Details -->
                    <div class="card shadow-sm border-0 mb-4">
                        <div class="card-header bg-primary text-white">
                            <h6 style="color: white;" class="mb-0"><i class="bi bi-info-circle"></i> Subscription Details</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-6 col-12 mb-3">
                                    <p><strong>Account Number:</strong> <span class="text-primary" id="accountNumber"></span></p>
                                    <p><strong>Account Name:</strong> <span class="text-primary" id="accountName"></span></p>
                                    <p><strong>Plan:</strong> <span class="text-primary" id="planDetails"></span></p>
                                </div>
                                <div class="col-lg-6 col-12">
                                    <p><strong>Price:</strong> <span class="text-primary" id="planPrice"></span></p>
                                    <p><strong>Status:</strong> <span class="badge bg-success" id="subscriptionStatus"></span></p>
                                    <p><strong>Branch:</strong> <span id="branch"></span></p>
                                    <p><strong>Application Date:</strong> <span id="applicationDate"></span></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Current Billing -->
                    <div class="card shadow-sm border-0 mb-4">
                        <div class="card-header bg-info text-white">
                            <h6 style="color: white;" class="mb-0"><i class="bi bi-wallet"></i> Current Billing</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-6 col-12 mb-3">
                                    <p><strong>Due Date:</strong> <span class="text-danger" id="dueDate"></span></p>
                                    <p><strong>Previous Balance:</strong> <span class="text-primary" id="previousBalance"></span></p>
                                </div>
                                <div class="col-lg-6 col-12">
                                    <p><strong>Current Charges:</strong> <span class="text-primary" id="currentCharges"></span></p>
                                    <p><strong>Penalty:</strong> <span class="text-danger" id="penalty"></span></p>
                                    <p><strong>Total Amount Due:</strong> <span class="text-danger" id="totalAmountDue"></span></p>
                                </div>
                                <div class="col-lg-6 col-12">
                                    <a href="" class="pay" target="_blank"> 
                                        <button type="button" class="btn btn-success" id="showModalBtn">
                                            <i class="bi bi-x-circle"></i> Pay
                                        </button>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Billing History -->
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-secondary text-white">
                            <h6 style="color: white;" class="mb-0"><i class="bi bi-clock-history"></i> Billing History</h6>
                        </div>
                        <div class="card-body">
                            <div class="row text-center fw-bold">
                                <div class="col-md-3">Due Date</div>
                                <div class="col-md-3">Amount Due</div>
                                <div class="col-md-3">Payment Date</div>
                                <div class="col-md-3">Amount Paid</div>
                            </div>
                            <hr>
                            <div id="billingHistoryRows" class="pt-2">
                                <!-- Dynamic rows will be inserted here -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle"></i> Close
                </button>
            </div>
        </div>
    </div>
</div>
