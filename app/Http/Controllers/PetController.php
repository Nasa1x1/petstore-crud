<?php

namespace App\Http\Controllers;

use App\Http\Requests\PetRequest;
use App\Services\Petstore\PetstoreClient;
use App\Services\Petstore\PetstoreException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PetController extends Controller
{
    public function __construct(private readonly PetstoreClient $petstore)
    {
    }

    public function index(Request $request): View
    {
        $status = (string) $request->query('status', PetstoreClient::STATUS_AVAILABLE);

        if (! in_array($status, PetstoreClient::STATUSES, true)) {
            $status = PetstoreClient::STATUS_AVAILABLE;
        }

        $pets = [];
        $error = null;

        try {
            $pets = $this->petstore->findByStatus($status);
        } catch (PetstoreException $e) {
            $error = $e->getMessage();
        }

        return view('pets.index', [
            'pets' => $pets,
            'status' => $status,
            'statuses' => PetstoreClient::STATUSES,
            'error' => $error,
        ]);
    }

    public function create(): View
    {
        return view('pets.form', [
            'pet' => null,
            'statuses' => PetstoreClient::STATUSES,
            'mode' => 'create',
        ]);
    }

    public function store(PetRequest $request): RedirectResponse
    {
        try {
            $pet = $this->petstore->create($request->toPetPayload());
        } catch (PetstoreException $e) {
            return back()
                ->withInput()
                ->withErrors(['petstore' => $e->getMessage()]);
        }

        $id = $pet['id'] ?? null;

        return redirect()
            ->route($id ? 'pets.show' : 'pets.index', $id ? ['pet' => $id] : [])
            ->with('status', 'Zwierzak został dodany.');
    }

    public function show(int $pet): View|RedirectResponse
    {
        try {
            $data = $this->petstore->find($pet);
        } catch (PetstoreException $e) {
            return redirect()
                ->route('pets.index')
                ->withErrors(['petstore' => $e->getMessage()]);
        }

        return view('pets.show', ['pet' => $data]);
    }

    public function edit(int $pet): View|RedirectResponse
    {
        try {
            $data = $this->petstore->find($pet);
        } catch (PetstoreException $e) {
            return redirect()
                ->route('pets.index')
                ->withErrors(['petstore' => $e->getMessage()]);
        }

        return view('pets.form', [
            'pet' => $data,
            'statuses' => PetstoreClient::STATUSES,
            'mode' => 'edit',
        ]);
    }

    public function update(PetRequest $request, int $pet): RedirectResponse
    {
        $payload = $request->toPetPayload();
        $payload['id'] = $pet;

        try {
            $this->petstore->update($payload);
        } catch (PetstoreException $e) {
            return back()
                ->withInput()
                ->withErrors(['petstore' => $e->getMessage()]);
        }

        return redirect()
            ->route('pets.show', ['pet' => $pet])
            ->with('status', 'Zwierzak został zaktualizowany.');
    }

    public function destroy(int $pet): RedirectResponse
    {
        try {
            $this->petstore->delete($pet);
        } catch (PetstoreException $e) {
            return redirect()
                ->route('pets.index')
                ->withErrors(['petstore' => $e->getMessage()]);
        }

        return redirect()
            ->route('pets.index')
            ->with('status', "Zwierzak #{$pet} został usunięty.");
    }
}
