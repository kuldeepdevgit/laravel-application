<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Template;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CompanyController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim($request->string('q')->toString());
        $companies = Company::query()
            ->when($search !== '', function ($query) use ($search): void {
                $like = '%'.addcslashes($search, '%_\\').'%';
                $query->where(function ($inner) use ($like): void {
                    $inner->where('name', 'like', $like)
                        ->orWhere('description', 'like', $like)
                        ->orWhere('email', 'like', $like)
                        ->orWhere('phone', 'like', $like)
                        ->orWhere('website_role', 'like', $like)
                        ->orWhere('shortcode', 'like', $like);
                });
            })
            ->with('template')
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('admin.companies.index', [
            'companies' => $companies,
            'search' => $search,
            'total' => Company::query()->count(),
        ]);
    }

    public function create(): View
    {
        return view('admin.companies.form', [
            'company' => new Company(['is_active' => true]),
            'templates' => $this->templates(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = $this->uniqueSlug($data['name']);

        if ($request->hasFile('logo')) {
            $data['logo'] = $this->storeLogo($request->file('logo'));
        }

        Company::query()->create($data);

        return redirect()
            ->route('admin.companies.index')
            ->with('status', 'Company added.');
    }

    public function plans(Company $company): View
    {
        return view('admin.companies.plans', [
            'company' => $company,
        ]);
    }

    public function updatePlan(Request $request, Company $company): JsonResponse
    {
        $data = $request->validate([
            'matching_plan' => ['required', 'string', Rule::in([Company::PLAN_ENABLED, Company::PLAN_DISABLED])],
        ]);

        $plan = $company->company_plan ?? [];
        $plan['matching_plan'] = $data['matching_plan'];
        $company->company_plan = $plan;
        $company->save();

        return response()->json([
            'company_plan' => $company->company_plan,
        ]);
    }

    public function edit(Company $company): View
    {
        return view('admin.companies.form', [
            'company' => $company,
            'templates' => $this->templates(),
        ]);
    }

    public function update(Request $request, Company $company): RedirectResponse
    {
        $data = $this->validated($request, $company);
        $data['slug'] = $this->uniqueSlug($data['name'], $company);

        if ($request->hasFile('logo')) {
            $previous = $company->logo;
            $data['logo'] = $this->storeLogo($request->file('logo'));
            $company->update($data);

            if (filled($previous)) {
                $company->deleteLogo($previous);
            }
        } else {
            $company->update($data);
        }

        return redirect()
            ->route('admin.companies.index')
            ->with('status', 'Company saved.');
    }

    public function destroy(Company $company): RedirectResponse
    {
        $company->delete();

        return redirect()
            ->route('admin.companies.index')
            ->with('status', 'Company deleted.');
    }

    /**
     * @return array{name: string, description: ?string, email: ?string, phone: ?string, address: ?string, website: ?string, website_role: string, shortcode: string, template_id: int, is_active: bool}
     */
    private function validated(Request $request, ?Company $company = null): array
    {
        $request->merge([
            'shortcode' => strtoupper(trim($request->string('shortcode')->toString())),
            'website_role' => trim($request->string('website_role')->toString()),
        ]);

        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:120',
                Rule::unique('companies', 'name')->ignore($company?->id),
            ],
            'description' => ['nullable', 'string', 'max:400'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:255'],
            'website' => ['nullable', 'url', 'max:255'],
            'website_role' => ['required', 'string', 'max:120'],
            'shortcode' => [
                'required',
                'string',
                'min:2',
                'max:10',
                'regex:/^[A-Z][A-Z0-9]{1,9}$/',
                Rule::unique('companies', 'shortcode')->ignore($company?->id),
            ],
            'template_id' => ['required', 'integer', Rule::exists('templates', 'id')],
            'is_active' => ['required', Rule::in(['0', '1'])],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], [
            'name.unique' => 'A company with this name already exists.',
            'website.url' => 'Enter a full website address, including https://.',
            'website_role.required' => 'Enter a website role.',
            'shortcode.required' => 'Enter a shortcode.',
            'shortcode.regex' => 'Use 2 to 10 letters and numbers, starting with a letter.',
            'shortcode.unique' => 'This shortcode is already used.',
            'template_id.required' => 'Choose a template.',
            'template_id.exists' => 'Choose a template from the list.',
            'logo.image' => 'Upload a JPG, PNG, or WebP image.',
            'logo.mimes' => 'Upload a JPG, PNG, or WebP image.',
            'logo.max' => 'The logo must be 4 MB or smaller.',
        ]);

        return [
            'name' => $data['name'],
            'description' => $request->filled('description') ? $data['description'] : null,
            'email' => $request->filled('email') ? $data['email'] : null,
            'phone' => $request->filled('phone') ? $data['phone'] : null,
            'address' => $request->filled('address') ? $data['address'] : null,
            'website' => $request->filled('website') ? $data['website'] : null,
            'website_role' => $data['website_role'],
            'shortcode' => $data['shortcode'],
            'template_id' => (int) $data['template_id'],
            'is_active' => $request->boolean('is_active'),
        ];
    }

    /**
     * @return Collection<int, Template>
     */
    private function templates(): Collection
    {
        return Template::query()->orderBy('name')->get();
    }

    private function storeLogo(UploadedFile $file): string
    {
        $path = $file->store('logo', 'uploads');

        return 'uploads/'.$path;
    }

    private function uniqueSlug(string $name, ?Company $ignore = null): string
    {
        $base = Str::slug($name);
        $base = $base !== '' ? $base : 'company';
        $slug = $base;
        $suffix = 2;

        while (Company::query()
            ->when($ignore, fn ($query) => $query->whereKeyNot($ignore->id))
            ->where('slug', $slug)
            ->exists()) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }
}
