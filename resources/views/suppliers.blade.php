<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StockPilot - Suppliers</title>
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

        /* Table Customization */
        .table-custom th {
            font-weight: 600;
            font-size: 0.725rem;
            color: #64748b;
            letter-spacing: 0.5px;
            padding-bottom: 14px;
            border-bottom: 1px solid #e2e8f0;
        }

        .table-custom td {
            padding: 16px 12px;
            vertical-align: middle;
            color: #334155;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.875rem;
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
                Workspace / <span class="text-dark fw-medium">Suppliers</span>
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

        <!-- Header & Action Buttons -->
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h2 class="fw-bold text-dark mb-1">Suppliers</h2>
                <p class="text-secondary mb-0" style="font-size: 0.9rem;">Manage supplier contacts and purchasing information.</p>
            </div>
            <div class="d-flex gap-2">
                <button type="button" id="exportSuppliersBtn" class="btn btn-outline-secondary bg-white shadow-sm px-3 fw-medium" style="font-size: 0.875rem;">
                    <i class="bi bi-download me-1"></i>Export
                </button>
                <button type="button" class="btn btn-green shadow-sm px-3" data-bs-toggle="modal" data-bs-target="#addSupplierModal">+ Add new</button>
            </div>
        </div>

        <!-- Filter Bar Card -->
        <div class="card border-0 shadow-sm rounded-4 p-3 mb-4">
            <form action="{{ route('suppliers.index') }}" method="GET" class="row g-3 align-items-center">
                <div class="col-md-5">
                    <div class="position-relative">
                        <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-secondary"></i>
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control ps-5 bg-light border-0" placeholder="Search by name or keyword">
                    </div>
                </div>
                <div class="col-md-3">
                    <select class="form-select bg-light border-0 text-secondary">
                        <option value="">All categories</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select bg-light border-0 text-secondary">
                        <option value="">All status</option>
                        <option value="Active" {{ request('status') == 'Active' ? 'selected' : '' }}>Active</option>
                        <option value="Inactive" {{ request('status') == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-green w-100 shadow-sm">Apply filters</button>
                </div>
            </form>
        </div>

        <!-- Data Table Card -->
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <div class="table-responsive">
                <table id="suppliersTable" class="table table-custom align-middle mb-0">
                    <thead>
                        <tr>
                            <th>SUPPLIER</th>
                            <th>CONTACT PERSON</th>
                            <th>PHONE</th>
                            <th>EMAIL</th>
                            <th>ITEMS SUPPLIED</th>
                            <th>STATUS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($suppliers as $supplier)
                            <tr>
                                <td class="fw-semibold text-dark">{{ $supplier->name }}</td>
                                <td class="text-secondary">{{ $supplier->contact_person ?? 'N/A' }}</td>
                                <td>{{ $supplier->phone ?? 'N/A' }}</td>
                                <td>{{ $supplier->email ?? 'N/A' }}</td>
                                <td>{{ \App\Models\Ingredient::where('supplier', $supplier->name)->count() }} ingredients</td>
                                <td><span class="text-success fw-medium">{{ $supplier->status }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-secondary py-5">No suppliers found. Click "+ Add new" to add one!</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination Footer -->
            <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                <div class="text-secondary" style="font-size: 0.85rem;">
                    Showing records {{ $suppliers->firstItem() ?? 0 }}–{{ $suppliers->lastItem() ?? 0 }} of {{ $suppliers->total() }}
                </div>
                <div>
                    {{ $suppliers->links() }}
                </div>
            </div>
        </div>
    </main>
</div>

<!-- Add Supplier Modal -->
<div class="modal fade" id="addSupplierModal" tabindex="-1" aria-labelledby="addSupplierModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow rounded-4 p-3">
            <form action="{{ route('suppliers.store') }}" method="POST">
                @csrf
                <div class="modal-header border-bottom-0 pb-0">
                    <div>
                        <h5 class="modal-title fw-bold text-dark mb-1" id="addSupplierModalLabel">Add New Supplier</h5>
                        <p class="text-secondary mb-0" style="font-size: 0.8rem;">Register a new vendor or supplier.</p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body py-3" style="font-size: 0.875rem;">
                    @if ($errors->any())
                        <div class="alert alert-danger py-2 mb-3" style="font-size: 0.8rem;">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="mb-2">
                        <label class="form-label fw-medium text-dark mb-1">Supplier Name *</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="form-control bg-light border-0" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-medium text-dark mb-1">Contact Person</label>
                        <input type="text" name="contact_person" value="{{ old('contact_person') }}" class="form-control bg-light border-0">
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-medium text-dark mb-1">Phone Number</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" class="form-control bg-light border-0">
                    </div>
                    <div class="mb-1">
                        <label class="form-label fw-medium text-dark mb-1">Email Address</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control bg-light border-0">
                    </div>
                </div>

                <div class="modal-footer border-top-0 pt-0 pb-2">
                    <button type="button" class="btn btn-light px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-green px-4">Save Supplier</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.getElementById('exportSuppliersBtn')?.addEventListener('click', function () {
        const table = document.getElementById('suppliersTable');
        if (!table) return;

        const rows = Array.from(table.querySelectorAll('tr'));
        const csvLines = rows
            .filter(row => !row.querySelector('td[colspan]'))
            .map(row => {
                const cells = Array.from(row.querySelectorAll('th, td'));
                return cells
                    .map(cell => '"' + cell.innerText.trim().replace(/"/g, '""') + '"')
                    .join(',');
            });

        const blob = new Blob([csvLines.join('\n')], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = url;
        link.download = 'suppliers.csv';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        URL.revokeObjectURL(url);
    });
</script>
</body>
</html>