@extends('admin.layout')

@section('title', 'Company — Admin')

@section('heading', 'Company')

@section('content')
    <div class="cat-page">
        @if (session('status'))
            <p class="cat-note" role="status">{{ session('status') }}</p>
        @endif

        @if ($total === 0)
            <section class="panel cat-empty">
                <span class="cat-empty-mark" aria-hidden="true"><i class="bi bi-building"></i></span>
                <h2>No companies yet</h2>
                <p>Add a company with a name, contact details, and an optional logo.</p>
                <a class="btn dash-btn" href="{{ route('admin.companies.create') }}">Add company</a>
            </section>
        @else
            <div class="cat-toolbar">
                <form class="cat-search" method="GET" action="{{ route('admin.companies.index') }}">
                    <label class="visually-hidden" for="q">Search companies</label>
                    <input class="form-control" id="q" name="q" type="search" value="{{ $search }}" placeholder="Search companies" autocomplete="off">
                    <button class="btn dash-btn" type="submit">Search</button>
                </form>
                <a class="btn dash-btn" href="{{ route('admin.companies.create') }}">Add company</a>
            </div>

            @if ($companies->isEmpty())
                <section class="panel cat-empty">
                    <h2>No matches</h2>
                    <p>Nothing matches “{{ $search }}”.</p>
                    <a class="btn dash-btn-quiet" href="{{ route('admin.companies.index') }}">Clear search</a>
                </section>
            @else
                <section class="panel">
                    <h2>Companies</h2>
                    <p class="text-secondary">Every company is listed here. Preview its public page, open its plans, edit its details, or delete it.</p>

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mb-0 team-table customer-table company-table">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Name</th>
                                    <th scope="col">Email</th>
                                    <th scope="col">Phone</th>
                                    <th scope="col">Address</th>
                                    <th scope="col">Website</th>
                                    <th scope="col">Shortcode</th>
                                    <th scope="col">Website role</th>
                                    <th scope="col">Template</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($companies as $company)
                                    <tr>
                                        <td>{{ $companies->firstItem() + $loop->index }}</td>
                                        <td class="company-wrap">
                                            <div>{{ $company->name }}</div>
                                            <div class="text-secondary">{{ $company->description ?: '—' }}</div>
                                        </td>
                                        <td>{{ $company->email ?: '—' }}</td>
                                        <td>{{ $company->phone ?: '—' }}</td>
                                        <td class="company-wrap">{{ $company->address ?: '—' }}</td>
                                        <td class="company-wrap">{{ $company->website ?: '—' }}</td>
                                        <td>{{ $company->shortcode ?: '—' }}</td>
                                        <td>{{ $company->website_role ?: '—' }}</td>
                                        <td>{{ $company->template?->name ?: '—' }}</td>
                                        <td>{{ $company->is_active ? 'Active' : 'Inactive' }}</td>
                                        <td>
                                            <div class="email-actions">
                                                @if ($company->template)
                                                    <a class="btn cat-action" href="{{ route('home', ['company' => $company->slug]) }}">Preview</a>
                                                @endif
                                                <a class="btn cat-action" href="{{ route('admin.companies.plans', $company) }}">Plan</a>
                                                <a class="btn cat-action" href="{{ route('admin.companies.edit', $company) }}">Edit</a>
                                                <button
                                                    class="btn cat-action cat-action-delete"
                                                    type="button"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#deleteCompany"
                                                    data-delete-action="{{ route('admin.companies.destroy', $company) }}"
                                                    data-delete-name="{{ $company->name }}"
                                                >Delete</button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>

                @if ($companies->hasPages())
                    <div class="cat-pages">{{ $companies->links() }}</div>
                @endif
            @endif
        @endif
    </div>

    <div class="modal fade" id="deleteCompany" tabindex="-1" aria-labelledby="deleteCompanyLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content cat-modal">
                <div class="modal-body">
                    <h2 id="deleteCompanyLabel">Delete this company?</h2>
                    <p><strong id="delete-company-name"></strong> and its logo will be removed. This cannot be undone.</p>
                    <form id="delete-company-form" method="POST">
                        @csrf
                        @method('DELETE')
                        <div class="d-flex justify-content-end gap-2">
                            <button class="btn dash-btn-quiet" type="button" data-bs-dismiss="modal">Cancel</button>
                            <button class="btn cat-action-delete" type="submit">Delete company</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.querySelectorAll('[data-delete-action]').forEach((button) => {
            button.addEventListener('click', () => {
                const form = document.getElementById('delete-company-form');
                const name = document.getElementById('delete-company-name');
                form.action = button.dataset.deleteAction;
                name.textContent = button.dataset.deleteName;
            });
        });
    </script>
@endpush
