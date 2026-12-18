@extends('admin.layout')

@section('title', 'Plan — Admin')

@section('heading', 'Plan')

@section('content')
    <div class="cat-page">
        <div class="cat-toolbar">
            <a class="btn dash-btn-quiet" href="{{ route('admin.companies.index') }}">Companies</a>
        </div>

        <section
            class="panel"
            id="company-plans"
            data-url="{{ route('admin.companies.plans.update', $company) }}"
            data-token="{{ csrf_token() }}"
        >
            <h2>{{ $company->name }}</h2>
            <p class="text-secondary">Turn a plan on or off for this company.</p>

            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0 team-table">
                    <thead>
                        <tr>
                            <th scope="col">Name</th>
                            <th scope="col">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Matching</td>
                            <td>
                                @php($matchingOn = $company->matchingPlan() === \App\Models\Company::PLAN_ENABLED)
                                <div class="plan-status">
                                    <button
                                        class="plan-toggle @if ($matchingOn) is-on @endif"
                                        id="matching-plan-toggle"
                                        type="button"
                                        role="switch"
                                        aria-checked="{{ $matchingOn ? 'true' : 'false' }}"
                                        aria-label="Matching"
                                    >
                                        <span class="plan-toggle-knob" aria-hidden="true"></span>
                                    </button>
                                    <span class="plan-label" id="plan-label">{{ $matchingOn ? 'Enabled' : 'Disabled' }}</span>
                                    <p class="plan-note" id="plan-status" role="status"></p>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    <script>
        const companyPlans = document.getElementById('company-plans');

        if (companyPlans) {
            const note = document.getElementById('plan-status');
            const label = document.getElementById('plan-label');
            const toggle = document.getElementById('matching-plan-toggle');

            if (toggle) {
                toggle.addEventListener('click', () => {
                    const status = toggle.getAttribute('aria-checked') === 'true' ? 'disabled' : 'enabled';
                    toggle.disabled = true;

                    fetch(companyPlans.dataset.url, {
                        method: 'PATCH',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': companyPlans.dataset.token || '',
                        },
                        body: JSON.stringify({ matching_plan: status }),
                    })
                        .then((response) => {
                            if (! response.ok) {
                                throw new Error('save failed');
                            }

                            return response.json();
                        })
                        .then(() => {
                            const on = status === 'enabled';
                            toggle.classList.toggle('is-on', on);
                            toggle.setAttribute('aria-checked', on ? 'true' : 'false');
                            toggle.disabled = false;

                            if (label) {
                                label.textContent = on ? 'Enabled' : 'Disabled';
                            }

                            if (note) {
                                note.textContent = on ? 'Enabled.' : 'Disabled.';
                                note.classList.remove('is-error');
                            }
                        })
                        .catch(() => {
                            toggle.disabled = false;

                            if (note) {
                                note.textContent = 'The plan could not be saved.';
                                note.classList.add('is-error');
                            }
                        });
                });
            }
        }
    </script>
@endpush
