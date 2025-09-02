<form method="GET" class="mb-3">
    <div class="row g-2">
        <div class="col-auto">
            <select name="status" class="form-select">
                <option value="">All Statuses</option>
                <option value="Unpaid">Unpaid</option>
                <option value="Paid">Paid</option>
            </select>
        </div>
        <div class="col-auto">
            <input name="violation_type" class="form-control" placeholder="Violation type">
        </div>
        <div class="col-auto">
            <button class="btn btn-outline-secondary">Filter</button>
        </div>
    </div>
</form>
