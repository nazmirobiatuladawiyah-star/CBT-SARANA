<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(Request $request): View
    {
        $validatedData = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
        ]);
        $search = trim($validatedData['search'] ?? '');

        $servicesQuery = Service::query()->orderBy('service_name');

        if ($search !== '') {
            $servicesQuery->where('service_name', 'like', '%' . $search . '%');
        }

        $services = $servicesQuery->get();

        $availableServiceTypes = array_values(array_diff(
            Service::SERVICE_TYPES,
            Service::query()->pluck('service_name')->all(),
        ));

        return view('admin.services.index', compact('services', 'availableServiceTypes', 'search'));
    }

    public function create(): View
    {
        $serviceTypes = $this->availableServiceTypes();
        $statusOptions = Service::FORM_STATUS_OPTIONS;

        return view('admin.services.create', compact('serviceTypes', 'statusOptions'));
    }

    public function store(Request $request): RedirectResponse
    {
        Service::create($this->validateServiceData($request));

        return redirect()->route('admin.services.index')
            ->with('success', 'Status layanan berhasil ditambahkan.');
    }

    public function edit(Service $service): View
    {
        $serviceTypes = $this->availableServiceTypes($service);
        $statusOptions = Service::FORM_STATUS_OPTIONS;

        return view('admin.services.edit', compact('service', 'serviceTypes', 'statusOptions'));
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $service->update($this->validateServiceData($request, $service));

        return redirect()->route('admin.services.index')
            ->with('success', 'Status layanan berhasil diperbarui.');
    }
    
    //status layanan jadi dropdown, jadi tidak perlu update status secara terpisah.
    public function updateStatus(Request $request, Service $service): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(Service::STATUS_OPTIONS[$service->service_name] ?? [])],
        ]);

        $service->update($validated);

        return redirect()->route('admin.services.index')
            ->with('success', 'Status layanan berhasil diperbarui.');
    }

    public function destroy(Service $service): RedirectResponse
    {
        $service->delete();

        return redirect()->route('admin.services.index')
            ->with('success', 'Status layanan berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateServiceData(Request $request, ?Service $service = null): array
    {
        $serviceType = $request->input('service_name');
        $statusOptions = is_string($serviceType)
            ? (Service::STATUS_OPTIONS[$serviceType] ?? [])
            : [];
        $uniqueServiceName = Rule::unique('services', 'service_name');

        if ($service !== null) {
            $uniqueServiceName->ignore($service->id);
        }

        return $request->validate([
            'service_name' => [
                'required',
                'string',
                Rule::in(Service::SERVICE_TYPES),
                $uniqueServiceName,
            ],
            'status' => ['required', 'string', Rule::in($statusOptions)],
        ]);
    }

    /**
     * @return array<int, string>
     */
    private function availableServiceTypes(?Service $service = null): array
    {
        $query = Service::query();

        if ($service !== null) {
            $query->where('id', '!=', $service->id);
        }

        return array_values(array_diff(
            Service::SERVICE_TYPES,
            $query->pluck('service_name')->all(),
        ));
    }
}
