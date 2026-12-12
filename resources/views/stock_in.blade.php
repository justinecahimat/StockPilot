<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StockPilot - Record Stock-In</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --light-bg: #f8fafc;
            --primary-green: #16a34a;
            --primary-green-hover: #15803d;
        }

        body {
            background-color: var(--light-bg);
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        }

        .main-content {
            flex: 1;
            margin-left: 260px;
            height: 100vh;
            overflow-y: auto;
            overflow-x: hidden;
            padding: 24px 32px;
        }

        .top-nav {
            font-size: 0.85rem;
            color: #6c757d;
        }

        .btn-green {
            background-color: var(--primary-green);
            color: white;
            font-weight: 500;
        }

        .btn-green:hover {
            background-color: var(--primary-green-hover);
            color: white;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/stockpilot-pro.css') }}">
</head>
<body>

<div class="d-flex">
    @include('sidebar')

    <!-- Main Content Area -->
    <main class="main-content">
        <!-- Top Navbar -->
        <header class="d-flex justify-content-between align-items-center mb-4">
<div class="top-nav">
                Workspace / <span class="text-dark fw-medium">Record Stock-In</span>
            </div>
            <div class="d-flex align-items-center gap-3">
                @include('global-search')
                <div class="d-flex align-items-center gap-2">
                <div class="bg-success-subtle text-success rounded-circle d-flex align-items-center justify-content-center fw-bold"
                    style="width: 36px; height: 36px; font-size: 0.85rem;">
                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                </div>
                <div class="lh-1">
                    <div class="fw-bold" style="font-size: 0.85rem;">
                        {{ auth()->user()->name }}
                    </div>
                    <small class="text-secondary" style="font-size: 0.75rem;">
                        {{ ucfirst(strtolower(auth()->user()->role)) }}
                    </small>
                </div>
            </div>
            </div>
        </header>

        <!-- Form Submission Form -->
        <form action="{{ route('stock-in.store') }}" method="POST">
            @csrf

            <!-- Header & Action Buttons -->
            <div class="d-flex justify-content-between align-items-end mb-4">
                <div>
                    <h2 class="fw-bold text-dark mb-1">Record Stock-In</h2>
                    <p class="text-secondary mb-0" style="font-size: 0.9rem;">Record incoming ingredients and update available quantities.</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('ingredients.index') }}" class="btn btn-outline-secondary bg-white shadow-sm px-4 fw-medium" style="font-size: 0.875rem;">Cancel</a>
                    <button type="submit" class="btn btn-green shadow-sm px-4" style="font-size: 0.875rem;">Save changes</button>
                </div>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger py-2 mb-3" style="font-size: 0.85rem;">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="row g-4">
                <!-- Left Form Card -->
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm rounded-4 p-4">
                        <h5 class="fw-bold text-dark mb-1">Stock-In details</h5>
                        <p class="text-secondary mb-4" style="font-size: 0.85rem;">Complete the required fields below.</p>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-medium text-dark" style="font-size: 0.875rem;">Ingredient *</label>
                                <select name="ingredient" class="form-select bg-light border-0 py-2" required>
                                    <option value="" disabled selected>Select ingredient</option>
                                    @foreach($ingredients as $ing)
                                        <option value="{{ $ing->name }}" {{ old('ingredient') == $ing->name ? 'selected' : '' }}>{{ $ing->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-medium text-dark" style="font-size: 0.875rem;">Quantity received *</label>
                                <input type="number" step="any" name="quantity" value="{{ old('quantity') }}" class="form-control bg-light border-0 py-2" placeholder="Enter quantity" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-medium text-dark" style="font-size: 0.875rem;">Supplier</label>
                                <select name="supplier" class="form-select bg-light border-0 py-2">
                                    <option value="" selected>Select supplier</option>
                                    @foreach($suppliers as $sup)
                                        <option value="{{ $sup->name }}" {{ old('supplier') == $sup->name ? 'selected' : '' }}>{{ $sup->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-medium text-dark" style="font-size: 0.875rem;">Unit cost (₱)</label>
                                <input type="number" step="0.01" name="unit_cost" value="{{ old('unit_cost') }}" class="form-control bg-light border-0 py-2" placeholder="Enter unit cost">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-medium text-dark" style="font-size: 0.875rem;">Expiration date</label>
                                <input type="date" name="expiration_date" value="{{ old('expiration_date') }}" class="form-control bg-light border-0 py-2">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-medium text-dark" style="font-size: 0.875rem;">Reference number</label>
                                <input type="text" name="reference_number" value="{{ old('reference_number') }}" class="form-control bg-light border-0 py-2" placeholder="Enter reference number">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Helpful Tip Card -->
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm rounded-4 p-4" style="background-color: #eaf3ed;">
                        <div class="fw-bold text-dark mb-2" style="font-size: 0.95rem;"><i class="bi bi-lightbulb text-success me-1"></i> Helpful tip</div>
                        <p class="text-secondary mb-0" style="font-size: 0.875rem; line-height: 1.5;">
                            Record the quantity received so the available stock updates accurately.
                        </p>
                    </div>
                </div>
            </div>
        </form>
    </main>
</div>

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>